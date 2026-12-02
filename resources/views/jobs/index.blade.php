@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;
    use Shagalni\Shared\Enums\ApplicationStatus;
    use Shagalni\Shared\Enums\EmploymentType;
    use Shagalni\Shared\Enums\WorkLocationType;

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

    $hasActiveSearch = filled($filters['title'] ?? null)
        || filled($filters['location'] ?? null)
        || filled($filters['job_category_id'] ?? null);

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

    $formatSalary = static function ($min, $max): ?string {
        if ($min === null && $max === null) {
            return null;
        }

        if ($min !== null && $max !== null) {
            return number_format((float) $min).' – '.number_format((float) $max);
        }

        if ($min !== null) {
            return 'From '.number_format((float) $min);
        }

        return 'Up to '.number_format((float) $max);
    };
@endphp

<x-layouts::app :title="__('Browse Jobs')">
    <div
        class="space-y-6"
        x-data="{
            employmentType: 'all',
            workMode: 'all',
            matchesJob(emp, mode) {
                return (this.employmentType === 'all' || this.employmentType === emp)
                    && (this.workMode === 'all' || this.workMode === mode);
            }
        }"
    >
        <!-- Page Header -->
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold tracking-wider text-teal-700 uppercase dark:text-teal-400">{{ __('Job Search') }}</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-3xl">
                    {{ __('Browse Jobs') }}
                </h1>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                    {{ __('Discover active roles from verified employers.') }}
                    <span class="font-medium text-slate-800 dark:text-slate-200">({{ $jobs->total() }} {{ Str::plural('opening', $jobs->total()) }})</span>
                </p>
            </div>
        </div>

        @if (session('status'))
            <div role="status" class="rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm font-medium text-teal-900 dark:border-teal-800 dark:bg-teal-950/60 dark:text-teal-200">
                {{ session('status') }}
            </div>
        @endif

        <!-- Search & Filter Panel -->
        <section aria-label="{{ __('Search and filter jobs') }}" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-5">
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
                        class="h-11 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm text-slate-900 placeholder:text-slate-400 focus-visible:border-teal-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-500 sm:h-10"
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
                        class="h-11 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm text-slate-900 placeholder:text-slate-400 focus-visible:border-teal-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-500 sm:h-10"
                    >
                </div>

                <div>
                    <label for="filter-category" class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300">
                        {{ __('Category') }}
                    </label>
                    <select
                        id="filter-category"
                        name="job_category_id"
                        class="h-11 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm text-slate-900 focus-visible:border-teal-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white sm:h-10"
                    >
                        <option value="">{{ __('All categories') }}</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(($filters['job_category_id'] ?? null) === $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button
                        type="submit"
                        class="inline-flex min-h-11 w-full items-center justify-center rounded-lg bg-teal-700 px-5 text-sm font-semibold text-white transition hover:bg-teal-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:bg-teal-600 dark:hover:bg-teal-500 dark:focus-visible:ring-offset-slate-900 sm:min-h-10 md:w-auto"
                    >
                        {{ __('Search jobs') }}
                    </button>

                    @if ($hasActiveSearch)
                        <a
                            href="{{ route('jobs.search') }}"
                            wire:navigate
                            class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800 sm:min-h-10"
                        >
                            {{ __('Clear') }}
                        </a>
                    @endif
                </div>
            </form>

            <!-- Job Type & Work Mode Filters -->
            <div class="mt-4 flex flex-col gap-3 border-t border-slate-100 pt-4 dark:border-slate-800 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between">
                <div class="flex flex-wrap items-center gap-1.5">
                    <span class="me-1 text-xs font-semibold text-slate-500 dark:text-slate-400">{{ __('Job type:') }}</span>
                    <button
                        type="button"
                        @click="employmentType = 'all'"
                        :class="employmentType === 'all' ? 'border-slate-900 bg-slate-900 text-white dark:border-teal-500 dark:bg-teal-600' : 'border-slate-200 bg-white text-slate-700 hover:border-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-teal-400'"
                        class="min-h-11 rounded-lg border px-3 text-xs font-medium transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 sm:min-h-8"
                    >
                        {{ __('All') }}
                    </button>
                    @foreach (EmploymentType::cases() as $type)
                        <button
                            type="button"
                            @click="employmentType = '{{ $type->value }}'"
                            :class="employmentType === '{{ $type->value }}' ? 'border-slate-900 bg-slate-900 text-white dark:border-teal-500 dark:bg-teal-600' : 'border-slate-200 bg-white text-slate-700 hover:border-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-teal-400'"
                            class="min-h-11 rounded-lg border px-3 text-xs font-medium transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 sm:min-h-8"
                        >
                            {{ $formatEnum($type->value) }}
                        </button>
                    @endforeach
                </div>

                <div class="flex flex-wrap items-center gap-1.5">
                    <span class="me-1 text-xs font-semibold text-slate-500 dark:text-slate-400">{{ __('Work mode:') }}</span>
                    <button
                        type="button"
                        @click="workMode = 'all'"
                        :class="workMode === 'all' ? 'border-teal-700 bg-teal-700 text-white dark:border-teal-500 dark:bg-teal-600' : 'border-slate-200 bg-white text-slate-700 hover:border-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-teal-400'"
                        class="min-h-11 rounded-lg border px-3 text-xs font-medium transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 sm:min-h-8"
                    >
                        {{ __('All') }}
                    </button>
                    @foreach (WorkLocationType::cases() as $mode)
                        <button
                            type="button"
                            @click="workMode = '{{ $mode->value }}'"
                            :class="workMode === '{{ $mode->value }}' ? 'border-teal-700 bg-teal-700 text-white dark:border-teal-500 dark:bg-teal-600' : 'border-slate-200 bg-white text-slate-700 hover:border-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-teal-400'"
                            class="min-h-11 rounded-lg border px-3 text-xs font-medium transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 sm:min-h-8"
                        >
                            {{ $formatEnum($mode->value) }}
                        </button>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Main Two-Column Job Board Grid -->
        <div class="grid gap-6 lg:grid-cols-[1fr_300px] lg:items-start">
            <!-- Left: Job Listings Feed -->
            <section aria-labelledby="listings-heading" class="min-w-0 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 id="listings-heading" class="text-base font-bold text-slate-900 dark:text-white">
                        {{ $hasActiveSearch ? __('Matching Job Listings') : __('Recent Job Listings') }}
                    </h2>
                    <span class="text-xs text-slate-500 dark:text-slate-400">
                        {{ __('Sorted by newest') }}
                    </span>
                </div>

                <div class="grid gap-3.5">
                    @forelse ($jobs as $job)
                        @php
                            $salaryLabel = $formatSalary($job->salary_min, $job->salary_max);
                            $isApplied = $activeApplications->has($job->id);
                            $applicationId = $activeApplications->get($job->id);
                            $savedId = $savedJobIds->get($job->id);
                            $companyInitial = mb_strtoupper(mb_substr((string) ($job->company?->name ?? 'C'), 0, 1));
                        @endphp
                        <article
                            x-show="matchesJob('{{ $job->employment_type->value }}', '{{ $job->work_location_type->value }}')"
                            class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-teal-600/60 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-teal-500/60"
                        >
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                <div class="flex min-w-0 items-start gap-4">
                                    @if ($job->company?->logo)
                                        <img
                                            src="{{ Storage::disk('public')->url($job->company->logo) }}"
                                            alt="{{ $job->company->name }}"
                                            onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');"
                                            class="size-12 shrink-0 rounded-lg border border-slate-200 object-cover dark:border-slate-700"
                                        >
                                        <span class="hidden size-12 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-slate-100 text-base font-bold text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                                            {{ $companyInitial }}
                                        </span>
                                    @else
                                        <span class="flex size-12 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-slate-100 text-base font-bold text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                                            {{ $companyInitial }}
                                        </span>
                                    @endif

                                    <div class="min-w-0 space-y-1.5">
                                        <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                                            <span class="text-sm font-semibold text-teal-700 dark:text-teal-400">{{ $job->company?->name }}</span>
                                            <span class="text-xs text-slate-400 dark:text-slate-600">·</span>
                                            <span class="text-xs text-slate-500 dark:text-slate-400">{{ $job->created_at?->diffForHumans() ?? $job->created_at?->format('M j, Y') }}</span>
                                        </div>

                                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                                            <a
                                                href="{{ route('jobs.show', $job) }}"
                                                wire:navigate
                                                class="rounded-sm hover:text-teal-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:hover:text-teal-400"
                                            >
                                                {{ $job->title }}
                                            </a>
                                        </h3>

                                        <div class="flex flex-wrap items-center gap-1.5 pt-0.5 text-xs">
                                            <span class="rounded-md bg-slate-100 px-2.5 py-1 font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                                {{ $job->location }}
                                            </span>
                                            <span class="rounded-md bg-slate-100 px-2.5 py-1 font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                                {{ $formatEnum($job->employment_type->value) }}
                                            </span>
                                            <span class="rounded-md bg-slate-100 px-2.5 py-1 font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                                {{ $formatEnum($job->work_location_type->value) }}
                                            </span>
                                            @if ($job->experience_level)
                                                <span class="rounded-md bg-slate-100 px-2.5 py-1 font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                                    {{ $formatEnum($job->experience_level->value) }}
                                                </span>
                                            @endif
                                            @if ($job->category)
                                                <span class="rounded-md border border-slate-200 bg-white px-2.5 py-1 font-medium text-slate-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300">
                                                    {{ $job->category->name }}
                                                </span>
                                            @endif
                                            @if ($salaryLabel)
                                                <span class="rounded-md bg-teal-50 px-2.5 py-1 font-semibold text-teal-800 dark:bg-teal-950/70 dark:text-teal-300">
                                                    {{ $salaryLabel }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="flex shrink-0 flex-wrap items-center gap-2 border-t border-slate-100 pt-3 dark:border-slate-800 sm:border-t-0 sm:pt-0">
                                    @if ($savedId)
                                        <form method="POST" action="{{ route('saved-jobs.destroy', $savedId) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-200 bg-slate-50 px-3.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700 sm:min-h-9"
                                            >
                                                {{ __('Saved') }}
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('saved-jobs.store') }}">
                                            @csrf
                                            <input type="hidden" name="job_id" value="{{ $job->id }}">
                                            <button
                                                type="submit"
                                                class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 text-xs font-semibold text-slate-700 transition hover:border-teal-600 hover:text-teal-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-teal-400 dark:hover:text-teal-300 sm:min-h-9"
                                            >
                                                {{ __('Save') }}
                                            </button>
                                        </form>
                                    @endif

                                    @if ($isApplied)
                                        <a
                                            href="{{ route('applications.show', $applicationId) }}"
                                            wire:navigate
                                            class="inline-flex min-h-11 items-center justify-center rounded-lg border border-teal-200 bg-teal-50 px-4 text-xs font-semibold text-teal-800 transition hover:bg-teal-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:border-teal-800 dark:bg-teal-950/60 dark:text-teal-300 dark:hover:bg-teal-950 sm:min-h-9"
                                        >
                                            {{ __('Applied · View status') }}
                                        </a>
                                    @elseif ($hasResume && $isVerified)
                                        <form
                                            method="POST"
                                            action="{{ route('jobs.apply', $job) }}"
                                            onsubmit="this.querySelector('button[type=submit]').disabled = true"
                                        >
                                            @csrf
                                            <button
                                                type="submit"
                                                class="inline-flex min-h-11 items-center justify-center rounded-lg bg-teal-700 px-4 text-xs font-semibold text-white transition hover:bg-teal-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:bg-teal-600 dark:hover:bg-teal-500 dark:focus-visible:ring-offset-slate-900 sm:min-h-9"
                                            >
                                                {{ __('Apply') }}
                                            </button>
                                        </form>
                                    @else
                                        <a
                                            href="{{ route('jobs.show', $job) }}"
                                            wire:navigate
                                            class="inline-flex min-h-11 items-center justify-center rounded-lg bg-teal-700 px-4 text-xs font-semibold text-white transition hover:bg-teal-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:bg-teal-600 dark:hover:bg-teal-500 dark:focus-visible:ring-offset-slate-900 sm:min-h-9"
                                        >
                                            {{ __('View & Apply') }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="flex flex-col items-center rounded-xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center shadow-sm dark:border-slate-700 dark:bg-slate-900">
                            <span class="flex size-12 items-center justify-center rounded-full bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400" aria-hidden="true">
                                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                </svg>
                            </span>
                            <h3 class="mt-3 text-base font-bold text-slate-900 dark:text-white">{{ __('No matching jobs found') }}</h3>
                            <p class="mt-1 max-w-sm text-sm text-slate-500 dark:text-slate-400">
                                {{ __('Try adjusting your search keywords, location, or category filter to see more openings.') }}
                            </p>
                            <a
                                href="{{ route('jobs.search') }}"
                                wire:navigate
                                class="mt-5 inline-flex min-h-11 items-center justify-center rounded-lg bg-teal-700 px-4 text-xs font-semibold text-white transition hover:bg-teal-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:bg-teal-600 dark:hover:bg-teal-500 sm:min-h-9"
                            >
                                {{ __('Reset filters') }}
                            </a>
                        </div>
                    @endforelse
                </div>

                <div class="pt-2">
                    {{ $jobs->links() }}
                </div>
            </section>

            <!-- Right Rail: Candidate Summary -->
            <aside class="space-y-4 lg:sticky lg:top-24">
                <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h2 class="text-sm font-bold tracking-wide text-slate-900 uppercase dark:text-white">{{ __('Your Job Search') }}</h2>

                    <dl class="mt-4 space-y-3 text-sm">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3 dark:border-slate-800">
                            <dt class="text-slate-600 dark:text-slate-400">{{ __('Resume status') }}</dt>
                            <dd>
                                @if ($hasResume)
                                    <span class="rounded-md bg-green-50 px-2 py-0.5 text-xs font-semibold text-green-700 dark:bg-green-950/60 dark:text-green-300">{{ __('Ready') }}</span>
                                @else
                                    <a href="{{ route('profile.edit') }}#resume-section" wire:navigate class="text-xs font-semibold text-teal-700 underline underline-offset-2 dark:text-teal-400">
                                        {{ __('Upload CV') }}
                                    </a>
                                @endif
                            </dd>
                        </div>

                        <div class="flex items-center justify-between border-b border-slate-100 pb-3 dark:border-slate-800">
                            <dt class="text-slate-600 dark:text-slate-400">{{ __('Active applications') }}</dt>
                            <dd>
                                <a href="{{ route('applications.index') }}" wire:navigate class="font-semibold text-slate-900 hover:text-teal-700 dark:text-white dark:hover:text-teal-400">
                                    {{ $activeApplications->count() }}
                                </a>
                            </dd>
                        </div>

                        <div class="flex items-center justify-between">
                            <dt class="text-slate-600 dark:text-slate-400">{{ __('Saved jobs') }}</dt>
                            <dd>
                                <a href="{{ route('saved-jobs.index') }}" wire:navigate class="font-semibold text-slate-900 hover:text-teal-700 dark:text-white dark:hover:text-teal-400">
                                    {{ $savedJobIds->count() }}
                                </a>
                            </dd>
                        </div>
                    </dl>

                    <div class="mt-5 border-t border-slate-100 pt-4 dark:border-slate-800">
                        <a
                            href="{{ route('profile.edit') }}"
                            wire:navigate
                            class="inline-flex min-h-11 w-full items-center justify-center rounded-lg border border-slate-300 bg-white px-4 text-xs font-semibold text-slate-700 transition hover:border-teal-600 hover:text-teal-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-teal-400 dark:hover:text-teal-300 sm:min-h-9"
                        >
                            {{ __('Manage Profile & CV') }}
                        </a>
                    </div>
                </section>
            </aside>
        </div>
    </div>
</x-layouts::app>
