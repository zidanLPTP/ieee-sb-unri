<x-tata-letak::admin :judul="$acara->exists ? 'Ubah Acara' : 'Tambah Acara'">
    <form
        method="POST"
        action="{{ $acara->exists ? route('admin.acara.update', $acara) : route('admin.acara.store') }}"
        enctype="multipart/form-data"
        class="space-y-6 border border-[var(--color-hairline-light)] bg-[var(--color-surface)] p-6"
    >
        @csrf
        @if ($acara->exists)
            @method('PUT')
        @endif

        <x-tombol-terjemah />

        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Judul (Indonesia)</label>
                <input
                    type="text"
                    name="judul_id"
                    data-terjemah-id="judul"
                    maxlength="200"
                    value="{{ old('judul_id', $acara->judul_id) }}"
                    class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm"
                >
                <x-error-kolom kolom="judul_id" />
            </div>
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Judul (English)</label>
                <input
                    type="text"
                    name="judul_en"
                    data-terjemah-en="judul"
                    maxlength="200"
                    value="{{ old('judul_en', $acara->judul_en) }}"
                    class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm"
                >
                <x-error-kolom kolom="judul_en" />
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Kategori</label>
                <select name="kategori" required class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm">
                    @foreach (['Workshop', 'Seminar', 'Webinar', 'Competition', 'Tech Talk', 'Lainnya'] as $kat)
                        <option value="{{ $kat }}" @selected(old('kategori', $acara->kategori ?? 'Workshop') === $kat)>{{ $kat }}</option>
                    @endforeach
                </select>
                <x-error-kolom kolom="kategori" />
            </div>
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Format Lokasi</label>
                <select name="tipe_lokasi" required class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm">
                    @foreach (['offline', 'online', 'hybrid'] as $tipe)
                        <option value="{{ $tipe }}" @selected(old('tipe_lokasi', $acara->tipe_lokasi) === $tipe)>{{ ucfirst($tipe) }}</option>
                    @endforeach
                </select>
                <x-error-kolom kolom="tipe_lokasi" />
            </div>
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Status</label>
                <select name="status" required class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm">
                    @foreach (['draf', 'terbit'] as $st)
                        <option value="{{ $st }}" @selected(old('status', $acara->status ?? 'terbit') === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                <x-error-kolom kolom="status" />
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Waktu Mulai</label>
                <input
                    type="datetime-local"
                    name="waktu_mulai"
                    value="{{ old('waktu_mulai', $acara->waktu_mulai?->format('Y-m-d\TH:i')) }}"
                    required
                    class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm"
                >
                <x-error-kolom kolom="waktu_mulai" />
            </div>
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Waktu Selesai</label>
                <input
                    type="datetime-local"
                    name="waktu_selesai"
                    value="{{ old('waktu_selesai', $acara->waktu_selesai?->format('Y-m-d\TH:i')) }}"
                    class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm"
                >
                <x-error-kolom kolom="waktu_selesai" />
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Detail Lokasi</label>
                <input
                    type="text"
                    name="lokasi_detail"
                    value="{{ old('lokasi_detail', $acara->lokasi_detail) }}"
                    required
                    maxlength="255"
                    class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm"
                >
                <x-error-kolom kolom="lokasi_detail" />
            </div>
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Tautan Pendaftaran Eksternal</label>
                <input
                    type="url"
                    name="tautan_pendaftaran"
                    value="{{ old('tautan_pendaftaran', $acara->tautan_pendaftaran) }}"
                    maxlength="255"
                    placeholder="https://..."
                    class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm"
                >
                <x-error-kolom kolom="tautan_pendaftaran" />
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Deskripsi (Indonesia)</label>
                <textarea
                    name="deskripsi_id"
                    data-terjemah-id="deskripsi"
                    rows="5"
                    class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm"
                >{{ old('deskripsi_id', $acara->deskripsi_id) }}</textarea>
            </div>
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Deskripsi (English)</label>
                <textarea
                    name="deskripsi_en"
                    data-terjemah-en="deskripsi"
                    rows="5"
                    class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm"
                >{{ old('deskripsi_en', $acara->deskripsi_en) }}</textarea>
            </div>
        </div>

        <x-unggah-gambar-webp
            name="poster"
            label="Poster Acara (Auto-WebP)"
            :maks-lebar="1600"
            :pratinjau-awal="$media->url($acara->poster_path)"
        />

        <div class="flex items-center gap-4 border-t border-[var(--color-hairline-light)] pt-5">
            <button
                type="submit"
                class="border border-[var(--color-midnight-blue)] bg-[var(--color-midnight-blue)] px-6 py-2.5 font-mono text-xs font-semibold uppercase text-[var(--color-paper-on-dark)] hover:bg-[var(--color-deep-navy)]"
            >
                Simpan Acara
            </button>
            <a href="{{ route('admin.acara.index') }}" class="font-mono text-xs uppercase text-[var(--color-ink-muted)] hover:text-[var(--color-deep-navy)]">
                Batal
            </a>
        </div>
    </form>
</x-tata-letak::admin>
