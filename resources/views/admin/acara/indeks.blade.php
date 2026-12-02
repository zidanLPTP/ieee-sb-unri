<x-tata-letak::admin judul="Manajemen Acara">
    <div class="mb-6 flex items-center justify-between gap-4">
        <p class="text-sm text-[var(--color-ink-muted)]">Kelola jadwal workshop, seminar, webinar, dan kompetisi.</p>
        <a
            href="{{ route('admin.acara.create') }}"
            class="border border-[var(--color-midnight-blue)] bg-[var(--color-midnight-blue)] px-4 py-2.5 font-mono text-xs font-semibold uppercase text-[var(--color-paper-on-dark)] hover:bg-[var(--color-deep-navy)]"
        >
            + Tambah Acara
        </a>
    </div>

    <div class="overflow-x-auto border border-[var(--color-hairline-light)] bg-[var(--color-surface)]">
        <table class="w-full border-collapse text-left text-sm">
            <thead>
                <tr class="border-b border-[var(--color-hairline-light)] bg-[var(--color-paper)] font-mono text-[11px] uppercase text-[var(--color-ink-muted)]">
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Waktu Mulai</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[var(--color-hairline-light)]">
                @forelse ($daftarAcara as $acara)
                    <tr>
                        <td class="px-4 py-3 font-medium text-[var(--color-deep-navy)]">
                            {{ $acara->teksBilingual('judul', 'id') }}
                        </td>
                        <td class="px-4 py-3 font-mono text-xs text-[var(--color-ink-muted)]">
                            {{ strtoupper($acara->kategori) }} &middot; {{ strtoupper($acara->tipe_lokasi) }}
                        </td>
                        <td class="px-4 py-3 font-mono text-xs text-[var(--color-ink-muted)]">
                            {{ $acara->waktu_mulai?->format('d M Y H:i') }}
                        </td>
                        <td class="px-4 py-3 font-mono text-xs uppercase">
                            <span class="inline-flex items-center gap-2">
                                <span class="h-1.5 w-1.5 {{ $acara->status === 'terbit' ? 'bg-[var(--color-status-success)]' : 'bg-[var(--color-muted-gold)]' }}"></span>
                                {{ $acara->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right font-mono text-xs">
                            <div class="inline-flex items-center gap-4">
                                <a href="{{ route('admin.acara.edit', $acara) }}" class="text-[var(--color-steel-blue)] hover:underline">Ubah</a>
                                <form method="POST" action="{{ route('admin.acara.destroy', $acara) }}" onsubmit="return confirm('Hapus acara ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-[var(--color-status-error)] hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-[var(--color-ink-muted)]">Belum ada data acara.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($daftarAcara->hasPages())
        <div class="mt-4">{{ $daftarAcara->links() }}</div>
    @endif
</x-tata-letak::admin>
