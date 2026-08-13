<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\TransferApproved;
use App\Models\Transfer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PendingTransfersController extends Controller
{
    public function index()
    {
        $pending_transfers = Transfer::with('user')
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('admin.pending-transfers.index', [
            'pending_transfers' => $pending_transfers,
        ]);
    }

    public function approve(Request $request)
    {
        $approved = DB::transaction(function () use ($request) {
            $transfer = Transfer::whereKey($request->id)->lockForUpdate()->firstOrFail();

            if ($transfer->status !== 'pending') {
                return null;
            }

            $recipientId = User::where('account_number', $transfer->account_number)->value('id');
            $userIds = array_values(array_unique(array_filter([$transfer->user_id, $recipientId])));
            $users = User::whereIn('id', $userIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');
            $sender = $users->get($transfer->user_id);

            if ($sender->balance < $transfer->amount) {
                return false;
            }

            $sender->balance -= $transfer->amount;
            $sender->total_withdrawn += $transfer->amount;
            $sender->save();

            if ($recipientId) {
                $recipient = $users->get($recipientId);
                $recipient->balance += $transfer->amount;
                $recipient->total_deposited += $transfer->amount;
                $recipient->save();

                Transfer::create([
                    'user_id' => $recipient->id,
                    'hash' => Str::ulid(),
                    'transaction_type' => 'Transfer(Credit)',
                    'transfer_type' => $transfer->transfer_type,
                    'account_number' => $sender->account_number,
                    'swift_code' => $transfer->swift_code,
                    'account_type' => $transfer->account_type,
                    'bank_country' => $transfer->bank_country,
                    'routing_number' => $transfer->routing_number,
                    'receipient_name' => $transfer->receipient_name,
                    'receipient_bank' => $transfer->receipient_bank,
                    'amount' => $transfer->amount,
                    'description' => $transfer->description,
                    'status' => 'confirmed',
                ]);
            }

            $transfer->status = 'confirmed';
            $transfer->save();

            return [$transfer, $sender];
        });

        if ($approved === false) {
            return back()->with('message', 'Transfer could not be approved because the user has insufficient funds.');
        }

        if ($approved === null) {
            return back()->with('message', 'Transfer has already been processed.');
        }

        [$transfer, $sender] = $approved;
        Mail::to($sender->email)->send(new TransferApproved($sender->fullname, $transfer->hash, $transfer->amount, $transfer->transfer_type, $transfer->account_number, $transfer->receipient_bank, $transfer->description, $transfer->status));

        return back()->with('message', 'Transfer approved.');
    }

    public function decline(Request $request)
    {
        $declined = Transfer::whereKey($request->id)
            ->where('status', 'pending')
            ->update(['status' => 'declined']);

        return back()->with(
            'message',
            $declined ? 'Transfer declined.' : 'Transfer has already been processed.'
        );
    }

    public function edit(Request $request)
    {
        $transfer_id = $request->id;
        $transfer = Transfer::where('id', $transfer_id)->first();

        return view('admin.pending-transfers.edit', [
            'transfer' => $transfer,
        ]);
    }

    public function store(Request $request)
    {
        $transfer_id = $request->id;
        Transfer::where('id', $transfer_id)->update([
            'amount' => (float) $request->amount * 100,
            'hash' => $request->hash,
            'receipient_name' => $request->receipient_name,
            'account_number' => $request->account_number,
            'receipient_bank' => $request->receipient_bank,
            'bank_country' => $request->bank_country ?? null,
            'account_type' => $request->account_type ?? null,
            'routing_number' => $request->routing_number ?? null,
            'description' => $request->description,
            'status' => $request->status,
            'created_at' => $request->created_at,
        ]);
        $transfer = Transfer::where('id', $transfer_id)->first();

        return view('admin.pending-transfers.edit', [
            'transfer' => $transfer,
        ]);
    }
}
