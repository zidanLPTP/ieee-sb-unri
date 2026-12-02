<x-tata-letak::admin judul="Ubah Data Pengurus">
    <form
        method="POST"
        action="{{ route('admin.kepengurusan.pengurus.perbarui', $pengurus) }}"
        enctype="multipart/form-data"
        class="space-y-6 border border-[var(--color-hairline-light)] bg-[var(--color-surface)] p-6"
    >
        @csrf
        @method('PUT')

        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Nama Lengkap</label>
                <input
                    type="text"
                    name="nama"
                    value="{{ old('nama', $pengurus->nama) }}"
                    required
                    maxlength="150"
                    class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm"
                >
                <x-error-kolom kolom="nama" />
            </div>
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Periode Kepengurusan</label>
                <select name="periode_id" class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm">
                    @foreach ($daftarPeriode as $periode)
                        <option value="{{ $periode->id }}" @selected((int) old('periode_id', $pengurus->periode_id) === $periode->id)>
                            {{ $periode->nama_periode }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Jabatan</label>
                <select name="jabatan" class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm">
                    @foreach ([
                        'counselor_1' => 'Counselor I',
                        'counselor_2' => 'Counselor II',
                        'director' => 'Director',
                        'vice_director_1' => 'Vice Director I',
                        'vice_director_2' => 'Vice Director II',
                        'vice_director_3' => 'Vice Director III',
                        'kepala_departemen' => 'Kepala Departemen',
                        'anggota' => 'Anggota / Staf Departemen',
                    ] as $kode => $label)
                        <option value="{{ $kode }}" @selected(old('jabatan', $pengurus->jabatan) === $kode)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                <x-error-kolom kolom="jabatan" />
            </div>
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Departemen (jika Kepala / Anggota)</label>
                <select name="departemen_id" class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm">
                    <option value="">- Tidak ada -</option>
                    @foreach ($daftarDepartemen as $dept)
                        <option value="{{ $dept->id }}" @selected((int) old('departemen_id', $pengurus->departemen_id) === $dept->id)>
                            {{ $dept->nama_en }}
                        </option>
                    @endforeach
                </select>
                <x-error-kolom kolom="departemen_id" />
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Label Jabatan (Indonesia)</label>
                <input
                    type="text"
                    name="label_jabatan_id"
                    value="{{ old('label_jabatan_id', $pengurus->label_jabatan_id) }}"
                    class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm"
                >
            </div>
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Label Jabatan (English)</label>
                <input
                    type="text"
                    name="label_jabatan_en"
                    value="{{ old('label_jabatan_en', $pengurus->label_jabatan_en) }}"
                    class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm"
                >
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Tautan LinkedIn (Opsional)</label>
                <input
                    type="url"
                    name="linkedin_url"
                    value="{{ old('linkedin_url', $pengurus->linkedin_url) }}"
                    maxlength="255"
                    placeholder="https://linkedin.com/in/..."
                    class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm"
                >
                <x-error-kolom kolom="linkedin_url" />
            </div>
            <div>
                <label class="block font-mono text-xs uppercase text-[var(--color-deep-navy)]">Urutan Tampil</label>
                <input
                    type="number"
                    name="urutan"
                    min="0"
                    value="{{ old('urutan', $pengurus->urutan) }}"
                    class="mt-1.5 w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-2 text-sm"
                >
            </div>
        </div>

        <x-unggah-gambar-webp
            name="foto"
            label="Foto Pengurus 3:4 (Auto-WebP)"
            :maks-lebar="800"
            :pratinjau-awal="$media->url($pengurus->foto_path)"
        />

        <div class="flex items-center gap-4 border-t border-[var(--color-hairline-light)] pt-5">
            <button
                type="submit"
                data-simpan-edit-pengurus
                class="border border-[var(--color-midnight-blue)] bg-[var(--color-midnight-blue)] px-6 py-2.5 font-mono text-xs font-semibold uppercase text-[var(--color-paper-on-dark)] hover:bg-[var(--color-deep-navy)]"
            >
                Simpan Perubahan
            </button>
            <a
                href="{{ route('admin.kepengurusan.indeks', ['periode_id' => $pengurus->periode_id]) }}"
                class="font-mono text-xs uppercase text-[var(--color-ink-muted)] hover:text-[var(--color-deep-navy)]"
            >
                Batal
            </a>
        </div>
    </form>
</x-tata-letak::admin>
