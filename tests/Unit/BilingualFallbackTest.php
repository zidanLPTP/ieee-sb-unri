<?php

namespace Tests\Unit;

use App\Traits\Bilingual;
use Illuminate\Database\Eloquent\Model;
use PHPUnit\Framework\TestCase;

class BilingualFallbackTest extends TestCase
{
    private function buatModelContoh(array $atribut): Model
    {
        return new class ($atribut) extends Model {
            use Bilingual;

            protected $guarded = [];
        };
    }

    public function test_mengembalikan_kolom_bahasa_aktif_jika_terisi(): void
    {
        $model = $this->buatModelContoh([
            'judul_id' => 'Judul Indonesia',
            'judul_en' => 'English Title',
        ]);

        $this->assertSame('Judul Indonesia', $model->teksBilingual('judul', 'id'));
        $this->assertSame('English Title', $model->teksBilingual('judul', 'en'));
    }

    public function test_fallback_ke_indonesia_saat_kolom_inggris_kosong(): void
    {
        $model = $this->buatModelContoh([
            'judul_id' => 'Judul Indonesia',
            'judul_en' => '',
        ]);

        $this->assertSame('Judul Indonesia', $model->teksBilingual('judul', 'en'));
    }

    public function test_fallback_ke_inggris_saat_kolom_indonesia_null(): void
    {
        $model = $this->buatModelContoh([
            'judul_id' => null,
            'judul_en' => 'English Title',
        ]);

        $this->assertSame('English Title', $model->teksBilingual('judul', 'id'));
    }

    public function test_mengembalikan_null_jika_kedua_bahasa_kosong(): void
    {
        $model = $this->buatModelContoh([
            'judul_id' => null,
            'judul_en' => '   ',
        ]);

        $this->assertNull($model->teksBilingual('judul', 'id'));
    }
}
