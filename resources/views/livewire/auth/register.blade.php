@php
    $siteName = config('app.name') === 'Laravel' ? 'Shagalni' : config('app.name');
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <title>Create Account | {{ $siteName }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="sh-auth-page">

    <main class="sh-register">

        {{-- LEFT BRANDING PANEL --}}
        <section class="sh-register-visual">

            <div class="sh-visual-overlay"></div>

            <div class="sh-visual-content">

                <a href="{{ route('home') }}" class="sh-brand">
                    <span class="sh-brand-icon">
                        <svg viewBox="0 0 32 32" fill="none">
                            <path d="M7 23.5 16 6l9 17.5M10.5 17h11"
                                  stroke="currentColor"
                                  stroke-width="2.6"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"/>
                            <circle cx="24.5" cy="8" r="2.5" fill="currentColor"/>
                        </svg>
                    </span>

                    <span>{{ $siteName }}<span class="sh-brand-dot">.</span></span>
                </a>

                <div class="sh-visual-copy">

                    <span class="sh-eyebrow">
                        YOUR NEXT CHAPTER STARTS HERE
                    </span>

                    <h1>
                        Join Shagalni<br>
                        as a <span>Job Seeker.</span>
                    </h1>

                    <p class="sh-visual-description">
                        Discover exciting opportunities and take the next
                        step in your career. Your future starts with one
                        simple step.
                    </p>

                    <div class="sh-feature-list">

                        <div class="sh-feature">
                            <span class="sh-feature-icon">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <circle cx="10.8" cy="10.8" r="6.8"/>
                                    <path d="m16 16 4.5 4.5M8 10.8h5.6M10.8 8v5.6"/>
                                </svg>
                            </span>
                            <span>Browse Top Jobs</span>
                        </div>

                        <div class="sh-feature">
                            <span class="sh-feature-icon">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M5 12.5 9.5 17 19 7"/>
                                </svg>
                            </span>
                            <span>Apply with Ease</span>
                        </div>

                        <div class="sh-feature">
                            <span class="sh-feature-icon">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <rect x="4" y="4" width="16" height="16" rx="3"/>
                                    <path d="M8 9h8M8 13h5M8 17h3"/>
                                </svg>
                            </span>
                            <span>Track Your Applications</span>
                        </div>

                    </div>
                </div>

                <div class="sh-visual-footer">
                    <span class="sh-footer-line"></span>
                    <span>Your Future Starts Here</span>
                </div>

            </div>
        </section>


        {{-- RIGHT REGISTRATION FORM --}}
        <section class="sh-register-form-section">

            <div class="sh-form-container">

                <div class="sh-mobile-brand">
                    <a href="{{ route('home') }}" class="sh-brand sh-brand-dark">
                        <span class="sh-brand-icon">
                            <svg viewBox="0 0 32 32" fill="none">
                                <path d="M7 23.5 16 6l9 17.5M10.5 17h11"
                                      stroke="currentColor"
                                      stroke-width="2.6"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"/>
                                <circle cx="24.5" cy="8" r="2.5" fill="currentColor"/>
                            </svg>
                        </span>
                        <span>{{ $siteName }}<span class="sh-brand-dot">.</span></span>
                    </a>
                </div>

                <div class="sh-form-heading">
                    <span class="sh-form-kicker">GET STARTED FOR FREE</span>

                    <h2>Create Your Account</h2>

                    <p>
                        Join our community and start your job search.
                    </p>
                </div>

                {{-- Session Status --}}
                <x-auth-session-status
                    class="sh-session-status"
                    :status="session('status')"
                />

                <form
                    method="POST"
                    action="{{ route('register.store') }}"
                    class="sh-registration-form"
                >
                    @csrf

                    {{-- Full Name --}}
                    <div class="sh-field">
                        <label for="full_name">Full Name</label>

                        <div class="sh-input-wrapper">
                            <svg viewBox="0 0 24 24" fill="none">
                                <circle cx="12" cy="8" r="3.5"/>
                                <path d="M5 20c.5-3.5 3.2-5.5 7-5.5s6.5 2 7 5.5"/>
                            </svg>

                            <input
                                id="full_name"
                                name="full_name"
                                type="text"
                                value="{{ old('full_name') }}"
                                placeholder="Enter your full name"
                                autocomplete="name"
                                required
                                autofocus
                            >
                        </div>

                        @error('full_name')
                            <span class="sh-field-error">{{ $message }}</span>
                        @enderror
                    </div>


                    {{-- Email --}}
                    <div class="sh-field">
                        <label for="email">Email Address</label>

                        <div class="sh-input-wrapper">
                            <svg viewBox="0 0 24 24" fill="none">
                                <rect x="3" y="5" width="18" height="14" rx="2"/>
                                <path d="m4 7 8 6 8-6"/>
                            </svg>

                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                placeholder="name@example.com"
                                autocomplete="email"
                                required
                            >
                        </div>

                        @error('email')
                            <span class="sh-field-error">{{ $message }}</span>
                        @enderror
                    </div>


                    {{-- Phone --}}
                    <div class="sh-field">
                        <label for="phone">Phone Number</label>

                        <div class="sh-input-wrapper">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M7 3h10a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/>
                                <path d="M10 17.5h4"/>
                            </svg>

                            <input
                                id="phone"
                                name="phone"
                                type="tel"
                                value="{{ old('phone') }}"
                                placeholder="Enter your phone number"
                                autocomplete="tel"
                                required
                            >
                        </div>

                        @error('phone')
                            <span class="sh-field-error">{{ $message }}</span>
                        @enderror
                    </div>


                    {{-- Password --}}
                    <div class="sh-field">
                        <label for="password">Password</label>

                        <div class="sh-input-wrapper">
                            <svg viewBox="0 0 24 24" fill="none">
                                <rect x="4" y="10" width="16" height="11" rx="2"/>
                                <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                            </svg>

                            <input
                                id="password"
                                name="password"
                                type="password"
                                placeholder="Create a strong password"
                                autocomplete="new-password"
                                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                                required
                            >

                            <button
                                type="button"
                                class="sh-password-toggle"
                                data-password-toggle="password"
                                aria-label="Show password"
                            >
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M2.5 12s3.3-6 9.5-6 9.5 6 9.5 6-3.3 6-9.5 6-9.5-6-9.5-6Z"/>
                                    <circle cx="12" cy="12" r="2.5"/>
                                </svg>
                            </button>
                        </div>

                        @error('password')
                            <span class="sh-field-error">{{ $message }}</span>
                        @enderror
                    </div>


                    {{-- Confirm Password --}}
                    <div class="sh-field">
                        <label for="password_confirmation">Confirm Password</label>

                        <div class="sh-input-wrapper">
                            <svg viewBox="0 0 24 24" fill="none">
                                <rect x="4" y="10" width="16" height="11" rx="2"/>
                                <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                            </svg>

                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                placeholder="Confirm your password"
                                autocomplete="new-password"
                                required
                            >

                            <button
                                type="button"
                                class="sh-password-toggle"
                                data-password-toggle="password_confirmation"
                                aria-label="Show password"
                            >
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M2.5 12s3.3-6 9.5-6 9.5 6 9.5 6-3.3 6-9.5 6-9.5-6-9.5-6Z"/>
                                    <circle cx="12" cy="12" r="2.5"/>
                                </svg>
                            </button>
                        </div>

                        @error('password_confirmation')
                            <span class="sh-field-error">{{ $message }}</span>
                        @enderror
                    </div>


                    {{-- Submit --}}
                    <button
                        type="submit"
                        class="sh-submit-button"
                        data-test="register-user-button"
                    >
                        <span>Create Account</span>

                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M5 12h14M13 6l6 6-6 6"/>
                        </svg>
                    </button>

                </form>


                <div class="sh-login-prompt">
                    Already have an account?
                    <a href="{{ route('login') }}">Sign In</a>
                </div>

                <div class="sh-form-bottom-note">
                    By creating an account, you agree to use Shagalni responsibly.
                </div>

            </div>
        </section>

    </main>


    <script>
        document.querySelectorAll('[data-password-toggle]').forEach((button) => {
            button.addEventListener('click', () => {
                const input = document.getElementById(button.dataset.passwordToggle);

                if (!input) return;

                const isPassword = input.type === 'password';

                input.type = isPassword ? 'text' : 'password';
                button.setAttribute(
                    'aria-label',
                    isPassword ? 'Hide password' : 'Show password'
                );
            });
        });
    </script>

</body>
</html>