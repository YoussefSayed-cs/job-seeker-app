@php
    $user = auth()->user();
    $isJobSeeker = $user?->role === \Shagalni\Shared\Enums\UserRole::JobSeeker;
    $unreadNotifications = $user?->unreadNotifications()->count() ?? 0;
    $homeHref = $isJobSeeker ? route('jobs.search') : route('profile.edit');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
        <flux:header container class="border-b border-slate-200 bg-white">
            <flux:sidebar.toggle class="lg:hidden mr-2" icon="bars-2" inset="left" />

            <x-app-logo href="{{ $homeHref }}" wire:navigate />

            <flux:navbar class="-mb-px max-lg:hidden">
                @if ($isJobSeeker)
                    <flux:navbar.item :href="route('jobs.search')" :current="request()->routeIs('jobs.*')" wire:navigate>
                        {{ __('Browse Jobs') }}
                    </flux:navbar.item>
                    <flux:navbar.item :href="route('applications.index')" :current="request()->routeIs('applications.*')" wire:navigate>
                        {{ __('My Applications') }}
                    </flux:navbar.item>
                    <flux:navbar.item :href="route('saved-jobs.index')" :current="request()->routeIs('saved-jobs.*')" wire:navigate>
                        {{ __('Saved Jobs') }}
                    </flux:navbar.item>
                @endif
                <flux:navbar.item :href="route('profile.edit')" :current="request()->routeIs('profile.edit', 'security.edit', 'appearance.edit', 'resume.*')" wire:navigate>
                    {{ __('My Profile') }}
                </flux:navbar.item>
                <flux:navbar.item :href="route('notifications.index')" :current="request()->routeIs('notifications.*')" wire:navigate>
                    {{ __('Notifications') }}
                    @if ($unreadNotifications > 0)
                        <span class="ml-2 rounded-full bg-teal-600 px-2 py-0.5 text-xs font-semibold text-white">{{ $unreadNotifications }}</span>
                    @endif
                </flux:navbar.item>
            </flux:navbar>

            <flux:spacer />

            <x-desktop-user-menu />
        </flux:header>

        <flux:sidebar collapsible="mobile" sticky class="lg:hidden border-e border-slate-200 bg-white">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ $homeHref }}" wire:navigate />
                <flux:sidebar.collapse />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                <flux:sidebar.group :heading="$isJobSeeker ? __('Job Seeker') : __('Account')">
                    @if ($isJobSeeker)
                        <flux:sidebar.item icon="magnifying-glass" :href="route('jobs.search')" :current="request()->routeIs('jobs.*')" wire:navigate>
                            {{ __('Browse Jobs') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="briefcase" :href="route('applications.index')" :current="request()->routeIs('applications.*')" wire:navigate>
                            {{ __('My Applications') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="bookmark" :href="route('saved-jobs.index')" :current="request()->routeIs('saved-jobs.*')" wire:navigate>
                            {{ __('Saved Jobs') }}
                        </flux:sidebar.item>
                    @endif
                    <flux:sidebar.item icon="user" :href="route('profile.edit')" :current="request()->routeIs('profile.edit', 'security.edit', 'appearance.edit', 'resume.*')" wire:navigate>
                        {{ __('My Profile') }}
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="bell" :href="route('notifications.index')" :current="request()->routeIs('notifications.*')" wire:navigate>
                        {{ __('Notifications') }}
                        @if ($unreadNotifications > 0)
                            <span class="ml-2 rounded-full bg-teal-600 px-2 py-0.5 text-xs font-semibold text-white">{{ $unreadNotifications }}</span>
                        @endif
                    </flux:sidebar.item>
                </flux:sidebar.group>
            </flux:sidebar.nav>
        </flux:sidebar>

        {{ $slot }}

        @fluxScripts
    </body>
</html>
