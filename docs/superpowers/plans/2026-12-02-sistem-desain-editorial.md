# Rencana Implementasi Sistem Desain Editorial & Shell Layout Publik

**Tujuan:** Membangun fondasi sistem desain visual Hybrid Deep Navy + Clean Editorial sesuai `styleguide.md`, kamus bahasa UI (`lang/id` & `lang/en`) dengan pemetaan rute bilingual presisi, komponen layout global (Header, Penggaris Vertikal Kiri, Navigasi Scrollspy Kanan + Scroll Progress, Kepala Seksi, Placeholder Visual, Footer), serta halaman uji shell beranda (`/id` dan `/en`) yang terverifikasi di browser desktop dan mobile.

**Arsitektur:** Token warna dan tipografi (`Instrument Serif`, `Plus Jakarta Sans`, `JetBrains Mono`) didefinisikan melalui CSS variables dan `@theme` Tailwind v4 di `resources/css/app.css`. Logika interaktif Scrollspy (`IntersectionObserver` dengan adaptasi tema gelap/terang) dan Scroll Progress dijalankan di `resources/js/app.js` bersama Alpine.js, Lenis, dan GSAP. Pemetaan rute bilingual ditangani oleh helper `ruteBahasaLain()` berdasarkan nama rute aktif.

**Dokumen Acuan:** `agent.md`, `spec.md`, `styleguide.md`, `data.md`.

## Daftar Tugas
1. **Token Warna & Tipografi (`resources/css/app.css`, `vite.config.js`):** Definisikan seluruh token warna terkunci (`--color-midnight-blue`, `--color-deep-navy`, `--color-steel-blue`, `--color-golden-yellow`, `--color-mustard-gold`, `--color-muted-gold`, `--color-paper`, `--color-surface`, `--color-surface-subtle`, `--color-ink`, `--color-ink-muted`, hairline, on-dark, status) dan muat 3 keluarga font (`Instrument Serif`, `Plus Jakarta Sans`, `JetBrains Mono`).
2. **Kamus Bahasa & Helper Rute Bilingual (`lang/id/publik.php`, `lang/en/publik.php`, `app/Support/BantuBahasa.php`):** Susun terjemahan UI alami dan helper `ruteBahasaLain()` untuk memetakan rute aktif antar `/id/*` dan `/en/*`.
3. **Komponen Layout & Identitas Editorial (`resources/views/tata-letak/publik.blade.php` & `resources/views/komponen/`):**
   - `header-publik.blade.php`: Logo IEEE SB UNRI, 6 menu utama, pengalih bahasa `ID / EN`, drawer mobile.
   - `penggaris-vertikal.blade.php`: Penggaris vertikal tetap di kiri desktop dengan tick marks `16px`, major tick `80px` + angka koordinat monospace, dan garis grid vertikal tipis.
   - `navigasi-scrollspy.blade.php`: Navigasi kanan tetap (`xl` ke atas) dengan `IntersectionObserver`, adaptasi tema `gelap|terang`, smooth scroll, dan Scroll Progress Indicator.
   - `placeholder-visual.blade.php`, `kepala-seksi.blade.php`, `kaki-halaman.blade.php`.
4. **Halaman Uji Shell Beranda & Controller (`resources/views/halaman/beranda.blade.php`, `app/Http/Controllers/HalamanPublikController.php`, `routes/web.php`):** Rute `/id` dan `/en` merender shell beranda 5 seksi bergantian `gelap` / `terang` dengan grid asimetris (5/7, 4/8) dan placeholder visual.
5. **Pengujian & Verifikasi:** Tambah tes PHPUnit (`RoutingBilingualTest.php`), jalankan `npm run build`, jalankan Playwright pada desktop (`1440x900`) dan mobile (`390x844`), cek `scrollWidth <= innerWidth`, console errors, Scrollspy, dan tombol `ID / EN`.
