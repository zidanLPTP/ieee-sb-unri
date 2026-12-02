<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('berita', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('judul_id')->nullable();
            $table->string('judul_en')->nullable();
            $table->text('ringkasan_id')->nullable();
            $table->text('ringkasan_en')->nullable();
            $table->longText('isi_id')->nullable();
            $table->longText('isi_en')->nullable();
            $table->string('penulis', 120);
            $table->string('gambar_path')->nullable();
            $table->dateTime('diterbitkan_pada')->nullable()->index();
            $table->enum('status', ['draf', 'terbit'])->default('draf')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('berita');
    }
};
