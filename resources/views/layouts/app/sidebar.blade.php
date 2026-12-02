@php
    $user = auth()->user();
    $isJobSeeker = $user?->role === \Shagalni\Shared\Enums\UserRole::JobSeeker;
    $unreadNotifications = $user?->unreadNotifications()->count() ?? 0;
    $userInitials = collect(preg_split('/\s+/', trim((string) ($user?->full_name ?? ''))))
        ->filter()
        ->map(fn (string $part) => mb_substr($part, 0, 1))
        ->take(2)
        ->implode('');
    $homeHref = $isJobSeeker ? route('jobs.search') : route('profile.edit');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
        <flux:sidebar sticky collapsible="mobile" class="border-e border-slate-200 bg-white">
            <flux:sidebar.header class="border-b border-slate-100 pb-3">
                <x-app-logo :sidebar="true" href="{{ $homeHref }}" wire:navigate />
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav class="mt-2">
                <flux:sidebar.group :heading="$isJobSeeker ? __('Job Seeker') : __('Account')" class="grid gap-1">
                    @if ($isJobSeeker)
                        <flux:sidebar.item
                            icon="magnifying-glass"
                            :href="route('jobs.search')"
                            :current="request()->routeIs('jobs.*')"
                            wire:navigate
                        >
                            {{ __('Browse Jobs') }}
                        </flux:sidebar.item>

                        <flux:sidebar.item
                            icon="briefcase"
                            :href="route('applications.index')"
                            :current="request()->routeIs('applications.*')"
                            wire:navigate
                        >
                            {{ __('My Applications') }}
                        </flux:sidebar.item>

                        <flux:sidebar.item
                            icon="bookmark"
                            :href="route('saved-jobs.index')"
                            :current="request()->routeIs('saved-jobs.*')"
                            wire:navigate
                        >
                            {{ __('Saved Jobs') }}
                        </flux:sidebar.item>
                    @endif

                    <flux:sidebar.item
                        icon="user"
                        :href="route('profile.edit')"
                        :current="request()->routeIs('profile.edit', 'security.edit', 'appearance.edit', 'resume.*')"
                        wire:navigate
                    >
                        {{ __('My Profile') }}
                    </flux:sidebar.item>

                    <flux:sidebar.item
                        icon="bell"
                        :href="route('notifications.index')"
                        :current="request()->routeIs('notifications.*')"
                        wire:navigate
                    >
                        <span class="flex w-full items-center justify-between gap-2">
                            <span>{{ __('Notifications') }}</span>
                            @if ($unreadNotifications > 0)
                                <span class="inline-flex min-w-5 items-center justify-center rounded-full bg-teal-600 px-1.5 py-0.5 text-[11px] font-semibold leading-none text-white">
                                    {{ $unreadNotifications }}
                                </span>
                            @endif
                        </span>
                    </flux:sidebar.item>
                </flux:sidebar.group>
            </flux:sidebar.nav>

            <flux:spacer />

            <div class="border-t border-slate-100 pt-3">
                <x-desktop-user-menu class="hidden lg:block" :name="$user->full_name" />
            </div>
        </flux:sidebar>

        <!-- Persistent Top Header (Desktop, Tablet, Mobile) -->
        <flux:header class="sticky top-0 z-20 flex h-16 items-center gap-4 border-b border-slate-200 bg-white px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-3 lg:hidden">
                <flux:sidebar.toggle icon="bars-2" inset="left" />
                <x-app-logo href="{{ $homeHref }}" wire:navigate />
            </div>

            @if ($isJobSeeker)
                <form
                    method="GET"
                    action="{{ route('jobs.search') }}"
                    role="search"
                    class="hidden max-w-md flex-1 items-center gap-2 sm:flex"
                >
                    <label for="header-job-search" class="sr-only">{{ __('Search jobs by title') }}</label>
                    <input
                        id="header-job-search"
                        name="title"
                        type="search"
                        value="{{ request('title') }}"
                        placeholder="{{ __('Search jobs by title or keyword...') }}"
                        class="h-9 w-full rounded-lg border border-slate-300 bg-slate-50 px-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-teal-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-600/15"
                    >
                    <button
                        type="submit"
                        class="inline-flex h-9 shrink-0 items-center justify-center rounded-lg bg-teal-700 px-3.5 text-xs font-semibold text-white transition hover:bg-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-1"
                    >
                        {{ __('Search') }}
                    </button>
                </form>
            @endif

            <flux:spacer />

            <div class="flex items-center gap-3">
                <a
                    href="{{ route('notifications.index') }}"
                    wire:navigate
                    class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-slate-300 hover:bg-slate-50"
                >
                    <span>{{ __('Notifications') }}</span>
                    @if ($unreadNotifications > 0)
                        <span class="inline-flex min-w-5 items-center justify-center rounded-full bg-teal-600 px-1.5 py-0.5 text-[11px] font-semibold leading-none text-white">
                            {{ $unreadNotifications }}
                        </span>
                    @endif
                </a>

                <flux:dropdown position="bottom" align="end">
                    <button
                        type="button"
                        class="inline-flex items-center gap-2.5 rounded-lg border border-slate-200 bg-white py-1 ps-1.5 pe-2.5 text-start transition hover:border-slate-300 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                    >
                        @if ($user->profile_picture_url)
                            <img
                                src="{{ $user->profile_picture_url }}"
                                alt="{{ $user->full_name }}"
                                class="size-7 rounded-md object-cover"
                            >
                        @else
                            <span class="flex size-7 items-center justify-center rounded-md bg-slate-900 text-xs font-semibold text-white">
                                {{ $userInitials }}
                            </span>
                        @endif
                        <span class="hidden max-w-36 truncate text-sm font-medium text-slate-800 sm:inline">
                            {{ $user->full_name }}
                        </span>
                    </button>

                    <flux:menu>
                        <div class="px-2 py-2 text-start text-sm">
                            <p class="truncate font-semibold text-slate-900">{{ $user->full_name }}</p>
                            <p class="truncate text-xs text-slate-500">{{ $user->email }}</p>
                        </div>

                        <flux:menu.separator />

                        <flux:menu.item :href="route('profile.edit')" wire:navigate>
                            {{ __('My Profile') }}
                        </flux:menu.item>
                        @if ($isJobSeeker)
                            <flux:menu.item :href="route('applications.index')" wire:navigate>
                                {{ __('My Applications') }}
                            </flux:menu.item>
                            <flux:menu.item :href="route('saved-jobs.index')" wire:navigate>
                                {{ __('Saved Jobs') }}
                            </flux:menu.item>
                        @endif
                        <flux:menu.item :href="route('security.edit')" wire:navigate>
                            {{ __('Security') }}
                        </flux:menu.item>

                        <flux:menu.separator />

                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf
                            <flux:menu.item
                                as="button"
                                type="submit"
                                class="w-full cursor-pointer text-red-600"
                                data-test="logout-button"
                            >
                                {{ __('Log out') }}
                            </flux:menu.item>
                        </form>
                    </flux:menu>
                </flux:dropdown>
            </div>
        </flux:header>

        {{ $slot }}

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
