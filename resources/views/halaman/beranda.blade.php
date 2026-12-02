@php
    $seksiScrollspy = [
        ['id' => 'hero', 'label' => __('publik.scrollspy.seksi.hero')],
        ['id' => 'tentang', 'label' => __('publik.scrollspy.seksi.tentang')],
        ['id' => 'visi-misi', 'label' => __('publik.scrollspy.seksi.visi_misi')],
        ['id' => 'departemen', 'label' => __('publik.scrollspy.seksi.departemen')],
        ['id' => 'mitra', 'label' => __('publik.scrollspy.seksi.mitra')],
        ['id' => 'instagram', 'label' => __('publik.scrollspy.seksi.instagram')],
        ['id' => 'berita', 'label' => __('publik.scrollspy.seksi.berita')],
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

                    <div class="mt-10 flex flex-wrap items-center gap-6">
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
                    <p class="mt-4 max-w-[65ch] text-sm leading-relaxed text-[var(--color-ink-muted)]">
                        {{ __('publik.kaki.sekretariat_alamat') }}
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

    {{-- Seksi 03: Visi, Misi & Pilar Utama (Deep Navy / Gelap) --}}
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
                :judul="$localeAktif === 'id' ? 'Visi, Misi & Lima Pilar Utama' : 'Vision, Missions & Five Core Pillars'"
                tema="gelap"
            />

            <div class="grid gap-12 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <p class="font-mono text-xs tracking-[0.1em] uppercase text-[var(--color-golden-yellow)]">
                        {{ $localeAktif === 'id' ? 'Visi Organisasi' : 'Branch Vision' }}
                    </p>
                    <p class="mt-4 font-display text-3xl leading-snug text-[var(--color-paper-on-dark)]">
                        {{ $visi }}
                    </p>

                    <p class="mt-10 font-mono text-xs tracking-[0.1em] uppercase text-[var(--color-golden-yellow)]">
                        {{ $localeAktif === 'id' ? 'Lima Misi Kami' : 'Our Five Missions' }}
                    </p>
                    <ol class="mt-4 divide-y divide-[var(--color-hairline-dark)] border-t border-[var(--color-hairline-dark)]">
                        @foreach ($daftarMisi as $misi)
                            <li class="flex gap-4 py-3.5 text-sm leading-relaxed text-[var(--color-paper-on-dark)]/90">
                                <span class="font-mono text-xs text-[var(--color-golden-yellow)]">{{ $misi['nomor'] }}</span>
                                <span>{{ $misi['teks'] }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>

                <div class="lg:col-span-7">
                    <p class="mb-4 font-mono text-xs tracking-[0.1em] uppercase text-[var(--color-golden-yellow)]">
                        {{ $localeAktif === 'id' ? 'Pilar Utama (Core Pillars)' : 'Core Pillars' }}
                    </p>
                    <div class="divide-y divide-[var(--color-hairline-dark)] border-y border-[var(--color-hairline-dark)]">
                        @foreach ($daftarPilar as $pilar)
                            <div class="py-5">
                                <div class="flex flex-wrap items-baseline justify-between gap-2">
                                    <div class="flex items-baseline gap-3">
                                        <span class="font-mono text-xs text-[var(--color-golden-yellow)]">{{ $pilar['nomor'] }}</span>
                                        <h3 class="font-display text-2xl text-[var(--color-paper-on-dark)]">
                                            {{ $pilar['judul_utama'] }}
                                        </h3>
                                    </div>
                                    <span class="font-mono text-[11px] uppercase text-[var(--color-muted-on-dark)]">
                                        {{ $pilar['judul_sekunder'] }}
                                    </span>
                                </div>
                                <p class="mt-2 pl-7 text-sm leading-relaxed text-[var(--color-muted-on-dark)]">
                                    {{ $pilar['deskripsi'] }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Seksi 04: Enam Departemen (Clean Editorial / Terang) --}}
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

            <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-3">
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

    {{-- Seksi 05: Mitra Kolaborasi / Partner PT (Clean Editorial / Terang) --}}
    <section
        id="mitra"
        data-scrollspy-id="mitra"
        data-tema="terang"
        class="seksi-reveal border-b border-[var(--color-hairline-light)] bg-[var(--color-paper)]"
    >
        <div class="mx-auto max-w-7xl px-5 py-20 sm:px-8 lg:py-24 xl:pr-56">
            <x-kepala-seksi
                nomor="05"
                :label="__('publik.scrollspy.seksi.mitra')"
                :judul="$localeAktif === 'id' ? 'Mitra Kolaborasi & Industri' : 'Industry & Institutional Partners'"
                tema="terang"
            />

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-5">
                @foreach ($daftarMitra as $mitra)
                    @php
                        $logoUrl = $media->url($mitra->logo_path);
                    @endphp
                    <div class="flex flex-col justify-between border border-[var(--color-hairline-light)] bg-[var(--color-surface)] p-4">
                        @if ($logoUrl)
                            <div class="flex aspect-[4/3] items-center justify-center overflow-hidden bg-[var(--color-paper)] p-3">
                                <img
                                    src="{{ $logoUrl }}"
                                    alt="{{ $mitra->nama }}"
                                    loading="lazy"
                                    class="max-h-full max-w-full object-contain"
                                >
                            </div>
                        @else
                            <x-placeholder-visual
                                rasio="4/3"
                                :label="$mitra->nama"
                                tema="terang"
                            />
                        @endif

                        <div class="mt-4 flex items-center justify-between gap-2 border-t border-[var(--color-hairline-light)] pt-3">
                            <span class="text-xs font-medium text-[var(--color-deep-navy)]">{{ $mitra->nama }}</span>
                            @if ($mitra->tautan_website)
                                <a
                                    href="{{ $mitra->tautan_website }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label="{{ $mitra->nama }}"
                                    class="font-mono text-[10px] uppercase text-[var(--color-muted-gold)] hover:text-[var(--color-deep-navy)]"
                                >
                                    WEB
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Seksi 06: Sorotan Instagram @ieee.sb.unri (Clean Editorial / Terang) --}}
    <section
        id="instagram"
        data-scrollspy-id="instagram"
        data-tema="terang"
        class="seksi-reveal border-b border-[var(--color-hairline-light)] bg-[var(--color-surface)]"
    >
        <div class="mx-auto max-w-7xl px-5 py-20 sm:px-8 lg:py-24 xl:pr-56">
            <x-kepala-seksi
                nomor="06"
                :label="__('publik.scrollspy.seksi.instagram')"
                judul="@ieee.sb.unri"
                tema="terang"
            />

            <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($daftarInstagram as $post)
                    @php
                        $gambarIgUrl = $media->url($post->gambar_path);
                    @endphp
                    <article class="group flex flex-col justify-between border border-[var(--color-hairline-light)] bg-[var(--color-paper)] p-4">
                        <div>
                            <div class="overflow-hidden">
                                @if ($gambarIgUrl)
                                    <img
                                        src="{{ $gambarIgUrl }}"
                                        alt="{{ $post->teksBilingual('caption', $localeAktif) }}"
                                        loading="lazy"
                                        class="aspect-square w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                                    >
                                @else
                                    <x-placeholder-visual
                                        rasio="1/1"
                                        label="INSTAGRAM @IEEE.SB.UNRI"
                                        tema="terang"
                                    />
                                @endif
                            </div>

                            <p class="mt-4 font-mono text-[11px] text-[var(--color-muted-gold)]">
                                {{ $post->tanggal_posting?->format('d M Y') }}
                            </p>
                            <p class="mt-2 text-sm leading-relaxed text-[var(--color-ink)]">
                                {{ $post->teksBilingual('caption', $localeAktif) }}
                            </p>
                        </div>

                        <div class="mt-5 border-t border-[var(--color-hairline-light)] pt-3">
                            <a
                                href="{{ $post->tautan_post }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="tautan-editorial font-mono text-[11px] tracking-[0.08em] uppercase text-[var(--color-deep-navy)]"
                            >
                                {{ __('publik.aksi.buka_instagram') }}
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Seksi 07: Berita Terbaru (Deep Navy / Gelap) --}}
    <section
        id="berita"
        data-scrollspy-id="berita"
        data-tema="gelap"
        class="seksi-reveal border-b border-[var(--color-hairline-dark)] bg-[var(--color-midnight-blue)] text-[var(--color-paper-on-dark)]"
    >
        <div class="mx-auto max-w-7xl px-5 py-20 sm:px-8 lg:py-24 xl:pr-56">
            <x-kepala-seksi
                nomor="07"
                :label="__('publik.scrollspy.seksi.berita')"
                :judul="$localeAktif === 'id' ? 'Berita & Liputan Terbaru' : 'Latest News & Stories'"
                tema="gelap"
            />

            <div class="grid gap-10 lg:grid-cols-12">
                @if ($daftarBerita->isNotEmpty())
                    @php
                        $beritaUtama = $daftarBerita->first();
                        $gambarUtama = $media->url($beritaUtama->gambar_path);
                    @endphp
                    <article class="lg:col-span-6">
                        <div class="overflow-hidden">
                            @if ($gambarUtama)
                                <img
                                    src="{{ $gambarUtama }}"
                                    alt="{{ $beritaUtama->teksBilingual('judul', $localeAktif) }}"
                                    loading="lazy"
                                    class="aspect-video w-full object-cover"
                                >
                            @else
                                <x-placeholder-visual
                                    rasio="16/9"
                                    label="BERITA UTAMA"
                                    tema="gelap"
                                />
                            @endif
                        </div>
                        <p class="mt-5 font-mono text-xs text-[var(--color-golden-yellow)]">
                            {{ $beritaUtama->diterbitkan_pada?->format('d M Y') }} &middot; {{ $beritaUtama->penulis }}
                        </p>
                        <h3 class="mt-2 font-display text-3xl leading-tight text-[var(--color-paper-on-dark)]">
                            <a
                                href="{{ route("{$localeAktif}.berita.detail", ['slug' => $beritaUtama->slug]) }}"
                                class="tautan-editorial hover:text-[var(--color-golden-yellow)]"
                            >
                                {{ $beritaUtama->teksBilingual('judul', $localeAktif) }}
                            </a>
                        </h3>
                        <p class="mt-3 text-sm leading-relaxed text-[var(--color-muted-on-dark)]">
                            {{ $beritaUtama->teksBilingual('ringkasan', $localeAktif) }}
                        </p>
                    </article>

                    <div class="flex flex-col justify-between divide-y divide-[var(--color-hairline-dark)] border-t border-[var(--color-hairline-dark)] lg:col-span-6">
                        @foreach ($daftarBerita->slice(1) as $artikel)
                            <article class="py-5">
                                <p class="font-mono text-[11px] text-[var(--color-golden-yellow)]">
                                    {{ $artikel->diterbitkan_pada?->format('d M Y') }} &middot; {{ $artikel->penulis }}
                                </p>
                                <h3 class="mt-1.5 font-display text-2xl text-[var(--color-paper-on-dark)]">
                                    <a
                                        href="{{ route("{$localeAktif}.berita.detail", ['slug' => $artikel->slug]) }}"
                                        class="tautan-editorial hover:text-[var(--color-golden-yellow)]"
                                    >
                                        {{ $artikel->teksBilingual('judul', $localeAktif) }}
                                    </a>
                                </h3>
                                <p class="mt-2 text-sm leading-relaxed text-[var(--color-muted-on-dark)]">
                                    {{ $artikel->teksBilingual('ringkasan', $localeAktif) }}
                                </p>
                            </article>
                        @endforeach

                        <div class="pt-6">
                            <a
                                href="{{ route("{$localeAktif}.berita.indeks") }}"
                                class="tautan-editorial font-mono text-xs tracking-[0.08em] uppercase text-[var(--color-golden-yellow)]"
                            >
                                {{ __('publik.aksi.lihat_semua_berita') }}
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Seksi 08: Kalender Acara Mendatang Interaktif (Clean Editorial / Terang) --}}
    <section
        id="acara"
        data-scrollspy-id="acara"
        data-tema="terang"
        class="seksi-reveal bg-[var(--color-paper)]"
    >
        <div class="mx-auto max-w-7xl px-5 py-20 sm:px-8 lg:py-24 xl:pr-56">
            <x-kepala-seksi
                nomor="08"
                :label="__('publik.scrollspy.seksi.acara')"
                :judul="$localeAktif === 'id' ? 'Kalender Acara Mendatang' : 'Upcoming Event Calendar'"
                tema="terang"
            />

            <div
                x-data="kalenderAcara(@js($kalenderAcara), @js(__('publik.kalender.bulan')))"
                data-kalender-acara
                class="grid gap-10 lg:grid-cols-12"
            >
                {{-- Grid Kalender Bulanan --}}
                <div class="border border-[var(--color-hairline-light)] bg-[var(--color-surface)] p-6 lg:col-span-7">
                    <div class="mb-6 flex flex-wrap items-center justify-between gap-4 border-b border-[var(--color-hairline-light)] pb-4">
                        <h3 class="font-display text-2xl text-[var(--color-deep-navy)]" x-text="judulBulan"></h3>
                        <div class="flex items-center gap-2 font-mono text-xs">
                            <button
                                type="button"
                                @click="bulanSebelumnya()"
                                data-kalender-prev
                                class="border border-[var(--color-hairline-light)] px-3 py-1.5 text-[var(--color-deep-navy)] transition-colors hover:bg-[var(--color-paper)]"
                            >
                                {{ __('publik.kalender.sebelumnya') }}
                            </button>
                            <button
                                type="button"
                                @click="keBulanIni()"
                                data-kalender-today
                                class="border border-[var(--color-hairline-light)] px-3 py-1.5 text-[var(--color-ink-muted)] transition-colors hover:text-[var(--color-deep-navy)]"
                            >
                                {{ __('publik.kalender.bulan_ini') }}
                            </button>
                            <button
                                type="button"
                                @click="bulanBerikutnya()"
                                data-kalender-next
                                class="border border-[var(--color-hairline-light)] px-3 py-1.5 text-[var(--color-deep-navy)] transition-colors hover:bg-[var(--color-paper)]"
                            >
                                {{ __('publik.kalender.berikutnya') }}
                            </button>
                        </div>
                    </div>

                    <div class="mb-2 grid grid-cols-7 text-center font-mono text-[11px] tracking-[0.08em] uppercase text-[var(--color-ink-muted)]">
                        @foreach (__('publik.kalender.hari') as $namaHari)
                            <div class="py-2">{{ $namaHari }}</div>
                        @endforeach
                    </div>

                    <div class="grid grid-cols-7 gap-1">
                        <template x-for="kosong in selKosongAwal" :key="'kosong-' + kosong">
                            <div class="h-12"></div>
                        </template>

                        <template x-for="hari in daftarHari" :key="hari.iso">
                            <button
                                type="button"
                                @click="pilihTanggal(hari.iso)"
                                :data-tanggal="hari.iso"
                                :data-punya-acara="hari.punyaAcara ? 'true' : 'false'"
                                :class="{
                                    'bg-[var(--color-midnight-blue)] text-[var(--color-paper-on-dark)] font-semibold': tanggalTerpilih === hari.iso,
                                    'border-b-2 border-[var(--color-muted-gold)] font-semibold text-[var(--color-deep-navy)]': hari.punyaAcara && tanggalTerpilih !== hari.iso,
                                    'text-[var(--color-ink-muted)] hover:bg-[var(--color-paper)]': !hari.punyaAcara && tanggalTerpilih !== hari.iso,
                                }"
                                class="relative flex h-12 flex-col items-center justify-center font-mono text-xs transition-colors"
                            >
                                <span x-text="hari.angka"></span>
                                <span
                                    x-show="hari.punyaAcara"
                                    class="mt-0.5 h-1.5 w-1.5"
                                    :class="tanggalTerpilih === hari.iso ? 'bg-[var(--color-golden-yellow)]' : 'bg-[var(--color-muted-gold)]'"
                                ></span>
                            </button>
                        </template>
                    </div>
                </div>

                {{-- Panel Detail Acara Terpilih --}}
                <div class="flex flex-col justify-between border border-[var(--color-hairline-light)] bg-[var(--color-surface)] p-6 lg:col-span-5">
                    <div>
                        <p class="font-mono text-xs tracking-[0.08em] uppercase text-[var(--color-muted-gold)]">
                            <span x-text="tanggalTerpilih"></span>
                        </p>
                        <p class="mt-1 text-xs text-[var(--color-ink-muted)]">
                            {{ __('publik.kalender.pilih_tanggal') }}
                        </p>

                        <div class="mt-6 divide-y divide-[var(--color-hairline-light)] border-t border-[var(--color-hairline-light)]" data-panel-acara-terpilih>
                            <template x-if="acaraTerpilih.length === 0">
                                <p class="py-6 text-sm text-[var(--color-ink-muted)]">
                                    {{ __('publik.kalender.tidak_ada_acara') }}
                                </p>
                            </template>

                            <template x-for="item in acaraTerpilih" :key="item.id">
                                <article class="py-5">
                                    <p class="font-mono text-[11px] tracking-[0.08em] uppercase text-[var(--color-muted-gold)]">
                                        <span x-text="item.kategori"></span> &middot; <span x-text="item.tipe_lokasi"></span>
                                    </p>
                                    <h4 class="mt-1.5 font-display text-2xl text-[var(--color-deep-navy)]" x-text="item.judul"></h4>
                                    <p class="mt-2 font-mono text-xs text-[var(--color-ink-muted)]" x-text="item.jam"></p>
                                    <p class="mt-1 text-sm text-[var(--color-ink-muted)]" x-text="item.lokasi"></p>

                                    <div class="mt-4 flex flex-wrap items-center gap-5">
                                        <a
                                            :href="item.url_detail"
                                            class="tautan-editorial font-mono text-xs tracking-[0.08em] uppercase text-[var(--color-deep-navy)]"
                                        >
                                            {{ __('publik.aksi.lihat_detail_acara') }}
                                        </a>
                                        <template x-if="item.tautan_pendaftaran">
                                            <a
                                                :href="item.tautan_pendaftaran"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="tautan-editorial font-mono text-xs tracking-[0.08em] uppercase text-[var(--color-steel-blue)]"
                                            >
                                                {{ __('publik.aksi.daftar_eksternal') }}
                                            </a>
                                        </template>
                                    </div>
                                </article>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-tata-letak::publik>
