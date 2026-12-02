<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengurus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')
                ->constrained('periode_kepengurusan')
                ->cascadeOnDelete();
            $table->foreignId('departemen_id')
                ->nullable()
                ->constrained('departemen')
                ->nullOnDelete();
            $table->string('nama');
            $table->enum('jabatan', [
                'counselor_1',
                'counselor_2',
                'director',
                'vice_director_1',
                'vice_director_2',
                'vice_director_3',
                'kepala_departemen',
            ])->index();
            $table->string('label_jabatan_id')->nullable();
            $table->string('label_jabatan_en')->nullable();
            $table->string('foto_path')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengurus');
    }
};
