<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Validator;

class SimpanPeriodeRequest extends BaseAdminRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nama_periode' => [
                'required',
                'string',
                'max:20',
                'regex:/^\d{4}\/\d{4}$/',
                'unique:periode_kepengurusan,nama_periode',
            ],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v): void {
            $nama = trim((string) $this->input('nama_periode'));
            if (! preg_match('/^(\d{4})\/(\d{4})$/', $nama, $cocok)) {
                return;
            }

            $tahunAwal = (int) $cocok[1];
            $tahunAkhir = (int) $cocok[2];

            if ($tahunAkhir <= $tahunAwal) {
                $v->errors()->add(
                    'nama_periode',
                    'Tahun akhir periode harus lebih besar dari tahun awal (contoh: 2026/2027).'
                );
            }
        });
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_periode.required' => 'Nama periode kepengurusan wajib diisi.',
            'nama_periode.regex' => 'Format periode harus YYYY/YYYY (contoh: 2026/2027).',
            'nama_periode.unique' => 'Periode kepengurusan tersebut sudah terdaftar.',
            'urutan.integer' => 'Urutan periode harus berupa angka bulat.',
        ];
    }
}
