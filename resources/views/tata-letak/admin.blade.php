@props([
    'judul' => 'Admin Panel | IEEE SB UNRI',
    'seksiScrollspy' => [],
])

@php
    $menuAdmin = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'aktif' => request()->routeIs('admin.dashboard')],
        ['label' => 'Acara', 'route' => 'admin.acara.index', 'aktif' => request()->routeIs('admin.acara.*')],
        ['label' => 'Berita', 'route' => 'admin.berita.index', 'aktif' => request()->routeIs('admin.berita.*')],
        ['label' => 'Galeri', 'route' => 'admin.galeri.index', 'aktif' => request()->routeIs('admin.galeri.*')],
        ['label' => 'Kepengurusan', 'route' => 'admin.kepengurusan.indeks', 'aktif' => request()->routeIs('admin.kepengurusan.*')],
        ['label' => 'Mitra / Partner', 'route' => 'admin.mitra.index', 'aktif' => request()->routeIs('admin.mitra.*')],
        ['label' => 'Instagram', 'route' => 'admin.instagram.index', 'aktif' => request()->routeIs('admin.instagram.*')],
        ['label' => 'Pengaturan Akun', 'route' => 'admin.akun.edit', 'aktif' => request()->routeIs('admin.akun.*')],
    ];
    $urlLogoTerang = \App\Support\AsetStatis::url('logo_terang');
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $judul }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body
    x-data="{ sidebarTerbuka: false }"
    class="min-h-screen overflow-x-hidden bg-[var(--color-paper)] text-[var(--color-ink)] selection:bg-[var(--color-golden-yellow)] selection:text-[var(--color-midnight-blue)]"
