<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\KontrakLayananMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SimpanInstagramRequest;
use App\Models\PostinganInstagram;
use App\Services\LayananCachePublik;
use App\Traits\KelolaMediaDanSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InstagramAdminController extends Controller
{
    use KelolaMediaDanSlug;

    public function __construct(
        private readonly KontrakLayananMedia $media,
        private readonly LayananCachePublik $cachePublik,
    ) {}

    public function index(): View
    {
        return view('admin.instagram.indeks', [
            'daftarInstagram' => PostinganInstagram::query()->orderBy('urutan')->orderByDesc('tanggal_posting')->paginate(12),
            'media' => $this->media,
        ]);
    }

    public function create(): View
    {
        return view('admin.instagram.form', [
            'instagram' => new PostinganInstagram(),
            'media' => $this->media,
        ]);
    }

    public function store(SimpanInstagramRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $data['gambar_path'] = $this->gantiGambar($this->media, $request->file('gambar'), null, 'instagram');
        $data['is_aktif'] = $request->boolean('is_aktif');
        $data['urutan'] = (int) ($data['urutan'] ?? 0);

        PostinganInstagram::create($data);
        $this->cachePublik->bersihkan();

        return redirect()->route('admin.instagram.index')->with('sukses', 'Postingan Instagram berhasil ditambahkan.');
    }

    public function edit(PostinganInstagram $instagram): View
    {
        return view('admin.instagram.form', [
            'instagram' => $instagram,
            'media' => $this->media,
        ]);
    }

    public function update(SimpanInstagramRequest $request, PostinganInstagram $instagram): RedirectResponse
    {
        $data = $request->validated();

        $data['gambar_path'] = $this->gantiGambar($this->media, $request->file('gambar'), $instagram->gambar_path, 'instagram');
        $data['is_aktif'] = $request->boolean('is_aktif');
        $data['urutan'] = (int) ($data['urutan'] ?? 0);

        $instagram->update($data);
        $this->cachePublik->bersihkan();

        return redirect()->route('admin.instagram.index')->with('sukses', 'Postingan Instagram berhasil diperbarui.');
    }

    public function destroy(PostinganInstagram $instagram): RedirectResponse
    {
        $this->media->hapus($instagram->gambar_path);
        $instagram->delete();
        $this->cachePublik->bersihkan();

        return redirect()->route('admin.instagram.index')->with('sukses', 'Postingan Instagram berhasil dihapus.');
    }
}
