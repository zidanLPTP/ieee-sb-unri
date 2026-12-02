<?php

namespace App\Traits;

/**
 * Trait untuk mekanisme Smart Fallback konten bilingual (ID <-> EN).
 * Jika kolom bahasa aktif kosong, otomatis fallback ke bahasa lainnya.
 */
trait Bilingual
{
    public function teksBilingual(string $kolom, ?string $locale = null): ?string
    {
        $bahasaAktif = $locale ?? app()->getLocale();
        $bahasaAktif = in_array($bahasaAktif, ['id', 'en'], true) ? $bahasaAktif : 'id';
        $bahasaCadangan = $bahasaAktif === 'id' ? 'en' : 'id';

        $nilaiUtama = $this->getAttribute("{$kolom}_{$bahasaAktif}");
        if (is_string($nilaiUtama) && trim($nilaiUtama) !== '') {
            return $nilaiUtama;
        }

        $nilaiCadangan = $this->getAttribute("{$kolom}_{$bahasaCadangan}");
        if (is_string($nilaiCadangan) && trim($nilaiCadangan) !== '') {
            return $nilaiCadangan;
        }

        return null;
    }
}
