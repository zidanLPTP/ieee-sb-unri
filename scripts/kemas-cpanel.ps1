<#
.SYNOPSIS
    Mengemas aplikasi Laravel IEEE SB UNRI menjadi arsip ZIP siap unggah ke cPanel (Zero-SSH).
.DESCRIPTION
    Menjalankan build aset frontend lokal (npm run build) dan mengemas berkas aplikasi
    tanpa node_modules, .git, tests, .env, docs, dist, maupun log lama.
    Gunakan parameter -OptimasiVendorNoDev hanya jika ingin mengemas folder vendor tanpa dev-dependencies.
#>
param(
    [switch]$OptimasiVendorNoDev,
    [string]$NamaOutput = "dist/ieeesb-unri-cpanel.zip"
)

$ErrorActionPreference = "Stop"
$AkarProyek = (Get-Location).Path
$PathOutput = Join-Path $AkarProyek $NamaOutput
$DirOutput = Split-Path -Parent $PathOutput

Write-Host "1. Menjalankan build produksi frontend (npm run build)..."
npm run build
if ($LASTEXITCODE -ne 0) {
    throw "Build Vite gagal."
}

if ($OptimasiVendorNoDev) {
    Write-Host "2. Mengoptimalkan autoloader Composer produksi (--no-dev)..."
    composer install --no-dev --optimize-autoloader --no-interaction
    if ($LASTEXITCODE -ne 0) {
        throw "Composer install --no-dev gagal."
    }
} else {
    Write-Host "2. Mode aman: melewati composer --no-dev (tambahkan -OptimasiVendorNoDev untuk menyertakan vendor produksi)."
}

if (-not (Test-Path $DirOutput)) {
    New-Item -ItemType Directory -Path $DirOutput | Out-Null
}

if (Test-Path $PathOutput) {
    Remove-Item $PathOutput -Force
}

$FolderSementara = Join-Path $env:TEMP ("ieeesb_paket_" + [Guid]::NewGuid().ToString("N"))
New-Item -ItemType Directory -Path $FolderSementara | Out-Null

try {
    Write-Host "3. Menyalin berkas rilis dengan mengecualikan folder pengembangan..."
    $PengecualianDir = @(
        "node_modules",
        ".git",
        "tests",
        "docs",
        "dist",
        "scripts",
        "storage\logs",
        "public\storage"
    )

    Get-ChildItem -Path $AkarProyek -Force | ForEach-Object {
        $nama = $_.Name
        if ($nama -in @("node_modules", ".git", "tests", "docs", "dist", "scripts", ".env", ".env.backup", ".env.production", "phpunit.xml")) {
            return
        }

        $tujuan = Join-Path $FolderSementara $nama
        if ($_.PSIsContainer) {
            Copy-Item -Path $_.FullName -Destination $tujuan -Recurse -Force
        } else {
            Copy-Item -Path $_.FullName -Destination $tujuan -Force
        }
    }

    # Bersihkan file log dan symlink storage lokal di folder sementara
    $LogDir = Join-Path $FolderSementara "storage\logs"
    if (Test-Path $LogDir) {
        Get-ChildItem -Path $LogDir -Filter "*.log" -Force | Remove-Item -Force -ErrorAction SilentlyContinue
    }
    $PublicStorage = Join-Path $FolderSementara "public\storage"
    if (Test-Path $PublicStorage) {
        Remove-Item $PublicStorage -Recurse -Force -ErrorAction SilentlyContinue
    }

    Write-Host "4. Membuat arsip ZIP di $NamaOutput ..."
    Compress-Archive -Path "$FolderSementara\*" -DestinationPath $PathOutput -CompressionLevel Optimal
    Write-Host "Selesai. Berkas siap unggah: $NamaOutput"
} finally {
    if (Test-Path $FolderSementara) {
        Remove-Item $FolderSementara -Recurse -Force -ErrorAction SilentlyContinue
    }
}
