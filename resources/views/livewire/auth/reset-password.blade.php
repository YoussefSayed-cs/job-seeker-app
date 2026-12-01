<x-portal.auth-layout
    page-title="Reset password"
    eyebrow="Password recovery"
    aside-title="Set a new password for your account."
    aside-description="Choose a strong password that you have not used before to keep your profile and applications secure."
>
    <div class="portal-auth-panel">
        <header class="portal-auth-header">
            <p class="portal-auth-kicker">Create new password</p>
            <h1>Reset your password</h1>
            <p class="portal-auth-subtitle">Confirm your email address and enter your new password below.</p>
        </header>

        @if (session('status'))
            <div class="portal-alert portal-alert--success" role="status">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('password.update') }}" class="portal-auth-form" novalidate>
            @csrf

            <input type="hidden" name="token" value="{{ request()->route('token') }}">

            <x-portal.field
                name="email"
                label="Email address"
                type="email"
                :value="old('email', request('email'))"
                :error="$errors->first('email')"
                placeholder="name@example.com"
                autocomplete="email"
            />

            <x-portal.field
                name="password"
                label="New password"
                type="password"
                :error="$errors->first('password')"
                placeholder="Enter your new password"
                autocomplete="new-password"
                :passwordrules="\Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString()"
                :viewable="true"
            />

            <x-portal.field
                name="password_confirmation"
                label="Confirm new password"
                type="password"
                :error="$errors->first('password_confirmation')"
                placeholder="Re-enter your new password"
                autocomplete="new-password"
                :viewable="true"
            />

            <button type="submit" class="portal-btn portal-btn--primary portal-btn--full" data-test="reset-password-button">
                Reset password
            </button>
        </form>

        <div class="portal-auth-footer">
            <p class="portal-auth-switch">
                <a class="portal-link portal-link--strong" href="{{ route('login') }}">Return to log in</a>
            </p>
        </div>
    </div>
</x-portal.auth-layout>
