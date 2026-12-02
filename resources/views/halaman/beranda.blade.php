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
    :judul="__('publik.navigasi.beranda') . ' | ' . __('publik.nama_organisasi')"
    :deskripsi="__('publik.slogan')"
    :seksi-scrollspy="$seksiScrollspy"
>
    {{-- Seksi 1: Hero Banner Dark Engineering Studio --}}
    <section
        id="hero"
        data-scrollspy-id="hero"
        data-tema="gelap"
        class="relative overflow-hidden border-b border-[var(--color-hairline-dark)] bg-[var(--color-midnight-blue)] text-[var(--color-paper-on-dark)]"
    >
        {{-- Pola Orbit & Garis Geometris Teknik Tipis --}}
        <svg
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 h-full w-full"
            preserveAspectRatio="xMidYMid slice"
            viewBox="0 0 1440 720"
            fill="none"
        >
            <circle cx="1060" cy="360" r="240" stroke="rgba(248, 247, 244, 0.07)" stroke-width="1" />
            <circle cx="1060" cy="360" r="380" stroke="rgba(248, 247, 244, 0.05)" stroke-width="1" stroke-dasharray="4 6" />
            <line x1="0" y1="360" x2="1440" y2="360" stroke="rgba(248, 247, 244, 0.05)" stroke-width="1" />
            <line x1="1060" y1="0" x2="1060" y2="720" stroke="rgba(248, 247, 244, 0.05)" stroke-width="1" />
            <circle cx="1060" cy="120" r="3" fill="#FCC518" fill-opacity="0.55" />
            <circle cx="820" cy="360" r="3" fill="#FCC518" fill-opacity="0.45" />
        </svg>

        <div class="relative z-10 mx-auto max-w-7xl px-6 py-20 lg:px-10 lg:py-28">
            <div class="grid items-center gap-12 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <p class="mb-5 font-mono text-xs tracking-[0.12em] uppercase text-[var(--color-golden-yellow)]">
                        {{ __('publik.afiliasi') }}
                    </p>
                    <h1 class="judul-hero text-[var(--color-paper-on-dark)]">
                        {{ __('publik.slogan') }}
                    </h1>
                    <p class="mt-6 max-w-[60ch] text-base leading-relaxed text-[var(--color-muted-on-dark)]">
                        {{ $localeAktif === 'id'
                            ? 'Pusat kegiatan ilmiah, pengembangan kompetensi rekayasa, dan kolaborasi mahasiswa Universitas Riau di bawah naungan IEEE Indonesia Section.'
                            : 'A student-led hub for technical workshops, engineering research, and industry collaboration at Universitas Riau under the IEEE Indonesia Section.' }}
                    </p>

                    <div class="mt-10 flex flex-wrap items-center gap-4">
                        <a
                            href="{{ route("{$localeAktif}.pendaftaran") }}"
                            class="inline-flex items-center bg-[var(--color-golden-yellow)] px-6 py-3.5 font-mono text-xs font-semibold tracking-[0.08em] uppercase text-[var(--color-midnight-blue)] transition-colors hover:bg-[var(--color-mustard-gold)]"
                        >
                            {{ __('publik.aksi.gabung_ieee') }}
                        </a>
                        <a
                            href="{{ route("{$localeAktif}.acara.indeks") }}"
                            class="inline-flex items-center border border-[rgba(248,247,244,0.35)] px-6 py-3.5 font-mono text-xs font-semibold tracking-[0.08em] uppercase text-[var(--color-paper-on-dark)] transition-colors hover:border-[var(--color-golden-yellow)] hover:text-[var(--color-golden-yellow)]"
                        >
                            {{ __('publik.aksi.lihat_acara') }}
                        </a>
                    </div>
                </div>

                @php
                    $urlHeroUtama = \App\Support\AsetStatis::url('hero_utama');
                @endphp
                <div class="border border-[var(--color-hairline-dark)] p-2 lg:col-span-5">
                    @if ($urlHeroUtama)
                        <img
                            src="{{ $urlHeroUtama }}"
                            alt="{{ __('publik.nama_organisasi') }}"
                            fetchpriority="high"
                            class="aspect-[4/3] w-full bg-[var(--color-deep-navy)] object-contain p-6"
                        >
                    @else
                        <x-placeholder-visual
                            rasio="4/3"
                            label="HERO IEEE SB UNRI"
                            tema="gelap"
                        />
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Seksi 2: Cuplikan Tentang Kami (Clean Editorial / Terang) --}}
    <section
        id="tentang"
        data-scrollspy-id="tentang"
        data-tema="terang"
        class="border-b border-[var(--color-hairline-light)] bg-[var(--color-paper)]"
    >
        <div data-reveal-konten class="mx-auto max-w-7xl px-6 py-20 lg:px-10 lg:py-24">
            <x-kepala-seksi
                :judul="$localeAktif === 'id' ? 'Wadah Kolaborasi Teknik di Pekanbaru' : 'Engineering Collaboration Hub in Pekanbaru'"
                :konteks="$localeAktif === 'id' ? 'Mengenal peran IEEE Student Branch di Fakultas Teknik Universitas Riau.' : 'Exploring the role of IEEE Student Branch at Universitas Riau.'"
                tema="terang"
                tata-letak="sejajar"
            />

            <div class="grid items-stretch border border-[var(--color-hairline-light)] bg-[var(--color-surface)] lg:grid-cols-12 lg:divide-x lg:divide-[var(--color-hairline-light)]">
                @php
                    $urlSekretariat = \App\Support\AsetStatis::url('sekretariat');
                @endphp
                <div class="p-6 lg:col-span-5">
                    @if ($urlSekretariat)
                        <img
                            src="{{ $urlSekretariat }}"
                            alt="{{ $localeAktif === 'id' ? 'Sekretariat Fakultas Teknik Universitas Riau' : 'Faculty of Engineering Secretariat Universitas Riau' }}"
                            loading="lazy"
                            class="aspect-[3/4] w-full border border-[var(--color-hairline-light)] object-cover"
                        >
                    @else
                        <x-placeholder-visual
                            rasio="3/4"
                            label="SEKRETARIAT IEEE SB UNRI"
                            tema="terang"
                        />
                    @endif
                </div>
                <div class="flex flex-col justify-between border-t border-[var(--color-hairline-light)] p-6 sm:p-10 lg:col-span-7 lg:border-t-0">
                    <div>
                        <p class="max-w-[65ch] text-base leading-relaxed text-[var(--color-ink)]">
                            {{ $localeAktif === 'id'
                                ? 'IEEE Student Branch Universitas Riau menghubungkan mahasiswa lintas jurusan teknik untuk belajar langsung dari praktisi, mengerjakan proyek riset terapan, dan membangun jejaring profesional sejak masa kuliah.'
                                : 'IEEE Student Branch Universitas Riau connects engineering students across disciplines to learn from practitioners, build applied research projects, and grow professional networks during university.' }}
                        </p>
                        <p class="mt-5 max-w-[65ch] text-sm leading-relaxed text-[var(--color-ink-muted)]">
                            {{ __('publik.kaki.sekretariat_alamat') }}
                        </p>
                    </div>
                    <div class="mt-8 border-t border-[var(--color-hairline-light)] pt-6">
                        <a
                            href="{{ route("{$localeAktif}.tentang") }}"
                            class="tautan-editorial font-mono text-xs tracking-[0.08em] uppercase text-[var(--color-deep-navy)]"
                        >
                            {{ __('publik.aksi.pelajari_tentang') }} &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Seksi 3: Visi, Misi & Pilar Utama (Deep Navy / Gelap) --}}
    <section
        id="visi-misi"
        data-scrollspy-id="visi-misi"
        data-tema="gelap"
        class="border-b border-[var(--color-hairline-dark)] bg-[var(--color-deep-navy)] text-[var(--color-paper-on-dark)]"
    >
        <div data-reveal-konten class="mx-auto max-w-7xl px-6 py-20 lg:px-10 lg:py-24">
            <x-kepala-seksi
                :judul="$localeAktif === 'id' ? 'Visi, Misi & Lima Pilar Utama' : 'Vision, Missions & Five Core Pillars'"
                :konteks="$localeAktif === 'id' ? 'Arah gerak organisasi dalam membangun kompetensi dan keberlanjutan program.' : 'Strategic direction guiding member growth and sustainable programs.'"
                tema="gelap"
                tata-letak="tumpuk"
            />

            <div class="grid border border-[var(--color-hairline-dark)] lg:grid-cols-12 lg:divide-x lg:divide-[var(--color-hairline-dark)]">
                <div class="p-6 sm:p-8 lg:col-span-5">
                    <p class="font-mono text-xs tracking-[0.1em] uppercase text-[var(--color-golden-yellow)]">
                        {{ $localeAktif === 'id' ? 'Visi Organisasi' : 'Branch Vision' }}
                    </p>
                    <p class="mt-3 font-display text-2xl font-semibold leading-snug text-[var(--color-paper-on-dark)] sm:text-3xl">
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

                <div class="divide-y divide-[var(--color-hairline-dark)] border-t border-[var(--color-hairline-dark)] lg:col-span-7 lg:border-t-0">
                    @foreach ($daftarPilar as $pilar)
                        <div class="p-6 sm:px-8">
                            <div class="flex flex-wrap items-baseline justify-between gap-2">
                                <div class="flex items-baseline gap-3">
                                    <span class="font-mono text-xs text-[var(--color-golden-yellow)]">{{ $pilar['nomor'] }}</span>
                                    <h3 class="font-display text-xl font-semibold text-[var(--color-paper-on-dark)]">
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
    </section>

    {{-- Seksi 4: Enam Departemen Penggerak (Scroll-Driven Card Stacking) --}}
    <section
        id="departemen"
        data-scrollspy-id="departemen"
        data-tema="terang"
        class="border-b border-[var(--color-hairline-light)] bg-[var(--color-surface)]"
    >
        <div class="mx-auto max-w-7xl px-6 py-20 lg:px-10 lg:py-24">
            <div data-reveal-konten>
                <x-kepala-seksi
                    :judul="$localeAktif === 'id' ? 'Enam Departemen Penggerak' : 'Six Core Departments'"
                    :konteks="$localeAktif === 'id' ? 'Unit kerja yang menggerakkan administrasi, kemitraan, media, hingga riset teknis.' : 'Operational teams driving administration, partnerships, media, and technical growth.'"
                    tema="terang"
                    tata-letak="sejajar"
                />
            </div>

            <div data-departemen-stack class="space-y-6 pb-8">
                @foreach ($daftarDepartemen as $index => $departemen)
                    <a
                        href="{{ route("{$localeAktif}.departemen.detail", ['kode' => $departemen->kode]) }}"
                        data-departemen-card
                        style="top: calc(84px + {{ $index * 16 }}px); z-index: {{ $index + 1 }};"
                        class="group sticky block rounded-none border border-[var(--color-hairline-light)] bg-[var(--color-surface)] p-6 shadow-[0_-8px_24px_rgba(21,20,66,0.04)] transition-colors hover:border-[var(--color-deep-navy)] hover:bg-[var(--color-paper)] sm:p-8 lg:p-10"
                    >
                        <div class="grid items-center gap-6 lg:grid-cols-12 lg:gap-10">
                            <div data-reveal-konten class="lg:col-span-7">
                                <div class="mb-4 flex items-center gap-4 font-mono text-xs tracking-[0.08em] uppercase">
                                    <span class="text-[var(--color-muted-gold)]">
                                        {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <span class="h-px w-6 bg-[var(--color-hairline-light)]"></span>
                                    <span class="text-[var(--color-ink-muted)]">
                                        {{ strtoupper($departemen->kode) }}
                                    </span>
                                </div>

                                <h3 class="font-display text-2xl font-bold tracking-tight text-[var(--color-deep-navy)] transition-colors group-hover:text-[var(--color-steel-blue)] sm:text-3xl">
                                    {{ $departemen->teksBilingual('nama', $localeAktif) }}
                                </h3>

                                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-[var(--color-ink-muted)] sm:text-base">
                                    {{ $departemen->teksBilingual('deskripsi', $localeAktif) }}
                                </p>
                            </div>

                            <div data-reveal-konten class="flex flex-col justify-between gap-4 lg:col-span-5">
                                <div class="border border-[var(--color-hairline-light)] bg-[var(--color-paper)] p-4 sm:p-5">
                                    <img
                                        src="{{ asset("images/departemen/{$departemen->kode}.svg") }}"
                                        alt="{{ $departemen->teksBilingual('nama', $localeAktif) }}"
                                        loading="lazy"
                                        class="mx-auto h-36 w-full object-contain sm:h-44"
                                    >
                                </div>

                                <div class="flex items-center justify-end border-t border-[var(--color-hairline-light)] pt-3">
                                    <span class="inline-flex items-center gap-2 font-mono text-xs font-semibold tracking-[0.08em] uppercase text-[var(--color-deep-navy)] transition-colors group-hover:text-[var(--color-steel-blue)]">
                                        <span>{{ $localeAktif === 'id' ? 'Lihat Detail Departemen' : 'Explore Department' }}</span>
                                        <span aria-hidden="true">&rarr;</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Seksi 5: Mitra Kolaborasi / Partner PT (Grid 1px Menyambung 5 Kolom) --}}
    <section
        id="mitra"
        data-scrollspy-id="mitra"
        data-tema="terang"
        class="border-b border-[var(--color-hairline-light)] bg-[var(--color-paper)]"
    >
        <div data-reveal-konten class="mx-auto max-w-7xl px-6 py-20 lg:px-10 lg:py-24">
            <x-kepala-seksi
                :judul="$localeAktif === 'id' ? 'Mitra Kolaborasi & Industri' : 'Industry & Institutional Partners'"
                :konteks="$localeAktif === 'id' ? 'Institusi dan perusahaan yang mendukung program kerja mahasiswa.' : 'Institutions and companies supporting student engineering initiatives.'"
                tema="terang"
                tata-letak="tumpuk"
            />

            <div class="grid gap-px border border-[var(--color-hairline-light)] bg-[var(--color-hairline-light)] sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($daftarMitra as $mitra)
                    @php
                        $logoUrl = $media->url($mitra->logo_path);
                    @endphp
                    <div class="flex flex-col justify-between bg-[var(--color-surface)] p-4">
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

    {{-- Seksi 6: Sorotan Instagram @ieee.sb.unri (Grid 1px Menyambung 4 Kolom) --}}
    <section
        id="instagram"
        data-scrollspy-id="instagram"
        data-tema="terang"
        class="border-b border-[var(--color-hairline-light)] bg-[var(--color-surface)]"
    >
        <div data-reveal-konten class="mx-auto max-w-7xl px-6 py-20 lg:px-10 lg:py-24">
            <x-kepala-seksi
                judul="@ieee.sb.unri"
                :konteks="$localeAktif === 'id' ? 'Kabar ringkas dan dokumentasi visual dari kanal Instagram resmi.' : 'Visual updates and highlights from our official Instagram channel.'"
                tema="terang"
                tata-letak="sejajar"
            />

            <div class="grid gap-px border border-[var(--color-hairline-light)] bg-[var(--color-hairline-light)] sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($daftarInstagram as $post)
                    @php
                        $gambarIgUrl = $media->url($post->gambar_path);
                    @endphp
                    <article class="group flex flex-col justify-between bg-[var(--color-surface)] p-5">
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

    {{-- Seksi 7: Berita Terbaru (Deep Navy / Gelap) --}}
    <section
        id="berita"
        data-scrollspy-id="berita"
        data-tema="gelap"
        class="border-b border-[var(--color-hairline-dark)] bg-[var(--color-midnight-blue)] text-[var(--color-paper-on-dark)]"
    >
        <div data-reveal-konten class="mx-auto max-w-7xl px-6 py-20 lg:px-10 lg:py-24">
            <x-kepala-seksi
                :judul="$localeAktif === 'id' ? 'Berita & Liputan Terbaru' : 'Latest News & Stories'"
                :konteks="$localeAktif === 'id' ? 'Catatan kegiatan, kolaborasi riset, dan pengumuman resmi cabang.' : 'Activity recaps, research collaborations, and official branch updates.'"
                tema="gelap"
                tata-letak="tumpuk"
            />

            <div class="grid border border-[var(--color-hairline-dark)] lg:grid-cols-12 lg:divide-x lg:divide-[var(--color-hairline-dark)]">
                @if ($daftarBerita->isNotEmpty())
                    @php
                        $beritaUtama = $daftarBerita->first();
                        $gambarUtama = $media->url($beritaUtama->gambar_path);
                    @endphp
                    <article class="p-6 sm:p-8 lg:col-span-6">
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
                        <h3 class="mt-2 font-display text-2xl font-semibold leading-tight text-[var(--color-paper-on-dark)] sm:text-3xl">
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

                    <div class="flex flex-col justify-between divide-y divide-[var(--color-hairline-dark)] border-t border-[var(--color-hairline-dark)] lg:col-span-6 lg:border-t-0">
                        @foreach ($daftarBerita->slice(1) as $artikel)
                            <article class="p-6 sm:px-8">
                                <p class="font-mono text-[11px] text-[var(--color-golden-yellow)]">
                                    {{ $artikel->diterbitkan_pada?->format('d M Y') }} &middot; {{ $artikel->penulis }}
                                </p>
                                <h3 class="mt-1.5 font-display text-xl font-semibold text-[var(--color-paper-on-dark)]">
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

                        <div class="p-6 sm:px-8">
                            <a
                                href="{{ route("{$localeAktif}.berita.indeks") }}"
                                class="tautan-editorial font-mono text-xs tracking-[0.08em] uppercase text-[var(--color-golden-yellow)]"
                            >
                                {{ __('publik.aksi.lihat_semua_berita') }} &rarr;
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Seksi 8: Kalender Acara Mendatang Interaktif (Clean Editorial / Terang) --}}
    <section
        id="acara"
        data-scrollspy-id="acara"
        data-tema="terang"
        class="bg-[var(--color-paper)]"
    >
        <div data-reveal-konten class="mx-auto max-w-7xl px-6 py-20 lg:px-10 lg:py-24">
            <x-kepala-seksi
                :judul="$localeAktif === 'id' ? 'Kalender Acara Mendatang' : 'Upcoming Event Calendar'"
                :konteks="$localeAktif === 'id' ? 'Pilih tanggal bertanda untuk melihat jadwal dan tautan pendaftaran acara.' : 'Select a highlighted date to inspect schedule details and registration links.'"
                tema="terang"
                tata-letak="sejajar"
            />

            <x-kalender-acara :kalender-acara="$kalenderAcara" />
        </div>
    </section>
</x-tata-letak::publik>
