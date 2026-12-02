@php
    $localeAktif = app()->getLocale();
    $seksiScrollspy = [
        ['id' => 'acara-mendatang', 'label' => __('publik.acara.mendatang')],
        ['id' => 'kalender-acara', 'label' => __('publik.scrollspy.seksi.acara')],
        ['id' => 'arsip-acara', 'label' => __('publik.acara.arsip')],
    ];
@endphp

<x-tata-letak::publik
    :judul="__('publik.navigasi.acara') . ' | ' . __('publik.singkatan')"
    :seksi-scrollspy="$seksiScrollspy"
>
    {{-- Seksi 01: Daftar Acara Mendatang & Filter Kategori --}}
    <section
        id="acara-mendatang"
        data-scrollspy-id="acara-mendatang"
        data-tema="terang"
        class="border-b border-[var(--color-hairline-light)] bg-[var(--color-paper)]"
    >
        <div class="mx-auto max-w-7xl px-6 py-20 lg:px-10 lg:py-24">
            <x-kepala-seksi
                :judul="__('publik.acara.mendatang')"
                :konteks="$localeAktif === 'id' ? 'Lokakarya teknis, seminar, dan kompetisi yang sedang atau akan berlangsung.' : 'Upcoming technical workshops, seminars, and student competitions.'"
                tema="terang"
                tata-letak="sejajar"
            />

            {{-- Filter Kategori Underline Tabs (Tanpa Badge/Pill) --}}
            <div class="mb-12 border-b border-[var(--color-hairline-light)]">
                <nav aria-label="Filter Kategori Acara" class="flex flex-wrap gap-8">
                    <a
                        href="{{ route("{$localeAktif}.acara.indeks") }}"
                        class="-mb-px border-b-2 pb-3 font-mono text-xs tracking-[0.08em] uppercase transition-colors {{ $kategoriTerpilih === null ? 'border-[var(--color-midnight-blue)] font-semibold text-[var(--color-midnight-blue)]' : 'border-transparent text-[var(--color-ink-muted)] hover:text-[var(--color-deep-navy)]' }}"
                    >
                        {{ __('publik.acara.semua_kategori') }}
                    </a>
                    @foreach ($daftarKategori as $kategori)
                        <a
                            href="{{ route("{$localeAktif}.acara.indeks", ['kategori' => $kategori]) }}"
                            class="-mb-px border-b-2 pb-3 font-mono text-xs tracking-[0.08em] uppercase transition-colors {{ $kategoriTerpilih === $kategori ? 'border-[var(--color-midnight-blue)] font-semibold text-[var(--color-midnight-blue)]' : 'border-transparent text-[var(--color-ink-muted)] hover:text-[var(--color-deep-navy)]' }}"
                        >
                            {{ \App\Support\DataOrganisasi::labelKategoriAcara($kategori, $localeAktif) }}
                        </a>
                    @endforeach
                </nav>
            </div>

            @if ($acaraMendatang->isEmpty())
                <div class="border border-[var(--color-hairline-light)] bg-[var(--color-surface)] p-8">
                    <p class="text-sm text-[var(--color-ink-muted)]">{{ __('publik.acara.belum_ada') }}</p>
                </div>
            @else
                <div class="grid gap-10 md:grid-cols-2">
                    @foreach ($acaraMendatang as $acara)
                        @php
                            $posterUrl = $media->url($acara->poster_path);
                        @endphp
                        <article class="group flex flex-col justify-between border border-[var(--color-hairline-light)] bg-[var(--color-surface)] p-6">
                            <div>
                                <div class="overflow-hidden">
                                    @if ($posterUrl)
                                        <img
                                            src="{{ $posterUrl }}"
                                            alt="{{ $acara->teksBilingual('judul', $localeAktif) }}"
                                            loading="lazy"
                                            class="aspect-video w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                                        >
                                    @else
                                        <x-placeholder-visual
                                            rasio="16/9"
                                            :label="strtoupper($acara->kategori)"
                                            tema="terang"
                                        />
                                    @endif
                                </div>

                                <div class="mt-5 flex items-center justify-between gap-4 font-mono text-[11px] tracking-[0.08em] uppercase">
                                    <span class="text-[var(--color-muted-gold)]">
                                        {{ strtoupper($acara->kategori) }} &middot; {{ strtoupper($acara->tipe_lokasi) }}
                                    </span>
                                    <span class="text-[var(--color-ink-muted)]">
                                        {{ $acara->waktu_mulai?->format('d M Y') }}
                                    </span>
                                </div>

                                <h3 class="mt-2 font-display text-3xl leading-tight text-[var(--color-deep-navy)]">
                                    <a
                                        href="{{ route("{$localeAktif}.acara.detail", ['slug' => $acara->slug]) }}"
                                        class="tautan-editorial hover:text-[var(--color-steel-blue)]"
                                    >
                                        {{ $acara->teksBilingual('judul', $localeAktif) }}
                                    </a>
                                </h3>

                                <p class="mt-3 text-sm leading-relaxed text-[var(--color-ink-muted)]">
                                    {{ $acara->teksBilingual('deskripsi', $localeAktif) }}
                                </p>
                            </div>

                            <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-[var(--color-hairline-light)] pt-4">
                                <a
                                    href="{{ route("{$localeAktif}.acara.detail", ['slug' => $acara->slug]) }}"
                                    class="tautan-editorial font-mono text-xs tracking-[0.08em] uppercase text-[var(--color-deep-navy)]"
                                >
                                    {{ __('publik.aksi.lihat_detail_acara') }}
                                </a>
                                @if ($acara->tautan_pendaftaran)
                                    <a
                                        href="{{ $acara->tautan_pendaftaran }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="tautan-editorial font-mono text-xs tracking-[0.08em] uppercase text-[var(--color-steel-blue)]"
                                    >
                                        {{ __('publik.aksi.daftar_eksternal') }}
                                    </a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Seksi 02: Kalender Acara Interaktif --}}
    <section
        id="kalender-acara"
        data-scrollspy-id="kalender-acara"
        data-tema="terang"
        class="border-b border-[var(--color-hairline-light)] bg-[var(--color-surface)]"
    >
        <div data-reveal-konten class="mx-auto max-w-7xl px-6 py-20 lg:px-10 lg:py-24">
            <x-kepala-seksi
                :judul="$localeAktif === 'id' ? 'Kalender Kegiatan' : 'Activity Calendar'"
                :konteks="$localeAktif === 'id' ? 'Telusuri jadwal acara berdasarkan tanggal pelaksanaan.' : 'Browse scheduled branch events by date.'"
                tema="terang"
                tata-letak="tumpuk"
            />
            <x-kalender-acara :kalender-acara="$kalenderAcara" />
        </div>
    </section>

    {{-- Seksi 03: Arsip Acara --}}
    <section
        id="arsip-acara"
        data-scrollspy-id="arsip-acara"
        data-tema="terang"
        class="bg-[var(--color-paper)]"
    >
        <div data-reveal-konten class="mx-auto max-w-7xl px-6 py-20 lg:px-10 lg:py-24">
            <x-kepala-seksi
                :judul="__('publik.acara.arsip')"
                :konteks="$localeAktif === 'id' ? 'Rekam jejak kegiatan yang telah terselenggara.' : 'Archive of completed branch activities.'"
                tema="terang"
                tata-letak="tumpuk"
            />

            @if ($acaraArsip->isEmpty())
                <p class="text-sm text-[var(--color-ink-muted)]">{{ __('publik.acara.belum_ada') }}</p>
            @else
                <div class="divide-y divide-[var(--color-hairline-light)] border-y border-[var(--color-hairline-light)]">
                    @foreach ($acaraArsip as $acara)
                        <article class="flex flex-col gap-3 py-5 sm:flex-row sm:items-baseline sm:justify-between">
                            <div>
                                <p class="font-mono text-[11px] tracking-[0.08em] uppercase text-[var(--color-muted-gold)]">
                                    {{ strtoupper($acara->kategori) }} &middot; {{ strtoupper($acara->tipe_lokasi) }}
                                </p>
                                <h3 class="mt-1 font-display text-2xl text-[var(--color-deep-navy)]">
                                    <a
                                        href="{{ route("{$localeAktif}.acara.detail", ['slug' => $acara->slug]) }}"
                                        class="tautan-editorial hover:text-[var(--color-steel-blue)]"
                                    >
                                        {{ $acara->teksBilingual('judul', $localeAktif) }}
                                    </a>
                                </h3>
                            </div>
                            <span class="font-mono text-xs text-[var(--color-ink-muted)]">
                                {{ $acara->waktu_mulai?->format('d M Y') }}
                            </span>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-tata-letak::publik>
