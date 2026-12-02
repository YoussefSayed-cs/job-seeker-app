<x-layouts::app :title="__('My Applications')">
    @php
        $filters = [
            'all' => __('All'),
            'in_progress' => __('In progress'),
            'accepted' => __('Accepted'),
            'rejected' => __('Rejected'),
            'withdrawn' => __('Withdrawn'),
        ];
    @endphp

    <div class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold tracking-wider text-teal-700 uppercase dark:text-teal-400">{{ __('Applications') }}</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-3xl">{{ __('My Applications') }}</h1>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">{{ __('Track the progress and status history of every role you applied to.') }}</p>
            </div>

            <a href="{{ route('jobs.search') }}" wire:navigate class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800 dark:focus-visible:ring-offset-slate-900">
                {{ __('Browse jobs') }}
            </a>
        </div>

        <nav aria-label="{{ __('Filter applications by status') }}" class="flex gap-2 overflow-x-auto pb-1">
            @foreach ($filters as $value => $label)
                <a
                    href="{{ route('applications.index', ['status' => $value]) }}"
                    wire:navigate
                    @if ($statusFilter === $value) aria-current="page" @endif
                    class="{{ $statusFilter === $value ? 'border-teal-700 bg-teal-700 text-white dark:border-teal-500 dark:bg-teal-600' : 'border-slate-200 bg-white text-slate-700 hover:border-teal-600 hover:text-teal-800 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-teal-500 dark:hover:text-teal-300' }} inline-flex min-h-11 shrink-0 items-center justify-center rounded-lg border px-4 text-sm font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-slate-900"
                >
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <div class="grid gap-4">
            @forelse ($applications as $application)
                <article class="space-y-5 rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-5">
                    <x-application-header :application="$application" />
                    <x-application-stepper :application="$application" />
                    <x-application-status-history :histories="$application->statusHistories" compact />
                    <x-application-withdrawal :application="$application" />
                </article>
            @empty
                <div class="flex flex-col items-center rounded-xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center shadow-sm dark:border-slate-700 dark:bg-slate-900">
                    <span class="flex size-12 items-center justify-center rounded-full bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400" aria-hidden="true">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                    </span>
                    <h2 class="mt-3 text-base font-bold text-slate-900 dark:text-white">
                        {{ $statusFilter === 'all' ? __('You have not submitted any applications yet.') : __('No applications in this status') }}
                    </h2>
                    <p class="mt-1 max-w-sm text-sm text-slate-500 dark:text-slate-400">
                        {{ $statusFilter === 'all' ? __('Browse open positions to find your next opportunity.') : __('Try another filter to see your applications.') }}
                    </p>
                    <a
                        href="{{ $statusFilter === 'all' ? route('jobs.search') : route('applications.index', ['status' => 'all']) }}"
                        wire:navigate
                        class="mt-5 inline-flex min-h-11 items-center justify-center rounded-lg bg-teal-700 px-4 text-sm font-semibold text-white transition hover:bg-teal-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:bg-teal-600 dark:hover:bg-teal-500 dark:focus-visible:ring-offset-slate-900"
                    >
                        {{ $statusFilter === 'all' ? __('Browse Jobs') : __('View all applications') }}
                    </a>
                </div>
            @endforelse
        </div>

        <div class="pt-2">{{ $applications->links() }}</div>
    </div>
</x-layouts::app>
