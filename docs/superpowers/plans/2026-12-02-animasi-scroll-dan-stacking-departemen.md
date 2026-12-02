# Rencana Implementasi Animasi Scroll GSAP & Stacking Departemen

**Goal:** Menambahkan 3 fitur motion berbasis GSAP + ScrollTrigger (Scroll Blur-to-Sharp Reveal, Indeks Kanan Split Atas-Bawah dengan transisi karakter melengkung, dan Scroll-Driven Card Stacking pada seksi Enam Departemen) dengan dukungan penuh `prefers-reduced-motion: reduce`.

## Global Constraints
- Nol em-dash (`U+2014`) di seluruh kode, UI, dokumen, dan laporan.
- Nol badge/pill (`rounded-none` di seluruh kartu).
- Memanfaatkan `gsap` + `gsap/ScrollTrigger` yang sudah terpasang di `package.json` tanpa menambah dependensi baru.
- `prefers-reduced-motion: reduce` langsung menampilkan seluruh konten tajam tanpa animasi gerak.

## Langkah Implementasi
1. **Blur-to-Sharp Reveal:**
   - Perbarui `resources/css/app.css` untuk state awal `[data-reveal]` / `.seksi-reveal` (`blur(10px)`, `opacity: 0.15`, `translateY(20px)`) dan override `@media (prefers-reduced-motion: reduce)`.
   - Daftarkan `ScrollTrigger` + sinkronisasi `Lenis` di `resources/js/app.js`, buat `inisialisasiRevealEditorial()` dengan *scrub* halus `top 94%` ke `top 72%`.
   - Tambahkan atribut `data-reveal` pada elemen konten di bawah lipatan layar di seluruh halaman publik.
2. **Indeks Halaman Kanan Split Atas-Bawah + Transisi Melengkung:**
   - Perbarui `resources/views/komponen/navigasi-scrollspy.blade.php` dengan kontainer `[data-scrollspy-top]`, `[data-scrollspy-transisi]`, dan `[data-scrollspy-bottom]` pada state idle sambil mempertahankan mode hover penggaris `0-100`.
   - Perbarui `inisialisasiScrollspy()` di `resources/js/app.js` untuk memindahkan item antar kelompok atas/bawah sesuai posisi scroll serta menganimasikan karakter `<span>` melengkung saat mendekati batas seksi berikutnya.
3. **Card Stacking Enam Departemen (`beranda.blade.php`):**
   - Ubah grid departemen menjadi tumpukan kartu `position: sticky` bertingkat dengan `GSAP ScrollTrigger` untuk efek skala dan kedalaman halus, tetap responsif pada `390x844` dan seluruh kartu dapat diklik menuju detail departemen.
4. **Dokumentasi & Verifikasi:**
   - Perbarui bagian 6 `styleguide.md`, jalankan audit em-dash, `npm run build`, `php artisan test`, dan Playwright E2E (termasuk `reducedMotion: 'reduce'`).
