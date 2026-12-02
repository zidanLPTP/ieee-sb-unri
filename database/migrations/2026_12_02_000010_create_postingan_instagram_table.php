<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('postingan_instagram', function (Blueprint $table) {
            $table->id();
            $table->string('tautan_post');
            $table->text('caption_id')->nullable();
            $table->text('caption_en')->nullable();
            $table->string('gambar_path')->nullable();
            $table->date('tanggal_posting')->index();
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('is_aktif')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('postingan_instagram');
    }
};
