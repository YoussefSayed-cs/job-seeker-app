@php
    use Illuminate\Support\Str;
    use Shagalni\Shared\Enums\ApplicationStatus;
    use Shagalni\Shared\Enums\EmploymentType;
    use Shagalni\Shared\Enums\WorkLocationType;

    $user = auth()->user();
    $hasResume = $user?->resume()->exists() ?? false;
    $isVerified = $user?->hasVerifiedEmail() ?? false;
    $canQuickApply = $hasResume && $isVerified;

    $savedJobIds = $user
        ? $user->savedJobs()->pluck('id', 'job_vacancy_id')
        : collect();

    $activeApplicationJobIds = $user
        ? $user->applications()
            ->where('status', '!=', ApplicationStatus::Withdrawn->value)
            ->whereNotNull('job_vacancy_id')
            ->pluck('job_vacancy_id')
            ->flip()
        : collect();

    $hasActiveSearch = filled($filters['title'] ?? null)
        || filled($filters['location'] ?? null)
        || filled($filters['job_category_id'] ?? null);

    $formatEnum = static fn (string $value): string => match ($value) {
        'full_time' => 'Full-time',
        'part_time' => 'Part-time',
        'internship' => 'Internship',
        'freelance' => 'Freelance',
        'contract' => 'Contract',
        'on_site' => 'On-site',
        'remote' => 'Remote',
        'hybrid' => 'Hybrid',
        default => Str::headline($value),
    };
@endphp

