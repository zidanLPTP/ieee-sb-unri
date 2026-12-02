<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('acara', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('judul_id')->nullable();
            $table->string('judul_en')->nullable();
            $table->string('kategori', 80)->index();
            $table->longText('deskripsi_id')->nullable();
            $table->longText('deskripsi_en')->nullable();
            $table->dateTime('waktu_mulai')->index();
            $table->dateTime('waktu_selesai')->nullable();
            $table->enum('tipe_lokasi', ['offline', 'online', 'hybrid'])->default('offline');
            $table->string('lokasi_detail')->nullable();
            $table->string('tautan_pendaftaran')->nullable();
            $table->string('poster_path')->nullable();
            $table->enum('status', ['draf', 'terbit'])->default('draf')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('acara');
    }
};
