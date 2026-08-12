@include('auth.partials.marketing-card-styles')

<section class="guest-flow-page" aria-labelledby="forgot-password-title">
    <div class="guest-flow-card">
        <h1 id="forgot-password-title">Reset your password</h1>
        <p>Enter the email address associated with your account and we will send you a secure password reset link.</p>

        @if(session('status'))
            <div class="guest-flow-status" role="status">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <label for="email">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email">
            @error('email')<span class="guest-flow-error">{{ $message }}</span>@enderror

            <div class="guest-flow-actions">
                <button class="button--primary" type="submit">Email Password Reset Link</button>
                <a class="button--navy-outline" href="{{ route('login') }}">Back to Login</a>
            </div>
        </form>
    </div>
</section>
