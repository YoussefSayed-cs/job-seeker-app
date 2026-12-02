@php
    $appName = config('app.name');
    $siteName = in_array($appName, ['Laravel', 'job-seeker-app', ''], true) ? 'Shagalni' : $appName;
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Welcome') }} · {{ $siteName }}</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="portal-home">
    <a class="portal-skip-link" href="#main-content">Skip to main content</a>

    <header class="portal-header">
        <div class="portal-container portal-header__inner">
            <div class="portal-header__left">
                <a class="portal-wordmark" href="{{ route('home') }}">{{ $siteName }}<span>.</span></a>

                <nav class="portal-nav" aria-label="Primary navigation">
                    <a href="{{ auth()->check() ? route('jobs.search') : route('login') }}">Browse jobs</a>
                    <a href="{{ route('company-owner.register') }}">For employers</a>
                </nav>
            </div>

            <div class="portal-header__actions">
                @auth
                    <a class="portal-btn portal-btn--primary portal-btn--sm" href="{{ auth()->user()?->role === \Shagalni\Shared\Enums\UserRole::CompanyOwner ? route('profile.edit') : route('jobs.search') }}">
                        {{ auth()->user()?->role === \Shagalni\Shared\Enums\UserRole::CompanyOwner ? 'My profile' : 'Browse jobs' }}
                    </a>
                @else
                    @if (Route::has('login'))
                        <a class="portal-nav-link" href="{{ route('login') }}">Log in</a>
                    @endif
                    @if (Route::has('register'))
                        <a class="portal-btn portal-btn--primary portal-btn--sm" href="{{ route('register') }}">Create account</a>
                    @endif
                @endauth
            </div>

            <button
                class="portal-menu-toggle"
                type="button"
                data-menu-toggle
                aria-expanded="false"
                aria-controls="mobile-navigation"
                aria-label="Open navigation"
            >Menu</button>
        </div>

        <nav class="portal-mobile-nav" id="mobile-navigation" aria-label="Mobile navigation" data-mobile-nav>
            <div class="portal-container portal-mobile-nav__inner">
                <a href="{{ auth()->check() ? route('jobs.search') : route('login') }}">Browse jobs</a>
                <a href="{{ route('company-owner.register') }}">For employers</a>
                <div class="portal-mobile-nav__actions">
                    @auth
                        <a class="portal-btn portal-btn--primary portal-btn--full" href="{{ auth()->user()?->role === \Shagalni\Shared\Enums\UserRole::CompanyOwner ? route('profile.edit') : route('jobs.search') }}">
                            {{ auth()->user()?->role === \Shagalni\Shared\Enums\UserRole::CompanyOwner ? 'My profile' : 'Browse jobs' }}
                        </a>
                    @else
                        @if (Route::has('login'))
                            <a class="portal-btn portal-btn--secondary portal-btn--full" href="{{ route('login') }}">Log in</a>
                        @endif
                        @if (Route::has('register'))
                            <a class="portal-btn portal-btn--primary portal-btn--full" href="{{ route('register') }}">Create account</a>
                        @endif
                    @endauth
                </div>
            </div>
        </nav>
    </header>

    <main id="main-content" class="portal-welcome-main">
        <section class="portal-welcome-hero" aria-labelledby="hero-title">
            <img
                class="portal-welcome-hero__bg"
                src="{{ asset('images/welcome-team.png') }}"
                alt=""
                aria-hidden="true"
            >
            <div class="portal-welcome-hero__scrim" aria-hidden="true"></div>

            <div class="portal-container portal-welcome-hero__container">
                <div class="portal-welcome-hero__content">
                    <div class="portal-welcome-hero__kicker portal-anim portal-anim--1">
                        <span class="portal-welcome-hero__kicker-dot" aria-hidden="true"></span>
                        <span>Welcome to {{ $siteName }}</span>
                    </div>
                    <h1 id="hero-title" class="portal-anim portal-anim--2">
                        Your next career move <span class="portal-welcome-hero__accent">starts here.</span>
                    </h1>
                    <p class="portal-welcome-hero__lead portal-anim portal-anim--3">
                        Welcome to a calmer, clearer recruitment platform. Build your profile once, discover verified roles that match your experience, and follow every application with confidence.
                    </p>

                    <div class="portal-welcome-hero__actions portal-anim portal-anim--4">
                        @auth
                            <a class="portal-btn portal-btn--primary portal-btn--lg" href="{{ auth()->user()?->role === \Shagalni\Shared\Enums\UserRole::CompanyOwner ? route('profile.edit') : route('jobs.search') }}">
                                <span>{{ auth()->user()?->role === \Shagalni\Shared\Enums\UserRole::CompanyOwner ? 'My profile' : 'Browse all jobs' }}</span>
                                <svg class="portal-btn__icon" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" />
                                </svg>
                            </a>
                            <a class="portal-btn portal-btn--light portal-btn--lg" href="{{ route('applications.index') }}">My applications</a>
                        @else
                            @if (Route::has('register'))
                                <a class="portal-btn portal-btn--primary portal-btn--lg" href="{{ route('register') }}">
                                    <span>Create candidate profile</span>
                                    <svg class="portal-btn__icon" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" />
                                    </svg>
                                </a>
                            @endif
                            <a class="portal-btn portal-btn--light portal-btn--lg" href="{{ route('company-owner.register') }}">Register your company</a>
                        @endauth
                    </div>

                    <ul class="portal-welcome-hero__highlights portal-anim portal-anim--5" aria-label="Platform highlights">
                        <li>
                            <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                            </svg>
                            <span>Verified employers</span>
                        </li>
                        <li>
                            <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                            </svg>
                            <span>Live application tracking</span>
                        </li>
                        <li>
                            <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                            </svg>
                            <span>One-click resume &amp; profile</span>
                        </li>
                    </ul>
                </div>
            </div>
        </section>
    </main>

    <footer class="portal-footer portal-footer--compact">
        <div class="portal-container portal-footer--compact__inner">
            <span>© {{ now()->year }} {{ $siteName }}. All rights reserved.</span>
            <nav class="portal-footer--compact__links" aria-label="Footer navigation">
                @guest
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}">Log in</a>
                    @endif
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}">Create account</a>
                    @endif
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">Reset password</a>
                    @endif
                @else
                    <a href="{{ route('jobs.search') }}">Browse jobs</a>
                    <a href="{{ route('applications.index') }}">My applications</a>
                    <a href="{{ route('profile.edit') }}">My profile</a>
                @endguest
                <a href="{{ route('company-owner.register') }}">For employers</a>
            </nav>
        </div>
    </footer>
</body>
</html>
