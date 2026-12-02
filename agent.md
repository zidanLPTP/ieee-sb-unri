# Panduan Kerja Agent: Website IEEE Student Branch UNRI

Dokumen ini menjadi kontrak kerja tunggal bagi seluruh sesi pengembangan website resmi **IEEE Student Branch Universitas Riau (`ieeesb.unri.ac.id`)** di Google Antigravity. Seluruh keputusan teknis, desain, dan penulisan wajib merujuk pada `spec.md`, `styleguide.md`, dan `data.md`.

---

## 1. Identitas & Batasan Lingkungan Produksi

- **Framework & Runtime:** Laravel (kompatibel PHP 8.4), Blade, Tailwind CSS, Alpine.js, GSAP/Lenis.
- **Kunci Versi PHP:** Wajib mengunci `"platform": { "php": "8.4" }` pada `composer.json` agar sinkron antara lokal (PHP 8.4.27) dan MultiPHP Manager cPanel (PHP 8.4).
- **Database:** MySQL / MariaDB.
- **Target Hosting:** Shared Hosting cPanel (CloudLinux) **tanpa akses Terminal/SSH**, RAM **512 MB**, batas **8 Entry Processes**, sisa disk **~840 MB**.
- **Aturan Wajib Zero-SSH & Hemat Sumber Daya:**
  1. Dilarang menjalankan proses *long-running* (Node.js SSR, queue worker permanen, atau Docker/Coolify).
  2. Dilarang mengunggah `node_modules` ke server produksi. Build frontend (`npm run build`) dan optimasi autoloader (`composer install --no-dev --optimize-autoloader`) selalu dilakukan di lokal.
  3. Seluruh halaman publik wajib dilindungi *file-based response cache* agar tidak memicu *503 Service Unavailable* pada batas 8 *Entry Processes*. Cache otomatis dihapus saat admin mengubah data dan dapat disegarkan manual lewat tombol di Admin Panel.
  4. Kompresi serta konversi gambar ke **WebP** wajib berjalan di sisi browser admin sebelum file dikirim ke server, agar RAM 512 MB cPanel tidak pernah terbebani *image encoding* resolusi besar.

---

## 2. Daftar Skill Antigravity yang Wajib Digunakan

Gunakan skill yang relevan secara aktif sesuai fase pekerjaan. **Abaikan** seluruh skill Flutter/Dart, Science Suite, `nextjs-modern-architecture`, dan `coolify-devops-deployment` karena tidak sesuai stack proyek ini.

| Fase Kerja | Skill Wajib Dipanggil | Tujuan |
|---|---|---|
| Sebelum membangun fitur baru | `using-superpowers`, `brainstorming`, `writing-plans` | Merancang arsitektur bersih dan memecah tugas sebelum menulis kode. |
| Eksekusi & Isolasi Git | `using-git-worktrees` (opsional), `executing-plans`, `test-driven-development` | Menulis tes dahulu sebelum implementasi fitur inti. |
| Desain & Antarmuka | `ui-ux-pro-max`, `design-system`, `design-taste-frontend`, `ui-styling`, `brand`, `banner-design` | Menjaga estetika editorial Deep Navy + Clean Editorial tanpa tampilan generik. |
| Penulisan Konten & Copy | `humanizer` | Memastikan seluruh teks Indonesia & Inggris (UI, contoh berita, FAQ, halaman pendaftaran) alami seperti tulisan manusia dan bebas klise AI. |
| Kebersihan Kode | `ponytail`, `ponytail-audit`, `ponytail-review`, `ponytail-debt` | Mencegah bloat, duplikasi, dan kode mati. |
| Keamanan Web | `owasp-secure-coding` | Validasi input, proteksi CSRF/XSS/SQLi, validasi *magic bytes* upload, autentikasi admin & rate limiting. |
| Debugging & Pengujian | `systematic-debugging`, `playwright-browser-testing`, `verification-before-completion` | Memverifikasi visual desktop/mobile, alur bilingual, Scrollspy, dan CRUD admin dengan bukti nyata. |
| Penutupan Fitur | `requesting-code-review`, `receiving-code-review`, `finishing-a-development-branch` | Memastikan kualitas kode lolos audit sebelum merge. |

---

## 3. Aturan Bahasa, Penamaan, dan Git

