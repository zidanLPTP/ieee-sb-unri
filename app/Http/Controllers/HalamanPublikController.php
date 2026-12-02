<?php

namespace App\Http\Controllers;

use App\Contracts\KontrakLayananMedia;
use App\Models\Acara;
use App\Models\Berita;
use App\Models\Departemen;
use App\Models\Galeri;
use App\Models\Mitra;
use App\Models\Pengurus;
use App\Models\PeriodeKepengurusan;
use App\Models\PostinganInstagram;
use App\Support\DataOrganisasi;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class HalamanPublikController extends Controller
{
    public function __construct(
        private readonly KontrakLayananMedia $media,
    ) {}

    public function beranda(): View
    {
        $locale = app()->getLocale();

        $daftarAcara = Acara::query()
            ->where('status', 'terbit')
            ->orderBy('waktu_mulai')
            ->get();

        return view('halaman.beranda', [
            'visi' => DataOrganisasi::visi($locale),
            'daftarMisi' => DataOrganisasi::misi($locale),
            'daftarPilar' => DataOrganisasi::pilar($locale),
            'daftarDepartemen' => Departemen::query()->orderBy('urutan')->get(),
            'daftarMitra' => Mitra::query()->where('is_aktif', true)->orderBy('urutan')->get(),
            'daftarInstagram' => PostinganInstagram::query()->where('is_aktif', true)->orderBy('urutan')->limit(4)->get(),
            'daftarBerita' => Berita::query()->where('status', 'terbit')->orderByDesc('diterbitkan_pada')->limit(4)->get(),
            'kalenderAcara' => $this->formatKalenderAcara($daftarAcara, $locale),
            'media' => $this->media,
        ]);
    }

    public function tentang(Request $request): View
    {
        $locale = app()->getLocale();

        $daftarPeriode = PeriodeKepengurusan::query()
            ->with(['pengurus.departemen', 'relasiDepartemen.departemen'])
            ->orderBy('urutan')
            ->get();

        $periodeTerpilih = $this->resolvePeriodeTerpilih($daftarPeriode, $request->query('periode'));

        $pengurusPeriode = $periodeTerpilih?->pengurus ?? collect();
        $relasiPeriode = $periodeTerpilih?->relasiDepartemen ?? collect();

        $counselors = $pengurusPeriode->whereIn('jabatan', ['counselor_1', 'counselor_2'])->values();
        $director = $pengurusPeriode->firstWhere('jabatan', 'director');

        $kepalaPerDepartemen = $pengurusPeriode
            ->where('jabatan', 'kepala_departemen')
            ->keyBy('departemen_id');

        $viceDirectors = collect(['vice_director_1', 'vice_director_2', 'vice_director_3'])
            ->map(function (string $jabatan) use ($pengurusPeriode, $relasiPeriode, $kepalaPerDepartemen): array {
                $pejabat = $pengurusPeriode->firstWhere('jabatan', $jabatan);
                $departemenNaungan = $relasiPeriode
                    ->where('jabatan_vice_director', $jabatan)
                    ->sortBy('urutan')
                    ->map(function ($relasi) use ($kepalaPerDepartemen): array {
                        return [
                            'departemen' => $relasi->departemen,
                            'kepala' => $kepalaPerDepartemen->get($relasi->departemen_id),
                        ];
                    })
                    ->values();

                return [
                    'jabatan' => $jabatan,
                    'pejabat' => $pejabat,
                    'departemen' => $departemenNaungan,
                ];
            })
            ->filter(fn (array $item) => $item['pejabat'] !== null || $item['departemen']->isNotEmpty())
            ->values();

        return view('halaman.tentang', [
            'visi' => DataOrganisasi::visi($locale),
            'daftarMisi' => DataOrganisasi::misi($locale),
            'daftarPilar' => DataOrganisasi::pilar($locale),
            'daftarPeriode' => $daftarPeriode,
            'periodeTerpilih' => $periodeTerpilih,
            'counselors' => $counselors,
            'director' => $director,
            'viceDirectors' => $viceDirectors,
            'media' => $this->media,
        ]);
    }

    public function departemenDetail(Request $request, string $kode): View
    {
        $departemen = Departemen::query()->where('kode', $kode)->firstOrFail();

        $daftarPeriode = PeriodeKepengurusan::query()->orderBy('urutan')->get();
        $periodeTerpilih = $this->resolvePeriodeTerpilih($daftarPeriode, $request->query('periode'));

        $kepalaDepartemen = null;
        $daftarAnggota = collect();
        $viceDirectorPembina = null;

        if ($periodeTerpilih) {
            $pengurusDept = Pengurus::query()
                ->where('periode_id', $periodeTerpilih->id)
                ->where('departemen_id', $departemen->id)
                ->orderBy('urutan')
                ->get();

            $kepalaDepartemen = $pengurusDept->firstWhere('jabatan', 'kepala_departemen');
            $daftarAnggota = $pengurusDept->where('jabatan', 'anggota')->values();

            $relasi = $periodeTerpilih->relasiDepartemen()
                ->where('departemen_id', $departemen->id)
                ->first();

            if ($relasi) {
                $viceDirectorPembina = Pengurus::query()
                    ->where('periode_id', $periodeTerpilih->id)
                    ->where('jabatan', $relasi->jabatan_vice_director)
                    ->first();
            }
        }

        return view('halaman.departemen.detail', [
            'departemen' => $departemen,
            'daftarPeriode' => $daftarPeriode,
            'periodeTerpilih' => $periodeTerpilih,
            'kepalaDepartemen' => $kepalaDepartemen,
            'daftarAnggota' => $daftarAnggota,
            'viceDirectorPembina' => $viceDirectorPembina,
            'media' => $this->media,
        ]);
    }

    public function acaraIndeks(Request $request): View
    {
        $locale = app()->getLocale();

        $daftarKategori = Acara::query()
            ->where('status', 'terbit')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        $paramKategori = $request->query('kategori');
        $kategoriTerpilih = is_string($paramKategori) && $daftarKategori->contains($paramKategori)
            ? $paramKategori
            : null;

        $daftarAcara = Acara::query()
            ->where('status', 'terbit')
            ->when($kategoriTerpilih, fn ($q) => $q->where('kategori', $kategoriTerpilih))
            ->orderBy('waktu_mulai')
            ->get();

        $batasSekarang = now()->startOfDay();
        $acaraMendatang = $daftarAcara->filter(fn (Acara $a) => $a->waktu_mulai && $a->waktu_mulai->gte($batasSekarang))->values();
        $acaraArsip = $daftarAcara->filter(fn (Acara $a) => $a->waktu_mulai && $a->waktu_mulai->lt($batasSekarang))->sortByDesc('waktu_mulai')->values();

        return view('halaman.acara.indeks', [
            'daftarKategori' => $daftarKategori,
            'kategoriTerpilih' => $kategoriTerpilih,
            'acaraMendatang' => $acaraMendatang,
            'acaraArsip' => $acaraArsip,
            'kalenderAcara' => $this->formatKalenderAcara($daftarAcara, $locale),
            'media' => $this->media,
        ]);
    }

    public function acaraDetail(string $slug): View
    {
        $acara = Acara::query()
            ->where('slug', $slug)
            ->where('status', 'terbit')
            ->firstOrFail();

        return view('halaman.acara.detail', [
            'acara' => $acara,
            'media' => $this->media,
        ]);
    }

    public function beritaIndeks(): View
    {
        $daftarBerita = Berita::query()
            ->where('status', 'terbit')
            ->orderByDesc('diterbitkan_pada')
            ->paginate(6);

        return view('halaman.berita.indeks', [
            'daftarBerita' => $daftarBerita,
            'media' => $this->media,
        ]);
    }

    public function beritaDetail(string $slug): View
    {
        $berita = Berita::query()
            ->where('slug', $slug)
            ->where('status', 'terbit')
            ->firstOrFail();

        $rekomendasi = Berita::query()
            ->where('status', 'terbit')
            ->where('id', '!=', $berita->id)
            ->orderByDesc('diterbitkan_pada')
            ->limit(3)
            ->get();

        return view('halaman.berita.detail', [
            'berita' => $berita,
            'rekomendasi' => $rekomendasi,
            'media' => $this->media,
        ]);
    }

    public function galeri(Request $request): View
    {
        $locale = app()->getLocale();

        $daftarAlbum = Galeri::query()
            ->distinct()
            ->orderBy('nama_album')
            ->pluck('nama_album');

        $paramAlbum = $request->query('album');
        $albumTerpilih = is_string($paramAlbum) && $daftarAlbum->contains($paramAlbum)
            ? $paramAlbum
            : null;

        $daftarGaleri = Galeri::query()
            ->when($albumTerpilih, fn ($q) => $q->where('nama_album', $albumTerpilih))
            ->orderBy('urutan')
            ->orderByDesc('tanggal_kegiatan')
            ->get();

        $dataLightbox = $daftarGaleri->map(fn (Galeri $item): array => [
            'id' => $item->id,
            'judul' => $item->teksBilingual('judul', $locale) ?? '',
            'keterangan' => $item->teksBilingual('keterangan', $locale) ?? '',
            'album' => DataOrganisasi::labelKategoriGaleri($item->nama_album, $locale),
            'tanggal' => $item->tanggal_kegiatan?->format('d M Y') ?? '',
            'gambar_url' => $this->media->url($item->gambar_path),
        ])->values();

        return view('halaman.galeri', [
            'daftarAlbum' => $daftarAlbum,
            'albumTerpilih' => $albumTerpilih,
            'daftarGaleri' => $daftarGaleri,
            'dataLightbox' => $dataLightbox,
            'media' => $this->media,
        ]);
    }

    public function pendaftaran(): View
    {
        $locale = app()->getLocale();

        return view('halaman.pendaftaran', [
            'daftarManfaat' => DataOrganisasi::manfaatKeanggotaan($locale),
            'daftarAlur' => DataOrganisasi::alurPendaftaran($locale),
            'daftarFaq' => DataOrganisasi::faqPendaftaran($locale),
        ]);
    }

    private function resolvePeriodeTerpilih(Collection $daftarPeriode, mixed $paramPeriode): ?PeriodeKepengurusan
    {
        if (is_string($paramPeriode) && preg_match('/^\d{4}[-_\/]\d{4}$/', $paramPeriode)) {
            $namaNormal = str_replace(['-', '_'], '/', $paramPeriode);
            $cocok = $daftarPeriode->firstWhere('nama_periode', $namaNormal);
            if ($cocok) {
                return $cocok;
            }
        }

        return $daftarPeriode->firstWhere('is_aktif', true) ?? $daftarPeriode->first();
    }

    private function formatKalenderAcara(Collection $daftarAcara, string $locale): Collection
    {
        return $daftarAcara->map(function (Acara $acara) use ($locale): array {
            $jamMulai = $acara->waktu_mulai?->format('H:i');
            $jamSelesai = $acara->waktu_selesai?->format('H:i');
            $rentangJam = $jamMulai ? ($jamSelesai ? "{$jamMulai} – {$jamSelesai} WIB" : "{$jamMulai} WIB") : '';

            return [
                'id' => $acara->id,
                'slug' => $acara->slug,
                'tanggal' => $acara->waktu_mulai?->format('Y-m-d'),
                'judul' => $acara->teksBilingual('judul', $locale) ?? '',
                'kategori' => strtoupper($acara->kategori),
                'tipe_lokasi' => strtoupper($acara->tipe_lokasi),
                'jam' => $rentangJam,
                'lokasi' => $acara->lokasi_detail ?? '',
                'url_detail' => route("{$locale}.acara.detail", ['slug' => $acara->slug]),
                'tautan_pendaftaran' => $acara->tautan_pendaftaran,
            ];
        })->values();
    }
}
