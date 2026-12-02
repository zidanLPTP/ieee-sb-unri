<?php

namespace App\Models;

use App\Traits\Bilingual;
use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    use Bilingual;

    protected $table = 'berita';

    protected $fillable = [
        'slug',
        'judul_id',
        'judul_en',
        'ringkasan_id',
        'ringkasan_en',
        'isi_id',
        'isi_en',
        'penulis',
        'gambar_path',
        'diterbitkan_pada',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'diterbitkan_pada' => 'datetime',
        ];
    }
}
