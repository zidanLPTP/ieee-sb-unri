@props([
    'pengurus',
    'media',
    'tema' => 'terang',
])

@php
    $localeAktif = app()->getLocale();
    $fotoUrl = $media->url($pengurus->foto_path);
    $labelJabatan = $pengurus->teksBilingual('label_jabatan', $localeAktif) ?? strtoupper($pengurus->jabatan);
    $isGelap = $tema === 'gelap';
@endphp

<article class="flex flex-col border {{ $isGelap ? 'border-[var(--color-hairline-dark)] bg-[#1B1C44]' : 'border-[var(--color-hairline-light)] bg-[var(--color-surface)]' }} p-4">
    <div class="overflow-hidden">
        @if ($fotoUrl)
            <img
                src="{{ $fotoUrl }}"
                alt="{{ $pengurus->nama }}"
                loading="lazy"
                class="aspect-[3/4] w-full object-cover"
            >
        @else
            <x-placeholder-visual
                rasio="3/4"
                :label="strtoupper($labelJabatan)"
                :tema="$tema"
            />
        @endif
    </div>

    <div class="mt-4 flex flex-1 flex-col justify-between">
        <div>
            <p class="font-mono text-[11px] tracking-[0.08em] uppercase {{ $isGelap ? 'text-[var(--color-golden-yellow)]' : 'text-[var(--color-muted-gold)]' }}">
                {{ $labelJabatan }}
            </p>
            <h4 class="mt-1.5 font-display text-2xl {{ $isGelap ? 'text-[var(--color-paper-on-dark)]' : 'text-[var(--color-deep-navy)]' }}">
                {{ $pengurus->nama }}
            </h4>
        </div>

        @if ($pengurus->linkedin_url)
            <div class="mt-4 border-t {{ $isGelap ? 'border-[var(--color-hairline-dark)]' : 'border-[var(--color-hairline-light)]' }} pt-3">
                <a
                    href="{{ $pengurus->linkedin_url }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="tautan-editorial font-mono text-[11px] uppercase {{ $isGelap ? 'text-[var(--color-muted-on-dark)] hover:text-[var(--color-golden-yellow)]' : 'text-[var(--color-steel-blue)]' }}"
                >
                    LinkedIn
                </a>
            </div>
        @endif
    </div>
</article>
