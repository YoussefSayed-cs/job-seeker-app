@props([
    'sidebar' => false,
])

@php
    $configuredName = config('app.name', 'Shagalni');
    $brandName = in_array($configuredName, ['Laravel', 'job-seeker-app', ''], true) ? 'Shagalni' : $configuredName;
@endphp

<a {{ $attributes->merge(['class' => 'inline-flex items-baseline font-extrabold tracking-tight text-slate-900 dark:text-white select-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-slate-900 rounded-md'.($sidebar ? ' text-xl' : ' text-xl')]) }}>
    <span>{{ $brandName }}</span><span class="text-teal-600 dark:text-teal-400">.</span>
</a>
