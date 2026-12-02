@props([
    'sidebar' => false,
])

@php
    $configuredName = config('app.name', 'Shagalni');
    $brandName = in_array($configuredName, ['Laravel', 'job-seeker-app', ''], true) ? 'Shagalni' : $configuredName;
@endphp

<a {{ $attributes->merge(['class' => 'inline-flex items-baseline rounded-md font-extrabold tracking-tight text-slate-900 select-none transition-opacity hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-600 focus-visible:ring-offset-2 dark:text-white dark:focus-visible:ring-offset-slate-900'.($sidebar ? ' text-xl' : ' text-xl')]) }}>
    <span>{{ $brandName }}</span><span class="text-sky-600 dark:text-sky-400">.</span>
</a>
