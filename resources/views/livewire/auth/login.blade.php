<x-portal.auth-layout
    page-title="Log in"
    eyebrow="Sign in"
    aside-title="Pick up your search right where you left off."
    aside-description="Access your saved roles, check application status updates, and manage your resume in one place."
>
    <div class="portal-auth-panel">
        <header class="portal-auth-header">
            <p class="portal-auth-kicker">Account access</p>
            <h1>Log in to Shagalni</h1>
            <p class="portal-auth-subtitle">Enter your email address and password to continue.</p>
        </header>

        @if (session('status'))
            <div class="portal-alert portal-alert--success" role="status">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="portal-auth-form" novalidate>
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

            <x-portal.field
                name="password"
                label="Password"
                type="password"
                :error="$errors->first('password')"
                placeholder="Enter your password"
                autocomplete="current-password"
                :viewable="true"
            />

            <div class="portal-auth-options">
                <label class="portal-checkbox">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                    <span>Keep me signed in</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="portal-link" href="{{ route('password.request') }}">Forgot password?</a>
                @endif
            </div>

            <button type="submit" class="portal-btn portal-btn--primary portal-btn--full" data-test="login-button">
                Log in
            </button>
        </form>

        <div class="portal-auth-footer">
            <p class="portal-auth-switch">
                New to Shagalni?
                <a class="portal-link portal-link--strong" href="{{ route('register') }}">Create an account</a>
            </p>

            <div class="portal-auth-meta-links">
                <a class="portal-link" href="{{ route('company-owner.register') }}">Hiring? Register your company</a>
                <a class="portal-link" href="{{ route('account-reactivation.create') }}">Reactivate a deactivated account</a>
            </div>
        </div>
    </div>
</x-portal.auth-layout>
