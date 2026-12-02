<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('galeri', function (Blueprint $table) {
            $table->id();
            $table->string('judul_id')->nullable();
            $table->string('judul_en')->nullable();
            $table->text('keterangan_id')->nullable();
            $table->text('keterangan_en')->nullable();
            $table->string('nama_album', 120)->index();
            $table->date('tanggal_kegiatan')->index();
            $table->string('gambar_path')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galeri');
    }
};
