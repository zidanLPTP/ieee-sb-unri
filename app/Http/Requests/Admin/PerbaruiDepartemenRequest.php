<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Validator;

class PerbaruiDepartemenRequest extends BaseAdminRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nama_id' => ['nullable', 'string', 'max:255'],
            'nama_en' => ['nullable', 'string', 'max:255'],
            'deskripsi_id' => ['nullable', 'string', 'max:2000'],
            'deskripsi_en' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v): void {
            $this->validasiMinimalSatuBahasa($v, [
                'nama' => 'Nama Departemen',
            ]);
        });
    }
}
