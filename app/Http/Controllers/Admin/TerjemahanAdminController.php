<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TerjemahanRequest;
use App\Services\LayananTerjemahan;
use Illuminate\Http\JsonResponse;
use Throwable;

class TerjemahanAdminController extends Controller
{
    public function terjemahkan(TerjemahanRequest $request, LayananTerjemahan $layanan): JsonResponse
    {
        $data = $request->validated();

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
