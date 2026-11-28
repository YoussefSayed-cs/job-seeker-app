@php($siteName = config('app.name') === 'Laravel' ? 'Shagalni' : config('app.name'))
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <title>{{ __('Welcome') }} · {{ $siteName }}</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        (() => {
            const saved = localStorage.getItem('shagalni-theme');
            const theme = saved || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            document.documentElement.dataset.theme = theme;
        })();
    </script>
</head>
<body class="landing-page">
    <a class="skip-link" href="#main">Skip to content</a>
    <header class="site-header">
        <div class="nav-shell">
            <a class="brand" href="{{ route('home') }}" aria-label="{{ $siteName }} home">
                <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none"><path d="M7 23.5 16 6l9 17.5M10.5 17h11" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/><circle cx="24.5" cy="8" r="2.5" fill="currentColor"/></svg></span>
                <span>{{ $siteName }}<span class="brand-period">.</span></span>
            </a>
            <nav class="main-nav" aria-label="Main navigation">
                <a href="#opportunities">Find a job</a>
                <a href="#how-it-works">How it works</a>
                <a href="#about">About us</a>
            </nav>
            <div class="nav-actions">
                <button class="theme-toggle" type="button" data-theme-toggle aria-label="Switch to dark mode" title="Switch theme">
                    <svg class="sun-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg>
                    <svg class="moon-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.2 15.6A8.6 8.6 0 0 1 8.4 3.8 8.7 8.7 0 1 0 20.2 15.6Z"/></svg>
                    <span class="theme-label">Dark</span>
                </button>
                @auth
                    <a class="button button-small button-primary" href="{{ route('dashboard') }}">My dashboard <span aria-hidden="true">↗</span></a>
                @else
                    @if (Route::has('login'))
                        <a class="login-link" href="{{ route('login') }}">Log in</a>
                    @endif
                    @if (Route::has('register'))
                        <a class="button button-small button-primary" href="{{ route('register') }}">Get started <span aria-hidden="true">↗</span></a>
                    @endif
                @endauth
            </div>
            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-navigation" aria-label="Open navigation" data-menu-toggle><span></span><span></span></button>
        </div>
        <nav class="mobile-nav" id="mobile-navigation" aria-label="Mobile navigation" data-mobile-nav>
            <a href="#opportunities">Find a job</a><a href="#how-it-works">How it works</a><a href="#about">About us</a>
            @auth
                <a href="{{ route('dashboard') }}">My dashboard</a>
            @endauth
            @guest
                @if (Route::has('login'))<a href="{{ route('login') }}">Log in</a>@endif
                @if (Route::has('register'))<a href="{{ route('register') }}">Create an account</a>@endif
            @endguest
        </nav>
    </header>

    <main id="main">
        <section class="hero-section" aria-labelledby="hero-title">
            <div class="hero-shell">
                <div class="hero-copy">
                    <div class="eyebrow"><span class="eyebrow-dot"></span> Your next chapter starts here</div>
                    <h1 id="hero-title">Work that moves<br>you <span>forward.</span></h1>
                    <p class="hero-description">Find a role where your ambition meets opportunity. A more thoughtful way to discover work you’ll love.</p>
                    <form class="hero-search" method="GET" action="{{ route('jobs.search') }}" aria-label="Search job opportunities">
                        <label class="search-field"><span class="search-field-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></svg></span><span class="search-field-content"><span class="search-label">What are you looking for?</span><input type="search" name="title" maxlength="255" placeholder="Job title or keyword"></span></label>
                        <span class="search-divider" aria-hidden="true"></span>
                        <label class="search-field location-field"><span class="search-field-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M19 10.2c0 5-7 10.3-7 10.3S5 15.2 5 10.2a7 7 0 1 1 14 0Z"/><circle cx="12" cy="10" r="2.2"/></svg></span><span class="search-field-content"><span class="search-label">Where?</span><input type="search" name="location" maxlength="255" placeholder="City or remote"></span></label>
                        <button class="search-submit" type="submit"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></svg><span>Search jobs</span></button>
                    </form>
                    <p class="search-hint">Search by role or location to find your next opportunity.</p>
                    <div class="hero-actions">
                        @guest
                            @if (Route::has('register'))<a class="button button-hero button-large" href="{{ route('register') }}">Create your profile <span aria-hidden="true">↗</span></a>@endif
                        @else
                            <a class="button button-hero button-large" href="{{ route('dashboard') }}">Go to your dashboard <span aria-hidden="true">↗</span></a>
                        @endguest
                        <a class="hero-text-link" href="#how-it-works">See how it works <span aria-hidden="true">↓</span></a>
                    </div>
                    <div class="hero-proof"><span class="proof-line"></span><p><strong>A career search built around you</strong><br><span>Take the next step on your terms.</span></p></div>
                </div>
                <div class="hero-side-note"><span class="hero-note-mark">✳</span><span>Good work<br>starts with a<br>good fit.</span></div>
                <span class="hero-image-credit">A brighter future is a team effort.</span>
            </div>
        </section>

        <section class="highlights-section" aria-labelledby="highlights-title">
            <div class="section-shell">
                <div class="section-heading"><div><p class="section-kicker">A search that works for you</p><h2 id="highlights-title">More clarity at every step.</h2></div><p class="section-intro">Everything you need to move from “what if?” to “what’s next?”</p></div>
                <div class="highlight-grid">
                    <article class="highlight-card"><span class="highlight-icon icon-indigo" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5M8 10.8h5.6M10.8 8v5.6"/></svg></span><span class="highlight-index">01 / DISCOVER</span><h3>Find the right opening</h3><p>Search public opportunities by role and location, then explore the details at your own pace.</p></article>
                    <article class="highlight-card"><span class="highlight-icon icon-mint" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M6 4.5h12a2 2 0 0 1 2 2v13l-8-4-8 4v-13a2 2 0 0 1 2-2Z"/><path d="M9 8h6"/></svg></span><span class="highlight-index">02 / SHORTLIST</span><h3>Keep promising roles close</h3><p>Save jobs that catch your eye and return to your shortlist when you’re ready.</p></article>
                    <article class="highlight-card"><span class="highlight-icon icon-lilac" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M7 3.5h7l4 4v13H7a2 2 0 0 1-2-2v-13a2 2 0 0 1 2-2Z"/><path d="M14 3.5v5h5M8.5 13h7M8.5 16.5h5"/></svg></span><span class="highlight-index">03 / PREPARE</span><h3>Put your experience forward</h3><p>Build your profile and manage your resume in one place, ready for the roles you choose.</p></article>
                    <article class="highlight-card"><span class="highlight-icon icon-sand" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 5h14v14H5zM8.5 9h7M8.5 12h7M8.5 15h4"/><path d="m15.5 16 1.5 1.5 3-3"/></svg></span><span class="highlight-index">04 / MOVE FORWARD</span><h3>Stay on top of your search</h3><p>Follow your applications and see your next steps from your personal dashboard.</p></article>
                </div>
            </div>
        </section>

        <section class="featured-section" id="opportunities" aria-labelledby="opportunities-title">
            <div class="section-shell">
                <div class="section-heading featured-heading"><div><p class="section-kicker">A glimpse of what’s possible</p><h2 id="opportunities-title">Find work worth moving for.</h2></div><a href="{{ auth()->check() ? route('jobs.search') : (Route::has('login') ? route('login') : '#') }}" class="subtle-link">Explore all opportunities <span aria-hidden="true">↗</span></a></div>
                <p class="preview-note"><span class="preview-dot"></span> Example opportunities · Listings are illustrative previews</p>
                <div class="featured-grid">
                    <article class="job-card"><div class="job-card-top"><span class="company-monogram company-aster">A</span><span class="job-kind">FULL-TIME</span></div><div class="job-company">Aster Studio</div><h3>Product Designer</h3><div class="job-meta"><span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 10.2c0 5-7 10.3-7 10.3S5 15.2 5 10.2a7 7 0 1 1 14 0Z"/><circle cx="12" cy="10" r="2.2"/></svg>Cairo, Egypt</span><span>Hybrid</span></div><div class="job-card-bottom"><span class="job-salary">EGP 35k–50k <small>/ month</small></span><a href="{{ auth()->check() ? route('jobs.search') : (Route::has('login') ? route('login') : '#') }}" aria-label="Browse opportunities like Product Designer at Aster Studio">View roles <span aria-hidden="true">↗</span></a></div></article>
                    <article class="job-card"><div class="job-card-top"><span class="company-monogram company-north">N</span><span class="job-kind">FULL-TIME</span></div><div class="job-company">Northstar Digital</div><h3>Frontend Engineer</h3><div class="job-meta"><span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 10.2c0 5-7 10.3-7 10.3S5 15.2 5 10.2a7 7 0 1 1 14 0Z"/><circle cx="12" cy="10" r="2.2"/></svg>Remote</span><span>Flexible hours</span></div><div class="job-card-bottom"><span class="job-salary">EGP 40k–60k <small>/ month</small></span><a href="{{ auth()->check() ? route('jobs.search') : (Route::has('login') ? route('login') : '#') }}" aria-label="Browse opportunities like Frontend Engineer at Northstar Digital">View roles <span aria-hidden="true">↗</span></a></div></article>
                    <article class="job-card"><div class="job-card-top"><span class="company-monogram company-field">F</span><span class="job-kind">FULL-TIME</span></div><div class="job-company">Fieldnote People</div><h3>People Operations Associate</h3><div class="job-meta"><span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 10.2c0 5-7 10.3-7 10.3S5 15.2 5 10.2a7 7 0 1 1 14 0Z"/><circle cx="12" cy="10" r="2.2"/></svg>Giza, Egypt</span><span>On-site</span></div><div class="job-card-bottom"><span class="job-salary">EGP 22k–30k <small>/ month</small></span><a href="{{ auth()->check() ? route('jobs.search') : (Route::has('login') ? route('login') : '#') }}" aria-label="Browse opportunities like People Operations Associate at Fieldnote People">View roles <span aria-hidden="true">↗</span></a></div></article>
                </div>
            </div>
        </section>

        <section class="journey-section" id="how-it-works" aria-labelledby="journey-title">
            <div class="section-shell journey-shell">
                <div class="journey-heading"><p class="section-kicker">A little less searching. A lot more finding.</p><h2 id="journey-title">A job search that<br><span>gets you.</span></h2><p>Make room for the work you want. We’ll help you find the roles, people, and possibilities that fit.</p></div>
                <div class="journey-steps">
                    <article class="journey-step"><span class="step-index">01</span><span class="step-rule"></span><h3>Show us what matters</h3><p>Set up your profile around the skills, goals, and values that make you you.</p></article>
                    <article class="journey-step"><span class="step-index">02</span><span class="step-rule"></span><h3>Find your kind of work</h3><p>Explore opportunities that bring your strengths and next ambitions together.</p></article>
                    <article class="journey-step"><span class="step-index">03</span><span class="step-rule"></span><h3>Make your next move</h3><p>Apply with confidence and keep your search moving at your own pace.</p></article>
                </div>
            </div>
        </section>

        <section class="closing-section" id="about" aria-labelledby="closing-title"><div class="closing-card section-shell"><div class="closing-mark" aria-hidden="true">✳</div><div><p class="section-kicker">The right work changes things</p><h2 id="closing-title">Ready for what’s next?</h2><p>Your next opportunity could be closer than you think.</p></div><a class="button button-light button-large" href="{{ auth()->check() ? route('jobs.search') : (Route::has('register') ? route('register') : route('login')) }}">Let’s find out <span aria-hidden="true">↗</span></a></div></section>
    </main>

    <footer class="site-footer">
        <div class="section-shell footer-shell">
            <div class="footer-brand-block">
                <a class="brand footer-brand" href="{{ route('home') }}"><span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none"><path d="M7 23.5 16 6l9 17.5M10.5 17h11" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/><circle cx="24.5" cy="8" r="2.5" fill="currentColor"/></svg></span><span>{{ $siteName }}<span class="brand-period">.</span></span></a>
                <p>Make work feel like yours. Find the next step that fits your life and ambitions.</p>
            </div>
            <nav class="footer-links" aria-label="Explore">
                <h2>Explore</h2><a href="#opportunities">Featured roles</a><a href="#highlights-title">Why Shagalni</a><a href="#how-it-works">How it works</a>
            </nav>
            <nav class="footer-links" aria-label="Your account">
                <h2>Your account</h2>
                @auth<a href="{{ route('dashboard') }}">Dashboard</a><a href="{{ route('jobs.search') }}">Browse jobs</a>@endauth
                @guest
                    @if (Route::has('login'))<a href="{{ route('login') }}">Log in</a>@endif
                    @if (Route::has('register'))<a href="{{ route('register') }}">Create an account</a>@endif
                @endguest
            </nav>
            <div class="footer-bottom"><span>© {{ now()->year }} {{ $siteName }}. Made for what’s next.</span><span class="footer-note"><span class="footer-note-dot"></span> Your next chapter starts here</span></div>
        </div>
    </footer>
</body>
</html>
