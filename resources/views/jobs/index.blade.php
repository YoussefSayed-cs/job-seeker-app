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

    $featuredJobs = (! $hasActiveSearch && $jobs->currentPage() === 1)
        ? $jobs->getCollection()->take(3)
        : collect();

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
        class="mx-auto w-full max-w-6xl space-y-6"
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
                <p class="text-xs font-bold tracking-wider text-teal-700 uppercase">{{ __('Job Search') }}</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                    {{ __('Browse Jobs') }}
                </h1>
                <p class="mt-1 text-sm text-slate-600">
                    {{ __('Discover active roles from verified employers.') }}
                    <span class="font-medium text-slate-800">({{ $jobs->total() }} {{ Str::plural('opening', $jobs->total()) }})</span>
                </p>
            </div>

            @unless ($hasResume)
                <div class="flex items-center justify-between gap-3 rounded-lg border border-teal-200 bg-teal-50 px-4 py-2.5 text-xs text-teal-900">
                    <span>{{ __('Add your CV to apply to roles directly.') }}</span>
                    <a
                        href="{{ route('profile.edit') }}#resume-section"
                        wire:navigate
                        class="shrink-0 font-semibold text-teal-700 underline underline-offset-2 hover:text-teal-900"
                    >
                        {{ __('Upload CV') }}
                    </a>
                </div>
            @endunless
        </div>

        @if (session('status'))
            <div role="status" class="rounded-lg border border-teal-200 bg-teal-50 px-4 py-3 text-sm font-medium text-teal-900">
                {{ session('status') }}
            </div>
        @endif

        <!-- Search & Filter Panel -->
        <section aria-label="{{ __('Search and filter jobs') }}" class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs sm:p-5">
            <form
                method="GET"
                action="{{ route('jobs.search') }}"
                class="grid gap-3 md:grid-cols-[1.2fr_1fr_1fr_auto]"
            >
                <div>
                    <label for="filter-title" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        {{ __('Job title or keyword') }}
                    </label>
                    <input
                        id="filter-title"
                        name="title"
                        type="search"
                        value="{{ $filters['title'] ?? '' }}"
                        placeholder="{{ __('e.g. Laravel Developer, Designer') }}"
                        class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/15"
                    >
                </div>

                <div>
                    <label for="filter-location" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        {{ __('Location') }}
                    </label>
                    <input
                        id="filter-location"
                        name="location"
                        type="search"
                        value="{{ $filters['location'] ?? '' }}"
                        placeholder="{{ __('e.g. Cairo, Remote') }}"
                        class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/15"
                    >
                </div>

                <div>
                    <label for="filter-category" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        {{ __('Category') }}
                    </label>
                    <select
                        id="filter-category"
                        name="job_category_id"
                        class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm text-slate-900 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/15"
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
                        class="inline-flex h-10 w-full items-center justify-center rounded-lg bg-teal-700 px-5 text-sm font-semibold text-white transition hover:bg-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-1 md:w-auto"
                    >
                        {{ __('Search') }}
                    </button>

                    @if ($hasActiveSearch)
                        <a
                            href="{{ route('jobs.search') }}"
                            wire:navigate
                            class="inline-flex h-10 items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                        >
                            {{ __('Clear') }}
                        </a>
                    @endif
                </div>
            </form>

            <!-- Job Type & Work Location Filters -->
            <div class="mt-4 flex flex-col gap-3 border-t border-slate-100 pt-4 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between">
                <div class="flex flex-wrap items-center gap-1.5">
                    <span class="me-1 text-xs font-semibold text-slate-500">{{ __('Job type:') }}</span>
                    <button
                        type="button"
                        @click="employmentType = 'all'"
                        :class="employmentType === 'all' ? 'border-slate-900 bg-slate-900 text-white' : 'border-slate-200 bg-white text-slate-700 hover:border-teal-600'"
                        class="rounded-md border px-2.5 py-1 text-xs font-medium transition"
                    >
                        {{ __('All') }}
                    </button>
                    @foreach (EmploymentType::cases() as $type)
                        <button
                            type="button"
                            @click="employmentType = '{{ $type->value }}'"
                            :class="employmentType === '{{ $type->value }}' ? 'border-slate-900 bg-slate-900 text-white' : 'border-slate-200 bg-white text-slate-700 hover:border-teal-600'"
                            class="rounded-md border px-2.5 py-1 text-xs font-medium transition"
                        >
                            {{ $formatEnum($type->value) }}
                        </button>
                    @endforeach
                </div>

                <div class="flex flex-wrap items-center gap-1.5">
                    <span class="me-1 text-xs font-semibold text-slate-500">{{ __('Work mode:') }}</span>
                    <button
                        type="button"
                        @click="workMode = 'all'"
                        :class="workMode === 'all' ? 'border-teal-700 bg-teal-700 text-white' : 'border-slate-200 bg-white text-slate-700 hover:border-teal-600'"
                        class="rounded-md border px-2.5 py-1 text-xs font-medium transition"
                    >
                        {{ __('All') }}
                    </button>
                    @foreach (WorkLocationType::cases() as $mode)
                        <button
                            type="button"
                            @click="workMode = '{{ $mode->value }}'"
                            :class="workMode === '{{ $mode->value }}' ? 'border-teal-700 bg-teal-700 text-white' : 'border-slate-200 bg-white text-slate-700 hover:border-teal-600'"
                            class="rounded-md border px-2.5 py-1 text-xs font-medium transition"
                        >
                            {{ $formatEnum($mode->value) }}
                        </button>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Featured / Recommended Section (Real Latest Openings) -->
        @if ($featuredJobs->isNotEmpty())
            <section aria-labelledby="featured-jobs-heading" class="space-y-3" x-show="employmentType === 'all' && workMode === 'all'">
                <div class="flex items-center justify-between">
                    <h2 id="featured-jobs-heading" class="text-base font-bold text-slate-900">
                        {{ __('Recommended Openings') }}
                    </h2>
                    <span class="text-xs font-medium text-slate-500">{{ __('Newest verified roles') }}</span>
                </div>

                <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($featuredJobs as $featuredJob)
                        @php
                            $salaryLabel = $formatSalary($featuredJob->salary_min, $featuredJob->salary_max);
                            $isApplied = $activeApplications->has($featuredJob->id);
                            $savedId = $savedJobIds->get($featuredJob->id);
                        @endphp
                        <article class="flex flex-col justify-between rounded-xl border border-slate-200 bg-white p-5 shadow-xs transition hover:border-teal-600/60 hover:shadow-sm">
                            <div class="space-y-3">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex min-w-0 items-center gap-3">
                                        @if ($featuredJob->company?->logo)
                                            <img
                                                src="{{ Storage::disk('public')->url($featuredJob->company->logo) }}"
                                                alt="{{ $featuredJob->company->name }}"
                                                class="size-10 shrink-0 rounded-lg border border-slate-200 object-cover"
                                            >
                                        @else
                                            <span class="flex size-10 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-slate-100 text-sm font-bold text-slate-700">
                                                {{ mb_strtoupper(mb_substr((string) ($featuredJob->company?->name ?? 'C'), 0, 1)) }}
                                            </span>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="truncate text-xs font-semibold text-teal-700">
                                                {{ $featuredJob->company?->name }}
                                            </p>
                                            <p class="text-xs text-slate-500">
                                                {{ $featuredJob->created_at?->diffForHumans() }}
                                            </p>
                                        </div>
                                    </div>

                                    @if ($featuredJob->category)
                                        <span class="shrink-0 rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-700">
                                            {{ $featuredJob->category->name }}
                                        </span>
                                    @endif
                                </div>

                                <div>
                                    <h3 class="text-base font-bold text-slate-900">
                                        <a href="{{ route('jobs.show', $featuredJob) }}" wire:navigate class="hover:text-teal-700">
                                            {{ $featuredJob->title }}
                                        </a>
                                    </h3>
                                    <p class="mt-1 text-xs text-slate-600">
                                        {{ $featuredJob->location }} · {{ $formatEnum($featuredJob->employment_type->value) }} · {{ $formatEnum($featuredJob->work_location_type->value) }}
                                    </p>
                                </div>

                                @if ($salaryLabel)
                                    <p class="text-xs font-semibold text-slate-900">
                                        {{ __('Salary:') }} {{ $salaryLabel }}
                                    </p>
                                @endif
                            </div>

                            <div class="mt-4 flex items-center justify-between gap-2 border-t border-slate-100 pt-3.5">
                                @if ($isApplied)
                                    <a
                                        href="{{ route('applications.show', $activeApplications->get($featuredJob->id)) }}"
                                        wire:navigate
                                        class="inline-flex h-8 items-center rounded-md bg-teal-50 px-3 text-xs font-semibold text-teal-800 hover:bg-teal-100"
                                    >
                                        {{ __('Applied') }}
                                    </a>
                                @else
                                    <a
                                        href="{{ route('jobs.show', $featuredJob) }}"
                                        wire:navigate
                                        class="inline-flex h-8 items-center rounded-md bg-teal-700 px-3 text-xs font-semibold text-white transition hover:bg-teal-800"
                                    >
                                        {{ __('Apply now') }}
                                    </a>
                                @endif

                                @if ($savedId)
                                    <form method="POST" action="{{ route('saved-jobs.destroy', $savedId) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="inline-flex h-8 items-center rounded-md border border-slate-200 bg-slate-50 px-2.5 text-xs font-medium text-slate-700 transition hover:bg-slate-100"
                                        >
                                            {{ __('Saved') }}
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('saved-jobs.store') }}">
                                        @csrf
                                        <input type="hidden" name="job_id" value="{{ $featuredJob->id }}">
                                        <button
                                            type="submit"
                                            class="inline-flex h-8 items-center rounded-md border border-slate-300 bg-white px-2.5 text-xs font-medium text-slate-700 transition hover:border-teal-600 hover:text-teal-800"
                                        >
                                            {{ __('Save') }}
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Recent / Matching Job Listings -->
        <section aria-labelledby="listings-heading" class="space-y-3">
            <div class="flex items-center justify-between">
                <h2 id="listings-heading" class="text-base font-bold text-slate-900">
                    {{ $hasActiveSearch ? __('Matching Job Listings') : __('Recent Job Listings') }}
                </h2>
                <span class="text-xs text-slate-500">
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
                    @endphp
                    <article
                        x-show="matchesJob('{{ $job->employment_type->value }}', '{{ $job->work_location_type->value }}')"
                        class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs transition hover:border-teal-600/60 hover:shadow-sm"
                    >
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                            <div class="flex min-w-0 items-start gap-4">
                                @if ($job->company?->logo)
                                    <img
                                        src="{{ Storage::disk('public')->url($job->company->logo) }}"
                                        alt="{{ $job->company->name }}"
                                        class="size-12 shrink-0 rounded-lg border border-slate-200 object-cover"
                                    >
                                @else
                                    <span class="flex size-12 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-slate-100 text-base font-bold text-slate-700">
                                        {{ mb_strtoupper(mb_substr((string) ($job->company?->name ?? 'C'), 0, 1)) }}
                                    </span>
                                @endif

                                <div class="min-w-0 space-y-1.5">
                                    <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1">
                                        <span class="text-sm font-semibold text-teal-700">{{ $job->company?->name }}</span>
                                        <span class="text-xs text-slate-400">·</span>
                                        <span class="text-xs text-slate-500">{{ $job->created_at?->format('M j, Y') }}</span>
                                    </div>

                                    <h3 class="text-lg font-bold text-slate-900">
                                        <a href="{{ route('jobs.show', $job) }}" wire:navigate class="hover:text-teal-700">
                                            {{ $job->title }}
                                        </a>
                                    </h3>

                                    <div class="flex flex-wrap items-center gap-2 pt-0.5 text-xs">
                                        <span class="rounded-md bg-slate-100 px-2.5 py-1 font-medium text-slate-700">
                                            {{ $job->location }}
                                        </span>
                                        <span class="rounded-md bg-slate-100 px-2.5 py-1 font-medium text-slate-700">
                                            {{ $formatEnum($job->employment_type->value) }}
                                        </span>
                                        <span class="rounded-md bg-slate-100 px-2.5 py-1 font-medium text-slate-700">
                                            {{ $formatEnum($job->work_location_type->value) }}
                                        </span>
                                        @if ($job->experience_level)
                                            <span class="rounded-md bg-slate-100 px-2.5 py-1 font-medium text-slate-700">
                                                {{ $formatEnum($job->experience_level->value) }}
                                            </span>
                                        @endif
                                        @if ($job->category)
                                            <span class="rounded-md border border-slate-200 bg-white px-2.5 py-1 font-medium text-slate-600">
                                                {{ $job->category->name }}
                                            </span>
                                        @endif
                                        @if ($salaryLabel)
                                            <span class="rounded-md bg-teal-50 px-2.5 py-1 font-semibold text-teal-800">
                                                {{ $salaryLabel }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="flex shrink-0 flex-wrap items-center gap-2.5 border-t border-slate-100 pt-3 lg:border-t-0 lg:pt-0">
                                @if ($savedId)
                                    <form method="POST" action="{{ route('saved-jobs.destroy', $savedId) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="inline-flex h-9 items-center justify-center rounded-lg border border-slate-200 bg-slate-50 px-3.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-100"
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
                                            class="inline-flex h-9 items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 text-xs font-semibold text-slate-700 transition hover:border-teal-600 hover:text-teal-800"
                                        >
                                            {{ __('Save') }}
                                        </button>
                                    </form>
                                @endif

                                @if ($isApplied)
                                    <a
                                        href="{{ route('applications.show', $applicationId) }}"
                                        wire:navigate
                                        class="inline-flex h-9 items-center justify-center rounded-lg border border-teal-200 bg-teal-50 px-4 text-xs font-semibold text-teal-800 transition hover:bg-teal-100"
                                    >
                                        {{ __('Applied · View status') }}
                                    </a>
                                @elseif ($hasResume && $isVerified)
                                    <a
                                        href="{{ route('jobs.show', $job) }}"
                                        wire:navigate
                                        class="inline-flex h-9 items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                                    >
                                        {{ __('Details') }}
                                    </a>
                                    <form
                                        method="POST"
                                        action="{{ route('jobs.apply', $job) }}"
                                        onsubmit="this.querySelector('button[type=submit]').disabled = true"
                                    >
                                        @csrf
                                        <button
                                            type="submit"
                                            class="inline-flex h-9 items-center justify-center rounded-lg bg-teal-700 px-4 text-xs font-semibold text-white transition hover:bg-teal-800"
                                        >
                                            {{ __('Apply') }}
                                        </button>
                                    </form>
                                @else
                                    <a
                                        href="{{ route('jobs.show', $job) }}"
                                        wire:navigate
                                        class="inline-flex h-9 items-center justify-center rounded-lg bg-teal-700 px-4 text-xs font-semibold text-white transition hover:bg-teal-800"
                                    >
                                        {{ __('View & Apply') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center">
                        <p class="text-sm font-semibold text-slate-900">{{ __('No matching jobs found.') }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ __('Try adjusting your search keywords, location, or category filter.') }}</p>
                    </div>
                @endforelse
            </div>
        </section>

        <div>
            {{ $jobs->links() }}
        </div>
    </div>
</x-layouts::app>
