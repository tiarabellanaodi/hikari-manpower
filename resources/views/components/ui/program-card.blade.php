@props([
    'name',
    'shortDescription',
    'duration' => null,
    'isRegistrable' => true,
    'detailUrl' => '#',
    'registerUrl' => null,
])

<article {{ $attributes->merge(['class' => 'flex h-full flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition-shadow hover:shadow-md']) }}>
    <div>
        <div class="flex flex-wrap items-center justify-between gap-2">
            @if ($isRegistrable)
                <x-ui.badge variant="info">Pendaftaran Online</x-ui.badge>
            @else
                <x-ui.badge variant="neutral">Halaman Informasi</x-ui.badge>
            @endif

            @if ($duration)
                <span class="text-sm font-medium text-muted">{{ $duration }}</span>
            @endif
        </div>

        <h3 class="mt-4 text-xl font-bold text-secondary">
            {{ $name }}
        </h3>

        <p class="mt-2.5 text-base leading-relaxed text-ink">
            {{ $shortDescription }}
        </p>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-3 border-t border-slate-100 pt-4">
        <x-ui.button :href="$detailUrl" variant="outline" size="sm">
            Lihat Detail
        </x-ui.button>

        @if ($isRegistrable && $registerUrl)
            <x-ui.button :href="$registerUrl" variant="primary" size="sm">
                Daftar Program
            </x-ui.button>
        @endif
    </div>
</article>
