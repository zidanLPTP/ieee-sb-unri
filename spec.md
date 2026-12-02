# Spesifikasi Teknis & Fungsional — Website IEEE Student Branch UNRI

## 1. Ringkasan Produk
Website resmi **IEEE Student Branch Universitas Riau (`ieeesb.unri.ac.id`)** berfungsi sebagai pusat informasi organisasi, publikasi kegiatan (*events*), berita (*news*), dokumentasi (*gallery*), profil kepengurusan lintas periode, serta pintu informasi pendaftaran anggota sebelum mengarah ke portal resmi IEEE pusat.

---

## 2. Arsitektur Sistem & Tech Stack

| Lapisan | Teknologi | Catatan Teknis |
|---|---|---|
| **Backend** | Laravel (PHP 8.4) | Dikunci pada `"platform": { "php": "8.4" }` di `composer.json`. |
| **Frontend** | Blade + Tailwind CSS + Alpine.js | Build lokal via Vite (`public/build`). |
| **Animasi & Scroll** | Lenis (smooth scroll) + GSAP / Intersection Observer | Menghormati `prefers-reduced-motion`. |
| **Database** | MySQL / MariaDB | Menggunakan migrasi Laravel + skrip ekspor SQL siap impor phpMyAdmin (Zero-SSH). |
| **Penyimpanan Media** | Abstraksi `KontrakLayananMedia` | Mendukung driver `local` (dev default), `r2` (Cloudflare R2 / S3), dan `cloudinary` hanya lewat pergantian `.env`. |
| **Auto-Translate Admin** | Gemini API Free Tier (`LayananTerjemahan`) | Endpoint internal admin untuk menerjemahkan ID ↔ EN secara natural dengan glosarium IEEE. |
| **Caching Publik** | File-based Response Cache Middleware | Melindungi batas 8 *Entry Processes* cPanel; auto-flush saat admin mutasi data + tombol manual di dashboard. |

---

## 3. Sistem Bilingual (Indonesia & Inggris)

- **Bahasa Bawaan:** Bahasa Indonesia (`id`).
- **Struktur URL Berbasis Bahasa:**
  - `/` → redirect 302 ke `/id`
  - Bahasa Indonesia: `/id`, `/id/tentang`, `/id/acara`, `/id/acara/{slug}`, `/id/berita`, `/id/berita/{slug}`, `/id/galeri`, `/id/pendaftaran`
  - Bahasa Inggris: `/en`, `/en/about`, `/en/events`, `/en/events/{slug}`, `/en/news`, `/en/news/{slug}`, `/en/gallery`, `/en/registration`
  - Panel Admin tidak memakai prefix bahasa: `/admin/...`
- **Mekanisme Konten Dinamis (Smart Fallback + Auto-Translate):**
  - Setiap entitas konten menyimpan kolom pasangan `*_id` dan `*_en` (nullable pada salah satu bahasa, minimal 1 bahasa wajib terisi).
  - Helper `ambilTeksBilingual($model, $kolom, $locale)`: jika kolom bahasa aktif kosong, otomatis menampilkan bahasa lain yang terisi tanpa memunculkan teks kosong atau error.
  - Pada form admin (Berita, Acara, Galeri, Departemen), tersedia tombol **"Terjemahkan Otomatis (AI)"** yang memanggil `POST /admin/api/terjemahkan` (dilindungi auth admin + rate limit) ke Gemini API menggunakan prompt bergaya `humanizer` dan menjaga istilah baku IEEE (*Student Branch, Counselor, Vice Director, Core Pillars*).

---

## 4. Spesifikasi Halaman Publik

### 4.1 Komponen Global
- **Header Navigasi:** Logo IEEE SB UNRI, menu (`Beranda`, `Tentang`, `Acara`, `Berita`, `Galeri`, `Pendaftaran`), pengalih bahasa `ID / EN` yang memetakan rute aktif secara presisi.
- **Left Vertical Ruler:** Penggaris vertikal tetap di tepi kiri desktop (tersembunyi rapi di layar mobile kecil agar konten leluasa) dengan *tick marks* horizontal dan garis grid tipis.
- **Right Fixed Scrollspy Navigation + Scroll Progress Indicator:** Navigasi seksi tetap di kanan atas menggunakan *Intersection Observer*, klik judul seksi menggulir halus (*smooth scroll*), indikator progres gulir di tepi kanan, serta warna teks yang otomatis beradaptasi ketika berada di atas seksi *Deep Navy* vs *Clean Editorial*.
- **Footer:** Identitas IEEE SB UNRI (*Part of IEEE Indonesia Section*), alamat sekretariat, tautan cepat, kontak (Email, WhatsApp, Instagram, LinkedIn), dan hak cipta.

