@php
    use Illuminate\Support\Str;
    use Shagalni\Shared\Enums\ApplicationStatus;
    use Shagalni\Shared\Enums\EmploymentType;
    use Shagalni\Shared\Enums\WorkLocationType;

    $formatEnum = static fn (?string $value): string => match ($value) {
        'full_time' => 'Full-time',
        'part_time' => 'Part-time',
        'internship' => 'Internship',
        'freelance' => 'Freelance',
        'contract' => 'Contract',
        'on_site' => 'On-site',
        'remote' => 'Remote',
        'hybrid' => 'Hybrid',
        default => $value ? Str::headline($value) : '',
    };

    $user = auth()->user();
    $hasResume = $user?->resume()->exists() ?? false;
    $isVerified = $user?->hasVerifiedEmail() ?? false;

    $savedJobIds = $user
        ? $user->savedJobs()->pluck('id', 'job_vacancy_id')
        : collect();

    $activeApplications = $user
        ? $user->applications()
            ->where('status', '!=', ApplicationStatus::Withdrawn->value)
            ->whereNotNull('job_vacancy_id')
            ->pluck('id', 'job_vacancy_id')
        : collect();

@endphp

<x-layouts::app :title="__('Browse Jobs')">
    <div
        class="space-y-6"
        x-data="{
            employmentType: 'all',
            workMode: 'all',
            filtersOpen: false,
            matchesJob(emp, mode) {
                return (this.employmentType === 'all' || this.employmentType === emp)
                    && (this.workMode === 'all' || this.workMode === mode);
            }
        }"
    >
        <div>
            <p class="text-xs font-bold tracking-wider text-teal-700 uppercase dark:text-teal-400">{{ __('Job Search') }}</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-3xl">{{ __('Browse Jobs') }}</h1>
        </div>

        @if (session('status'))
            <div role="status" class="rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm font-medium text-teal-900 dark:border-teal-800 dark:bg-teal-950/60 dark:text-teal-200">
                {{ session('status') }}
            </div>
        @endif

        <section aria-label="{{ __('Search jobs') }}" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-5">
            <form method="GET" action="{{ route('jobs.search') }}" class="grid gap-3 md:grid-cols-[1.2fr_1fr_1fr_auto] md:items-end">
                <div>
                    <label for="filter-title" class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300">{{ __('Job title or keyword') }}</label>
                    <input id="filter-title" name="title" type="search" value="{{ $filters['title'] ?? '' }}" placeholder="{{ __('e.g. Laravel Developer, Designer') }}" class="h-11 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm text-slate-900 placeholder:text-slate-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-500 dark:focus-visible:ring-offset-slate-900">
                </div>
                <div>
                    <label for="filter-location" class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300">{{ __('Location') }}</label>
                    <input id="filter-location" name="location" type="search" value="{{ $filters['location'] ?? '' }}" placeholder="{{ __('e.g. Cairo, Remote') }}" class="h-11 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm text-slate-900 placeholder:text-slate-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-500 dark:focus-visible:ring-offset-slate-900">
                </div>
                <div>
                    <label for="filter-category" class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300">{{ __('Category') }}</label>
                    <select id="filter-category" name="job_category_id" class="h-11 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm text-slate-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:focus-visible:ring-offset-slate-900">
                        <option value="">{{ __('All categories') }}</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(($filters['job_category_id'] ?? null) === $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-teal-700 px-5 text-sm font-semibold text-white transition hover:bg-teal-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:bg-teal-600 dark:hover:bg-teal-500 dark:focus-visible:ring-offset-slate-900">{{ __('Search') }}</button>
            </form>
        </section>

        <div class="lg:grid lg:grid-cols-[18rem_minmax(0,1fr)] lg:items-start lg:gap-6">
            <div class="mb-4 lg:hidden">
                <button type="button" @click="filtersOpen = !filtersOpen" :aria-expanded="filtersOpen.toString()" aria-controls="job-filters" class="inline-flex min-h-11 w-full items-center justify-between rounded-lg border border-slate-200 bg-white px-4 text-sm font-semibold text-slate-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-100">
                    <span>{{ __('Filters') }}</span>
                    <svg class="size-4 transition-transform" :class="filtersOpen ? 'rotate-180' : ''" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" /></svg>
                </button>
            </div>

            <aside id="job-filters" :class="filtersOpen ? 'block' : 'hidden lg:block'" class="mb-5 rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 lg:sticky lg:top-24 lg:mb-0">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">{{ __('Filters') }}</h2>
                    <a href="{{ route('jobs.search') }}" wire:navigate class="inline-flex min-h-11 items-center text-sm font-medium text-teal-700 underline underline-offset-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:text-teal-400">{{ __('Clear all') }}</a>
                </div>

                <fieldset class="mt-5 space-y-3">
                    <legend class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ __('Job type') }}</legend>
                    <label class="flex min-h-11 cursor-pointer items-center gap-3 text-sm text-slate-700 dark:text-slate-300">
                        <input type="radio" name="employment_type" value="all" x-model="employmentType" class="size-4 border-slate-300 text-teal-700 focus:ring-teal-600 dark:border-slate-600 dark:bg-slate-950">{{ __('All types') }}
                    </label>
                    @foreach (EmploymentType::cases() as $type)
                        <label class="flex min-h-11 cursor-pointer items-center gap-3 text-sm text-slate-700 dark:text-slate-300">
                            <input type="radio" name="employment_type" value="{{ $type->value }}" x-model="employmentType" class="size-4 border-slate-300 text-teal-700 focus:ring-teal-600 dark:border-slate-600 dark:bg-slate-950">{{ $formatEnum($type->value) }}
                        </label>
                    @endforeach
                </fieldset>

                <fieldset class="mt-5 space-y-3 border-t border-slate-100 pt-5 dark:border-slate-800">
                    <legend class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ __('Work mode') }}</legend>
                    <label class="flex min-h-11 cursor-pointer items-center gap-3 text-sm text-slate-700 dark:text-slate-300">
                        <input type="radio" name="work_location_type" value="all" x-model="workMode" class="size-4 border-slate-300 text-teal-700 focus:ring-teal-600 dark:border-slate-600 dark:bg-slate-950">{{ __('All modes') }}
                    </label>
                    @foreach (WorkLocationType::cases() as $mode)
                        <label class="flex min-h-11 cursor-pointer items-center gap-3 text-sm text-slate-700 dark:text-slate-300">
                            <input type="radio" name="work_location_type" value="{{ $mode->value }}" x-model="workMode" class="size-4 border-slate-300 text-teal-700 focus:ring-teal-600 dark:border-slate-600 dark:bg-slate-950">{{ $formatEnum($mode->value) }}
                        </label>
                    @endforeach
                </fieldset>
            </aside>

            <section aria-labelledby="listings-heading" class="min-w-0 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 id="listings-heading" class="text-base font-bold text-slate-900 dark:text-white">{{ $jobs->total() }} {{ Str::plural('job', $jobs->total()) }} {{ __('found') }}</h2>
                    <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('Sorted by newest') }}</span>
                </div>

                <div class="space-y-3.5">
                    @forelse ($jobs as $job)
                        <div x-show="matchesJob('{{ $job->employment_type->value }}', '{{ $job->work_location_type->value }}')">
                            <x-job-card
                                :job="$job"
                                :saved-id="$savedJobIds->get($job->id)"
                                :is-applied="$activeApplications->has($job->id)"
                                :can-apply="$hasResume && $isVerified"
                                :application-id="$activeApplications->get($job->id)"
                            />
                        </div>
                    @empty
                        <div class="flex flex-col items-center rounded-xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center shadow-sm dark:border-slate-700 dark:bg-slate-900">
                            <span class="flex size-12 items-center justify-center rounded-full bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400" aria-hidden="true">
                                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                            </span>
                            <h3 class="mt-3 text-base font-bold text-slate-900 dark:text-white">{{ __('No jobs match your filters') }}</h3>
                            <a href="{{ route('jobs.search') }}" wire:navigate class="mt-5 inline-flex min-h-11 items-center justify-center rounded-lg bg-teal-700 px-4 text-sm font-semibold text-white transition hover:bg-teal-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:bg-teal-600 dark:hover:bg-teal-500 dark:focus-visible:ring-offset-slate-900">{{ __('Clear filters') }}</a>
                        </div>
                    @endforelse
                </div>

                <div class="pt-2">{{ $jobs->links() }}</div>
            </section>
        </div>
    </div>
</x-layouts::app>