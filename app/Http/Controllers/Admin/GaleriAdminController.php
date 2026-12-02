<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\KontrakLayananMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SimpanGaleriRequest;
use App\Models\Galeri;
use App\Services\LayananCachePublik;
use App\Traits\KelolaMediaDanSlug;
use Illuminate\Http\RedirectResponse;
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

    public function store(SimpanGaleriRequest $request): RedirectResponse
    {
        $data = $request->validated();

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

    public function update(SimpanGaleriRequest $request, Galeri $galeri): RedirectResponse
    {
        $data = $request->validated();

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
}
