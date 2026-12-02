<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        Pengguna::updateOrCreate(
            ['email' => 'admin@ieeesb.unri.ac.id'],
            [
                'nama' => 'Admin Pengurus IEEE SB UNRI',
                'password' => 'IeeeSbUnri!2026',
            ]
        );
    }
}
