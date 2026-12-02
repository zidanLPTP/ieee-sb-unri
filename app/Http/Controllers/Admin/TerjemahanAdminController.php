<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\LayananTerjemahan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class TerjemahanAdminController extends Controller
{
    public function terjemahkan(Request $request, LayananTerjemahan $layanan): JsonResponse
    {
        $data = $request->validate([
            'arah' => ['required', 'in:id_ke_en,en_ke_id'],
            'fields' => ['required', 'array', 'min:1'],
            'fields.*' => ['nullable', 'string', 'max:20000'],
        ]);

        $fields = array_filter($data['fields'], fn ($nilai) => is_string($nilai) && trim($nilai) !== '');
        if ($fields === []) {
            return response()->json([
                'pesan' => 'Isi minimal satu kolom teks sumber terlebih dahulu sebelum menerjemahkan.',
            ], 422);
        }

        try {
            $hasil = $layanan->terjemahkanBatch($fields, $data['arah']);

            return response()->json([
                'hasil' => $hasil,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'pesan' => $e->getMessage(),
            ], 422);
        }
    }
}
