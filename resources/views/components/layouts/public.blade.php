@props([
    'title' => 'Beranda',
    'description' => 'Website informasi dan pendaftaran peserta pelatihan kerja ke Jepang LPK Hikari Man Power Purwakarta.',
    'canonical' => null,
    'noindex' => false,
    'ogType' => 'website',
    'ogImage' => null,
    'breadcrumbs' => [],
    'jsonLd' => null,
])

@php
    use App\Models\SiteSetting;
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    $fullTitle = trim($title) . ' | LPK Hikari Man Power';
    $metaDescription = Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $description))), 160, '...');
    $canonicalUrl = $canonical ?? url()->current();
    $robotsContent = $noindex ? 'noindex, nofollow' : 'index, follow';

    // Resolusi gambar Open Graph: prop khusus -> hero_image admin -> public/images/hero.jpg -> public/images/logo.png
    $resolvedOgImage = $ogImage;
    if (! $resolvedOgImage) {
        $heroPath = SiteSetting::getValue('hero_image');
        if (! empty($heroPath) && Storage::disk('public')->exists($heroPath)) {
            $resolvedOgImage = asset('storage/' . $heroPath);
        } elseif (file_exists(public_path('images/hero.jpg'))) {
            $resolvedOgImage = asset('images/hero.jpg');
        } elseif (file_exists(public_path('images/logo.png'))) {
            $resolvedOgImage = asset('images/logo.png');
        }
    }

    // Susun BreadcrumbList JSON-LD otomatis untuk halaman dalam jika prop breadcrumbs diisi
    $breadcrumbSchema = null;
    if (is_array($breadcrumbs) && count($breadcrumbs) > 0) {
        $itemListElement = [];
        foreach (array_values($breadcrumbs) as $index => $crumb) {
            $item = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $crumb['name'],
            ];
            if (! empty($crumb['url'])) {
                $item['item'] = $crumb['url'];
            }
            $itemListElement[] = $item;
        }

        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $itemListElement,
        ];
    }
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="robots" content="{{ $robotsContent }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">

    {{-- Open Graph --}}
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="LPK Hikari Man Power">
    @if ($resolvedOgImage)
        <meta property="og:image" content="{{ $resolvedOgImage }}">
    @endif

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="{{ $resolvedOgImage ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $fullTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    @if ($resolvedOgImage)
        <meta name="twitter:image" content="{{ $resolvedOgImage }}">
    @endif

    {{-- Structured Data JSON-LD --}}
    @if (is_array($jsonLd))
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endif
    @if (is_array($breadcrumbSchema))
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endif

    {{-- Google Font: Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-white text-base text-ink">
    <x-layout.navbar />

    <main class="flex-1">
        {{ $slot }}
    </main>

    <x-layout.footer />
</body>
</html>
