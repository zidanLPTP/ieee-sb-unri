@php
    $localeAktif = app()->getLocale();
    $judulBerita = $berita->teksBilingual('judul', $localeAktif) ?? '';
    $gambarUrl = $media->url($berita->gambar_path);
@endphp

<x-tata-letak::publik :judul="$judulBerita . ' | ' . __('publik.singkatan')">
    <article class="bg-[var(--color-paper)]">
        <div class="mx-auto max-w-5xl px-5 py-16 sm:px-8 lg:py-24">
            <div class="mb-8">
                <a
                    href="{{ route("{$localeAktif}.berita.indeks") }}"
                    class="tautan-editorial font-mono text-xs tracking-[0.08em] uppercase text-[var(--color-ink-muted)] hover:text-[var(--color-deep-navy)]"
                >
                    &larr; {{ __('publik.berita.kembali') }}
                </a>
            </div>

            <p class="font-mono text-xs tracking-[0.08em] uppercase text-[var(--color-muted-gold)]">
                {{ $berita->diterbitkan_pada?->format('d M Y') }} &middot; {{ $berita->penulis }}
            </p>
            <h1 class="judul-seksi mt-3 text-[var(--color-deep-navy)]">
                {{ $judulBerita }}
            </h1>

            <div class="mt-8">
                @if ($gambarUrl)
                    <img
                        src="{{ $gambarUrl }}"
                        alt="{{ $judulBerita }}"
                        class="aspect-video w-full border border-[var(--color-hairline-light)] object-cover"
                    >
                @else
                    <x-placeholder-visual
                        rasio="16/9"
                        label="SAMPUL ARTIKEL"
                        tema="terang"
                    />
                @endif
            </div>

            <div data-reveal-konten class="mt-10 max-w-[65ch] space-y-5 text-base leading-relaxed text-[var(--color-ink)]">
                {!! nl2br(e($berita->teksBilingual('isi', $localeAktif) ?? '')) !!}
            </div>

            @if ($rekomendasi->isNotEmpty())
                <section class="mt-20 border-t border-[var(--color-hairline-light)] pt-12">
                    <h2 class="mb-8 font-mono text-xs tracking-[0.1em] uppercase text-[var(--color-muted-gold)]">
                        {{ __('publik.berita.rekomendasi') }}
                    </h2>
                    <div data-reveal-konten class="grid gap-8 md:grid-cols-3">
                        @foreach ($rekomendasi as $item)
                            <article class="border-t border-[var(--color-hairline-light)] pt-4">
                                <p class="font-mono text-[11px] text-[var(--color-ink-muted)]">
                                    {{ $item->diterbitkan_pada?->format('d M Y') }}
                                </p>
                                <h3 class="mt-1.5 font-display text-xl text-[var(--color-deep-navy)]">
                                    <a
                                        href="{{ route("{$localeAktif}.berita.detail", ['slug' => $item->slug]) }}"
                                        class="tautan-editorial hover:text-[var(--color-steel-blue)]"
                                    >
                                        {{ $item->teksBilingual('judul', $localeAktif) }}
                                    </a>
                                </h3>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </article>
</x-tata-letak::publik>
