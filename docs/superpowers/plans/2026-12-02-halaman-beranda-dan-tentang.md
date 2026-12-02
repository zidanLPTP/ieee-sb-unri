# Rencana Implementasi Halaman Beranda Penuh & Halaman Tentang Kami

**Tujuan:** Mengisi halaman Beranda (`/{locale}`) dengan 8 seksi terhubung database termasuk Kalender Acara interaktif Alpine.js, serta membangun halaman Tentang Kami (`/{locale}/tentang` & `/{locale}/about`) dengan pemilih periode kepengurusan dan hierarki 4 tingkat bebas N+1.

**Arsitektur:**
- `HalamanPublikController::beranda()` memuat `Departemen`, `Mitra` aktif, `PostinganInstagram` aktif, `Berita` terbit (maks 4), dan `Acara` terbit (dipetakan ke struktur JSON aman untuk komponen kalender Alpine.js).
- `HalamanPublikController::tentang(Request $request)` memvalidasi parameter `?periode=` (format aman `YYYY-YYYY` atau `YYYY/YYYY`, fallback aman ke periode `is_aktif = true`), melakukan eager loading `pengurus` + `relasiDepartemen.departemen`, lalu mengelompokkan pengurus menjadi 4 tingkat (Counselor I-II, Director, Vice Director I-III, dan Kepala Departemen per Vice Director).
- `CacheHalamanPublik` menggunakan kunci berbasis `locale | path | queryString` dan dapat diaktifkan secara deterministik via `config('cache.publik_aktif')`.
- `resources/js/app.js` mengkalibrasi Scrollspy dengan pembacaan posisi gulir ter-throttle `requestAnimationFrame` + `IntersectionObserver` sehingga transisi `gelap <-> terang <-> gelap` selalu akurat.

**Dokumen Acuan:** `agent.md`, `spec.md`, `styleguide.md`, `data.md`.

## Daftar Tugas
1. **Kalibrasi Scrollspy & `CacheHalamanPublik`:** Perbarui `resources/js/app.js` dan `app/Http/Middleware/CacheHalamanPublik.php`.
2. **Tes TDD:** Tambah `tests/Feature/HalamanBerandaTest.php`, `tests/Feature/HalamanTentangTest.php`, dan `tests/Feature/CacheHalamanPublikTest.php`.
3. **Kamus Bahasa & Beranda 8 Seksi:** Lengkapi `lang/id/publik.php` & `lang/en/publik.php`, perbarui `HalamanPublikController::beranda()` dan `resources/views/halaman/beranda.blade.php` (8 seksi + komponen Kalender Acara Alpine.js).
4. **Halaman Tentang Kami:** Perbarui `HalamanPublikController::tentang()`, tambah `resources/views/halaman/tentang.blade.php` dengan pemilih periode underline tab & hierarki 4 tingkat.
5. **Verifikasi & Commit:** Jalankan `php artisan test`, `npm run build`, Playwright E2E desktop/mobile, audit Ponytail/OWASP, lalu commit pada branch `halaman-beranda-dan-tentang`.
