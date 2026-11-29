@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'icon' => 'user',
    'required' => true,
    'viewable' => false,
    'error' => null,
])

@php
    $id = $attributes->get('id', $name);
    $hasError = filled($error);
    $errorId = $id.'-error';
@endphp

<div class="registration-field{{ $hasError ? ' is-invalid' : '' }}">
    <label class="registration-field__label" for="{{ $id }}">
        {{ $label }}
        @unless($required)
            <span>Optional</span>
        @endunless
    </label>
    <div class="registration-control-wrap">
        <x-registration.icon :name="$icon" class="registration-control-icon" />
        <input
            {{ $attributes->except('id')->merge(['class' => 'registration-control']) }}
            id="{{ $id }}"
            name="{{ $name }}"
            type="{{ $type }}"
            @if(! is_null($value)) value="{{ $value }}" @endif
            @if($required) required @endif
            @if($hasError) aria-invalid="true" aria-describedby="{{ $errorId }}" @endif
            @if($viewable) data-password-input @endif
        >
        @if($viewable)
            <button class="registration-password-toggle" type="button" data-password-toggle aria-label="Show {{ strtolower($label) }}" aria-pressed="false">
                <x-registration.icon name="eye" class="registration-password-toggle__eye" />
                <x-registration.icon name="eye-off" class="registration-password-toggle__eye-off" />
            </button>
        @endif
    </div>
    @if($hasError)
        <p class="registration-field__error" id="{{ $errorId }}" role="alert">{{ $error }}</p>
    @endif
</div>
