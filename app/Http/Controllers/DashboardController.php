<?php

namespace App\Http\Controllers;

use App\Models\Deposit;
use App\Models\Transfer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request) {
        $user = $request->user()->refresh();

        if ($user->on_hold === 1) {
            Auth::guard('web')->logout();

            $request->session()->invalidate();

            $request->session()->regenerateToken();

            return redirect('/login')->with('message', 'Your account has been suspended. Kindly reach out to support');
        }
        
        $transactions = Deposit::where('user_id', $user->id)
            ->latest()
            ->get()
            ->concat(Transfer::where('user_id', $user->id)->latest()->get())
            ->sortByDesc('created_at')
            ->values();

        return view('dashboard', [
            'transactions' => $transactions,
        ]);
    }
}
