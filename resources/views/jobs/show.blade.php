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
        $minFormatted = $job->salary_min !== null ? number_format((float) $job->salary_min) : null;
        $maxFormatted = $job->salary_max !== null ? number_format((float) $job->salary_max) : null;

        if ($minFormatted !== null && $maxFormatted !== null) {
            $salaryLabel = $minFormatted.' – '.$maxFormatted.' EGP';
        } elseif ($minFormatted !== null) {
            $salaryLabel = 'From '.$minFormatted.' EGP';
        } else {
            $salaryLabel = 'Up to '.$maxFormatted.' EGP';
        }
    }

    $skillChips = collect(preg_split('/[,\n]+/', (string) ($job->required_skills ?? '')))
        ->map(fn (string $skill) => trim($skill))
        ->filter()
        ->values();

    $companyInitial = mb_strtoupper(mb_substr((string) ($job->company?->name ?? 'C'), 0, 1));
@endphp

<x-layouts::app :title="$job->title">
    <div class="space-y-6">
        <div>
            <a
                href="{{ route('jobs.search') }}"
                wire:navigate
                class="inline-flex min-h-11 items-center gap-1.5 text-sm font-medium text-slate-600 transition hover:text-sky-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-600 dark:text-slate-400 dark:hover:text-sky-400 sm:min-h-0"
            >
                <span aria-hidden="true">←</span>
                <span>{{ __('Back to Browse Jobs') }}</span>
            </a>
        </div>

        @if (session('status'))
            <div role="status" class="rounded-xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm font-medium text-sky-900 dark:border-sky-800 dark:bg-sky-950/60 dark:text-sky-200">
                {{ session('status') }}
            </div>
        @endif

        <div class="grid gap-6 lg:grid-cols-3 lg:items-start">
            <!-- Left (2/3): Header Card + Description + Requirements + Skills + Job Info -->
            <div class="space-y-6 lg:col-span-2">
                <header class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-8">
                    <div class="flex items-start gap-4">
                        <div class="flex size-14 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-slate-200 bg-white p-1 dark:border-slate-700 dark:bg-slate-800">
                            @if ($job->company?->logo)
                                <img
                                    src="{{ Storage::disk('public')->url($job->company->logo) }}"
                                    alt="{{ $job->company->name }}"
                                    onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');"
                                    class="size-full object-contain"
                                >
                                <span class="hidden size-full items-center justify-center text-lg font-bold text-slate-700 dark:text-slate-200">
                                    {{ $companyInitial }}
                                </span>
                            @else
                                <span class="flex size-full items-center justify-center text-lg font-bold text-slate-700 dark:text-slate-200">
                                    {{ $companyInitial }}
                                </span>
                            @endif
                        </div>

                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-sky-600 dark:text-sky-400">{{ $job->company?->name }}</p>
                            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-3xl">
                                {{ $job->title }}
                            </h1>
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                {{ $job->location }}
                                @if ($job->created_at)
                                    · {{ __('Posted') }} {{ $job->created_at->diffForHumans() }}
                                @endif
                                @if ($job->application_deadline)
                                    · {{ __('Deadline:') }} {{ $job->application_deadline->format('M j, Y') }}
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="mt-5 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-4 text-xs dark:border-slate-800">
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
                    </div>
                </header>

                <article class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-8">
                    <section class="space-y-2.5">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ __('Description') }}</h2>
                        <div class="whitespace-pre-line text-sm leading-relaxed text-slate-700 dark:text-slate-300">{{ $job->description }}</div>
                    </section>

                    <section class="space-y-2.5 border-t border-slate-100 pt-6 dark:border-slate-800">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ __('Requirements') }}</h2>
                        <div class="whitespace-pre-line text-sm leading-relaxed text-slate-700 dark:text-slate-300">{{ $job->requirements }}</div>
                    </section>

                    @if ($skillChips->isNotEmpty())
                        <section class="space-y-3 border-t border-slate-100 pt-6 dark:border-slate-800">
                            <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ __('Required Skills') }}</h2>
                            <span class="sr-only">{{ $job->required_skills }}</span>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($skillChips as $skill)
                                    <span class="rounded-lg border border-sky-200 bg-sky-50 px-3 py-1 text-xs font-medium text-sky-800 dark:border-sky-800 dark:bg-sky-950/60 dark:text-sky-300">
                                        {{ $skill }}
                                    </span>
                                @endforeach
                            </div>
                        </section>
                    @endif

                    <section class="space-y-3 border-t border-slate-100 pt-6 dark:border-slate-800">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ __('Job Info') }}</h2>
                        <dl class="grid gap-4 text-sm sm:grid-cols-2">
                            <div>
                                <dt class="text-xs font-medium text-slate-500 dark:text-slate-400">{{ __('Category') }}</dt>
                                <dd class="mt-0.5 font-semibold text-slate-900 dark:text-slate-100">{{ $job->category?->name ?? __('Not specified') }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-slate-500 dark:text-slate-400">{{ __('Employment type') }}</dt>
                                <dd class="mt-0.5 font-semibold text-slate-900 dark:text-slate-100">{{ $formatEnum($job->employment_type->value) }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-slate-500 dark:text-slate-400">{{ __('Work mode') }}</dt>
                                <dd class="mt-0.5 font-semibold text-slate-900 dark:text-slate-100">{{ $formatEnum($job->work_location_type->value) }}</dd>
                            </div>
                            @if ($job->experience_level)
                                <div>
                                    <dt class="text-xs font-medium text-slate-500 dark:text-slate-400">{{ __('Experience level') }}</dt>
                                    <dd class="mt-0.5 font-semibold text-slate-900 dark:text-slate-100">{{ $formatEnum($job->experience_level->value) }}</dd>
                                </div>
                            @endif
                            <div>
                                <dt class="text-xs font-medium text-slate-500 dark:text-slate-400">{{ __('Published') }}</dt>
                                <dd class="mt-0.5 font-semibold text-slate-900 dark:text-slate-100">{{ $job->created_at?->format('M j, Y') ?? __('Not specified') }}</dd>
                            </div>
                            @if ($job->application_deadline)
                                <div>
                                    <dt class="text-xs font-medium text-slate-500 dark:text-slate-400">{{ __('Application deadline') }}</dt>
                                    <dd class="mt-0.5 font-semibold text-slate-900 dark:text-slate-100">{{ $job->application_deadline->format('M j, Y') }}</dd>
                                </div>
                            @endif
                        </dl>
                    </section>
                </article>
            </div>

            <!-- Right (1/3, sticky): Apply Card + About the Company -->
            <aside class="space-y-5 lg:sticky lg:top-24">
                <section class="space-y-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h2 class="text-sm font-bold tracking-wide text-slate-900 uppercase dark:text-white">{{ __('Apply for this role') }}</h2>

                    @if ($salaryLabel || $job->application_deadline)
                        <dl class="space-y-2.5 rounded-lg border border-slate-100 bg-slate-50 p-3.5 text-sm dark:border-slate-800 dark:bg-slate-800/50">
                            @if ($salaryLabel)
                                <div class="flex items-center justify-between gap-2">
                                    <dt class="text-xs text-slate-500 dark:text-slate-400">{{ __('Salary') }}</dt>
                                    <dd class="font-semibold text-sky-700 dark:text-sky-300">{{ $salaryLabel }}</dd>
                                </div>
                            @endif
                            @if ($job->application_deadline)
                                <div class="flex items-center justify-between gap-2">
                                    <dt class="text-xs text-slate-500 dark:text-slate-400">{{ __('Deadline') }}</dt>
                                    <dd class="font-medium text-slate-900 dark:text-slate-100">{{ $job->application_deadline->format('M j, Y') }}</dd>
                                </div>
                            @endif
                        </dl>
                    @endif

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
                                    class="ui-btn-interactive inline-flex min-h-11 w-full items-center justify-center rounded-lg bg-sky-600 px-4 text-sm font-semibold text-white hover:bg-sky-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-600 focus-visible:ring-offset-2 dark:bg-sky-500 dark:text-slate-950 dark:hover:bg-sky-400 dark:focus-visible:ring-offset-slate-900 sm:min-h-10"
                                >
                                    {{ __('Apply for this job') }}
                                </button>
                            </form>
                        @elseif ($applicationIneligibilityReason === 'verify your email first')
                            <button
                                type="button"
                                disabled
                                class="inline-flex min-h-11 w-full cursor-not-allowed items-center justify-center rounded-lg border border-slate-200 bg-slate-100 px-4 text-sm font-semibold text-slate-400 dark:border-slate-800 dark:bg-slate-800 dark:text-slate-500 sm:min-h-10"
                            >
                                {{ __('Apply for this job') }}
                            </button>
                            <p class="rounded-lg border border-amber-200 bg-amber-50 p-3 text-xs font-medium text-amber-900 dark:border-amber-800 dark:bg-amber-950/50 dark:text-amber-200">
                                {{ __('Verify your email first') }}
                            </p>
                        @elseif ($applicationIneligibilityReason === 'Upload a resume before applying.')
                            <button
                                type="button"
                                disabled
                                class="inline-flex min-h-11 w-full cursor-not-allowed items-center justify-center rounded-lg border border-slate-200 bg-slate-100 px-4 text-sm font-semibold text-slate-400 dark:border-slate-800 dark:bg-slate-800 dark:text-slate-500 sm:min-h-10"
                            >
                                {{ __('Apply for this job') }}
                            </button>
                            <div class="rounded-lg border border-amber-200 bg-amber-50 p-3 text-xs text-amber-900 dark:border-amber-800 dark:bg-amber-950/50 dark:text-amber-200">
                                <p>{{ $applicationIneligibilityReason }}</p>
                                <div class="mt-1.5 flex flex-wrap items-center gap-3">
                                    <a
                                        href="{{ route('profile.edit') }}#resume-section"
                                        wire:navigate
                                        class="font-semibold text-sky-700 underline underline-offset-2 dark:text-sky-300"
                                    >
                                        {{ __('Upload your resume first') }}
                                    </a>
                                    <a
                                        href="{{ route('resume.show') }}"
                                        wire:navigate
                                        class="sr-only"
                                    >
                                        {{ __('Resume page') }}
                                    </a>
                                </div>
                            </div>
                        @elseif ($applicationIneligibilityReason === 'You already applied for this job.')
                            <button
                                type="button"
                                disabled
                                class="inline-flex min-h-11 w-full cursor-not-allowed items-center justify-center rounded-lg border border-sky-200 bg-sky-50 px-4 text-sm font-semibold text-sky-700 dark:border-sky-800 dark:bg-sky-950/60 dark:text-sky-300 sm:min-h-10"
                            >
                                {{ __('Already applied') }}
                            </button>
                        @else
                            <button
                                type="button"
                                disabled
                                class="inline-flex min-h-11 w-full cursor-not-allowed items-center justify-center rounded-lg border border-slate-200 bg-slate-100 px-4 text-sm font-semibold text-slate-400 dark:border-slate-800 dark:bg-slate-800 dark:text-slate-500 sm:min-h-10"
                            >
                                {{ __('Apply for this job') }}
                            </button>
                            <p class="rounded-lg border border-red-200 bg-red-50 p-3 text-xs font-medium text-red-800 dark:border-red-800 dark:bg-red-950/50 dark:text-red-200">
                                {{ $applicationIneligibilityReason }}
                            </p>
                        @endif

                        @if ($job->isAcceptingApplications())
                            @if ($isSaved)
                                <a
                                    href="{{ route('saved-jobs.index') }}"
                                    wire:navigate
                                    class="ui-btn-interactive inline-flex min-h-11 w-full items-center justify-center rounded-lg border border-sky-200 bg-sky-50 px-4 text-sm font-semibold text-sky-700 hover:bg-sky-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-600 dark:border-sky-800 dark:bg-sky-950/60 dark:text-sky-300 dark:hover:bg-sky-950 sm:min-h-10"
                                >
                                    {{ __('Saved · View saved jobs') }}
                                </a>
                            @else
                                <form method="POST" action="{{ route('saved-jobs.store') }}">
                                    @csrf
                                    <input type="hidden" name="job_id" value="{{ $job->id }}">
                                    <button
                                        type="submit"
                                        class="ui-btn-interactive inline-flex min-h-11 w-full items-center justify-center rounded-lg border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-700 hover:border-sky-500 hover:text-sky-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-sky-400 dark:hover:text-sky-300 sm:min-h-10"
                                    >
                                        {{ __('Save job') }}
                                    </button>
                                </form>
                            @endif
                        @endif
                    </div>
                </section>

                <section class="space-y-3 rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h2 class="text-sm font-bold tracking-wide text-slate-900 uppercase dark:text-white">{{ __('About the company') }}</h2>

                    <div class="space-y-2 text-sm">
                        <p class="font-semibold text-slate-900 dark:text-white">{{ $job->company?->name ?? __('Not specified') }}</p>

                        <dl class="space-y-1.5 text-xs text-slate-600 dark:text-slate-400">
                            @if ($job->company?->industry)
                                <div>
                                    <dt class="inline font-medium text-slate-500 dark:text-slate-400">{{ __('Industry:') }}</dt>
                                    <dd class="inline text-slate-800 dark:text-slate-200">{{ $job->company->industry }}</dd>
                                </div>
                            @endif

                            @if ($job->company?->location)
                                <div>
                                    <dt class="inline font-medium text-slate-500 dark:text-slate-400">{{ __('Location:') }}</dt>
                                    <dd class="inline text-slate-800 dark:text-slate-200">{{ $job->company->location }}</dd>
                                </div>
                            @endif
                        </dl>

                        @if ($job->company?->description)
                            <p class="whitespace-pre-line pt-1 text-xs leading-relaxed text-slate-600 dark:text-slate-300">{{ $job->company->description }}</p>
                        @endif

                        @if ($job->company?->website)
                            <p class="pt-1">
                                <a
                                    href="{{ $job->company->website }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="text-xs font-semibold text-sky-600 underline underline-offset-2 hover:text-sky-700 dark:text-sky-400 dark:hover:text-sky-300"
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
