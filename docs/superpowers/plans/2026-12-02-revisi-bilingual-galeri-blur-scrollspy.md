# Rencana Revisi Lanjutan: Terjemahan EN 100%, Kategori Galeri Dwibahasa, Kalibrasi Blur, & Scrollspy 1-Elemen Kontinu

**Goal:** Menyempurnakan terjemahan Bahasa Inggris 100% di seluruh halaman publik, mengganti kategori galeri ke 5 kategori umum dwibahasa, memperpanjang durasi scrub blur reveal khusus `[data-reveal-konten]`, dan merombak transisi Scrollspy menjadi 1 elemen DOM kontinu per seksi.

## Langkah Eksekusi
1. **Audit & Lengkapi Terjemahan EN 100% + 5 Kategori Galeri Dwibahasa:**
   - Tambahkan `publik.kaki.panel_admin` (`Panel Admin` / `Admin Panel`) dan ganti teks statis di `resources/views/komponen/kaki-halaman.blade.php`.
   - Tambahkan `DataOrganisasi::kategoriGaleri()` & `labelKategoriGaleri(string $kode, string $locale)` serta `labelKategoriAcara(string $kategori, string $locale)` di `app/Support/DataOrganisasi.php`.
   - Perbarui `KontenAwalSeeder.php` (6 foto galeri menggunakan `acara`, `organisasi`, `komunitas`, `dokumentasi`, `momen-acak`) dan jalankan `php artisan migrate:fresh --seed`.
   - Perbarui `SimpanGaleriRequest.php`, `resources/views/admin/galeri/form.blade.php`, `indeks.blade.php`, `HalamanPublikController::galeri()`, dan `resources/views/halaman/galeri.blade.php` + `acara/indeks.blade.php`.
2. **Kalibrasi Blur Reveal (`[data-reveal-konten]`):**
   - `resources/css/app.css`: state awal `[data-reveal-konten]` `filter: blur(12px); opacity: 0.1; transform: translateY(24px);` dengan override `prefers-reduced-motion: reduce`.
   - `resources/js/app.js`: `start: 'top 95%'`, `end: 'top 55%'`, `scrub: 0.65`.
   - Pasang `[data-reveal-konten]` merata pada blok konten internal di seluruh halaman publik (`beranda`, `tentang`, `departemen/detail`, `acara`, `berita`, `galeri`, `pendaftaran`).
3. **Scrollspy 1-Elemen Kontinu (`navigasi-scrollspy.blade.php` + `app.js`):**
   - Hapus `[data-scrollspy-transisi]`, tempatkan tepat `N` elemen `<a data-scrollspy-target>` di dalam `[data-scrollspy-idle]` (posisi absolut presisi di dalam rel kanan berdasarkan progres kontinu `p` antara tumpukan bawah, jalur vertikal `rotate(-90deg)`, dan tumpukan atas).
   - Pertahankan mode hover penuh (`0-100` + label proporsional + frosted blur).
4. **Pengujian & Verifikasi:**
   - Perbarui / tambah tes di `tests/Feature/ValidasiDataPenuhTest.php` atau `tests/Feature/HalamanPublikTest.php`, jalankan `php artisan test`, `npm run build`, grep em-dash, dan Playwright E2E penuh.
