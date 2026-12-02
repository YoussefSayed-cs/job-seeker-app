@php
    $user = auth()->user();
    $userInitials = collect(preg_split('/\s+/', trim($user->full_name)))
        ->filter()
        ->map(fn (string $part) => mb_substr($part, 0, 1))
        ->take(2)
        ->implode('');
@endphp

<flux:dropdown position="bottom" align="start">
    <flux:sidebar.profile
        :name="$user->full_name"
        :initials="$userInitials"
        icon:trailing="chevrons-up-down"
        data-test="sidebar-menu-button"
    />

    <flux:menu>
        <div class="flex items-center gap-2.5 px-2 py-2 text-start text-sm">
            <flux:avatar
                :name="$user->full_name"
                :initials="$userInitials"
            />
            <div class="grid flex-1 text-start text-sm leading-tight">
                <span class="truncate font-semibold text-slate-900">{{ $user->full_name }}</span>
                <span class="truncate text-xs text-slate-500">{{ $user->email }}</span>
            </div>
        </div>

        <flux:menu.separator />

        <flux:menu.radio.group>
            <flux:menu.item :href="route('profile.edit')" wire:navigate>
                {{ __('My Profile') }}
            </flux:menu.item>
            <flux:menu.item :href="route('security.edit')" wire:navigate>
                {{ __('Security') }}
            </flux:menu.item>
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
        </flux:menu.radio.group>
    </flux:menu>
</flux:dropdown>
