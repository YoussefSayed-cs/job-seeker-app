@php
    use Illuminate\Support\Carbon;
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
        $minimum = $job->salary_min !== null ? number_format((float) $job->salary_min) : null;
        $maximum = $job->salary_max !== null ? number_format((float) $job->salary_max) : null;
        $salaryLabel = $minimum && $maximum ? $minimum.' - '.$maximum : ($minimum ? 'From '.$minimum : 'Up to '.$maximum);
    }

    $companyInitial = mb_strtoupper(mb_substr((string) ($job->company?->name ?? 'C'), 0, 1));
    $requiredSkills = collect(preg_split('/[,;\n]+/', (string) $job->required_skills) ?: [])
        ->map(fn (string $skill): string => trim($skill))
        ->filter();
    $postedLabel = $job->created_at?->diffForHumans();
    $deadlineLabel = $job->application_deadline ? Carbon::parse($job->application_deadline)->format('M j, Y') : null;
@endphp

<x-layouts::app :title="$job->title">
    <div class="space-y-6">
        <a href="{{ route('jobs.search') }}" wire:navigate class="inline-flex min-h-11 items-center gap-2 text-sm font-medium text-slate-600 transition hover:text-teal-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:text-slate-400 dark:hover:text-teal-400">
                            <p class="text-sm text-slate-600 dark:text-slate-300">{{ $applicationIneligibilityReason }} <a href="{{ route('profile.edit') }}#resume-section" wire:navigate class="font-semibold text-teal-700 underline underline-offset-2 dark:text-teal-400">{{ __('Upload resume') }}</a></p>
        </a>

                        @if ($job->experience_level)<div><dt class="text-slate-500 dark:text-slate-400">{{ __('Experience level') }}</dt><dd class="mt-1 font-medium text-slate-900 dark:text-slate-100">{{ $formatEnum($job->experience_level->value) }}</dd></div>@endif
        @if (session('status'))
            <div role="status" class="rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm font-medium text-teal-900 dark:border-teal-800 dark:bg-teal-950/60 dark:text-teal-200">{{ session('status') }}</div>
        @endif

        <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,2fr)_minmax(18rem,1fr)]">
            <div class="space-y-5">
                <header class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-7">
                    <div class="flex items-start gap-4">
                        @if ($job->company?->logo)
                            <img src="{{ Storage::disk('public')->url($job->company->logo) }}" alt="{{ $job->company->name }}" onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');" class="size-12 shrink-0 rounded-lg border border-slate-200 object-contain p-1 dark:border-slate-700 sm:size-14">
                            <span class="hidden size-12 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-slate-100 text-lg font-bold text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 sm:size-14">{{ $companyInitial }}</span>
                        @else
                            <span class="flex size-12 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-slate-100 text-lg font-bold text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 sm:size-14">{{ $companyInitial }}</span>
                        @endif
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-teal-700 dark:text-teal-400">{{ $job->company?->name }}</p>
                            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-3xl">{{ $job->title }}</h1>
                            <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ $job->location }}</p>
                        </div>
                    </div>
                    <div class="mt-5 flex flex-wrap gap-2 text-xs">
                        <span class="rounded-md bg-slate-100 px-2.5 py-1 font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-300">{{ $formatEnum($job->employment_type->value) }}</span>
                        <span class="rounded-md bg-slate-100 px-2.5 py-1 font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-300">{{ $formatEnum($job->work_location_type->value) }}</span>
                        @if ($job->experience_level)<span class="rounded-md bg-slate-100 px-2.5 py-1 font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-300">{{ $formatEnum($job->experience_level->value) }}</span>@endif
                        @if ($job->category)<span class="rounded-md border border-slate-200 bg-white px-2.5 py-1 font-medium text-slate-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300">{{ $job->category->name }}</span>@endif
                        @if ($salaryLabel)<span class="rounded-md bg-green-50 px-2.5 py-1 font-semibold text-green-800 dark:bg-green-950/60 dark:text-green-300">{{ $salaryLabel }}</span>@endif
                    </div>
                    <div class="mt-4 flex flex-wrap gap-x-5 gap-y-2 border-t border-slate-100 pt-4 text-xs text-slate-500 dark:border-slate-800 dark:text-slate-400">
                        @if ($postedLabel)<span>{{ __('Posted') }} {{ $postedLabel }}</span>@endif
                        @if ($deadlineLabel)<span>{{ __('Apply by') }} {{ $deadlineLabel }}</span>@endif
                    </div>
                </header>

                <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-7">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ __('Description') }}</h2>
                    <div class="mt-3 whitespace-pre-line text-sm leading-relaxed text-slate-700 dark:text-slate-300">{{ $job->description }}</div>
                </section>

                <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-7">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ __('Requirements') }}</h2>
                    <div class="mt-3 whitespace-pre-line text-sm leading-relaxed text-slate-700 dark:text-slate-300">{{ $job->requirements }}</div>
                </section>

                @if ($requiredSkills->isNotEmpty())
                    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-7">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ __('Required skills') }}</h2>
                        <div class="mt-3 flex flex-wrap gap-2">
                            @foreach ($requiredSkills as $skill)
                                <span class="rounded-md bg-slate-100 px-3 py-1.5 text-sm font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-300">{{ $skill }}</span>
                            @endforeach
                        </div>
                    </section>
                @endif

                <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-7">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ __('Job info') }}</h2>
                    <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                        <div><dt class="text-slate-500 dark:text-slate-400">{{ __('Category') }}</dt><dd class="mt-1 font-medium text-slate-900 dark:text-slate-100">{{ $job->category?->name ?? __('Not specified') }}</dd></div>
                        @if ($job->experience_level)<div><dt class="text-slate-500 dark:text-slate-400">{{ __('Experience level') }}</dt><dd class="mt-1 font-medium text-slate-900 dark:text-slate-100">{{ $formatEnum($job->experience_level->value) }}</dd></div>@endif
                        <div><dt class="text-slate-500 dark:text-slate-400">{{ __('Employment type') }}</dt><dd class="mt-1 font-medium text-slate-900 dark:text-slate-100">{{ $formatEnum($job->employment_type->value) }}</dd></div>
                        <div><dt class="text-slate-500 dark:text-slate-400">{{ __('Work mode') }}</dt><dd class="mt-1 font-medium text-slate-900 dark:text-slate-100">{{ $formatEnum($job->work_location_type->value) }}</dd></div>
                    </dl>
                </section>
            </div>

            <aside class="space-y-5 lg:sticky lg:top-24">
                <section class="space-y-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">{{ __('Apply for this job') }}</h2>
                    @if ($applicationIneligibilityReason === null)
                        <form method="POST" action="{{ route('jobs.apply', $job) }}" onsubmit="this.querySelector('button[type=submit]').disabled = true">
                            @csrf
                            <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center rounded-lg bg-teal-700 px-4 text-sm font-semibold text-white transition hover:bg-teal-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:bg-teal-600 dark:hover:bg-teal-500 dark:focus-visible:ring-offset-slate-900">{{ __('Apply') }}</button>
                        </form>
                    @elseif ($applicationIneligibilityReason === 'verify your email first')
                        <div class="space-y-2">
                            <button type="button" disabled class="inline-flex min-h-11 w-full cursor-not-allowed items-center justify-center rounded-lg bg-slate-200 px-4 text-sm font-semibold text-slate-500 dark:bg-slate-800 dark:text-slate-400">{{ __('Apply') }}</button>
                            <p class="text-sm text-amber-800 dark:text-amber-300">{{ __('Verify your email first') }}</p>
                        </div>
                    @elseif ($applicationIneligibilityReason === 'Upload a resume before applying.')
                        <div class="space-y-2">
                            <button type="button" disabled class="inline-flex min-h-11 w-full cursor-not-allowed items-center justify-center rounded-lg bg-slate-200 px-4 text-sm font-semibold text-slate-500 dark:bg-slate-800 dark:text-slate-400">{{ __('Apply') }}</button>
                            <p class="text-sm text-slate-600 dark:text-slate-300">{{ __('Upload your resume first') }} <a href="{{ route('profile.edit') }}#resume-section" wire:navigate class="font-semibold text-teal-700 underline underline-offset-2 dark:text-teal-400">{{ __('Upload resume') }}</a></p>
                        </div>
                    @elseif ($applicationIneligibilityReason === 'You already applied for this job.')
                        <button type="button" disabled class="inline-flex min-h-11 w-full cursor-not-allowed items-center justify-center rounded-lg border border-slate-200 bg-slate-100 px-4 text-sm font-semibold text-slate-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300">{{ __('Already applied') }}</button>
                    @else
                        <button type="button" disabled class="inline-flex min-h-11 w-full cursor-not-allowed items-center justify-center rounded-lg bg-slate-200 px-4 text-sm font-semibold text-slate-500 dark:bg-slate-800 dark:text-slate-400">{{ __('Apply') }}</button>
                        <p role="status" class="rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-900 dark:border-amber-800 dark:bg-amber-950/50 dark:text-amber-200">{{ $applicationIneligibilityReason }}</p>
                    @endif

                    @if ($isSaved)
                        <a href="{{ route('saved-jobs.index') }}" wire:navigate class="inline-flex min-h-11 w-full items-center justify-center rounded-lg border border-teal-200 bg-teal-50 px-4 text-sm font-semibold text-teal-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:border-teal-800 dark:bg-teal-950/60 dark:text-teal-300">{{ __('Saved to your jobs') }}</a>
                    @else
                        <form method="POST" action="{{ route('saved-jobs.store') }}">
                            @csrf
                            <input type="hidden" name="job_id" value="{{ $job->id }}">
                            <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center rounded-lg border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-700 transition hover:border-teal-600 hover:text-teal-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-teal-400 dark:hover:text-teal-300">{{ __('Save job') }}</button>
                        </form>
                    @endif

                    @if ($salaryLabel)<p class="border-t border-slate-100 pt-4 text-sm font-semibold text-green-700 dark:border-slate-800 dark:text-green-400">{{ $salaryLabel }}</p>@endif
                    @if ($deadlineLabel)<p class="text-sm text-slate-600 dark:text-slate-300">{{ __('Application deadline') }}: <span class="font-medium text-slate-900 dark:text-white">{{ $deadlineLabel }}</span></p>@endif
                </section>

                <section class="space-y-3 rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">{{ __('About the company') }}</h2>
                    <p class="font-semibold text-slate-900 dark:text-white">{{ $job->company?->name ?? __('Not specified') }}</p>
                    @if ($job->company?->industry)<p class="text-sm text-slate-600 dark:text-slate-300">{{ $job->company->industry }}</p>@endif
                    @if ($job->company?->description)<p class="whitespace-pre-line text-sm text-slate-600 dark:text-slate-300">{{ $job->company->description }}</p>@endif
                    @if ($job->company?->location)<p class="text-sm text-slate-600 dark:text-slate-300">{{ $job->company->location }}</p>@endif
                    @if ($job->company?->website)<a href="{{ $job->company->website }}" target="_blank" rel="noopener noreferrer" class="inline-block break-all text-sm font-medium text-teal-700 underline underline-offset-2 hover:text-teal-800 dark:text-teal-400 dark:hover:text-teal-300">{{ $job->company->website }}</a>@endif
                </section>
            </aside>
        </div>
    </div>
</x-layouts::app>