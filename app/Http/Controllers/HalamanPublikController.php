<?php

namespace App\Http\Controllers;

use App\Models\Acara;
use App\Models\Departemen;
use Illuminate\View\View;

class HalamanPublikController extends Controller
{
    public function beranda(): View
    {
        return view('halaman.beranda', [
            'daftarDepartemen' => Departemen::query()->orderBy('urutan')->get(),
            'daftarAcara' => Acara::query()
                ->where('status', 'terbit')
                ->orderBy('waktu_mulai')
                ->limit(4)
                ->get(),
        ]);
    }

    public function tentang(): View
    {
        return $this->kerangka(
            __('publik.navigasi.tentang'),
            app()->getLocale() === 'id'
                ? 'Halaman profil organisasi, visi, misi, dan struktur kepengurusan lintas periode IEEE SB UNRI.'
                : 'Organization profile, vision, missions, and multi-term officer hierarchy of IEEE SB UNRI.'
        );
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
