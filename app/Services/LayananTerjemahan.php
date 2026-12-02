<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Kerangka layanan terjemahan otomatis ID <-> EN menggunakan Gemini API
 * dengan menjaga istilah baku organisasi IEEE.
 */
class LayananTerjemahan
{
    private const GLOSARIUM_IEEE = 'Student Branch, Branch Counselor, Director, Vice Director, Core Pillars, IEEE SB UNRI';

    public function terjemahkan(string $teks, string $dariBahasa = 'id', string $keBahasa = 'en'): string
    {
        if (trim($teks) === '') {
            return '';
        }

        $apiKey = (string) config('services.gemini.api_key');
        if ($apiKey === '') {
            throw new RuntimeException('GEMINI_API_KEY belum diatur pada konfigurasi lingkungan.');
        }

        $model = (string) config('services.gemini.model', 'gemini-2.5-flash');
        $labelSumber = $dariBahasa === 'en' ? 'Bahasa Inggris' : 'Bahasa Indonesia';
        $labelTujuan = $keBahasa === 'en' ? 'Bahasa Inggris' : 'Bahasa Indonesia';

        $instruksi = "Terjemahkan teks berikut dari {$labelSumber} ke {$labelTujuan} secara alami, lugas, dan profesional tanpa klise AI. "
            .'Pertahankan istilah baku berikut apa adanya: '.self::GLOSARIUM_IEEE.'. '
            ."Kembalikan hanya hasil terjemahannya saja.\n\n{$teks}";

        $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

        $respons = Http::timeout(15)
            ->withHeaders(['x-goog-api-key' => $apiKey])
            ->post($endpoint, [
                'contents' => [
                    ['parts' => [['text' => $instruksi]]],
                ],
            ]);

        if (! $respons->successful()) {
            throw new RuntimeException('Gagal menghubungi layanan terjemahan Gemini.');
        }

        return trim((string) data_get($respons->json(), 'candidates.0.content.parts.0.text', ''));
    }
}