1. **Bahasa Kode & Komentar:**
   - Nama file buatan sendiri (Controller, Model, Service, Komponen Blade, Seeder, Test), nama folder domain, komentar kode, commit, dan `README.md` menggunakan **Bahasa Indonesia**.
   - Nama folder dan file semantik bawaan framework tetap menggunakan Bahasa Inggris (`app`, `routes`, `database`, `resources`, `public`, `config`, `tests`, `src`).
   - Contoh penamaan yang benar: `app/Http/Controllers/AcaraController.php`, `app/Services/LayananMedia.php`, `app/Services/LayananTerjemahan.php`, `resources/views/komponen/penggaris-vertikal.blade.php`.
2. **Aturan Branch, Commit, dan README (Tanpa Label Tahap):**
   - **Dilarang** memakai awalan penomoran tahap seperti `tahap-01-inisiasi-proyek`, `fase-1-...`, atau `Tahap 1:` pada nama branch, pesan commit, maupun `README.md`.
   - Gunakan nama deskriptif langsung:
     - Branch: `inisiasi-proyek`, `sistem-desain-editorial`, `halaman-beranda`, `halaman-tentang-dan-pengurus`, `acara-berita-galeri`, `panel-admin-cms`, `pengujian-dan-rilis`.
     - Commit (Conventional Commits Bahasa Indonesia): `feat: inisiasi proyek laravel dan konfigurasi mysql`, `feat: tambah penggaris vertikal dan navigasi scrollspy`, `fix: perbaiki fallback bahasa pada detail berita`.
     - `README.md`: Berisi gambaran proyek, prasyarat, instalasi lokal, konfigurasi `.env`, dan panduan deploy cPanel secara langsung tanpa pembagian bab "Tahap 1/2/3".

---

## 4. Batasan Desain yang Tidak Boleh Dilanggar

- **LARANGAN BADGE / PILL:** Dilarang menggunakan elemen *badge* atau *pill tag* (kotak bulat berwarna di atas judul, kartu berita, kategori acara, atau label status). Ganti dengan tipografi monospace, garis tipis (*hairline*), penomoran indeks (`01`, `02`), atau teks meta berjarak.
- **Wajib Ada di Halaman Publik:** *Left Vertical Ruler*, *Right Fixed Scrollspy Navigation* (*Intersection Observer* + kontras adaptif), *Smooth Scroll*, dan *Scroll Progress Indicator*.
- **Kontras Warna:** Dilarang menaruh teks *Golden Yellow* (`#FCC518`) di atas latar putih/terang. Gunakan *Muted Gold* (`#AB8447`) atau *Deep Navy* (`#26274E`) untuk teks di latar terang.
- **LARANGAN EM-DASH (`U+2014`):** Dilarang menggunakan karakter em-dash (`U+2014`) di seluruh judul halaman, antarmuka, kode, komentar, dan konten website. Gunakan tanda pipa (`|`), titik dua (`:`), koma (`,`), titik (`.`), atau tanda hubung biasa (`-`).

---

## 5. Protokol Laporan Jujur Agent (Wajib di Akhir Setiap Tugas)

Agent dilarang mengklaim pekerjaan selesai tanpa bukti eksekusi nyata (`verification-before-completion`). Setiap selesai menjalankan instruksi, agent wajib mengembalikan laporan dengan format baku berikut:

```markdown
## Laporan Agent: <Nama Pekerjaan>

### 1. Ringkasan Eksekusi
- Branch aktif: `<nama-branch>`
- Commit terakhir: `<hash> - <pesan commit>`
- Status pekerjaan: `SELESAI` / `PARSIAL` / `TERHAMBAT`

### 2. Skill yang Benar-Benar Digunakan
- `<nama-skill>`: <bagian spesifik yang dibantu oleh skill ini>

### 3. Daftar File Dibuat / Diubah
- `[BARU]` `path/file`: tujuan singkat
- `[UBAH]` `path/file`: perubahan singkat

### 4. Bukti Verifikasi Nyata (Output Perintah)
- Lampirkan perintah yang benar-benar dijalankan (misal `php artisan test`, `npm run build`, `php -v`, hasil Playwright) beserta ringkasan output asli (jumlah lulus/gagal, peringatan jika ada).

### 5. Keterbatasan, Asumsi, & Hal yang Belum Dikerjakan (Jujur)
- Sebutkan secara terbuka jika ada error, warning, placeholder sementara, atau bagian yang belum diuji. Tulis "Tidak ada" hanya jika 100% terverifikasi.

### 6. Checklist Kesesuaian Aturan
- [ ] Penamaan file, komentar, branch, commit Bahasa Indonesia tanpa awalan "tahap-XX"
- [ ] Tidak ada komponen badge/pill
- [ ] PHP tetap terkunci di 8.4 & tidak melanggar batasan cPanel (512 MB RAM / Zero-SSH)
- [ ] Konten teks sudah melewati aturan `humanizer`
```