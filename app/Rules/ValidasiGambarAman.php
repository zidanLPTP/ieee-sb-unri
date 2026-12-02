<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

/**
 * Validasi gambar unggahan secara ketat sesuai aturan OWASP:
 * memeriksa ukuran maksimal, MIME nyata melalui finfo, dan magic bytes header file.
 */
class ValidasiGambarAman implements ValidationRule
{
    private const UKURAN_MAKS_BYTE = 2097152; // 2 MB

    private const MIME_DIIZINKAN = [
        'image/webp',
        'image/jpeg',
        'image/png',
    ];

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $value instanceof UploadedFile || ! $value->isValid()) {
            $fail('Berkas gambar tidak valid atau gagal diunggah.');

            return;
        }

        if ($value->getSize() > self::UKURAN_MAKS_BYTE) {
            $fail('Ukuran gambar tidak boleh melebihi 2 MB.');

            return;
        }

        $path = $value->getRealPath();
        if (! is_string($path) || ! is_readable($path)) {
            $fail('Berkas gambar tidak dapat dibaca.');

            return;
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeNyata = $finfo->file($path);

        if (! in_array($mimeNyata, self::MIME_DIIZINKAN, true)) {
            $fail('Format gambar harus berupa WebP, JPEG, atau PNG yang valid.');

            return;
        }

        if (! $this->cocokMagicBytes($path, $mimeNyata)) {
            $fail('Isi berkas gambar tidak sesuai dengan format yang diizinkan.');
        }
    }

    private function cocokMagicBytes(string $path, string $mime): bool
    {
        $handle = @fopen($path, 'rb');
        if ($handle === false) {
            return false;
        }

        $header = fread($handle, 12);
        fclose($handle);

        if (! is_string($header) || strlen($header) < 3) {
            return false;
        }

        return match ($mime) {
            'image/jpeg' => substr($header, 0, 3) === "\xFF\xD8\xFF",
            'image/png' => strlen($header) >= 8 && substr($header, 0, 8) === "\x89PNG\r\n\x1A\n",
            'image/webp' => strlen($header) >= 12
                && substr($header, 0, 4) === 'RIFF'
                && substr($header, 8, 4) === 'WEBP',
            default => false,
        };
    }
}
