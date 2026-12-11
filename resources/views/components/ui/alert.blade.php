@props([
    'variant' => 'info',
    'title' => null,
])

@php
    $styles = match ($variant) {
        'success' => 'border-status-success/40 bg-status-success/10 text-green-900',
        'error' => 'border-status-danger/40 bg-status-danger/10 text-status-danger',
        'warning' => 'border-status-warning/50 bg-status-warning/15 text-amber-900',
        default => 'border-secondary/30 bg-secondary/5 text-navy-dark',
    };
@endphp

<div role="alert" {{ $attributes->merge(['class' => "rounded-xl border p-4 text-base leading-relaxed {$styles}"]) }}>
    @if ($title)
        <p class="font-semibold">{{ $title }}</p>
    @endif
    <div @class(['mt-1' => filled($title)])>
        {{ $slot }}
    </div>
</div>
