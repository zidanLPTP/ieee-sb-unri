<?php

namespace App\Http\Requests\Admin;

class TerjemahanRequest extends BaseAdminRequest
{
    protected function prepareForValidation(): void
    {
        if ($this->has('teks') && ! $this->has('fields')) {
            $this->merge([
                'fields' => $this->input('teks'),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'arah' => ['required', 'in:id_ke_en,en_ke_id'],
            'fields' => ['required', 'array', 'min:1', 'max:10'],
            'fields.*' => ['nullable', 'string', 'max:10000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'arah.required' => 'Arah terjemahan wajib dipilih.',
            'arah.in' => 'Arah terjemahan harus id_ke_en atau en_ke_id.',
            'fields.required' => 'Daftar teks sumber terjemahan wajib diisi.',
            'fields.max' => 'Maksimal 10 kolom teks yang dapat diterjemahkan sekaligus.',
            'fields.*.max' => 'Panjang teks setiap kolom maksimal 10.000 karakter.',
        ];
    }
}
