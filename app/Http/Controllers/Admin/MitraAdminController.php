<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\KontrakLayananMedia;
use App\Http\Controllers\Controller;
use App\Models\Mitra;
use App\Rules\ValidasiGambarAman;
use App\Services\LayananCachePublik;
use App\Traits\KelolaMediaDanSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MitraAdminController extends Controller
{
    use KelolaMediaDanSlug;

    public function __construct(
        private readonly KontrakLayananMedia $media,
        private readonly LayananCachePublik $cachePublik,
    ) {}

    public function index(): View
    {
        return view('admin.mitra.indeks', [
            'daftarMitra' => Mitra::query()->orderBy('urutan')->paginate(12),
            'media' => $this->media,
        ]);
    }

    public function create(): View
    {
        return view('admin.mitra.form', [
            'mitra' => new Mitra(),
            'media' => $this->media,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        $data['logo_path'] = $this->gantiGambar($this->media, $request->file('logo'), null, 'mitra');
        $data['is_aktif'] = $request->boolean('is_aktif');
        $data['urutan'] = (int) ($data['urutan'] ?? 0);

        Mitra::create($data);
        $this->cachePublik->bersihkan();

        return redirect()->route('admin.mitra.index')->with('sukses', 'Mitra baru berhasil ditambahkan.');
    }

    public function edit(Mitra $mitra): View
    {
        return view('admin.mitra.form', [
            'mitra' => $mitra,
            'media' => $this->media,
        ]);
    }

    public function update(Request $request, Mitra $mitra): RedirectResponse
    {
        $data = $this->validasi($request);
        $data['logo_path'] = $this->gantiGambar($this->media, $request->file('logo'), $mitra->logo_path, 'mitra');
        $data['is_aktif'] = $request->boolean('is_aktif');
        $data['urutan'] = (int) ($data['urutan'] ?? 0);

        $mitra->update($data);
        $this->cachePublik->bersihkan();

        return redirect()->route('admin.mitra.index')->with('sukses', 'Data mitra berhasil diperbarui.');
    }

    public function destroy(Mitra $mitra): RedirectResponse
    {
        $this->media->hapus($mitra->logo_path);
        $mitra->delete();
        $this->cachePublik->bersihkan();

        return redirect()->route('admin.mitra.index')->with('sukses', 'Mitra berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'tautan_website' => ['nullable', 'url:http,https', 'max:255'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'logo' => ['nullable', new ValidasiGambarAman()],
        ]);
    }
}
