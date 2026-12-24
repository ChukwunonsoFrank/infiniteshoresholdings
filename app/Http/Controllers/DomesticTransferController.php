<?php

namespace App\Http\Controllers;

use App\Mail\AdminNotification;
use App\Mail\SendOTPToken;
use App\Mail\TransferInitiated;
use App\Models\User;
use App\Services\TransferService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class DomesticTransferController extends Controller
{
    public function create()
    {
        return view('domestic-transfer.create');
    }

    public function view_otp()
    {
        return view('domestic-transfer.otp');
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
        $routing_number = $request->routing_number;
        $description = $request->description;

        $generated_otp_token = strval(rand(100000, 999999));

        User::where('id', auth()->user()->id)->update([
            'otp_token' => $generated_otp_token,
        ]);

        Mail::to(auth()->user()->email)->send(new SendOTPToken(auth()->user()->fullname, $generated_otp_token));

        return view('domestic-transfer.otp', [
            'amount' => $amount,
            'account_number' => $account_number,
            'receipient_name' => $receipient_name,
            'receipient_bank' => $receipient_bank,
            'routing_number' => $routing_number,
            'description' => $description,
        ]);
    }

    public function store(Request $request, TransferService $transferService)
    {
        $amount = floatval($request->amount);
        $account_number = $request->account_number;
        $receipient_name = $request->receipient_name;
        $receipient_bank = $request->receipient_bank;
        $description = $request->description;
        $routing_number = $request->routing_number;
        $otp_token = $request->otp_token;

        $user_otp_token = User::where('id', auth()->user()->id)->value('otp_token');

        if ($otp_token != $user_otp_token) {
            return back()->with('message', 'Invalid OTP Token. Please check your token and try again.');
        }

        $transfer = $transferService->create(auth()->user(), [
            'transfer_type' => 'Domestic',
            'account_number' => $account_number,
            'receipient_name' => $receipient_name,
            'receipient_bank' => $receipient_bank,
            'routing_number' => $routing_number,
            'amount' => $amount,
            'description' => $description,
        ]);

        if (is_null($transfer)) {
            return back()->with('message', 'Insufficient balance. Please deposit to make a transfer.');
        }

        Mail::to(auth()->user()->email)->send(new TransferInitiated(auth()->user()->fullname, $transfer->hash, $transfer->amount, $transfer->transfer_type, $transfer->account_number, $transfer->receipient_name, $transfer->receipient_bank, $transfer->description, $transfer->status, auth()->user()->swift_code, auth()->user()->tax_code));

        Mail::to('support@grandisoffshoreheritage.com')->send(new AdminNotification(auth()->user()->fullname, $transfer->amount, 'Transfer', $transfer->hash));

        return redirect('/domestic-transfer')->with('message', 'Transfer submitted for approval');
    }
}
