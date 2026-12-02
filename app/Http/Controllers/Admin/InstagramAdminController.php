<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\KontrakLayananMedia;
use App\Http\Controllers\Controller;
use App\Models\PostinganInstagram;
use App\Rules\ValidasiGambarAman;
use App\Services\LayananCachePublik;
use App\Traits\KelolaMediaDanSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        $this->pastikanMinimalSatuBahasa($data, ['caption']);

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

    public function update(Request $request, PostinganInstagram $instagram): RedirectResponse
    {
        $data = $this->validasi($request);
        $this->pastikanMinimalSatuBahasa($data, ['caption']);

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

    /**
     * @return array<string, mixed>
     */
    private function validasi(Request $request): array
    {
        return $request->validate([
            'tautan_post' => ['required', 'url:http,https', 'max:255'],
            'caption_id' => ['nullable', 'string', 'max:2000'],
            'caption_en' => ['nullable', 'string', 'max:2000'],
            'tanggal_posting' => ['required', 'date'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'gambar' => ['nullable', new ValidasiGambarAman()],
        ]);
    }
}
