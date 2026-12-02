<?php

use App\Http\Controllers\Admin\AcaraAdminController;
use App\Http\Controllers\Admin\AkunAdminController;
use App\Http\Controllers\Admin\AuthAdminController;
use App\Http\Controllers\Admin\BeritaAdminController;
use App\Http\Controllers\Admin\DashboardAdminController;
use App\Http\Controllers\Admin\GaleriAdminController;
use App\Http\Controllers\Admin\InstagramAdminController;
use App\Http\Controllers\Admin\KepengurusanAdminController;
use App\Http\Controllers\Admin\MitraAdminController;
use App\Http\Controllers\Admin\TerjemahanAdminController;
use App\Http\Controllers\HalamanPublikController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/id', 302));
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::prefix('id')
    ->name('id.')
    ->middleware(['atur.bahasa:id', 'cache.publik'])
    ->group(function () {
        Route::get('/', [HalamanPublikController::class, 'beranda'])->name('beranda');
        Route::get('/tentang', [HalamanPublikController::class, 'tentang'])->name('tentang');
        Route::get('/departemen/{kode}', [HalamanPublikController::class, 'departemenDetail'])->name('departemen.detail');
        Route::get('/acara', [HalamanPublikController::class, 'acaraIndeks'])->name('acara.indeks');
        Route::get('/acara/{slug}', [HalamanPublikController::class, 'acaraDetail'])->name('acara.detail');
        Route::get('/berita', [HalamanPublikController::class, 'beritaIndeks'])->name('berita.indeks');
        Route::get('/berita/{slug}', [HalamanPublikController::class, 'beritaDetail'])->name('berita.detail');
        Route::get('/galeri', [HalamanPublikController::class, 'galeri'])->name('galeri');
        Route::get('/pendaftaran', [HalamanPublikController::class, 'pendaftaran'])->name('pendaftaran');
    });

Route::prefix('en')
    ->name('en.')
    ->middleware(['atur.bahasa:en', 'cache.publik'])
    ->group(function () {
        Route::get('/', [HalamanPublikController::class, 'beranda'])->name('beranda');
        Route::get('/about', [HalamanPublikController::class, 'tentang'])->name('tentang');
        Route::get('/departments/{kode}', [HalamanPublikController::class, 'departemenDetail'])->name('departemen.detail');
        Route::get('/events', [HalamanPublikController::class, 'acaraIndeks'])->name('acara.indeks');
        Route::get('/events/{slug}', [HalamanPublikController::class, 'acaraDetail'])->name('acara.detail');
        Route::get('/news', [HalamanPublikController::class, 'beritaIndeks'])->name('berita.indeks');
        Route::get('/news/{slug}', [HalamanPublikController::class, 'beritaDetail'])->name('berita.detail');
        Route::get('/gallery', [HalamanPublikController::class, 'galeri'])->name('galeri');
        Route::get('/registration', [HalamanPublikController::class, 'pendaftaran'])->name('pendaftaran');
    });

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/masuk', [AuthAdminController::class, 'tampilMasuk'])->name('masuk');
        Route::post('/masuk', [AuthAdminController::class, 'prosesMasuk'])->name('masuk.proses');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/keluar', [AuthAdminController::class, 'keluar'])->name('keluar');
        Route::get('/', [DashboardAdminController::class, 'indeks'])->name('dashboard');
        Route::get('/akun', [AkunAdminController::class, 'edit'])->name('akun.edit');
        Route::put('/akun', [AkunAdminController::class, 'update'])->name('akun.perbarui');
        Route::post('/cache/segarkan', [DashboardAdminController::class, 'segarkanCache'])->name('cache.segarkan');
        Route::post('/api/terjemahkan', [TerjemahanAdminController::class, 'terjemahkan'])
            ->middleware('throttle:20,1')
            ->name('api.terjemahkan');

        Route::resource('acara', AcaraAdminController::class)->except(['show']);
        Route::resource('berita', BeritaAdminController::class)->except(['show']);
        Route::resource('galeri', GaleriAdminController::class)->except(['show']);
        Route::resource('mitra', MitraAdminController::class)->except(['show']);
        Route::resource('instagram', InstagramAdminController::class)->except(['show']);

        Route::prefix('kepengurusan')->name('kepengurusan.')->group(function () {
            Route::get('/', [KepengurusanAdminController::class, 'indeks'])->name('indeks');
            Route::post('/periode', [KepengurusanAdminController::class, 'simpanPeriode'])->name('periode.simpan');
            Route::patch('/periode/{periode}/aktifkan', [KepengurusanAdminController::class, 'aktifkanPeriode'])->name('periode.aktifkan');
            Route::delete('/periode/{periode}', [KepengurusanAdminController::class, 'hapusPeriode'])->name('periode.hapus');
            Route::put('/departemen/{departemen}', [KepengurusanAdminController::class, 'perbaruiDepartemen'])->name('departemen.perbarui');
            Route::put('/relasi', [KepengurusanAdminController::class, 'perbaruiRelasi'])->name('relasi.perbarui');
            Route::post('/pengurus', [KepengurusanAdminController::class, 'simpanPengurus'])->name('pengurus.simpan');
            Route::get('/pengurus/{pengurus}/edit', [KepengurusanAdminController::class, 'editPengurus'])->name('pengurus.edit');
            Route::put('/pengurus/{pengurus}', [KepengurusanAdminController::class, 'perbaruiPengurus'])->name('pengurus.perbarui');
            Route::delete('/pengurus/{pengurus}', [KepengurusanAdminController::class, 'hapusPengurus'])->name('pengurus.hapus');
        });
    });
});
