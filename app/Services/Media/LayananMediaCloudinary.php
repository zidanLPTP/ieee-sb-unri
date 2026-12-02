<?php

namespace App\Services\Media;

use App\Contracts\KontrakLayananMedia;
use Illuminate\Http\UploadedFile;
use RuntimeException;

/**
 * Kerangka driver Cloudinary (opsional).
 * Dapat dilengkapi apabila penyimpanan media dialihkan ke Cloudinary melalui .env.
 */
class LayananMediaCloudinary implements KontrakLayananMedia
{
    public function unggah(UploadedFile $file, string $folder): string
    {
        throw new RuntimeException('Driver media Cloudinary belum dikonfigurasi pada tahap inisiasi.');
    }

    public function hapus(?string $path): void
    {
        // Kerangka penghapusan aset Cloudinary
    }

    public function url(?string $path): ?string
    {
        if ($path === null || trim($path) === '') {
            return null;
        }

        $cloudName = config('media.cloudinary.cloud_name');
        if (empty($cloudName)) {
            return null;
        }

        return "https://res.cloudinary.com/{$cloudName}/image/upload/".ltrim($path, '/');
    }
}
