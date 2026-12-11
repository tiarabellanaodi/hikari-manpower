@props([
    'variant' => 'neutral',
    'status' => null,
])

@php
    // Pemetaan otomatis jika atribut status seleksi diberikan
    $statusMap = [
        'registered' => ['variant' => 'info', 'label' => 'Terdaftar'],
        'passed_filter' => ['variant' => 'warning', 'label' => 'Lolos Filter'],
        'ineligible' => ['variant' => 'danger', 'label' => 'Tidak Memenuhi Syarat'],
        'accepted' => ['variant' => 'success', 'label' => 'Diterima'],
        'rejected' => ['variant' => 'danger', 'label' => 'Ditolak'],
    ];

    $resolvedVariant = $status && isset($statusMap[$status])
        ? $statusMap[$status]['variant']
        : $variant;

    $defaultLabel = $status && isset($statusMap[$status])
        ? $statusMap[$status]['label']
        : null;

    $variantClasses = match ($resolvedVariant) {
        'success' => 'bg-status-success/15 text-status-success border-status-success/30',
        'warning' => 'bg-status-warning/15 text-amber-800 border-status-warning/40',
        'danger' => 'bg-status-danger/10 text-status-danger border-status-danger/30',
        'info' => 'bg-secondary/10 text-secondary border-secondary/25',
        'navy' => 'bg-secondary text-white border-secondary',
        default => 'bg-surface text-ink border-slate-300',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-sm font-medium {$variantClasses}"]) }}>
    {{ $slot->isNotEmpty() ? $slot : $defaultLabel }}
</span>
