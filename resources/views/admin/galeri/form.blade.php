<x-tata-letak::admin :judul="$galeri->exists ? 'Ubah Foto Galeri' : 'Tambah Foto Galeri'">
    <form
        method="POST"
        action="{{ $galeri->exists ? route('admin.galeri.update', $galeri) : route('admin.galeri.store') }}"
        enctype="multipart/form-data"
        class="space-y-6 border border-[var(--color-hairline-light)] bg-[var(--color-surface)] p-6"
    >
        @csrf
        @if ($galeri->exists)
            @method('PUT')
        @endif

        <x-tombol-terjemah />

        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Judul (Indonesia)</label>
                <input type="text" name="judul_id" data-terjemah-id="judul" maxlength="180" value="{{ old('judul_id', $galeri->judul_id) }}" class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm">
                <x-error-kolom kolom="judul_id" />
            </div>
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Judul (English)</label>
                <input type="text" name="judul_en" data-terjemah-en="judul" maxlength="180" value="{{ old('judul_en', $galeri->judul_en) }}" class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm">
                <x-error-kolom kolom="judul_en" />
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Kategori Album</label>
                <select name="nama_album" required class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm">
                    @foreach (\App\Support\DataOrganisasi::kategoriGaleri() as $kode => $label)
                        <option value="{{ $kode }}" @selected(old('nama_album', $galeri->nama_album) === $kode)>
                            {{ $label['id'] }} / {{ $label['en'] }}
                        </option>
                    @endforeach
                </select>
                <x-error-kolom kolom="nama_album" />
            </div>
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Tanggal Kegiatan</label>
                <input type="date" name="tanggal_kegiatan" value="{{ old('tanggal_kegiatan', ($galeri->tanggal_kegiatan ?? now())->format('Y-m-d')) }}" required class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm">
                <x-error-kolom kolom="tanggal_kegiatan" />
            </div>
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Urutan Tampil</label>
                <input type="number" name="urutan" min="0" max="9999" value="{{ old('urutan', $galeri->urutan ?? 0) }}" class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm">
                <x-error-kolom kolom="urutan" />
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Keterangan (Indonesia)</label>
                <textarea name="keterangan_id" data-terjemah-id="keterangan" rows="3" class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm">{{ old('keterangan_id', $galeri->keterangan_id) }}</textarea>
            </div>
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Keterangan (English)</label>
                <textarea name="keterangan_en" data-terjemah-en="keterangan" rows="3" class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm">{{ old('keterangan_en', $galeri->keterangan_en) }}</textarea>
            </div>
        </div>

        <x-unggah-gambar-webp
            name="gambar"
            label="Foto Galeri (Auto-WebP)"
            :maks-lebar="1600"
            :pratinjau-awal="$media->url($galeri->gambar_path)"
        />

        <div class="flex items-center gap-4 border-t border-[var(--color-hairline-light)] pt-5">
            <button type="submit" class="border border-[var(--color-midnight-blue)] bg-[var(--color-midnight-blue)] px-6 py-2.5 font-mono text-xs font-semibold uppercase text-[var(--color-paper-on-dark)] hover:bg-[var(--color-deep-navy)]">
                Simpan Foto
            </button>
            <a href="{{ route('admin.galeri.index') }}" class="font-mono text-xs uppercase text-[var(--color-ink-muted)] hover:text-[var(--color-deep-navy)]">Batal</a>
        </div>
    </form>
</x-tata-letak::admin>
