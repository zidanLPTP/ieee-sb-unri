<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Acara;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Mitra;
use App\Models\Pengurus;
use App\Models\PeriodeKepengurusan;
use App\Models\PostinganInstagram;
use App\Services\LayananCachePublik;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardAdminController extends Controller
{
    public function indeks(): View
    {
        return view('admin.dashboard', [
            'ringkasan' => [
                ['label' => 'Acara', 'jumlah' => Acara::count(), 'rute' => route('admin.acara.index')],
                ['label' => 'Berita', 'jumlah' => Berita::count(), 'rute' => route('admin.berita.index')],
                ['label' => 'Galeri', 'jumlah' => Galeri::count(), 'rute' => route('admin.galeri.index')],
                ['label' => 'Pengurus', 'jumlah' => Pengurus::count(), 'rute' => route('admin.kepengurusan.indeks')],
                ['label' => 'Periode', 'jumlah' => PeriodeKepengurusan::count(), 'rute' => route('admin.kepengurusan.indeks')],
                ['label' => 'Mitra', 'jumlah' => Mitra::count(), 'rute' => route('admin.mitra.index')],
                ['label' => 'Instagram', 'jumlah' => PostinganInstagram::count(), 'rute' => route('admin.instagram.index')],
            ],
            'acaraTerbaru' => Acara::query()->latest('created_at')->limit(5)->get(),
            'beritaTerbaru' => Berita::query()->latest('created_at')->limit(5)->get(),
        ]);
    }

    public function segarkanCache(LayananCachePublik $cachePublik): RedirectResponse
    {
        $cachePublik->bersihkan();

        return back()->with('sukses', 'Seluruh cache halaman publik berhasil dibersihkan.');
    }
}
