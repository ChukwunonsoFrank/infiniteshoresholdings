<?php

namespace App\Http\Controllers;

use App\Mail\AdminNotification;
use App\Mail\SendOTPToken;
use App\Mail\TransferInitiated;
use App\Models\User;
use App\Services\TransferService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class InternationalTransferController extends Controller
{
    public function create()
    {
        return view('international-transfer.create');
    }

    public function view_otp()
    {
        return view('international-transfer.otp');
    }

    public function otp(Request $request)
    {
        if (auth()->user()->restricted === 1) {
            return back()->with('message', 'You cannot make transactions! Kindly reach out to support.');
        }

        if (auth()->user()->otp_disabled === 1) {
            return back()->with('message', 'You need an online token to complete this transaction. Kindly reach out to support via chat or by email at support@grandisoffshoreheritage.com');
        }

        if (auth()->user()->imf_tax_codes_disabled) {
            return back()->with('message', 'You do not have an IMF and Tax Code for this transaction. Kindly reach out to support via chat or by email at support@grandisoffshoreheritage.com');
        }

        $amount = floatval($request->amount);

        if (auth()->user()->balance === 0) {
            return back()->with('message', 'Insufficient balance. Please deposit to make a transfer.');
        }

        if ($amount > (auth()->user()->balance / 100)) {
            return back()->with('message', 'Insufficient balance. Please deposit to make a transfer.');
        }

        $account_number = $request->account_number;
        $receipient_name = $request->receipient_name;
        $receipient_bank = $request->receipient_bank;
        $swift_code = $request->swift_code;
        $description = $request->description;
        $account_type = $request->account_type;
        $bank_country = $request->bank_country;

        $generated_otp_token = strval(rand(100000, 999999));

        User::where('id', auth()->user()->id)->update([
            'otp_token' => $generated_otp_token,
        ]);

        Mail::to(auth()->user()->email)->send(new SendOTPToken(auth()->user()->fullname, $generated_otp_token));

        return view('international-transfer.otp', [
            'amount' => $amount,
            'account_number' => $account_number,
            'receipient_name' => $receipient_name,
            'receipient_bank' => $receipient_bank,
            'swift_code' => $swift_code,
            'description' => $description,
            'account_type' => $account_type,
            'bank_country' => $bank_country,
        ]);
    }

    public function store(Request $request, TransferService $transferService)
    {
        $amount = floatval($request->amount);
        $account_number = $request->account_number;
        $receipient_name = $request->receipient_name;
        $receipient_bank = $request->receipient_bank;
        $swift_code = $request->swift_code;
        $otp_token = $request->otp_token;
        $description = $request->description;
        $account_type = $request->account_type;
        $bank_country = $request->bank_country;

        $user_otp_token = User::where('id', auth()->user()->id)->value('otp_token');

        if ($otp_token != $user_otp_token) {
            return back()->with('message', 'Invalid OTP Token. Please check your token and try again.');
        }

        $transfer = $transferService->create(auth()->user(), [
            'transfer_type' => 'International',
            'account_number' => $account_number,
            'swift_code' => $swift_code,
            'receipient_name' => $receipient_name,
            'receipient_bank' => $receipient_bank,
            'amount' => $amount,
            'description' => $description,
            'account_type' => $account_type,
            'bank_country' => $bank_country,
        ]);

        if (is_null($transfer)) {
            return back()->with('message', 'Insufficient balance. Please deposit to make a transfer.');
        }

        Mail::to(auth()->user()->email)->send(new TransferInitiated(auth()->user()->fullname, $transfer->hash, $transfer->amount, $transfer->transfer_type, $transfer->account_number, $transfer->receipient_name, $transfer->receipient_bank, $transfer->description, $transfer->status, auth()->user()->swift_code, auth()->user()->tax_code));

        Mail::to('support@grandisoffshoreheritage.com')->send(new AdminNotification(auth()->user()->fullname, $transfer->amount, 'Transfer', $transfer->hash));

        return redirect('/international-transfer')->with('message', 'Transfer submitted for approval');
    }
}
