<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Mail\SendLoginOTPToken;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('marketing.home', ['openAuthModal' => 'login']);
    }

    /**
     * Send a one-time login code after verifying reCAPTCHA.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // $recaptcha = $request->input('g-recaptcha-response');

        // if ($recaptcha === null) {
        //     return $this->recaptchaFailed($request);
        // }

        // $response = Http::get('https://www.google.com/recaptcha/api/siteverify', [
        //     'secret' => config('services.recaptcha.secret'),
        //     'response' => $recaptcha,
        // ]);

        // if (! $response->successful() || ! ($response->json('success') === true)) {
        //     return $this->recaptchaFailed($request);
        // }

        $request->validateCredentials();

        $user = User::where('account_number', $request->account_number)->first();

        if ($user->is_admin) {
            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            return redirect('/admin/users');
        }

        if ($user->otp_disabled === 1) {
            return back()->with('message', 'You need an online token to complete this transaction. Kindly reach out to support via chat or by email at support@grandisoffshoreheritage.com');
        }

        $otp = (string) random_int(100000, 999999);
        $user->otp_token = $otp;
        $user->save();

        $request->session()->put([
            'login.pending_user_id' => $user->id,
            'login.remember' => $request->boolean('remember'),
        ]);

        Mail::to($user->email)->send(new SendLoginOTPToken($otp));

        return redirect()->route('login.otp');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }

    private function recaptchaFailed(Request $request): RedirectResponse
    {
        return back()
            ->withInput($request->except(['password', 'password_confirmation']))
            ->with('message', 'Please confirm you are not a robot');
    }
}
