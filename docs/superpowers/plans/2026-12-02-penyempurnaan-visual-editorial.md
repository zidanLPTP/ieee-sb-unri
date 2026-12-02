# Rencana Penyempurnaan Visual: Dark Engineering Studio + Architectural Drafting Grid

**Tujuan:** Mengubah tampilan antarmuka publik ke arah *Dark Engineering Studio + Architectural Drafting Grid* dengan font **Space Grotesk**, penggaris vertikal kanan terpadu dengan Scrollspy + indikator persentase live (`00%`–`100%`), header 1px bersekat vertikal, penghapusan pola `01 / ...`, hero geometris teknik, dan sistem grid 1px menyambung (*border-shared cells*) di seluruh halaman publik termasuk anti-overlap Footer.

**Arsitektur:**
- `vite.config.js` & `resources/css/app.css`: Muat `Space Grotesk` (500, 600, 700) menggantikan `Instrument Serif`; atur `.judul-hero` (`letter-spacing: -0.03em`, `font-weight: 700`) dan `.judul-seksi` (`letter-spacing: -0.025em`, `font-weight: 600`).
- Hapus `penggaris-vertikal.blade.php` dan padding kiri `lg:pl-12` di `publik.blade.php`, `header-publik.blade.php`, dan `kaki-halaman.blade.php`.
- `navigasi-scrollspy.blade.php` + `resources/js/app.js`: Penggaris kanan (`right: 0`, `xl:flex`) dengan tick `0`–`100`, garis penunjuk + label persentase live (`#FCC518` di tema gelap, `#365085` di tema terang) yang bergerak proporsional mengikuti posisi gulir, serta daftar Scrollspy di sebelah kiri penggaris.
- `kaki-halaman.blade.php`: Menambahkan `xl:pr-56` agar kolom footer bebas tabrakan dengan Scrollspy/penggaris kanan, serta garis vertikal `1px` menyambung antar kolom.
- `kepala-seksi.blade.php` & seluruh halaman (`beranda`, `tentang`, `acara`, `berita`, `galeri`, `pendaftaran`): Hapus `01 / ...`, pakai judul Space Grotesk + 1 baris konteks singkat, dan terapkan grid 1px menyambung.
