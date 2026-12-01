@php
    $step1Fields = ['full_name', 'email', 'phone', 'password', 'password_confirmation'];
    $step2Fields = ['company_name', 'industry', 'location', 'description', 'website'];

    $initialStep = $errors->hasAny($step1Fields) ? 1 : ($errors->hasAny($step2Fields) ? 2 : 1);
@endphp

<x-portal.auth-layout
    page-title="Register your company"
    eyebrow="For employers"
    aside-title="Find the right talent for your team."
    aside-description="Create your company account, publish openings directly after approval, and review applicants in one place."
    asset="images/company-office.png"
    :points="[
        ['title' => '01 · Verified company profile', 'body' => 'Your registration is reviewed by an admin once your email is verified.'],
        ['title' => '02 · Publish roles directly', 'body' => 'Manage open positions, deadlines, and applicants from the Backoffice.'],
        ['title' => '03 · AI-assisted screening', 'body' => 'Review resume matching scores and feedback alongside every application.'],
    ]"
>
    <div class="portal-auth-panel">
        <header class="portal-auth-header">
            <p class="portal-auth-kicker">Company registration</p>
            <h1>Register your company</h1>
            <p class="portal-auth-subtitle">Your registration will be reviewed by an admin after you verify your email.</p>
        </header>

        <ol class="portal-steps" aria-label="Registration progress">
            <li class="portal-steps__item is-active" data-step-indicator="1">
                <span class="portal-steps__num">1</span>
                <span>Personal information</span>
            </li>
            <li class="portal-steps__item" data-step-indicator="2">
                <span class="portal-steps__num">2</span>
                <span>Company information</span>
            </li>
        </ol>

        <form
            method="POST"
            action="{{ route('company-owner.register.store') }}"
            class="portal-auth-form portal-steps-form"
            data-steps-form
            data-initial-step="{{ $initialStep }}"
            novalidate
        >
            @csrf

            {{-- Step 1: Personal information --}}
            <div class="portal-step-panel" data-step-panel="1">
                <x-portal.field
                    name="full_name"
                    label="Full name"
                    :value="old('full_name')"
                    :error="$errors->first('full_name')"
                    placeholder="Enter your full name"
                    autocomplete="name"
                />

                <x-portal.field
                    name="email"
                    label="Email address"
                    type="email"
                    :value="old('email')"
                    :error="$errors->first('email')"
                    placeholder="name@company.com"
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

                <button type="button" class="portal-btn portal-btn--primary portal-btn--full" data-step-next>
                    Continue
                </button>
            </div>

            {{-- Step 2: Company information --}}
            <div class="portal-step-panel" data-step-panel="2">
                <x-portal.field
                    name="company_name"
                    label="Company name"
                    :value="old('company_name')"
                    :error="$errors->first('company_name')"
                    placeholder="Enter your company name"
                    autocomplete="organization"
                />

                <x-portal.field
                    name="industry"
                    label="Industry"
                    :value="old('industry')"
                    :error="$errors->first('industry')"
                    placeholder="e.g. Software, Healthcare"
                />

                <x-portal.field
                    name="location"
                    label="Location"
                    :value="old('location')"
                    :error="$errors->first('location')"
                    placeholder="e.g. Cairo, Egypt"
                />

                <x-portal.field
                    name="website"
                    label="Website"
                    type="url"
                    :value="old('website')"
                    :error="$errors->first('website')"
                    placeholder="https://example.com"
                    :required="false"
                />

                <div class="portal-field{{ $errors->has('description') ? ' is-invalid' : '' }}">
                    <div class="portal-field__header">
                        <label class="portal-field__label" for="description">Company description</label>
                        <span class="portal-field__optional">Optional</span>
                    </div>
                    <div class="portal-field__control-wrap">
                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            maxlength="2000"
                            class="portal-field__input portal-field__textarea"
                            placeholder="Tell candidates about your company"
                        >{{ old('description') }}</textarea>
                    </div>
                    @error('description')
                        <p class="portal-field__error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="portal-auth-btn-row">
                    <button type="button" class="portal-btn portal-btn--secondary" data-step-prev>
                        Back
                    </button>
                    <button type="submit" class="portal-btn portal-btn--primary" data-test="company-register-button">
                        Submit registration
                    </button>
                </div>
            </div>
        </form>

        <div class="portal-auth-footer">
            <p class="portal-auth-switch">
                Already registered?
                <a class="portal-link portal-link--strong" href="{{ route('login') }}">Log in</a>
            </p>

            <div class="portal-auth-meta-links">
                <a class="portal-link" href="{{ route('register') }}">Looking for a job? Create a Job Seeker account</a>
            </div>
        </div>
    </div>
</x-portal.auth-layout>
