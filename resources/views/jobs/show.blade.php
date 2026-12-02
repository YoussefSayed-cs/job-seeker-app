@php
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
    if ($job->salary_min !== null || $job->salary_max !== null) {
        if ($job->salary_min !== null && $job->salary_max !== null) {
            $salaryLabel = $job->salary_min.' – '.$job->salary_max;
        } elseif ($job->salary_min !== null) {
            $salaryLabel = 'From '.$job->salary_min;
        } else {
            $salaryLabel = 'Up to '.$job->salary_max;
        }
    }

    $companyInitial = mb_strtoupper(mb_substr((string) ($job->company?->name ?? 'C'), 0, 1));
@endphp

<x-layouts::app :title="$job->title">
    <div class="space-y-6">
        <div>
            <a
                href="{{ route('jobs.search') }}"
                wire:navigate
                class="inline-flex min-h-11 items-center gap-1.5 text-sm font-medium text-slate-600 transition hover:text-teal-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:text-slate-400 dark:hover:text-teal-400 sm:min-h-0"
            >
                <span aria-hidden="true">←</span>
                <span>{{ __('Back to Browse Jobs') }}</span>
            </a>
        </div>

        @if (session('status'))
            <div role="status" class="rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm font-medium text-teal-900 dark:border-teal-800 dark:bg-teal-950/60 dark:text-teal-200">
                {{ session('status') }}
            </div>
        @endif

        <div class="grid gap-6 lg:grid-cols-[1fr_340px]">
            <!-- Main Role Content -->
            <article class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-8">
                <header class="space-y-4 border-b border-slate-100 pb-6 dark:border-slate-800">
                    <div class="flex items-start gap-4">
                        @if ($job->company?->logo)
                            <img
                                src="{{ Storage::disk('public')->url($job->company->logo) }}"
                                alt="{{ $job->company->name }}"
                                onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');"
                                class="size-14 shrink-0 rounded-lg border border-slate-200 object-cover dark:border-slate-700"
                            >
                            <span class="hidden size-14 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-slate-100 text-lg font-bold text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                                {{ $companyInitial }}
                            </span>
                        @else
                            <span class="flex size-14 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-slate-100 text-lg font-bold text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                                {{ $companyInitial }}
                            </span>
                        @endif

                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-teal-700 dark:text-teal-400">{{ $job->company?->name }}</p>
                            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-3xl">
                                {{ $job->title }}
                            </h1>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 text-xs">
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
                        @if ($salaryLabel)
                            <span class="rounded-md bg-teal-50 px-2.5 py-1 font-semibold text-teal-800 dark:bg-teal-950/70 dark:text-teal-300">
                                {{ $salaryLabel }}
                            </span>
                        @endif
                    </div>
                </header>

                <section class="space-y-3">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ __('Description') }}</h2>
                    <div class="whitespace-pre-line text-sm leading-relaxed text-slate-700 dark:text-slate-300">{{ $job->description }}</div>
                </section>

                <section class="space-y-3 border-t border-slate-100 pt-6 dark:border-slate-800">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ __('Requirements') }}</h2>
                    <div class="whitespace-pre-line text-sm leading-relaxed text-slate-700 dark:text-slate-300">{{ $job->requirements }}</div>
                </section>

                @if ($job->required_skills)
                    <section class="space-y-3 border-t border-slate-100 pt-6 dark:border-slate-800">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ __('Required Skills') }}</h2>
                        <div class="whitespace-pre-line text-sm leading-relaxed text-slate-700 dark:text-slate-300">{{ $job->required_skills }}</div>
                    </section>
                @endif
            </article>

            <!-- Right Sidebar: Actions, Details, Company -->
            <aside class="space-y-5">
                <section class="space-y-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h2 class="text-sm font-bold tracking-wide text-slate-900 uppercase dark:text-white">{{ __('Application') }}</h2>

                    <div class="space-y-3">
                        @if ($applicationIneligibilityReason === null)
                            <form
                                method="POST"
                                action="{{ route('jobs.apply', $job) }}"
                                onsubmit="this.querySelector('button[type=submit]').disabled = true"
                            >
                                @csrf
                                <button
                                    type="submit"
                                    class="inline-flex min-h-11 w-full items-center justify-center rounded-lg bg-teal-700 px-4 text-sm font-semibold text-white transition hover:bg-teal-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:bg-teal-600 dark:hover:bg-teal-500 dark:focus-visible:ring-offset-slate-900 sm:min-h-10"
                                >
                                    {{ __('Apply for this job') }}
                                </button>
                            </form>
                        @elseif ($applicationIneligibilityReason === 'Upload a resume before applying.')
                            <div class="rounded-lg border border-amber-200 bg-amber-50 p-3.5 text-sm text-amber-900 dark:border-amber-800 dark:bg-amber-950/50 dark:text-amber-200">
                                <p>{{ $applicationIneligibilityReason }}</p>
                                <a
                                    href="{{ route('resume.show') }}"
                                    wire:navigate
                                    class="mt-2 inline-block font-semibold text-teal-800 underline underline-offset-2 dark:text-teal-300"
                                >
                                    {{ __('Upload your resume') }}
                                </a>
                            </div>
                        @else
                            <div class="rounded-lg border border-slate-200 bg-slate-50 p-3.5 text-sm font-medium text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                {{ $applicationIneligibilityReason }}
                            </div>
                        @endif

                        @if ($job->isAcceptingApplications())
                            @if ($isSaved)
                                <a
                                    href="{{ route('saved-jobs.index') }}"
                                    wire:navigate
                                    class="inline-flex min-h-11 w-full items-center justify-center rounded-lg border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800 sm:min-h-10"
                                >
                                    {{ __('View saved jobs') }}
                                </a>
                            @else
                                <form method="POST" action="{{ route('saved-jobs.store') }}">
                                    @csrf
                                    <input type="hidden" name="job_id" value="{{ $job->id }}">
                                    <button
                                        type="submit"
                                        class="inline-flex min-h-11 w-full items-center justify-center rounded-lg border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-700 transition hover:border-teal-600 hover:text-teal-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-teal-400 dark:hover:text-teal-300 sm:min-h-10"
                                    >
                                        {{ __('Save for later') }}
                                    </button>
                                </form>
                            @endif
                        @endif
                    </div>

                    <dl class="space-y-3 border-t border-slate-100 pt-4 text-sm dark:border-slate-800">
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-slate-500 dark:text-slate-400">{{ __('Category') }}</dt>
                            <dd class="font-medium text-slate-900 dark:text-slate-100">{{ $job->category?->name ?? __('Not specified') }}</dd>
                        </div>

                        @if ($salaryLabel)
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-slate-500 dark:text-slate-400">{{ __('Salary range') }}</dt>
                                <dd class="font-medium text-slate-900 dark:text-slate-100">{{ $salaryLabel }}</dd>
                            </div>
                        @endif

                        @if ($job->experience_level)
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-slate-500 dark:text-slate-400">{{ __('Experience') }}</dt>
                                <dd class="font-medium text-slate-900 dark:text-slate-100">{{ $formatEnum($job->experience_level->value) }}</dd>
                            </div>
                        @endif

                        @if ($job->application_deadline)
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-slate-500 dark:text-slate-400">{{ __('Deadline') }}</dt>
                                <dd class="font-medium text-slate-900 dark:text-slate-100">{{ $job->application_deadline->format('M j, Y') }}</dd>
                            </div>
                        @endif

                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-slate-500 dark:text-slate-400">{{ __('Published') }}</dt>
                            <dd class="font-medium text-slate-900 dark:text-slate-100">{{ $job->created_at?->format('M j, Y') ?? __('Not specified') }}</dd>
                        </div>
                    </dl>
                </section>

                <section class="space-y-3 rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h2 class="text-sm font-bold tracking-wide text-slate-900 uppercase dark:text-white">{{ __('About the Company') }}</h2>

                    <div class="space-y-2 text-sm">
                        <p class="font-semibold text-slate-900 dark:text-white">{{ $job->company?->name ?? __('Not specified') }}</p>

                        @if ($job->company?->location)
                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ $job->company->location }}</p>
                        @endif

                        @if ($job->company?->description)
                            <p class="whitespace-pre-line text-slate-600 dark:text-slate-300">{{ $job->company->description }}</p>
                        @endif

                        @if ($job->company?->website)
                            <p class="pt-1">
                                <a
                                    href="{{ $job->company->website }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="font-medium text-teal-700 underline underline-offset-2 hover:text-teal-800 dark:text-teal-400 dark:hover:text-teal-300"
                                >
                                    {{ $job->company->website }}
                                </a>
                            </p>
                        @endif
                    </div>
                </section>
            </aside>
        </div>
    </div>
</x-layouts::app>
