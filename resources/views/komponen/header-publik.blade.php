@php
    $localeAktif = app()->getLocale();
    $menuUtama = [
        ['label' => __('publik.navigasi.beranda'), 'url' => route("{$localeAktif}.beranda"), 'aktif' => request()->routeIs("{$localeAktif}.beranda")],
        ['label' => __('publik.navigasi.tentang'), 'url' => route("{$localeAktif}.tentang"), 'aktif' => request()->routeIs("{$localeAktif}.tentang")],
        ['label' => __('publik.navigasi.acara'), 'url' => route("{$localeAktif}.acara.indeks"), 'aktif' => request()->routeIs("{$localeAktif}.acara.*")],
        ['label' => __('publik.navigasi.berita'), 'url' => route("{$localeAktif}.berita.indeks"), 'aktif' => request()->routeIs("{$localeAktif}.berita.*")],
        ['label' => __('publik.navigasi.galeri'), 'url' => route("{$localeAktif}.galeri"), 'aktif' => request()->routeIs("{$localeAktif}.galeri")],
        ['label' => __('publik.navigasi.pendaftaran'), 'url' => route("{$localeAktif}.pendaftaran"), 'aktif' => request()->routeIs("{$localeAktif}.pendaftaran")],
    ];
@endphp

<header
    x-data="{ menuTerbuka: false }"
    class="sticky top-0 z-40 border-b border-[var(--color-hairline-light)] bg-[var(--color-paper)]/95 backdrop-blur-md lg:pl-12"
>
    <div class="mx-auto flex h-18 max-w-7xl items-center justify-between px-5 sm:px-8">
        {{-- Identitas Logo Editorial --}}
        <a
            href="{{ route("{$localeAktif}.beranda") }}"
            class="flex items-center gap-3 text-[var(--color-midnight-blue)] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[var(--color-steel-blue)]"
        >
            <span class="flex h-9 w-9 items-center justify-center border border-[var(--color-deep-navy)] bg-[var(--color-midnight-blue)] font-mono text-xs font-semibold tracking-wider text-[var(--color-golden-yellow)]">
                SB
            </span>
            <span class="flex flex-col leading-tight">
                <span class="font-sans text-sm font-semibold tracking-tight text-[var(--color-midnight-blue)]">
                    {{ __('publik.singkatan') }}
                </span>
                <span class="font-mono text-[10px] tracking-[0.08em] uppercase text-[var(--color-ink-muted)]">
                    Universitas Riau
                </span>
            </span>
        </a>

        {{-- Navigasi Desktop --}}
        <nav aria-label="Navigasi Utama" class="hidden items-center gap-7 md:flex">
            @foreach ($menuUtama as $item)
                <a
                    href="{{ $item['url'] }}"
                    class="tautan-editorial text-sm transition-colors duration-200 {{ $item['aktif'] ? 'font-semibold text-[var(--color-midnight-blue)]' : 'font-normal text-[var(--color-ink-muted)] hover:text-[var(--color-midnight-blue)]' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        {{-- Pengalih Bahasa ID / EN + Tombol Drawer Mobile --}}
        <div class="flex items-center gap-4">
            <div
                aria-label="{{ __('publik.navigasi.pengalih_bahasa') }}"
                class="flex items-center border border-[var(--color-hairline-light)] font-mono text-xs"
            >
                <a
                    href="{{ ruteBahasaLain('id') }}"
                    data-lang-switch="id"
                    class="px-2.5 py-1.5 transition-colors {{ $localeAktif === 'id' ? 'bg-[var(--color-midnight-blue)] font-semibold text-[var(--color-paper-on-dark)]' : 'text-[var(--color-ink-muted)] hover:text-[var(--color-midnight-blue)]' }}"
                >
                    ID
                </a>
                <span class="h-4 w-px bg-[var(--color-hairline-light)]"></span>
                <a
                    href="{{ ruteBahasaLain('en') }}"
                    data-lang-switch="en"
                    class="px-2.5 py-1.5 transition-colors {{ $localeAktif === 'en' ? 'bg-[var(--color-midnight-blue)] font-semibold text-[var(--color-paper-on-dark)]' : 'text-[var(--color-ink-muted)] hover:text-[var(--color-midnight-blue)]' }}"
                >
                    EN
                </a>
            </div>

            <button
                type="button"
                @click="menuTerbuka = !menuTerbuka"
                :aria-expanded="menuTerbuka.toString()"
                aria-label="{{ __('publik.navigasi.buka_menu') }}"
                class="flex h-9 w-9 items-center justify-center border border-[var(--color-hairline-light)] text-[var(--color-midnight-blue)] md:hidden"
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
            @foreach ($menuUtama as $index => $item)
                <a
                    href="{{ $item['url'] }}"
                    @click="menuTerbuka = false"
                    class="flex items-center justify-between py-3 text-sm {{ $item['aktif'] ? 'font-semibold text-[var(--color-midnight-blue)]' : 'text-[var(--color-ink-muted)]' }}"
                >
                    <span>{{ $item['label'] }}</span>
                    <span class="font-mono text-[11px] opacity-60">0{{ $index + 1 }}</span>
                </a>
            @endforeach
        </nav>
    </div>
</header>
