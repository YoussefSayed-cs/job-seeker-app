@props([
    'notification',
    'compact' => false,
    'showActions' => false,
])

@php
    $type = strtolower((string) data_get($notification, 'type', ''));
    $data = data_get($notification, 'data', []);
    $isUnread = data_get($notification, 'read_at') === null;
    $message = data_get($data, 'message') ?? __('You have a new notification.');
    $title = data_get($data, 'title') ?? (
        str_contains($type, 'application') ? __('Application update')
            : (str_contains($type, 'account') ? __('Account update') : __('Notification'))
    );
    $context = data_get($data, 'job_title') ?? data_get($data, 'company_name');
@endphp

@if ($compact)
    <a
        href="{{ route('notifications.index') }}"
        wire:navigate
        class="{{ $isUnread ? 'bg-teal-50/70 dark:bg-teal-950/30' : '' }} block px-3.5 py-3 transition hover:bg-slate-50 dark:hover:bg-slate-800/70"
    >
        <div class="flex items-start gap-2.5">
            <span class="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-lg {{ $isUnread ? 'bg-teal-100 text-teal-800 dark:bg-teal-900 dark:text-teal-300' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300' }}" aria-hidden="true">
                @if (str_contains($type, 'application'))
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V5.75A2.75 2.75 0 0 1 10.75 3h2.5A2.75 2.75 0 0 1 16 5.75V7m-12 0h16v12.25A1.75 1.75 0 0 1 18.25 21H5.75A1.75 1.75 0 0 1 4 19.25V7Zm0 4h16m-10 3h4" /></svg>
                @elseif (str_contains($type, 'account'))
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3 4.5 6v5.25c0 4.6 3.2 8.86 7.5 9.75 4.3-.89 7.5-5.15 7.5-9.75V6L12 3Zm-3 9 2 2 4-4" /></svg>
                @else
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" /></svg>
                @endif
            </span>
            <span class="min-w-0 flex-1">
                <span class="flex items-start justify-between gap-2">
                    <span class="text-xs font-semibold text-slate-900 dark:text-white">{{ $title }}</span>
                    @if ($isUnread)<span class="mt-1.5 size-2 shrink-0 rounded-full bg-teal-600 dark:bg-teal-400" aria-label="{{ __('Unread') }}"></span>@endif
                </span>
                @if ($context)<span class="mt-0.5 block truncate text-[11px] font-medium text-teal-700 dark:text-teal-400">{{ $context }}</span>@endif
                <span class="mt-1 block line-clamp-2 text-xs text-slate-600 dark:text-slate-300">{{ $message }}</span>
                <time class="mt-1 block text-[11px] text-slate-400 dark:text-slate-500" datetime="{{ data_get($notification, 'created_at')?->toIso8601String() }}">{{ data_get($notification, 'created_at')?->diffForHumans() }}</time>
            </span>
        </div>
    </a>
@else
    <article class="{{ $isUnread ? 'border-teal-200 bg-teal-50/70 dark:border-teal-900 dark:bg-teal-950/30' : 'border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900' }} rounded-xl border p-4 shadow-sm sm:p-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
            <div class="flex min-w-0 items-start gap-3">
                <span class="mt-0.5 flex size-10 shrink-0 items-center justify-center rounded-lg {{ $isUnread ? 'bg-teal-100 text-teal-800 dark:bg-teal-900 dark:text-teal-300' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300' }}" aria-hidden="true">
                    @if (str_contains($type, 'application'))
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V5.75A2.75 2.75 0 0 1 10.75 3h2.5A2.75 2.75 0 0 1 16 5.75V7m-12 0h16v12.25A1.75 1.75 0 0 1 18.25 21H5.75A1.75 1.75 0 0 1 4 19.25V7Zm0 4h16m-10 3h4" /></svg>
                    @elseif (str_contains($type, 'account'))
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3 4.5 6v5.25c0 4.6 3.2 8.86 7.5 9.75 4.3-.89 7.5-5.15 7.5-9.75V6L12 3Zm-3 9 2 2 4-4" /></svg>
                    @else
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" /></svg>
                    @endif
                </span>

                <div class="min-w-0 space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-sm font-bold text-slate-900 dark:text-white">{{ $title }}</h2>
                        @if ($isUnread)
                            <span class="size-2 rounded-full bg-teal-600 dark:bg-teal-400" aria-label="{{ __('Unread') }}"></span>
                        @endif
                    </div>
                    @if ($context)
                        <p class="text-xs font-semibold text-teal-700 dark:text-teal-400">{{ $context }}</p>
                    @endif
                    <p class="text-sm text-slate-700 dark:text-slate-300">{{ $message }}</p>
                    @if (filled(data_get($data, 'status_message')))
                        <blockquote class="mt-2 rounded-lg border border-slate-200 bg-white/80 p-3 text-sm text-slate-700 dark:border-slate-800 dark:bg-slate-900/80 dark:text-slate-300">
                            <span class="mb-1 block text-xs font-semibold text-slate-900 dark:text-white">{{ __('Message from the company') }}</span>
                            {{ data_get($data, 'status_message') }}
                        </blockquote>
                    @endif
                    <time class="block text-xs text-slate-500 dark:text-slate-400" datetime="{{ data_get($notification, 'created_at')?->toIso8601String() }}">{{ data_get($notification, 'created_at')?->diffForHumans() }}</time>
                </div>
            </div>

            @if ($showActions && $isUnread)
                <form method="POST" action="{{ route('notifications.read', data_get($notification, 'id')) }}" class="shrink-0">
                    @csrf
                    <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 text-sm font-semibold text-slate-700 transition hover:border-teal-600 hover:text-teal-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-teal-400 dark:hover:text-teal-300 dark:focus-visible:ring-offset-slate-900">
                        {{ __('Mark as read') }}
                    </button>
                </form>
            @endif
        </div>
    </article>
@endif
