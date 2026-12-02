@props([
    'application',
    'showDetails' => true,
])

@php
    use Illuminate\Support\Facades\Storage;

    $companyName = data_get($application, 'company.name') ?? data_get($application, 'company_name') ?? __('Company');
    $companyInitial = mb_strtoupper(mb_substr((string) $companyName, 0, 1));
    $logo = data_get($application, 'company.logo');
    $logoUrl = $logo ? Storage::disk('public')->url($logo) : null;
@endphp

<header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div class="flex min-w-0 items-start gap-3.5">
        @if ($logoUrl)
            <img
                src="{{ $logoUrl }}"
                alt="{{ __(':company logo', ['company' => $companyName]) }}"
                onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');"
                class="size-12 shrink-0 rounded-lg border border-slate-200 bg-white object-contain p-1 dark:border-slate-700 dark:bg-slate-950"
            >
            <span class="hidden size-12 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-slate-100 text-base font-bold text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">{{ $companyInitial }}</span>
        @else
            <span class="flex size-12 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-slate-100 text-base font-bold text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">{{ $companyInitial }}</span>
        @endif

        <div class="min-w-0">
            <p class="text-sm font-semibold text-teal-700 dark:text-teal-400">{{ $companyName }}</p>
            <h2 class="mt-0.5 text-lg font-bold text-slate-900 dark:text-white">{{ data_get($application, 'job_title') }}</h2>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                {{ __('Submitted') }} {{ data_get($application, 'submitted_at')?->format('M j, Y') }}
            </p>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-2 sm:justify-end">
        <x-application-status-badge :status="data_get($application, 'status')" />
        @if ($showDetails)
            <a
                href="{{ route('applications.show', data_get($application, 'id')) }}"
                wire:navigate
                class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 text-sm font-semibold text-slate-700 transition hover:border-teal-600 hover:text-teal-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-teal-400 dark:hover:text-teal-300 dark:focus-visible:ring-offset-slate-900"
            >
                {{ __('View details') }}
            </a>
        @endif
    </div>
</header>
