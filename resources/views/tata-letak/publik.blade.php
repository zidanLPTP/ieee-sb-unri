@props([
    'judul' => __('publik.nama_organisasi'),
    'deskripsi' => __('publik.slogan'),
    'seksiScrollspy' => [],
])

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $judul }}</title>
    <meta name="description" content="{{ $deskripsi }}">
    <meta property="og:image" content="{{ asset('images/merek/og-cover.webp') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="min-h-screen bg-[var(--color-paper)] text-[var(--color-ink)] selection:bg-[var(--color-golden-yellow)] selection:text-[var(--color-midnight-blue)]">
    <x-header-publik />
    <x-navigasi-scrollspy :seksi="$seksiScrollspy" />

    <main>
        {{ $slot }}
    </main>

    <x-kaki-halaman />
</body>
</html>
