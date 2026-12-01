<x-portal.auth-layout
    page-title="Email verification"
    eyebrow="Account verification"
    aside-title="Verify your email before submitting applications."
    aside-description="Email verification protects your account and ensures you receive status updates from employers."
>
    <div class="portal-auth-panel">
        <header class="portal-auth-header">
            <p class="portal-auth-kicker">Step 2 of 2</p>
            <h1>Verify your email address</h1>
            <p class="portal-auth-subtitle">
                We sent a verification link to your registered email address. Open the link in that email to activate applications.
            </p>
        </header>

        @if (session('status') == 'verification-link-sent')
            <div class="portal-alert portal-alert--success" role="status">
                A new verification link has been sent to the email address you provided during registration.
            </div>
        @endif

        <div class="portal-auth-actions-stack">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="portal-btn portal-btn--primary portal-btn--full">
                    Resend verification email
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="portal-btn portal-btn--secondary portal-btn--full" data-test="logout-button">
                    Log out
                </button>
            </form>
        </div>

        <div class="portal-auth-footer">
            <p class="portal-auth-note">
                You can browse your dashboard while unverified, but email verification is required before applying to jobs.
            </p>
        </div>
    </div>
</x-portal.auth-layout>
