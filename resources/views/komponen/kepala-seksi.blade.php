@props([
    'nomor' => '01',
    'label' => '',
    'judul' => '',
    'tema' => 'terang',
])

@php
    $isGelap = $tema === 'gelap';
    $warnaLabel = $isGelap ? 'text-[var(--color-golden-yellow)]' : 'text-[var(--color-muted-gold)]';
    $warnaGaris = $isGelap ? 'border-[var(--color-hairline-dark)]' : 'border-[var(--color-hairline-light)]';
    $warnaJudul = $isGelap ? 'text-[var(--color-paper-on-dark)]' : 'text-[var(--color-deep-navy)]';
@endphp

<div {{ $attributes->merge(['class' => 'mb-10']) }}>
    <div class="mb-4 flex items-center gap-4 border-b pb-3 {{ $warnaGaris }}">
        <span class="font-mono text-xs tracking-[0.08em] uppercase {{ $warnaLabel }}">
            {{ $nomor }} / {{ $label }}
        </span>
    </div>
    @if ($judul !== '')
        <h2 class="judul-seksi {{ $warnaJudul }}">
            {{ $judul }}
        </h2>
    @endif
</div>
