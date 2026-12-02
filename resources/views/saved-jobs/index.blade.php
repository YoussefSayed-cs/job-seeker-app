@php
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
        default => $value ? Str::headline($value) : '',
    };
@endphp

<x-layouts::app :title="__('Saved Jobs')">
    <div class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold tracking-wider text-teal-700 uppercase dark:text-teal-400">{{ __('Bookmarks') }}</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-3xl">{{ __('Saved Jobs') }}</h1>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">{{ __('Jobs you bookmarked to review and apply to later.') }}</p>
            </div>

            <a
                href="{{ route('jobs.search') }}"
                wire:navigate
                class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800 sm:min-h-9"
            >
                {{ __('Browse jobs') }}
            </a>
        </div>

        @if (session('status'))
            <div role="status" class="rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm font-medium text-teal-900 dark:border-teal-800 dark:bg-teal-950/60 dark:text-teal-200">
                {{ session('status') }}
            </div>
        @endif

        <div class="grid gap-3.5">
            @forelse ($savedJobs as $savedJob)
                @php
                    $job = $savedJob['job'];
                    $unavailableReasons = [
                        'deleted' => __('This job has been deleted.'),
                        'archived' => __('This job has been archived.'),
                        'closed' => __('This job is closed.'),
                        'expired' => __('The application deadline has passed.'),
                        'company_inactive' => __('This company is not approved.'),
                        'owner_inactive' => __('This company account is inactive.'),
                    ];
                @endphp

                <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition dark:border-slate-800 dark:bg-slate-900 {{ $savedJob['available'] ? 'hover:border-teal-600/50 dark:hover:border-teal-500/50' : 'opacity-90' }}">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0 space-y-1.5">
                            @if ($job !== null)
                                <p class="text-xs font-semibold text-teal-700 dark:text-teal-400">{{ $job['company']['name'] ?? '' }}</p>
                            @endif

                            @if ($job !== null && $savedJob['available'])
                                <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                                    <a href="{{ route('jobs.show', $job['id']) }}" wire:navigate class="hover:text-teal-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:hover:text-teal-400">
                                        {{ $job['title'] }}
                                    </a>
                                </h2>
                            @else
                                <h2 class="text-lg font-bold text-slate-700 dark:text-slate-300">
                                    {{ $job['title'] ?? __('Deleted job') }}
                                </h2>
                            @endif

                            @if ($job !== null)
                                <div class="flex flex-wrap items-center gap-2 text-xs">
                                    <span class="rounded-md bg-slate-100 px-2.5 py-1 font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-300">{{ $job['location'] }}</span>
                                    <span class="rounded-md bg-slate-100 px-2.5 py-1 font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-300">{{ $formatEnum($job['employment_type']) }}</span>
                                    <span class="rounded-md bg-slate-100 px-2.5 py-1 font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-300">{{ $formatEnum($job['work_location_type']) }}</span>
                                </div>
                            @endif

                            @unless ($savedJob['available'])
                                <p class="mt-2 inline-block rounded-md border border-amber-200 bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-800 dark:border-amber-800 dark:bg-amber-950/60 dark:text-amber-300">
                                    {{ $unavailableReasons[$savedJob['unavailable_reason']] ?? __('This job is unavailable.') }}
                                </p>
                            @endunless
                        </div>

                        <div class="flex shrink-0 items-center gap-2.5">
                            @if ($job !== null && $savedJob['available'])
                                <a
                                    href="{{ route('jobs.show', $job['id']) }}"
                                    wire:navigate
                                    class="inline-flex min-h-11 items-center justify-center rounded-lg bg-teal-700 px-4 text-xs font-semibold text-white transition hover:bg-teal-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:bg-teal-600 dark:hover:bg-teal-500 sm:min-h-9"
                                >
                                    {{ __('View & Apply') }}
                                </a>
                            @endif

                            <form method="POST" action="{{ route('saved-jobs.destroy', $savedJob['id']) }}">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 text-xs font-semibold text-slate-700 transition hover:border-red-300 hover:bg-red-50 hover:text-red-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-red-800 dark:hover:bg-red-950/50 dark:hover:text-red-300 sm:min-h-9"
                                >
                                    {{ __('Remove') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <div class="flex flex-col items-center rounded-xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center shadow-sm dark:border-slate-700 dark:bg-slate-900">
                    <span class="flex size-12 items-center justify-center rounded-full bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400" aria-hidden="true">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
                        </svg>
                    </span>
                    <h3 class="mt-3 text-base font-bold text-slate-900 dark:text-white">{{ __('You have no saved jobs yet.') }}</h3>
                    <p class="mt-1 max-w-sm text-sm text-slate-500 dark:text-slate-400">{{ __('Bookmark openings while browsing to compare and apply later.') }}</p>
                    <a
                        href="{{ route('jobs.search') }}"
                        wire:navigate
                        class="mt-5 inline-flex min-h-11 items-center rounded-lg bg-teal-700 px-4 text-xs font-semibold text-white transition hover:bg-teal-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:bg-teal-600 dark:hover:bg-teal-500 sm:min-h-9"
                    >
                        {{ __('Browse Jobs') }}
                    </a>
                </div>
            @endforelse
        </div>

        <div class="pt-2">
            {{ $savedJobs->links() }}
        </div>
    </div>
</x-layouts::app>
