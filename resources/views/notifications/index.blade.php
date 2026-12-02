<x-layouts::app :title="__('Notifications')">
    <div class="mx-auto w-full max-w-5xl space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold tracking-wider text-teal-700 uppercase">{{ __('Updates') }}</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ __('Notifications') }}</h1>
                <p class="mt-1 text-sm text-slate-600">{{ __('Stay informed about application status changes and account updates.') }}</p>
            </div>

            @if (auth()->user()->unreadNotifications()->exists())
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button
                        type="submit"
                        class="inline-flex h-9 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                    >
                        {{ __('Mark all as read') }}
                    </button>
                </form>
            @endif
        </div>

        <div class="grid gap-3">
            @forelse ($notifications as $notification)
                <article class="rounded-xl border bg-white p-5 shadow-xs {{ $notification->read_at ? 'border-slate-200' : 'border-teal-300 border-s-4 border-s-teal-600 bg-teal-50/30' }}">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div class="space-y-1.5">
                            <p class="text-sm {{ $notification->read_at ? 'font-medium text-slate-700' : 'font-semibold text-slate-900' }}">
                                {{ $notification->data['message'] ?? 'You have a new notification.' }}
                            </p>

                            @isset($notification->data['company_name'])
                                <p class="text-xs font-semibold text-teal-700">{{ $notification->data['company_name'] }}</p>
                            @endisset

                            @if (filled($notification->data['status_message'] ?? null))
                                <div class="mt-2 rounded-lg border border-slate-200 bg-slate-50 p-3 text-xs text-slate-700">
                                    <p class="font-semibold text-slate-900">{{ __('Message from the company:') }}</p>
                                    <p class="mt-1">{{ $notification->data['status_message'] }}</p>
                                </div>
                            @endif

                            <p class="text-xs text-slate-500">{{ $notification->created_at->diffForHumans() }}</p>
                        </div>

                        @if ($notification->read_at === null)
                            <form method="POST" action="{{ route('notifications.read', $notification->id) }}" class="shrink-0">
                                @csrf
                                <button
                                    type="submit"
                                    class="inline-flex h-8 items-center justify-center rounded-lg border border-slate-300 bg-white px-3 text-xs font-semibold text-slate-700 transition hover:border-teal-600 hover:text-teal-800"
                                >
                                    {{ __('Mark as read') }}
                                </button>
                            </form>
                        @endif
                    </div>
                </article>
            @empty
                <div class="rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center">
                    <p class="text-sm font-semibold text-slate-900">{{ __('No notifications yet.') }}</p>
                    <p class="mt-1 text-xs text-slate-500">{{ __('When employers update your application status, updates will appear here.') }}</p>
                </div>
            @endforelse
        </div>

        <div>
            {{ $notifications->links() }}
        </div>
    </div>
</x-layouts::app>
