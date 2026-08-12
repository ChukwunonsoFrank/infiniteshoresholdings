@include('auth.partials.marketing-card-styles')

<section class="guest-flow-page" aria-labelledby="login-otp-title">
    <div class="guest-flow-card">
        <h1 id="login-otp-title">Enter your verification code</h1>
        <p>We sent a one-time code to your email address. Enter the code below to securely complete your login.</p>

        @if(session('message'))
            <div class="guest-flow-message" role="alert">{{ session('message') }}</div>
        @endif

        <form method="POST" action="{{ route('login.otp.verify') }}">
            @csrf

            <label for="token">One-Time Code</label>
            <input class="guest-flow-code" id="token" type="text" name="token" value="{{ old('token') }}" required autofocus inputmode="numeric" autocomplete="one-time-code" aria-describedby="token-help">
            <small id="token-help">Enter the code exactly as it appears in your email.</small>
            @error('token')<span class="guest-flow-error">{{ $message }}</span>@enderror

            <div class="guest-flow-actions">
                <button class="button--primary" type="submit">Verify and Log In</button>
                <a class="button--navy-outline" href="{{ route('login') }}">Back to Login</a>
            </div>
        </form>
    </div>
</section>
