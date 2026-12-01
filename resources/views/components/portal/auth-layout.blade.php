@props([
    'pageTitle',
    'eyebrow' => 'Job Seeker Portal',
    'asideTitle' => 'Where serious candidates meet verified employers.',
    'asideDescription' => 'One structured profile to discover open roles, submit applications with your saved resume, and track every hiring decision.',
    'asset' => 'images/job-seeker-workspace.png',
    'points' => [
        ['title' => '01 · Verified companies', 'body' => 'Every employer on Shagalni is reviewed before publishing roles.'],
        ['title' => '02 · Saved resume snapshots', 'body' => 'Upload once in PDF or DOCX and apply without re-uploading.'],
        ['title' => '03 · Transparent tracking', 'body' => 'Follow every application from review through interview and decision.'],
    ],
])

@php
    $siteName = config('app.name') === 'Laravel' ? 'Shagalni' : config('app.name');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $pageTitle }} · {{ $siteName }}</title>
        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="portal-auth-page">
        <a class="portal-skip-link" href="#auth-main">Skip to form</a>

        <div class="portal-auth-shell">
            <aside class="portal-auth-aside" aria-label="Platform overview">
                <img class="portal-auth-aside__bg" src="{{ asset($asset) }}" alt="" aria-hidden="true">
                <div class="portal-auth-aside__scrim" aria-hidden="true"></div>

                <div class="portal-auth-aside__inner">
                    <div class="portal-auth-aside__top">
                        <a class="portal-wordmark portal-wordmark--light" href="{{ route('home') }}">
                            {{ $siteName }}<span>.</span>
                        </a>
                        <span class="portal-auth-aside__tag">{{ $eyebrow }}</span>
                    </div>

                    <div class="portal-auth-aside__body">
                        <p class="portal-auth-aside__kicker">Recruitment Platform</p>
                        <h2 class="portal-auth-aside__title">{{ $asideTitle }}</h2>
                        <p class="portal-auth-aside__description">{{ $asideDescription }}</p>

                        <dl class="portal-auth-points">
                            @foreach ($points as $point)
                                <div class="portal-auth-points__item">
                                    <dt>{{ $point['title'] }}</dt>
                                    <dd>{{ $point['body'] }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>

                    <div class="portal-auth-aside__footer">
                        <a href="{{ route('home') }}">Back to homepage</a>
                        <span>·</span>
                        <a href="{{ route('company-owner.register') }}">For employers</a>
                    </div>
                </div>
            </aside>

            <main class="portal-auth-main" id="auth-main">
                <header class="portal-auth-mobile-bar">
                    <a class="portal-wordmark" href="{{ route('home') }}">
                        {{ $siteName }}<span>.</span>
                    </a>
                    <a class="portal-auth-mobile-bar__link" href="{{ route('home') }}">Home</a>
                </header>

                <div class="portal-auth-container">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>
