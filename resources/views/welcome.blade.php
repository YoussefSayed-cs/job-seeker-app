@php
    $siteName = config('app.name') === 'Laravel' ? 'Shagalni' : config('app.name');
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
                    <p class="portal-welcome-hero__kicker portal-anim portal-anim--1">Welcome to {{ $siteName }}</p>
                    <h1 id="hero-title" class="portal-anim portal-anim--2">
                        Your next career move starts here.
                    </h1>
                    <p class="portal-welcome-hero__lead portal-anim portal-anim--3">
                        Welcome to a calmer, clearer recruitment platform. Build your profile once, discover verified roles that match your experience, and follow every application with confidence.
                    </p>

                    <form
                        method="GET"
                        action="{{ route('jobs.search') }}"
                        class="portal-search-form portal-anim portal-anim--4"
                        role="search"
                        aria-label="Search jobs"
                    >
                        <div class="portal-search-form__field">
                            <label for="search-title">Job title or keyword</label>
                            <input
                                id="search-title"
                                name="title"
                                type="text"
                                placeholder="e.g. Product Designer, Backend Engineer"
                                autocomplete="off"
                            >
                        </div>

                        <div class="portal-search-form__field portal-search-form__field--bordered">
                            <label for="search-location">Location</label>
                            <input
                                id="search-location"
                                name="location"
                                type="text"
                                placeholder="e.g. Cairo, Remote"
                                autocomplete="off"
                            >
                        </div>

                        <div class="portal-search-form__submit">
                            <button type="submit" class="portal-btn portal-btn--primary portal-btn--lg portal-btn--full">
                                Search jobs
                            </button>
                        </div>
                    </form>

                    <div class="portal-welcome-hero__actions portal-anim portal-anim--5">
                        @auth
                            <a class="portal-btn portal-btn--primary" href="{{ auth()->user()?->role === \Shagalni\Shared\Enums\UserRole::CompanyOwner ? route('profile.edit') : route('jobs.search') }}">
                                {{ auth()->user()?->role === \Shagalni\Shared\Enums\UserRole::CompanyOwner ? 'My profile' : 'Browse all jobs' }}
                            </a>
                            <a class="portal-btn portal-btn--light" href="{{ route('applications.index') }}">My applications</a>
                        @else
                            @if (Route::has('register'))
                                <a class="portal-btn portal-btn--primary" href="{{ route('register') }}">Create candidate profile</a>
                            @endif
                            <a class="portal-btn portal-btn--light" href="{{ route('company-owner.register') }}">Register your company</a>
                        @endauth
                    </div>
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
