<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\KontrakLayananMedia;
use App\Http\Controllers\Controller;
use App\Models\Galeri;
use App\Rules\ValidasiGambarAman;
use App\Services\LayananCachePublik;
use App\Traits\KelolaMediaDanSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GaleriAdminController extends Controller
{
    use KelolaMediaDanSlug;

    public function __construct(
        private readonly KontrakLayananMedia $media,
        private readonly LayananCachePublik $cachePublik,
    ) {}

    public function index(): View
    {
        return view('admin.galeri.indeks', [
            'daftarGaleri' => Galeri::query()->orderBy('urutan')->orderByDesc('tanggal_kegiatan')->paginate(12),
            'media' => $this->media,
        ]);
    }

    public function create(): View
    {
        return view('admin.galeri.form', [
            'galeri' => new Galeri(),
            'media' => $this->media,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        $this->pastikanMinimalSatuBahasa($data, ['judul']);

        $data['gambar_path'] = $this->gantiGambar($this->media, $request->file('gambar'), null, 'galeri');
        $data['urutan'] = (int) ($data['urutan'] ?? 0);

        Galeri::create($data);
        $this->cachePublik->bersihkan();

        return redirect()->route('admin.galeri.index')->with('sukses', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Galeri $galeri): View
    {
        return view('admin.galeri.form', [
            'galeri' => $galeri,
            'media' => $this->media,
        ]);
    }

    public function update(Request $request, Galeri $galeri): RedirectResponse
    {
        $data = $this->validasi($request);
        $this->pastikanMinimalSatuBahasa($data, ['judul']);

        $data['gambar_path'] = $this->gantiGambar($this->media, $request->file('gambar'), $galeri->gambar_path, 'galeri');
        $data['urutan'] = (int) ($data['urutan'] ?? 0);

        $galeri->update($data);
        $this->cachePublik->bersihkan();

        return redirect()->route('admin.galeri.index')->with('sukses', 'Data galeri berhasil diperbarui.');
    }

    public function destroy(Galeri $galeri): RedirectResponse
    {
        $this->media->hapus($galeri->gambar_path);
        $galeri->delete();
        $this->cachePublik->bersihkan();

        return redirect()->route('admin.galeri.index')->with('sukses', 'Foto galeri berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validasi(Request $request): array
    {
        return $request->validate([
            'judul_id' => ['nullable', 'string', 'max:255'],
            'judul_en' => ['nullable', 'string', 'max:255'],
            'keterangan_id' => ['nullable', 'string', 'max:1000'],
            'keterangan_en' => ['nullable', 'string', 'max:1000'],
            'nama_album' => ['required', 'string', 'max:120'],
            'tanggal_kegiatan' => ['required', 'date'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'gambar' => ['nullable', new ValidasiGambarAman()],
        ]);
    }
}
