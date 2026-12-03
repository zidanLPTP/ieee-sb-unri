@props([
    'seksi' => [],
    'temaAwal' => 'gelap',
])

{{-- Panel Kanan Melayang: Transparan saat Idle, Frosted Glass & Penggaris 0-100 Penuh saat Hover --}}
<aside
    data-scrollspy-nav
    data-hover="false"
    data-tema-aktif="{{ $temaAwal }}"
    aria-label="{{ __('publik.scrollspy.judul_panel') }}"
    class="pointer-events-none fixed top-16 right-0 bottom-0 z-30 hidden select-none xl:flex"
>
    {{-- Lapisan Frosted Blur: Sepenuhnya Nonaktif (none/transparent) saat Idle, Aktif Lembut saat Hover --}}
    <div
        data-scrollspy-backdrop
        aria-hidden="true"
        class="pointer-events-none absolute inset-y-0 right-0 -left-14 hidden transition-opacity duration-200"
        style="-webkit-mask-image: linear-gradient(to left, black 68%, transparent 100%); mask-image: linear-gradient(to left, black 68%, transparent 100%);"
    ></div>

    {{-- State Idle: 1 Elemen Kontinu per Seksi (Horizontal Bawah -> Vertikal -> Horizontal Atas) --}}
    @if (! empty($seksi))
        <nav
            data-scrollspy-idle
            class="pointer-events-none relative z-10 h-full w-52 overflow-visible pr-4 transition-opacity duration-200"
        >
            @foreach ($seksi as $index => $item)
                <a
                    href="#{{ $item['id'] }}"
                    data-scrollspy-target="{{ $item['id'] }}"
                    data-scrollspy-index="{{ $index }}"
                    aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                    style="top: 0px; right: 16px;"
                    class="pointer-events-auto group absolute flex items-center justify-end gap-2 whitespace-nowrap text-right leading-tight tracking-wide transition-colors duration-200 motion-reduce:transition-none hover:opacity-100 {{ $index === 0 ? 'text-sm font-bold opacity-100' : 'text-[11px] font-normal opacity-50' }}"
                >
                    <span
                        data-scrollspy-label
                        style="transform-origin: right center;"
                        class="inline-block will-change-transform motion-reduce:transition-none"
                    >{{ $item['label'] }}</span>
                    <span
                        data-scrollspy-garis
                        style="transform-origin: right center;"
                        class="h-px shrink-0 bg-current transition-[opacity,transform,width] duration-150 motion-reduce:transition-none {{ $index === 0 ? 'w-5' : 'w-2.5 group-hover:w-4' }}"
                    ></span>
                </a>
            @endforeach
        </nav>

        {{-- State Hover: Daftar Seksi Proporsional Sepanjang Tinggi Rel Kanan --}}
        <nav
            data-scrollspy-proporsional
            class="pointer-events-none relative z-10 hidden h-full w-48 py-5 pr-3"
        >
            @foreach ($seksi as $item)
                <a
                    href="#{{ $item['id'] }}"
                    data-scrollspy-prop-target="{{ $item['id'] }}"
                    aria-current="false"
                    class="pointer-events-auto absolute right-3 flex -translate-y-1/2 items-center justify-end gap-2 text-right text-[11px] leading-none tracking-wide text-[var(--color-muted-on-dark)] opacity-65 transition-colors duration-200 hover:opacity-100"
                    style="top: 0%"
                >
                    <span class="whitespace-nowrap">{{ $item['label'] }}</span>
                    <span class="h-px w-3 bg-current opacity-50"></span>
                </a>
            @endforeach
        </nav>
    @endif

    {{-- Jalur Penggaris Vertikal Kanan (Membentang Penuh Atas ke Bawah) --}}
    <div
        data-penggaris-kanan
        class="pointer-events-auto relative z-10 flex h-full w-14 flex-col justify-between border-l border-[var(--color-hairline-dark)] py-4 text-[var(--color-muted-on-dark)] transition-colors duration-200"
    >
        {{-- Ticks Ringkas Mode Idle (Kelipatan 10) --}}
        <div data-ticks-idle class="flex h-full flex-col justify-between">
            @for ($i = 0; $i <= 10; $i++)
                <div class="relative flex h-3 w-full items-center justify-start">
                    <span class="h-px w-2.5 bg-current opacity-35"></span>
                    <span class="ml-1.5 font-mono text-[9px] tracking-wider opacity-45">
                        {{ $i * 10 }}
                    </span>
                </div>
            @endfor
        </div>

        {{-- Ticks Rapat Mode Hover (0 sampai 100, Major Tick Setiap Kelipatan 5) --}}
        <div data-ticks-hover class="hidden h-full flex-col justify-between">
            @for ($i = 0; $i <= 100; $i++)
                @php
                    $isMajor = $i % 5 === 0;
                @endphp
                <div class="relative flex h-px w-full items-center justify-start">
                    @if ($isMajor)
                        <span class="h-px w-3.5 bg-current opacity-55"></span>
                        <span
                            data-ruler-num="{{ $i }}"
                            class="ml-1.5 font-mono text-[8px] leading-none tracking-wider opacity-70"
                        >
                            {{ $i }}
                        </span>
                    @else
                        <span class="h-px w-1.5 bg-current opacity-20"></span>
                    @endif
                </div>
            @endfor
        </div>

        {{-- Sorotan Band Posisi Viewport Aktif (Mode Hover) --}}
        <div
            data-viewport-band
            aria-hidden="true"
            class="pointer-events-none absolute right-0 left-0 hidden border-y border-[var(--color-golden-yellow)]/50 bg-[var(--color-golden-yellow)]/10"
            style="top: 0%; height: 15%;"
        ></div>

        {{-- Garis Penunjuk + Angka Persentase Live (000% - 100%) --}}
        <div
            data-scroll-progress-indicator
            class="pointer-events-none absolute right-0 left-0 flex -translate-y-1/2 items-center transition-[top] duration-75"
            style="top: 0%"
        >
            <span class="h-[2px] w-4 bg-[var(--color-golden-yellow)] transition-colors duration-200" data-scroll-progress-tick></span>
            <span
                data-scroll-progress-label
                class="ml-1 bg-[var(--color-midnight-blue)] px-1 font-mono text-[10px] font-semibold tracking-wider text-[var(--color-golden-yellow)] transition-colors duration-200"
            >
                000%
            </span>
        </div>
    </div>

    {{-- Garis Horizontal Kursor Hover --}}
    <div
        data-kursor-garis
        aria-hidden="true"
        class="pointer-events-none absolute right-0 left-0 z-20 hidden h-px bg-[var(--color-golden-yellow)]/75"
        style="top: 0px"
    ></div>
</aside>
