@php
    $step1Fields = ['full_name', 'email', 'phone', 'password', 'password_confirmation'];
    $step2Fields = ['company_name', 'industry', 'location', 'description', 'website'];

    $initialStep = $errors->hasAny($step1Fields) ? 1 : ($errors->hasAny($step2Fields) ? 2 : 1);
@endphp

<x-registration.layout
    page-title="Register your company"
    variant="company"
    eyebrow="For employers"
    heading-lead="Find the right"
    heading-accent="talent"
    heading-tail="for your team."
    description="Create your company account, publish openings, and review applicants in one place."
    :features="[
        ['icon' => 'search',    'label' => 'Find the right talent'],
        ['icon' => 'briefcase', 'label' => 'Publish job opportunities'],
        ['icon' => 'users',     'label' => 'Connect with qualified candidates'],
    ]"
    tagline="Hire with confidence"
    asset="images/company-office.png"
>
    <div class="auth-card auth-card--wide">
        <x-registration.brand class="auth-mobile-brand" />

        <header class="auth-heading">
            <span class="auth-kicker">Company registration</span>
            <h2>Register your company</h2>
            <p>Your registration will be reviewed by an admin after you verify your email.</p>
        </header>

        <ol class="auth-steps" aria-label="Registration progress">
            <li class="auth-steps__item is-active" data-step-indicator="1">
                <span class="auth-steps__num">1</span> Personal information
            </li>
            <li class="auth-steps__item" data-step-indicator="2">
                <span class="auth-steps__num">2</span> Company information
            </li>
        </ol>

        <form method="POST" action="{{ route('company-owner.register.store') }}"
              class="auth-form auth-steps-form" data-steps-form data-initial-step="{{ $initialStep }}" novalidate>
            @csrf

            {{-- Step 1: Personal information --}}
            <div class="auth-step-panel" data-step-panel="1">
                <x-registration.field name="full_name" label="Full name" icon="user"
                    :value="old('full_name')" :error="$errors->first('full_name')"
                    placeholder="Enter your full name" autocomplete="name" />

                <x-registration.field name="email" label="Email address" type="email" icon="mail"
                    :value="old('email')" :error="$errors->first('email')"
                    placeholder="name@company.com" autocomplete="email" />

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

                <button type="button" class="auth-button" data-step-next>
                    <span>Continue</span>
                    <x-registration.icon name="arrow" />
                </button>
            </div>

            {{-- Step 2: Company information --}}
            <div class="auth-step-panel" data-step-panel="2">
                <x-registration.field name="company_name" label="Company name" icon="building"
                    :value="old('company_name')" :error="$errors->first('company_name')"
                    placeholder="Enter your company name" autocomplete="organization" />

                <x-registration.field name="industry" label="Industry" icon="briefcase"
                    :value="old('industry')" :error="$errors->first('industry')"
                    placeholder="e.g. Software, Healthcare" />

                <x-registration.field name="location" label="Location" icon="pin"
                    :value="old('location')" :error="$errors->first('location')"
                    placeholder="e.g. Cairo, Egypt" />

                <x-registration.field name="website" label="Website" type="url" icon="globe"
                    :value="old('website')" :error="$errors->first('website')"
                    placeholder="https://example.com" :required="false" />

                <div class="registration-field{{ $errors->has('description') ? ' is-invalid' : '' }}">
                    <label class="registration-field__label" for="description">
                        Company description <span>Optional</span>
                    </label>
                    <div class="registration-control-wrap registration-control-wrap--top">
                        <x-registration.icon name="clipboard" class="registration-control-icon" />
                        <textarea id="description" name="description" rows="4" maxlength="2000"
                                  class="registration-control registration-control--textarea"
                                  placeholder="Tell candidates about your company">{{ old('description') }}</textarea>
                    </div>
                    @error('description')
                        <p class="registration-field__error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="auth-button-row">
                    <button type="button" class="auth-button auth-button--ghost" data-step-prev>
                        <span>Back</span>
                    </button>
                    <button type="submit" class="auth-button" data-test="company-register-button">
                        <span>Submit registration</span>
                        <x-registration.icon name="arrow" />
                    </button>
                </div>
            </div>
        </form>

        <p class="auth-switch">
            Already registered?
            <a class="auth-link" href="{{ route('login') }}">Log in</a>
        </p>

        <div class="auth-footer-links">
            <a class="auth-link" href="{{ route('register') }}">Looking for a job? Create a Job Seeker account</a>
        </div>
    </div>
</x-registration.layout>