<?php

namespace App\Http\Requests\Admin;

use App\Rules\UrlAman;
use App\Rules\ValidasiGambarAman;
use Illuminate\Validation\Validator;

class SimpanInstagramRequest extends BaseAdminRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'tautan_post' => ['required', 'max:255', new UrlAman('instagram.com')],
            'caption_id' => ['nullable', 'string', 'max:1000'],
            'caption_en' => ['nullable', 'string', 'max:1000'],
            'tanggal_posting' => ['required', 'date'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_aktif' => ['nullable', 'boolean'],
            'gambar' => ['nullable', new ValidasiGambarAman()],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v): void {
            $this->validasiMinimalSatuBahasa($v, [
                'caption' => 'Caption Postingan',
            ]);
        });
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tautan_post.required' => 'Tautan postingan Instagram wajib diisi.',
            'caption_id.max' => 'Caption Bahasa Indonesia maksimal 1000 karakter.',
            'caption_en.max' => 'Caption Bahasa Inggris maksimal 1000 karakter.',
            'tanggal_posting.required' => 'Tanggal posting wajib diisi.',
            'tanggal_posting.date' => 'Format tanggal posting tidak valid.',
            'urutan.integer' => 'Urutan tampil harus berupa angka bulat.',
            'urutan.min' => 'Urutan tampil minimal bernilai 0.',
            'urutan.max' => 'Urutan tampil maksimal bernilai 9999.',
            'is_aktif.boolean' => 'Status aktif postingan tidak valid.',
        ];
    }
}
