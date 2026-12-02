<x-layouts::app :title="__('Notifications')">
    <div class="mx-auto w-full max-w-5xl space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold tracking-wider text-teal-700 uppercase dark:text-teal-400">{{ __('Updates') }}</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-3xl">{{ __('Notifications') }}</h1>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">{{ __('Stay informed about application status changes and account updates.') }}</p>
            </div>

            @if (auth()->user()->unreadNotifications()->exists())
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800 dark:focus-visible:ring-offset-slate-900">
                        {{ __('Mark all as read') }}
                    </button>
                </form>
            @endif
        </div>

        <div class="grid gap-3">
            @forelse ($notifications as $notification)
                <x-notification-item :notification="$notification" show-actions />
            @empty
                <div class="flex flex-col items-center rounded-xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center shadow-sm dark:border-slate-700 dark:bg-slate-900">
                    <span class="flex size-12 items-center justify-center rounded-full bg-slate-100 text-teal-700 dark:bg-slate-800 dark:text-teal-400" aria-hidden="true">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" /></svg>
                    </span>
                    <h2 class="mt-3 text-base font-bold text-slate-900 dark:text-white">{{ __("You're all caught up") }}</h2>
                    <p class="mt-1 max-w-sm text-sm text-slate-500 dark:text-slate-400">{{ __('When employers update your application status, updates will appear here.') }}</p>
                    <a href="{{ route('jobs.search') }}" wire:navigate class="mt-5 inline-flex min-h-11 items-center justify-center rounded-lg bg-teal-700 px-4 text-sm font-semibold text-white transition hover:bg-teal-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:bg-teal-600 dark:hover:bg-teal-500 dark:focus-visible:ring-offset-slate-900">
                        {{ __('Browse Jobs') }}
                    </a>
                </div>
            @endforelse
        </div>

        <div class="pt-2">{{ $notifications->links() }}</div>
    </div>
</x-layouts::app>
