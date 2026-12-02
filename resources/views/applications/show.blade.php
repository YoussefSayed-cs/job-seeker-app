<x-layouts::app :title="$application->job_title">
    <div class="mx-auto w-full max-w-4xl space-y-6">
        <a
            href="{{ route('applications.index') }}"
            wire:navigate
            class="inline-flex min-h-11 items-center gap-2 text-sm font-medium text-slate-600 transition hover:text-teal-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:text-slate-400 dark:hover:text-teal-400"
        >
            <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M17 10a.75.75 0 0 1-.75.75H5.56l3.22 3.22a.75.75 0 1 1-1.06 1.06l-4.5-4.5a.75.75 0 0 1 0-1.06l4.5-4.5a.75.75 0 1 1 1.06 1.06l-3.22 3.22h10.69A.75.75 0 0 1 17 10Z" clip-rule="evenodd" /></svg>
            {{ __('Back to My Applications') }}
        </a>

        @if (session('status'))
            <div role="status" class="rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm font-medium text-teal-900 dark:border-teal-800 dark:bg-teal-950/60 dark:text-teal-200">
                {{ session('status') }}
            </div>
        @endif

        <article class="space-y-6 rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-6">
            <x-application-header :application="$application" :show-details="false" />
            <x-application-stepper :application="$application" />

            <section class="space-y-4 border-t border-slate-100 pt-5 dark:border-slate-800">
                <h2 class="text-base font-bold text-slate-900 dark:text-white">{{ __('Status history') }}</h2>
                <x-application-status-history :histories="$application->statusHistories" />
            </section>

            <section class="space-y-3 border-t border-slate-100 pt-5 dark:border-slate-800">
                <h2 class="text-base font-bold text-slate-900 dark:text-white">{{ __('Job summary') }}</h2>
                @if ($application->jobVacancy)
                    @php($job = $application->jobVacancy)
                    <dl class="grid gap-4 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="text-slate-500 dark:text-slate-400">{{ __('Location') }}</dt>
                            <dd class="mt-1 font-medium text-slate-900 dark:text-slate-100">{{ $job->location ?: __('Not specified') }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500 dark:text-slate-400">{{ __('Category') }}</dt>
                            <dd class="mt-1 font-medium text-slate-900 dark:text-slate-100">{{ $job->category?->name ?? __('Not specified') }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500 dark:text-slate-400">{{ __('Employment type') }}</dt>
                            <dd class="mt-1 font-medium text-slate-900 dark:text-slate-100">{{ \Illuminate\Support\Str::headline($job->employment_type->value) }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500 dark:text-slate-400">{{ __('Work mode') }}</dt>
                            <dd class="mt-1 font-medium text-slate-900 dark:text-slate-100">{{ \Illuminate\Support\Str::headline($job->work_location_type->value) }}</dd>
                        </div>
                        @if ($job->experience_level)
                            <div>
                                <dt class="text-slate-500 dark:text-slate-400">{{ __('Experience level') }}</dt>
                                <dd class="mt-1 font-medium text-slate-900 dark:text-slate-100">{{ \Illuminate\Support\Str::headline($job->experience_level->value) }}</dd>
                            </div>
                        @endif
                    </dl>
                @else
                    <p class="text-sm text-slate-600 dark:text-slate-400">{{ __('This job is no longer available. The application details are shown from your application record.') }}</p>
                @endif
            </section>

            @if ($application->resumeSnapshot)
                <section class="border-t border-slate-100 pt-5 dark:border-slate-800">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">{{ __('Resume used') }}</h2>
                    <p class="mt-2 break-all text-sm text-slate-600 dark:text-slate-300">{{ $application->resumeSnapshot->original_name }}</p>
                </section>
            @endif

            <x-application-withdrawal :application="$application" />
        </article>
    </div>
</x-layouts::app>
