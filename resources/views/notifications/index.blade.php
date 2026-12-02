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
                    <button
                        type="submit"
                        class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800 sm:min-h-9"
                    >
                        {{ __('Mark all as read') }}
                    </button>
                </form>
            @endif
        </div>

        <div class="grid gap-3">
            @forelse ($notifications as $notification)
                <article class="rounded-xl border bg-white p-5 shadow-sm dark:bg-slate-900 {{ $notification->read_at ? 'border-slate-200 dark:border-slate-800' : 'border-teal-300 border-s-4 border-s-teal-600 bg-teal-50/30 dark:border-teal-800 dark:border-s-teal-500 dark:bg-teal-950/20' }}">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div class="space-y-1.5">
                            <p class="text-sm {{ $notification->read_at ? 'font-medium text-slate-700 dark:text-slate-300' : 'font-semibold text-slate-900 dark:text-white' }}">
                                {{ $notification->data['message'] ?? 'You have a new notification.' }}
                            </p>

                            @isset($notification->data['company_name'])
                                <p class="text-xs font-semibold text-teal-700 dark:text-teal-400">{{ $notification->data['company_name'] }}</p>
                            @endisset

                            @if (filled($notification->data['status_message'] ?? null))
                                <div class="mt-2 rounded-lg border border-slate-200 bg-slate-50 p-3 text-xs text-slate-700 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                    <p class="font-semibold text-slate-900 dark:text-white">{{ __('Message from the company:') }}</p>
                                    <p class="mt-1">{{ $notification->data['status_message'] }}</p>
                                </div>
                            @endif

                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ $notification->created_at->diffForHumans() }}</p>
                        </div>

                        @if ($notification->read_at === null)
                            <form method="POST" action="{{ route('notifications.read', $notification->id) }}" class="shrink-0">
                                @csrf
                                <button
                                    type="submit"
                                    class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-3 text-xs font-semibold text-slate-700 transition hover:border-teal-600 hover:text-teal-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-teal-400 dark:hover:text-teal-300 sm:min-h-8"
                                >
                                    {{ __('Mark as read') }}
                                </button>
                            </form>
                        @endif
                    </div>
                </article>
            @empty
                <div class="flex flex-col items-center rounded-xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center shadow-sm dark:border-slate-700 dark:bg-slate-900">
                    <span class="flex size-12 items-center justify-center rounded-full bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400" aria-hidden="true">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                        </svg>
                    </span>
                    <h3 class="mt-3 text-base font-bold text-slate-900 dark:text-white">{{ __('No notifications yet.') }}</h3>
                    <p class="mt-1 max-w-sm text-sm text-slate-500 dark:text-slate-400">{{ __('When employers update your application status, updates will appear here.') }}</p>
                    <a
                        href="{{ auth()->user()?->role === \Shagalni\Shared\Enums\UserRole::JobSeeker ? route('jobs.search') : route('profile.edit') }}"
                        wire:navigate
                        class="mt-5 inline-flex min-h-11 items-center rounded-lg bg-teal-700 px-4 text-xs font-semibold text-white transition hover:bg-teal-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:bg-teal-600 dark:hover:bg-teal-500 sm:min-h-9"
                    >
                        {{ auth()->user()?->role === \Shagalni\Shared\Enums\UserRole::JobSeeker ? __('Browse Jobs') : __('My Profile') }}
                    </a>
                </div>
            @endforelse
        </div>

        <div class="pt-2">
            {{ $notifications->links() }}
        </div>
    </div>
</x-layouts::app>
