@include('auth.partials.marketing-card-styles')

<section class="guest-flow-page" aria-labelledby="reset-password-title">
    <div class="guest-flow-card">
        <h1 id="reset-password-title">Choose a new password</h1>
        <p>Enter your email address and choose a secure new password for your account.</p>

        <form method="POST" action="{{ route('password.store') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <label for="email">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="email">
            @error('email')<span class="guest-flow-error">{{ $message }}</span>@enderror

            <label for="password">New Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password">
            @error('password')<span class="guest-flow-error">{{ $message }}</span>@enderror

            <label for="password_confirmation">Confirm New Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">

            <div class="guest-flow-actions">
                <button class="button--primary" type="submit">Reset Password</button>
                <a class="button--navy-outline" href="{{ route('login') }}">Back to Login</a>
            </div>
        </form>
    </div>
</section>
