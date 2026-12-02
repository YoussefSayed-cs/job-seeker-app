@props([
    'jobId' => null,
    'title',
    'companyName' => '',
    'companyLogo' => null,
    'location' => null,
    'employmentType' => null,
    'workLocationType' => null,
    'experienceLevel' => null,
    'categoryName' => null,
    'salaryMin' => null,
    'salaryMax' => null,
    'postedAt' => null,
    'isSaved' => false,
    'savedId' => null,
    'isApplied' => false,
    'canQuickApply' => false,
    'available' => true,
    'unavailableReason' => null,
    'showRemoveButton' => false,
])

@php
    use Illuminate\Support\Carbon;
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    $formatEnum = static fn (?string $value): string => match ($value) {
        'full_time' => 'Full-time',
        'part_time' => 'Part-time',
        'internship' => 'Internship',
        'freelance' => 'Freelance',
        'contract' => 'Contract',
        'on_site' => 'On-site',
        'remote' => 'Remote',
        'hybrid' => 'Hybrid',
        'entry_level' => 'Entry Level',
        'junior' => 'Junior',
        'mid_level' => 'Mid-Level',
        'senior' => 'Senior',
        default => $value ? Str::headline($value) : '',
    };

    $salaryLabel = null;
    if ($salaryMin !== null || $salaryMax !== null) {
        if ($salaryMin !== null && $salaryMax !== null) {
            $salaryLabel = number_format((float) $salaryMin).' - '.number_format((float) $salaryMax).' EGP';
        } elseif ($salaryMin !== null) {
            $salaryLabel = 'From '.number_format((float) $salaryMin).' EGP';
        } else {
            $salaryLabel = 'Up to '.number_format((float) $salaryMax).' EGP';
        }
    }

    $postedCarbon = $postedAt instanceof Carbon
        ? $postedAt
        : (is_string($postedAt) ? Carbon::parse($postedAt) : null);

    $companyInitial = mb_strtoupper(mb_substr((string) ($companyName ?: 'C'), 0, 1));
    $detailsUrl = ($jobId && $available) ? route('jobs.show', $jobId) : null;
@endphp

<article
    {{ $attributes->merge([
        'class' => 'group relative rounded-xl border p-5 shadow-sm '.($available
            ? 'ui-card-interactive border-slate-200 bg-white hover:border-sky-300 hover:shadow-md dark:border-slate-800 dark:bg-slate-900 dark:hover:border-sky-700'
            : 'border-slate-200 bg-slate-50/90 opacity-85 dark:border-slate-800 dark:bg-slate-900/60'),
    ]) }}
