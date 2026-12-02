@php
    $localeAktif = app()->getLocale();
@endphp

<footer class="border-t border-[var(--color-hairline-dark)] bg-[var(--color-midnight-blue)] text-[var(--color-paper-on-dark)] lg:pl-12">
    <div class="mx-auto max-w-7xl px-5 py-16 sm:px-8">
        <div class="grid gap-12 lg:grid-cols-12">
            {{-- Kolom Identitas & Sekretariat --}}
            <div class="lg:col-span-5">
                <p class="mb-3 font-mono text-xs tracking-[0.1em] uppercase text-[var(--color-golden-yellow)]">
                    {{ __('publik.afiliasi') }}
                </p>
                <h2 class="font-display text-3xl text-[var(--color-paper-on-dark)]">
                    {{ __('publik.nama_organisasi') }}
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-[var(--color-muted-on-dark)]">
                    {{ __('publik.slogan') }}
                </p>

                <div class="mt-8 border-t border-[var(--color-hairline-dark)] pt-5">
                    <p class="mb-2 font-mono text-[11px] tracking-[0.08em] uppercase text-[var(--color-muted-on-dark)]">
                        {{ __('publik.kaki.sekretariat_label') }}
                    </p>
                    <p class="max-w-md text-sm leading-relaxed text-[var(--color-paper-on-dark)]/90">
                        {{ __('publik.kaki.sekretariat_alamat') }}
                    </p>
                </div>
            </div>

            {{-- Kolom Navigasi Cepat --}}
            <div class="lg:col-span-3 lg:col-start-7">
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
            <div class="lg:col-span-3">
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

        <div class="mt-14 flex flex-col justify-between gap-4 border-t border-[var(--color-hairline-dark)] pt-6 font-mono text-xs text-[var(--color-muted-on-dark)] sm:flex-row sm:items-center">
            <span>&copy; {{ date('Y') }} {{ __('publik.singkatan') }}. {{ __('publik.kaki.hak_cipta') }}</span>
            <span>ieeesb.unri.ac.id</span>
        </div>
    </div>
</footer>
