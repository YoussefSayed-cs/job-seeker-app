<x-portal.auth-layout
    page-title="Create your account"
    eyebrow="Job Seeker"
    aside-title="Build one profile. Apply to verified teams."
    aside-description="Create your candidate account to search open positions, upload your resume, and track every application."
>
    <div class="portal-auth-panel">
        <header class="portal-auth-header">
            <p class="portal-auth-kicker">Job Seeker registration</p>
            <h1>Create your account</h1>
            <p class="portal-auth-subtitle">Complete your details below to start browsing and applying.</p>
        </header>

        @if (session('status'))
            <div class="portal-alert portal-alert--success" role="status">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('register.store') }}" class="portal-auth-form" novalidate>
            @csrf

            <x-portal.field
                name="full_name"
                label="Full name"
                :value="old('full_name')"
                :error="$errors->first('full_name')"
                placeholder="Enter your full name"
                autocomplete="name"
                autofocus
            />

            <x-portal.field
                name="email"
                label="Email address"
                type="email"
                :value="old('email')"
                :error="$errors->first('email')"
                placeholder="name@example.com"
                autocomplete="email"
            />

            <x-portal.field
                name="phone"
                label="Phone number"
                type="tel"
                :value="old('phone')"
                :error="$errors->first('phone')"
                placeholder="Enter your phone number"
                autocomplete="tel"
            />

            <x-portal.field
                name="password"
                label="Password"
                type="password"
                :error="$errors->first('password')"
                placeholder="Create a strong password"
                autocomplete="new-password"
                :passwordrules="\Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString()"
                :viewable="true"
            />

            <x-portal.field
                name="password_confirmation"
                label="Confirm password"
                type="password"
                :error="$errors->first('password_confirmation')"
                placeholder="Re-enter your password"
                autocomplete="new-password"
                :viewable="true"
            />

            <button type="submit" class="portal-btn portal-btn--primary portal-btn--full" data-test="register-user-button">
                Create account
            </button>
        </form>

        <div class="portal-auth-footer">
            <p class="portal-auth-switch">
                Already have an account?
                <a class="portal-link portal-link--strong" href="{{ route('login') }}">Log in</a>
            </p>

            <div class="portal-auth-meta-links">
                <a class="portal-link" href="{{ route('company-owner.register') }}">Hiring? Register your company</a>
            </div>
        </div>
    </div>
</x-portal.auth-layout>
