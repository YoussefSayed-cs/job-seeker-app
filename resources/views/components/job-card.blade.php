@props([
    'job',
    'savedId' => null,
    'savedJobId' => null,
    'isSaved' => false,
    'isApplied' => false,
    'applicationId' => null,
    'canApply' => false,
    'available' => true,
    'unavailableReason' => null,
    'showRemove' => false,
])

@php
    use Illuminate\Support\Carbon;
    use Illuminate\Support\Facades\Storage;
    $jobId = data_get($job, 'id');
    $title = data_get($job, 'title') ?? __('Deleted job');
    $companyName = data_get($job, 'company.name');
    $companyInitial = mb_strtoupper(mb_substr((string) ($companyName ?? 'C'), 0, 1));
    $logo = data_get($job, 'company.logo');
    $employmentType = data_get($job, 'employment_type.value', data_get($job, 'employment_type'));
    $workMode = data_get($job, 'work_location_type.value', data_get($job, 'work_location_type'));
    $experienceLevel = data_get($job, 'experience_level.value', data_get($job, 'experience_level'));
    $category = data_get($job, 'category.name');
    $location = data_get($job, 'location');
    $createdAt = data_get($job, 'created_at');
    $postedLabel = $createdAt ? Carbon::parse($createdAt)->diffForHumans() : null;
    $salaryMin = data_get($job, 'salary_min');
    $salaryMax = data_get($job, 'salary_max');
    $salaryLabel = null;

    if ($salaryMin !== null || $salaryMax !== null) {
        $minimum = $salaryMin !== null ? number_format((float) $salaryMin) : null;
        $maximum = $salaryMax !== null ? number_format((float) $salaryMax) : null;
        $salaryLabel = $minimum && $maximum ? $minimum.' - '.$maximum : ($minimum ? 'From '.$minimum : 'Up to '.$maximum);
    }

    $isSaved = $isSaved || $savedId !== null;
    $isUnavailable = ! $available;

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
        default => $value ? str($value)->headline() : '',
    };
@endphp

