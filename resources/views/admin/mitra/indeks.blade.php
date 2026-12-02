<x-tata-letak::admin judul="Manajemen Mitra / Partner PT">
    <div class="mb-6 flex items-center justify-between gap-4">
        <p class="text-sm text-[var(--color-ink-muted)]">Kelola daftar mitra industri dan instansi kolaborator.</p>
        <a href="{{ route('admin.mitra.create') }}" class="border border-[var(--color-midnight-blue)] bg-[var(--color-midnight-blue)] px-4 py-2.5 font-mono text-xs font-semibold uppercase text-[var(--color-paper-on-dark)] hover:bg-[var(--color-deep-navy)]">
            + Tambah Mitra
        </a>
    </div>

    <div class="overflow-x-auto border border-[var(--color-hairline-light)] bg-[var(--color-surface)]">
        <table class="w-full border-collapse text-left text-sm">
            <thead>
                <tr class="border-b border-[var(--color-hairline-light)] bg-[var(--color-paper)] font-mono text-[11px] uppercase text-[var(--color-ink-muted)]">
                    <th class="px-4 py-3">Nama Mitra</th>
                    <th class="px-4 py-3">Website</th>
                    <th class="px-4 py-3">Urutan</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[var(--color-hairline-light)]">
                @forelse ($daftarMitra as $mitra)
                    <tr>
                        <td class="px-4 py-3 font-medium text-[var(--color-deep-navy)]">{{ $mitra->nama }}</td>
                        <td class="px-4 py-3 font-mono text-xs text-[var(--color-ink-muted)]">{{ $mitra->tautan_website ?? '—' }}</td>
                        <td class="px-4 py-3 font-mono text-xs">{{ $mitra->urutan }}</td>
                        <td class="px-4 py-3 font-mono text-xs uppercase">
                            <span class="inline-flex items-center gap-2">
                                <span class="h-1.5 w-1.5 {{ $mitra->is_aktif ? 'bg-[var(--color-status-success)]' : 'bg-[var(--color-ink-muted)]/40' }}"></span>
                                {{ $mitra->is_aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right font-mono text-xs">
                            <div class="inline-flex items-center gap-4">
                                <a href="{{ route('admin.mitra.edit', $mitra) }}" class="text-[var(--color-steel-blue)] hover:underline">Ubah</a>
                                <form method="POST" action="{{ route('admin.mitra.destroy', $mitra) }}" onsubmit="return confirm('Hapus mitra ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-[var(--color-status-error)] hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-[var(--color-ink-muted)]">Belum ada data mitra.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-tata-letak::admin>
