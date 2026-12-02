@php
    $localeAktif = app()->getLocale();
@endphp

<x-tata-letak::publik :judul="$judulHalaman">
    <section
        id="halaman-utama"
        data-scrollspy-id="halaman-utama"
        data-tema="terang"
        class="bg-[var(--color-paper)]"
    >
        <div class="mx-auto max-w-7xl px-5 py-20 sm:px-8 lg:py-24">
            <x-kepala-seksi
                nomor="01"
                :label="$labelSeksi"
                :judul="$judulHalaman"
                tema="terang"
            />

            <div class="grid gap-12 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <p class="max-w-[65ch] text-base leading-relaxed text-[var(--color-ink-muted)]">
                        {{ $ringkasan }}
                    </p>
                </div>
                <div class="lg:col-span-5">
                    <x-placeholder-visual
                        rasio="16/9"
                        :label="$labelSeksi"
                        tema="terang"
                    />
                </div>
            </div>
        </div>
    </section>
</x-tata-letak::publik>
