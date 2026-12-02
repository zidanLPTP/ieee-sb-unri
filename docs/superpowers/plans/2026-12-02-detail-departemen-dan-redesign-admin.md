# Rencana Detail Departemen, Keunikan Jabatan, Halaman Error, dan Redesign Admin

**Tujuan:** Menambahkan halaman detail departemen bilingual beserta struktur kepala dan anggota/staff, menegakkan aturan keunikan jabatan per periode di Admin, merapikan alamat sekretariat, menambahkan tombol akses admin di Footer, membangun halaman error kustom (403, 404, 419, 429, 500, 503), serta meredesain total Admin Panel dan Login Admin agar selaras dengan gaya *Dark Engineering Studio + Architectural Drafting Grid*.

**Arsitektur:**
- Migrasi `tambah_jabatan_anggota_pada_pengurus_table` menambahkan opsi `anggota` pada kolom `jabatan` (kompatibel MySQL & SQLite).
- `KepengurusanAdminController::validasiKeunikanJabatan()` menegakkan batas 1 orang per periode untuk jabatan pimpinan (`counselor_1..2`, `director`, `vice_director_1..3`), 1 orang per `(periode_id, departemen_id)` untuk `kepala_departemen`, serta mewajibkan `departemen_id` untuk `kepala_departemen` dan `anggota`.
- Rute `/id/departemen/{kode}` dan `/en/departments/{kode}` ditangani `HalamanPublikController::departemenDetail()` dengan `CacheHalamanPublik` dan pemetaan `ruteBahasaLain()`.
- Layout error bersama `resources/views/errors/layout.blade.php` dipakai oleh 6 halaman status HTTP.
- Layout admin `resources/views/tata-letak/admin.blade.php` dan `admin/masuk.blade.php` menggunakan Space Grotesk, Plus Jakarta Sans, JetBrains Mono, grid 1px tajam, serta menyertakan `<x-navigasi-scrollspy />`.
