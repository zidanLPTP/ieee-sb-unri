@php
    $seksiScrollspy = [
        ['id' => 'ringkasan', 'label' => 'Kontrol Studio'],
        ['id' => 'statistik', 'label' => 'Statistik Modul'],
        ['id' => 'aktivitas', 'label' => 'Aktivitas Terbaru'],
    ];
@endphp

<x-tata-letak::admin judul="Dashboard" :seksi-scrollspy="$seksiScrollspy">
    <section
        id="ringkasan"
        data-scrollspy-id="ringkasan"
        data-tema="terang"
        class="mb-8 flex flex-wrap items-center justify-between gap-6 border border-[var(--color-hairline-dark)] bg-[var(--color-midnight-blue)] p-6 text-[var(--color-paper-on-dark)] sm:p-8"
    >
        <div class="max-w-2xl">
            <p class="font-mono text-xs tracking-[0.1em] uppercase text-[var(--color-golden-yellow)]">
                Kontrol Cache Publik (cPanel)
            </p>
            <h2 class="mt-2 font-display text-2xl font-bold tracking-tight text-[var(--color-paper-on-dark)]">
                Sinkronisasi Halaman Publik
            </h2>
            <p class="mt-1.5 text-sm leading-relaxed text-[var(--color-muted-on-dark)]">
                Cache otomatis dibersihkan setiap kali data disimpan. Gunakan tombol ini jika ingin menyegarkan cache secara manual.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.cache.segarkan') }}">
            @csrf
            <button
                type="submit"
                data-tombol-segarkan-cache
                class="border border-[var(--color-golden-yellow)] bg-[var(--color-golden-yellow)] px-5 py-3 font-mono text-xs font-semibold tracking-[0.08em] uppercase text-[var(--color-midnight-blue)] transition-colors hover:bg-[var(--color-bright-gold)]"
            >
                Segarkan Cache Halaman Publik
            </button>
        </form>
    </section>

    <section
        id="statistik"
        data-scrollspy-id="statistik"
        data-tema="terang"
        class="grid gap-px border border-[var(--color-hairline-light)] bg-[var(--color-hairline-light)] sm:grid-cols-2 lg:grid-cols-4"
    >
        @foreach ($ringkasan as $index => $item)
            <a
                href="{{ $item['rute'] }}"
                class="group flex flex-col justify-between bg-[var(--color-surface)] p-6 transition-colors hover:bg-[var(--color-paper)]"
            >
                <div class="flex items-center justify-between gap-2">
                    <p class="font-mono text-xs tracking-[0.06em] uppercase text-[var(--color-ink-muted)]">
                        {{ $item['label'] }}
                    </p>
                    <span class="font-mono text-[10px] text-[var(--color-muted-gold)]">
                        0{{ $index + 1 }}
                    </span>
                </div>
                <p class="mt-4 font-display text-4xl font-bold tracking-tight text-[var(--color-deep-navy)] transition-colors group-hover:text-[var(--color-cerulean-blue)]">
                    {{ $item['jumlah'] }}
                </p>
            </a>
        @endforeach
    </section>

    <section
        id="aktivitas"
        data-scrollspy-id="aktivitas"
        data-tema="terang"
        class="mt-8 grid gap-px border border-[var(--color-hairline-light)] bg-[var(--color-hairline-light)] lg:grid-cols-2"
    >
        <div class="min-w-0 bg-[var(--color-surface)] p-6">
            <div class="mb-4 flex items-center justify-between border-b border-[var(--color-hairline-light)] pb-3">
                <h2 class="font-display text-xl font-bold text-[var(--color-deep-navy)]">Acara Terbaru</h2>
                <a href="{{ route('admin.acara.index') }}" class="font-mono text-xs tracking-[0.06em] uppercase text-[var(--color-steel-blue)] hover:text-[var(--color-deep-navy)]">Kelola &rarr;</a>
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
        </div>

        <div class="min-w-0 bg-[var(--color-surface)] p-6">
            <div class="mb-4 flex items-center justify-between border-b border-[var(--color-hairline-light)] pb-3">
                <h2 class="font-display text-xl font-bold text-[var(--color-deep-navy)]">Berita Terbaru</h2>
                <a href="{{ route('admin.berita.index') }}" class="font-mono text-xs tracking-[0.06em] uppercase text-[var(--color-steel-blue)] hover:text-[var(--color-deep-navy)]">Kelola &rarr;</a>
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
        </div>
    </section>
</x-tata-letak::admin>
