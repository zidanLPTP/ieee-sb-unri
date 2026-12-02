<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Layanan terjemahan otomatis ID <-> EN menggunakan Gemini API jika tersedia,
 * atau otomatis beralih ke layanan gratis Google Translate / MyMemory.
 */
class LayananTerjemahan
{
    private const GLOSARIUM_IEEE = 'IEEE, IEEE SB UNRI, IEEE Indonesia Section, Student Branch, Branch Counselor, Director, Vice Director, Core Pillars, IEEE Xplore';

    public function terjemahkan(string $teks, string $dariBahasa = 'id', string $keBahasa = 'en'): string
    {
        if (trim($teks) === '') {
            return '';
        }

        $arah = $dariBahasa === 'en' ? 'en_ke_id' : 'id_ke_en';
        $hasil = $this->terjemahkanBatch(['teks' => $teks], $arah);

        return (string) ($hasil['teks'] ?? '');
    }

    /**
     * Menerjemahkan beberapa field sekaligus menggunakan Gemini API jika API key terisi,
     * atau fallback gratis (Google Translate GTX + MyMemory) jika kosong.
     *
     * @param  array<string, string>  $fields
     * @return array<string, string>
     */
    public function terjemahkanBatch(array $fields, string $arah = 'id_ke_en'): array
    {
        $fieldTerisi = array_filter($fields, fn ($nilai) => is_string($nilai) && trim($nilai) !== '');
        if ($fieldTerisi === []) {
            return [];
        }

        $apiKey = (string) config('services.gemini.api_key');
        if ($apiKey === '') {
            $dariKode = $arah === 'en_ke_id' ? 'en' : 'id';
            $keKode = $arah === 'en_ke_id' ? 'id' : 'en';

            return $this->terjemahkanGratisBatch($fieldTerisi, $dariKode, $keKode);
        }

        $model = (string) config('services.gemini.model', 'gemini-2.5-flash');
        $dari = $arah === 'en_ke_id' ? 'Bahasa Inggris' : 'Bahasa Indonesia';
        $ke = $arah === 'en_ke_id' ? 'Bahasa Indonesia' : 'Bahasa Inggris';

        $jsonInput = json_encode($fieldTerisi, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

        $instruksi = "Terjemahkan nilai-nilai pada objek JSON berikut dari {$dari} ke {$ke}. "
            .'Gunakan bahasa yang alami, lugas, dan profesional seperti tulisan manusia (hindari klise AI atau kata berlebihan). '
            .'Pertahankan istilah baku berikut apa adanya: '.self::GLOSARIUM_IEEE.'. '
            .'Kembalikan HANYA objek JSON valid dengan key yang persis sama tanpa markdown code fence.\n\n'
            .$jsonInput;

        $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

        $respons = Http::timeout(20)
            ->withHeaders(['x-goog-api-key' => $apiKey])
            ->post($endpoint, [
                'contents' => [
                    ['parts' => [['text' => $instruksi]]],
                ],
                'generationConfig' => [
                    'responseMimeType' => 'application/json',
                ],
            ]);

        if (! $respons->successful()) {
            throw new RuntimeException('Layanan terjemahan Gemini sedang tidak dapat diakses. Coba beberapa saat lagi.');
        }

        $teksRespon = trim((string) data_get($respons->json(), 'candidates.0.content.parts.0.text', ''));
        $teksRespon = preg_replace('/^```(?:json)?\s*|\s*```$/m', '', $teksRespon) ?? $teksRespon;

        $terjemahan = json_decode(trim($teksRespon), true);
        if (! is_array($terjemahan)) {
            throw new RuntimeException('Format respons terjemahan dari Gemini tidak valid.');
        }

        $hasil = [];
        foreach (array_keys($fieldTerisi) as $kunci) {
            if (isset($terjemahan[$kunci]) && is_string($terjemahan[$kunci])) {
                $hasil[$kunci] = trim($terjemahan[$kunci]);
            }
        }

        return $hasil;
    }

    /**
     * Terjemahan gratis tanpa API key menggunakan Google Translate GTX, lalu fallback ke MyMemory.
     *
     * @param  array<string, string>  $fieldTerisi
     * @return array<string, string>
     */
    private function terjemahkanGratisBatch(array $fieldTerisi, string $dariKode, string $keKode): array
    {
        $hasil = [];

        foreach ($fieldTerisi as $kunci => $teks) {
            $terjemahan = $this->terjemahkanViaGoogleGtx($teks, $dariKode, $keKode)
                ?? $this->terjemahkanViaMyMemory($teks, $dariKode, $keKode);

            if ($terjemahan === null) {
                throw new RuntimeException('Layanan terjemahan gratis sedang tidak dapat diakses. Coba beberapa saat lagi.');
            }

            $hasil[$kunci] = $terjemahan;
        }

        return $hasil;
    }

    private function terjemahkanViaGoogleGtx(string $teks, string $dariKode, string $keKode): ?string
    {
        $respons = Http::timeout(10)->get('https://translate.googleapis.com/translate_a/single', [
            'client' => 'gtx',
            'sl' => $dariKode,
            'tl' => $keKode,
            'dt' => 't',
            'q' => $teks,
        ]);

        if (! $respons->successful()) {
            return null;
        }

        $segmen = data_get($respons->json(), '0');
        if (! is_array($segmen)) {
            return null;
        }

        $gabung = '';
        foreach ($segmen as $bagian) {
            if (is_array($bagian) && isset($bagian[0]) && is_string($bagian[0])) {
                $gabung .= $bagian[0];
            }
        }

        $gabung = trim($gabung);

        return $gabung !== '' ? $gabung : null;
    }

    private function terjemahkanViaMyMemory(string $teks, string $dariKode, string $keKode): ?string
    {
        $respons = Http::timeout(10)->get('https://api.mymemory.translated.net/get', [
            'q' => $teks,
            'langpair' => "{$dariKode}|{$keKode}",
        ]);

        if (! $respons->successful()) {
            return null;
        }

        $hasil = trim((string) data_get($respons->json(), 'responseData.translatedText', ''));

        return $hasil !== '' ? $hasil : null;
    }
}
