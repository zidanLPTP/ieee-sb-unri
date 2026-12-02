@props([
    'kalenderAcara' => [],
])

<div
    x-data="kalenderAcara(@js($kalenderAcara), @js(__('publik.kalender.bulan')))"
    data-kalender-acara
    class="grid border border-[var(--color-hairline-light)] bg-[var(--color-surface)] lg:grid-cols-12 lg:divide-x lg:divide-[var(--color-hairline-light)]"
>
    {{-- Grid Kalender Bulanan --}}
    <div class="p-4 sm:p-6 lg:col-span-7">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4 border-b border-[var(--color-hairline-light)] pb-4">
            <h3 class="font-display text-2xl font-semibold tracking-tight text-[var(--color-deep-navy)]" x-text="judulBulan"></h3>
            <div class="flex items-center border border-[var(--color-hairline-light)] divide-x divide-[var(--color-hairline-light)] font-mono text-xs">
                <button
                    type="button"
                    @click="bulanSebelumnya()"
                    data-kalender-prev
                    class="px-3 py-1.5 text-[var(--color-deep-navy)] transition-colors hover:bg-[var(--color-paper)]"
                >
                    {{ __('publik.kalender.sebelumnya') }}
                </button>
                <button
                    type="button"
                    @click="keBulanIni()"
                    data-kalender-today
                    class="px-3 py-1.5 text-[var(--color-ink-muted)] transition-colors hover:bg-[var(--color-paper)] hover:text-[var(--color-deep-navy)]"
                >
                    {{ __('publik.kalender.bulan_ini') }}
                </button>
                <button
                    type="button"
                    @click="bulanBerikutnya()"
                    data-kalender-next
                    class="px-3 py-1.5 text-[var(--color-deep-navy)] transition-colors hover:bg-[var(--color-paper)]"
                >
                    {{ __('publik.kalender.berikutnya') }}
                </button>
            </div>
        </div>

        <div class="mb-2 grid grid-cols-7 text-center font-mono text-[11px] tracking-[0.08em] uppercase text-[var(--color-ink-muted)]">
            @foreach (__('publik.kalender.hari') as $namaHari)
                <div class="py-2">{{ $namaHari }}</div>
            @endforeach
        </div>

        <div class="grid grid-cols-7 gap-px border border-[var(--color-hairline-light)] bg-[var(--color-hairline-light)]">
            <template x-for="kosong in selKosongAwal" :key="'kosong-' + kosong">
                <div class="h-12 bg-[var(--color-paper)]"></div>
            </template>

            <template x-for="hari in daftarHari" :key="hari.iso">
                <button
                    type="button"
                    @click="pilihTanggal(hari.iso)"
                    :data-tanggal="hari.iso"
                    :data-punya-acara="hari.punyaAcara ? 'true' : 'false'"
                    :class="{
                        'bg-[var(--color-midnight-blue)] text-[var(--color-paper-on-dark)] font-semibold': tanggalTerpilih === hari.iso,
                        'bg-[var(--color-surface)] border-b-2 border-[var(--color-muted-gold)] font-semibold text-[var(--color-deep-navy)]': hari.punyaAcara && tanggalTerpilih !== hari.iso,
                        'bg-[var(--color-surface)] text-[var(--color-ink-muted)] hover:bg-[var(--color-paper)]': !hari.punyaAcara && tanggalTerpilih !== hari.iso,
                    }"
                    class="relative flex h-12 flex-col items-center justify-center font-mono text-xs transition-colors"
                >
                    <span x-text="hari.angka"></span>
                    <span
                        x-show="hari.punyaAcara"
                        class="mt-0.5 h-1.5 w-1.5"
                        :class="tanggalTerpilih === hari.iso ? 'bg-[var(--color-golden-yellow)]' : 'bg-[var(--color-muted-gold)]'"
                    ></span>
                </button>
            </template>
        </div>
    </div>

    {{-- Panel Detail Acara Terpilih --}}
    <div class="flex flex-col justify-between border-t border-[var(--color-hairline-light)] p-6 lg:col-span-5 lg:border-t-0">
        <div>
            <p class="font-mono text-xs tracking-[0.08em] uppercase text-[var(--color-muted-gold)]">
                <span x-text="tanggalTerpilih"></span>
            </p>
            <p class="mt-1 text-xs text-[var(--color-ink-muted)]">
                {{ __('publik.kalender.pilih_tanggal') }}
            </p>

            <div class="mt-6 divide-y divide-[var(--color-hairline-light)] border-t border-[var(--color-hairline-light)]" data-panel-acara-terpilih>
                <template x-if="acaraTerpilih.length === 0">
                    <p class="py-6 text-sm text-[var(--color-ink-muted)]">
                        {{ __('publik.kalender.tidak_ada_acara') }}
                    </p>
                </template>

                <template x-for="item in acaraTerpilih" :key="item.id">
                    <article class="py-5">
                        <p class="font-mono text-[11px] tracking-[0.08em] uppercase text-[var(--color-muted-gold)]">
                            <span x-text="item.kategori"></span> &middot; <span x-text="item.tipe_lokasi"></span>
                        </p>
                        <h4 class="mt-1.5 font-display text-xl font-semibold tracking-tight text-[var(--color-deep-navy)]" x-text="item.judul"></h4>
                        <p class="mt-2 font-mono text-xs text-[var(--color-ink-muted)]" x-text="item.jam"></p>
                        <p class="mt-1 text-sm text-[var(--color-ink-muted)]" x-text="item.lokasi"></p>

                        <div class="mt-4 flex flex-wrap items-center gap-5">
                            <a
                                :href="item.url_detail"
                                class="tautan-editorial font-mono text-xs tracking-[0.08em] uppercase text-[var(--color-deep-navy)]"
                            >
                                {{ __('publik.aksi.lihat_detail_acara') }}
                            </a>
                            <template x-if="item.tautan_pendaftaran">
                                <a
                                    :href="item.tautan_pendaftaran"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="tautan-editorial font-mono text-xs tracking-[0.08em] uppercase text-[var(--color-steel-blue)]"
                                >
                                    {{ __('publik.aksi.daftar_eksternal') }}
                                </a>
                            </template>
                        </div>
                    </article>
                </template>
            </div>
        </div>
    </div>
</div>
