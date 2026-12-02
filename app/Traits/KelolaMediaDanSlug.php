<?php

namespace App\Traits;

use App\Contracts\KontrakLayananMedia;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

trait KelolaMediaDanSlug
{
    /**
     * Menghasilkan slug unik dari judul yang tersedia.
     */
    protected function buatSlugUnik(string $modelClass, string $judul, ?int $abaikanId = null): string
    {
        $dasar = Str::slug($judul);
        if ($dasar === '') {
            $dasar = 'item';
        }

        $slug = $dasar;
        $urut = 2;

        while (
            $modelClass::query()
                ->where('slug', $slug)
                ->when($abaikanId !== null, fn ($q) => $q->where('id', '!=', $abaikanId))
                ->exists()
        ) {
            $slug = "{$dasar}-{$urut}";
            $urut++;
        }

        return $slug;
    }

    /**
     * Mengunggah gambar baru dan menghapus berkas lama jika ada.
     */
    protected function gantiGambar(
        KontrakLayananMedia $media,
        ?UploadedFile $fileBaru,
        ?string $pathLama,
        string $folder
    ): ?string {
        if (! $fileBaru instanceof UploadedFile) {
            return $pathLama;
        }

        $pathBaru = $media->unggah($fileBaru, $folder);
        if ($pathLama !== null && $pathLama !== '') {
            $media->hapus($pathLama);
        }

        return $pathBaru;
    }

    /**
     * Memastikan minimal salah satu bahasa (ID atau EN) terisi untuk Smart Fallback.
     *
     * @param  array<string, mixed>  $data
     * @param  array<int, string>  $daftarKolom
     */
    protected function pastikanMinimalSatuBahasa(array $data, array $daftarKolom): void
    {
        foreach ($daftarKolom as $kolom) {
            $id = trim((string) ($data["{$kolom}_id"] ?? ''));
            $en = trim((string) ($data["{$kolom}_en"] ?? ''));

            if ($id === '' && $en === '') {
                throw ValidationException::withMessages([
                    "{$kolom}_id" => "Minimal salah satu kolom {$kolom} (Bahasa Indonesia atau Inggris) wajib diisi.",
                ]);
            }
        }
    }
}
