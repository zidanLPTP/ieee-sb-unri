@props([
    'seksi' => [],
])

@if (! empty($seksi))
    <aside
        data-scrollspy-nav
        data-tema-aktif="gelap"
        aria-label="{{ __('publik.scrollspy.judul_panel') }}"
        class="fixed top-28 right-8 z-30 hidden w-44 xl:block"
    >
        <p
            data-scrollspy-heading
            class="mb-4 font-mono text-[10px] tracking-[0.14em] uppercase text-[var(--color-muted-on-dark)] transition-colors duration-300"
        >
            {{ __('publik.scrollspy.judul_panel') }}
        </p>

        <nav class="space-y-2.5">
            @foreach ($seksi as $index => $item)
                @php
                    $nomor = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
                @endphp
                <a
                    href="#{{ $item['id'] }}"
                    data-scrollspy-target="{{ $item['id'] }}"
                    aria-current="false"
                    class="group flex items-center justify-end gap-2.5 text-right text-xs tracking-wide text-[var(--color-muted-on-dark)] opacity-65 transition-all duration-300 hover:opacity-100"
                >
                    <span class="font-mono text-[10px] opacity-60">{{ $nomor }}</span>
                    <span class="truncate">{{ $item['label'] }}</span>
                    <span
                        data-scrollspy-line
                        class="h-px w-3 bg-current opacity-30 transition-all duration-300 group-hover:w-5"
                    ></span>
                </a>
            @endforeach
        </nav>
    </aside>
@endif

{{-- Scroll Progress Indicator di tepi kanan ekstrem --}}
<div
    aria-hidden="true"
    class="pointer-events-none fixed top-24 right-2.5 bottom-12 z-30 hidden flex-col items-center gap-2 sm:flex"
>
    <span
        data-scroll-progress-label
        class="font-mono text-[9px] tracking-widest text-[var(--color-muted-gold)]"
    >
        00%
    </span>
    <div class="relative w-px flex-1 bg-[var(--color-hairline-light)]">
        <div
            data-scroll-progress-bar
            class="w-0.5 -ml-[0.5px] bg-[var(--color-golden-yellow)] transition-[height] duration-75"
            style="height: 0%"
        ></div>
    </div>
</div>
