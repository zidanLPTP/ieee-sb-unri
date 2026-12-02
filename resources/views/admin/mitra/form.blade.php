<x-tata-letak::admin :judul="$mitra->exists ? 'Ubah Mitra' : 'Tambah Mitra'">
    <form
        method="POST"
        action="{{ $mitra->exists ? route('admin.mitra.update', $mitra) : route('admin.mitra.store') }}"
        enctype="multipart/form-data"
        class="space-y-6 border border-[var(--color-hairline-light)] bg-[var(--color-surface)] p-6"
    >
        @csrf
        @if ($mitra->exists)
            @method('PUT')
        @endif

        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Nama Perusahaan / Instansi</label>
                <input type="text" name="nama" maxlength="150" value="{{ old('nama', $mitra->nama) }}" required class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm">
                <x-error-kolom kolom="nama" />
            </div>
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Tautan Website (Opsional)</label>
                <input type="url" name="tautan_website" maxlength="255" value="{{ old('tautan_website', $mitra->tautan_website) }}" placeholder="https://..." class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm">
                <x-error-kolom kolom="tautan_website" />
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Urutan Tampil</label>
                <input type="number" name="urutan" min="0" max="9999" value="{{ old('urutan', $mitra->urutan ?? 0) }}" class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm">
                <x-error-kolom kolom="urutan" />
            </div>
            <div class="flex items-end pb-2">
                <label class="flex items-center gap-2 text-sm text-[var(--color-deep-navy)]">
                    <input type="checkbox" name="is_aktif" value="1" @checked(old('is_aktif', $mitra->exists ? $mitra->is_aktif : true))>
                    <span>Tampilkan di halaman publik</span>
                </label>
            </div>
        </div>

        <x-unggah-gambar-webp
            name="logo"
            label="Logo Mitra (Auto-WebP)"
            :maks-lebar="800"
            :pratinjau-awal="$media->url($mitra->logo_path)"
        />

        <div class="flex items-center gap-4 border-t border-[var(--color-hairline-light)] pt-5">
            <button type="submit" class="border border-[var(--color-midnight-blue)] bg-[var(--color-midnight-blue)] px-6 py-2.5 font-mono text-xs font-semibold uppercase text-[var(--color-paper-on-dark)] hover:bg-[var(--color-deep-navy)]">
                Simpan Mitra
            </button>
            <a href="{{ route('admin.mitra.index') }}" class="font-mono text-xs uppercase text-[var(--color-ink-muted)] hover:text-[var(--color-deep-navy)]">Batal</a>
        </div>
    </form>
</x-tata-letak::admin>
