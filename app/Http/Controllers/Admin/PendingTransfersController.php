<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\TransferApproved;
use App\Models\Transfer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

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
        $transfer = Transfer::with('user')->findOrFail($request->id);
        $approved = Transfer::whereKey($transfer->id)
            ->where('status', 'pending')
            ->update(['status' => 'confirmed']);

        if (! $approved) {
            return back()->with('message', 'Transfer has already been processed.');
        }

        $sender = $transfer->user;
        $transfer->status = 'confirmed';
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
