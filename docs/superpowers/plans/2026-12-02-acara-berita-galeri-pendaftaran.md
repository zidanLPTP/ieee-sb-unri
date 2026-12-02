# Rencana Implementasi Halaman Acara, Berita, Galeri, dan Pendaftaran

**Tujuan:** Melengkapi seluruh halaman publik IEEE SB UNRI (`Acara`, `Detail Acara`, `Berita`, `Detail Berita`, `Galeri`, dan `Pendaftaran`) dengan tetap mematuhi sistem desain Hybrid Deep Navy + Clean Editorial (nol badge/pill), keamanan OWASP, dan DRY.

**Arsitektur:**
- Ekstraksi `<x-kalender-acara />` dari Beranda untuk dipakai ulang di Beranda dan Daftar Acara.
- `HalamanPublikController` menangani seluruh halaman publik dengan query terparameter, validasi whitelist untuk `?kategori=` dan `?album=`, `abort_if($model->status !== 'terbit', 404)` untuk detail Acara/Berita, dan paginasi Berita.
- Lightbox Galeri (`window.galeriLightbox`) dan FAQ Accordion pada Pendaftaran berjalan ringan di Alpine.js.
- Seluruh teks pengantar, langkah pendaftaran, dan FAQ di `DataOrganisasi.php` mengikuti kaidah `humanizer`.

**Dokumen Acuan:** `agent.md`, `spec.md`, `styleguide.md`, `data.md`.

## Daftar Tugas
1. **Ekstraksi Kalender & Kamus Bahasa:** Buat `resources/views/komponen/kalender-acara.blade.php`, perbarui `beranda.blade.php`, tambah `window.galeriLightbox` di `resources/js/app.js`, perbarui `lang/id/publik.php`, `lang/en/publik.php`, dan `app/Support/DataOrganisasi.php`.
2. **Tes TDD:** Buat `tests/Feature/HalamanAcaraTest.php`, `tests/Feature/HalamanBeritaTest.php`, `tests/Feature/HalamanGaleriTest.php`, dan `tests/Feature/HalamanPendaftaranTest.php`.
3. **Implementasi Acara & Berita:** Lengkapi `HalamanPublikController` serta buat `resources/views/halaman/acara/indeks.blade.php`, `acara/detail.blade.php`, `berita/indeks.blade.php`, dan `berita/detail.blade.php`.
4. **Implementasi Galeri & Pendaftaran:** Buat `resources/views/halaman/galeri.blade.php` dan `resources/views/halaman/pendaftaran.blade.php`.
5. **Verifikasi & Commit:** Jalankan `php artisan test`, `npm run build`, Playwright E2E desktop/mobile, audit Ponytail/OWASP, lalu commit pada branch `acara-berita-galeri-pendaftaran`.
