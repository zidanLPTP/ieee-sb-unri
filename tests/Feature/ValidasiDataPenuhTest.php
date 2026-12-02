<?php

namespace Tests\Feature;

use App\Models\Departemen;
use App\Models\Pengguna;
use App\Models\PeriodeKepengurusan;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ValidasiDataPenuhTest extends TestCase
{
    use RefreshDatabase;

    private Pengguna $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
        Storage::fake('public');

        $this->admin = Pengguna::where('email', 'admin@ieeesb.unri.ac.id')->firstOrFail();
    }

    public function test_url_berbahaya_ditolak_di_semua_modul_tautan(): void
    {
        $this->actingAs($this->admin);
        $periode = PeriodeKepengurusan::where('nama_periode', '2026/2027')->firstOrFail();
        $dept = Departemen::where('kode', 'education')->firstOrFail();

        // 1. Acara
        $this->post('/admin/acara', [
            'judul_id' => 'Acara Uji',
            'kategori' => 'Workshop',
            'waktu_mulai' => now()->addDay()->format('Y-m-d\TH:i'),
            'tipe_lokasi' => 'online',
            'lokasi_detail' => 'Zoom',
            'tautan_pendaftaran' => 'javascript:alert(1)',
            'status' => 'terbit',
        ])->assertSessionHasErrors(['tautan_pendaftaran']);

        // 2. Mitra
        $this->post('/admin/mitra', [
            'nama' => 'Mitra Uji',
            'tautan_website' => 'data:text/html,<script>alert(1)</script>',
            'urutan' => 1,
        ])->assertSessionHasErrors(['tautan_website']);

        // 3. Instagram
        $this->post('/admin/instagram', [
            'tautan_post' => 'javascript:alert(1)',
            'caption_id' => 'Caption uji',
            'tanggal_posting' => now()->toDateString(),
        ])->assertSessionHasErrors(['tautan_post']);

        // 4. Pengurus LinkedIn
        $this->post('/admin/kepengurusan/pengurus', [
            'periode_id' => $periode->id,
            'departemen_id' => $dept->id,
            'nama' => 'Anggota Uji',
            'jabatan' => 'anggota',
            'linkedin_url' => 'javascript:alert(1)',
        ])->assertSessionHasErrors(['linkedin_url']);
    }

    public function test_waktu_selesai_lebih_awal_dari_waktu_mulai_ditolak_pada_acara(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/acara', [
                'judul_id' => 'Seminar Waktu Salah',
                'kategori' => 'Seminar',
                'waktu_mulai' => '2026-12-10T14:00',
                'waktu_selesai' => '2026-12-10T10:00',
                'tipe_lokasi' => 'offline',
                'lokasi_detail' => 'Aula FT',
                'status' => 'draf',
            ])
            ->assertSessionHasErrors(['waktu_selesai']);
    }

    public function test_format_periode_salah_ditolak_pada_kepengurusan(): void
    {
        $this->actingAs($this->admin);

        $this->post('/admin/kepengurusan/periode', [
            'nama_periode' => '2027/2026',
        ])->assertSessionHasErrors(['nama_periode']);

        $this->post('/admin/kepengurusan/periode', [
            'nama_periode' => 'abc',
        ])->assertSessionHasErrors(['nama_periode']);
    }

    public function test_host_instagram_dan_linkedin_harus_sesuai_domain_resmi(): void
    {
        $this->actingAs($this->admin);
        $periode = PeriodeKepengurusan::where('nama_periode', '2026/2027')->firstOrFail();
        $dept = Departemen::where('kode', 'education')->firstOrFail();

        $this->post('/admin/instagram', [
            'tautan_post' => 'https://example.com/p/bukan-instagram',
            'caption_id' => 'Caption uji',
            'tanggal_posting' => now()->toDateString(),
        ])->assertSessionHasErrors(['tautan_post']);

        $this->post('/admin/kepengurusan/pengurus', [
            'periode_id' => $periode->id,
            'departemen_id' => $dept->id,
            'nama' => 'Anggota Uji',
            'jabatan' => 'anggota',
            'linkedin_url' => 'https://example.com/in/bukan-linkedin',
        ])->assertSessionHasErrors(['linkedin_url']);
    }

    public function test_konten_bilingual_kosong_di_kedua_bahasa_ditolak(): void
    {
        $this->actingAs($this->admin);

        // Acara: judul_id dan judul_en kosong
        $this->post('/admin/acara', [
            'judul_id' => '   ',
            'judul_en' => '',
            'kategori' => 'Workshop',
            'waktu_mulai' => now()->addDay()->format('Y-m-d\TH:i'),
            'tipe_lokasi' => 'online',
            'lokasi_detail' => 'Zoom',
            'status' => 'draf',
        ])->assertSessionHasErrors(['judul_id']);

        // Berita: judul dan isi kosong di kedua bahasa
        $this->post('/admin/berita', [
            'judul_id' => '',
            'judul_en' => '   ',
            'isi_id' => '',
            'isi_en' => '',
            'penulis' => 'Media Team',
            'status' => 'draf',
        ])->assertSessionHasErrors(['judul_id', 'isi_id']);

        // Galeri: judul kosong di kedua bahasa
        $this->post('/admin/galeri', [
            'judul_id' => '',
            'judul_en' => '',
            'nama_album' => 'Album Uji',
            'tanggal_kegiatan' => now()->toDateString(),
            'gambar' => UploadedFile::fake()->image('uji.png', 300, 300),
        ])->assertSessionHasErrors(['judul_id']);

        // Instagram: caption kosong di kedua bahasa
        $this->post('/admin/instagram', [
            'tautan_post' => 'https://www.instagram.com/p/abc123/',
            'caption_id' => '  ',
            'caption_en' => '',
            'tanggal_posting' => now()->toDateString(),
        ])->assertSessionHasErrors(['caption_id']);
    }

    public function test_parameter_query_publik_ekstrem_ditangani_aman_tanpa_500(): void
    {
        $this->get('/id/tentang?periode=../../../etc/passwd')->assertStatus(200);
        $this->get('/id/departemen/education?periode=<b>invalid</b>')->assertStatus(200);
        $this->get('/id/acara?kategori=<script>alert(1)</script>')->assertStatus(200);
        $this->get('/id/galeri?album=../../hack')->assertStatus(200);
        $this->get('/id/berita?page=-99')->assertStatus(200);
    }

    public function test_login_dan_terjemahan_menolak_input_tidak_valid(): void
    {
        $this->post('/admin/masuk', [
            'email' => 'bukan-email',
            'password' => '123',
        ])->assertSessionHasErrors(['email', 'password']);

        $this->actingAs($this->admin)
            ->postJson('/admin/api/terjemahkan', [
                'arah' => 'id_ke_fr',
                'teks' => array_fill(0, 11, 'teks'),
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['arah', 'fields']);
    }
}
