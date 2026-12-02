# Website Resmi IEEE Student Branch Universitas Riau

Repositori ini berisi kode sumber website resmi IEEE Student Branch Universitas Riau (`ieeesb.unri.ac.id`). Website ini menyajikan informasi organisasi, profil kepengurusan lintas periode, jadwal acara, berita, galeri dokumentasi, serta halaman pengantar pendaftaran anggota IEEE.

## Prasyarat Lingkungan

Proyek ini dibangun dengan stack berikut:

- PHP 8.4 (dikunci pada `config.platform.php` di `composer.json`)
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

## Konfigurasi Lingkungan

Beberapa variabel penting di `.env`:

- `DB_CONNECTION=mysql` beserta `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` untuk koneksi MySQL.
- `MEDIA_DRIVER` mendukung `local` (bawaan pengembangan), `r2` (Cloudflare R2 melalui S3 driver dengan `R2_*`), dan `cloudinary` (opsional dengan `CLOUDINARY_*`).
- `GEMINI_API_KEY` dan `GEMINI_MODEL` digunakan oleh layanan terjemahan admin (`LayananTerjemahan`).
- `CACHE_STORE=file` dan `SESSION_DRIVER=file` dipakai agar ramah terhadap batas sumber daya shared hosting.

## Pengujian

Suite pengujian otomatis menggunakan PHPUnit dengan database SQLite in-memory sesuai konfigurasi `phpunit.xml`:

```bash
php artisan test
```

## Catatan Deploy cPanel (Zero-SSH)

Aplikasi ini dirancang untuk berjalan di shared hosting cPanel tanpa akses SSH:

1. Jalankan `npm run build` dan `composer install --no-dev --optimize-autoloader` di komputer lokal.
2. Unggah berkas aplikasi tanpa menyertakan folder `node_modules`, `.git`, `tests`, dan berkas `.env` lokal.
3. Letakkan inti Laravel di luar `public_html` dan arahkan isi folder `public/` ke direktori root domain `ieeesb.unri.ac.id`.
4. Atur berkas `.env` produksi dengan `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`, `CACHE_STORE=file`, dan `MEDIA_DRIVER=r2`.
