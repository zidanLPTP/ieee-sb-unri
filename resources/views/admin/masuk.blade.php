<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin — IEEE SB UNRI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-[var(--color-midnight-blue)] p-5 text-[var(--color-paper-on-dark)]">
    <div class="w-full max-w-md border border-[var(--color-hairline-dark)] bg-[var(--color-surface)] p-8 text-[var(--color-ink)]">
        <p class="font-mono text-xs tracking-[0.1em] uppercase text-[var(--color-muted-gold)]">
            IEEE SB UNRI &middot; CMS
        </p>
        <h1 class="mt-2 font-display text-3xl text-[var(--color-deep-navy)]">
            Masuk Panel Pengurus
        </h1>

        @if ($errors->any())
            <div class="mt-5 border border-[var(--color-status-error)]/40 bg-[var(--color-paper)] px-4 py-3 text-xs text-[var(--color-status-error)]">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.masuk.proses') }}" class="mt-6 space-y-5">
            @csrf

            <div>
                <label for="email" class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">
                    Alamat Email
                </label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3.5 py-2.5 text-sm text-[var(--color-ink)] focus:border-[var(--color-steel-blue)] focus:outline-none"
                >
            </div>

            <div>
                <label for="password" class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">
                    Kata Sandi
                </label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3.5 py-2.5 text-sm text-[var(--color-ink)] focus:border-[var(--color-steel-blue)] focus:outline-none"
                >
            </div>

            <label class="flex items-center gap-2 text-xs text-[var(--color-ink-muted)]">
                <input type="checkbox" name="ingat_saya" value="1" class="border-[var(--color-hairline-light)]">
                <span>Ingat sesi saya di perangkat ini</span>
            </label>

            <button
                type="submit"
                class="w-full border border-[var(--color-midnight-blue)] bg-[var(--color-midnight-blue)] px-5 py-3 font-mono text-xs font-semibold tracking-[0.08em] uppercase text-[var(--color-paper-on-dark)] transition-colors hover:bg-[var(--color-deep-navy)]"
            >
                Masuk ke Dashboard
            </button>
        </form>
    </div>
</body>
</html>
