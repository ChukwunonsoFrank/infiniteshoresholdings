<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\NewUserRegistered;
use App\Mail\SendAccountDetails;
use App\Models\AccountNumber;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('marketing.home', ['openAuthModal' => 'register']);
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'fullname' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'gender' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'marital_status' => ['required', 'string', 'max:255'],
            'account_type' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['required', 'string', 'max:255'],
            'password' => ['required', Rules\Password::defaults(), 'confirmed'],
        ]);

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

        $accountNumber = $this->generateAccountNumber();
        $validatedData['account_number'] = $accountNumber;
        $validatedData['unhashed_password'] = $request->password;

        $user = User::create($validatedData);

        AccountNumber::create([
            'user_id' => $user->id,
            'account_number' => $accountNumber,
        ]);

        event(new Registered($user));

        Mail::to($user->email)->send(new SendAccountDetails(
            $user->fullname,
            $user->account_number,
            $user->balance,
            'IMFDUS3TNO4',
            $user->account_type,
            $user->phone,
            $user->email,
        ));

        Mail::to('support@infiniteshoresholdings.co')->send(
            new NewUserRegistered($user->fullname, $user->email),
        );

        Auth::login($user);

        return redirect(RouteServiceProvider::HOME);
    }

    private function generateAccountNumber(): int
    {
        do {
            $accountNumber = random_int(1111111111, 9999999999);
        } while (AccountNumber::where('account_number', $accountNumber)->exists());

        return $accountNumber;
    }

    private function recaptchaFailed(Request $request): RedirectResponse
    {
        return back()
            ->withInput($request->except(['password', 'password_confirmation']))
            ->with('message', 'Please confirm you are not a robot');
    }
}
