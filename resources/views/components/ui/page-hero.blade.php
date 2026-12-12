@props([
    'title',
    'subtitle' => null,
    'pageKey' => null,
    'settings' => [],
    'alt' => null,
    'animate' => true,
])

@php
    $pageImageKey = $pageKey ? 'page_hero_' . $pageKey : null;
    $pageImagePath = $pageImageKey ? ($settings[$pageImageKey] ?? null) : null;
    $defaultImagePath = $settings['page_hero_default'] ?? null;

    $heroImageUrl = null;
    if (! empty($pageImagePath) && \Illuminate\Support\Facades\Storage::disk('public')->exists($pageImagePath)) {
        $heroImageUrl = asset('storage/' . $pageImagePath);
    } elseif (! empty($defaultImagePath) && \Illuminate\Support\Facades\Storage::disk('public')->exists($defaultImagePath)) {
        $heroImageUrl = asset('storage/' . $defaultImagePath);
    } elseif (file_exists(public_path('images/page-hero.jpg'))) {
        $heroImageUrl = asset('images/page-hero.jpg');
    }

    $imageAlt = $alt ?? "Header halaman {$title} LPK Hikari Man Power";
@endphp

<section {{ $attributes->merge(['class' => 'relative flex min-h-[220px] items-center overflow-hidden bg-navy-dark py-12 text-white sm:min-h-[280px] sm:py-14']) }}>
    @if ($heroImageUrl)
        <img
            src="{{ $heroImageUrl }}"
            alt="{{ $imageAlt }}"
            @if ($animate) data-hero-bg @endif
            class="absolute inset-0 h-full w-full object-cover object-center"
            loading="eager"
            decoding="async"
        >
        <div class="absolute inset-0 bg-gradient-to-r from-navy-dark/90 via-navy-dark/80 to-navy-dark/65" aria-hidden="true"></div>
    @endif

    <div class="relative z-10 mx-auto w-full max-w-6xl px-4 sm:px-6">
        @isset($top)
            <div @if ($animate) data-hero-reveal style="--hero-delay: 0ms" @endif class="mb-4">
                {{ $top }}
            </div>
        @endisset

        <h1
            @if ($animate) data-hero-reveal style="--hero-delay: {{ isset($top) ? '90ms' : '0ms' }}" @endif
            class="text-3xl font-extrabold text-white sm:text-4xl"
        >
            {{ $title }}
        </h1>

        @if ($subtitle)
            <p
                @if ($animate) data-hero-reveal style="--hero-delay: {{ isset($top) ? '180ms' : '90ms' }}" @endif
                class="mt-3 max-w-2xl text-base leading-relaxed text-white/85"
            >
                {{ $subtitle }}
            </p>
        @endif

        @if ($slot->isNotEmpty())
            <div @if ($animate) data-hero-reveal style="--hero-delay: {{ isset($top) ? '240ms' : '180ms' }}" @endif class="mt-4">
                {{ $slot }}
            </div>
        @endif
    </div>
</section>
