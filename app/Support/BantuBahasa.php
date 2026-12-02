<?php

use Illuminate\Support\Facades\Route;

if (! function_exists('ruteBahasaLain')) {
    /**
     * Memetakan rute aktif saat ini ke padanan bahasa target (id <-> en)
     * dengan mempertahankan parameter rute seperti {slug}.
     */
    function ruteBahasaLain(?string $targetLocale = null): string
    {
        $bahasaAktif = app()->getLocale();
        $tujuan = $targetLocale ?? ($bahasaAktif === 'id' ? 'en' : 'id');
        $tujuan = in_array($tujuan, ['id', 'en'], true) ? $tujuan : 'id';

        $ruteSaatIni = Route::current();
        $namaRute = $ruteSaatIni?->getName();

        if (! is_string($namaRute) || $namaRute === '') {
            return url("/{$tujuan}");
        }

        $bagian = explode('.', $namaRute, 2);
        if (count($bagian) !== 2) {
            return url("/{$tujuan}");
        }

        $namaRuteTujuan = "{$tujuan}.{$bagian[1]}";
        if (! Route::has($namaRuteTujuan)) {
            return url("/{$tujuan}");
        }

        return route($namaRuteTujuan, $ruteSaatIni->parameters());
    }
}
