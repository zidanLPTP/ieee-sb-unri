@php
    $localeAktif = app()->getLocale();
    $seksiScrollspy = [
        ['id' => 'berita-utama', 'label' => __('publik.scrollspy.berita.utama')],
        ['id' => 'daftar-artikel', 'label' => __('publik.scrollspy.berita.daftar')],
    ];
@endphp

<x-tata-letak::publik
    :judul="__('publik.navigasi.berita') . ' | ' . __('publik.singkatan')"
    :seksi-scrollspy="$seksiScrollspy"
>
    <section
        id="berita-utama"
        data-scrollspy-id="berita-utama"
        data-tema="terang"
        class="border-b border-[var(--color-hairline-light)] bg-[var(--color-paper)]"
    >
        <div class="mx-auto max-w-7xl px-6 py-16 lg:px-10 lg:py-24">
            <x-kepala-seksi
                :judul="$localeAktif === 'id' ? 'Publikasi & Liputan Kegiatan' : 'News & Activity Reports'"
                :konteks="$localeAktif === 'id' ? 'Catatan resmi seputar program kerja, riset, dan kolaborasi mahasiswa.' : 'Official stories covering student programs, research, and collaborations.'"
                tema="terang"
                tata-letak="sejajar"
            />

            @if ($daftarBerita->isEmpty())
                <div class="border border-[var(--color-hairline-light)] bg-[var(--color-surface)] p-8">
                    <p class="text-sm text-[var(--color-ink-muted)]">{{ __('publik.berita.belum_ada') }}</p>
                </div>
            @elseif ($daftarBerita->onFirstPage())
                @php
                    $utama = $daftarBerita->first();
                    $gambarUtama = $media->url($utama->gambar_path);
                @endphp
                <article class="grid items-center gap-8 border border-[var(--color-hairline-light)] bg-[var(--color-surface)] p-5 sm:p-8 lg:grid-cols-12">
                    <div class="lg:col-span-7">
                        @if ($gambarUtama)
                            <img
                                src="{{ $gambarUtama }}"
                                alt="{{ $utama->teksBilingual('judul', $localeAktif) }}"
                                class="aspect-video w-full border border-[var(--color-hairline-light)] object-cover"
                            >
                        @else
                            <x-placeholder-visual
                                rasio="16/9"
                                :label="__('publik.berita.berita_utama')"
                                tema="terang"
                            />
                        @endif
                    </div>

                    <div class="lg:col-span-5">
                        <p class="font-mono text-xs text-[var(--color-muted-gold)]">
                            {{ $utama->diterbitkan_pada?->format('d M Y') }} &middot; {{ $utama->penulis }}
                        </p>
                        <h2 class="mt-3 font-display text-2xl font-semibold leading-tight text-[var(--color-deep-navy)] sm:text-3xl">
                            <a
                                href="{{ route("{$localeAktif}.berita.detail", ['slug' => $utama->slug]) }}"
                                class="tautan-editorial hover:text-[var(--color-steel-blue)]"
                            >
                                {{ $utama->teksBilingual('judul', $localeAktif) }}
                            </a>
                        </h2>
                        <p class="mt-4 text-sm leading-relaxed text-[var(--color-ink-muted)]">
                            {{ $utama->teksBilingual('ringkasan', $localeAktif) }}
                        </p>
                        <div class="mt-6">
                            <a
                                href="{{ route("{$localeAktif}.berita.detail", ['slug' => $utama->slug]) }}"
                                class="tautan-editorial font-mono text-xs tracking-[0.08em] uppercase text-[var(--color-deep-navy)]"
                            >
                                {{ __('publik.aksi.selengkapnya') }}
                            </a>
                        </div>
                    </div>
                </article>
            @endif
        </div>
    </section>

    @if ($daftarBerita->isNotEmpty())
        @php
            $sisaBerita = $daftarBerita->onFirstPage() ? $daftarBerita->slice(1) : $daftarBerita;
        @endphp
        <section
            id="daftar-artikel"
            data-scrollspy-id="daftar-artikel"
            data-tema="terang"
            data-reveal
            class="bg-[var(--color-surface)]"
        >
            <div class="mx-auto max-w-7xl px-6 py-16 lg:px-10 lg:py-24">
                <div class="grid gap-px border border-[var(--color-hairline-light)] bg-[var(--color-hairline-light)] md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($sisaBerita as $artikel)
                        @php
                            $gambarUrl = $media->url($artikel->gambar_path);
                        @endphp
                        <article class="group flex flex-col justify-between bg-[var(--color-surface)] p-5 sm:p-6">
                            <div>
                                <div class="mb-4 overflow-hidden">
                                    @if ($gambarUrl)
                                        <img
                                            src="{{ $gambarUrl }}"
                                            alt="{{ $artikel->teksBilingual('judul', $localeAktif) }}"
                                            loading="lazy"
                                            class="aspect-video w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                                        >
                                    @else
                                        <x-placeholder-visual
                                            rasio="16/9"
                                            label="BERITA IEEE SB UNRI"
                                            tema="terang"
                                        />
                                    @endif
                                </div>
                                <p class="font-mono text-[11px] text-[var(--color-muted-gold)]">
                                    {{ $artikel->diterbitkan_pada?->format('d M Y') }} &middot; {{ $artikel->penulis }}
                                </p>
                                <h3 class="mt-2 font-display text-xl font-semibold leading-snug text-[var(--color-deep-navy)] sm:text-2xl">
                                    <a
                                        href="{{ route("{$localeAktif}.berita.detail", ['slug' => $artikel->slug]) }}"
                                        class="tautan-editorial hover:text-[var(--color-steel-blue)]"
                                    >
                                        {{ $artikel->teksBilingual('judul', $localeAktif) }}
                                    </a>
                                </h3>
                                <p class="mt-2.5 text-sm leading-relaxed text-[var(--color-ink-muted)]">
                                    {{ $artikel->teksBilingual('ringkasan', $localeAktif) }}
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($daftarBerita->hasPages())
                    <nav aria-label="Paginasi Berita" class="mt-12 flex items-center justify-between border-t border-[var(--color-hairline-light)] pt-6 font-mono text-xs">
                        @if ($daftarBerita->onFirstPage())
                            <span class="text-[var(--color-ink-muted)]/50">{{ __('publik.berita.halaman_sebelumnya') }}</span>
                        @else
                            <a href="{{ $daftarBerita->previousPageUrl() }}" class="tautan-editorial text-[var(--color-deep-navy)]">
                                &larr; {{ __('publik.berita.halaman_sebelumnya') }}
                            </a>
                        @endif

                        <span class="text-[var(--color-ink-muted)]">
                            {{ str_pad((string) $daftarBerita->currentPage(), 2, '0', STR_PAD_LEFT) }} / {{ str_pad((string) $daftarBerita->lastPage(), 2, '0', STR_PAD_LEFT) }}
                        </span>

                        @if ($daftarBerita->hasMorePages())
                            <a href="{{ $daftarBerita->nextPageUrl() }}" class="tautan-editorial text-[var(--color-deep-navy)]">
                                {{ __('publik.berita.halaman_berikutnya') }} &rarr;
                            </a>
                        @else
                            <span class="text-[var(--color-ink-muted)]/50">{{ __('publik.berita.halaman_berikutnya') }}</span>
                        @endif
                    </nav>
                @endif
            </div>
        </section>
    @endif
</x-tata-letak::publik>
