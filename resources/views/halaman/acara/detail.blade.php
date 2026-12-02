@php
    $localeAktif = app()->getLocale();
    $judulAcara = $acara->teksBilingual('judul', $localeAktif) ?? '';
    $posterUrl = $media->url($acara->poster_path);
@endphp

<x-tata-letak::publik :judul="$judulAcara . ' | ' . __('publik.singkatan')">
    <article class="bg-[var(--color-paper)]">
        <div class="mx-auto max-w-7xl px-6 py-16 lg:px-10 lg:py-24">
            <div class="mb-8">
                <a
                    href="{{ route("{$localeAktif}.acara.indeks") }}"
                    class="tautan-editorial font-mono text-xs tracking-[0.08em] uppercase text-[var(--color-ink-muted)] hover:text-[var(--color-deep-navy)]"
                >
                    &larr; {{ __('publik.acara.kembali') }}
                </a>
            </div>

            <div class="grid gap-12 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    @if ($posterUrl)
                        <img
                            src="{{ $posterUrl }}"
                            alt="{{ $judulAcara }}"
                            class="w-full border border-[var(--color-hairline-light)] object-cover"
                        >
                    @else
                        <x-placeholder-visual
                            rasio="3/4"
                            :label="strtoupper($acara->kategori)"
                            tema="terang"
                        />
                    @endif
                </div>

                <div class="lg:col-span-7">
                    <p class="font-mono text-xs tracking-[0.1em] uppercase text-[var(--color-muted-gold)]">
                        {{ strtoupper($acara->kategori) }} &middot; {{ strtoupper($acara->tipe_lokasi) }}
                    </p>
                    <h1 class="judul-seksi mt-3 text-[var(--color-deep-navy)]">
                        {{ $judulAcara }}
                    </h1>

                    <dl class="mt-8 grid gap-4 border-y border-[var(--color-hairline-light)] py-6 sm:grid-cols-2">
                        <div>
                            <dt class="font-mono text-[11px] tracking-[0.08em] uppercase text-[var(--color-ink-muted)]">
                                {{ __('publik.acara.waktu') }}
                            </dt>
                            <dd class="mt-1 font-mono text-sm text-[var(--color-deep-navy)]">
                                {{ $acara->waktu_mulai?->format('d M Y, H:i') }}
                                @if ($acara->waktu_selesai)
                                    – {{ $acara->waktu_selesai->format('H:i') }} WIB
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="font-mono text-[11px] tracking-[0.08em] uppercase text-[var(--color-ink-muted)]">
                                {{ __('publik.acara.lokasi') }}
                            </dt>
                            <dd class="mt-1 text-sm text-[var(--color-deep-navy)]">
                                {{ $acara->lokasi_detail ?? strtoupper($acara->tipe_lokasi) }}
                            </dd>
                        </div>
                    </dl>

                    <div data-reveal-konten class="mt-8 max-w-[65ch] space-y-4 text-base leading-relaxed text-[var(--color-ink)]">
                        {!! nl2br(e($acara->teksBilingual('deskripsi', $localeAktif) ?? '')) !!}
                    </div>

                    @if ($acara->tautan_pendaftaran)
                        <div class="mt-10">
                            <a
                                href="{{ $acara->tautan_pendaftaran }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center border border-[var(--color-midnight-blue)] bg-[var(--color-midnight-blue)] px-6 py-3 font-mono text-xs font-semibold tracking-[0.08em] uppercase text-[var(--color-paper-on-dark)] transition-colors hover:bg-[var(--color-deep-navy)]"
                            >
                                {{ __('publik.aksi.daftar_eksternal') }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </article>
</x-tata-letak::publik>
