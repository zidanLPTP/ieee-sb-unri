@props([
    'name' => 'gambar',
    'label' => 'Unggah Gambar (Auto-WebP)',
    'maksLebar' => 1600,
    'pratinjauAwal' => null,
])

<div
    x-data="unggahGambarWebp({{ (int) $maksLebar }}, @js($pratinjauAwal))"
    class="border border-[var(--color-hairline-light)] bg-[var(--color-paper)] p-4"
>
    <label for="input-{{ $name }}" class="block font-mono text-xs tracking-[0.06em] uppercase text-[var(--color-deep-navy)]">
        {{ $label }}
    </label>
    <p class="mt-1 text-xs text-[var(--color-ink-muted)]">
        Gambar JPG/PNG/WebP otomatis diperkecil (maks lebar {{ $maksLebar }}px) dan dikonversi ke WebP di browser sebelum dikirim.
    </p>

    <input
        id="input-{{ $name }}"
        name="{{ $name }}"
        type="file"
        accept="image/jpeg,image/png,image/webp"
        @change="prosesFile($event)"
        class="mt-3 block w-full text-xs text-[var(--color-ink)] file:mr-4 file:border file:border-[var(--color-deep-navy)] file:bg-[var(--color-surface)] file:px-4 file:py-2 file:font-mono file:text-xs file:uppercase file:text-[var(--color-deep-navy)] hover:file:bg-[var(--color-paper)]"
    >

    <p x-show="sedangProses" x-cloak class="mt-2 font-mono text-xs text-[var(--color-steel-blue)]">
        Mengonversi gambar ke WebP...
    </p>
    <p x-show="infoUkuran !== ''" x-cloak data-info-webp class="mt-2 font-mono text-xs text-[var(--color-status-success)]" x-text="infoUkuran"></p>
    <p x-show="galat !== ''" x-cloak class="mt-2 font-mono text-xs text-[var(--color-status-error)]" x-text="galat"></p>

    <template x-if="pratinjau">
        <div class="mt-4">
            <img :src="pratinjau" alt="Pratinjau gambar" class="max-h-48 border border-[var(--color-hairline-light)] object-contain">
        </div>
    </template>
</div>
