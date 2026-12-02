# Panduan Gaya Visual & Design System: IEEE SB UNRI

## 1. Karakter Visual: Hybrid Deep Navy & Clean Editorial
Gaya visual terinspirasi dari struktur editorial modern (`getartcraft.com`) yang diadaptasi menjadi karakter khas **IEEE Student Branch Universitas Riau**: presisi rekayasa (*engineering precision*), tenang, berwibawa, namun tetap dekat dengan energi kolaborasi mahasiswa teknik.

- **Jangan meniru 100%:** Pertahankan struktur ruang bernapas, grid asimetris, penggaris kiri, dan navigasi *scrollspy* kanan, namun ganti identitas visualnya dengan palet **Deep Navy + Emas IEEE**, garis ukur bergaya cetak biru (*technical drafting lines*), dan ritme tipografi publikasi ilmiah-modern.
- **Keseimbangan Gelap–Terang:**
  - **Seksi Deep Navy (`#151442` / `#26274E`):** Dipakai pada Hero Banner, blok Visi/Misi penegas, dan Footer untuk membangun wibawa teknologi.
  - **Seksi Clean Editorial (`#F8F7F4` / `#FFFFFF`):** Dipakai pada konten bacaan panjang (About Us, Departemen, Berita, Kalender Acara, Pendaftaran) agar mata tidak cepat lelah.

---

## 2. Sistem Token Warna

### 2.1 Palet Merek Utama (Terkunci)

| Nama Token | Hex | Peran Utama |
|---|---|---|
| `--color-midnight-blue` | `#151442` | Latar Hero, Footer, permukaan gelap terdalam |
| `--color-deep-navy` | `#26274E` | Latar seksi gelap sekunder, teks judul utama pada latar terang |
| `--color-steel-blue` | `#365085` | Aksen struktural, tautan interaktif, garis fokus, hover elemen terang |
| `--color-golden-yellow` | `#FCC518` | Aksen sorotan utama **khusus di atas latar gelap** (`#151442` / `#26274E`), indikator progres gulir, tombol CTA utama di latar gelap |
| `--color-mustard-gold` | `#E5B42F` | State hover tombol emas, garis aksen halus di latar gelap |
| `--color-muted-gold` | `#AB8447` | Aksen emas elegan yang aman untuk teks kecil/garis di atas latar terang (`#F8F7F4` / `#FFFFFF`) |

### 2.2 Palet Pendukung Netral & Semantik (Kombinasi Harmonis)

| Nama Token | Hex | Peran Utama |
|---|---|---|
| `--color-paper` | `#F8F7F4` | Kanvas utama *Clean Editorial* (putih hangat, tidak menyilaukan) |
| `--color-surface` | `#FFFFFF` | Permukaan kartu editorial, panel kalender, input form |
| `--color-surface-subtle` | `#EFECE6` | Latar placeholder gambar, blok kutipan, pemisah halus |
| `--color-ink` | `#181930` | Teks isi utama di latar terang (rasio kontras lebih dari 13:1) |
| `--color-ink-muted` | `#5A6078` | Teks sekunder, label seksi tidak aktif pada *Scrollspy*, caption |
| `--color-hairline-light` | `rgba(38, 39, 78, 0.14)` | Garis grid, *tick marks* penggaris kiri, pembatas editorial di latar terang |
| `--color-hairline-dark` | `rgba(248, 247, 244, 0.16)` | Garis grid & pembatas di atas latar *Deep Navy* |
| `--color-paper-on-dark` | `#F4F3EE` | Teks utama di atas latar *Deep Navy* / *Midnight Blue* |
| `--color-muted-on-dark` | `#A9B2CC` | Teks sekunder & *Scrollspy* tidak aktif di atas latar gelap |
| `--color-status-error` | `#B83232` | Pesan galat form (selalu didampingi ikon + teks) |
| `--color-status-success` | `#1F6E50` | Konfirmasi sukses admin panel |

### 2.3 Aturan Kontras (WCAG AA)
- Teks isi minimal rasio **4.5:1**, judul besar minimal **3:1**.
- **Larangan Mutlak:** Jangan pernah menggunakan `#FCC518` (*Golden Yellow*) sebagai warna teks di atas `#FFFFFF` atau `#F8F7F4`.