### 4.2 Halaman Beranda (`/{locale}`)
Urutan seksi yang didaftarkan ke *Scrollspy Navigation*:
1. **Hero Banner** (Latar *Deep Navy*): Slogan *"Synergy Collaboration for Sustainable Technology"*, pengantar ringkas, CTA utama ke Pendaftaran & Acara, serta bingkai visual editorial (placeholder terstruktur).
2. **Cuplikan Tentang Kami** (*Clean Editorial*): Ringkasan peran IEEE SB UNRI + tautan ke halaman Tentang lengkap.
3. **Visi, Misi & Pilar Utama** (*Deep Navy* / Kontras Editorial): Menampilkan 1 Visi, 5 Misi bernomor (`01`–`05`), dan 5 *Core Pillars*.
4. **Departemen** (*Clean Editorial*): *Asymmetric grid* 6 departemen resmi dengan deskripsi ringkas.
5. **Mitra Kolaborasi (Partner PT)** (*Clean Editorial*): Menampilkan daftar logo perusahaan/instansi kolaborator yang dikelola dari Admin Panel (menggunakan placeholder logo rapi saat belum ada unggahan).
6. **Sorotan Instagram (`@ieee.sb.unri`)** (*Clean Editorial*): Grid postingan Instagram terbaru hasil kurasi Admin Panel (gambar, caption singkat, tautan langsung ke postingan IG).
7. **Berita Terbaru** (*Deep Navy* atau *Editorial Surface*): 3–4 artikel terbaru dengan tata letak editorial asimetris.
8. **Kalender Acara Mendatang** (*Clean Editorial*): Kalender bulanan interaktif (Alpine.js) yang menandai tanggal beracara; klik tanggal menampilkan detail singkat acara & tautan ke halaman detail/pendaftaran.

### 4.3 Halaman Tentang Kami (`/{locale}/tentang` & `/{locale}/about`)
- Profil lengkap IEEE SB UNRI, Visi, 5 Misi, dan 5 Core Pillars.
- **Pemilih Periode Kepengurusan:** Filter/tab periode (contoh: `2026/2027`, `2025/2026`) sehingga arsip pengurus tahun sebelumnya tetap tersimpan utuh.
- **Hierarki Struktur Kepengurusan (Berbasis Foto dari Admin):**
  1. **Tingkat 1:** Counselor I & Counselor II
  2. **Tingkat 2:** Director
  3. **Tingkat 3:** Vice Director I, Vice Director II, Vice Director III
  4. **Tingkat 4 (Dinamis):** Kepala Departemen dari 6 departemen dasar yang dikelompokkan sesuai relasi **Vice Director → Departemen** yang diatur pada periode tersebut di Admin Panel.

### 4.4 Halaman Acara (`/{locale}/acara` & `/{locale}/events`)
- Daftar acara (mendatang & arsip) + filter kategori (teks/tab editorial tanpa *badge/pill*) + kalender bulanan.
- Halaman detail acara: Poster, judul, tanggal & jam mulai–selesai, mode lokasi (`Offline` / `Online` / `Hybrid`) + nama tempat/tautan, kategori, deskripsi lengkap, dan tombol CTA ke **tautan pendaftaran eksternal** (Google Form/Luma/Linktree).

### 4.5 Halaman Berita (`/{locale}/berita` & `/{locale}/news`)
- Daftar berita bergaya majalah editorial dengan paginasi.
- Halaman detail berita: Gambar sampul, tanggal terbit, penulis/divisi, isi artikel berformat bersih, dan rekomendasi berita lainnya.

### 4.6 Halaman Galeri (`/{locale}/galeri` & `/{locale}/gallery`)
- Tata letak *asymmetric/masonry editorial grid* untuk foto kegiatan yang diunggah via Admin Panel.
- Filter berdasarkan album/kegiatan/tahun dan modal *lightbox* dengan keterangan foto (ID/EN).

### 4.7 Halaman Pendaftaran (`/{locale}/pendaftaran` & `/{locale}/registration`)
- Halaman pengantar singkat berisi:
  1. Nilai & manfaat bergabung dengan IEEE SB UNRI.
  2. Alur langkah pendaftaran anggota IEEE (`01` hingga `04`).
  3. FAQ ringkas mengenai keanggotaan mahasiswa.
  4. Tombol CTA utama menuju situs resmi pendaftaran IEEE pusat (`https://www.ieee.org/membership/join/index.html`, `target="_blank" rel="noopener noreferrer"`).

