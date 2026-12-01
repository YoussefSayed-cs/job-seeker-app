@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'required' => true,
    'viewable' => false,
    'error' => null,
    'hint' => null,
])

@php
    $id = $attributes->get('id', $name);
    $hasError = filled($error);
    $errorId = $id.'-error';
@endphp

<div class="portal-field{{ $hasError ? ' is-invalid' : '' }}">
    <div class="portal-field__header">
        <label class="portal-field__label" for="{{ $id }}">{{ $label }}</label>
        @unless($required)
            <span class="portal-field__optional">Optional</span>
        @endunless
    </div>

    <div class="portal-field__control-wrap">
        <input
            {{ $attributes->except('id')->merge(['class' => 'portal-field__input'.($viewable ? ' portal-field__input--with-toggle' : '')]) }}
            id="{{ $id }}"
            name="{{ $name }}"
            type="{{ $type }}"
            @if(! is_null($value)) value="{{ $value }}" @endif
            @if($required) required @endif
            @if($hasError) aria-invalid="true" aria-describedby="{{ $errorId }}" @endif
            @if($viewable) data-portal-password-input @endif
        >
        @if($viewable)
            <button
                class="portal-password-toggle"
                type="button"
                data-portal-password-toggle
                aria-label="Show {{ strtolower($label) }}"
                aria-pressed="false"
            >Show</button>
        @endif
    </div>

    @if($hint && ! $hasError)
        <p class="portal-field__hint">{{ $hint }}</p>
    @endif

    @if($hasError)
        <p class="portal-field__error" id="{{ $errorId }}" role="alert">{{ $error }}</p>
    @endif
</div>
