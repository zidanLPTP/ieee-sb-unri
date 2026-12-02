<?php

use App\Http\Controllers\HalamanPublikController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/id', 302));

Route::prefix('id')
    ->name('id.')
    ->middleware(['atur.bahasa:id', 'cache.publik'])
    ->group(function () {
        Route::get('/', [HalamanPublikController::class, 'beranda'])->name('beranda');
        Route::get('/tentang', [HalamanPublikController::class, 'tentang'])->name('tentang');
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
        Route::get('/events', [HalamanPublikController::class, 'acaraIndeks'])->name('acara.indeks');
        Route::get('/events/{slug}', [HalamanPublikController::class, 'acaraDetail'])->name('acara.detail');
        Route::get('/news', [HalamanPublikController::class, 'beritaIndeks'])->name('berita.indeks');
        Route::get('/news/{slug}', [HalamanPublikController::class, 'beritaDetail'])->name('berita.detail');
        Route::get('/gallery', [HalamanPublikController::class, 'galeri'])->name('galeri');
        Route::get('/registration', [HalamanPublikController::class, 'pendaftaran'])->name('pendaftaran');
    });
