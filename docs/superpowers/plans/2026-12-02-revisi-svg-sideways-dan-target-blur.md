# Rencana Revisi Visual: Ilustrasi SVG Departemen, Sideways Scrollspy, dan Target Blur Konten

**Goal:** Memasang 6 ilustrasi SVG departemen di `public/images/departemen/`, mengganti transisi Scrollspy menjadi *Rotated Sideways Text* yang halus, serta memindahkan efek blur reveal khusus ke elemen konten internal (`[data-reveal-konten]`).

## Langkah Eksekusi
1. Pindahkan `membership.svg`, `pr.svg`, `secretariat.svg`, `creative.svg`, `business.svg`, dan `education.svg` ke `public/images/departemen/{kode}.svg` dan daftarkan di `app/Console/Commands/CekAsetWebsite.php`.
2. Perbarui kartu *Six Core Departments* di `resources/views/halaman/beranda.blade.php` (12 kolom: 7 kiri teks, 5 kanan ilustrasi SVG + CTA) dan header `resources/views/halaman/departemen/detail.blade.php`.
3. Hapus `[data-scrollspy-char]` di `resources/js/app.js` dan ubah `[data-scrollspy-transisi-label]` di `resources/views/komponen/navigasi-scrollspy.blade.php` menjadi *Rotated Sideways Text* (`writing-mode: vertical-rl; transform: rotate(180deg)`) dengan interpolasi `y` & `opacity` berbasis progres scroll.
4. Hapus `filter: blur(...)` dari `.seksi-reveal` / `<section>` di `resources/css/app.css` & `resources/js/app.js`, terapkan khusus ke `[data-reveal-konten]` pada blok konten internal di halaman publik, dan perbarui `styleguide.md`.