>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <!-- Left: Logo + Job Details -->
        <div class="flex min-w-0 items-start gap-4">
            <div class="flex size-12 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-slate-200 bg-white p-1 dark:border-slate-700 dark:bg-slate-800">
                @if ($companyLogo)
                    <img
                        src="{{ Storage::disk('public')->url($companyLogo) }}"
                        alt="{{ $companyName }}"
                        onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');"
                        class="size-full object-contain"
                    >
                    <span class="hidden size-full items-center justify-center text-base font-bold text-slate-700 dark:text-slate-200">
                        {{ $companyInitial }}
                    </span>
                @else
                    <span class="flex size-full items-center justify-center text-base font-bold text-slate-700 dark:text-slate-200">
                        {{ $companyInitial }}
                    </span>
                @endif
            </div>

            <div class="min-w-0 space-y-1.5">
                <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                    @if ($companyName !== '')
                        <span class="text-sm font-medium text-sky-600 dark:text-sky-400">{{ $companyName }}</span>
                    @endif
                    @if ($location)
                        @if ($companyName !== '')
                            <span class="text-xs text-slate-300 dark:text-slate-600">·</span>
                        @endif
                        <span class="text-sm text-slate-500 dark:text-slate-400">{{ $location }}</span>
                    @endif
                </div>

                <h3 class="text-base font-semibold text-slate-900 dark:text-white sm:text-lg">
                    @if ($detailsUrl)
                        <a
                            href="{{ $detailsUrl }}"
                            wire:navigate
                            class="after:absolute after:inset-0 after:rounded-xl focus-visible:outline-none group-hover:text-sky-600 dark:group-hover:text-sky-400"
                        >
                            {{ $title }}
                        </a>
                    @else
                        <span class="text-slate-700 dark:text-slate-300">{{ $title }}</span>
                    @endif
                </h3>

                <div class="flex flex-wrap items-center gap-1.5 pt-0.5 text-xs">
                    @if ($employmentType)
                        <span class="rounded-md bg-slate-100 px-2.5 py-1 font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                            {{ $formatEnum($employmentType) }}
                        </span>
                    @endif

                    @if ($workLocationType)
                        <span class="rounded-md bg-slate-100 px-2.5 py-1 font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                            {{ $formatEnum($workLocationType) }}
                        </span>
                    @endif

                    @if ($experienceLevel)
                        <span class="rounded-md bg-slate-100 px-2.5 py-1 font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                            {{ $formatEnum($experienceLevel) }}
                        </span>
                    @endif

                    @if ($categoryName)
                        <span class="rounded-md border border-slate-200 bg-white px-2.5 py-1 font-medium text-slate-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300">
                            {{ $categoryName }}
                        </span>
                    @endif

                    @if ($salaryLabel)
                        <span class="rounded-md border border-sky-200 bg-sky-50 px-2.5 py-1 font-semibold text-sky-700 dark:border-sky-800 dark:bg-sky-950/60 dark:text-sky-300">
                            {{ $salaryLabel }}
                        </span>
                    @endif
                </div>

                @unless ($available)
                    <div class="flex flex-wrap items-center gap-2 pt-1">
                        <span class="inline-flex items-center rounded-md border border-slate-300 bg-slate-200/80 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300">
                            {{ __('Unavailable') }}
                        </span>
                        @if ($unavailableReason)
                            <span class="text-xs font-medium text-amber-700 dark:text-amber-300">
                                {{ $unavailableReason }}
                            </span>
                        @endif
                    </div>
                @endunless

                @if ($postedCarbon)
                    <p class="pt-0.5 text-xs text-slate-500 dark:text-slate-400">
                        {{ __('Posted') }} {{ $postedCarbon->diffForHumans() }}
                    </p>
                @endif
            </div>
        </div>

        <!-- Right: Bookmark / Remove + Apply Actions -->
        <div class="relative z-10 flex shrink-0 items-center gap-2 border-t border-slate-100 pt-3 dark:border-slate-800 sm:border-t-0 sm:pt-0">
            @if ($showRemoveButton && $savedId)
                <form method="POST" action="{{ route('saved-jobs.destroy', $savedId) }}">
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="ui-btn-interactive inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 text-xs font-semibold text-slate-700 hover:border-red-300 hover:bg-red-50 hover:text-red-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-red-800 dark:hover:bg-red-950/50 dark:hover:text-red-300 sm:min-h-9"
                    >
                        {{ __('Remove') }}
                    </button>
                </form>
            @elseif ($available && $jobId)
                @if ($isSaved && $savedId)
                    <form method="POST" action="{{ route('saved-jobs.destroy', $savedId) }}">
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            aria-label="{{ __('Remove from saved jobs') }}"
                            title="{{ __('Saved') }}"
                            class="ui-btn-interactive inline-flex min-h-11 min-w-11 items-center justify-center rounded-lg border border-sky-200 bg-sky-50 text-sky-600 hover:bg-sky-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-600 dark:border-sky-800 dark:bg-sky-950/60 dark:text-sky-400 dark:hover:bg-sky-950 sm:min-h-9 sm:min-w-9"
                        >
                            <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M6.32 2.577a49.255 49.255 0 0 1 11.36 0c1.497.174 2.57 1.46 2.57 2.93V21a.75.75 0 0 1-1.085.67L12 18.089l-7.165 3.583A.75.75 0 0 1 3.75 21V5.507c0-1.47 1.073-2.756 2.57-2.93Z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('saved-jobs.store') }}">
                        @csrf
                        <input type="hidden" name="job_id" value="{{ $jobId }}">
                        <button
                            type="submit"
                            aria-label="{{ __('Save job') }}"
                            title="{{ __('Save job') }}"
                            class="ui-btn-interactive inline-flex min-h-11 min-w-11 items-center justify-center rounded-lg border border-slate-300 bg-white text-slate-600 hover:border-sky-500 hover:text-sky-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-sky-400 dark:hover:text-sky-400 sm:min-h-9 sm:min-w-9"
                        >
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
                            </svg>
                        </button>
                    </form>
                @endif
            @endif

            @if (! $available)
                <button
                    type="button"
                    disabled
                    class="inline-flex min-h-11 cursor-not-allowed items-center justify-center rounded-lg border border-slate-200 bg-slate-100 px-4 text-xs font-semibold text-slate-400 dark:border-slate-800 dark:bg-slate-800 dark:text-slate-500 sm:min-h-9"
                >
                    {{ __('Apply') }}
                </button>
            @elseif ($isApplied)
                <span
                    aria-disabled="true"
                    class="inline-flex min-h-11 cursor-not-allowed items-center justify-center rounded-lg border border-sky-200 bg-sky-50 px-4 text-xs font-semibold text-sky-700 dark:border-sky-800 dark:bg-sky-950/60 dark:text-sky-300 sm:min-h-9"
                >
                    {{ __('Applied') }}
                </span>
            @elseif ($canQuickApply && $jobId)
                <form
                    method="POST"
                    action="{{ route('jobs.apply', $jobId) }}"
                    onsubmit="this.querySelector('button[type=submit]').disabled = true"
                >
                    @csrf
                    <button
                        type="submit"
                        class="ui-btn-interactive inline-flex min-h-11 items-center justify-center rounded-lg bg-sky-600 px-4 text-xs font-semibold text-white hover:bg-sky-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-600 focus-visible:ring-offset-2 dark:bg-sky-500 dark:text-slate-950 dark:hover:bg-sky-400 dark:focus-visible:ring-offset-slate-900 sm:min-h-9"
                    >
                        {{ __('Apply') }}
                    </button>
                </form>
            @elseif ($detailsUrl)
                <a
                    href="{{ $detailsUrl }}"
                    wire:navigate
                    class="ui-btn-interactive inline-flex min-h-11 items-center justify-center rounded-lg bg-sky-600 px-4 text-xs font-semibold text-white hover:bg-sky-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-600 focus-visible:ring-offset-2 dark:bg-sky-500 dark:text-slate-950 dark:hover:bg-sky-400 dark:focus-visible:ring-offset-slate-900 sm:min-h-9"
                >
                    {{ __('Apply') }}
                </a>
            @endif
        </div>
    </div>
</article>
