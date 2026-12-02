<x-tata-letak::admin :judul="$instagram->exists ? 'Ubah Postingan Instagram' : 'Tambah Postingan Instagram'">
    <form
        method="POST"
        action="{{ $instagram->exists ? route('admin.instagram.update', $instagram) : route('admin.instagram.store') }}"
        enctype="multipart/form-data"
        class="space-y-6 border border-[var(--color-hairline-light)] bg-[var(--color-surface)] p-6"
    >
        @csrf
        @if ($instagram->exists)
            @method('PUT')
        @endif

        <x-tombol-terjemah />

        <div class="grid gap-6 md:grid-cols-3">
            <div class="md:col-span-2">
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Tautan Postingan Instagram</label>
                <input type="url" name="tautan_post" maxlength="255" value="{{ old('tautan_post', $instagram->tautan_post ?? 'https://www.instagram.com/ieee.sb.unri') }}" required class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm">
                <x-error-kolom kolom="tautan_post" />
            </div>
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Tanggal Posting</label>
                <input type="date" name="tanggal_posting" value="{{ old('tanggal_posting', ($instagram->tanggal_posting ?? now())->format('Y-m-d')) }}" required class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm">
                <x-error-kolom kolom="tanggal_posting" />
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Caption (Indonesia)</label>
                <textarea name="caption_id" data-terjemah-id="caption" rows="4" maxlength="1000" class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm">{{ old('caption_id', $instagram->caption_id) }}</textarea>
                <x-error-kolom kolom="caption_id" />
            </div>
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Caption (English)</label>
                <textarea name="caption_en" data-terjemah-en="caption" rows="4" maxlength="1000" class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm">{{ old('caption_en', $instagram->caption_en) }}</textarea>
                <x-error-kolom kolom="caption_en" />
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Urutan Tampil</label>
                <input type="number" name="urutan" min="0" max="9999" value="{{ old('urutan', $instagram->urutan ?? 0) }}" class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm">
                <x-error-kolom kolom="urutan" />
            </div>
            <div class="flex items-end pb-2">
                <label class="flex items-center gap-2 text-sm text-[var(--color-deep-navy)]">
                    <input type="checkbox" name="is_aktif" value="1" @checked(old('is_aktif', $instagram->exists ? $instagram->is_aktif : true))>
                    <span>Tampilkan di halaman publik</span>
                </label>
            </div>
        </div>

        <x-unggah-gambar-webp
            name="gambar"
            label="Gambar Pratinjau Instagram (Auto-WebP)"
            :maks-lebar="1200"
            :pratinjau-awal="$media->url($instagram->gambar_path)"
        />

        <div class="flex items-center gap-4 border-t border-[var(--color-hairline-light)] pt-5">
            <button type="submit" class="border border-[var(--color-midnight-blue)] bg-[var(--color-midnight-blue)] px-6 py-2.5 font-mono text-xs font-semibold uppercase text-[var(--color-paper-on-dark)] hover:bg-[var(--color-deep-navy)]">
                Simpan Postingan
            </button>
            <a href="{{ route('admin.instagram.index') }}" class="font-mono text-xs uppercase text-[var(--color-ink-muted)] hover:text-[var(--color-deep-navy)]">Batal</a>
        </div>
    </form>
</x-tata-letak::admin>
