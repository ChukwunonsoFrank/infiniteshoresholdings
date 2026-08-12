@include('auth.partials.marketing-card-styles')

<section class="guest-flow-page" aria-labelledby="verification-title">
    <div class="guest-flow-card">
        <h1 id="verification-title">Verify your email</h1>
        <p>Use the verification link we emailed you to confirm your address. Your account details are sent separately.</p>

        @if(session('status') === 'verification-link-sent')
            <div class="guest-flow-status" role="status">A new verification link has been sent to your email address.</div>
        @endif

        <div class="guest-flow-actions">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button class="button--primary" type="submit">Resend Verification Email</button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="button--navy-outline" type="submit">Log Out</button>
            </form>
        </div>
    </div>
</section>
