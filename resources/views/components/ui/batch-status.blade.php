@props([
    'openBatch' => null,
    'theme' => 'dark',
])

@if ($openBatch)
    <div @class([
        'inline-flex flex-wrap items-center gap-2 rounded-lg px-4 py-1.5 text-sm font-medium',
        'bg-white/15 text-white ring-1 ring-white/25' => $theme === 'dark',
        'bg-status-success/10 text-status-success ring-1 ring-status-success/30' => $theme === 'light',
    ])>
        <span class="h-2.5 w-2.5 rounded-full bg-status-success" aria-hidden="true"></span>
        <span>
            <strong>Pendaftaran dibuka:</strong> {{ $openBatch->name }}
            &bull; Tutup {{ $openBatch->registration_close_at->translatedFormat('d M Y') }}
            &bull; Kuota {{ $openBatch->quota }} orang
        </span>
    </div>
@else
    <div @class([
        'inline-flex flex-wrap items-center gap-2 rounded-lg px-4 py-1.5 text-sm font-medium',
        'bg-white/10 text-white/90 ring-1 ring-white/20' => $theme === 'dark',
        'bg-surface text-muted ring-1 ring-slate-300' => $theme === 'light',
    ])>
        <span class="h-2.5 w-2.5 rounded-full bg-status-warning" aria-hidden="true"></span>
        <span><strong>Pendaftaran belum dibuka</strong> saat ini.</span>
    </div>
@endif
