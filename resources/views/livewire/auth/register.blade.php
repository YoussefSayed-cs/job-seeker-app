<x-registration.layout
    page-title="Create your account"
    variant="seeker"
    eyebrow="Get started for free"
    heading-lead="Your next chapter starts"
    heading-accent="here."
    description="Create your account to discover roles that fit you and apply in a few clicks."
    :features="[
        ['icon' => 'search',    'label' => 'Find opportunities that match your skills'],
        ['icon' => 'clipboard', 'label' => 'Build your professional profile'],
        ['icon' => 'growth',    'label' => 'Take the next step in your career'],
    ]"
    tagline="Join Shagalni as a Job Seeker"
    asset="images/job-seeker-workspace.png"
>
    <div class="auth-card">
        <x-registration.brand class="auth-mobile-brand" />

        <header class="auth-heading">
            <span class="auth-kicker">Job Seeker</span>
            <h2>Create your account</h2>
            <p>Join Shagalni and start your job search.</p>
        </header>

        @if (session('status'))
            <div class="auth-alert auth-alert--success" role="status">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('register.store') }}" class="auth-form" novalidate>
            @csrf

            <x-registration.field name="full_name" label="Full name" icon="user"
                :value="old('full_name')" :error="$errors->first('full_name')"
                placeholder="Enter your full name" autocomplete="name" autofocus />

            <x-registration.field name="email" label="Email address" type="email" icon="mail"
                :value="old('email')" :error="$errors->first('email')"
                placeholder="name@example.com" autocomplete="email" />

            <x-registration.field name="phone" label="Phone number" type="tel" icon="phone"
                :value="old('phone')" :error="$errors->first('phone')"
                placeholder="Enter your phone number" autocomplete="tel" />

            <x-registration.field name="password" label="Password" type="password" icon="lock"
                :error="$errors->first('password')"
                placeholder="Create a strong password" autocomplete="new-password"
                :passwordrules="\Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString()"
                :viewable="true" />

            <x-registration.field name="password_confirmation" label="Confirm password" type="password" icon="lock"
                :error="$errors->first('password_confirmation')"
                placeholder="Re-enter your password" autocomplete="new-password"
                :viewable="true" />

            <button type="submit" class="auth-button" data-test="register-user-button">
                <span>Create account</span>
                <x-registration.icon name="arrow" />
            </button>
        </form>

        <p class="auth-switch">
            Already have an account?
            <a class="auth-link" href="{{ route('login') }}">Log in</a>
        </p>

        <div class="auth-footer-links">
            <a class="auth-link" href="{{ route('company-owner.register') }}">Hiring? Register your company</a>
        </div>
    </div>
</x-registration.layout>