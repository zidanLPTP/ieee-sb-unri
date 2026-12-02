@props([
    'judul' => '',
    'konteks' => '',
    'tema' => 'terang',
    'tataLetak' => 'sejajar',
])

@php
    $isGelap = $tema === 'gelap';
    $warnaGaris = $isGelap ? 'border-[var(--color-hairline-dark)]' : 'border-[var(--color-hairline-light)]';
    $warnaJudul = $isGelap ? 'text-[var(--color-paper-on-dark)]' : 'text-[var(--color-deep-navy)]';
    $warnaKonteks = $isGelap ? 'text-[var(--color-muted-on-dark)]' : 'text-[var(--color-ink-muted)]';
@endphp

<div {{ $attributes->merge(['class' => "mb-12 border-b pb-6 {$warnaGaris}"]) }}>
    @if ($tataLetak === 'sejajar' && $konteks !== '')
        <div class="grid items-end gap-4 lg:grid-cols-12">
            <h2 class="judul-seksi lg:col-span-7 {{ $warnaJudul }}">
                {{ $judul }}
            </h2>
            <p class="text-sm leading-relaxed lg:col-span-5 lg:text-right {{ $warnaKonteks }}">
                {{ $konteks }}
            </p>
        </div>
    @else
        <h2 class="judul-seksi {{ $warnaJudul }}">
            {{ $judul }}
        </h2>
        @if ($konteks !== '')
            <p class="mt-3 max-w-[65ch] text-sm leading-relaxed {{ $warnaKonteks }}">
                {{ $konteks }}
            </p>
        @endif
    @endif
</div>
