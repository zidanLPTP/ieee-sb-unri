<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $kode }} | IEEE SB UNRI</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/app.css'])
</head>
<body class="relative flex min-h-screen items-center justify-center overflow-hidden bg-[#151442] px-6 py-16 text-[#F4F3EE]">
    <svg
        aria-hidden="true"
        class="pointer-events-none fixed inset-0 h-full w-full"
        preserveAspectRatio="xMidYMid slice"
        viewBox="0 0 1440 900"
        fill="none"
    >
        <circle cx="720" cy="450" r="280" stroke="rgba(248, 247, 244, 0.06)" stroke-width="1" />
        <circle cx="720" cy="450" r="430" stroke="rgba(248, 247, 244, 0.04)" stroke-width="1" stroke-dasharray="4 6" />
        <line x1="0" y1="450" x2="1440" y2="450" stroke="rgba(248, 247, 244, 0.05)" stroke-width="1" />
        <line x1="720" y1="0" x2="720" y2="900" stroke="rgba(248, 247, 244, 0.05)" stroke-width="1" />
    </svg>

    <main class="relative z-10 w-full max-w-2xl border border-[rgba(248,247,244,0.16)] bg-[#151442]/95 p-8 sm:p-12">
        <div class="flex items-center justify-between border-b border-[rgba(248,247,244,0.16)] pb-4 font-mono text-xs uppercase">
            <span class="text-[#FCC518]">IEEE SB UNRI</span>
            <span class="text-[#A9B2CC]">STATUS {{ $kode }}</span>
        </div>

        <p class="mt-8 font-display text-6xl font-bold tracking-tight text-[#FCC518] sm:text-8xl">
            {{ $kode }}
        </p>

        <h1 class="mt-4 font-display text-2xl font-semibold tracking-tight text-[#F4F3EE] sm:text-4xl">
            {{ $judul }}
        </h1>

        <p class="mt-4 max-w-[58ch] text-sm leading-relaxed text-[#A9B2CC] sm:text-base">
            {{ $pesan }}
        </p>

        <div class="mt-10 flex flex-wrap items-center gap-4 border-t border-[rgba(248,247,244,0.16)] pt-6">
            <a
                href="{{ url('/id') }}"
                class="inline-flex items-center bg-[#FCC518] px-6 py-3 font-mono text-xs font-semibold tracking-[0.08em] uppercase text-[#151442] transition-colors hover:bg-[#E5B42F]"
            >
                Kembali ke Beranda
            </a>
            <button
                type="button"
                onclick="window.location.reload()"
                class="inline-flex items-center border border-[rgba(248,247,244,0.35)] px-6 py-3 font-mono text-xs font-semibold tracking-[0.08em] uppercase text-[#F4F3EE] transition-colors hover:border-[#FCC518] hover:text-[#FCC518]"
            >
                Muat Ulang
            </button>
        </div>
    </main>
</body>
</html>
