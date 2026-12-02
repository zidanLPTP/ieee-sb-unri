@props([
    'judul' => __('publik.nama_organisasi'),
    'deskripsi' => __('publik.slogan'),
    'seksiScrollspy' => [],
])

@php
    $localeAktif = app()->getLocale();
    $urlCanonical = url()->current();
    $urlId = $localeAktif === 'id' ? $urlCanonical : ruteBahasaLain('id');
    $urlEn = $localeAktif === 'en' ? $urlCanonical : ruteBahasaLain('en');
    $urlOgImage = \App\Support\AsetStatis::url('og_cover') ?? asset('images/merek/og-cover.webp');
    $urlFaviconSvg = \App\Support\AsetStatis::url('favicon_svg');
    $urlFaviconIco = \App\Support\AsetStatis::url('favicon_ico');
@endphp
<!DOCTYPE html>
<html lang="{{ $localeAktif }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $judul }}</title>
    <meta name="description" content="{{ $deskripsi }}">
    <link rel="canonical" href="{{ $urlCanonical }}">
    <link rel="alternate" hreflang="id" href="{{ $urlId }}">
    <link rel="alternate" hreflang="en" href="{{ $urlEn }}">
    <link rel="alternate" hreflang="x-default" href="{{ $urlId }}">
    <meta property="og:title" content="{{ $judul }}">
    <meta property="og:description" content="{{ $deskripsi }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ $urlCanonical }}">
    <meta property="og:locale" content="{{ $localeAktif === 'en' ? 'en_US' : 'id_ID' }}">
    <meta property="og:site_name" content="{{ __('publik.nama_organisasi') }}">
    <meta property="og:image" content="{{ $urlOgImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $judul }}">
    <meta name="twitter:description" content="{{ $deskripsi }}">
    <meta name="twitter:image" content="{{ $urlOgImage }}">
    @if ($urlFaviconSvg)
        <link rel="icon" type="image/svg+xml" href="{{ $urlFaviconSvg }}">
    @endif
    @if ($urlFaviconIco)
        <link rel="alternate icon" href="{{ $urlFaviconIco }}">
    @endif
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
