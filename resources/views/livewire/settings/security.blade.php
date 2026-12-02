<section class="w-full">
    @include('partials.settings-heading')

    <flux:heading level="2" class="sr-only">{{ __('Security settings') }}</flux:heading>

    <x-settings.layout :heading="__('Update password')" :subheading="__('Ensure your account uses a strong password to keep your profile and applications secure.')">
        <form method="POST" wire:submit="updatePassword" class="max-w-xl space-y-5">
            <flux:input
                wire:model="current_password"
                :label="__('Current password')"
                type="password"
                required
                autocomplete="current-password"
                viewable
            />
            <flux:input
                wire:model="password"
                :label="__('New password')"
                type="password"
                required
                autocomplete="new-password"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable
            />
            <flux:input
                wire:model="password_confirmation"
                :label="__('Confirm password')"
                type="password"
                required
                autocomplete="new-password"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable
            />

            <div class="flex items-center gap-4 pt-1">
                <flux:button variant="primary" type="submit" data-test="update-password-button">{{ __('Save password') }}</flux:button>
            </div>
        </form>
    </x-settings.layout>
</section>
