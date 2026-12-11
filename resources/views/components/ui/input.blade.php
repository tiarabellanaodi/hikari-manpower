@props([
    'name',
    'label',
    'type' => 'text',
    'id' => null,
    'value' => null,
    'placeholder' => '',
    'helper' => null,
    'error' => null,
    'required' => false,
])

@php
    $inputId = $id ?? $name;
    $errorMessage = $error ?? $errors->first($name);
    $hasError = filled($errorMessage);

    $inputClasses = 'mt-1.5 block w-full min-h-11 rounded-lg border px-3.5 py-2.5 text-base text-ink placeholder:text-slate-400 transition-colors focus:outline-none focus:ring-2';
    $inputClasses .= $hasError
        ? ' border-status-danger bg-status-danger/5 focus:border-status-danger focus:ring-status-danger/30'
        : ' border-slate-300 bg-white focus:border-secondary focus:ring-secondary/25';
@endphp

<div>
    <label for="{{ $inputId }}" class="block text-sm font-semibold text-secondary">
        {{ $label }}
        @if ($required)
            <span class="text-primary" aria-hidden="true">*</span>
        @endif
    </label>

    @if ($type === 'textarea')
        <textarea
            id="{{ $inputId }}"
            name="{{ $name }}"
            placeholder="{{ $placeholder }}"
            @required($required)
            @if ($hasError) aria-invalid="true" aria-describedby="{{ $inputId }}-error" @endif
            {{ $attributes->merge(['class' => $inputClasses . ' min-h-28']) }}
        >{{ old($name, $value) }}</textarea>
    @else
        <input
            id="{{ $inputId }}"
            name="{{ $name }}"
            type="{{ $type }}"
            value="{{ old($name, $value) }}"
            placeholder="{{ $placeholder }}"
            @required($required)
            @if ($hasError) aria-invalid="true" aria-describedby="{{ $inputId }}-error" @endif
            {{ $attributes->merge(['class' => $inputClasses]) }}
        >
    @endif

    @if ($hasError)
        <p id="{{ $inputId }}-error" class="mt-1.5 text-sm font-medium text-status-danger">
            {{ $errorMessage }}
        </p>
    @elseif ($helper)
        <p class="mt-1.5 text-sm text-muted">
            {{ $helper }}
        </p>
    @endif
</div>
