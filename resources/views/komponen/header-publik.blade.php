@php
    $localeAktif = app()->getLocale();
    $menuUtama = [
        ['label' => __('publik.navigasi.beranda'), 'url' => route("{$localeAktif}.beranda"), 'aktif' => request()->routeIs("{$localeAktif}.beranda")],
        ['label' => __('publik.navigasi.tentang'), 'url' => route("{$localeAktif}.tentang"), 'aktif' => request()->routeIs("{$localeAktif}.tentang")],
        ['label' => __('publik.navigasi.acara'), 'url' => route("{$localeAktif}.acara.indeks"), 'aktif' => request()->routeIs("{$localeAktif}.acara.*")],
        ['label' => __('publik.navigasi.berita'), 'url' => route("{$localeAktif}.berita.indeks"), 'aktif' => request()->routeIs("{$localeAktif}.berita.*")],
        ['label' => __('publik.navigasi.galeri'), 'url' => route("{$localeAktif}.galeri"), 'aktif' => request()->routeIs("{$localeAktif}.galeri")],
    ];
    $pendaftaranAktif = request()->routeIs("{$localeAktif}.pendaftaran");
@endphp

<header
    x-data="{ menuTerbuka: false }"
    class="sticky top-0 z-40 border-b border-[var(--color-hairline-light)] bg-[var(--color-paper)]/95 backdrop-blur-md"
>
    <div class="mx-auto flex h-16 max-w-7xl items-stretch justify-between px-4 sm:px-8">
        {{-- Zona 1: Identitas Logo Kiri --}}
        @php
            $urlLogoGelap = \App\Support\AsetStatis::url('logo_gelap');
        @endphp
        <a
            href="{{ route("{$localeAktif}.beranda") }}"
            aria-label="{{ __('publik.nama_organisasi') }}"
            class="flex items-center gap-3 border-r border-[var(--color-hairline-light)] pr-5 text-[var(--color-midnight-blue)] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[var(--color-steel-blue)] sm:pr-7"
        >
            @if ($urlLogoGelap)
                <img
                    src="{{ $urlLogoGelap }}"
                    alt="{{ __('publik.singkatan') }}"
                    class="h-9 w-auto shrink-0 object-contain"
                >
            @else
                <span class="flex h-8 w-8 items-center justify-center border border-[var(--color-midnight-blue)] font-mono text-xs font-semibold">
                    SB
                </span>
                <span class="flex flex-col leading-tight">
                    <span class="font-display text-sm font-bold tracking-tight text-[var(--color-midnight-blue)]">
                        IEEE SB
                    </span>
                    <span class="font-mono text-[10px] tracking-[0.06em] uppercase text-[var(--color-ink-muted)]">
                        Universitas Riau
                    </span>
                </span>
            @endif
        </a>

        {{-- Zona 2: Menu Navigasi Tengah (Desktop) --}}
        <nav aria-label="Navigasi Utama" class="hidden flex-1 items-center justify-center gap-2 px-4 md:flex">
            @foreach ($menuUtama as $item)
                <a
                    href="{{ $item['url'] }}"
                    class="px-3.5 py-2 font-mono text-xs tracking-[0.06em] uppercase transition-colors duration-200 {{ $item['aktif'] ? 'bg-[var(--color-midnight-blue)] font-semibold text-[var(--color-paper-on-dark)]' : 'text-[var(--color-ink-muted)] hover:text-[var(--color-midnight-blue)]' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        {{-- Zona 3 & 4: Pengalih Bahasa ID/EN + Tombol CTA Persegi Tajam --}}
        <div class="flex items-stretch">
            <div
                aria-label="{{ __('publik.navigasi.pengalih_bahasa') }}"
                class="flex items-center border-l border-[var(--color-hairline-light)] px-2 font-mono text-xs sm:px-4"
            >
                <a
                    href="{{ ruteBahasaLain('id') }}"
                    data-lang-switch="id"
                    class="flex min-h-[44px] min-w-[38px] items-center justify-center px-2 py-1 transition-colors sm:min-h-0 sm:min-w-0 {{ $localeAktif === 'id' ? 'bg-[var(--color-midnight-blue)] font-semibold text-[var(--color-paper-on-dark)]' : 'text-[var(--color-ink-muted)] hover:text-[var(--color-midnight-blue)]' }}"
                >
                    ID
                </a>
                <a
                    href="{{ ruteBahasaLain('en') }}"
                    data-lang-switch="en"
                    class="flex min-h-[44px] min-w-[38px] items-center justify-center px-2 py-1 transition-colors sm:min-h-0 sm:min-w-0 {{ $localeAktif === 'en' ? 'bg-[var(--color-midnight-blue)] font-semibold text-[var(--color-paper-on-dark)]' : 'text-[var(--color-ink-muted)] hover:text-[var(--color-midnight-blue)]' }}"
                >
                    EN
                </a>
            </div>

            <a
                href="{{ route("{$localeAktif}.pendaftaran") }}"
                class="hidden items-center border-l border-[var(--color-hairline-light)] px-5 font-mono text-xs font-semibold tracking-[0.08em] uppercase transition-colors md:flex {{ $pendaftaranAktif ? 'bg-[var(--color-golden-yellow)] text-[var(--color-midnight-blue)]' : 'bg-[var(--color-midnight-blue)] text-[var(--color-golden-yellow)] hover:bg-[var(--color-deep-navy)]' }}"
            >
                {{ __('publik.navigasi.pendaftaran') }}
            </a>

            <button
                type="button"
                @click="menuTerbuka = !menuTerbuka"
                :aria-expanded="menuTerbuka.toString()"
                aria-label="{{ __('publik.navigasi.buka_menu') }}"
                class="flex min-h-[44px] min-w-[44px] items-center justify-center border-l border-[var(--color-hairline-light)] px-3 text-[var(--color-midnight-blue)] md:hidden"
            >
                <svg x-show="!menuTerbuka" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                    <path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="square" />
                </svg>
                <svg x-show="menuTerbuka" x-cloak class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                    <path d="M6 6l12 12M18 6l-12 12" stroke-linecap="square" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Drawer Mobile --}}
    <div
        x-show="menuTerbuka"
        x-transition
        x-cloak
        class="border-t border-[var(--color-hairline-light)] bg-[var(--color-surface)] px-5 py-4 md:hidden"
    >
        <nav aria-label="Navigasi Mobile" class="flex flex-col divide-y divide-[var(--color-hairline-light)]">
            @foreach ($menuUtama as $item)
                <a
                    href="{{ $item['url'] }}"
                    @click="menuTerbuka = false"
                    class="py-3 font-mono text-xs uppercase tracking-[0.06em] {{ $item['aktif'] ? 'font-semibold text-[var(--color-midnight-blue)]' : 'text-[var(--color-ink-muted)]' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
            <a
                href="{{ route("{$localeAktif}.pendaftaran") }}"
                @click="menuTerbuka = false"
                class="mt-3 bg-[var(--color-midnight-blue)] px-4 py-3 text-center font-mono text-xs font-semibold uppercase tracking-[0.08em] text-[var(--color-golden-yellow)]"
            >
                {{ __('publik.navigasi.pendaftaran') }}
            </a>
        </nav>
    </div>
</header>
