# Rencana Perbaikan Simetri Admin, Kontras Scrollspy, dan Validasi Data Penuh

**Goal:** Menyelesaikan 3 poin revisi pada branch `detail-departemen-dan-redesign-admin`: simetri area kerja Admin Panel, kontras Scrollspy bertema `terang`, dan Form Request validasi data penuh lintas modul.

## Global Constraints
- Nol em-dash (`U+2014`) di seluruh kode, UI, pesan validasi, dan laporan.
- Nol badge/pill (`rounded-full`).
- Seluruh input URL wajib skema `http`/`https` (`App\Rules\UrlAman`).

## Langkah Eksekusi
1. **Simetri & Kontras Admin Panel:**
   - Hapus `xl:pr-52` pada `resources/views/tata-letak/admin.blade.php` dan bungkus konten utama dengan `mx-auto w-full max-w-6xl px-6 lg:px-10` agar jarak kiri dan kanan seimbang di dalam area kerja.
   - Ubah `data-tema="gelap"` pada `resources/views/admin/dashboard.blade.php` menjadi `data-tema="terang"` sehingga seluruh seksi Admin memakai tema terang (`#151442` aktif, `#365085` persentase).
2. **Aturan Validasi & Form Request (`app/Rules/` & `app/Http/Requests/Admin/`):**
   - Buat `App\Rules\UrlAman` (whitelist `http`/`https`, tolak `javascript:`, `data:`, `vbscript:`, host wajib valid, opsional `hostMengandung`).
   - Buat Form Request: `MasukAdminRequest`, `SimpanAcaraRequest`, `SimpanBeritaRequest`, `SimpanGaleriRequest`, `SimpanPeriodeRequest`, `PerbaruiDepartemenRequest`, `PerbaruiRelasiDepartemenRequest`, `SimpanPengurusRequest`, `SimpanMitraRequest`, `SimpanInstagramRequest`, `TerjemahanRequest`.
   - Hubungkan seluruh Form Request ke masing-masing controller Admin.
3. **Pengalaman Form & Pesan Error per Kolom:**
   - Tambahkan komponen `<x-pesan-error-kolom :kolom="..." />` atau `@error('...')` di seluruh form admin (`masuk`, `acara/form`, `berita/form`, `galeri/form`, `kepengurusan/indeks`, `kepengurusan/edit-pengurus`, `mitra/form`, `instagram/form`) beserta atribut HTML5 (`required`, `maxlength`, `type="url"`, `min="0"`).
4. **Verifikasi TDD, Build, & Playwright E2E:**
   - Buat `tests/Feature/ValidasiDataPenuhTest.php` dan jalankan seluruh `php artisan test`.
   - Cek `EM_DASH_COUNT=0`, jalankan `npm run build`, dan verifikasi simetri, `data-tema="terang"`, serta error validasi UI via Playwright pada `1440x900` dan `390x844`.
