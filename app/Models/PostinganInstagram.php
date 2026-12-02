<?php

namespace App\Models;

use App\Traits\Bilingual;
use Illuminate\Database\Eloquent\Model;

class PostinganInstagram extends Model
{
    use Bilingual;

    protected $table = 'postingan_instagram';

    protected $fillable = [
        'tautan_post',
        'caption_id',
        'caption_en',
        'gambar_path',
        'tanggal_posting',
        'urutan',
        'is_aktif',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_posting' => 'date',
            'urutan' => 'integer',
            'is_aktif' => 'boolean',
        ];
    }
}