---

## 3. Tipografi Editorial

Kombinasi 3 keluarga huruf yang menciptakan kesan studio rekayasa teknologi kelas atas (dimuat efisien via Vite / self-hosted WOFF2):

1. **Display / Judul Editorial:** `Space Grotesk` (berat `500`, `600`, `700`, *tight tracking* `-0.03em` pada judul besar) untuk memberi karakter tegas studio rekayasa modern, dipakai pada H1 Hero dan judul seksi besar.
2. **UI & Teks Isi:** `Plus Jakarta Sans` yang sangat terbaca untuk teks panjang Bahasa Indonesia dan Inggris, bersih di desktop maupun mobile.
3. **Indeks, Penggaris & Metadata Teknis:** `JetBrains Mono` yang dipakai untuk angka penggaris kanan, persentase live gulir, nomor urut (`01`–`06` pada item), tanggal acara, periode kepengurusan, dan label kategori polos (**pengganti badge**).

### Aturan Penulisan Karakter
- **Larangan Em-Dash (`U+2014`):** Dilarang menggunakan karakter em-dash (`U+2014`) pada seluruh judul, teks antarmuka, maupun konten. Gunakan tanda pipa (`|`), titik dua (`:`), koma (`,`), titik (`.`), atau tanda hubung biasa (`-`).

### Skala Tipografi (Fluid Responsive)
- **Display Hero (`H1`):** `clamp(2.5rem, 5.5vw, 5.25rem)`, `line-height: 1.02`, `letter-spacing: -0.03em`, `font-weight: 700`
- **Judul Seksi (`H2`):** `clamp(1.85rem, 3.4vw, 3.25rem)`, `line-height: 1.1`, `letter-spacing: -0.025em`, `font-weight: 600`
- **Subjudul / Kartu (`H3`):** `clamp(1.25rem, 1.8vw, 1.625rem)`, `line-height: 1.25`
- **Teks Isi (`Body`):** `1rem` – `1.0625rem` (`16px`–`17px`), `line-height: 1.7`, lebar baca maksimum `65ch`
- **Metadata Monospace:** `0.75rem` – `0.8125rem` (`12px`–`13px`), `uppercase`, `letter-spacing: 0.08em`

---

## 4. Aturan Strict: Tanpa Badge / Pill

**Website ini dilarang menampilkan elemen badge atau pill** (elemen berbentuk kapsul `rounded-full` dengan latar warna untuk kategori, status, atau label di atas judul).

| Kebutuhan UI | Yang Dilarang | Pengganti Gaya Editorial |
|---|---|---|
| Label seksi | `[ • ABOUT US ]` berkotak kapsul atau `01 / TENTANG KAMI` berulang | Judul Space Grotesk tegas didampingi 1 baris konteks singkat yang alami |
| Kategori Acara/Berita | Pill biru/kuning `Workshop` | Teks monospace uppercase `WORKSHOP · OFFLINE` dipisahkan titik tengah |
| Periode Kepengurusan | Pill tombol bulat | Tab teks garis bawah (*underline tab*) bergaya indeks arsip `2026/2027` |
| Status Acara | Badge hijau/merah | Indikator titik kecil `6px` + teks datar tanpa kotak latar |

---

## 5. Elemen Khas Layout & Navigasi

### 5.1 Penggaris Vertikal Kanan, Scrollspy, & Indikator Persentase Live
- Posisi: `position: fixed; right: 0; top: 64px; bottom: 0;` (aktif pada breakpoint `xl` ke atas), menggabungkan **penggaris vertikal di tepi kanan ekstrem** (`0` s.d. `100` dengan *tick marks* horizontal setiap interval dan angka koordinat `JetBrains Mono` setiap kelipatan `10`) dengan **daftar Scrollspy** tepat di sebelah kirinya.
- **Indikator Persentase Live (`00%` – `100%`):** Garis horizontal penunjuk tipis + angka persentase gulir aktual yang bergerak mulus mengikuti posisi gulir di sepanjang penggaris kanan. Warnanya otomatis beradaptasi: **Golden Yellow (`#FCC518`)** di atas seksi gelap (*Deep Navy*), dan **Steel Blue (`#365085`)** di atas seksi terang (*Clean Editorial*).
- **Hierarki Visual State Scrollspy:**
  - **Seksi Aktif:** Lebih besar, tebal, dan tegas (`#F4F3EE` / `#FCC518` di seksi gelap; `#151442` di seksi terang).
  - **Seksi Tidak Aktif:** Mengecil dan redup (`opacity-50`, `#A9B2CC` di seksi gelap; `#5A6078` di seksi terang).
  - **Interaksi Klik:** Klik item menjalankan *smooth scroll* ke elemen target dengan memperhitungkan tinggi header.
