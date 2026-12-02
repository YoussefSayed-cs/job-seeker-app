@php
    use Shagalni\Shared\Enums\RegistrationStatus;
    use Shagalni\Shared\Enums\UserRole;

    $user = auth()->user();
    $configuredName = config('app.name', 'Shagalni');
    $brandName = in_array($configuredName, ['Laravel', 'job-seeker-app', ''], true) ? 'Shagalni' : $configuredName;

    $isCompanyOwner = $user?->role === UserRole::CompanyOwner;
    $company = $isCompanyOwner ? $user->company : null;
    $isPendingOrRejectedOwner = $isCompanyOwner
        && in_array($company?->registration_status, [RegistrationStatus::PendingApproval, RegistrationStatus::Rejected], true);

    $companyRegistrationHref = $company?->registration_status === RegistrationStatus::Rejected
        ? route('company-registration.rejected.show')
        : route('profile.edit');

    $homeHref = $isCompanyOwner ? $companyRegistrationHref : route('jobs.search');

    $unreadNotifications = $user?->unreadNotifications()->count() ?? 0;
    $latestNotifications = ($user && ! $isPendingOrRejectedOwner)
        ? $user->notifications()->latest()->take(5)->get()
        : collect();

    $userInitials = collect(preg_split('/\s+/', trim((string) ($user?->full_name ?? ''))))
        ->filter()
        ->map(fn (string $part) => mb_substr($part, 0, 1))
        ->take(2)
        ->implode('');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="flex min-h-screen flex-col bg-slate-50 text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100">
        <header
            x-data="{ mobileMenuOpen: false }"
            class="sticky top-0 z-30 border-b border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900"
        >
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                <!-- Left: Logo + Primary Nav Links -->
                <div class="flex h-full items-center gap-8">
                    <x-app-logo href="{{ $homeHref }}" wire:navigate />

                    <nav aria-label="{{ __('Primary navigation') }}" class="hidden h-full items-stretch gap-6 md:flex">
                        @if ($isPendingOrRejectedOwner)
                            <a
                                href="{{ $companyRegistrationHref }}"
                                class="{{ request()->routeIs('company-registration.*') ? 'border-teal-600 text-teal-700 font-semibold dark:border-teal-400 dark:text-teal-400' : 'border-transparent text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white font-medium' }} inline-flex items-center border-b-2 px-1 text-sm transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-slate-900"
                            >
                                {{ __('Company Registration') }}
                            </a>
                        @elseif (! $isCompanyOwner)
                            <a
                                href="{{ route('jobs.search') }}"
                                wire:navigate
                                class="{{ request()->routeIs('jobs.*') ? 'border-teal-600 text-teal-700 font-semibold dark:border-teal-400 dark:text-teal-400' : 'border-transparent text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white font-medium' }} inline-flex items-center border-b-2 px-1 text-sm transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-slate-900"
                            >
                                {{ __('Browse Jobs') }}
                            </a>
                            <a
                                href="{{ route('applications.index') }}"
                                wire:navigate
                                class="{{ request()->routeIs('applications.*') ? 'border-teal-600 text-teal-700 font-semibold dark:border-teal-400 dark:text-teal-400' : 'border-transparent text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white font-medium' }} inline-flex items-center border-b-2 px-1 text-sm transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-slate-900"
                            >
                                {{ __('My Applications') }}
                            </a>
                            <a
                                href="{{ route('saved-jobs.index') }}"
                                wire:navigate
                                class="{{ request()->routeIs('saved-jobs.*') ? 'border-teal-600 text-teal-700 font-semibold dark:border-teal-400 dark:text-teal-400' : 'border-transparent text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white font-medium' }} inline-flex items-center border-b-2 px-1 text-sm transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-slate-900"
                            >
                                {{ __('Saved Jobs') }}
                            </a>
                        @endif
                    </nav>
                </div>

                <!-- Right: Notification Bell + User Avatar Dropdown + Mobile Hamburger -->
                <div class="flex items-center gap-2 sm:gap-3">
                    @unless ($isPendingOrRejectedOwner)
                        <flux:dropdown position="bottom" align="end">
                            <button
                                type="button"
                                aria-label="{{ __('Notifications') }}"
                                class="relative inline-flex min-h-11 min-w-11 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:border-slate-300 hover:bg-slate-50 hover:text-slate-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white dark:focus-visible:ring-offset-slate-900 md:min-h-9 md:min-w-9"
                            >
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                                </svg>
                                @if ($unreadNotifications > 0)
                                    <span class="absolute -top-1 -end-1 inline-flex min-w-5 items-center justify-center rounded-full bg-teal-600 px-1.5 py-0.5 text-[11px] font-semibold leading-none text-white">
                                        {{ $unreadNotifications > 99 ? '99+' : $unreadNotifications }}
                                    </span>
                                @endif
                            </button>

                            <flux:menu class="w-80 p-0">
                                <div class="flex items-center justify-between border-b border-slate-200 px-3.5 py-2.5 dark:border-slate-700">
                                    <span class="text-xs font-bold tracking-wide text-slate-900 uppercase dark:text-slate-100">
                                        {{ __('Notifications') }}
                                    </span>
                                    @if ($unreadNotifications > 0)
                                        <span class="rounded-full bg-teal-50 px-2 py-0.5 text-[11px] font-semibold text-teal-700 dark:bg-teal-950 dark:text-teal-300">
                                            {{ $unreadNotifications }} {{ __('unread') }}
                                        </span>
                                    @endif
                                </div>

                                <div class="divide-y divide-slate-100 dark:divide-slate-800">
                                    @forelse ($latestNotifications as $notification)
                                        <a
                                            href="{{ route('notifications.index') }}"
                                            wire:navigate
                                            class="block px-3.5 py-2.5 transition hover:bg-slate-50 dark:hover:bg-slate-800/70 {{ $notification->read_at ? '' : 'bg-teal-50/40 dark:bg-teal-950/30' }}"
                                        >
                                            <p class="line-clamp-2 text-xs {{ $notification->read_at ? 'text-slate-600 dark:text-slate-300' : 'font-semibold text-slate-900 dark:text-white' }}">
                                                {{ $notification->data['message'] ?? __('You have a new notification.') }}
                                            </p>
                                            <p class="mt-1 text-[11px] text-slate-400 dark:text-slate-500">
                                                {{ $notification->created_at?->diffForHumans() }}
                                            </p>
                                        </a>
                                    @empty
                                        <div class="px-3.5 py-5 text-center text-xs text-slate-500 dark:text-slate-400">
                                            {{ __('No notifications yet.') }}
                                        </div>
                                    @endforelse
                                </div>

                                <div class="border-t border-slate-200 px-3.5 py-2 text-center dark:border-slate-700">
                                    <a
                                        href="{{ route('notifications.index') }}"
                                        wire:navigate
                                        class="text-xs font-semibold text-teal-700 hover:text-teal-800 dark:text-teal-400 dark:hover:text-teal-300"
                                    >
                                        {{ __('View all') }}
                                    </a>
                                </div>
                            </flux:menu>
                        </flux:dropdown>
                    @endunless

                    <flux:dropdown position="bottom" align="end">
                        <button
                            type="button"
                            aria-label="{{ __('User menu') }}"
                            class="inline-flex min-h-11 items-center gap-2 rounded-lg border border-slate-200 bg-white px-2 py-1 text-start transition hover:border-slate-300 hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:border-slate-700 dark:bg-slate-900 dark:hover:bg-slate-800 dark:focus-visible:ring-offset-slate-900 md:min-h-9"
                        >
                            @if ($user?->profile_picture_url)
                                <img
                                    src="{{ $user->profile_picture_url }}"
                                    alt="{{ $user->full_name }}"
                                    class="size-7 rounded-full object-cover"
                                >
                            @else
                                <span class="flex size-7 items-center justify-center rounded-full bg-slate-900 text-xs font-semibold text-white dark:bg-teal-600">
                                    {{ $userInitials }}
                                </span>
                            @endif

                            <span class="hidden max-w-36 truncate text-sm font-medium text-slate-800 dark:text-slate-100 sm:inline">
                                {{ $user?->full_name }}
                            </span>

                            <svg class="hidden size-4 text-slate-400 sm:inline" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                            </svg>
                        </button>

                        <flux:menu>
                            <div class="px-2.5 py-2 text-start text-sm">
                                <p class="truncate font-semibold text-slate-900 dark:text-white">{{ $user?->full_name }}</p>
                                <p class="truncate text-xs text-slate-500 dark:text-slate-400">{{ $user?->email }}</p>
                            </div>

                            <flux:menu.separator />

                            <flux:menu.item :href="route('profile.edit')" wire:navigate>
                                {{ __('My Profile') }}
                            </flux:menu.item>

                            @unless ($isPendingOrRejectedOwner)
                                <flux:menu.item :href="route('security.edit')" wire:navigate>
                                    {{ __('Password & Security') }}
                                </flux:menu.item>
                                <flux:menu.item :href="route('appearance.edit')" wire:navigate>
                                    {{ __('Appearance') }}
                                </flux:menu.item>
                            @endunless

                            <flux:menu.separator />

                            <form method="POST" action="{{ route('logout') }}" class="w-full">
                                @csrf
                                <flux:menu.item
                                    as="button"
                                    type="submit"
                                    class="w-full cursor-pointer text-red-600 dark:text-red-400"
                                    data-test="logout-button"
                                >
                                    {{ __('Log out') }}
                                </flux:menu.item>
                            </form>
                        </flux:menu>
                    </flux:dropdown>

                    <button
                        type="button"
                        @click="mobileMenuOpen = ! mobileMenuOpen"
                        :aria-expanded="mobileMenuOpen.toString()"
                        aria-controls="mobile-primary-nav"
                        aria-label="{{ __('Toggle navigation menu') }}"
                        class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-700 transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800 dark:focus-visible:ring-offset-slate-900 md:hidden"
                    >
                        <svg x-show="! mobileMenuOpen" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                        <svg x-show="mobileMenuOpen" x-cloak class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Slide-Down Navigation -->
            <nav
                id="mobile-primary-nav"
                x-show="mobileMenuOpen"
                x-transition
                x-cloak
                aria-label="{{ __('Mobile navigation') }}"
                class="border-t border-slate-200 bg-white px-4 py-3 dark:border-slate-800 dark:bg-slate-900 md:hidden"
            >
                <div class="flex flex-col gap-1">
                    @if ($isPendingOrRejectedOwner)
                        <a
                            href="{{ $companyRegistrationHref }}"
                            @click="mobileMenuOpen = false"
                            class="{{ request()->routeIs('company-registration.*') ? 'bg-teal-50 text-teal-700 font-semibold dark:bg-teal-950/60 dark:text-teal-300' : 'text-slate-700 hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-slate-800' }} flex min-h-11 items-center rounded-lg px-3 text-sm"
                        >
                            {{ __('Company Registration') }}
                        </a>
                    @elseif (! $isCompanyOwner)
                        <a
                            href="{{ route('jobs.search') }}"
                            wire:navigate
                            @click="mobileMenuOpen = false"
                            class="{{ request()->routeIs('jobs.*') ? 'bg-teal-50 text-teal-700 font-semibold dark:bg-teal-950/60 dark:text-teal-300' : 'text-slate-700 hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-slate-800' }} flex min-h-11 items-center rounded-lg px-3 text-sm"
                        >
                            {{ __('Browse Jobs') }}
                        </a>
                        <a
                            href="{{ route('applications.index') }}"
                            wire:navigate
                            @click="mobileMenuOpen = false"
                            class="{{ request()->routeIs('applications.*') ? 'bg-teal-50 text-teal-700 font-semibold dark:bg-teal-950/60 dark:text-teal-300' : 'text-slate-700 hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-slate-800' }} flex min-h-11 items-center rounded-lg px-3 text-sm"
                        >
                            {{ __('My Applications') }}
                        </a>
                        <a
                            href="{{ route('saved-jobs.index') }}"
                            wire:navigate
                            @click="mobileMenuOpen = false"
                            class="{{ request()->routeIs('saved-jobs.*') ? 'bg-teal-50 text-teal-700 font-semibold dark:bg-teal-950/60 dark:text-teal-300' : 'text-slate-700 hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-slate-800' }} flex min-h-11 items-center rounded-lg px-3 text-sm"
                        >
                            {{ __('Saved Jobs') }}
                        </a>
                        <a
                            href="{{ route('notifications.index') }}"
                            wire:navigate
                            @click="mobileMenuOpen = false"
                            class="{{ request()->routeIs('notifications.*') ? 'bg-teal-50 text-teal-700 font-semibold dark:bg-teal-950/60 dark:text-teal-300' : 'text-slate-700 hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-slate-800' }} flex min-h-11 items-center justify-between rounded-lg px-3 text-sm"
                        >
                            <span>{{ __('Notifications') }}</span>
                            @if ($unreadNotifications > 0)
                                <span class="rounded-full bg-teal-600 px-2 py-0.5 text-xs font-semibold text-white">{{ $unreadNotifications }}</span>
                            @endif
                        </a>
                    @endif
                </div>
            </nav>
        </header>

        <!-- Email Verification Banner -->
        @if ($user && ! $user->hasVerifiedEmail())
            <div role="region" aria-label="{{ __('Email verification notice') }}" class="border-b border-amber-200 bg-amber-50 text-amber-900 dark:border-amber-800/80 dark:bg-amber-950/50 dark:text-amber-200">
                <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-2 px-4 py-2.5 text-xs sm:px-6 sm:text-sm lg:px-8">
                    <p class="font-medium">
                        {{ __('Verify your email to apply for jobs.') }}
                        @if (session('status') === 'verification-link-sent')
                            <span class="ms-1 font-semibold text-teal-700 dark:text-teal-300">
                                {{ __('A new verification link has been sent.') }}
                            </span>
                        @endif
                    </p>

                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex min-h-11 items-center rounded-lg border border-amber-300 bg-white px-3 text-xs font-semibold text-amber-900 transition hover:bg-amber-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-1 dark:border-amber-700 dark:bg-amber-900/50 dark:text-amber-100 dark:hover:bg-amber-900 sm:min-h-8"
                        >
                            {{ __('Resend link') }}
                        </button>
                    </form>
                </div>
            </div>
        @endif

        {{ $slot }}

        <footer class="border-t border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-4 py-5 text-xs text-slate-500 sm:flex-row sm:px-6 lg:px-8 dark:text-slate-400">
                <x-app-logo href="{{ $homeHref }}" wire:navigate />
                <span>© {{ now()->year }} {{ $brandName }}. All rights reserved.</span>
            </div>
        </footer>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
