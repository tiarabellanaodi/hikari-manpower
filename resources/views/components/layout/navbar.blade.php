@props([
    'registerUrl' => '#daftar',
])

@php
    $navLinks = [
        ['label' => 'Beranda', 'href' => url('/')],
        ['label' => 'Program', 'href' => '#program'],
        ['label' => 'Alur', 'href' => '#alur'],
        ['label' => 'Biaya', 'href' => '#biaya'],
        ['label' => 'FAQ', 'href' => '#faq'],
        ['label' => 'Kontak', 'href' => '#kontak'],
    ];

    $logoExists = file_exists(public_path('images/logo.png'));
@endphp

<header class="sticky top-0 z-40 bg-secondary text-white shadow-md">
    <nav class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3 sm:px-6" aria-label="Navigasi Utama">
        {{-- Logo & Nama LPK --}}
        <a href="{{ url('/') }}" class="flex items-center gap-3 focus:outline-none focus:ring-2 focus:ring-white/80 rounded-lg">
            @if ($logoExists)
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-white p-1 shadow-xs">
                    <img
                        src="{{ asset('images/logo.png') }}"
                        alt="Logo LPK Hikari Man Power"
                        class="h-full w-full object-contain"
                    >
                </span>
            @else
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-white font-bold text-secondary">
                    HM
                </span>
            @endif
            <span class="leading-tight">
                <span class="block text-base font-bold tracking-tight text-white">LPK Hikari Man Power</span>
                <span class="block text-xs text-white/80">Sending Organization &bull; Purwakarta</span>
            </span>
        </a>

        {{-- Menu Desktop --}}
        <div class="hidden items-center gap-6 lg:flex">
            <ul class="flex items-center gap-5 text-sm font-medium">
                @foreach ($navLinks as $link)
                    <li>
                        <a
                            href="{{ $link['href'] }}"
                            class="rounded-md px-2 py-1.5 text-white/90 transition-colors hover:bg-white/10 hover:text-white"
                        >
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>

            <x-ui.button :href="$registerUrl" variant="primary" size="sm">
                Daftar Sekarang
            </x-ui.button>
        </div>

        {{-- Tombol Hamburger Mobile --}}
        <button
            type="button"
            id="mobile-menu-toggle"
            class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-lg border border-white/25 text-white hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white lg:hidden"
            aria-expanded="false"
            aria-controls="mobile-menu"
            aria-label="Buka menu navigasi"
        >
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </nav>

    {{-- Menu Mobile --}}
    <div id="mobile-menu" class="hidden border-t border-white/15 bg-navy-dark lg:hidden">
        <div class="mx-auto max-w-6xl space-y-1 px-4 py-4 sm:px-6">
            @foreach ($navLinks as $link)
                <a
                    href="{{ $link['href'] }}"
                    class="block rounded-lg px-3 py-2.5 text-base font-medium text-white/90 hover:bg-white/10 hover:text-white"
                >
                    {{ $link['label'] }}
                </a>
            @endforeach

            <div class="pt-3">
                <x-ui.button :href="$registerUrl" variant="primary" class="w-full">
                    Daftar Sekarang
                </x-ui.button>
            </div>
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggle = document.getElementById('mobile-menu-toggle');
        const menu = document.getElementById('mobile-menu');
        if (!toggle || !menu) return;

        toggle.addEventListener('click', () => {
            const isHidden = menu.classList.toggle('hidden');
            toggle.setAttribute('aria-expanded', String(!isHidden));
        });
    });
</script>
