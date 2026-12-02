@props([
    'judul' => 'Admin Panel | IEEE SB UNRI',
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
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $judul }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body
    x-data="{ sidebarTerbuka: false }"
    class="min-h-screen overflow-x-hidden bg-[var(--color-paper)] text-[var(--color-ink)]"
>
    <div class="flex min-h-screen w-full overflow-x-hidden">
        {{-- Backdrop Sidebar Mobile --}}
        <div
            x-show="sidebarTerbuka"
            x-cloak
            @click="sidebarTerbuka = false"
            class="fixed inset-0 z-40 bg-[var(--color-midnight-blue)]/60 lg:hidden"
        ></div>

        {{-- Sidebar Deep Navy --}}
        <aside
            :class="sidebarTerbuka ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col justify-between border-r border-[var(--color-hairline-dark)] bg-[var(--color-midnight-blue)] text-[var(--color-paper-on-dark)] transition-transform duration-200 lg:static"
        >
            <div>
                <div class="flex h-16 items-center justify-between border-b border-[var(--color-hairline-dark)] px-6">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center border border-[var(--color-golden-yellow)] font-mono text-xs font-semibold text-[var(--color-golden-yellow)]">
                            SB
                        </span>
                        <span class="font-mono text-xs tracking-[0.08em] uppercase text-[var(--color-paper-on-dark)]">
                            CMS Admin
                        </span>
                    </a>
                    <button
                        type="button"
                        @click="sidebarTerbuka = false"
                        class="text-xs text-[var(--color-muted-on-dark)] lg:hidden"
                    >
                        Tutup
                    </button>
                </div>

                <nav aria-label="Menu Admin" class="space-y-1 p-4">
                    @foreach ($menuAdmin as $index => $item)
                        <a
                            href="{{ route($item['route']) }}"
                            class="flex items-center justify-between border-l-2 px-3 py-2.5 text-sm transition-colors {{ $item['aktif'] ? 'border-[var(--color-golden-yellow)] bg-[#1E2046] font-semibold text-[var(--color-golden-yellow)]' : 'border-transparent text-[var(--color-muted-on-dark)] hover:bg-[#1E2046]/60 hover:text-[var(--color-paper-on-dark)]' }}"
                        >
                            <span>{{ $item['label'] }}</span>
                            <span class="font-mono text-[10px] opacity-60">0{{ $index + 1 }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="space-y-3 border-t border-[var(--color-hairline-dark)] p-4">
                <a
                    href="{{ route('id.beranda') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="block border border-[var(--color-hairline-dark)] px-3 py-2 text-center font-mono text-[11px] uppercase text-[var(--color-paper-on-dark)] hover:border-[var(--color-golden-yellow)] hover:text-[var(--color-golden-yellow)]"
                >
                    Lihat Situs Publik
                </a>

                <form method="POST" action="{{ route('admin.keluar') }}">
                    @csrf
                    <button
                        type="submit"
                        class="w-full border border-[var(--color-hairline-dark)] px-3 py-2 font-mono text-[11px] uppercase text-[var(--color-muted-on-dark)] transition-colors hover:border-[var(--color-status-error)] hover:text-[var(--color-paper-on-dark)]"
                    >
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        {{-- Area Konten Utama --}}
        <div class="flex min-w-0 flex-1 flex-col overflow-x-hidden">
            <header class="flex h-16 items-center justify-between border-b border-[var(--color-hairline-light)] bg-[var(--color-surface)] px-4 sm:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <button
                        type="button"
                        @click="sidebarTerbuka = true"
                        data-tombol-menu-admin
                        aria-label="Buka menu admin"
                        class="shrink-0 border border-[var(--color-hairline-light)] px-3 py-1.5 font-mono text-xs text-[var(--color-deep-navy)] lg:hidden"
                    >
                        Menu
                    </button>
                    <h1 class="truncate font-display text-xl text-[var(--color-deep-navy)] sm:text-2xl">{{ $judul }}</h1>
                </div>

                <span class="hidden font-mono text-xs text-[var(--color-ink-muted)] sm:inline">
                    {{ auth()->user()?->nama ?? 'Admin' }}
                </span>
            </header>

            <main class="min-w-0 flex-1 overflow-x-hidden p-4 sm:p-8">
                @if (session('sukses'))
                    <div class="mb-6 flex items-center gap-3 border border-[var(--color-status-success)]/40 bg-[var(--color-surface)] px-4 py-3 text-sm text-[var(--color-status-success)]">
                        <span class="h-1.5 w-1.5 bg-[var(--color-status-success)]"></span>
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
            </main>
        </div>
    </div>
</body>
</html>
