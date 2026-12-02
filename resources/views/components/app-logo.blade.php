@props([
    'sidebar' => false,
])

@php
    $configuredName = config('app.name', 'Shagalni');
    $brandName = in_array($configuredName, ['Laravel', 'job-seeker-app', ''], true) ? 'Shagalni' : $configuredName;
@endphp

<a {{ $attributes->merge(['class' => 'inline-flex items-baseline font-extrabold tracking-tight text-slate-900 select-none'.($sidebar ? ' text-xl' : ' text-lg')]) }}>
    <span>{{ $brandName }}</span><span class="text-teal-600">.</span>
</a>
