<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\KontrakLayananMedia;
use App\Http\Controllers\Controller;
use App\Models\Acara;
use App\Rules\ValidasiGambarAman;
use App\Services\LayananCachePublik;
use App\Traits\KelolaMediaDanSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AcaraAdminController extends Controller
{
    use KelolaMediaDanSlug;

    public function __construct(
        private readonly KontrakLayananMedia $media,
        private readonly LayananCachePublik $cachePublik,
    ) {}

    public function index(): View
    {
        return view('admin.acara.indeks', [
            'daftarAcara' => Acara::query()->orderByDesc('waktu_mulai')->paginate(12),
            'media' => $this->media,
        ]);
    }

    public function create(): View
    {
        return view('admin.acara.form', [
            'acara' => new Acara(),
            'media' => $this->media,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        $this->pastikanMinimalSatuBahasa($data, ['judul']);

        $judulUtama = (string) ($data['judul_id'] ?: $data['judul_en']);
        $data['slug'] = $this->buatSlugUnik(Acara::class, $judulUtama);
        $data['poster_path'] = $this->gantiGambar($this->media, $request->file('poster'), null, 'acara');

        Acara::create($data);
        $this->cachePublik->bersihkan();

        return redirect()->route('admin.acara.index')->with('sukses', 'Acara baru berhasil disimpan.');
    }

    public function edit(Acara $acara): View
    {
        return view('admin.acara.form', [
            'acara' => $acara,
            'media' => $this->media,
        ]);
    }

    public function update(Request $request, Acara $acara): RedirectResponse
    {
        $data = $this->validasi($request);
        $this->pastikanMinimalSatuBahasa($data, ['judul']);

        $judulUtama = (string) ($data['judul_id'] ?: $data['judul_en']);
        $data['slug'] = $this->buatSlugUnik(Acara::class, $judulUtama, $acara->id);
        $data['poster_path'] = $this->gantiGambar($this->media, $request->file('poster'), $acara->poster_path, 'acara');

        $acara->update($data);
        $this->cachePublik->bersihkan();

        return redirect()->route('admin.acara.index')->with('sukses', 'Data acara berhasil diperbarui.');
    }

    public function destroy(Acara $acara): RedirectResponse
    {
        $this->media->hapus($acara->poster_path);
        $acara->delete();
        $this->cachePublik->bersihkan();

        return redirect()->route('admin.acara.index')->with('sukses', 'Acara berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validasi(Request $request): array
    {
        return $request->validate([
            'judul_id' => ['nullable', 'string', 'max:255'],
            'judul_en' => ['nullable', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:80'],
            'deskripsi_id' => ['nullable', 'string', 'max:20000'],
            'deskripsi_en' => ['nullable', 'string', 'max:20000'],
            'waktu_mulai' => ['required', 'date'],
            'waktu_selesai' => ['nullable', 'date', 'after_or_equal:waktu_mulai'],
            'tipe_lokasi' => ['required', 'in:offline,online,hybrid'],
            'lokasi_detail' => ['nullable', 'string', 'max:255'],
            'tautan_pendaftaran' => ['nullable', 'url:http,https', 'max:255'],
            'status' => ['required', 'in:draf,terbit'],
            'poster' => ['nullable', new ValidasiGambarAman()],
        ]);
    }
}
