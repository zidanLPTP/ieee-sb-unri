<?php

namespace App\Http\Controllers;

use App\Contracts\KontrakLayananMedia;
use App\Models\Acara;
use App\Models\Berita;
use App\Models\Departemen;
use App\Models\Mitra;
use App\Models\PeriodeKepengurusan;
use App\Models\PostinganInstagram;
use App\Support\DataOrganisasi;
use Illuminate\Http\Request;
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

        $kalenderAcara = $daftarAcara->map(function (Acara $acara) use ($locale): array {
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

        return view('halaman.beranda', [
            'visi' => DataOrganisasi::visi($locale),
            'daftarMisi' => DataOrganisasi::misi($locale),
            'daftarPilar' => DataOrganisasi::pilar($locale),
            'daftarDepartemen' => Departemen::query()->orderBy('urutan')->get(),
            'daftarMitra' => Mitra::query()->where('is_aktif', true)->orderBy('urutan')->get(),
            'daftarInstagram' => PostinganInstagram::query()->where('is_aktif', true)->orderBy('urutan')->limit(4)->get(),
            'daftarBerita' => Berita::query()->where('status', 'terbit')->orderByDesc('diterbitkan_pada')->limit(4)->get(),
            'kalenderAcara' => $kalenderAcara,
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

        $paramPeriode = $request->query('periode');
        $periodeTerpilih = null;

        if (is_string($paramPeriode) && preg_match('/^\d{4}[-_\/]\d{4}$/', $paramPeriode)) {
            $namaNormal = str_replace(['-', '_'], '/', $paramPeriode);
            $periodeTerpilih = $daftarPeriode->firstWhere('nama_periode', $namaNormal);
        }

        if (! $periodeTerpilih) {
            $periodeTerpilih = $daftarPeriode->firstWhere('is_aktif', true) ?? $daftarPeriode->first();
        }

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

    public function acaraIndeks(): View
    {
        return $this->kerangka(
            __('publik.navigasi.acara'),
            app()->getLocale() === 'id'
                ? 'Daftar agenda kegiatan, lokakarya, seminar, dan kompetisi IEEE SB UNRI.'
                : 'Schedule of workshops, seminars, and technical competitions at IEEE SB UNRI.'
        );
    }

    public function acaraDetail(string $slug): View
    {
        return $this->kerangka(
            __('publik.navigasi.acara')." — {$slug}",
            app()->getLocale() === 'id'
                ? "Informasi lengkap acara untuk slug {$slug}."
                : "Detailed event information for {$slug}."
        );
    }

    public function beritaIndeks(): View
    {
        return $this->kerangka(
            __('publik.navigasi.berita'),
            app()->getLocale() === 'id'
                ? 'Publikasi berita dan liputan kegiatan terbaru IEEE SB UNRI.'
                : 'Latest news and activity reports from IEEE SB UNRI.'
        );
    }

    public function beritaDetail(string $slug): View
    {
        return $this->kerangka(
            __('publik.navigasi.berita')." — {$slug}",
            app()->getLocale() === 'id'
                ? "Artikel berita untuk slug {$slug}."
                : "News article for {$slug}."
        );
    }

    public function galeri(): View
    {
        return $this->kerangka(
            __('publik.navigasi.galeri'),
            app()->getLocale() === 'id'
                ? 'Dokumentasi foto kegiatan IEEE Student Branch Universitas Riau.'
                : 'Activity photo archive of IEEE Student Branch Universitas Riau.'
        );
    }

    public function pendaftaran(): View
    {
        return $this->kerangka(
            __('publik.navigasi.pendaftaran'),
            app()->getLocale() === 'id'
                ? 'Panduan alur pendaftaran dan manfaat keanggotaan mahasiswa IEEE.'
                : 'Membership registration guide and benefits for IEEE student members.'
        );
    }

    private function kerangka(string $judul, string $ringkasan): View
    {
        return view('halaman.kerangka', [
            'judulHalaman' => $judul,
            'labelSeksi' => strtoupper($judul),
            'ringkasan' => $ringkasan,
        ]);
    }
}
