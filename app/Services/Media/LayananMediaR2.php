<?php

namespace App\Services\Media;

use App\Contracts\KontrakLayananMedia;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Driver penyimpanan media Cloudflare R2 berbasis S3-compatible Flysystem.
 * Aktif otomatis saat MEDIA_DRIVER=r2 dan variabel R2_* diisi pada .env.
 */
class LayananMediaR2 implements KontrakLayananMedia
{
    public function __construct(
        private ?Filesystem $disk = null,
    ) {}

    public function unggah(UploadedFile $file, string $folder): string
    {
        $folderBersih = trim(preg_replace('/[^a-zA-Z0-9_\/-]/', '', $folder) ?? '', '/');
        $folderBersih = str_replace('..', '', $folderBersih);
        $folderFinal = $folderBersih !== '' ? $folderBersih : 'umum';

        $ekstensi = $file->guessExtension() ?: 'webp';
        $namaFile = Str::uuid()->toString().'.'.$ekstensi;

        return $this->disk()->putFileAs($folderFinal, $file, $namaFile, 'public');
    }

    public function hapus(?string $path): void
    {
        if ($path === null || trim($path) === '') {
            return;
        }

        $this->disk()->delete($path);
    }

    public function url(?string $path): ?string
    {
        if ($path === null || trim($path) === '') {
            return null;
        }

        $baseUrl = rtrim((string) config('media.r2.public_url'), '/');

        return $baseUrl !== ''
            ? $baseUrl.'/'.ltrim($path, '/')
            : $this->disk()->url($path);
    }

    private function disk(): Filesystem
    {
        if ($this->disk instanceof Filesystem) {
            return $this->disk;
        }

        $this->disk = Storage::build([
            'driver' => 's3',
            'key' => config('media.r2.access_key_id'),
            'secret' => config('media.r2.secret_access_key'),
            'region' => config('media.r2.region', 'auto'),
            'bucket' => config('media.r2.bucket'),
            'endpoint' => config('media.r2.endpoint'),
            'use_path_style_endpoint' => false,
            'throw' => true,
        ]);

        return $this->disk;
    }
}
