@props([
    'seksi' => [],
])

{{-- Panel Kanan Terpadu: Daftar Scrollspy + Penggaris Vertikal Kanan + Indikator Persentase Live --}}
<aside
    data-scrollspy-nav
    data-tema-aktif="gelap"
    aria-label="{{ __('publik.scrollspy.judul_panel') }}"
    class="pointer-events-none fixed top-16 right-0 bottom-0 z-30 hidden items-stretch xl:flex"
>
    {{-- Daftar Scrollspy di sebelah kiri penggaris --}}
    @if (! empty($seksi))
        <div class="pointer-events-auto flex w-40 flex-col justify-start pt-10 pr-4">
            <nav class="space-y-3">
                @foreach ($seksi as $item)
                    <a
                        href="#{{ $item['id'] }}"
                        data-scrollspy-target="{{ $item['id'] }}"
                        aria-current="false"
                        class="group flex items-center justify-end gap-2 text-right text-[11px] leading-tight tracking-wide text-[var(--color-muted-on-dark)] opacity-50 transition-all duration-300 hover:opacity-100"
                    >
                        <span class="truncate">{{ $item['label'] }}</span>
                        <span
                            data-scrollspy-line
                            class="h-px w-2.5 shrink-0 bg-current opacity-40 transition-all duration-300 group-hover:w-4"
                        ></span>
                    </a>
                @endforeach
            </nav>
        </div>
    @endif

    {{-- Penggaris Vertikal Kanan (0 s.d. 100) + Indikator Persentase Live --}}
    <div
        data-penggaris-kanan
        class="relative flex w-14 flex-col justify-between border-l border-[var(--color-hairline-dark)] py-6 transition-colors duration-300"
    >
        @for ($i = 0; $i <= 20; $i++)
            @php
                $isMajor = $i % 2 === 0;
                $angka = $i * 5;
            @endphp
            <div class="relative flex h-3 w-full items-center justify-start">
                @if ($isMajor)
                    <span class="h-px w-3 bg-current opacity-35"></span>
                    <span class="ml-1.5 font-mono text-[9px] tracking-wider opacity-45 select-none">
                        {{ $angka }}
                    </span>
                @else
                    <span class="h-px w-1.5 bg-current opacity-20"></span>
                @endif
            </div>
        @endfor

        {{-- Garis Penunjuk + Angka Persentase Live (00% - 100%) --}}
        <div
            data-scroll-progress-indicator
            class="absolute right-0 left-0 flex -translate-y-1/2 items-center transition-[top] duration-75"
            style="top: 0%"
        >
            <span class="h-[2px] w-4 bg-[var(--color-golden-yellow)] transition-colors duration-300" data-scroll-progress-tick></span>
            <span
                data-scroll-progress-label
                class="ml-1 bg-[var(--color-midnight-blue)] px-1 font-mono text-[10px] font-semibold tracking-wider text-[var(--color-golden-yellow)] transition-colors duration-300"
            >
                00%
            </span>
        </div>
    </div>
</aside>
