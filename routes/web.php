<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/id', 302));

Route::prefix('id')
    ->name('id.')
    ->middleware(['atur.bahasa:id', 'cache.publik'])
    ->group(function () {
        Route::get('/', fn () => response('IEEE SB UNRI — Beranda (ID)', 200))->name('beranda');
        Route::get('/tentang', fn () => response('IEEE SB UNRI — Tentang Kami', 200))->name('tentang');
        Route::get('/acara', fn () => response('IEEE SB UNRI — Daftar Acara', 200))->name('acara.indeks');
        Route::get('/acara/{slug}', fn (string $slug) => response("IEEE SB UNRI — Detail Acara: {$slug}", 200))->name('acara.detail');
        Route::get('/berita', fn () => response('IEEE SB UNRI — Berita', 200))->name('berita.indeks');
        Route::get('/berita/{slug}', fn (string $slug) => response("IEEE SB UNRI — Detail Berita: {$slug}", 200))->name('berita.detail');
        Route::get('/galeri', fn () => response('IEEE SB UNRI — Galeri', 200))->name('galeri');
        Route::get('/pendaftaran', fn () => response('IEEE SB UNRI — Pendaftaran', 200))->name('pendaftaran');
    });

Route::prefix('en')
    ->name('en.')
    ->middleware(['atur.bahasa:en', 'cache.publik'])
    ->group(function () {
        Route::get('/', fn () => response('IEEE SB UNRI — Home (EN)', 200))->name('beranda');
        Route::get('/about', fn () => response('IEEE SB UNRI — About Us', 200))->name('tentang');
        Route::get('/events', fn () => response('IEEE SB UNRI — Events', 200))->name('acara.indeks');
        Route::get('/events/{slug}', fn (string $slug) => response("IEEE SB UNRI — Event Detail: {$slug}", 200))->name('acara.detail');
        Route::get('/news', fn () => response('IEEE SB UNRI — News', 200))->name('berita.indeks');
        Route::get('/news/{slug}', fn (string $slug) => response("IEEE SB UNRI — News Detail: {$slug}", 200))->name('berita.detail');
        Route::get('/gallery', fn () => response('IEEE SB UNRI — Gallery', 200))->name('galeri');
        Route::get('/registration', fn () => response('IEEE SB UNRI — Registration', 200))->name('pendaftaran');
    });
