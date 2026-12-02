<x-tata-letak::admin judul="Manajemen Postingan Instagram">
    <div class="mb-6 flex items-center justify-between gap-4">
        <p class="text-sm text-[var(--color-ink-muted)]">Kelola kurasi postingan Instagram @ieee.sb.unri untuk beranda.</p>
        <a href="{{ route('admin.instagram.create') }}" class="border border-[var(--color-midnight-blue)] bg-[var(--color-midnight-blue)] px-4 py-2.5 font-mono text-xs font-semibold uppercase text-[var(--color-paper-on-dark)] hover:bg-[var(--color-deep-navy)]">
            + Tambah Postingan
        </a>
    </div>

    <div class="overflow-x-auto border border-[var(--color-hairline-light)] bg-[var(--color-surface)]">
        <table class="w-full border-collapse text-left text-sm">
            <thead>
                <tr class="border-b border-[var(--color-hairline-light)] bg-[var(--color-paper)] font-mono text-[11px] uppercase text-[var(--color-ink-muted)]">
                    <th class="px-4 py-3">Caption</th>
                    <th class="px-4 py-3">Tanggal Posting</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[var(--color-hairline-light)]">
                @forelse ($daftarInstagram as $post)
                    <tr>
                        <td class="px-4 py-3 font-medium text-[var(--color-deep-navy)]">{{ \Illuminate\Support\Str::limit($post->teksBilingual('caption', 'id'), 75) }}</td>
                        <td class="px-4 py-3 font-mono text-xs text-[var(--color-ink-muted)]">{{ $post->tanggal_posting?->format('d M Y') }}</td>
                        <td class="px-4 py-3 font-mono text-xs uppercase">
                            <span class="inline-flex items-center gap-2">
                                <span class="h-1.5 w-1.5 {{ $post->is_aktif ? 'bg-[var(--color-status-success)]' : 'bg-[var(--color-ink-muted)]/40' }}"></span>
                                {{ $post->is_aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right font-mono text-xs">
                            <div class="inline-flex items-center gap-4">
                                <a href="{{ route('admin.instagram.edit', $post) }}" class="text-[var(--color-steel-blue)] hover:underline">Ubah</a>
                                <form method="POST" action="{{ route('admin.instagram.destroy', $post) }}" onsubmit="return confirm('Hapus postingan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-[var(--color-status-error)] hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-[var(--color-ink-muted)]">Belum ada postingan Instagram.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-tata-letak::admin>
