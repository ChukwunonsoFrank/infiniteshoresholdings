<?php

namespace App\Http\Controllers;

use App\Models\Deposit;
use App\Models\Transfer;
use Illuminate\Http\Request;

class TransactionsController extends Controller
{
    public function index() {
        $transactions = Deposit::where('user_id', auth()->user()->id)
            ->latest()
            ->get()
            ->concat(Transfer::where('user_id', auth()->user()->id)->latest()->get())
            ->sortByDesc('created_at')
            ->values();

        return view('transaction.index', [
            'transactions' => $transactions,
        ]);
    }

    public function show($hash) {
        $deposit = Deposit::where('hash', $hash)->first();
        if (! is_null($deposit)) {
            return view('transaction.show', [
                'data' => $deposit
            ]);
        } else {
            $transfer = Transfer::where('hash', $hash)->first();
            return view('transaction.show', [
                'data' => $transfer
            ]);
        }
    }

    public function generateReceipt(Request $request) {
        return view('receipts.index', [
            'data' => json_decode($request->query('data'), true),
            'total_debit' => auth()->user()->total_withdrawn,
            'total_credit' => auth()->user()->total_deposited,
        ]);
    }
}
