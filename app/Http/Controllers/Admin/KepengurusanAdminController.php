<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\KontrakLayananMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PerbaruiDepartemenRequest;
use App\Http\Requests\Admin\PerbaruiRelasiDepartemenRequest;
use App\Http\Requests\Admin\SimpanPengurusRequest;
use App\Http\Requests\Admin\SimpanPeriodeRequest;
use App\Models\Departemen;
use App\Models\Pengurus;
use App\Models\PeriodeKepengurusan;
use App\Models\RelasiPeriodeDepartemen;
use App\Services\LayananCachePublik;
use App\Traits\KelolaMediaDanSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KepengurusanAdminController extends Controller
{
    use KelolaMediaDanSlug;

    public function __construct(
        private readonly KontrakLayananMedia $media,
        private readonly LayananCachePublik $cachePublik,
    ) {}

    public function indeks(Request $request): View
    {
        $daftarPeriode = PeriodeKepengurusan::query()->orderBy('urutan')->get();

        $periodeId = $request->integer('periode_id');
        $periodeTerpilih = $periodeId > 0
            ? $daftarPeriode->firstWhere('id', $periodeId)
            : null;

        if (! $periodeTerpilih) {
            $periodeTerpilih = $daftarPeriode->firstWhere('is_aktif', true) ?? $daftarPeriode->first();
        }

        $daftarDepartemen = Departemen::query()->orderBy('urutan')->get();

        $relasiAktif = $periodeTerpilih
            ? RelasiPeriodeDepartemen::query()
                ->where('periode_id', $periodeTerpilih->id)
                ->pluck('jabatan_vice_director', 'departemen_id')
            : collect();

        $daftarPengurus = $periodeTerpilih
            ? Pengurus::query()
                ->with('departemen')
                ->where('periode_id', $periodeTerpilih->id)
                ->orderBy('urutan')
                ->get()
            : collect();

        return view('admin.kepengurusan.indeks', [
            'daftarPeriode' => $daftarPeriode,
            'periodeTerpilih' => $periodeTerpilih,
            'daftarDepartemen' => $daftarDepartemen,
            'relasiAktif' => $relasiAktif,
            'daftarPengurus' => $daftarPengurus,
            'media' => $this->media,
        ]);
    }

    public function simpanPeriode(SimpanPeriodeRequest $request): RedirectResponse
    {
        $data = $request->validated();

        PeriodeKepengurusan::create([
            'nama_periode' => $data['nama_periode'],
            'is_aktif' => false,
            'urutan' => (int) ($data['urutan'] ?? 0),
        ]);

        $this->cachePublik->bersihkan();

        return back()->with('sukses', 'Periode kepengurusan baru berhasil ditambahkan.');
    }

    public function aktifkanPeriode(PeriodeKepengurusan $periode): RedirectResponse
    {
        DB::transaction(function () use ($periode): void {
            PeriodeKepengurusan::query()->update(['is_aktif' => false]);
            $periode->update(['is_aktif' => true]);
        });

        $this->cachePublik->bersihkan();

        return back()->with('sukses', "Periode {$periode->nama_periode} kini menjadi periode aktif.");
    }

    public function hapusPeriode(PeriodeKepengurusan $periode): RedirectResponse
    {
        if (PeriodeKepengurusan::count() <= 1) {
            return back()->withErrors(['periode' => 'Minimal harus tersisa satu periode kepengurusan.']);
        }

        $periode->delete();
        $this->cachePublik->bersihkan();

        return redirect()->route('admin.kepengurusan.indeks')->with('sukses', 'Periode kepengurusan berhasil dihapus.');
    }

    public function perbaruiDepartemen(PerbaruiDepartemenRequest $request, Departemen $departemen): RedirectResponse
    {
        $data = $request->validated();

        $departemen->update($data);
        $this->cachePublik->bersihkan();

        return back()->with('sukses', "Data departemen {$departemen->nama_en} berhasil diperbarui.");
    }

    public function perbaruiRelasi(PerbaruiRelasiDepartemenRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data): void {
            $urutan = 1;
            foreach ($data['relasi'] as $departemenId => $jabatanVd) {
                if (! Departemen::whereKey($departemenId)->exists()) {
                    continue;
                }

                RelasiPeriodeDepartemen::updateOrCreate(
                    [
                        'periode_id' => (int) $data['periode_id'],
                        'departemen_id' => (int) $departemenId,
                    ],
                    [
                        'jabatan_vice_director' => $jabatanVd,
                        'urutan' => $urutan++,
                    ]
                );
            }
        });

        $this->cachePublik->bersihkan();

        return redirect()
            ->route('admin.kepengurusan.indeks', ['periode_id' => $data['periode_id']])
            ->with('sukses', 'Relasi Vice Director ke Departemen berhasil disimpan.');
    }

    public function simpanPengurus(SimpanPengurusRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['foto_path'] = $this->gantiGambar($this->media, $request->file('foto'), null, 'pengurus');
        $data['urutan'] = (int) ($data['urutan'] ?? 0);

        Pengurus::create($data);
        $this->cachePublik->bersihkan();

        return redirect()
            ->route('admin.kepengurusan.indeks', ['periode_id' => $data['periode_id']])
            ->with('sukses', 'Anggota pengurus berhasil ditambahkan.');
    }

    public function editPengurus(Pengurus $pengurus): View
    {
        return view('admin.kepengurusan.edit-pengurus', [
            'pengurus' => $pengurus,
            'daftarPeriode' => PeriodeKepengurusan::query()->orderBy('urutan')->get(),
            'daftarDepartemen' => Departemen::query()->orderBy('urutan')->get(),
            'media' => $this->media,
        ]);
    }

    public function perbaruiPengurus(SimpanPengurusRequest $request, Pengurus $pengurus): RedirectResponse
    {
        $data = $request->validated();
        $data['foto_path'] = $this->gantiGambar($this->media, $request->file('foto'), $pengurus->foto_path, 'pengurus');
        $data['urutan'] = (int) ($data['urutan'] ?? 0);

        $pengurus->update($data);
        $this->cachePublik->bersihkan();

        return redirect()
            ->route('admin.kepengurusan.indeks', ['periode_id' => $data['periode_id']])
            ->with('sukses', 'Data pengurus berhasil diperbarui.');
    }

    public function hapusPengurus(Pengurus $pengurus): RedirectResponse
    {
        $periodeId = $pengurus->periode_id;
        $this->media->hapus($pengurus->foto_path);
        $pengurus->delete();
        $this->cachePublik->bersihkan();

        return redirect()
            ->route('admin.kepengurusan.indeks', ['periode_id' => $periodeId])
            ->with('sukses', 'Data pengurus berhasil dihapus.');
    }
}
