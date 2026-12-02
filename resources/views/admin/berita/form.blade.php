<x-tata-letak::admin :judul="$berita->exists ? 'Ubah Berita' : 'Tambah Berita'">
    <form
        method="POST"
        action="{{ $berita->exists ? route('admin.berita.update', $berita) : route('admin.berita.store') }}"
        enctype="multipart/form-data"
        class="space-y-6 border border-[var(--color-hairline-light)] bg-[var(--color-surface)] p-6"
    >
        @csrf
        @if ($berita->exists)
            @method('PUT')
        @endif

        <x-tombol-terjemah />

        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Judul (Indonesia)</label>
                <input type="text" name="judul_id" data-terjemah-id="judul" maxlength="200" value="{{ old('judul_id', $berita->judul_id) }}" class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm">
                <x-error-kolom kolom="judul_id" />
            </div>
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Judul (English)</label>
                <input type="text" name="judul_en" data-terjemah-en="judul" maxlength="200" value="{{ old('judul_en', $berita->judul_en) }}" class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm">
                <x-error-kolom kolom="judul_en" />
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Penulis / Divisi</label>
                <input type="text" name="penulis" maxlength="120" value="{{ old('penulis', $berita->penulis ?? 'Information & Creative Media') }}" required class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm">
                <x-error-kolom kolom="penulis" />
            </div>
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Tanggal Terbit</label>
                <input type="datetime-local" name="diterbitkan_pada" value="{{ old('diterbitkan_pada', ($berita->diterbitkan_pada ?? now())->format('Y-m-d\TH:i')) }}" class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm">
                <x-error-kolom kolom="diterbitkan_pada" />
            </div>
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Status</label>
                <select name="status" required class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm">
                    @foreach (['draf', 'terbit'] as $st)
                        <option value="{{ $st }}" @selected(old('status', $berita->status ?? 'terbit') === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                <x-error-kolom kolom="status" />
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Ringkasan (Indonesia)</label>
                <textarea name="ringkasan_id" data-terjemah-id="ringkasan" rows="3" maxlength="1000" class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm">{{ old('ringkasan_id', $berita->ringkasan_id) }}</textarea>
                <x-error-kolom kolom="ringkasan_id" />
            </div>
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Ringkasan (English)</label>
                <textarea name="ringkasan_en" data-terjemah-en="ringkasan" rows="3" maxlength="1000" class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm">{{ old('ringkasan_en', $berita->ringkasan_en) }}</textarea>
                <x-error-kolom kolom="ringkasan_en" />
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Isi Artikel (Indonesia)</label>
                <textarea name="isi_id" data-terjemah-id="isi" rows="7" maxlength="20000" class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm">{{ old('isi_id', $berita->isi_id) }}</textarea>
                <x-error-kolom kolom="isi_id" />
            </div>
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Isi Artikel (English)</label>
                <textarea name="isi_en" data-terjemah-en="isi" rows="7" maxlength="20000" class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm">{{ old('isi_en', $berita->isi_en) }}</textarea>
                <x-error-kolom kolom="isi_en" />
            </div>
        </div>

        <x-unggah-gambar-webp
            name="gambar"
            label="Gambar Sampul Berita (Auto-WebP)"
            :maks-lebar="1600"
            :pratinjau-awal="$media->url($berita->gambar_path)"
        />

        <div class="flex items-center gap-4 border-t border-[var(--color-hairline-light)] pt-5">
            <button type="submit" class="border border-[var(--color-midnight-blue)] bg-[var(--color-midnight-blue)] px-6 py-2.5 font-mono text-xs font-semibold uppercase text-[var(--color-paper-on-dark)] hover:bg-[var(--color-deep-navy)]">
                Simpan Berita
            </button>
            <a href="{{ route('admin.berita.index') }}" class="font-mono text-xs uppercase text-[var(--color-ink-muted)] hover:text-[var(--color-deep-navy)]">Batal</a>
        </div>
    </form>
</x-tata-letak::admin>
