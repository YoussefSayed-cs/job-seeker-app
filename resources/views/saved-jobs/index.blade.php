@php
    use Shagalni\Shared\Enums\ApplicationStatus;

    $activeApplications = auth()->user()->applications()
        ->where('status', '!=', ApplicationStatus::Withdrawn->value)
        ->whereNotNull('job_vacancy_id')
        ->pluck('id', 'job_vacancy_id');
@endphp

<x-layouts::app :title="__('Saved Jobs')">
    <div class="space-y-6">
        <div>
            <p class="text-xs font-bold tracking-wider text-teal-700 uppercase dark:text-teal-400">{{ __('Bookmarks') }}</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-3xl">{{ __('Saved Jobs') }}</h1>
            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">{{ __('Jobs you bookmarked to review and apply to later.') }}</p>
        </div>

        @if (session('status'))
            <div role="status" class="rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm font-medium text-teal-900 dark:border-teal-800 dark:bg-teal-950/60 dark:text-teal-200">{{ session('status') }}</div>
        @endif

        <div class="space-y-3.5">
            @forelse ($savedJobs as $savedJob)
                @php
                    $job = $savedJob['job'];
                    $jobId = $job['id'] ?? null;
                    $applicationId = $jobId ? $activeApplications->get($jobId) : null;
                    $unavailableReasons = [
                        'deleted' => __('This job has been deleted.'),
                        'archived' => __('This job has been archived.'),
                        'closed' => __('This job is closed.'),
                        'expired' => __('The application deadline has passed.'),
                        'company_inactive' => __('This company is not approved.'),
                        'owner_inactive' => __('This company account is inactive.'),
                    ];
                @endphp
                <x-job-card
                    :job="$job"
                    :saved-id="$savedJob['id']"
                    :saved-job-id="$savedJob['id']"
                    :is-saved="true"
                    :is-applied="$applicationId !== null"
                    :application-id="$applicationId"
                    :available="$savedJob['available']"
                    :unavailable-reason="$unavailableReasons[$savedJob['unavailable_reason']] ?? null"
                    :show-remove="true"
                />
            @empty
                <div class="flex flex-col items-center rounded-xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center shadow-sm dark:border-slate-700 dark:bg-slate-900">
                    <span class="flex size-12 items-center justify-center rounded-full bg-slate-100 text-teal-700 dark:bg-slate-800 dark:text-teal-400" aria-hidden="true">
                        <svg class="size-6" viewBox="0 0 24 24" fill="currentColor"><path d="M6.75 3A2.75 2.75 0 0 0 4 5.75V21l8-4 8 4V5.75A2.75 2.75 0 0 0 17.25 3h-10.5Z" /></svg>
                    </span>
                    <h2 class="mt-3 text-base font-bold text-slate-900 dark:text-white">{{ __('No saved jobs yet') }}</h2>
                    <a href="{{ route('jobs.search') }}" wire:navigate class="mt-5 inline-flex min-h-11 items-center justify-center rounded-lg bg-teal-700 px-4 text-sm font-semibold text-white transition hover:bg-teal-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:bg-teal-600 dark:hover:bg-teal-500 dark:focus-visible:ring-offset-slate-900">{{ __('Browse jobs') }}</a>
                </div>
            @endforelse
        </div>

        <div class="pt-2">{{ $savedJobs->links() }}</div>
    </div>
</x-layouts::app>