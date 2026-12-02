<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\KontrakLayananMedia;
use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Rules\ValidasiGambarAman;
use App\Services\LayananCachePublik;
use App\Traits\KelolaMediaDanSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BeritaAdminController extends Controller
{
    use KelolaMediaDanSlug;

    public function __construct(
        private readonly KontrakLayananMedia $media,
        private readonly LayananCachePublik $cachePublik,
    ) {}

    public function index(): View
    {
        return view('admin.berita.indeks', [
            'daftarBerita' => Berita::query()->orderByDesc('diterbitkan_pada')->paginate(12),
            'media' => $this->media,
        ]);
    }

    public function create(): View
    {
        return view('admin.berita.form', [
            'berita' => new Berita(),
            'media' => $this->media,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        $this->pastikanMinimalSatuBahasa($data, ['judul']);

        $judulUtama = (string) ($data['judul_id'] ?: $data['judul_en']);
        $data['slug'] = $this->buatSlugUnik(Berita::class, $judulUtama);
        $data['gambar_path'] = $this->gantiGambar($this->media, $request->file('gambar'), null, 'berita');
        $data['diterbitkan_pada'] = $data['diterbitkan_pada'] ?? now();

        Berita::create($data);
        $this->cachePublik->bersihkan();

        return redirect()->route('admin.berita.index')->with('sukses', 'Berita baru berhasil disimpan.');
    }

    public function edit(Berita $berita): View
    {
        return view('admin.berita.form', [
            'berita' => $berita,
            'media' => $this->media,
        ]);
    }

    public function update(Request $request, Berita $berita): RedirectResponse
    {
        $data = $this->validasi($request);
        $this->pastikanMinimalSatuBahasa($data, ['judul']);

        $judulUtama = (string) ($data['judul_id'] ?: $data['judul_en']);
        $data['slug'] = $this->buatSlugUnik(Berita::class, $judulUtama, $berita->id);
        $data['gambar_path'] = $this->gantiGambar($this->media, $request->file('gambar'), $berita->gambar_path, 'berita');

        $berita->update($data);
        $this->cachePublik->bersihkan();

        return redirect()->route('admin.berita.index')->with('sukses', 'Berita berhasil diperbarui.');
    }

    public function destroy(Berita $berita): RedirectResponse
    {
        $this->media->hapus($berita->gambar_path);
        $berita->delete();
        $this->cachePublik->bersihkan();

        return redirect()->route('admin.berita.index')->with('sukses', 'Berita berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validasi(Request $request): array
    {
        return $request->validate([
            'judul_id' => ['nullable', 'string', 'max:255'],
            'judul_en' => ['nullable', 'string', 'max:255'],
            'ringkasan_id' => ['nullable', 'string', 'max:1000'],
            'ringkasan_en' => ['nullable', 'string', 'max:1000'],
            'isi_id' => ['nullable', 'string', 'max:50000'],
            'isi_en' => ['nullable', 'string', 'max:50000'],
            'penulis' => ['required', 'string', 'max:120'],
            'diterbitkan_pada' => ['nullable', 'date'],
            'status' => ['required', 'in:draf,terbit'],
            'gambar' => ['nullable', new ValidasiGambarAman()],
        ]);
    }
}
