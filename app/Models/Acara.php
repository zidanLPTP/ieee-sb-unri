<?php

namespace App\Models;

use App\Traits\Bilingual;
use Illuminate\Database\Eloquent\Model;

class Acara extends Model
{
    use Bilingual;

    protected $table = 'acara';

    protected $fillable = [
        'slug',
        'judul_id',
        'judul_en',
        'kategori',
        'deskripsi_id',
        'deskripsi_en',
        'waktu_mulai',
        'waktu_selesai',
        'tipe_lokasi',
        'lokasi_detail',
        'tautan_pendaftaran',
        'poster_path',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'waktu_mulai' => 'datetime',
            'waktu_selesai' => 'datetime',
        ];
    }
}
