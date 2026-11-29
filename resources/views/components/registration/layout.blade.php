@props([
    'pageTitle',
    'variant',
    'eyebrow',
    'headingLead',
    'headingAccent',
    'headingTail' => null,
    'description',
    'features',
    'tagline',
    'asset',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="color-scheme" content="light">
        <title>{{ $pageTitle }} · {{ config('app.name', 'Shagalni') }}</title>
        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="registration-page registration-page--{{ $variant }}">
        <a class="registration-skip-link" href="#registration-form">Skip to registration form</a>

        <main class="registration-shell">
            <aside class="registration-branding" aria-labelledby="registration-branding-title">
                <img class="registration-branding__art" src="{{ asset($asset) }}" alt="" aria-hidden="true">
                <div class="registration-branding__veil" aria-hidden="true"></div>
                <div class="registration-branding__inner">
                    <x-registration.brand />
                    <div class="registration-branding__copy">
                        <p class="registration-branding__eyebrow">{{ $eyebrow }}</p>
                        <h1 id="registration-branding-title">
                            {{ $headingLead }} <span>{{ $headingAccent }}</span>@if(filled($headingTail)) {{ $headingTail }}@endif
                        </h1>
                        <p class="registration-branding__description">{{ $description }}</p>
                        <ul class="registration-feature-list" aria-label="{{ $pageTitle }} benefits">
                            @foreach($features as $feature)
                                <li>
                                    <span class="registration-feature-list__icon" aria-hidden="true"><x-registration.icon :name="$feature['icon']" /></span>
                                    <span>{{ $feature['label'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <p class="registration-branding__tagline">{{ $tagline }}</p>
                </div>
            </aside>

            <section class="registration-content" id="registration-form" aria-label="{{ $pageTitle }} form">
                {{ $slot }}
            </section>
        </main>
    </body>
</html>
