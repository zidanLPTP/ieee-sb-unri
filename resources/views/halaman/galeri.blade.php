@php
    $localeAktif = app()->getLocale();
    $seksiScrollspy = [
        ['id' => 'pengantar-galeri', 'label' => __('publik.scrollspy.galeri.pengantar')],
        ['id' => 'koleksi-foto', 'label' => __('publik.scrollspy.galeri.koleksi')],
    ];
@endphp

<x-tata-letak::publik
    :judul="__('publik.navigasi.galeri') . ' | ' . __('publik.singkatan')"
    :seksi-scrollspy="$seksiScrollspy"
>
    <div
        x-data="galeriLightbox(@js($dataLightbox))"
        @keydown.escape.window="if (terbuka) tutup()"
        @keydown.arrow-left.window="if (terbuka) sebelumnya()"
        @keydown.arrow-right.window="if (terbuka) berikutnya()"
        data-galeri-lightbox
    >
        {{-- Seksi 1: Pengantar & Filter Album --}}
        <section
            id="pengantar-galeri"
            data-scrollspy-id="pengantar-galeri"
            data-tema="terang"
            class="border-b border-[var(--color-hairline-light)] bg-[var(--color-paper)]"
        >
            <div class="mx-auto max-w-7xl px-6 pt-16 pb-10 lg:px-10 lg:pt-24">
                <x-kepala-seksi
                    :judul="$localeAktif === 'id' ? 'Dokumentasi Kegiatan' : 'Activity Photo Archive'"
                    :konteks="$localeAktif === 'id' ? 'Arsip foto kegiatan resmi yang dapat disaring berdasarkan album.' : 'Official activity photo archive filterable by album.'"
                    tema="terang"
                    tata-letak="sejajar"
                />

                {{-- Filter Album Underline Tabs (Tanpa Badge/Pill) --}}
                <div class="border-b border-[var(--color-hairline-light)]">
                    <nav aria-label="{{ $localeAktif === 'en' ? 'Gallery Album Filter' : 'Filter Album Galeri' }}" class="flex flex-wrap gap-6 sm:gap-8">
                        <a
                            href="{{ route("{$localeAktif}.galeri") }}"
                            data-album-tab="semua"
                            class="-mb-px border-b-2 pb-3 font-mono text-xs tracking-[0.08em] uppercase transition-colors {{ $albumTerpilih === null ? 'border-[var(--color-midnight-blue)] font-semibold text-[var(--color-midnight-blue)]' : 'border-transparent text-[var(--color-ink-muted)] hover:text-[var(--color-deep-navy)]' }}"
                        >
                            {{ __('publik.galeri.semua_album') }}
                        </a>
                        @foreach ($daftarAlbum as $album)
                            <a
                                href="{{ route("{$localeAktif}.galeri", ['album' => $album]) }}"
                                data-album-tab="{{ $album }}"
                                class="-mb-px border-b-2 pb-3 font-mono text-xs tracking-[0.08em] uppercase transition-colors {{ $albumTerpilih === $album ? 'border-[var(--color-midnight-blue)] font-semibold text-[var(--color-midnight-blue)]' : 'border-transparent text-[var(--color-ink-muted)] hover:text-[var(--color-deep-navy)]' }}"
                            >
                                {{ \App\Support\DataOrganisasi::labelKategoriGaleri($album, $localeAktif) }}
                            </a>
                        @endforeach
                    </nav>
                </div>
            </div>
        </section>

        {{-- Seksi 2: Koleksi Foto --}}
        <section
            id="koleksi-foto"
            data-scrollspy-id="koleksi-foto"
            data-tema="terang"
            class="bg-[var(--color-paper)]"
        >
            <div data-reveal-konten class="mx-auto max-w-7xl px-6 py-12 lg:px-10 lg:pb-24">
                @if ($daftarGaleri->isEmpty())
                    <div class="border border-[var(--color-hairline-light)] bg-[var(--color-surface)] p-8">
                        <p class="text-sm text-[var(--color-ink-muted)]">{{ __('publik.galeri.belum_ada') }}</p>
                    </div>
                @else
                    <div class="grid gap-px border border-[var(--color-hairline-light)] bg-[var(--color-hairline-light)] sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($daftarGaleri as $index => $foto)
                            @php
                                $gambarUrl = $media->url($foto->gambar_path);
                            @endphp
                            <button
                                type="button"
                                @click="buka({{ $index }})"
                                data-galeri-item="{{ $index }}"
                                class="group flex flex-col bg-[var(--color-surface)] p-5 text-left transition-colors hover:bg-[var(--color-paper)]"
                            >
                                <div class="w-full overflow-hidden">
                                    @if ($gambarUrl)
                                        <img
                                            src="{{ $gambarUrl }}"
                                            alt="{{ $foto->teksBilingual('judul', $localeAktif) }}"
                                            loading="lazy"
                                            class="aspect-[4/3] w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                                        >
                                    @else
                                        <x-placeholder-visual
                                            rasio="4/3"
                                            :label="strtoupper(\App\Support\DataOrganisasi::labelKategoriGaleri($foto->nama_album, $localeAktif))"
                                            tema="terang"
                                        />
                                    @endif
                                </div>

                                <div data-reveal-konten class="mt-4 w-full">
                                    <p class="font-mono text-[10px] tracking-[0.08em] uppercase text-[var(--color-muted-gold)]">
                                        {{ \App\Support\DataOrganisasi::labelKategoriGaleri($foto->nama_album, $localeAktif) }} &middot; {{ $foto->tanggal_kegiatan?->format('d M Y') }}
                                    </p>
                                    <h3 class="mt-1.5 font-display text-xl font-semibold text-[var(--color-deep-navy)]">
                                        {{ $foto->teksBilingual('judul', $localeAktif) }}
                                    </h3>
                                </div>
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        {{-- Modal Lightbox Alpine.js --}}
        <div
            x-show="terbuka"
            x-cloak
            x-transition.opacity
            @click.self="tutup()"
            data-lightbox-modal
            role="dialog"
            aria-modal="true"
            class="fixed inset-0 z-50 flex items-center justify-center bg-[var(--color-midnight-blue)]/92 p-4 sm:p-8"
        >
            <div class="relative w-full max-w-4xl border border-[var(--color-hairline-dark)] bg-[var(--color-midnight-blue)] p-5 text-[var(--color-paper-on-dark)] sm:p-6">
                <div class="mb-4 flex items-center justify-between gap-4 border-b border-[var(--color-hairline-dark)] pb-3 font-mono text-xs">
                    <span class="text-[var(--color-golden-yellow)]" x-text="fotoAktif ? (fotoAktif.album + ' · ' + fotoAktif.tanggal) : ''"></span>
                    <button
                        type="button"
                        @click="tutup()"
                        data-lightbox-tutup
                        class="border border-[var(--color-hairline-dark)] px-3 py-1.5 uppercase text-[var(--color-paper-on-dark)] hover:border-[var(--color-golden-yellow)] hover:text-[var(--color-golden-yellow)]"
                    >
                        {{ __('publik.galeri.tutup_lightbox') }} (ESC)
                    </button>
                </div>

                <div class="overflow-hidden border border-[var(--color-hairline-dark)] bg-[#1E2046]">
                    <template x-if="fotoAktif && fotoAktif.gambar_url">
                        <img :src="fotoAktif.gambar_url" :alt="fotoAktif.judul" class="max-h-[60vh] w-full object-contain">
                    </template>
                    <template x-if="fotoAktif && !fotoAktif.gambar_url">
                        <div class="flex aspect-video w-full flex-col items-center justify-center p-6 text-center sm:p-8">
                            <span class="font-mono text-xs tracking-[0.12em] uppercase text-[var(--color-golden-yellow)]" x-text="fotoAktif.album"></span>
                            <span class="mt-2 font-display text-2xl text-[var(--color-paper-on-dark)] sm:text-3xl" x-text="fotoAktif.judul"></span>
                        </div>
                    </template>
                </div>

                <div class="mt-5 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <h3 class="font-display text-xl font-semibold text-[var(--color-paper-on-dark)] sm:text-2xl" x-text="fotoAktif ? fotoAktif.judul : ''"></h3>
                        <p class="mt-1 text-sm text-[var(--color-muted-on-dark)]" x-text="fotoAktif ? fotoAktif.keterangan : ''"></p>
                    </div>

                    <div class="flex items-center gap-3 font-mono text-xs">
                        <button
                            type="button"
                            @click="sebelumnya()"
                            data-lightbox-prev
                            class="border border-[var(--color-hairline-dark)] px-4 py-2 hover:border-[var(--color-golden-yellow)] hover:text-[var(--color-golden-yellow)]"
                        >
                            &larr; {{ __('publik.galeri.foto_sebelumnya') }}
                        </button>
                        <button
                            type="button"
                            @click="berikutnya()"
                            data-lightbox-next
                            class="border border-[var(--color-hairline-dark)] px-4 py-2 hover:border-[var(--color-golden-yellow)] hover:text-[var(--color-golden-yellow)]"
                        >
                            {{ __('publik.galeri.foto_berikutnya') }} &rarr;
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-tata-letak::publik>
