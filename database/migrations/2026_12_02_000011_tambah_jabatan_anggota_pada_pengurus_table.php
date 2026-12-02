<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE pengurus MODIFY COLUMN jabatan ENUM(
                'counselor_1',
                'counselor_2',
                'director',
                'vice_director_1',
                'vice_director_2',
                'vice_director_3',
                'kepala_departemen',
                'anggota'
            ) NOT NULL");

            return;
        }

        Schema::table('pengurus', function (Blueprint $table) {
            $table->string('jabatan', 40)->change();
        });
    }

    public function down(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE pengurus MODIFY COLUMN jabatan ENUM(
                'counselor_1',
                'counselor_2',
                'director',
                'vice_director_1',
                'vice_director_2',
                'vice_director_3',
                'kepala_departemen'
            ) NOT NULL");
        }
    }
};
