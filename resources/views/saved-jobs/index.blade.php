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
    <div class="mx-auto w-full max-w-6xl space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold tracking-wider text-teal-700 uppercase">{{ __('Bookmarks') }}</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ __('Saved Jobs') }}</h1>
                <p class="mt-1 text-sm text-slate-600">{{ __('Jobs you bookmarked to review and apply to later.') }}</p>
            </div>

            <a
                href="{{ route('jobs.search') }}"
                wire:navigate
                class="inline-flex h-9 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
            >
                {{ __('Browse jobs') }}
            </a>
        </div>

        @if (session('status'))
            <div role="status" class="rounded-lg border border-teal-200 bg-teal-50 px-4 py-3 text-sm font-medium text-teal-900">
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

                <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs transition {{ $savedJob['available'] ? 'hover:border-teal-600/50' : 'opacity-90' }}">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0 space-y-1.5">
                            @if ($job !== null)
                                <p class="text-xs font-semibold text-teal-700">{{ $job['company']['name'] ?? '' }}</p>
                            @endif

                            @if ($job !== null && $savedJob['available'])
                                <h2 class="text-lg font-bold text-slate-900">
                                    <a href="{{ route('jobs.show', $job['id']) }}" wire:navigate class="hover:text-teal-700">
                                        {{ $job['title'] }}
                                    </a>
                                </h2>
                            @else
                                <h2 class="text-lg font-bold text-slate-700">
                                    {{ $job['title'] ?? __('Deleted job') }}
                                </h2>
                            @endif

                            @if ($job !== null)
                                <div class="flex flex-wrap items-center gap-2 text-xs">
                                    <span class="rounded-md bg-slate-100 px-2.5 py-1 font-medium text-slate-700">{{ $job['location'] }}</span>
                                    <span class="rounded-md bg-slate-100 px-2.5 py-1 font-medium text-slate-700">{{ $formatEnum($job['employment_type']) }}</span>
                                    <span class="rounded-md bg-slate-100 px-2.5 py-1 font-medium text-slate-700">{{ $formatEnum($job['work_location_type']) }}</span>
                                </div>
                            @endif

                            @unless ($savedJob['available'])
                                <p class="mt-2 inline-block rounded-md border border-amber-200 bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-800">
                                    {{ $unavailableReasons[$savedJob['unavailable_reason']] ?? __('This job is unavailable.') }}
                                </p>
                            @endunless
                        </div>

                        <div class="flex shrink-0 items-center gap-2.5">
                            @if ($job !== null && $savedJob['available'])
                                <a
                                    href="{{ route('jobs.show', $job['id']) }}"
                                    wire:navigate
                                    class="inline-flex h-9 items-center justify-center rounded-lg bg-teal-700 px-4 text-xs font-semibold text-white transition hover:bg-teal-800"
                                >
                                    {{ __('View & Apply') }}
                                </a>
                            @endif

                            <form method="POST" action="{{ route('saved-jobs.destroy', $savedJob['id']) }}">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="inline-flex h-9 items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 text-xs font-semibold text-slate-700 transition hover:border-red-300 hover:bg-red-50 hover:text-red-700"
                                >
                                    {{ __('Remove') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center">
                    <p class="text-sm font-semibold text-slate-900">{{ __('You have no saved jobs yet.') }}</p>
                    <p class="mt-1 text-xs text-slate-500">{{ __('Bookmark openings while browsing to compare and apply later.') }}</p>
                    <a
                        href="{{ route('jobs.search') }}"
                        wire:navigate
                        class="mt-4 inline-flex h-9 items-center rounded-lg bg-teal-700 px-4 text-xs font-semibold text-white transition hover:bg-teal-800"
                    >
                        {{ __('Browse Jobs') }}
                    </a>
                </div>
            @endforelse
        </div>

        <div>
            {{ $savedJobs->links() }}
        </div>
    </div>
</x-layouts::app>
