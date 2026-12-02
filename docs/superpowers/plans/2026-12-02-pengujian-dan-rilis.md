# Rencana Audit Keamanan, Driver R2, & Paket Rilis cPanel

**Tujuan:** Menyelesaikan driver Cloudflare R2 (`league/flysystem-aws-s3-v3`), memperkuat header keamanan HTTP & larangan cache pada `/admin/*`, melakukan audit Ponytail & OWASP menyeluruh, memverifikasi regresi E2E seluruh rute, serta menyiapkan skrip dan panduan deploy Zero-SSH cPanel.

**Arsitektur:**
- `HeaderKeamananHttp` didaftarkan sebagai middleware global di `bootstrap/app.php` untuk menyuntikkan `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, dan `Permissions-Policy`, serta `Cache-Control: no-store, private` pada rute `/admin/*`.
- `LayananMediaR2` menggunakan `league/flysystem-aws-s3-v3` melalui `Storage::build(['driver' => 's3', ...])` dan dapat diuji unit dengan disk fake.
- `scripts/kemas-cpanel.ps1` mengemas rilis produksi dalam ZIP tanpa `node_modules`, `.git`, `tests`, `.env`, `docs`, dan `storage/logs/*.log`.

**Dokumen Acuan:** `agent.md`, `spec.md`, `styleguide.md`, `data.md`.
