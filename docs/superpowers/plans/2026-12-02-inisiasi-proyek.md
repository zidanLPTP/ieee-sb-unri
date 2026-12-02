# Rencana Implementasi Inisiasi Proyek Website IEEE SB UNRI

**Tujuan:** Membangun fondasi Laravel 13 (PHP 8.4) untuk website resmi IEEE Student Branch Universitas Riau (`ieeesb.unri.ac.id`) mencakup konfigurasi MySQL, abstraksi penyimpanan media, routing bilingual, skema 10 tabel inti, model Eloquent dengan Smart Fallback, seeder awal `data.md`, dan suite pengujian otomatis.

**Arsitektur:** Monolit Laravel Blade + Tailwind CSS + Alpine.js + Lenis + GSAP dengan build Vite lokal. Penyimpanan media diabstraksikan melalui `KontrakLayananMedia` yang di-bind di `AppServiceProvider` berdasarkan `MEDIA_DRIVER`. Halaman publik dilindungi middleware `CacheHalamanPublik` berbasis file dan prefix bahasa `/id` serta `/en` via middleware `AturBahasa`.

**Tech Stack:** Laravel 13, PHP 8.4, MySQL/MariaDB, Tailwind CSS v4, Alpine.js, Lenis, GSAP, PHPUnit 12.

**Dokumen Acuan:** `agent.md`, `spec.md`, `styleguide.md`, `data.md`.

## Batasan Global
- Kunci `"platform": { "php": "8.4" }` di `composer.json`.
- Penamaan file buatan sendiri, model, controller, service, seeder, middleware, test, komentar, dan commit menggunakan Bahasa Indonesia tanpa awalan penomoran tahap (`tahap-01-`, dll).
- Patuh pada aturan `owasp-secure-coding` (hash bcrypt/argon2id, validasi magic bytes upload, sanitasi path, tanpa rahasia di kode).
- Patuh pada `humanizer` untuk seluruh teks contoh seeder dan `README.md`.
- Patuh pada `ponytail-audit` (tanpa dependensi atau file bloat).

## Daftar Tugas
1. **Konfigurasi Lingkungan & Frontend:** Kunci PHP 8.4 di `composer.json`, konfigurasi `.env.example` & `.env` (MySQL, `MEDIA_DRIVER`, `R2_*`, `CLOUDINARY_*`, `GEMINI_*`), pasang `alpinejs`, `lenis`, `gsap`, inisialisasi `resources/js/app.js`, dan tambah konfigurasi `config/media.php` & `config/services.php` (Gemini).
2. **Tes TDD (Fase Merah):** Tulis unit & feature test terlebih dahulu untuk:
   - Redirect `/` ke `/id` dan peralihan locale `/id` <-> `/en`
   - Trait `Bilingual` (Smart Fallback `id` <-> `en`)
   - Binding `KontrakLayananMedia` pada mode `local` serta validasi upload aman
   - Keberhasilan seeding 10 tabel inti sesuai `data.md`
3. **Database & Model Eloquent:** Buat 10 file migrasi MySQL (`pengguna`, `periode_kepengurusan`, `departemen`, `relasi_periode_departemen`, `pengurus`, `acara`, `berita`, `galeri`, `mitra`, `postingan_instagram`), model Eloquent lengkap beserta relasi, dan trait `App\Traits\Bilingual`.
4. **Seeder Awal (`data.md`):** Buat `DatabaseSeeder` dan seeder terstruktur untuk akun admin dev, 2 periode (`2026/2027` aktif & `2025/2026` arsip), 6 departemen dasar, relasi Vice Director -> Departemen, pengurus placeholder lengkap (Counselor I-II, Director, Vice Director I-III, 6 Kepala Departemen), 4 acara, 3 berita, 6 galeri, 5 mitra, dan 4 postingan Instagram.
5. **Abstraksi Media, Terjemahan & Middleware:** Buat `app/Contracts/KontrakLayananMedia.php`, `LayananMediaLokal`, `LayananMediaR2`, `LayananMediaCloudinary`, `LayananTerjemahan`, middleware `AturBahasa` & `CacheHalamanPublik`, serta daftarkan routing bilingual di `routes/web.php` dan binding di `AppServiceProvider`.
6. **Dokumentasi, Audit & Verifikasi:** Tulis `README.md` Bahasa Indonesia yang alami, jalankan `php artisan test`, `npm run build`, cek `git status`, dan commit pada branch `inisiasi-proyek`.
