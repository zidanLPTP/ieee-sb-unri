<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PeriodeKepengurusan extends Model
{
    protected $table = 'periode_kepengurusan';

    protected $fillable = [
        'nama_periode',
        'is_aktif',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'is_aktif' => 'boolean',
            'urutan' => 'integer',
        ];
    }

    public function pengurus(): HasMany
    {
        return $this->hasMany(Pengurus::class, 'periode_id')->orderBy('urutan');
    }

    public function relasiDepartemen(): HasMany
    {
        return $this->hasMany(RelasiPeriodeDepartemen::class, 'periode_id')->orderBy('urutan');
    }
}
