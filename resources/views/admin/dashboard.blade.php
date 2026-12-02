<x-tata-letak::admin judul="Dashboard">
    <div class="mb-8 flex flex-wrap items-center justify-between gap-4 border border-[var(--color-hairline-light)] bg-[var(--color-surface)] p-6">
        <div>
            <p class="font-mono text-xs tracking-[0.08em] uppercase text-[var(--color-muted-gold)]">
                Kontrol Cache Publik (cPanel)
            </p>
            <p class="mt-1 text-sm text-[var(--color-ink-muted)]">
                Cache otomatis dibersihkan setiap kali data disimpan. Gunakan tombol ini jika ingin menyegarkan cache secara manual.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.cache.segarkan') }}">
            @csrf
            <button
                type="submit"
                data-tombol-segarkan-cache
                class="border border-[var(--color-midnight-blue)] bg-[var(--color-midnight-blue)] px-5 py-2.5 font-mono text-xs font-semibold uppercase text-[var(--color-paper-on-dark)] transition-colors hover:bg-[var(--color-deep-navy)]"
            >
                Segarkan Cache Halaman Publik
            </button>
        </form>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($ringkasan as $item)
            <a
                href="{{ $item['rute'] }}"
                class="border border-[var(--color-hairline-light)] bg-[var(--color-surface)] p-5 transition-colors hover:border-[var(--color-deep-navy)]"
            >
                <p class="font-mono text-xs uppercase text-[var(--color-ink-muted)]">{{ $item['label'] }}</p>
                <p class="mt-2 font-display text-4xl text-[var(--color-deep-navy)]">{{ $item['jumlah'] }}</p>
            </a>
        @endforeach
    </div>

    <div class="mt-10 grid gap-8 lg:grid-cols-2">
        <section class="min-w-0 border border-[var(--color-hairline-light)] bg-[var(--color-surface)] p-6">
            <div class="mb-4 flex items-center justify-between border-b border-[var(--color-hairline-light)] pb-3">
                <h2 class="font-display text-2xl text-[var(--color-deep-navy)]">Acara Terbaru</h2>
                <a href="{{ route('admin.acara.index') }}" class="font-mono text-xs uppercase text-[var(--color-steel-blue)]">Kelola</a>
            </div>
            <div class="divide-y divide-[var(--color-hairline-light)]">
                @foreach ($acaraTerbaru as $acara)
                    <div class="flex min-w-0 items-center justify-between gap-4 py-3 text-sm">
                        <span class="min-w-0 flex-1 truncate font-medium text-[var(--color-deep-navy)]">{{ $acara->teksBilingual('judul', 'id') }}</span>
                        <span class="flex shrink-0 items-center gap-2 font-mono text-[11px] uppercase text-[var(--color-ink-muted)]">
                            <span class="h-1.5 w-1.5 {{ $acara->status === 'terbit' ? 'bg-[var(--color-status-success)]' : 'bg-[var(--color-muted-gold)]' }}"></span>
                            {{ $acara->status }}
                        </span>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="min-w-0 border border-[var(--color-hairline-light)] bg-[var(--color-surface)] p-6">
            <div class="mb-4 flex items-center justify-between border-b border-[var(--color-hairline-light)] pb-3">
                <h2 class="font-display text-2xl text-[var(--color-deep-navy)]">Berita Terbaru</h2>
                <a href="{{ route('admin.berita.index') }}" class="font-mono text-xs uppercase text-[var(--color-steel-blue)]">Kelola</a>
            </div>
            <div class="divide-y divide-[var(--color-hairline-light)]">
                @foreach ($beritaTerbaru as $berita)
                    <div class="flex min-w-0 items-center justify-between gap-4 py-3 text-sm">
                        <span class="min-w-0 flex-1 truncate font-medium text-[var(--color-deep-navy)]">{{ $berita->teksBilingual('judul', 'id') }}</span>
                        <span class="flex shrink-0 items-center gap-2 font-mono text-[11px] uppercase text-[var(--color-ink-muted)]">
                            <span class="h-1.5 w-1.5 {{ $berita->status === 'terbit' ? 'bg-[var(--color-status-success)]' : 'bg-[var(--color-muted-gold)]' }}"></span>
                            {{ $berita->status }}
                        </span>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
</x-tata-letak::admin>