<x-layouts::app :title="__('Browse Jobs')">
    <div
        class="space-y-6"
        x-data="{
            mobileFiltersOpen: false,
            employmentTypes: [],
            workModes: [],
            matchesJob(emp, mode) {
                const empOk = this.employmentTypes.length === 0 || this.employmentTypes.includes(emp);
                const modeOk = this.workModes.length === 0 || this.workModes.includes(mode);
                return empOk && modeOk;
            },
            clearClientFilters() {
                this.employmentTypes = [];
                this.workModes = [];
            }
        }"
    >
        <!-- Top Search Bar Card -->
        <section aria-label="{{ __('Search jobs') }}" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-5">
            <form
                method="GET"
                action="{{ route('jobs.search') }}"
                class="grid gap-3 md:grid-cols-[1.2fr_1fr_1fr_auto]"
            >
                <div>
                    <label for="filter-title" class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300">
                        {{ __('Job title or keyword') }}
                    </label>
                    <input
                        id="filter-title"
                        name="title"
                        type="search"
                        value="{{ $filters['title'] ?? '' }}"
                        placeholder="{{ __('e.g. Laravel Developer, Designer') }}"
                        class="h-11 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm text-slate-900 placeholder:text-slate-400 transition focus-visible:border-sky-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-600/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-500 sm:h-10"
                    >
                </div>

                <div>
                    <label for="filter-location" class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300">
                        {{ __('Location') }}
                    </label>
                    <input
                        id="filter-location"
                        name="location"
                        type="search"
                        value="{{ $filters['location'] ?? '' }}"
                        placeholder="{{ __('e.g. Cairo, Remote') }}"
                        class="h-11 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm text-slate-900 placeholder:text-slate-400 transition focus-visible:border-sky-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-600/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-500 sm:h-10"
                    >
                </div>

                <div>
                    <label for="filter-category" class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300">
                        {{ __('Category') }}
                    </label>
                    <select
                        id="filter-category"
                        name="job_category_id"
                        class="h-11 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm text-slate-900 transition focus-visible:border-sky-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-600/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white sm:h-10"
                    >
                        <option value="">{{ __('All categories') }}</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(($filters['job_category_id'] ?? null) === $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end">
                    <button
                        type="submit"
                        class="ui-btn-interactive inline-flex min-h-11 w-full items-center justify-center rounded-lg bg-sky-600 px-6 text-sm font-semibold text-white hover:bg-sky-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-600 focus-visible:ring-offset-2 dark:bg-sky-500 dark:text-slate-950 dark:hover:bg-sky-400 dark:focus-visible:ring-offset-slate-900 sm:min-h-10 md:w-auto"
                    >
                        {{ __('Search') }}
                    </button>
                </div>
            </form>
        </section>

        @if (session('status'))
            <div role="status" class="rounded-xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm font-medium text-sky-900 dark:border-sky-800 dark:bg-sky-950/60 dark:text-sky-200">
                {{ session('status') }}
            </div>
        @endif

        <!-- Mobile Filters Toggle -->
        <div class="lg:hidden">
            <button
                type="button"
                @click="mobileFiltersOpen = ! mobileFiltersOpen"
                :aria-expanded="mobileFiltersOpen.toString()"
                class="ui-btn-interactive inline-flex min-h-11 items-center justify-center gap-2 rounded-lg border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800"
            >
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75" />
                </svg>
                <span>{{ __('Filters') }}</span>
            </button>
        </div>

        <!-- Two-Column Browse Layout -->
        <div class="grid gap-6 lg:grid-cols-[288px_1fr] lg:items-start">
            <!-- Left Column: Sticky Filter Sidebar -->
            <aside
                x-bind:class="mobileFiltersOpen ? 'block' : 'hidden lg:block'"
                class="w-full lg:sticky lg:top-24 lg:w-72"
            >
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3.5 dark:border-slate-800">
                        <h2 class="text-sm font-bold text-slate-900 dark:text-white">{{ __('Filters') }}</h2>
                        <a
                            href="{{ route('jobs.search') }}"
                            wire:navigate
                            @click="clearClientFilters()"
                            class="text-xs font-semibold text-sky-600 hover:text-sky-700 hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-600 dark:text-sky-400 dark:hover:text-sky-300"
                        >
                            {{ __('Clear all') }}
                        </a>
                    </div>

                    <div class="mt-4 space-y-5">
                        <!-- Job Type -->
                        <fieldset class="space-y-2.5">
                            <legend class="text-xs font-bold tracking-wide text-slate-500 uppercase dark:text-slate-400">
                                {{ __('Job type') }}
                            </legend>
                            <div class="space-y-2">
                                @foreach (EmploymentType::cases() as $type)
                                    <label class="flex min-h-9 cursor-pointer items-center gap-2.5 rounded-md px-1 text-sm text-slate-700 transition hover:text-slate-900 dark:text-slate-300 dark:hover:text-white sm:min-h-7">
                                        <input
                                            type="checkbox"
                                            value="{{ $type->value }}"
                                            x-model="employmentTypes"
                                            class="size-4 rounded border-slate-300 text-sky-600 focus:ring-sky-600 dark:border-slate-700 dark:bg-slate-950"
                                        >
                                        <span>{{ $formatEnum($type->value) }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>

                        <!-- Work Mode -->
                        <fieldset class="space-y-2.5 border-t border-slate-100 pt-4 dark:border-slate-800">
                            <legend class="text-xs font-bold tracking-wide text-slate-500 uppercase dark:text-slate-400">
                                {{ __('Work mode') }}
                            </legend>
                            <div class="space-y-2">
                                @foreach (WorkLocationType::cases() as $mode)
                                    <label class="flex min-h-9 cursor-pointer items-center gap-2.5 rounded-md px-1 text-sm text-slate-700 transition hover:text-slate-900 dark:text-slate-300 dark:hover:text-white sm:min-h-7">
                                        <input
                                            type="checkbox"
                                            value="{{ $mode->value }}"
                                            x-model="workModes"
                                            class="size-4 rounded border-slate-300 text-sky-600 focus:ring-sky-600 dark:border-slate-700 dark:bg-slate-950"
                                        >
                                        <span>{{ $formatEnum($mode->value) }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    </div>
                </div>
            </aside>

            <!-- Right Column: Results Header + Job Cards + Pagination -->
            <section aria-labelledby="results-heading" class="min-w-0 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h1 id="results-heading" class="text-base font-bold text-slate-900 dark:text-white">
                        {{ $jobs->total() }} {{ Str::plural('job', $jobs->total()) }} {{ __('found') }}
                    </h1>
                    <span class="text-xs font-medium text-slate-500 dark:text-slate-400">
                        {{ __('Sorted by newest') }}
                    </span>
                </div>

                <div class="grid gap-3.5">
                    @forelse ($jobs as $job)
                        <x-job-card
                            x-show="matchesJob('{{ $job->employment_type->value }}', '{{ $job->work_location_type->value }}')"
                            :job-id="$job->id"
                            :title="$job->title"
                            :company-name="$job->company?->name ?? ''"
                            :company-logo="$job->company?->logo"
                            :location="$job->location"
                            :employment-type="$job->employment_type->value"
                            :work-location-type="$job->work_location_type->value"
                            :experience-level="$job->experience_level?->value"
                            :category-name="$job->category?->name"
                            :salary-min="$job->salary_min"
                            :salary-max="$job->salary_max"
                            :posted-at="$job->created_at"
                            :is-saved="$savedJobIds->has($job->id)"
                            :saved-id="$savedJobIds->get($job->id)"
                            :is-applied="$activeApplicationJobIds->has($job->id)"
                            :can-quick-apply="$canQuickApply"
                            :available="true"
                        />
                    @empty
                        <div class="flex flex-col items-center rounded-xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center shadow-sm dark:border-slate-700 dark:bg-slate-900">
                            <span class="flex size-12 items-center justify-center rounded-full bg-sky-50 text-sky-600 dark:bg-sky-950/60 dark:text-sky-400" aria-hidden="true">
                                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                </svg>
                            </span>
                            <h2 class="mt-3 text-base font-bold text-slate-900 dark:text-white">{{ __('No jobs match your filters') }}</h2>
                            <p class="mt-1 max-w-sm text-sm text-slate-500 dark:text-slate-400">
                                {{ __('Try adjusting your search keywords, location, or category filter.') }}
                            </p>
                            <a
                                href="{{ route('jobs.search') }}"
                                wire:navigate
                                class="ui-btn-interactive mt-5 inline-flex min-h-11 items-center justify-center rounded-lg bg-sky-600 px-4 text-xs font-semibold text-white hover:bg-sky-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-600 dark:bg-sky-500 dark:text-slate-950 dark:hover:bg-sky-400 sm:min-h-9"
                            >
                                {{ __('Clear filters') }}
                            </a>
                        </div>
                    @endforelse
                </div>

                <div class="pt-2">
                    {{ $jobs->links() }}
                </div>
            </section>
        </div>
    </div>
</x-layouts::app>
