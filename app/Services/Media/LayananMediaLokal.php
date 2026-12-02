<?php

namespace App\Services\Media;

use App\Contracts\KontrakLayananMedia;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

class LayananMediaLokal implements KontrakLayananMedia
{
    private const MIME_DIIZINKAN = [
        'image/webp' => 'webp',
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
    ];

    public function unggah(UploadedFile $file, string $folder): string
    {
        $mimeAsli = $file->getMimeType();
        if (! isset(self::MIME_DIIZINKAN[$mimeAsli])) {
            throw new InvalidArgumentException('Tipe file media tidak diizinkan.');
        }

        $folderBersih = trim(preg_replace('/[^a-zA-Z0-9_\/-]/', '', $folder) ?? '', '/');
        $folderBersih = str_replace('..', '', $folderBersih);
        $folderFinal = $folderBersih !== '' ? $folderBersih : 'umum';

        $namaFile = Str::uuid()->toString().'.'.self::MIME_DIIZINKAN[$mimeAsli];

        return $file->storeAs($folderFinal, $namaFile, 'public');
    }

    public function hapus(?string $path): void
    {
        if ($path === null || trim($path) === '') {
            return;
        }

        Storage::disk('public')->delete($path);
    }

    public function url(?string $path): ?string
    {
        if ($path === null || trim($path) === '') {
            return null;
        }

        $bersih = ltrim($path, '/');
        if (str_starts_with($bersih, 'images/') && file_exists(public_path($bersih))) {
            return '/'.$bersih;
        }

        return '/storage/'.$bersih;
    }
}
