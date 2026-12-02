@php
    use Shagalni\Shared\Enums\ApplicationStatus;

    $user = auth()->user();
    $hasResume = $user?->resume()->exists() ?? false;
    $isVerified = $user?->hasVerifiedEmail() ?? false;
    $canQuickApply = $hasResume && $isVerified;

    $activeApplicationJobIds = $user
        ? $user->applications()
            ->where('status', '!=', ApplicationStatus::Withdrawn->value)
            ->whereNotNull('job_vacancy_id')
            ->pluck('job_vacancy_id')
            ->flip()
        : collect();

    $unavailableReasons = [
        'deleted' => __('This job has been deleted.'),
        'archived' => __('This job has been archived.'),
        'closed' => __('This job is closed.'),
        'expired' => __('The application deadline has passed.'),
        'company_inactive' => __('This company is not approved.'),
        'owner_inactive' => __('This company account is inactive.'),
    ];
@endphp

<x-layouts::app :title="__('Saved Jobs')">
    <div class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold tracking-wider text-sky-600 uppercase dark:text-sky-400">{{ __('Bookmarks') }}</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-3xl">{{ __('Saved Jobs') }}</h1>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">{{ __('Jobs you bookmarked to review and apply to later.') }}</p>
            </div>

            <a
                href="{{ route('jobs.search') }}"
                wire:navigate
                class="ui-btn-interactive inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 text-xs font-semibold text-slate-700 hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800 sm:min-h-9"
            >
                {{ __('Browse jobs') }}
            </a>
        </div>

        @if (session('status'))
            <div role="status" class="rounded-xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm font-medium text-sky-900 dark:border-sky-800 dark:bg-sky-950/60 dark:text-sky-200">
                {{ session('status') }}
            </div>
        @endif

        <div class="grid gap-3.5">
            @forelse ($savedJobs as $savedJob)
                @php
                    $job = $savedJob['job'];
                    $isAvailable = (bool) $savedJob['available'] && $job !== null;
                    $reasonMessage = $isAvailable
                        ? null
                        : ($unavailableReasons[$savedJob['unavailable_reason']] ?? __('This job is unavailable.'));
                @endphp

                <x-job-card
                    :job-id="$job['id'] ?? null"
                    :title="$job['title'] ?? __('Deleted job')"
                    :company-name="$job['company']['name'] ?? ''"
                    :company-logo="$job['company']['logo'] ?? null"
                    :location="$job['location'] ?? null"
                    :employment-type="$job['employment_type'] ?? null"
                    :work-location-type="$job['work_location_type'] ?? null"
                    :experience-level="$job['experience_level'] ?? null"
                    :category-name="$job['category']['name'] ?? null"
                    :salary-min="$job['salary_min'] ?? null"
                    :salary-max="$job['salary_max'] ?? null"
                    :posted-at="$job['created_at'] ?? null"
                    :is-saved="true"
                    :saved-id="$savedJob['id']"
                    :is-applied="$job !== null && $activeApplicationJobIds->has($job['id'])"
                    :can-quick-apply="$canQuickApply"
                    :available="$isAvailable"
                    :unavailable-reason="$reasonMessage"
                    :show-remove-button="true"
                />
            @empty
                <div class="flex flex-col items-center rounded-xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center shadow-sm dark:border-slate-700 dark:bg-slate-900">
                    <span class="flex size-12 items-center justify-center rounded-full bg-sky-50 text-sky-600 dark:bg-sky-950/60 dark:text-sky-400" aria-hidden="true">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
                        </svg>
                    </span>
                    <h2 class="mt-3 text-base font-bold text-slate-900 dark:text-white">{{ __('No saved jobs yet') }}</h2>
                    <p class="mt-1 max-w-sm text-sm text-slate-500 dark:text-slate-400">{{ __('Bookmark openings while browsing to compare and apply later.') }}</p>
                    <a
                        href="{{ route('jobs.search') }}"
                        wire:navigate
                        class="ui-btn-interactive mt-5 inline-flex min-h-11 items-center rounded-lg bg-sky-600 px-4 text-xs font-semibold text-white hover:bg-sky-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-600 dark:bg-sky-500 dark:text-slate-950 dark:hover:bg-sky-400 sm:min-h-9"
                    >
                        {{ __('Browse jobs') }}
                    </a>
                </div>
            @endforelse
        </div>

        <div class="pt-2">
            {{ $savedJobs->links() }}
        </div>
    </div>
</x-layouts::app>
