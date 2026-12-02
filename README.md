# Website Resmi IEEE Student Branch Universitas Riau

Repositori ini berisi kode sumber website resmi IEEE Student Branch Universitas Riau (`ieeesb.unri.ac.id`). Website ini menyajikan informasi organisasi, profil kepengurusan lintas periode, jadwal acara, berita, galeri dokumentasi, halaman pengantar pendaftaran anggota IEEE, serta panel admin CMS untuk pengelolaan konten.

## Prasyarat Lingkungan

Proyek ini dibangun dengan stack berikut:

- PHP 8.4 (dikunci pada `config.platform.php: 8.4.1` di `composer.json`)
- Composer 2.x
- MySQL 8.0 atau MariaDB 10.6+
- Node.js 22.x dan npm 11.x

## Instalasi Lokal

1. Pasang dependensi PHP dan JavaScript:

```bash
composer install
npm install
```

2. Salin berkas lingkungan lalu buat kunci aplikasi:

```bash
cp .env.example .env
php artisan key:generate
```

3. Sesuaikan koneksi database MySQL pada berkas `.env`, kemudian jalankan migrasi beserta data awal:

```bash
php artisan migrate --seed
```

4. Buat tautan penyimpanan publik untuk driver media lokal dan jalankan build aset frontend:

```bash
php artisan storage:link
npm run build
```

5. Jalankan server pengembangan lokal:

```bash
php artisan serve
```

Akun admin awal hasil seeder dapat digunakan di `/admin/masuk`:

- Email: `admin@ieeesb.unri.ac.id`
- Kata sandi bawaan: `IeeeSbUnri!2026` (segera ubah setelah masuk ke produksi)

## Konfigurasi Media, Cache, dan Gemini AI

Seluruh pengaturan layanan eksternal dikendalikan melalui berkas `.env`:

- Penyimpanan media (`MEDIA_DRIVER`):
  - `local`: bawaan pengembangan lokal, menyimpan gambar ke `storage/app/public` tanpa akun eksternal.
  - `r2`: Cloudflare R2 berbasis S3 driver (`league/flysystem-aws-s3-v3`). Isi `R2_ACCESS_KEY_ID`, `R2_SECRET_ACCESS_KEY`, `R2_BUCKET`, `R2_ENDPOINT`, dan `R2_PUBLIC_URL`.
  - `cloudinary`: kerangka opsional dengan variabel `CLOUDINARY_*`.
- Terjemahan otomatis admin (`GEMINI_API_KEY` dan `GEMINI_MODEL`):
  - Diisi menggunakan API key Google Gemini untuk mengaktifkan tombol terjemahan ID dan EN pada formulir admin.
- Cache halaman publik (`CACHE_STORE=file` dan `SESSION_DRIVER=file`):
  - Mengurangi beban proses PHP pada shared hosting. Cache otomatis dibersihkan setiap kali admin menyimpan perubahan, dan dapat disegarkan manual lewat tombol di Dashboard Admin.

## Pengujian

Jalankan seluruh suite PHPUnit:

```bash
php artisan test
```

Validasi konfigurasi Composer, cek kelengkapan aset visual, dan build aset produksi:

```bash
composer validate
php artisan ieeesb:cek-aset
npm run build
```

## Panduan Deploy Zero-SSH ke cPanel

Aplikasi ini dirancang agar berjalan di shared hosting cPanel tanpa akses SSH, dengan batas RAM 512 MB dan 8 Entry Processes.

1. Di komputer lokal, jalankan skrip pengemasan untuk membangun aset Vite dan membuat arsip ZIP bersih tanpa `node_modules`, `tests`, `.git`, dan `.env` lokal:

```powershell
./scripts/kemas-cpanel.ps1 -OptimasiVendorNoDev
```

Setelah selesai mengemas, jalankan kembali `composer install` di lokal jika Anda ingin mengembalikan dependensi pengujian (`require-dev`).

2. Ekspor database lokal ke berkas `.sql` (misalnya via `mysqldump -u root ieeesb_unri > ieeesb_unri.sql`) lalu impor melalui phpMyAdmin di cPanel.
3. Di MultiPHP Manager cPanel, pastikan versi PHP untuk domain `ieeesb.unri.ac.id` diatur ke **PHP 8.4**.
4. Ekstrak inti Laravel di luar `public_html` (misalnya `/home/USER/ieeesb_app`), lalu salin isi folder `public/` ke direktori root domain dan sesuaikan `index.php` merujuk contoh di `public/index.cpanel.example.php`.
5. Buat berkas `.env` di `/home/USER/ieeesb_app/.env` dengan pengaturan produksi:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `SESSION_SECURE_COOKIE=true`
   - `CACHE_STORE=file`
   - `SESSION_DRIVER=file`
   - `MEDIA_DRIVER=r2` beserta kredensial Cloudflare R2
6. Jika suatu saat mengubah data di luar panel admin, gunakan tombol **Segarkan Cache Halaman Publik** pada Dashboard `/admin`.
