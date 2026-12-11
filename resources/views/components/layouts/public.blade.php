@props([
    'title' => 'LPK Hikari Man Power',
    'description' => 'Website informasi dan pendaftaran peserta pelatihan kerja ke Jepang LPK Hikari Man Power Purwakarta.',
])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} — LPK Hikari Man Power</title>
    <meta name="description" content="{{ $description }}">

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
