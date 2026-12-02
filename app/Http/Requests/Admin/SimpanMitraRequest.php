<?php

namespace App\Http\Requests\Admin;

use App\Rules\UrlAman;
use App\Rules\ValidasiGambarAman;

class SimpanMitraRequest extends BaseAdminRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:150'],
            'tautan_website' => ['nullable', 'max:255', new UrlAman()],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_aktif' => ['nullable', 'boolean'],
            'logo' => ['nullable', new ValidasiGambarAman()],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama mitra atau instansi wajib diisi.',
            'nama.max' => 'Nama mitra maksimal 150 karakter.',
            'urutan.integer' => 'Urutan tampil harus berupa angka bulat.',
            'urutan.min' => 'Urutan tampil minimal bernilai 0.',
            'urutan.max' => 'Urutan tampil maksimal bernilai 9999.',
            'is_aktif.boolean' => 'Status aktif mitra tidak valid.',
        ];
    }
}
