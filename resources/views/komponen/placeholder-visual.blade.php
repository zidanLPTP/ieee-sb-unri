@props([
    'rasio' => '16/9',
    'label' => 'VISUAL IEEE SB UNRI',
    'tema' => 'terang',
])

@php
    $isGelap = $tema === 'gelap';
    $kelasLatar = $isGelap
        ? 'bg-[#1E2046] border-[var(--color-hairline-dark)] text-[var(--color-muted-on-dark)]'
        : 'bg-[var(--color-surface-subtle)] border-[var(--color-hairline-light)] text-[var(--color-ink-muted)]';
    $warnaGaris = $isGelap ? 'rgba(248, 247, 244, 0.08)' : 'rgba(38, 39, 78, 0.08)';
    $aspectClass = match ($rasio) {
        '3/4' => 'aspect-[3/4]',
        '4/3' => 'aspect-[4/3]',
        '1/1' => 'aspect-square',
        default => 'aspect-video',
    };
@endphp

<div {{ $attributes->merge(['class' => "relative overflow-hidden border {$aspectClass} {$kelasLatar}"]) }}>
    {{-- Garis silang teknis sangat tipis --}}
    <svg
        aria-hidden="true"
        class="pointer-events-none absolute inset-0 h-full w-full"
        preserveAspectRatio="none"
        viewBox="0 0 100 100"
    >
        <line x1="0" y1="0" x2="100" y2="100" stroke="{{ $warnaGaris }}" stroke-width="0.4" />
        <line x1="100" y1="0" x2="0" y2="100" stroke="{{ $warnaGaris }}" stroke-width="0.4" />
    </svg>

    {{-- Penanda sudut teknis --}}
    <span aria-hidden="true" class="absolute top-3 left-3 h-2.5 w-2.5 border-t border-l border-current opacity-40"></span>
    <span aria-hidden="true" class="absolute top-3 right-3 h-2.5 w-2.5 border-t border-r border-current opacity-40"></span>
    <span aria-hidden="true" class="absolute bottom-3 left-3 h-2.5 w-2.5 border-b border-l border-current opacity-40"></span>
    <span aria-hidden="true" class="absolute right-3 bottom-3 h-2.5 w-2.5 border-r border-b border-current opacity-40"></span>

    <div class="relative z-10 flex h-full w-full flex-col items-center justify-center p-6 text-center">
        <span class="mb-2 font-mono text-[10px] tracking-[0.12em] uppercase opacity-75">
            RATIO {{ $rasio }}
        </span>
        <span class="font-mono text-xs tracking-[0.08em] uppercase">
            {{ $label }}
        </span>
    </div>
</div>
