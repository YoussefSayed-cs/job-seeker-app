<x-portal.auth-layout
    page-title="Forgot password"
    eyebrow="Password recovery"
    aside-title="Recover access to your Shagalni account."
    aside-description="We will send a secure, time-limited password reset link to your registered email address."
>
    <div class="portal-auth-panel">
        <header class="portal-auth-header">
            <p class="portal-auth-kicker">Password reset</p>
            <h1>Forgot your password?</h1>
            <p class="portal-auth-subtitle">Enter the email address associated with your account and we will send a reset link.</p>
        </header>

        @if (session('status'))
            <div class="portal-alert portal-alert--success" role="status">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="portal-auth-form" novalidate>
            @csrf

            <x-portal.field
                name="email"
                label="Email address"
                type="email"
                :value="old('email')"
                :error="$errors->first('email')"
                placeholder="name@example.com"
                autocomplete="email"
                autofocus
            />

            <button type="submit" class="portal-btn portal-btn--primary portal-btn--full" data-test="email-password-reset-link-button">
                Email password reset link
            </button>
        </form>

        <div class="portal-auth-footer">
            <p class="portal-auth-switch">
                Remembered your password?
                <a class="portal-link portal-link--strong" href="{{ route('login') }}">Return to log in</a>
            </p>
        </div>
    </div>
</x-portal.auth-layout>