---

## 5. Spesifikasi Admin Panel (`/admin`)

- **Akses:** 1 peran admin tunggal (**Admin Pengurus**) dengan akses penuh.
- **Keamanan Login (`owasp-secure-coding`):**
  - Autentikasi session berbasis cookie `HttpOnly`, `Secure` (di HTTPS), `SameSite=Lax`.
  - Proteksi *rate limiting* login (maksimal 5 percobaan per menit per IP/email).
  - Password di-hash dengan `bcrypt`/`argon2id`.
  - Proteksi CSRF di seluruh form mutasi, sanitasi konten rich-text/HTML (mencegah XSS).
- **Modul Manajemen Admin:**
  1. **Dashboard Ringkas:** Statistik jumlah acara, berita, galeri, mitra, pengurus + tombol **"Segarkan Cache Halaman Publik"**.
  2. **Manajemen Acara (CRUD):** Input poster (auto-WebP di browser), judul ID/EN, jadwal mulai & selesai, tipe & detail lokasi, kategori, deskripsi ID/EN, tautan pendaftaran eksternal, status terbit/draf, tombol Auto-Translate.
  3. **Manajemen Berita (CRUD):** Input cover (auto-WebP), judul ID/EN, ringkasan ID/EN, isi ID/EN, tanggal terbit, status terbit/draf, tombol Auto-Translate.
  4. **Manajemen Galeri (CRUD):** Upload foto (auto-WebP), judul/keterangan ID/EN, nama kegiatan/album, tanggal kegiatan.
  5. **Manajemen Periode & Pengurus (CRUD):**
     - Kelola daftar **Periode Kepengurusan** (misal `2026/2027`, tandai periode aktif).
     - Kelola **6 Departemen Dasar** dan tentukan relasi fleksibel masing-masing departemen berada di bawah **Vice Director I / II / III** per periode.
     - Kelola **Anggota Pengurus** (foto auto-WebP, nama, jabatan: `counselor_1`, `counselor_2`, `director`, `vice_director_1`, `vice_director_2`, `vice_director_3`, `kepala_departemen`, tautan LinkedIn opsional, urutan tampil).
  6. **Manajemen Mitra/Partner (CRUD):** Nama PT/instansi, logo (auto-WebP/SVG aman), tautan website opsional, urutan tampil, status aktif.
  7. **Manajemen Postingan Instagram (CRUD):** Gambar pratinjau (auto-WebP), tautan postingan IG (`instagram.com/...`), caption singkat ID/EN, tanggal posting, urutan tampil.

---

## 6. Skema Database Inti (MySQL)

1. `pengguna` (`id`, `nama`, `email`, `password`, `created_at`, `updated_at`)
2. `periode_kepengurusan` (`id`, `nama_periode`, `is_aktif`, `urutan`, `created_at`, `updated_at`)
3. `departemen` (`id`, `kode`, `nama_id`, `nama_en`, `deskripsi_id`, `deskripsi_en`, `urutan`)
4. `relasi_periode_departemen` (`id`, `periode_id`, `departemen_id`, `jabatan_vice_director` ENUM `vice_director_1|vice_director_2|vice_director_3`, `urutan`)
5. `pengurus` (`id`, `periode_id`, `departemen_id` nullable, `nama`, `jabatan` ENUM `counselor_1|counselor_2|director|vice_director_1|vice_director_2|vice_director_3|kepala_departemen`, `label_jabatan_id`, `label_jabatan_en`, `foto_path`, `linkedin_url`, `urutan`)
6. `acara` (`id`, `slug`, `judul_id`, `judul_en`, `kategori`, `deskripsi_id`, `deskripsi_en`, `waktu_mulai`, `waktu_selesai`, `tipe_lokasi` ENUM `offline|online|hybrid`, `lokasi_detail`, `tautan_pendaftaran`, `poster_path`, `status` ENUM `draf|terbit`, `created_at`, `updated_at`)
7. `berita` (`id`, `slug`, `judul_id`, `judul_en`, `ringkasan_id`, `ringkasan_en`, `isi_id`, `isi_en`, `penulis`, `gambar_path`, `diterbitkan_pada`, `status` ENUM `draf|terbit`, `created_at`, `updated_at`)
8. `galeri` (`id`, `judul_id`, `judul_en`, `keterangan_id`, `keterangan_en`, `nama_album`, `tanggal_kegiatan`, `gambar_path`, `urutan`, `created_at`, `updated_at`)
9. `mitra` (`id`, `nama`, `logo_path`, `tautan_website`, `urutan`, `is_aktif`, `created_at`, `updated_at`)
10. `postingan_instagram` (`id`, `tautan_post`, `caption_id`, `caption_en`, `gambar_path`, `tanggal_posting`, `urutan`, `is_aktif`, `created_at`, `updated_at`)

