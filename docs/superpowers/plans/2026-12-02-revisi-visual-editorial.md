# Rencana Revisi Visual: Simetri Tengah, Indeks Kanan Frosted Blur + Hover Ruler, dan Bebas Em-Dash

**Tujuan:** Mengembalikan konten publik dan Footer simetris di tengah viewport, merombak komponen Indeks Halaman & Penggaris Kanan menjadi floating overlay dengan 2 state (Idle frosted blur + Hover expand penggaris 0-100 & posisi seksi proporsional), serta membersihkan 100% karakter em-dash (U+2014) di kode dan dokumen.

**Arsitektur:**
- Hapus seluruh `xl:pr-56` di `beranda.blade.php`, `tentang.blade.php`, `acara/indeks.blade.php`, `pendaftaran.blade.php`, dan `kaki-halaman.blade.php`; gunakan `mx-auto max-w-7xl px-6 lg:px-10` agar simetris.
- `navigasi-scrollspy.blade.php` + `resources/js/app.js`: Floating overlay kanan (`xl:flex`) dengan CSS `backdrop-blur-md` + `mask-image` memudar ke kiri pada state idle, melebar halus pada state hover menampilkan penggaris rapat 0-100 (major tick tiap 5), posisi seksi proporsional (`offsetTop / scrollHeight` dengan anti-tabrakan vertikal), band viewport aktif, dan garis kursor hover.
- Bersihkan U+2014 di seluruh kode & dokumen, lalu tambahkan larangan U+2014 di `agent.md` dan `styleguide.md`.
