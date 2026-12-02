@php
    $seksiScrollspy = [
        ['id' => 'periode', 'label' => 'Periode'],
        ['id' => 'relasi-departemen', 'label' => 'Relasi Departemen'],
        ['id' => 'daftar-pengurus', 'label' => 'Daftar Pengurus'],
    ];
@endphp

<x-tata-letak::admin judul="Manajemen Periode, Departemen, & Pengurus" :seksi-scrollspy="$seksiScrollspy">
    {{-- 1. Daftar Periode Kepengurusan --}}
    <section id="periode" data-scrollspy-id="periode" data-tema="terang" class="mb-8 border border-[var(--color-hairline-light)] bg-[var(--color-surface)] p-6">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-4 border-b border-[var(--color-hairline-light)] pb-3">
            <h2 class="font-display text-2xl text-[var(--color-deep-navy)]">Periode Kepengurusan</h2>

            <form method="POST" action="{{ route('admin.kepengurusan.periode.simpan') }}" class="flex w-full flex-wrap items-center gap-2 sm:w-auto">
                @csrf
                <input
                    type="text"
                    name="nama_periode"
                    value="{{ old('nama_periode') }}"
                    placeholder="Contoh: 2027/2028"
                    required
                    maxlength="20"
                    pattern="\d{4}/\d{4}"
                    class="w-full border border-[var(--color-hairline-light)] bg-[var(--color-paper)] px-3 py-1.5 font-mono text-xs sm:w-auto"
                >
                <button
                    type="submit"
                    class="border border-[var(--color-midnight-blue)] bg-[var(--color-midnight-blue)] px-4 py-1.5 font-mono text-xs uppercase text-[var(--color-paper-on-dark)]"
                >
                    + Tambah Periode
                </button>
            </form>
        </div>

        <div class="divide-y divide-[var(--color-hairline-light)]">
            @foreach ($daftarPeriode as $periode)
                <div class="flex flex-wrap items-center justify-between gap-4 py-3">
                    <div class="flex items-center gap-4">
                        <a
                            href="{{ route('admin.kepengurusan.indeks', ['periode_id' => $periode->id]) }}"
                            class="font-mono text-sm {{ $periodeTerpilih && $periodeTerpilih->id === $periode->id ? 'font-bold text-[var(--color-midnight-blue)] underline' : 'text-[var(--color-ink-muted)]' }}"
                        >
                            {{ $periode->nama_periode }}
                        </a>
                        <span class="inline-flex items-center gap-1.5 font-mono text-[11px] uppercase text-[var(--color-ink-muted)]">
                            <span class="h-1.5 w-1.5 {{ $periode->is_aktif ? 'bg-[var(--color-status-success)]' : 'bg-[var(--color-ink-muted)]/40' }}"></span>
                            {{ $periode->is_aktif ? 'Aktif' : 'Arsip' }}
                        </span>
                    </div>

                    <div class="flex items-center gap-3 font-mono text-xs">
                        @if (! $periode->is_aktif)
                            <form method="POST" action="{{ route('admin.kepengurusan.periode.aktifkan', $periode) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="border border-[var(--color-deep-navy)] px-3 py-1 text-[var(--color-deep-navy)] hover:bg-[var(--color-midnight-blue)] hover:text-[var(--color-paper-on-dark)]">
                                    Jadikan Periode Aktif
                                </button>
                            </form>
                        @endif
                        @if ($daftarPeriode->count() > 1)
                            <form method="POST" action="{{ route('admin.kepengurusan.periode.hapus', $periode) }}" onsubmit="return confirm('Hapus periode ini beserta data pengurusnya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[var(--color-status-error)] hover:underline">Hapus</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    @if ($periodeTerpilih)
        {{-- 2. Relasi Fleksibel Vice Director -> Departemen --}}
        <section id="relasi-departemen" data-scrollspy-id="relasi-departemen" data-tema="terang" class="mb-8 border border-[var(--color-hairline-light)] bg-[var(--color-surface)] p-6">
            <h2 class="mb-1 font-display text-2xl text-[var(--color-deep-navy)]">
                Relasi Vice Director &rarr; Departemen ({{ $periodeTerpilih->nama_periode }})
            </h2>
            <p class="mb-5 text-xs text-[var(--color-ink-muted)]">
                Tentukan departemen mana saja yang berada di bawah koordinasi Vice Director I, II, atau III pada periode ini.
            </p>

            <form method="POST" action="{{ route('admin.kepengurusan.relasi.perbarui') }}" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="periode_id" value="{{ $periodeTerpilih->id }}">

                <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($daftarDepartemen as $dept)
                        <div class="border border-[var(--color-hairline-light)] bg-[var(--color-paper)] p-4">
                            <p class="font-mono text-xs font-semibold text-[var(--color-deep-navy)]">{{ $dept->nama_en }}</p>
                            <p class="mb-3 text-xs text-[var(--color-ink-muted)]">{{ $dept->nama_id }}</p>
                            <select
                                name="relasi[{{ $dept->id }}]"
                                data-relasi-dept="{{ $dept->kode }}"
                                class="w-full border border-[var(--color-hairline-light)] bg-[var(--color-surface)] px-3 py-2 font-mono text-xs"
                            >
                                @foreach ([
                                    'vice_director_1' => 'Vice Director I',
                                    'vice_director_2' => 'Vice Director II',
                                    'vice_director_3' => 'Vice Director III',
                                ] as $kodeVd => $labelVd)
                                    <option value="{{ $kodeVd }}" @selected($relasiAktif->get($dept->id) === $kodeVd)>
                                        {{ $labelVd }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endforeach
                </div>

                <button
                    type="submit"
                    data-simpan-relasi
                    class="border border-[var(--color-midnight-blue)] bg-[var(--color-midnight-blue)] px-5 py-2.5 font-mono text-xs font-semibold uppercase text-[var(--color-paper-on-dark)] hover:bg-[var(--color-deep-navy)]"
                >
                    Simpan Relasi Departemen
                </button>
            </form>
        </section>

        {{-- 3. Daftar & Tambah Pengurus Periode Terpilih --}}
        <section id="daftar-pengurus" data-scrollspy-id="daftar-pengurus" data-tema="terang" class="mb-8 border border-[var(--color-hairline-light)] bg-[var(--color-surface)] p-6">
            <h2 class="mb-4 font-display text-2xl text-[var(--color-deep-navy)]">
                Anggota Pengurus ({{ $periodeTerpilih->nama_periode }})
            </h2>

            {{-- Form Tambah Pengurus --}}
            <form
                method="POST"
                action="{{ route('admin.kepengurusan.pengurus.simpan') }}"
                enctype="multipart/form-data"
                class="mb-8 space-y-4 border border-[var(--color-hairline-light)] bg-[var(--color-paper)] p-5"
            >
                @csrf
                <input type="hidden" name="periode_id" value="{{ $periodeTerpilih->id }}">

                <p class="font-mono text-xs uppercase text-[var(--color-muted-gold)]">+ Tambah Pengurus Baru</p>

                <div class="grid gap-4 md:grid-cols-3">
                    <div>
                        <label class="block font-mono text-[11px] uppercase text-[var(--color-deep-navy)]">Nama Lengkap</label>
                        <input type="text" name="nama" value="{{ old('nama') }}" required maxlength="150" class="mt-1 w-full border border-[var(--color-hairline-light)] bg-[var(--color-surface)] px-3 py-2 text-sm">
                        <x-error-kolom kolom="nama" />
                    </div>
                    <div>
                        <label class="block font-mono text-[11px] uppercase text-[var(--color-deep-navy)]">Jabatan</label>
                        <select name="jabatan" required class="mt-1 w-full border border-[var(--color-hairline-light)] bg-[var(--color-surface)] px-3 py-2 text-sm">
                            <option value="counselor_1" @selected(old('jabatan') === 'counselor_1')>Counselor I</option>
                            <option value="counselor_2" @selected(old('jabatan') === 'counselor_2')>Counselor II</option>
                            <option value="director" @selected(old('jabatan') === 'director')>Director</option>
                            <option value="vice_director_1" @selected(old('jabatan') === 'vice_director_1')>Vice Director I</option>
                            <option value="vice_director_2" @selected(old('jabatan') === 'vice_director_2')>Vice Director II</option>
                            <option value="vice_director_3" @selected(old('jabatan') === 'vice_director_3')>Vice Director III</option>
                            <option value="kepala_departemen" @selected(old('jabatan') === 'kepala_departemen')>Kepala Departemen</option>
                            <option value="anggota" @selected(old('jabatan') === 'anggota')>Anggota / Staf Departemen</option>
                        </select>
                        <x-error-kolom kolom="jabatan" />
                    </div>
                    <div>
                        <label class="block font-mono text-[11px] uppercase text-[var(--color-deep-navy)]">Departemen (jika Kepala / Anggota)</label>
                        <select name="departemen_id" class="mt-1 w-full border border-[var(--color-hairline-light)] bg-[var(--color-surface)] px-3 py-2 text-sm">
                            <option value="">- Tidak ada -</option>
                            @foreach ($daftarDepartemen as $dept)
                                <option value="{{ $dept->id }}" @selected((int) old('departemen_id') === $dept->id)>{{ $dept->nama_en }}</option>
                            @endforeach
                        </select>
                        <x-error-kolom kolom="departemen_id" />
                    </div>
                </div>

                <div class="grid gap-4 md:grid-cols-4">
                    <div>
                        <label class="block font-mono text-[11px] uppercase text-[var(--color-deep-navy)]">Label Jabatan (ID)</label>
                        <input type="text" name="label_jabatan_id" value="{{ old('label_jabatan_id') }}" maxlength="255" placeholder="Contoh: Kepala Departemen" class="mt-1 w-full border border-[var(--color-hairline-light)] bg-[var(--color-surface)] px-3 py-2 text-sm">
                        <x-error-kolom kolom="label_jabatan_id" />
                    </div>
                    <div>
                        <label class="block font-mono text-[11px] uppercase text-[var(--color-deep-navy)]">Label Jabatan (EN)</label>
                        <input type="text" name="label_jabatan_en" value="{{ old('label_jabatan_en') }}" maxlength="255" placeholder="Contoh: Head of Department" class="mt-1 w-full border border-[var(--color-hairline-light)] bg-[var(--color-surface)] px-3 py-2 text-sm">
                        <x-error-kolom kolom="label_jabatan_en" />
                    </div>
                    <div>
                        <label class="block font-mono text-[11px] uppercase text-[var(--color-deep-navy)]">LinkedIn (Opsional)</label>
                        <input type="url" name="linkedin_url" value="{{ old('linkedin_url') }}" maxlength="255" placeholder="https://linkedin.com/in/..." class="mt-1 w-full border border-[var(--color-hairline-light)] bg-[var(--color-surface)] px-3 py-2 text-sm">
                        <x-error-kolom kolom="linkedin_url" />
                    </div>
                    <div>
                        <label class="block font-mono text-[11px] uppercase text-[var(--color-deep-navy)]">Urutan</label>
                        <input type="number" name="urutan" min="0" max="9999" value="{{ old('urutan', 0) }}" class="mt-1 w-full border border-[var(--color-hairline-light)] bg-[var(--color-surface)] px-3 py-2 text-sm">
                        <x-error-kolom kolom="urutan" />
                    </div>
                </div>

                <x-unggah-gambar-webp
                    name="foto"
                    label="Foto Pengurus 3:4 (Auto-WebP)"
                    :maks-lebar="800"
                />

                <button
                    type="submit"
                    data-simpan-pengurus
                    class="border border-[var(--color-midnight-blue)] bg-[var(--color-midnight-blue)] px-5 py-2.5 font-mono text-xs font-semibold uppercase text-[var(--color-paper-on-dark)] hover:bg-[var(--color-deep-navy)]"
                >
                    Tambah Pengurus
                </button>
            </form>

            {{-- Tabel Pengurus --}}
            <div class="overflow-x-auto border border-[var(--color-hairline-light)]">
                <table class="w-full border-collapse text-left text-sm">
                    <thead>
                        <tr class="border-b border-[var(--color-hairline-light)] bg-[var(--color-paper)] font-mono text-[11px] uppercase text-[var(--color-ink-muted)]">
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Jabatan</th>
                            <th class="px-4 py-3">Departemen</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--color-hairline-light)]">
                        @forelse ($daftarPengurus as $pengurus)
                            <tr>
                                <td class="px-4 py-3 font-medium text-[var(--color-deep-navy)]">{{ $pengurus->nama }}</td>
                                <td class="px-4 py-3 font-mono text-xs text-[var(--color-ink-muted)]">{{ $pengurus->jabatan }}</td>
                                <td class="px-4 py-3 text-xs text-[var(--color-ink-muted)]">{{ $pengurus->departemen?->nama_en ?? '-' }}</td>
                                <td class="px-4 py-3 text-right font-mono text-xs">
                                    <div class="inline-flex items-center gap-4">
                                        <a
                                            href="{{ route('admin.kepengurusan.pengurus.edit', $pengurus) }}"
                                            data-edit-pengurus="{{ $pengurus->id }}"
                                            class="text-[var(--color-steel-blue)] hover:underline"
                                        >
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.kepengurusan.pengurus.hapus', $pengurus) }}" onsubmit="return confirm('Hapus pengurus ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-[var(--color-status-error)] hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-[var(--color-ink-muted)]">Belum ada pengurus pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- 4. Edit 6 Departemen Dasar --}}
        <section class="border border-[var(--color-hairline-light)] bg-[var(--color-surface)] p-6">
            <h2 class="mb-4 font-display text-2xl text-[var(--color-deep-navy)]">Enam Departemen Dasar</h2>
            <div class="space-y-6">
                @foreach ($daftarDepartemen as $dept)
                    <form method="POST" action="{{ route('admin.kepengurusan.departemen.perbarui', $dept) }}" class="space-y-4 border border-[var(--color-hairline-light)] bg-[var(--color-paper)] p-5">
                        @csrf
                        @method('PUT')
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="font-mono text-xs font-semibold uppercase text-[var(--color-muted-gold)]">{{ $dept->kode }}</span>
                            <button type="submit" class="border border-[var(--color-deep-navy)] bg-[var(--color-surface)] px-4 py-1.5 font-mono text-xs uppercase text-[var(--color-deep-navy)] hover:bg-[var(--color-midnight-blue)] hover:text-[var(--color-paper-on-dark)]">
                                Simpan Departemen
                            </button>
                        </div>
                        <x-tombol-terjemah />
                        <div class="grid gap-4 md:grid-cols-2">
                            <input type="text" name="nama_id" data-terjemah-id="nama" value="{{ $dept->nama_id }}" placeholder="Nama (ID)" class="w-full min-w-0 border border-[var(--color-hairline-light)] bg-[var(--color-surface)] px-3 py-2 text-sm">
                            <input type="text" name="nama_en" data-terjemah-en="nama" value="{{ $dept->nama_en }}" placeholder="Nama (EN)" class="w-full min-w-0 border border-[var(--color-hairline-light)] bg-[var(--color-surface)] px-3 py-2 text-sm">
                        </div>
                        <div class="grid gap-4 md:grid-cols-2">
                            <textarea name="deskripsi_id" data-terjemah-id="deskripsi" rows="2" class="w-full min-w-0 border border-[var(--color-hairline-light)] bg-[var(--color-surface)] px-3 py-2 text-sm">{{ $dept->deskripsi_id }}</textarea>
                            <textarea name="deskripsi_en" data-terjemah-en="deskripsi" rows="2" class="w-full min-w-0 border border-[var(--color-hairline-light)] bg-[var(--color-surface)] px-3 py-2 text-sm">{{ $dept->deskripsi_en }}</textarea>
                        </div>
                    </form>
                @endforeach
            </div>
        </section>
    @endif
</x-tata-letak::admin>
