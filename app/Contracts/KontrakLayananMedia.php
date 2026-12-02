<?php

namespace App\Contracts;

use Illuminate\Http\UploadedFile;

interface KontrakLayananMedia
{
    /**
     * Mengunggah file ke penyimpanan media dan mengembalikan path relatif atau key.
     */
    public function unggah(UploadedFile $file, string $folder): string;

    /**
     * Menghapus file dari penyimpanan media berdasarkan path atau key.
     */
    public function hapus(?string $path): void;

    /**
     * Menghasilkan URL publik untuk mengakses file media.
     */
    public function url(?string $path): ?string;
}
