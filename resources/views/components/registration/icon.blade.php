@props(['name'])

@switch($name)
    @case('user')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="8" r="3.25"/><path d="M4.75 20c.74-3.11 3.42-5.25 7.25-5.25s6.51 2.14 7.25 5.25"/></svg>
        @break

    @case('mail')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3.75" y="5.5" width="16.5" height="13" rx="2.25"/><path d="m5 7 7 5.25L19 7"/></svg>
        @break

    @case('phone')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M8.1 4.2 5.9 5.35c-.86.45-1.2 1.47-.8 2.36 2.57 5.67 6.77 9.87 12.44 12.44.89.4 1.91.06 2.36-.8l1.15-2.2a1.75 1.75 0 0 0-.48-2.16l-2.45-1.9a1.76 1.76 0 0 0-2.1-.08l-1.55 1.16a13.04 13.04 0 0 1-4.64-4.64l1.16-1.55a1.76 1.76 0 0 0-.08-2.1l-1.9-2.45a1.75 1.75 0 0 0-2.16-.48Z"/></svg>
        @break

    @case('lock')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="4.5" y="10" width="15" height="10" rx="2"/><path d="M8 10V7.5a4 4 0 0 1 8 0V10m-4 4v2"/></svg>
        @break

    @case('eye')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M2.8 12s3.25-5.25 9.2-5.25S21.2 12 21.2 12 17.95 17.25 12 17.25 2.8 12 2.8 12Z"/><circle cx="12" cy="12" r="2.5"/></svg>
        @break

    @case('eye-off')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M9.95 6.95A10.82 10.82 0 0 1 12 6.75c5.95 0 9.2 5.25 9.2 5.25a16.8 16.8 0 0 1-3.01 3.3M14.2 16.94A7.58 7.58 0 0 1 12 17.25c-5.95 0-9.2-5.25-9.2-5.25a16.98 16.98 0 0 1 3.1-3.37"/><circle cx="12" cy="12" r="2.5"/><path d="m3 3 18 18"/></svg>
        @break

    @case('search')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="10.7" cy="10.7" r="5.95"/><path d="m15.2 15.2 4.15 4.15"/></svg>
        @break

    @case('bolt')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m13.8 2.9-8 11.1h5.77L10.4 21.1l8-11.1h-5.77l1.17-7.1Z"/></svg>
        @break

    @case('clipboard')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="5" y="4" width="14" height="16" rx="2"/><path d="M9 4.25V3.5A1.5 1.5 0 0 1 10.5 2h3A1.5 1.5 0 0 1 15 3.5v.75M8.5 11.5l2.1 2.1 4.9-5.1"/></svg>
        @break

    @case('briefcase')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3.5" y="7.5" width="17" height="12" rx="2"/><path d="M8.5 7.5V5.8A1.8 1.8 0 0 1 10.3 4h3.4a1.8 1.8 0 0 1 1.8 1.8v1.7M3.5 12h17M10 12v1h4v-1"/></svg>
        @break

    @case('users')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="9" cy="8.2" r="3"/><path d="M3.8 19c.52-2.85 2.65-4.8 5.2-4.8s4.67 1.95 5.2 4.8M15.5 5.6a2.65 2.65 0 0 1 0 5.1m1.1 3.7c2.15.18 3.65 1.9 3.9 4.6"/></svg>
        @break

    @case('growth')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 20V10m5 10V5m5 15v-8m5 8V3"/><path d="m4 9 5-4 5 3 6-5"/></svg>
        @break

    @case('building')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 21V4h10v17M15 9h4v12M8 8h2m-2 4h2m-2 4h2m5-3h1m-1 3h1M3 21h18"/></svg>
        @break

    @case('pin')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M19.25 10.1c0 5.03-7.25 10.4-7.25 10.4S4.75 15.13 4.75 10.1a7.25 7.25 0 1 1 14.5 0Z"/><circle cx="12" cy="10" r="2.2"/></svg>
        @break

    @case('globe')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="8.5"/><path d="M3.8 12h16.4M12 3.5c2.2 2.26 3.4 5.1 3.4 8.5S14.2 18.24 12 20.5c-2.2-2.26-3.4-5.1-3.4-8.5S9.8 5.76 12 3.5Z"/></svg>
        @break

    @case('image')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3.5" y="4.5" width="17" height="15" rx="2.25"/><circle cx="9" cy="9" r="1.6"/><path d="m5.5 17 4.2-4.2 2.8 2.8 2.2-2.2 3.8 3.6"/></svg>
        @break

    @case('arrow')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h13m-5-5 5 5-5 5"/></svg>
        @break

    @default
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="8"/></svg>
@endswitch
