<?php

namespace App\Models;

use App\Traits\Bilingual;
use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    use Bilingual;

    protected $table = 'galeri';

    protected $fillable = [
        'judul_id',
        'judul_en',
        'keterangan_id',
        'keterangan_en',
        'nama_album',
        'tanggal_kegiatan',
        'gambar_path',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kegiatan' => 'date',
            'urutan' => 'integer',
        ];
    }
}
