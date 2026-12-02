<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk Admin | IEEE SB UNRI</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative flex min-h-screen items-center justify-center overflow-hidden bg-[var(--color-midnight-blue)] px-5 py-12 text-[var(--color-ink)] selection:bg-[var(--color-golden-yellow)] selection:text-[var(--color-midnight-blue)]">
    {{-- Latar Garis Rekayasa 1px --}}
    <svg
        aria-hidden="true"
        viewBox="0 0 1440 900"
        preserveAspectRatio="xMidYMid slice"
        class="pointer-events-none fixed inset-0 h-full w-full"
        fill="none"
    >
        <circle cx="720" cy="450" r="280" stroke="rgba(248, 247, 244, 0.06)" stroke-width="1" />
        <circle cx="720" cy="450" r="440" stroke="rgba(248, 247, 244, 0.04)" stroke-width="1" stroke-dasharray="4 6" />
        <line x1="0" y1="450" x2="1440" y2="450" stroke="rgba(248, 247, 244, 0.05)" stroke-width="1" />
        <line x1="720" y1="0" x2="720" y2="900" stroke="rgba(248, 247, 244, 0.05)" stroke-width="1" />
    </svg>

    <main class="relative z-10 w-full max-w-md border border-[var(--color-hairline-dark)] bg-[var(--color-surface)] p-8 sm:p-10">
        @php
            $urlLogoGelap = \App\Support\AsetStatis::url('logo_gelap');
        @endphp
        <div class="flex items-center justify-between gap-4 border-b border-[var(--color-hairline-light)] pb-4 font-mono text-[11px] tracking-[0.08em] uppercase">
            @if ($urlLogoGelap)
                <img
                    src="{{ $urlLogoGelap }}"
                    alt="IEEE SB UNRI"
                    class="h-7 w-auto object-contain"
                >
            @else
                <span class="text-[var(--color-muted-gold)]">IEEE SB UNRI</span>
            @endif
            <a
                href="{{ route('id.beranda') }}"
                class="text-[var(--color-ink-muted)] transition-colors hover:text-[var(--color-deep-navy)]"
            >
                &larr; Situs Publik
            </a>
        </div>

        <h1 class="mt-6 font-display text-3xl font-bold tracking-tight text-[var(--color-deep-navy)]">
            Masuk Panel Admin
        </h1>

        @if ($errors->any())
            <div class="mt-5 border border-[var(--color-status-error)]/40 bg-[var(--color-paper)] px-4 py-3 text-xs text-[var(--color-status-error)]">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.masuk.proses') }}" class="mt-6 space-y-5">
            @csrf

            <div>
                <label for="email" class="block font-mono text-xs tracking-[0.06em] uppercase text-[var(--color-deep-navy)]">
                    Alamat Email
                </label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    maxlength="255"
                    autofocus
                    placeholder="email@ieeesb.unri.ac.id"
                    class="mt-2 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3.5 py-2.5 text-sm text-[var(--color-ink)] transition-colors focus:border-[var(--color-deep-navy)] focus:bg-[var(--color-surface)] focus:outline-none"
                >
                <x-error-kolom kolom="email" />
            </div>

            <div>
                <label for="password" class="block font-mono text-xs tracking-[0.06em] uppercase text-[var(--color-deep-navy)]">
                    Kata Sandi
                </label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    minlength="8"
                    maxlength="255"
                    class="mt-2 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3.5 py-2.5 text-sm text-[var(--color-ink)] transition-colors focus:border-[var(--color-deep-navy)] focus:bg-[var(--color-surface)] focus:outline-none"
                >
                <x-error-kolom kolom="password" />
            </div>

            <label class="flex items-center gap-2.5 text-xs text-[var(--color-ink-muted)]">
                <input type="checkbox" name="ingat_saya" value="1" class="h-4 w-4 border-[var(--color-hairline-light)] accent-[var(--color-midnight-blue)]">
                <span>Ingat sesi saya di perangkat ini</span>
            </label>

            <button
                type="submit"
                class="w-full border border-[var(--color-midnight-blue)] bg-[var(--color-midnight-blue)] px-5 py-3.5 font-mono text-xs font-semibold tracking-[0.08em] uppercase text-[var(--color-golden-yellow)] transition-colors hover:bg-[var(--color-deep-navy)]"
            >
                Masuk ke Dashboard &rarr;
            </button>
        </form>
    </main>
</body>
</html>
