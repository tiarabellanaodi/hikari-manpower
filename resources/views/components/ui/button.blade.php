@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
])

@php
    $baseClasses = 'inline-flex items-center justify-center gap-2 rounded-lg font-semibold transition-colors motion-safe:transition-all motion-safe:duration-150 motion-safe:hover:-translate-y-0.5 motion-safe:active:translate-y-0 focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-60 disabled:cursor-not-allowed disabled:hover:translate-y-0 cursor-pointer';

    $variantClasses = match ($variant) {
        'primary' => 'bg-primary text-white hover:bg-primary-dark focus:ring-primary',
        'secondary' => 'bg-secondary text-white hover:bg-navy-dark focus:ring-secondary',
        'outline' => 'border-2 border-secondary bg-white text-secondary hover:bg-secondary hover:text-white focus:ring-secondary',
        'outline-light' => 'border-2 border-white/80 bg-transparent text-white hover:bg-white hover:text-navy-dark focus:ring-white',
        default => 'bg-primary text-white hover:bg-primary-dark focus:ring-primary',
    };

    $sizeClasses = match ($size) {
        'sm' => 'min-h-10 px-4 py-2 text-sm',
        'lg' => 'min-h-12 px-6 py-3 text-base',
        default => 'min-h-11 px-5 py-2.5 text-base',
    };

    $classes = trim("{$baseClasses} {$variantClasses} {$sizeClasses}");
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
