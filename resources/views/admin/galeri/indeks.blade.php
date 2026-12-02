<x-tata-letak::admin judul="Manajemen Galeri">
    <div class="mb-6 flex items-center justify-between gap-4">
        <p class="text-sm text-[var(--color-ink-muted)]">Kelola dokumentasi foto kegiatan per album.</p>
        <a
            href="{{ route('admin.galeri.create') }}"
            class="border border-[var(--color-midnight-blue)] bg-[var(--color-midnight-blue)] px-4 py-2.5 font-mono text-xs font-semibold uppercase text-[var(--color-paper-on-dark)] hover:bg-[var(--color-deep-navy)]"
        >
            + Tambah Foto
        </a>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($daftarGaleri as $foto)
            @php
                $url = $media->url($foto->gambar_path);
            @endphp
            <article class="flex flex-col justify-between border border-[var(--color-hairline-light)] bg-[var(--color-surface)] p-4">
                <div>
                    @if ($url)
                        <img src="{{ $url }}" alt="{{ $foto->teksBilingual('judul', 'id') }}" class="aspect-video w-full object-cover">
                    @else
                        <x-placeholder-visual rasio="16/9" :label="\App\Support\DataOrganisasi::labelKategoriGaleri($foto->nama_album, 'id')" tema="terang" />
                    @endif
                    <p class="mt-3 font-mono text-[11px] uppercase text-[var(--color-muted-gold)]">
                        {{ \App\Support\DataOrganisasi::labelKategoriGaleri($foto->nama_album, 'id') }} &middot; {{ $foto->tanggal_kegiatan?->format('d M Y') }}
                    </p>
                    <h2 class="mt-1 font-display text-xl text-[var(--color-deep-navy)]">{{ $foto->teksBilingual('judul', 'id') }}</h2>
                </div>

                <div class="mt-4 flex items-center justify-between border-t border-[var(--color-hairline-light)] pt-3 font-mono text-xs">
                    <a href="{{ route('admin.galeri.edit', $foto) }}" class="text-[var(--color-steel-blue)] hover:underline">Ubah</a>
                    <form method="POST" action="{{ route('admin.galeri.destroy', $foto) }}" onsubmit="return confirm('Hapus foto ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-[var(--color-status-error)] hover:underline">Hapus</button>
                    </form>
                </div>
            </article>
        @empty
            <p class="text-sm text-[var(--color-ink-muted)]">Belum ada foto galeri.</p>
        @endforelse
    </div>
</x-tata-letak::admin>