- **Anti-Overlap Wajib:** Seluruh seksi halaman utama **termasuk Footer** wajib menyisakan ruang *safe rail* di sisi kanan (`xl:pr-56`) pada desktop agar daftar Scrollspy dan penggaris kanan tidak pernah menimpa teks konten maupun tautan Footer.

### 5.2 Grid Arsitektural 1px Menyambung (*Border-Shared Cells*) & Placeholder Visual
- **Grid 1px Menyambung:** Header, Departemen, Mitra Kolaborasi, Sorotan Instagram, Kalender Acara, dan Footer menggunakan sistem sel grid bergaris `1px` yang saling menyambung tanpa sudut membulat (`rounded-none`), menciptakan presisi cetak biru teknik.
- **Asymmetric Grid:** Gunakan rasio kolom tidak simetris khas studio rekayasa (misal `12 kolom`: `5 / 7`, `4 / 8`, atau `7 / 5` berselang-seling antar seksi).
- **Sistem Placeholder Visual Terstruktur:** Selama foto/logo asli belum diunggah, gunakan komponen Blade `<x-placeholder-visual>` berupa kanvas `#EFECE6` (atau `#1E2046` di latar gelap) bergaris silang teknis sangat tipis, penanda sudut, dan label monospace rasio/subjek.

---

## 6. Motion & Mikro-Interaksi

- **Smooth Scroll & GSAP ScrollTrigger:** Lenis disinkronkan dengan `GSAP ScrollTrigger` untuk pengalaman gulir 60fps. Seluruh animasi dimatikan otomatis jika pengguna mengaktifkan `prefers-reduced-motion: reduce` (elemen langsung tampil tajam tanpa blur atau gerak).
- **Scroll Blur-to-Sharp Reveal Khusus Konten (`[data-reveal-konten]`):** Hero Banner di atas lipatan layar selalu tampil tajam sejak muat pertama, dan seluruh `<section>`, latar belakang, serta garis grid 1px selalu tetap tajam tanpa pernah diburamkan. Efek blur-to-sharp (`filter: blur(8px); opacity: 0.15; transform: translateY(14px)` ke `blur(0px)`, `opacity: 1`, `translateY(0)`) diterapkan **hanya pada konten di dalamnya** (`[data-reveal-konten]`) secara *scrub* begitu masuk viewport (`top 92%` ke `top 76%`).
- **Indeks Halaman Kanan Split Atas-Bawah & Rotated Sideways Text:** Pada mode idle, seksi yang sudah dilewati dan seksi aktif bertumpuk di kanan atas, seksi tersisa bertumpuk di kanan bawah, dan judul seksi berikutnya meluncur halus dalam orientasi **Rotated Sideways Text** (`writing-mode: vertical-rl; transform: rotate(180deg)`) sejajar rel penggaris kanan. Saat di-hover, panel berubah menjadi peta penggaris penuh `0` s.d. `100` dengan *frosted blur* tipis.
- **Scroll-Driven Card Stacking (Enam Departemen):** Kartu departemen pada Beranda menggunakan `position: sticky` bertingkat (12 kolom: 7 kolom teks kiri, 5 kolom ilustrasi SVG kanan) dipadukan dengan `GSAP ScrollTrigger` tanpa badge/pill, tetap solid, nyaman dibaca di mobile, dan seluruh kartu dapat diklik ke halaman detail departemen.
- **Interaksi Hover:** Pergeseran garis bawah tautan (*editorial underline*), *subtle zoom* gambar (`scale(1.03)` dalam `overflow-hidden`), dan transisi warna bersih tanpa efek *bounce* kartun.