<article @class([
    'relative rounded-xl border bg-white p-4 shadow-sm transition dark:bg-slate-900 sm:p-5',
    'border-slate-200 hover:border-teal-600/60 dark:border-slate-800 dark:hover:border-teal-500/60' => ! $isUnavailable,
    'border-slate-200 bg-slate-50 grayscale-[.35] dark:border-slate-800 dark:bg-slate-950' => $isUnavailable,
])>
    @if ($jobId && ! $isUnavailable)
        <a href="{{ route('jobs.show', $jobId) }}" wire:navigate aria-label="{{ __('View job: :title', ['title' => $title]) }}" class="absolute inset-0 rounded-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-teal-600"></a>
    @endif

    <div class="pointer-events-none relative z-10 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div class="flex min-w-0 items-start gap-3.5 sm:gap-4">
            @if ($logo)
                <img src="{{ Storage::disk('public')->url($logo) }}" alt="{{ $companyName ?? __('Company logo') }}" onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');" class="size-12 shrink-0 rounded-lg border border-slate-200 bg-white object-contain p-1 dark:border-slate-700 dark:bg-slate-950">
                <span class="hidden size-12 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-slate-100 text-base font-bold text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">{{ $companyInitial }}</span>
            @else
                <span class="flex size-12 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-slate-100 text-base font-bold text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">{{ $companyInitial }}</span>
            @endif

            <div class="min-w-0">
                @if ($companyName)<p class="text-sm font-medium text-slate-600 dark:text-slate-400">{{ $companyName }}</p>@endif
                <h2 class="mt-1 text-base font-semibold text-slate-900 dark:text-white sm:text-lg">
                    @if ($jobId && ! $isUnavailable)
                        <a href="{{ route('jobs.show', $jobId) }}" wire:navigate class="pointer-events-auto rounded-sm hover:text-teal-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:hover:text-teal-400">{{ $title }}</a>
                    @else
                        {{ $title }}
                    @endif
                </h2>
                @if ($location)<p class="mt-1 text-sm text-slate-600 dark:text-slate-400">{{ $location }}</p>@endif

                <div class="mt-3 flex flex-wrap gap-1.5 text-xs">
                    @foreach ([$employmentType, $workMode, $experienceLevel] as $value)
                        @if ($value)<span class="rounded-md bg-slate-100 px-2.5 py-1 font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-300">{{ $formatEnum($value) }}</span>@endif
                    @endforeach
                    @if ($category)<span class="rounded-md border border-slate-200 bg-white px-2.5 py-1 font-medium text-slate-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300">{{ $category }}</span>@endif
                </div>

                @if ($salaryLabel)<p class="mt-3 text-sm font-semibold text-green-700 dark:text-green-400">{{ $salaryLabel }}</p>@endif

                @if ($isUnavailable)
                    <div class="mt-3 flex flex-wrap items-center gap-2">
                        <span class="rounded-md border border-slate-300 bg-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">{{ __('Unavailable') }}</span>
                        @if ($unavailableReason)<span class="text-xs text-slate-600 dark:text-slate-400">{{ $unavailableReason }}</span>@endif
                    </div>
                @endif

                @if ($postedLabel)<p class="mt-3 text-xs text-slate-500 dark:text-slate-400">{{ __('Posted') }} {{ $postedLabel }}</p>@endif
            </div>
        </div>

        <div class="pointer-events-auto relative z-20 flex shrink-0 items-center justify-end gap-2 border-t border-slate-100 pt-3 dark:border-slate-800 sm:border-t-0 sm:pt-0">
            @if ($isSaved)
                @if ($showRemove)
                    <span aria-label="{{ __('Saved job') }}" title="{{ __('Saved job') }}" class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-lg border border-teal-200 bg-teal-50 text-teal-700 dark:border-teal-800 dark:bg-teal-950/60 dark:text-teal-300">
                        <svg class="size-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.75 3A2.75 2.75 0 0 0 4 5.75V21l8-4 8 4V5.75A2.75 2.75 0 0 0 17.25 3h-10.5Z" /></svg>
                    </span>
                @else
                    <form method="POST" action="{{ route('saved-jobs.destroy', $savedId) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" aria-label="{{ __('Remove saved job') }}" title="{{ __('Remove saved job') }}" class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-lg border border-teal-200 bg-teal-50 text-teal-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:border-teal-800 dark:bg-teal-950/60 dark:text-teal-300">
                            <svg class="size-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.75 3A2.75 2.75 0 0 0 4 5.75V21l8-4 8 4V5.75A2.75 2.75 0 0 0 17.25 3h-10.5Z" /></svg>
                        </button>
                    </form>
                @endif
            @else
                <form method="POST" action="{{ route('saved-jobs.store') }}">
                    @csrf
                    <input type="hidden" name="job_id" value="{{ $jobId }}">
                    <button type="submit" aria-label="{{ __('Save job') }}" title="{{ __('Save job') }}" class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-lg border border-slate-300 bg-white text-slate-600 transition hover:border-teal-600 hover:text-teal-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-teal-400 dark:hover:text-teal-300">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3.75h10.5A1.75 1.75 0 0 1 19 5.5V21l-7-4-7 4V5.5a1.75 1.75 0 0 1 1.75-1.75Z" /></svg>
                    </button>
                </form>
            @endif

            @if ($isUnavailable)
                <button type="button" disabled class="inline-flex min-h-11 items-center justify-center rounded-lg bg-slate-200 px-4 text-sm font-semibold text-slate-500 dark:bg-slate-800 dark:text-slate-400">{{ __('Apply') }}</button>
            @elseif ($isApplied)
                <button type="button" disabled class="inline-flex min-h-11 items-center justify-center rounded-lg border border-teal-200 bg-teal-50 px-4 text-sm font-semibold text-teal-800 dark:border-teal-800 dark:bg-teal-950/60 dark:text-teal-300">{{ __('Applied') }}</button>
            @elseif ($canApply)
                <form method="POST" action="{{ route('jobs.apply', $jobId) }}" onsubmit="this.querySelector('button[type=submit]').disabled = true">
                    @csrf
                    <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-teal-700 px-4 text-sm font-semibold text-white transition hover:bg-teal-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:bg-teal-600 dark:hover:bg-teal-500 dark:focus-visible:ring-offset-slate-900">{{ __('Apply') }}</button>
                </form>
            @elseif ($jobId)
                <a href="{{ route('jobs.show', $jobId) }}" wire:navigate class="inline-flex min-h-11 items-center justify-center rounded-lg bg-teal-700 px-4 text-sm font-semibold text-white transition hover:bg-teal-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:bg-teal-600 dark:hover:bg-teal-500 dark:focus-visible:ring-offset-slate-900">{{ __('Apply') }}</a>
            @endif

            @if ($showRemove)
                <form method="POST" action="{{ route('saved-jobs.destroy', $savedJobId) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 text-sm font-semibold text-slate-700 transition hover:border-red-300 hover:bg-red-50 hover:text-red-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-red-800 dark:hover:bg-red-950/50 dark:hover:text-red-300">{{ __('Remove') }}</button>
                </form>
            @endif
        </div>
    </div>
</article>