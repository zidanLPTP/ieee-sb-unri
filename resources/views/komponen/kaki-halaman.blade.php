@php
    $localeAktif = app()->getLocale();
@endphp

<footer
    data-kaki-halaman
    class="border-t border-[var(--color-hairline-dark)] bg-[var(--color-midnight-blue)] text-[var(--color-paper-on-dark)]"
>
    <div class="mx-auto max-w-7xl px-6 lg:px-10">
        {{-- Grid Arsitektural 1px Menyambung Antar Kolom --}}
        <div class="grid border-x border-[var(--color-hairline-dark)] lg:grid-cols-12 lg:divide-x lg:divide-[var(--color-hairline-dark)]">
            {{-- Kolom Identitas & Sekretariat --}}
            @php
                $urlLogoTerang = \App\Support\AsetStatis::url('logo_terang');
                $urlLogoIeeeIndonesia = \App\Support\AsetStatis::url('logo_ieee_indonesia');
                $urlLogoUnri = \App\Support\AsetStatis::url('logo_unri');
                $urlLogoIeee = \App\Support\AsetStatis::url('logo_ieee');
            @endphp
            <div class="p-6 sm:p-8 lg:col-span-6">
                @if ($urlLogoTerang)
                    <img
                        src="{{ $urlLogoTerang }}"
                        alt="{{ __('publik.singkatan') }}"
                        loading="lazy"
                        class="mb-4 h-10 w-auto object-contain"
                    >
                @endif
                <p class="mb-2 font-mono text-xs tracking-[0.08em] uppercase text-[var(--color-golden-yellow)]">
                    {{ __('publik.afiliasi') }}
                </p>
                <h2 class="font-display text-2xl font-semibold tracking-tight text-[var(--color-paper-on-dark)] sm:text-3xl">
                    {{ __('publik.nama_organisasi') }}
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-[var(--color-muted-on-dark)]">
                    {{ __('publik.slogan') }}
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-6 border-t border-[var(--color-hairline-dark)] pt-5">
                    @if ($urlLogoIeeeIndonesia)
                        <img
                            src="{{ $urlLogoIeeeIndonesia }}"
                            alt="IEEE Indonesia Section"
                            loading="lazy"
                            class="h-9 w-auto object-contain"
                        >
                    @endif
                    @if ($urlLogoUnri)
                        <img
                            src="{{ $urlLogoUnri }}"
                            alt="Universitas Riau"
                            loading="lazy"
                            class="h-10 w-auto object-contain"
                        >
                    @endif
                    @if ($urlLogoIeee)
                        <img
                            src="{{ $urlLogoIeee }}"
                            alt="IEEE"
                            loading="lazy"
                            class="h-9 w-auto object-contain"
                        >
                    @endif
                </div>

                <div class="mt-5 border-t border-[var(--color-hairline-dark)] pt-5">
                    <p class="mb-1.5 font-mono text-[11px] tracking-[0.08em] uppercase text-[var(--color-muted-on-dark)]">
                        {{ __('publik.kaki.sekretariat_label') }}
                    </p>
                    <p class="max-w-md text-sm leading-relaxed text-[var(--color-paper-on-dark)]/90">
                        {{ __('publik.kaki.sekretariat_alamat') }}
                    </p>
                </div>
            </div>

            {{-- Kolom Navigasi Cepat --}}
            <div class="border-t border-[var(--color-hairline-dark)] p-6 sm:p-8 lg:col-span-3 lg:border-t-0">
                <p class="mb-4 font-mono text-[11px] tracking-[0.08em] uppercase text-[var(--color-muted-on-dark)]">
                    {{ __('publik.kaki.tautan_cepat') }}
                </p>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route("{$localeAktif}.beranda") }}" class="tautan-editorial text-[var(--color-paper-on-dark)]/85 hover:text-[var(--color-golden-yellow)]">{{ __('publik.navigasi.beranda') }}</a></li>
                    <li><a href="{{ route("{$localeAktif}.tentang") }}" class="tautan-editorial text-[var(--color-paper-on-dark)]/85 hover:text-[var(--color-golden-yellow)]">{{ __('publik.navigasi.tentang') }}</a></li>
                    <li><a href="{{ route("{$localeAktif}.acara.indeks") }}" class="tautan-editorial text-[var(--color-paper-on-dark)]/85 hover:text-[var(--color-golden-yellow)]">{{ __('publik.navigasi.acara') }}</a></li>
                    <li><a href="{{ route("{$localeAktif}.berita.indeks") }}" class="tautan-editorial text-[var(--color-paper-on-dark)]/85 hover:text-[var(--color-golden-yellow)]">{{ __('publik.navigasi.berita') }}</a></li>
                    <li><a href="{{ route("{$localeAktif}.galeri") }}" class="tautan-editorial text-[var(--color-paper-on-dark)]/85 hover:text-[var(--color-golden-yellow)]">{{ __('publik.navigasi.galeri') }}</a></li>
                    <li><a href="{{ route("{$localeAktif}.pendaftaran") }}" class="tautan-editorial text-[var(--color-paper-on-dark)]/85 hover:text-[var(--color-golden-yellow)]">{{ __('publik.navigasi.pendaftaran') }}</a></li>
                </ul>
            </div>

            {{-- Kolom Kontak Resmi --}}
            <div class="border-t border-[var(--color-hairline-dark)] p-6 sm:p-8 lg:col-span-3 lg:border-t-0">
                <p class="mb-4 font-mono text-[11px] tracking-[0.08em] uppercase text-[var(--color-muted-on-dark)]">
                    {{ __('publik.kaki.kontak_label') }}
                </p>
                <ul class="space-y-2.5 text-sm text-[var(--color-paper-on-dark)]/85">
                    <li>
                        <a href="mailto:ieee.sb@unri.ac.id" class="tautan-editorial hover:text-[var(--color-golden-yellow)]">
                            ieee.sb@unri.ac.id
                        </a>
                    </li>
                    <li>
                        <a href="https://wa.me/6283185116094" target="_blank" rel="noopener noreferrer" class="tautan-editorial hover:text-[var(--color-golden-yellow)]">
                            WhatsApp (+62 831-8511-6094)
                        </a>
                    </li>
                    <li>
                        <a href="https://www.instagram.com/ieee.sb.unri" target="_blank" rel="noopener noreferrer" class="tautan-editorial hover:text-[var(--color-golden-yellow)]">
                            Instagram (@ieee.sb.unri)
                        </a>
                    </li>
                    <li>
                        <a href="https://www.linkedin.com/company/ieee-student-branch-universitas-riau/" target="_blank" rel="noopener noreferrer" class="tautan-editorial hover:text-[var(--color-golden-yellow)]">
                            LinkedIn IEEE SB UNRI
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="flex flex-col justify-between gap-4 border-x border-t border-[var(--color-hairline-dark)] px-6 py-5 font-mono text-xs text-[var(--color-muted-on-dark)] sm:flex-row sm:items-center sm:px-8">
            <span>&copy; {{ date('Y') }} {{ __('publik.singkatan') }}. {{ __('publik.kaki.hak_cipta') }}</span>
            <div class="flex flex-wrap items-center gap-4">
                <span>ieeesb.unri.ac.id</span>
                <a
                    href="{{ route('admin.dashboard') }}"
                    data-akses-admin
                    class="border border-[var(--color-hairline-dark)] px-3 py-1.5 font-mono text-[11px] tracking-[0.08em] uppercase text-[var(--color-paper-on-dark)] transition-colors hover:border-[var(--color-golden-yellow)] hover:text-[var(--color-golden-yellow)]"
                >
                    {{ __('publik.kaki.panel_admin') }}
                </a>
            </div>
        </div>
    </div>
</footer>
