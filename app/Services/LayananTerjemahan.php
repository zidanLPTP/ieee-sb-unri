<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Layanan terjemahan otomatis ID <-> EN menggunakan Gemini API
 * dengan gaya bahasa alami dan menjaga istilah baku IEEE.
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
     * Menerjemahkan beberapa field sekaligus dalam 1 panggilan API Gemini (hemat kuota Free Tier).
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
            throw new RuntimeException('GEMINI_API_KEY belum diisi pada berkas .env. Silakan isi kunci API terlebih dahulu.');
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
}
