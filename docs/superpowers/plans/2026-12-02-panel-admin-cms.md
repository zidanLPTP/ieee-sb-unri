# Rencana Implementasi Admin Panel CMS (`/admin`)

**Tujuan:** Membangun Admin Panel CMS lengkap untuk IEEE SB UNRI dengan autentikasi aman OWASP, Dashboard + tombol Segarkan Cache, upload gambar auto-WebP di browser + validasi magic bytes di server, tombol Auto-Translate Gemini API, dan CRUD 6 modul inti.

**Arsitektur:**
- Autentikasi berbasis session Laravel (`Pengguna`) dengan rate limiter 5/menit pada `POST /admin/masuk`, `session()->regenerate()` saat login, `invalidate()` + `regenerateToken()` saat logout, dan `redirectGuestsTo` ke `/admin/masuk`.
- `LayananCachePublik` membersihkan file cache publik secara otomatis pada setiap mutasi CRUD dan manual lewat `POST /admin/cache/segarkan`.
- `ValidasiGambarAman` memeriksa MIME nyata (`finfo`) dan magic bytes header (`RIFF/WEBP`, `FFD8FF`, `89504E47`) sebelum `KontrakLayananMedia` menyimpan dengan nama UUID.
- Komponen JS `unggahGambarWebp` mengompresi gambar ke WebP di HTML5 Canvas sebelum submit form.
- `TerjemahanAdminController` + `LayananTerjemahan` melayani `POST /admin/api/terjemahkan` (batch JSON prompt bergaya `humanizer` + glosarium IEEE).

**Dokumen Acuan:** `agent.md`, `spec.md`, `styleguide.md`, `data.md`.
