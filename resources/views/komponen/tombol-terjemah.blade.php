<div
    x-data="autoTerjemahAdmin('{{ route('admin.api.terjemahkan') }}')"
    class="flex flex-wrap items-center justify-between gap-4 border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-4 py-3"
>
    <div>
        <p class="font-mono text-[11px] tracking-[0.06em] uppercase text-[var(--color-deep-navy)]">
            Terjemahan Otomatis (Gemini AI)
        </p>
        <p
            x-show="pesan !== ''"
            x-cloak
            :class="isGalat ? 'text-[var(--color-status-error)]' : 'text-[var(--color-status-success)]'"
            class="mt-1 text-xs"
            x-text="pesan"
        ></p>
    </div>

    <div class="flex flex-wrap items-center gap-2 font-mono text-xs">
        <button
            type="button"
            :disabled="sedangMemproses"
            @click="jalankan('id_ke_en')"
            class="border border-[var(--color-deep-navy)] bg-[var(--color-surface)] px-3 py-1.5 text-[var(--color-deep-navy)] transition-colors hover:bg-[var(--color-midnight-blue)] hover:text-[var(--color-paper-on-dark)] disabled:opacity-50"
        >
            Terjemahkan ID &rarr; EN
        </button>
        <button
            type="button"
            :disabled="sedangMemproses"
            @click="jalankan('en_ke_id')"
            class="border border-[var(--color-hairline-light)] bg-[var(--color-surface)] px-3 py-1.5 text-[var(--color-ink-muted)] transition-colors hover:border-[var(--color-deep-navy)] hover:text-[var(--color-deep-navy)] disabled:opacity-50"
        >
            Terjemahkan EN &rarr; ID
        </button>
    </div>
</div>
