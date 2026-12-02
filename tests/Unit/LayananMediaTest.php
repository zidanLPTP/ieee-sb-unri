<?php

namespace Tests\Unit;

use App\Contracts\KontrakLayananMedia;
use App\Services\Media\LayananMediaLokal;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LayananMediaTest extends TestCase
{
    public function test_kontrak_media_terhubung_ke_layanan_lokal_secara_default(): void
    {
        config(['media.driver' => 'local']);

        $layanan = app()->make(KontrakLayananMedia::class);

        $this->assertInstanceOf(LayananMediaLokal::class, $layanan);
    }

    public function test_layanan_media_lokal_dapat_mengunggah_menghasilkan_url_dan_menghapus_file(): void
    {
        Storage::fake('public');

        $layanan = new LayananMediaLokal();
        $file = UploadedFile::fake()->image('poster.webp', 100, 100);

        $path = $layanan->unggah($file, 'acara');

        $this->assertStringStartsWith('acara/', $path);
        Storage::disk('public')->assertExists($path);
        $this->assertNotNull($layanan->url($path));

        $layanan->hapus($path);
        Storage::disk('public')->assertMissing($path);
    }
}
