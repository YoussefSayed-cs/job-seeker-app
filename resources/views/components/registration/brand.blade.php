<a {{ $attributes->merge(['class' => 'registration-brand']) }} href="{{ route('home') }}" aria-label="{{ config('app.name', 'Shagalni') }} home">
    <span class="registration-brand__mark" aria-hidden="true">
        <svg viewBox="0 0 42 42" fill="none">
            <path d="M9.1 22.3 21.4 10c2.1-2.1 5.5-2.1 7.6 0l4.4 4.4-9.1 9.1a5.38 5.38 0 0 1-7.6 0l-2.2-2.2-5.4 5.4-4.3-4.4 4.3-4.3Z" fill="currentColor"/>
            <path d="m19.1 31.9 12.3-12.3-4.3-4.3-5.4 5.4-2.2-2.2a5.38 5.38 0 0 0-7.6 0L8.6 21.8l4.4 4.4-4.3 4.3 4.3 4.4c2.1 2.1 5.5 2.1 7.6 0l-1.5-1.5Z" fill="#d9fff8" fill-opacity=".92"/>
        </svg>
    </span>
    <span>Shagalni</span>
</a>
