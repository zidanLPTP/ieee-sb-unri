<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\KontrakLayananMedia;
use App\Http\Controllers\Controller;
use App\Models\Departemen;
use App\Models\Pengurus;
use App\Models\PeriodeKepengurusan;
use App\Models\RelasiPeriodeDepartemen;
use App\Rules\ValidasiGambarAman;
use App\Services\LayananCachePublik;
use App\Traits\KelolaMediaDanSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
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

    public function simpanPeriode(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_periode' => ['required', 'string', 'max:20', 'unique:periode_kepengurusan,nama_periode'],
            'urutan' => ['nullable', 'integer', 'min:0'],
        ]);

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

    public function perbaruiDepartemen(Request $request, Departemen $departemen): RedirectResponse
    {
        $data = $request->validate([
            'nama_id' => ['nullable', 'string', 'max:255'],
            'nama_en' => ['nullable', 'string', 'max:255'],
            'deskripsi_id' => ['nullable', 'string', 'max:2000'],
            'deskripsi_en' => ['nullable', 'string', 'max:2000'],
        ]);
        $this->pastikanMinimalSatuBahasa($data, ['nama']);

        $departemen->update($data);
        $this->cachePublik->bersihkan();

        return back()->with('sukses', "Data departemen {$departemen->nama_en} berhasil diperbarui.");
    }

    public function perbaruiRelasi(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'periode_id' => ['required', 'exists:periode_kepengurusan,id'],
            'relasi' => ['required', 'array'],
            'relasi.*' => ['required', 'in:vice_director_1,vice_director_2,vice_director_3'],
        ]);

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

    public function simpanPengurus(Request $request): RedirectResponse
    {
        $data = $this->validasiPengurus($request);
        $this->validasiKeunikanJabatan($data);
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

    public function perbaruiPengurus(Request $request, Pengurus $pengurus): RedirectResponse
    {
        $data = $this->validasiPengurus($request);
        $this->validasiKeunikanJabatan($data, $pengurus->id);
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

    /**
     * @return array<string, mixed>
     */
    private function validasiPengurus(Request $request): array
    {
        return $request->validate([
            'periode_id' => ['required', 'exists:periode_kepengurusan,id'],
            'departemen_id' => ['nullable', 'exists:departemen,id'],
            'nama' => ['required', 'string', 'max:255'],
            'jabatan' => ['required', 'in:counselor_1,counselor_2,director,vice_director_1,vice_director_2,vice_director_3,kepala_departemen,anggota'],
            'label_jabatan_id' => ['nullable', 'string', 'max:255'],
            'label_jabatan_en' => ['nullable', 'string', 'max:255'],
            'linkedin_url' => ['nullable', 'url:http,https', 'max:255'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'foto' => ['nullable', new ValidasiGambarAman()],
        ]);
    }

    /**
     * Pastikan jabatan pimpinan (maks. 1/periode) dan kepala departemen (maks. 1/periode/departemen) unik.
     *
     * @param  array<string, mixed>  $data
     */
    private function validasiKeunikanJabatan(array $data, ?int $abaikanId = null): void
    {
        $jabatan = (string) $data['jabatan'];
        $periodeId = (int) $data['periode_id'];
        $departemenId = ! empty($data['departemen_id']) ? (int) $data['departemen_id'] : null;

        $jabatanTunggal = [
            'counselor_1',
            'counselor_2',
            'director',
            'vice_director_1',
            'vice_director_2',
            'vice_director_3',
        ];

        if (in_array($jabatan, $jabatanTunggal, true)) {
            $sudahAda = Pengurus::query()
                ->where('periode_id', $periodeId)
                ->where('jabatan', $jabatan)
                ->when($abaikanId !== null, fn ($q) => $q->where('id', '!=', $abaikanId))
                ->exists();

            if ($sudahAda) {
                throw ValidationException::withMessages([
                    'jabatan' => 'Jabatan pimpinan ini sudah terisi pada periode terpilih (maksimal 1 orang per periode).',
                ]);
            }

            return;
        }

        if (in_array($jabatan, ['kepala_departemen', 'anggota'], true) && $departemenId === null) {
            throw ValidationException::withMessages([
                'departemen_id' => 'Departemen wajib dipilih untuk jabatan Kepala Departemen atau Anggota.',
            ]);
        }

        if ($jabatan === 'kepala_departemen') {
            $sudahAda = Pengurus::query()
                ->where('periode_id', $periodeId)
                ->where('jabatan', 'kepala_departemen')
                ->where('departemen_id', $departemenId)
                ->when($abaikanId !== null, fn ($q) => $q->where('id', '!=', $abaikanId))
                ->exists();

            if ($sudahAda) {
                throw ValidationException::withMessages([
                    'jabatan' => 'Kepala Departemen untuk departemen dan periode ini sudah terisi (maksimal 1 orang).',
                ]);
            }
        }
    }
}
