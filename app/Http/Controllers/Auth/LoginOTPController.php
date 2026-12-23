<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginOTPController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has('login.pending_user_id')) {
            return redirect()->route('login');
        }

        return view('marketing.home', [
            'contentView' => 'auth.otp',
            'pageTitle' => 'Verify Login | Grandis Offshore Heritage',
        ]);
    }

    public function verify(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'digits:6'],
        ]);

        $user = User::find($request->session()->get('login.pending_user_id'));

        if ($user === null) {
            $request->session()->forget(['login.pending_user_id', 'login.remember']);

            return redirect()->route('login')->with('message', 'Your login session has expired. Please try again.');
        }

        if (! hash_equals((string) $user->otp_token, $validated['token'])) {
            return redirect()->route('login.otp')->with('message', 'Invalid OTP Token');
        }

        Auth::login($user, $request->session()->get('login.remember', false));
        $request->session()->regenerate();
        $request->session()->forget(['login.pending_user_id', 'login.remember']);

        $user->otp_token = '';
        $user->save();

        if ($user->is_admin) {
            return redirect('/admin/users');
        }

        return redirect()->intended(RouteServiceProvider::HOME);
    }
}
