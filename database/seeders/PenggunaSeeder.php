<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        Pengguna::query()
            ->where('email', '!=', '4dm1nIEEE@ieeesb.unri.ac.id')
            ->delete();

        Pengguna::updateOrCreate(
            ['email' => '4dm1nIEEE@ieeesb.unri.ac.id'],
            [
                'nama' => 'Admin Pengurus IEEE SB UNRI',
                'password' => 'Password-Nya-Apa',
            ]
        );
    }
}
