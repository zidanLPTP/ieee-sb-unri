@php
    $seksiScrollspy = [
        ['id' => 'hero', 'label' => __('publik.scrollspy.seksi.hero')],
        ['id' => 'tentang', 'label' => __('publik.scrollspy.seksi.tentang')],
        ['id' => 'visi-misi', 'label' => __('publik.scrollspy.seksi.visi_misi')],
        ['id' => 'departemen', 'label' => __('publik.scrollspy.seksi.departemen')],
        ['id' => 'acara', 'label' => __('publik.scrollspy.seksi.acara')],
    ];
    $localeAktif = app()->getLocale();
@endphp

<x-tata-letak::publik
    :judul="__('publik.nama_organisasi') . ' — ' . __('publik.navigasi.beranda')"
    :deskripsi="__('publik.slogan')"
    :seksi-scrollspy="$seksiScrollspy"
>
    {{-- Seksi 01: Hero Banner (Deep Navy / Gelap) --}}
    <section
        id="hero"
        data-scrollspy-id="hero"
        data-tema="gelap"
        class="border-b border-[var(--color-hairline-dark)] bg-[var(--color-midnight-blue)] text-[var(--color-paper-on-dark)]"
    >
        <div class="mx-auto max-w-7xl px-5 py-20 sm:px-8 lg:py-28 xl:pr-56">
            <div class="grid items-center gap-12 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <p class="mb-6 font-mono text-xs tracking-[0.12em] uppercase text-[var(--color-golden-yellow)]">
                        01 / {{ __('publik.afiliasi') }}
                    </p>
                    <h1 class="judul-hero text-[var(--color-paper-on-dark)]">
                        {{ __('publik.slogan') }}
                    </h1>
                    <p class="mt-6 max-w-[65ch] text-base leading-relaxed text-[var(--color-muted-on-dark)]">
                        {{ $localeAktif === 'id'
                            ? 'Pusat kegiatan ilmiah, pengembangan kompetensi rekayasa, dan kolaborasi mahasiswa Universitas Riau di bawah naungan IEEE Indonesia Section.'
                            : 'A student-led hub for technical workshops, engineering research, and industry collaboration at Universitas Riau under the IEEE Indonesia Section.' }}
                    </p>

                    <div class="mt-10 flex flex-wrap items-center gap-5">
                        <a
                            href="{{ route("{$localeAktif}.pendaftaran") }}"
                            class="inline-flex items-center border border-[var(--color-golden-yellow)] bg-[var(--color-golden-yellow)] px-6 py-3 font-mono text-xs font-semibold tracking-[0.08em] uppercase text-[var(--color-midnight-blue)] transition-colors hover:bg-[var(--color-mustard-gold)]"
                        >
                            {{ __('publik.aksi.gabung_ieee') }}
                        </a>
                        <a
                            href="{{ route("{$localeAktif}.acara.indeks") }}"
                            class="tautan-editorial font-mono text-xs tracking-[0.08em] uppercase text-[var(--color-paper-on-dark)] hover:text-[var(--color-golden-yellow)]"
                        >
                            {{ __('publik.aksi.lihat_acara') }}
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <x-placeholder-visual
                        rasio="4/3"
                        label="HERO IEEE SB UNRI"
                        tema="gelap"
                    />
                </div>
            </div>
        </div>
    </section>

    {{-- Seksi 02: Cuplikan Tentang Kami (Clean Editorial / Terang) --}}
    <section
        id="tentang"
        data-scrollspy-id="tentang"
        data-tema="terang"
        class="seksi-reveal border-b border-[var(--color-hairline-light)] bg-[var(--color-paper)]"
    >
        <div class="mx-auto max-w-7xl px-5 py-20 sm:px-8 lg:py-24 xl:pr-56">
            <x-kepala-seksi
                nomor="02"
                :label="__('publik.scrollspy.seksi.tentang')"
                :judul="$localeAktif === 'id' ? 'Wadah Kolaborasi Teknik di Pekanbaru' : 'Engineering Collaboration Hub in Pekanbaru'"
                tema="terang"
            />

            <div class="grid items-start gap-12 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <x-placeholder-visual
                        rasio="3/4"
                        label="SEKRETARIAT FAKULTAS TEKNIK"
                        tema="terang"
                    />
                </div>
                <div class="lg:col-span-7">
                    <p class="max-w-[65ch] text-base leading-relaxed text-[var(--color-ink)]">
                        {{ $localeAktif === 'id'
                            ? 'IEEE Student Branch Universitas Riau menghubungkan mahasiswa lintas jurusan teknik untuk belajar langsung dari praktisi, mengerjakan proyek riset terapan, dan membangun jejaring profesional sejak masa kuliah.'
                            : 'IEEE Student Branch Universitas Riau connects engineering students across disciplines to learn from practitioners, build applied research projects, and grow professional networks during university.' }}
                    </p>
                    <div class="mt-8 border-t border-[var(--color-hairline-light)] pt-6">
                        <a
                            href="{{ route("{$localeAktif}.tentang") }}"
                            class="tautan-editorial font-mono text-xs tracking-[0.08em] uppercase text-[var(--color-deep-navy)]"
                        >
                            {{ __('publik.aksi.pelajari_tentang') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Seksi 03: Visi & Pilar Utama (Deep Navy / Gelap) --}}
    <section
        id="visi-misi"
        data-scrollspy-id="visi-misi"
        data-tema="gelap"
        class="seksi-reveal border-b border-[var(--color-hairline-dark)] bg-[var(--color-deep-navy)] text-[var(--color-paper-on-dark)]"
    >
        <div class="mx-auto max-w-7xl px-5 py-20 sm:px-8 lg:py-24 xl:pr-56">
            <x-kepala-seksi
                nomor="03"
                :label="__('publik.scrollspy.seksi.visi_misi')"
                :judul="$localeAktif === 'id' ? 'Arah Gerak & Lima Pilar Utama' : 'Direction & Five Core Pillars'"
                tema="gelap"
            />

            <div class="grid gap-10 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <p class="font-mono text-xs tracking-[0.1em] uppercase text-[var(--color-golden-yellow)]">
                        {{ $localeAktif === 'id' ? 'Visi Organisasi' : 'Branch Vision' }}
                    </p>
                    <p class="mt-4 font-display text-2xl leading-snug text-[var(--color-paper-on-dark)]">
                        {{ $localeAktif === 'id'
                            ? 'Memperkuat IEEE SB UNRI sebagai organisasi yang profesional, inklusif, dan memberi dampak nyata.'
                            : 'To strengthen IEEE SB UNRI as a professional, inclusive, and impactful organization.' }}
                    </p>
                </div>

                <div class="divide-y divide-[var(--color-hairline-dark)] border-t border-[var(--color-hairline-dark)] lg:col-span-8">
                    @foreach ([
                        ['01', 'Skill Development', 'Pengembangan Kompetensi'],
                        ['02', 'Sustainability', 'Keberlanjutan'],
                        ['03', 'Organizational Excellence', 'Tata Kelola Unggul'],
                        ['04', 'Member Engagement', 'Keterlibatan Anggota'],
                        ['05', 'Strategic Collaboration', 'Kolaborasi Strategis'],
                    ] as $pilar)
                        <div class="flex items-baseline justify-between gap-4 py-4">
                            <span class="font-mono text-xs text-[var(--color-golden-yellow)]">{{ $pilar[0] }}</span>
                            <span class="flex-1 text-base font-medium text-[var(--color-paper-on-dark)]">
                                {{ $localeAktif === 'id' ? $pilar[2] : $pilar[1] }}
                            </span>
                            <span class="font-mono text-[11px] uppercase text-[var(--color-muted-on-dark)]">
                                {{ $localeAktif === 'id' ? $pilar[1] : $pilar[2] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Seksi 04: Departemen (Clean Editorial / Terang) --}}
    <section
        id="departemen"
        data-scrollspy-id="departemen"
        data-tema="terang"
        class="seksi-reveal border-b border-[var(--color-hairline-light)] bg-[var(--color-surface)]"
    >
        <div class="mx-auto max-w-7xl px-5 py-20 sm:px-8 lg:py-24 xl:pr-56">
            <x-kepala-seksi
                nomor="04"
                :label="__('publik.scrollspy.seksi.departemen')"
                :judul="$localeAktif === 'id' ? 'Enam Departemen Penggerak' : 'Six Core Departments'"
                tema="terang"
            />

            <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($daftarDepartemen as $index => $departemen)
                    <article class="border-t border-[var(--color-hairline-light)] pt-5">
                        <p class="mb-2 font-mono text-xs tracking-[0.08em] text-[var(--color-muted-gold)]">
                            {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                        </p>
                        <h3 class="subjudul-editorial text-[var(--color-deep-navy)]">
                            {{ $departemen->teksBilingual('nama', $localeAktif) }}
                        </h3>
                        <p class="mt-3 text-sm leading-relaxed text-[var(--color-ink-muted)]">
                            {{ $departemen->teksBilingual('deskripsi', $localeAktif) }}
                        </p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Seksi 05: Cuplikan Kalender Acara (Clean Editorial / Paper) --}}
    <section
        id="acara"
        data-scrollspy-id="acara"
        data-tema="terang"
        class="seksi-reveal bg-[var(--color-paper)]"
    >
        <div class="mx-auto max-w-7xl px-5 py-20 sm:px-8 lg:py-24 xl:pr-56">
            <x-kepala-seksi
                nomor="05"
                :label="__('publik.scrollspy.seksi.acara')"
                :judul="$localeAktif === 'id' ? 'Agenda Kegiatan Mendatang' : 'Upcoming Branch Activities'"
                tema="terang"
            />

            <div class="grid gap-10 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <div class="divide-y divide-[var(--color-hairline-light)] border-y border-[var(--color-hairline-light)]">
                        @foreach ($daftarAcara as $acara)
                            <article class="flex flex-col gap-2 py-5 sm:flex-row sm:items-baseline sm:justify-between">
                                <div>
                                    <p class="font-mono text-[11px] tracking-[0.08em] uppercase text-[var(--color-muted-gold)]">
                                        {{ strtoupper($acara->kategori) }} &middot; {{ strtoupper($acara->tipe_lokasi) }}
                                    </p>
                                    <h3 class="mt-1 font-display text-2xl text-[var(--color-deep-navy)]">
                                        {{ $acara->teksBilingual('judul', $localeAktif) }}
                                    </h3>
                                </div>
                                <span class="font-mono text-xs text-[var(--color-ink-muted)]">
                                    {{ $acara->waktu_mulai?->format('d M Y') }}
                                </span>
                            </article>
                        @endforeach
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <x-placeholder-visual
                        rasio="4/3"
                        label="KALENDER ACARA INTERAKTIF"
                        tema="terang"
                    />
                </div>
            </div>
        </div>
    </section>
</x-tata-letak::publik>
