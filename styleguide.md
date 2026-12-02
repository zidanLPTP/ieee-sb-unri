# Panduan Gaya Visual & Design System — IEEE SB UNRI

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

Kombinasi 3 keluarga huruf yang menciptakan kesan publikasi teknologi kelas atas (dimuat efisien via Google Fonts / self-hosted WOFF2):

1. **Display / Judul Editorial:** `Instrument Serif` atau `Fraunces` (opsional fallback: `Playfair Display`) — memberi karakter editorial kuat seperti studio kreatif, dipakai pada H1 Hero dan judul seksi besar.
2. **UI & Teks Isi:** `Plus Jakarta Sans` — sangat terbaca untuk teks panjang Bahasa Indonesia dan Inggris, bersih di desktop maupun mobile.
3. **Indeks, Penggaris & Metadata Teknis:** `JetBrains Mono` — dipakai untuk angka penggaris kiri, nomor urut (`01`, `02`), tanggal acara, periode kepengurusan, dan label kategori polos (**pengganti badge**).

### Skala Tipografi (Fluid Responsive)
- **Display Hero (`H1`):** `clamp(2.5rem, 5.5vw, 5.25rem)`, `line-height: 1.04`, `letter-spacing: -0.025em`
- **Judul Seksi (`H2`):** `clamp(1.85rem, 3.4vw, 3.25rem)`, `line-height: 1.12`, `letter-spacing: -0.02em`
- **Subjudul / Kartu (`H3`):** `clamp(1.25rem, 1.8vw, 1.625rem)`, `line-height: 1.25`
- **Teks Isi (`Body`):** `1rem` – `1.0625rem` (`16px`–`17px`), `line-height: 1.7`, lebar baca maksimum `65ch`
- **Metadata Monospace:** `0.75rem` – `0.8125rem` (`12px`–`13px`), `uppercase`, `letter-spacing: 0.08em`

---

## 4. Aturan Strict: Tanpa Badge / Pill

**Website ini dilarang menampilkan elemen badge atau pill** (elemen berbentuk kapsul `rounded-full` dengan latar warna untuk kategori, status, atau label di atas judul).

| Kebutuhan UI | Yang Dilarang | Pengganti Gaya Editorial |
|---|---|---|
| Label seksi | `[ • ABOUT US ]` berkotak kapsul | Teks monospace polos bernomor: `01 / TENTANG KAMI` dengan garis tipis `1px` di bawahnya |
| Kategori Acara/Berita | Pill biru/kuning `Workshop` | Teks monospace uppercase `WORKSHOP · OFFLINE` dipisahkan titik tengah |
| Periode Kepengurusan | Pill tombol bulat | Tab teks garis bawah (*underline tab*) bergaya indeks arsip `2026/2027` |
| Status Acara | Badge hijau/merah | Indikator titik kecil `6px` + teks datar tanpa kotak latar |

---

## 5. Elemen Khas Layout & Navigasi

### 5.1 Left Vertical Ruler (Penggaris Vertikal Kiri)
- Posisi: `position: fixed; left: 0; top: 0; bottom: 0; width: 48px;` (aktif di breakpoint `lg` ke atas; pada mobile/tablet mengecil menjadi garis tepi `1px` agar tidak memakan ruang baca).
- Visual: Garis vertikal `1px` dengan *tick marks* horizontal rutin setiap `16px` dan *major tick* lebih panjang setiap `80px` yang disertai angka koordinat monospace super halus.
- Konten utama halaman memiliki *safe margin* kiri (`lg:pl-16`) dan kanan (`xl:pr-52` pada halaman dengan *Scrollspy*) sehingga teks tidak pernah bertabrakan dengan penggaris maupun navigasi kanan.

### 5.2 Right Fixed Scrollspy Navigation & Scroll Progress Indicator
- Posisi: `position: fixed; right: 24px; top: 112px;` (aktif pada breakpoint `xl` ke atas; pada layar kecil beralih ke penunjuk seksi ringkas atau navigasi standar).
- **Deteksi Seksi:** Menggunakan `IntersectionObserver` dengan `rootMargin` terkalibrasi (misal `-25% 0px -55% 0px`) pada setiap `<section data-scrollspy-id="..." data-tema="gelap|terang">`.
- **Hierarki Visual State:**
  - **Seksi Aktif:** Font tebal (`font-semibold`), warna kontras tegas (`#151442` di latar terang; `#FCC518` atau `#F4F3EE` di latar *Deep Navy*), disertai garis horizontal penanda pendek di sisi kanan.
  - **Seksi Tidak Aktif / Sudah Dilewati:** Warna abu-abu redup (`#5A6078` di latar terang; `#A9B2CC` dengan opasitas 60% di latar gelap), font reguler.
- **Interaksi Klik:** Klik judul seksi menggulir halus (*smooth scroll*) ke elemen target dengan memperhitungkan tinggi header.
- **Scroll Progress Indicator:** Jalur vertikal tipis dengan *tick marks* halus di tepi kanan ekstrem (`right: 10px`) dan bilah/penanda emas (`#FCC518` / `#AB8447`) yang bergerak proporsional dari `0%` hingga `100%` mengikuti progres gulir halaman.

### 5.3 Asymmetric Grid & Sistem Placeholder Visual
- **Asymmetric Grid:** Gunakan rasio kolom tidak simetris khas editorial (misal `12 kolom`: `5 / 7`, `4 / 8`, atau `7 / 5` berselang-seling antar seksi) dengan celah lega (`gap-8` hingga `gap-12`) dan *whitespace* yang terencana.
- **Sistem Placeholder Visual Terstruktur:** Selama foto/logo asli belum diunggah, gunakan komponen Blade `<x-placeholder-visual>` berupa kanvas `#EFECE6` (atau `#1E2046` di latar gelap) bergaris silang teknis sangat tipis, ikon geometris sederhana, dan label monospace rasio/subjek (misal `RATIO 16:9 — HERO IEEE SB UNRI`, `PORTRAIT 3:4 — DIRECTOR`) agar tata letak sudah tampak rapi sejak hari pertama.

---

## 6. Motion & Mikro-Interaksi

- **Smooth Scroll:** Lenis (ringan, dimatikan otomatis jika pengguna mengaktifkan `prefers-reduced-motion: reduce`).
- **Reveal Masuk:** Animasi *editorial reveal* halus (`translateY(18px)` + `opacity: 0 → 1`, durasi `550ms`–`700ms`, easing `cubic-bezier(0.22, 1, 0.36, 1)`). Jangan berlebihan sampai memperlambat bacaan.
- **Interaksi Hover:** Pergeseran garis bawah tautan (*editorial underline*), *subtle zoom* gambar (`scale(1.03)` dalam `overflow-hidden`), dan transisi warna bersih tanpa efek *bounce* kartun.