---

## 7. Abstraksi Penyimpanan Media & Konversi WebP

### 7.1 Arsitektur `KontrakLayananMedia`
- Interface: `app/Contracts/KontrakLayananMedia.php` dengan metode:
  - `unggah(UploadedFile $file, string $folder): string` (mengembalikan path/key relatif atau public URL terstandar)
  - `hapus(?string $path): void`
  - `url(?string $path): ?string`
- Implementasi dikendalikan oleh variabel `.env` `MEDIA_DRIVER`:
  - `local` (default pengembangan lokal, simpan di disk `public` tanpa butuh kredensial R2/Cloudinary).
  - `r2` (Cloudflare R2 menggunakan `league/flysystem-aws-s3-v3`, variabel `R2_ACCESS_KEY_ID`, `R2_SECRET_ACCESS_KEY`, `R2_BUCKET`, `R2_ENDPOINT`, `R2_PUBLIC_URL`).
  - `cloudinary` (opsional, disiapkan kerangka driver sehingga bisa diaktifkan kapan saja melalui `.env`).

### 7.2 Alur Upload WebP (Client-Side + OWASP Server Validation)
1. Di form admin, komponen Alpine.js menangkap `<input type="file">`, mengecilkan dimensi maksimal (misal maks lebar 1600px untuk banner/galeri, 800px untuk foto pengurus), dan mengonversinya ke **WebP** (kualitas ~0.82) lewat HTML5 Canvas sebelum submit.
2. Di server Laravel, `ValidasiGambarAman` memeriksa:
   - Ukuran file maksimal (misal 2 MB setelah WebP).
   - Validasi MIME nyata dan *magic bytes* (`image/webp`, `image/jpeg`, `image/png`, kecuali SVG ter-sanitasi jika diperlukan untuk logo).
   - Penamaan ulang file dengan `Str::uuid() . '.webp'` (dilarang memakai nama file asli pengguna).

---

## 8. Strategi Deploy Zero-SSH ke cPanel

1. Di lokal, jalankan `npm run build` dan `composer install --no-dev --optimize-autoloader`.
2. Kemas file aplikasi tanpa `node_modules`, `.git`, `tests`, dan `.env` lokal.
3. Letakkan inti Laravel di luar `public_html` (misal `/home/<user>/ieeesb_app`) dan arahkan isi `public/` ke direktori domain `ieeesb.unri.ac.id` dengan penyesuaian path di `index.php`.
4. Impor skema database awal melalui phpMyAdmin (atau jalankan sekali via Cron Job cPanel: `php /home/<user>/ieeesb_app/artisan migrate --force`).
5. Pastikan `.env` produksi menggunakan `APP_ENV=production`, `APP_DEBUG=false`, `MEDIA_DRIVER=r2`, dan `CACHE_STORE=file`.

---

## 9. Rencana Eksekusi 2 Minggu (Target Rilis)

| Jendela Waktu | Fokus Pengerjaan | Nama Branch |
|---|---|---|
| Hari 1–2 | Setup Laravel PHP 8.4, MySQL, abstraksi storage media, routing bilingual, dan seeder `data.md` | `inisiasi-proyek` |
| Hari 3–5 | Design system Tailwind, tipografi editorial, *Left Vertical Ruler*, *Right Scrollspy*, *Scroll Progress*, placeholder visual, dan layout publik | `sistem-desain-editorial` |
| Hari 6–8 | Halaman Beranda lengkap (termasuk Kalender Acara interaktif) & Halaman Tentang Kami (multi-periode + hierarki pengurus) | `halaman-beranda-dan-tentang` |
| Hari 9–10 | Halaman Acara, Berita, Galeri (lightbox), dan Pendaftaran (pengantar + CTA IEEE pusat) | `acara-berita-galeri-pendaftaran` |
| Hari 11–12 | Admin Panel lengkap (auth OWASP, CRUD seluruh modul, auto-WebP browser, tombol Auto-Translate Gemini, tombol Flush Cache) | `panel-admin-cms` |
| Hari 13–14 | Audit OWASP, audit Ponytail, tes E2E Playwright (desktop/mobile/bilingual), optimasi cache, paket rilis cPanel | `pengujian-dan-rilis` |