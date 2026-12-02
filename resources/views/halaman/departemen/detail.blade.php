@php
    $localeAktif = app()->getLocale();
    $namaDepartemen = $departemen->teksBilingual('nama', $localeAktif);
    $deskripsiDepartemen = $departemen->teksBilingual('deskripsi', $localeAktif);

    $seksiScrollspy = [
        ['id' => 'ringkasan', 'label' => __('publik.scrollspy.departemen.ringkasan')],
        ['id' => 'deskripsi', 'label' => __('publik.scrollspy.departemen.deskripsi')],
        ['id' => 'tim-departemen', 'label' => __('publik.scrollspy.departemen.tim')],
    ];
@endphp

<x-tata-letak::publik
    :judul="$namaDepartemen . ' | ' . __('publik.singkatan')"
    :deskripsi="$deskripsiDepartemen"
    :seksi-scrollspy="$seksiScrollspy"
>
    {{-- Seksi 01: Header Departemen (Dark Engineering Studio) --}}
    <section
        id="ringkasan"
        data-scrollspy-id="ringkasan"
        data-tema="gelap"
        class="border-b border-[var(--color-hairline-dark)] bg-[var(--color-midnight-blue)] text-[var(--color-paper-on-dark)]"
    >
        <div class="mx-auto max-w-7xl px-6 py-16 lg:px-10 lg:py-24">
            <div class="mb-10 flex flex-wrap items-center gap-6 border-b border-[var(--color-hairline-dark)] pb-5 font-mono text-xs tracking-[0.08em] uppercase">
                <a
                    href="{{ route("{$localeAktif}.beranda") }}#departemen"
                    class="text-[var(--color-ink-on-dark-muted)] transition hover:text-[var(--color-bright-gold)]"
                >
                    &larr; {{ __('publik.departemen.kembali_beranda') }}
                </a>
                <span class="text-[var(--color-hairline-dark)]">/</span>
                <a
                    href="{{ route("{$localeAktif}.tentang") }}#kepengurusan"
                    class="text-[var(--color-ink-on-dark-muted)] transition hover:text-[var(--color-bright-gold)]"
                >
                    {{ __('publik.departemen.lihat_tentang') }}
                </a>
            </div>

            <div class="grid items-center gap-10 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <p class="mb-4 font-mono text-xs tracking-[0.12em] uppercase text-[var(--color-bright-gold)]">
                        {{ strtoupper($departemen->kode) }}
                    </p>
                    <h1 class="judul-hero text-[var(--color-paper-on-dark)]">
                        {{ $namaDepartemen }}
                    </h1>

                    <div class="mt-8 border-t border-[var(--color-hairline-dark)] pt-5">
                        <p class="font-mono text-[11px] tracking-[0.08em] uppercase text-[var(--color-ink-on-dark-muted)]">
                            {{ __('publik.departemen.vice_pembina') }}
                        </p>
                        @if ($viceDirectorPembina)
                            <p class="mt-1.5 font-display text-lg font-semibold text-[var(--color-paper-on-dark)]">
                                {{ $viceDirectorPembina->nama }}
                            </p>
                            <p class="mt-1 font-mono text-xs text-[var(--color-bright-gold)]">
                                {{ $viceDirectorPembina->teksBilingual('label_jabatan', $localeAktif) }}
                            </p>
                        @else
                            <p class="mt-1.5 text-sm text-[var(--color-ink-on-dark-muted)]">
                                {{ strtoupper(str_replace('_', ' ', (string) $departemen->vice_director_pembina)) }}
                            </p>
                        @endif
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="border border-[var(--color-hairline-dark)] bg-[var(--color-paper)] p-5 sm:p-6">
                        <img
                            src="{{ asset("images/departemen/{$departemen->kode}.svg") }}"
                            alt="{{ $namaDepartemen }}"
                            class="mx-auto h-48 w-full object-contain sm:h-56"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Seksi 02: Ruang Lingkup & Deskripsi Departemen --}}
    <section
        id="deskripsi"
        data-scrollspy-id="deskripsi"
        data-tema="terang"
        class="border-b border-[var(--color-hairline-light)] bg-[var(--color-paper)] text-[var(--color-ink)]"
    >
        <div data-reveal-konten class="mx-auto max-w-7xl px-6 py-16 lg:px-10 lg:py-20">
            <div class="grid gap-10 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <h2 class="judul-seksi text-[var(--color-deep-navy)]">
                        {{ __('publik.scrollspy.departemen.deskripsi') }}
                    </h2>
                </div>
                <div class="lg:col-span-8">
                    <p class="max-w-3xl text-lg leading-relaxed text-[var(--color-ink)]">
                        {{ $deskripsiDepartemen }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Seksi 03: Ketua & Anggota Departemen per Periode --}}
    <section
        id="tim-departemen"
        data-scrollspy-id="tim-departemen"
        data-tema="terang"
        class="bg-[var(--color-surface)] text-[var(--color-ink)]"
    >
        <div data-reveal-konten class="mx-auto max-w-7xl px-6 py-16 lg:px-10 lg:py-24">
            <div class="mb-10 flex flex-col justify-between gap-6 border-b border-[var(--color-hairline-light)] pb-6 lg:flex-row lg:items-end">
                <div>
                    <p class="mb-2 font-mono text-xs tracking-[0.08em] uppercase text-[var(--color-muted-gold)]">
                        {{ __('publik.tentang.pemilih_periode') }}
                    </p>
                    <h2 class="judul-seksi text-[var(--color-deep-navy)]">
                        {{ __('publik.scrollspy.departemen.tim') }}
                    </h2>
                </div>

                @if ($daftarPeriode->isNotEmpty())
                    <nav class="flex flex-wrap gap-6" aria-label="{{ __('publik.tentang.pemilih_periode') }}">
                        @foreach ($daftarPeriode as $periode)
                            @php
                                $sedangAktif = $periodeTerpilih && $periodeTerpilih->id === $periode->id;
                            @endphp
                            <a
                                href="{{ route("{$localeAktif}.departemen.detail", ['kode' => $departemen->kode, 'periode' => $periode->kode]) }}#tim-departemen"
                                class="border-b-2 pb-2 font-mono text-xs tracking-[0.06em] uppercase transition {{ $sedangAktif ? 'border-[var(--color-bright-gold)] text-[var(--color-deep-navy)] font-semibold' : 'border-transparent text-[var(--color-ink-muted)] hover:border-[var(--color-hairline-light)] hover:text-[var(--color-deep-navy)]' }}"
                            >
                                {{ $periode->nama }}
                            </a>
                        @endforeach
                    </nav>
                @endif
            </div>

            {{-- Kepala Departemen --}}
            <div class="mb-14">
                <h3 class="mb-6 border-b border-[var(--color-hairline-light)] pb-3 font-mono text-xs tracking-[0.08em] uppercase text-[var(--color-muted-gold)]">
                    {{ __('publik.departemen.kepala') }}
                </h3>

                @if ($kepalaDepartemen)
                    <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                        <x-kartu-pengurus :pengurus="$kepalaDepartemen" :media="$media" />
                    </div>
                @else
                    <div class="border border-[var(--color-hairline-light)] bg-[var(--color-paper)] p-6">
                        <p class="text-sm text-[var(--color-ink-muted)]">
                            {{ __('publik.departemen.belum_ada_kepala') }}
                        </p>
                    </div>
                @endif
            </div>

            {{-- Anggota / Staf Departemen --}}
            <div>
                <h3 class="mb-6 border-b border-[var(--color-hairline-light)] pb-3 font-mono text-xs tracking-[0.08em] uppercase text-[var(--color-muted-gold)]">
                    {{ __('publik.departemen.anggota') }}
                </h3>

                @if ($daftarAnggota->isNotEmpty())
                    <div class="grid gap-px border border-[var(--color-hairline-light)] bg-[var(--color-hairline-light)] sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($daftarAnggota as $index => $anggota)
                            @php
                                $fotoAnggota = $media->url($anggota->foto_path);
                            @endphp
                            <article class="flex flex-col justify-between bg-[var(--color-surface)] p-6">
                                @if ($fotoAnggota)
                                    <div class="mb-4 overflow-hidden">
                                        <img
                                            src="{{ $fotoAnggota }}"
                                            alt="{{ $anggota->nama }}"
                                            loading="lazy"
                                            class="aspect-[3/4] w-full object-cover"
                                        >
                                    </div>
                                @endif
                                <div>
                                    <p class="font-mono text-xs tracking-[0.08em] text-[var(--color-muted-gold)]">
                                        {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                                    </p>
                                    <h4 class="mt-2 font-display text-xl font-semibold text-[var(--color-deep-navy)]">
                                        {{ $anggota->nama }}
                                    </h4>
                                    <p class="mt-1 font-mono text-[11px] tracking-[0.06em] uppercase text-[var(--color-ink-muted)]">
                                        {{ $anggota->teksBilingual('label_jabatan', $localeAktif) ?? __('publik.departemen.anggota') }}
                                    </p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="border border-[var(--color-hairline-light)] bg-[var(--color-paper)] p-6">
                        <p class="text-sm text-[var(--color-ink-muted)]">
                            {{ __('publik.departemen.belum_ada_anggota') }}
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-tata-letak::publik>
