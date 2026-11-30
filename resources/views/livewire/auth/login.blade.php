<x-registration.layout
    page-title="Log in"
    variant="seeker"
    eyebrow="Welcome back"
    heading-lead="Find opportunities that"
    heading-accent="match your skills."
    description="Sign in to build your professional profile and take the next step in your career."
    :features="[
        ['icon' => 'search',    'label' => 'Find opportunities that match your skills'],
        ['icon' => 'clipboard', 'label' => 'Build your professional profile'],
        ['icon' => 'growth',    'label' => 'Take the next step in your career'],
    ]"
    tagline="Your next chapter starts here"
    asset="images/job-seeker-workspace.png"
>
    <div class="auth-card">
        <x-registration.brand class="auth-mobile-brand" />

        <header class="auth-heading">
            <span class="auth-kicker">Welcome back</span>
            <h2>Log in to your account</h2>
            <p>Enter your email and password to continue.</p>
        </header>

        @if (session('status'))
            <div class="auth-alert auth-alert--success" role="status">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="auth-form" novalidate>
            @csrf

            <x-registration.field
                name="email"
                label="Email address"
                type="email"
                icon="mail"
                :value="old('email')"
                :error="$errors->first('email')"
                placeholder="name@example.com"
                autocomplete="email"
                autofocus
            />

            <x-registration.field
                name="password"
                label="Password"
                type="password"
                icon="lock"
                :error="$errors->first('password')"
                placeholder="Enter your password"
                autocomplete="current-password"
                :viewable="true"
            />

            <div class="auth-row">
                <label class="auth-check">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                    <span>Remember me</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="auth-link" href="{{ route('password.request') }}">Forgot password?</a>
                @endif
            </div>

            <button type="submit" class="auth-button" data-test="login-button">
                <span>Log in</span>
                <x-registration.icon name="arrow" />
            </button>
        </form>

        <p class="auth-switch">
            Don't have an account?
            <a class="auth-link" href="{{ route('register') }}">Sign up</a>
        </p>

        <div class="auth-footer-links">
            <a class="auth-link" href="{{ route('company-owner.register') }}">Hiring? Register your company</a>
            <a class="auth-link" href="{{ route('account-reactivation.create') }}">Reactivate a deactivated account</a>
        </div>
    </div>
</x-registration.layout>