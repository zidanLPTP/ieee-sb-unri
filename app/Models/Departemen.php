<?php

namespace App\Models;

use App\Traits\Bilingual;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Departemen extends Model
{
    use Bilingual;

    protected $table = 'departemen';

    protected $fillable = [
        'kode',
        'nama_id',
        'nama_en',
        'deskripsi_id',
        'deskripsi_en',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
        ];
    }

    public function pengurus(): HasMany
    {
        return $this->hasMany(Pengurus::class, 'departemen_id')->orderBy('urutan');
    }

    public function relasiPeriode(): HasMany
    {
        return $this->hasMany(RelasiPeriodeDepartemen::class, 'departemen_id');
    }
}
