<?php

namespace Tests\Feature;

use App\Http\Middleware\CacheHalamanPublik;
use App\Models\Acara;
use App\Models\Departemen;
use App\Models\Pengguna;
use App\Models\Pengurus;
use App\Models\PeriodeKepengurusan;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private Pengguna $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
        $this->admin = Pengguna::where('email', 'admin@ieeesb.unri.ac.id')->firstOrFail();
    }

    public function test_admin_dapat_membuat_acara_dengan_gambar_valid_dan_menolak_file_palsu(): void
    {
        Storage::fake('public');

        // Tolak file teks yang disamarkan berekstensi .webp
        $filePalsu = UploadedFile::fake()->createWithContent('palsu.webp', 'bukan-gambar-sama-sekali');

        $this->actingAs($this->admin)
            ->post('/admin/acara', [
                'judul_id' => 'Acara Uji Palsu',
                'kategori' => 'Workshop',
                'waktu_mulai' => now()->addDays(3)->format('Y-m-d\TH:i'),
                'tipe_lokasi' => 'offline',
                'status' => 'terbit',
                'poster' => $filePalsu,
            ])
            ->assertSessionHasErrors('poster');

        // Terima gambar valid dan otomatis flush cache publik
        config(['cache.publik_aktif' => true]);
        $this->get('/id')->assertHeader('X-Public-Cache', 'MISS');
        $this->get('/id')->assertHeader('X-Public-Cache', 'HIT');

        $gambarAsli = UploadedFile::fake()->image('poster.png', 400, 300);

        $this->actingAs($this->admin)
            ->post('/admin/acara', [
                'judul_id' => 'Workshop Keamanan Web IEEE',
                'judul_en' => 'IEEE Web Security Workshop',
                'kategori' => 'Workshop',
                'deskripsi_id' => 'Belajar dasar keamanan aplikasi web.',
                'waktu_mulai' => now()->addDays(5)->format('Y-m-d\TH:i'),
                'tipe_lokasi' => 'offline',
                'lokasi_detail' => 'Aula FT UNRI',
                'tautan_pendaftaran' => 'https://ieeesb.unri.ac.id/daftar',
                'status' => 'terbit',
                'poster' => $gambarAsli,
            ])
            ->assertRedirect('/admin/acara');

        $acara = Acara::where('judul_id', 'Workshop Keamanan Web IEEE')->first();
        $this->assertNotNull($acara);
        $this->assertNotNull($acara->poster_path);
        Storage::disk('public')->assertExists($acara->poster_path);

        // Cache publik harus otomatis bersih setelah mutasi
        $this->get('/id')->assertHeader('X-Public-Cache', 'MISS');
        CacheHalamanPublik::bersihkanSemua();
        config(['cache.publik_aktif' => false]);
    }

    public function test_admin_dapat_crud_berita_galeri_mitra_instagram_dan_segarkan_cache(): void
    {
        $this->actingAs($this->admin);

        // Berita
        $this->post('/admin/berita', [
            'judul_id' => 'Berita Baru Admin',
            'ringkasan_id' => 'Ringkasan singkat.',
            'isi_id' => 'Isi berita lengkap.',
            'penulis' => 'Media Team',
            'diterbitkan_pada' => now()->format('Y-m-d\TH:i'),
            'status' => 'terbit',
        ])->assertRedirect('/admin/berita');
        $this->assertDatabaseHas('berita', ['judul_id' => 'Berita Baru Admin']);

        // Galeri
        $this->post('/admin/galeri', [
            'judul_id' => 'Foto Dokumentasi Baru',
            'nama_album' => 'Workshop Teknis',
            'tanggal_kegiatan' => now()->toDateString(),
            'urutan' => 10,
            'gambar' => UploadedFile::fake()->image('galeri.png', 400, 300),
        ])->assertRedirect('/admin/galeri');
        $this->assertDatabaseHas('galeri', ['judul_id' => 'Foto Dokumentasi Baru']);

        // Mitra
        $this->post('/admin/mitra', [
            'nama' => 'PT Mitra Teknologi Riau',
            'tautan_website' => 'https://example.com',
            'urutan' => 6,
            'is_aktif' => '1',
        ])->assertRedirect('/admin/mitra');
        $this->assertDatabaseHas('mitra', ['nama' => 'PT Mitra Teknologi Riau']);

        // Instagram
        $this->post('/admin/instagram', [
            'tautan_post' => 'https://www.instagram.com/p/contoh123/',
            'caption_id' => 'Caption postingan baru.',
            'tanggal_posting' => now()->toDateString(),
            'urutan' => 5,
            'is_aktif' => '1',
        ])->assertRedirect('/admin/instagram');
        $this->assertDatabaseHas('postingan_instagram', ['caption_id' => 'Caption postingan baru.']);

        // Segarkan cache manual
        $this->post('/admin/cache/segarkan')->assertRedirect();
    }

    public function test_admin_dapat_mengatur_periode_relasi_vice_director_dan_pengurus(): void
    {
        $this->actingAs($this->admin);

        $periodeAktif = PeriodeKepengurusan::where('nama_periode', '2026/2027')->firstOrFail();
        $deptEducation = Departemen::where('kode', 'education')->firstOrFail();

        // Pindahkan relasi departemen Education ke vice_director_3
        $this->put('/admin/kepengurusan/relasi', [
            'periode_id' => $periodeAktif->id,
            'relasi' => [
                $deptEducation->id => 'vice_director_3',
            ],
        ])->assertRedirect();

        $this->assertDatabaseHas('relasi_periode_departemen', [
            'periode_id' => $periodeAktif->id,
            'departemen_id' => $deptEducation->id,
            'jabatan_vice_director' => 'vice_director_3',
        ]);

        // Tambah pengurus baru pada periode arsip 2025/2026 dan aktifkan periode tersebut
        $periodeArsip = PeriodeKepengurusan::where('nama_periode', '2025/2026')->firstOrFail();

        $this->post('/admin/kepengurusan/pengurus', [
            'periode_id' => $periodeArsip->id,
            'nama' => 'Budi Santoso',
            'jabatan' => 'director',
            'label_jabatan_id' => 'Branch Director',
            'label_jabatan_en' => 'Branch Director',
            'urutan' => 1,
        ])->assertRedirect();

        $this->assertDatabaseHas('pengurus', [
            'periode_id' => $periodeArsip->id,
            'nama' => 'Budi Santoso',
        ]);

        $this->patch("/admin/kepengurusan/periode/{$periodeArsip->id}/aktifkan")
            ->assertRedirect();

        $this->assertTrue($periodeArsip->fresh()->is_aktif);
        $this->assertFalse($periodeAktif->fresh()->is_aktif);
    }

    public function test_admin_dapat_membuka_halaman_edit_dan_memperbarui_pengurus_beserta_foto(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin);

        $pengurus = Pengurus::firstOrFail();
        $fotoLama = UploadedFile::fake()->image('lama.png', 200, 200);
        $pathLama = $fotoLama->store('pengurus', 'public');
        $pengurus->update(['foto_path' => $pathLama]);

        $this->get("/admin/kepengurusan/pengurus/{$pengurus->id}/edit")
            ->assertStatus(200)
            ->assertSee($pengurus->nama);

        config(['cache.publik_aktif' => true]);
        $this->get('/id/tentang')->assertHeader('X-Public-Cache', 'MISS');
        $this->get('/id/tentang')->assertHeader('X-Public-Cache', 'HIT');

        $fotoBaru = UploadedFile::fake()->image('baru.png', 200, 200);

        $this->put("/admin/kepengurusan/pengurus/{$pengurus->id}", [
            'periode_id' => $pengurus->periode_id,
            'departemen_id' => $pengurus->departemen_id,
            'nama' => 'Dr. Nama Pengurus Diperbarui',
            'jabatan' => $pengurus->jabatan,
            'label_jabatan_id' => $pengurus->label_jabatan_id,
            'label_jabatan_en' => $pengurus->label_jabatan_en,
            'urutan' => $pengurus->urutan,
            'foto' => $fotoBaru,
        ])->assertRedirect("/admin/kepengurusan?periode_id={$pengurus->periode_id}");

        $pengurusSegar = $pengurus->fresh();
        $this->assertSame('Dr. Nama Pengurus Diperbarui', $pengurusSegar->nama);
        $this->assertNotSame($pathLama, $pengurusSegar->foto_path);
        Storage::disk('public')->assertMissing($pathLama);
        Storage::disk('public')->assertExists($pengurusSegar->foto_path);

        $this->get('/id/tentang')->assertHeader('X-Public-Cache', 'MISS');
        CacheHalamanPublik::bersihkanSemua();
        config(['cache.publik_aktif' => false]);
    }

    public function test_aturan_keunikan_jabatan_menolak_duplikasi_pimpinan_dan_mengizinkan_banyak_anggota(): void
    {
        $this->actingAs($this->admin);

        $periodeAktif = PeriodeKepengurusan::where('nama_periode', '2026/2027')->firstOrFail();
        $deptEducation = Departemen::where('kode', 'education')->firstOrFail();

        // Menambah Director kedua pada periode yang sama harus ditolak
        $this->post('/admin/kepengurusan/pengurus', [
            'periode_id' => $periodeAktif->id,
            'nama' => 'Director Duplikat',
            'jabatan' => 'director',
        ])->assertSessionHasErrors('jabatan');

        // Menambah Kepala Departemen kedua pada departemen & periode yang sama harus ditolak
        $this->post('/admin/kepengurusan/pengurus', [
            'periode_id' => $periodeAktif->id,
            'departemen_id' => $deptEducation->id,
            'nama' => 'Kepala Duplikat',
            'jabatan' => 'kepala_departemen',
        ])->assertSessionHasErrors('jabatan');

        // Menambah Anggota tanpa memilih departemen harus ditolak
        $this->post('/admin/kepengurusan/pengurus', [
            'periode_id' => $periodeAktif->id,
            'nama' => 'Anggota Tanpa Dept',
            'jabatan' => 'anggota',
        ])->assertSessionHasErrors('departemen_id');

        // Menambah banyak Anggota pada departemen yang sama harus berhasil
        $this->post('/admin/kepengurusan/pengurus', [
            'periode_id' => $periodeAktif->id,
            'departemen_id' => $deptEducation->id,
            'nama' => 'Anggota Baru Education',
            'jabatan' => 'anggota',
        ])->assertRedirect();

        $this->assertDatabaseHas('pengurus', [
            'periode_id' => $periodeAktif->id,
            'departemen_id' => $deptEducation->id,
            'nama' => 'Anggota Baru Education',
            'jabatan' => 'anggota',
        ]);
    }
}
