<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('relasi_periode_departemen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')
                ->constrained('periode_kepengurusan')
                ->cascadeOnDelete();
            $table->foreignId('departemen_id')
                ->constrained('departemen')
                ->cascadeOnDelete();
            $table->enum('jabatan_vice_director', [
                'vice_director_1',
                'vice_director_2',
                'vice_director_3',
            ]);
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();

            $table->unique(['periode_id', 'departemen_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('relasi_periode_departemen');
    }
};