>
    <div class="flex min-h-screen w-full overflow-x-hidden">
        {{-- Backdrop Sidebar Mobile --}}
        <div
            x-show="sidebarTerbuka"
            x-cloak
            @click="sidebarTerbuka = false"
            class="fixed inset-0 z-40 bg-[var(--color-midnight-blue)]/65 backdrop-blur-xs lg:hidden"
        ></div>

        {{-- Sidebar Dark Engineering Studio --}}
        <aside
            :class="sidebarTerbuka ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-50 flex w-64 shrink-0 flex-col justify-between border-r border-[var(--color-hairline-dark)] bg-[var(--color-midnight-blue)] text-[var(--color-paper-on-dark)] transition-transform duration-200 lg:static"
        >
            <div>
                <div class="flex h-16 items-center justify-between border-b border-[var(--color-hairline-dark)] px-6">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                        @if ($urlLogoTerang)
                            <img
                                src="{{ $urlLogoTerang }}"
                                alt="IEEE SB UNRI"
                                class="h-8 w-auto object-contain"
                            >
                        @else
                            <span class="flex h-8 w-8 items-center justify-center border border-[var(--color-golden-yellow)] bg-[var(--color-deep-navy)] font-mono text-xs font-semibold text-[var(--color-golden-yellow)]">
                                SB
                            </span>
                            <span class="flex flex-col leading-tight">
                                <span class="font-display text-xs font-bold tracking-tight text-[var(--color-paper-on-dark)]">
                                    IEEE SB UNRI
                                </span>
                                <span class="font-mono text-[10px] tracking-[0.08em] uppercase text-[var(--color-muted-on-dark)]">
                                    Studio CMS
                                </span>
                            </span>
                        @endif
                    </a>
                    <button
                        type="button"
                        @click="sidebarTerbuka = false"
                        class="border border-[var(--color-hairline-dark)] px-2 py-1 font-mono text-[10px] uppercase text-[var(--color-muted-on-dark)] hover:text-[var(--color-paper-on-dark)] lg:hidden"
                    >
                        Tutup
                    </button>
                </div>

                <nav aria-label="Menu Admin" class="divide-y divide-[var(--color-hairline-dark)] border-b border-[var(--color-hairline-dark)]">
                    @foreach ($menuAdmin as $index => $item)
                        <a
                            href="{{ route($item['route']) }}"
                            class="flex items-center justify-between border-l-2 px-6 py-3.5 text-sm transition-colors {{ $item['aktif'] ? 'border-[var(--color-golden-yellow)] bg-[var(--color-deep-navy)] font-semibold text-[var(--color-golden-yellow)]' : 'border-transparent text-[var(--color-muted-on-dark)] hover:bg-[var(--color-deep-navy)]/60 hover:text-[var(--color-paper-on-dark)]' }}"
                        >
                            <span>{{ $item['label'] }}</span>
                            <span class="font-mono text-[10px] tracking-[0.08em] opacity-65">0{{ $index + 1 }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="space-y-2.5 border-t border-[var(--color-hairline-dark)] p-4">
                <a
                    href="{{ route('id.beranda') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="block border border-[var(--color-hairline-dark)] px-3 py-2.5 text-center font-mono text-[11px] tracking-[0.06em] uppercase text-[var(--color-paper-on-dark)] transition-colors hover:border-[var(--color-golden-yellow)] hover:text-[var(--color-golden-yellow)]"
                >
                    Lihat Situs Publik &rarr;
                </a>

                <form method="POST" action="{{ route('admin.keluar') }}">
                    @csrf
                    <button
                        type="submit"
                        class="w-full border border-[var(--color-hairline-dark)] px-3 py-2.5 font-mono text-[11px] tracking-[0.06em] uppercase text-[var(--color-muted-on-dark)] transition-colors hover:border-[var(--color-status-error)] hover:text-[var(--color-paper-on-dark)]"
                    >
                        Keluar Sesi
                    </button>
                </form>
            </div>
        </aside>

        {{-- Area Konten Utama --}}
        <div class="relative flex min-w-0 flex-1 flex-col overflow-x-hidden">
            <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-[var(--color-hairline-light)] bg-[var(--color-surface)]/95 px-4 backdrop-blur-md sm:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <button
                        type="button"
                        @click="sidebarTerbuka = true"
                        data-tombol-menu-admin
                        aria-label="Buka menu admin"
                        class="shrink-0 border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-1.5 font-mono text-xs uppercase text-[var(--color-deep-navy)] lg:hidden"
                    >
                        Menu
                    </button>
                    <h1 class="truncate font-display text-lg font-bold tracking-tight text-[var(--color-deep-navy)] sm:text-2xl">{{ $judul }}</h1>
                </div>

                <div class="flex shrink-0 items-center gap-4">
                    <span class="hidden border-l border-[var(--color-hairline-light)] pl-4 font-mono text-xs text-[var(--color-ink-muted)] sm:inline">
                        {{ auth()->user()?->nama ?? 'Admin' }}
                    </span>
                </div>
            </header>

            <main class="min-w-0 flex-1 overflow-x-hidden {{ ! empty($seksiScrollspy) ? 'xl:pr-56' : '' }}">
                <div data-kontainer-admin class="mx-auto w-full max-w-5xl px-6 py-6 lg:px-10 lg:py-8">
                    @if (session('sukses'))
                        <div class="mb-6 flex items-center gap-3 border border-[var(--color-status-success)]/40 bg-[var(--color-surface)] px-4 py-3 text-sm text-[var(--color-status-success)]">
                            <span class="h-1.5 w-1.5 shrink-0 bg-[var(--color-status-success)]"></span>
                            <span>{{ session('sukses') }}</span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-6 border border-[var(--color-status-error)]/40 bg-[var(--color-surface)] px-4 py-3 text-sm text-[var(--color-status-error)]">
                            <p class="font-semibold">Mohon periksa kembali isian formulir:</p>
                            <ul class="mt-1.5 list-disc pl-5 text-xs">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{ $slot }}
                </div>
            </main>

            <x-navigasi-scrollspy :seksi="$seksiScrollspy" tema-awal="terang" />
        </div>
    </div>
</body>
</html>
