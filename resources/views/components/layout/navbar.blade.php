@props([
    'registerUrl' => null,
])

@php
    $registerHref = $registerUrl ?? route('register.index');

    $primaryLinks = [
        ['label' => 'Beranda', 'href' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Profil', 'href' => route('profile'), 'active' => request()->routeIs('profile')],
        ['label' => 'Program', 'href' => route('programs.index'), 'active' => request()->routeIs('programs.*')],
        ['label' => 'Alumni', 'href' => route('alumni'), 'active' => request()->routeIs('alumni')],
    ];

    $infoLinks = [
        ['label' => 'Syarat', 'href' => route('requirements'), 'active' => request()->routeIs('requirements')],
        ['label' => 'Alur Pendaftaran', 'href' => route('flow'), 'active' => request()->routeIs('flow')],
        ['label' => 'Biaya', 'href' => route('cost'), 'active' => request()->routeIs('cost')],
        ['label' => 'FAQ', 'href' => route('faq'), 'active' => request()->routeIs('faq')],
        ['label' => 'Cek Status', 'href' => route('status.index'), 'active' => request()->routeIs('status.*')],
    ];

    $infoActive = request()->routeIs('requirements', 'flow', 'cost', 'faq', 'status.*');
    $contactActive = request()->routeIs('contact');
    $logoExists = file_exists(public_path('images/logo.png'));
@endphp

<header class="sticky top-0 z-40 bg-secondary text-white shadow-md">
    <nav class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3 sm:px-6" aria-label="Navigasi Utama">
        {{-- Logo & Nama LPK --}}
        <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-white/80">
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
        <div class="hidden items-center gap-5 lg:flex">
            <ul class="flex items-center gap-2 text-sm font-medium">
                @foreach ($primaryLinks as $link)
                    <li>
                        <a
                            href="{{ $link['href'] }}"
                            @class([
                                'rounded-md px-2.5 py-1.5 transition-colors',
                                'bg-white/15 font-semibold text-white' => $link['active'],
                                'text-white/90 hover:bg-white/10 hover:text-white' => ! $link['active'],
                            ])
                        >
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach

                {{-- Dropdown Informasi --}}
                <li class="relative" id="info-dropdown-wrapper">
                    <button
                        type="button"
                        id="info-dropdown-toggle"
                        aria-expanded="false"
                        aria-controls="info-dropdown-menu"
                        @class([
                            'inline-flex cursor-pointer items-center gap-1 rounded-md px-2.5 py-1.5 transition-colors',
                            'bg-white/15 font-semibold text-white' => $infoActive,
                            'text-white/90 hover:bg-white/10 hover:text-white' => ! $infoActive,
                        ])
                    >
                        <span>Informasi</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div
                        id="info-dropdown-menu"
                        class="absolute left-0 mt-2 hidden w-52 rounded-xl border border-slate-200 bg-white py-2 text-ink shadow-lg"
                    >
                        @foreach ($infoLinks as $item)
                            <a
                                href="{{ $item['href'] }}"
                                @class([
                                    'block px-4 py-2 text-sm transition-colors',
                                    'bg-surface font-semibold text-secondary' => $item['active'],
                                    'text-ink hover:bg-surface hover:text-secondary' => ! $item['active'],
                                ])
                            >
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </div>
                </li>

                <li>
                    <a
                        href="{{ route('contact') }}"
                        @class([
                            'rounded-md px-2.5 py-1.5 transition-colors',
                            'bg-white/15 font-semibold text-white' => $contactActive,
                            'text-white/90 hover:bg-white/10 hover:text-white' => ! $contactActive,
                        ])
                    >
                        Kontak
                    </a>
                </li>
            </ul>

            <x-ui.button :href="$registerHref" variant="primary" size="sm">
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
            @foreach ($primaryLinks as $link)
                <a
                    href="{{ $link['href'] }}"
                    @class([
                        'block rounded-lg px-3 py-2.5 text-base font-medium',
                        'bg-white/15 text-white' => $link['active'],
                        'text-white/90 hover:bg-white/10 hover:text-white' => ! $link['active'],
                    ])
                >
                    {{ $link['label'] }}
                </a>
            @endforeach

            <div class="pt-1">
                <p class="px-3 py-1.5 text-xs font-semibold uppercase tracking-wider text-white/60">Informasi</p>
                <div class="space-y-1 pl-2">
                    @foreach ($infoLinks as $item)
                        <a
                            href="{{ $item['href'] }}"
                            @class([
                                'block rounded-lg px-3 py-2 text-base font-medium',
                                'bg-white/15 text-white' => $item['active'],
                                'text-white/85 hover:bg-white/10 hover:text-white' => ! $item['active'],
                            ])
                        >
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            <a
                href="{{ route('contact') }}"
                @class([
                    'block rounded-lg px-3 py-2.5 text-base font-medium',
                    'bg-white/15 text-white' => $contactActive,
                    'text-white/90 hover:bg-white/10 hover:text-white' => ! $contactActive,
                ])
            >
                Kontak
            </a>

            <div class="pt-3">
                <x-ui.button :href="$registerHref" variant="primary" class="w-full">
                    Daftar Sekarang
                </x-ui.button>
            </div>
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Toggle menu hamburger mobile
        const mobileToggle = document.getElementById('mobile-menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        if (mobileToggle && mobileMenu) {
            mobileToggle.addEventListener('click', () => {
                const isHidden = mobileMenu.classList.toggle('hidden');
                mobileToggle.setAttribute('aria-expanded', String(!isHidden));
            });
        }

        // Toggle dropdown Informasi di desktop
        const infoToggle = document.getElementById('info-dropdown-toggle');
        const infoMenu = document.getElementById('info-dropdown-menu');
        const infoWrapper = document.getElementById('info-dropdown-wrapper');
        if (infoToggle && infoMenu && infoWrapper) {
            infoToggle.addEventListener('click', () => {
                const isHidden = infoMenu.classList.toggle('hidden');
                infoToggle.setAttribute('aria-expanded', String(!isHidden));
            });

            document.addEventListener('click', (event) => {
                if (!infoWrapper.contains(event.target)) {
                    infoMenu.classList.add('hidden');
                    infoToggle.setAttribute('aria-expanded', 'false');
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    infoMenu.classList.add('hidden');
                    infoToggle.setAttribute('aria-expanded', 'false');
                }
            });
        }
    });
</script>
