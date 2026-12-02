<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin | IEEE SB UNRI</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[var(--color-midnight-blue)] text-[var(--color-paper-on-dark)] selection:bg-[var(--color-golden-yellow)] selection:text-[var(--color-midnight-blue)]">
    <main class="grid min-h-screen lg:grid-cols-12">
        {{-- Panel Kiri: Dark Engineering Studio & Architectural Drafting Grid --}}
        <section class="relative flex flex-col justify-between overflow-hidden border-b border-[var(--color-hairline-dark)] bg-[var(--color-midnight-blue)] p-8 sm:p-12 lg:col-span-7 lg:border-r lg:border-b-0 lg:p-16">
            {{-- Pola Garis Orbit Rekayasa 1px --}}
            <svg
                aria-hidden="true"
                viewBox="0 0 800 800"
                class="pointer-events-none absolute -right-32 -bottom-32 h-[540px] w-[540px] opacity-20"
                fill="none"
            >
                <circle cx="400" cy="400" r="140" stroke="#FCC518" stroke-width="1" />
                <circle cx="400" cy="400" r="240" stroke="#365085" stroke-width="1" stroke-dasharray="4 6" />
                <circle cx="400" cy="400" r="340" stroke="#365085" stroke-width="1" />
                <line x1="0" y1="400" x2="800" y2="400" stroke="#365085" stroke-width="1" />
                <line x1="400" y1="0" x2="400" y2="800" stroke="#365085" stroke-width="1" />
            </svg>

            <div class="relative z-10 flex items-center justify-between gap-4 border-b border-[var(--color-hairline-dark)] pb-6">
                <div class="flex items-center gap-3.5">
                    <span class="flex h-9 w-9 items-center justify-center border border-[var(--color-golden-yellow)] bg-[var(--color-deep-navy)] font-mono text-xs font-semibold tracking-wider text-[var(--color-golden-yellow)]">
                        SB
                    </span>
                    <div class="leading-tight">
                        <p class="font-display text-sm font-bold tracking-tight text-[var(--color-paper-on-dark)]">
                            IEEE SB UNRI
                        </p>
                        <p class="font-mono text-[10px] tracking-[0.08em] uppercase text-[var(--color-muted-on-dark)]">
                            Content Management System
                        </p>
                    </div>
                </div>

                <a
                    href="{{ route('id.beranda') }}"
                    class="border border-[var(--color-hairline-dark)] px-3 py-1.5 font-mono text-[11px] tracking-[0.06em] uppercase text-[var(--color-muted-on-dark)] transition-colors hover:border-[var(--color-golden-yellow)] hover:text-[var(--color-golden-yellow)]"
                >
                    &larr; Situs Publik
                </a>
            </div>

            <div class="relative z-10 my-12 max-w-xl lg:my-0">
                <p class="mb-4 font-mono text-xs tracking-[0.12em] uppercase text-[var(--color-golden-yellow)]">
                    Ruang Redaksi &amp; Tata Kelola
                </p>
                <h1 class="font-display text-3xl leading-[1.08] font-bold tracking-tight text-[var(--color-paper-on-dark)] sm:text-5xl">
                    Kelola acara, publikasi, dan struktur pengurus dalam satu meja kerja.
                </h1>
                <p class="mt-5 text-sm leading-relaxed text-[var(--color-muted-on-dark)] sm:text-base">
                    Setiap pembaruan langsung tersinkronisasi ke halaman publik dwibahasa beserta optimasi gambar WebP otomatis.
                </p>
            </div>

            <div class="relative z-10 grid grid-cols-2 gap-px border border-[var(--color-hairline-dark)] bg-[var(--color-hairline-dark)] sm:max-w-md">
                <div class="bg-[var(--color-midnight-blue)] p-4">
                    <p class="font-mono text-[10px] tracking-[0.08em] uppercase text-[var(--color-muted-on-dark)]">
                        Media Pipeline
                    </p>
                    <p class="mt-1 font-mono text-xs font-semibold text-[var(--color-paper-on-dark)]">
                        WebP Client-Side
                    </p>
                </div>
                <div class="bg-[var(--color-midnight-blue)] p-4">
                    <p class="font-mono text-[10px] tracking-[0.08em] uppercase text-[var(--color-muted-on-dark)]">
                        Terjemahan
                    </p>
                    <p class="mt-1 font-mono text-xs font-semibold text-[var(--color-golden-yellow)]">
                        Auto-Translate ID / EN
                    </p>
                </div>
            </div>
        </section>

        {{-- Panel Kanan: Clean Editorial Login Form --}}
        <section class="flex items-center justify-center bg-[var(--color-paper)] p-6 text-[var(--color-ink)] sm:p-12 lg:col-span-5 lg:p-16">
            <div class="w-full max-w-md border border-[var(--color-hairline-light)] bg-[var(--color-surface)] p-8 sm:p-10">
                <div class="border-b border-[var(--color-hairline-light)] pb-5">
                    <p class="font-mono text-xs tracking-[0.1em] uppercase text-[var(--color-muted-gold)]">
                        Otentikasi Pengurus
                    </p>
                    <h2 class="mt-2 font-display text-3xl font-bold tracking-tight text-[var(--color-deep-navy)]">
                        Masuk Panel Admin
                    </h2>
                </div>

                @if ($errors->any())
                    <div class="mt-6 border border-[var(--color-status-error)]/40 bg-[var(--color-paper)] px-4 py-3 text-xs text-[var(--color-status-error)]">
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
                            placeholder="admin@ieeesb.unri.ac.id"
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
            </div>
        </section>
    </main>
</body>
</html>
