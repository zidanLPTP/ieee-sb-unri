@php
    $seksiScrollspy = [
        ['id' => 'profil', 'label' => __('publik.scrollspy.tentang.profil')],
        ['id' => 'visi-misi', 'label' => __('publik.scrollspy.tentang.visi_misi')],
        ['id' => 'kepengurusan', 'label' => __('publik.scrollspy.tentang.kepengurusan')],
    ];
    $localeAktif = app()->getLocale();
@endphp

<x-tata-letak::publik
    :judul="__('publik.navigasi.tentang') . ' | ' . __('publik.singkatan')"
    :deskripsi="$visi"
    :seksi-scrollspy="$seksiScrollspy"
>
    {{-- Seksi 01: Profil Organisasi (Deep Navy / Gelap) --}}
    <section
        id="profil"
        data-scrollspy-id="profil"
        data-tema="gelap"
        class="border-b border-[var(--color-hairline-dark)] bg-[var(--color-midnight-blue)] text-[var(--color-paper-on-dark)]"
    >
        <div class="mx-auto max-w-7xl px-6 py-20 lg:px-10 lg:py-24">
            <x-kepala-seksi
                :judul="__('publik.nama_organisasi')"
                :konteks="__('publik.afiliasi')"
                tema="gelap"
                tata-letak="tumpuk"
            />

            <div class="grid items-start gap-12 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <p class="font-mono text-xs tracking-[0.1em] uppercase text-[var(--color-golden-yellow)]">
                        {{ __('publik.afiliasi') }}
                    </p>
                    <p class="mt-5 max-w-[65ch] text-base leading-relaxed text-[var(--color-paper-on-dark)]/90">
                        {{ $localeAktif === 'id'
                            ? 'IEEE Student Branch Universitas Riau adalah organisasi kemahasiswaan resmi di Fakultas Teknik Universitas Riau yang bernaung di bawah IEEE Indonesia Section. Sejak berdiri, cabang mahasiswa ini menjembatani pembelajaran akademik dengan standar praktik rekayasa global melalui lokakarya, riset kolaboratif, dan pengembangan kepemimpinan.'
                            : 'IEEE Student Branch Universitas Riau is an official student organization at the Faculty of Engineering, Universitas Riau, operating under the IEEE Indonesia Section. It bridges academic study with global engineering practice through technical workshops, collaborative research, and leadership development.' }}
                    </p>
                    <div class="mt-8 border-t border-[var(--color-hairline-dark)] pt-5">
                        <p class="font-mono text-[11px] uppercase text-[var(--color-muted-on-dark)]">
                            {{ __('publik.kaki.sekretariat_label') }}
                        </p>
                        <p class="mt-2 max-w-[65ch] text-sm leading-relaxed text-[var(--color-muted-on-dark)]">
                            {{ __('publik.kaki.sekretariat_alamat') }}
                        </p>
                    </div>
                </div>

                @php
                    $urlSekretariat = \App\Support\AsetStatis::url('sekretariat');
                @endphp
                <div class="lg:col-span-5">
                    <div class="border border-[var(--color-hairline-dark)] bg-[var(--color-deep-navy)] p-2">
                        @if ($urlSekretariat)
                            <img
                                src="{{ $urlSekretariat }}"
                                alt="{{ $localeAktif === 'id' ? 'Sekretariat IEEE SB UNRI' : 'IEEE SB UNRI Secretariat' }}"
                                loading="lazy"
                                class="aspect-[4/3] w-full object-cover"
                            >
                        @else
                            <x-placeholder-visual
                                rasio="4/3"
                                label="SEKRETARIAT IEEE SB UNRI"
                                tema="gelap"
                            />
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Seksi 02: Visi, 5 Misi & 5 Core Pillars (Clean Editorial / Terang) --}}
    <section
        id="visi-misi"
        data-scrollspy-id="visi-misi"
        data-tema="terang"
        class="border-b border-[var(--color-hairline-light)] bg-[var(--color-paper)]"
    >
        <div data-reveal-konten class="mx-auto max-w-7xl px-6 py-20 lg:px-10 lg:py-24">
            <x-kepala-seksi
                :judul="$localeAktif === 'id' ? 'Visi, Misi & Pilar Utama' : 'Vision, Missions & Core Pillars'"
                :konteks="$localeAktif === 'id' ? 'Landasan kerja organisasi mahasiswa teknik Universitas Riau.' : 'Guiding principles for student engineering programs at Universitas Riau.'"
                tema="terang"
                tata-letak="sejajar"
            />

            <div class="grid gap-12 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <p class="font-mono text-xs tracking-[0.1em] uppercase text-[var(--color-muted-gold)]">
                        {{ $localeAktif === 'id' ? 'Visi' : 'Vision' }}
                    </p>
                    <p class="mt-3 font-display text-3xl leading-snug text-[var(--color-deep-navy)]">
                        {{ $visi }}
                    </p>

                    <p class="mt-10 font-mono text-xs tracking-[0.1em] uppercase text-[var(--color-muted-gold)]">
                        {{ $localeAktif === 'id' ? 'Lima Misi' : 'Five Missions' }}
                    </p>
                    <ol class="mt-4 divide-y divide-[var(--color-hairline-light)] border-t border-[var(--color-hairline-light)]">
                        @foreach ($daftarMisi as $misi)
                            <li class="flex gap-4 py-3.5 text-sm leading-relaxed text-[var(--color-ink)]">
                                <span class="font-mono text-xs text-[var(--color-muted-gold)]">{{ $misi['nomor'] }}</span>
                                <span>{{ $misi['teks'] }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>

                <div class="lg:col-span-7">
                    <p class="mb-4 font-mono text-xs tracking-[0.1em] uppercase text-[var(--color-muted-gold)]">
                        {{ $localeAktif === 'id' ? 'Lima Pilar Utama' : 'Five Core Pillars' }}
                    </p>
                    <div class="divide-y divide-[var(--color-hairline-light)] border-y border-[var(--color-hairline-light)]">
                        @foreach ($daftarPilar as $pilar)
                            <div class="py-5">
                                <div class="flex flex-wrap items-baseline justify-between gap-2">
                                    <div class="flex items-baseline gap-3">
                                        <span class="font-mono text-xs text-[var(--color-muted-gold)]">{{ $pilar['nomor'] }}</span>
                                        <h3 class="font-display text-2xl text-[var(--color-deep-navy)]">
                                            {{ $pilar['judul_utama'] }}
                                        </h3>
                                    </div>
                                    <span class="font-mono text-[11px] uppercase text-[var(--color-ink-muted)]">
                                        {{ $pilar['judul_sekunder'] }}
                                    </span>
                                </div>
                                <p class="mt-2 pl-7 text-sm leading-relaxed text-[var(--color-ink-muted)]">
                                    {{ $pilar['deskripsi'] }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Seksi 03: Struktur Kepengurusan Multi-Periode (Clean Editorial / Terang) --}}
    <section
        id="kepengurusan"
        data-scrollspy-id="kepengurusan"
        data-tema="terang"
        class="bg-[var(--color-surface)]"
    >
        <div data-reveal-konten class="mx-auto max-w-7xl px-6 py-20 lg:px-10 lg:py-24">
            <x-kepala-seksi
                :judul="$localeAktif === 'id' ? 'Struktur Kepengurusan' : 'Executive Board Hierarchy'"
                :konteks="$localeAktif === 'id' ? 'Susunan pengurus lintas periode dan koordinasi departemen.' : 'Multi-term leadership structure and department coordination.'"
                tema="terang"
                tata-letak="sejajar"
            />

            {{-- Pemilih Periode (Underline Tabs Editorial: Tanpa Badge/Pill) --}}
            <div class="mb-14 border-b border-[var(--color-hairline-light)]">
                <p class="mb-3 font-mono text-[11px] tracking-[0.08em] uppercase text-[var(--color-ink-muted)]">
                    {{ __('publik.tentang.pemilih_periode') }}
                </p>
                <nav aria-label="{{ __('publik.tentang.pemilih_periode') }}" class="flex flex-wrap gap-8">
                    @foreach ($daftarPeriode as $periode)
                        @php
                            $sedangDipilih = $periodeTerpilih && $periodeTerpilih->id === $periode->id;
                            $paramSlug = str_replace('/', '-', $periode->nama_periode);
                            $urlPeriode = $periode->is_aktif
                                ? route("{$localeAktif}.tentang")
                                : route("{$localeAktif}.tentang", ['periode' => $paramSlug]);
                        @endphp
                        <a
                            href="{{ $urlPeriode }}"
                            data-periode-tab="{{ $periode->nama_periode }}"
                            class="-mb-px border-b-2 pb-3 font-mono text-sm transition-colors {{ $sedangDipilih ? 'border-[var(--color-midnight-blue)] font-semibold text-[var(--color-midnight-blue)]' : 'border-transparent text-[var(--color-ink-muted)] hover:text-[var(--color-deep-navy)]' }}"
                        >
                            <span>{{ $periode->nama_periode }}</span>
                            <span class="ml-2 text-[10px] uppercase {{ $periode->is_aktif ? 'text-[var(--color-muted-gold)]' : 'opacity-65' }}">
                                {{ $periode->is_aktif ? __('publik.status.aktif') : __('publik.status.arsip') }}
                            </span>
                        </a>
                    @endforeach
                </nav>
            </div>

            @if ($counselors->isEmpty() && ! $director && $viceDirectors->isEmpty())
                <div class="border border-[var(--color-hairline-light)] bg-[var(--color-paper)] p-8">
                    <p class="text-sm text-[var(--color-ink-muted)]">
                        {{ __('publik.tentang.belum_ada_pengurus') }}
                    </p>
                </div>
            @else
                <div class="space-y-16">
                    {{-- Tingkat 1: Branch Counselor I & II --}}
                    @if ($counselors->isNotEmpty())
                        <div>
                            <h3 class="mb-6 border-b border-[var(--color-hairline-light)] pb-3 font-mono text-xs tracking-[0.08em] uppercase text-[var(--color-muted-gold)]">
                                {{ __('publik.tentang.tingkat_1') }}
                            </h3>
                            <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach ($counselors as $counselor)
                                    <x-kartu-pengurus :pengurus="$counselor" :media="$media" />
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Tingkat 2: Branch Director --}}
                    @if ($director)
                        <div>
                            <h3 class="mb-6 border-b border-[var(--color-hairline-light)] pb-3 font-mono text-xs tracking-[0.08em] uppercase text-[var(--color-muted-gold)]">
                                {{ __('publik.tentang.tingkat_2') }}
                            </h3>
                            <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                                <x-kartu-pengurus :pengurus="$director" :media="$media" />
                            </div>
                        </div>
                    @endif

                    {{-- Tingkat 3 & 4: Vice Director + Kepala Departemen Dinamis --}}
                    @if ($viceDirectors->isNotEmpty())
                        <div>
                            <h3 class="mb-6 border-b border-[var(--color-hairline-light)] pb-3 font-mono text-xs tracking-[0.08em] uppercase text-[var(--color-muted-gold)]">
                                {{ __('publik.tentang.tingkat_3') }}
                            </h3>

                            <div class="space-y-12">
                                @foreach ($viceDirectors as $kelompok)
                                    <div class="grid gap-8 border-t border-[var(--color-hairline-light)] pt-8 lg:grid-cols-12">
                                        <div class="lg:col-span-4">
                                            @if ($kelompok['pejabat'])
                                                <x-kartu-pengurus :pengurus="$kelompok['pejabat']" :media="$media" />
                                            @endif
                                        </div>

                                        <div class="lg:col-span-8">
                                            <p class="mb-4 font-mono text-[11px] tracking-[0.08em] uppercase text-[var(--color-ink-muted)]">
                                                {{ __('publik.tentang.departemen_naungan') }}
                                            </p>
                                            <div class="grid gap-6 sm:grid-cols-2">
                                                @foreach ($kelompok['departemen'] as $sub)
                                                    <div class="space-y-3">
                                                        @if ($sub['departemen'])
                                                            <a
                                                                href="{{ route("{$localeAktif}.departemen.detail", ['kode' => $sub['departemen']->kode]) }}"
                                                                class="inline-flex items-center gap-2 font-mono text-xs font-semibold text-[var(--color-deep-navy)] transition hover:text-[var(--color-cerulean-blue)]"
                                                            >
                                                                <span>{{ $sub['departemen']->teksBilingual('nama', $localeAktif) }}</span>
                                                                <span aria-hidden="true">&rarr;</span>
                                                            </a>
                                                        @endif
                                                        @if ($sub['kepala'])
                                                            <x-kartu-pengurus :pengurus="$sub['kepala']" :media="$media" />
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </section>
</x-tata-letak::publik>
