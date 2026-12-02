<?php

namespace App\Http\Requests\Admin;

use App\Rules\ValidasiGambarAman;
use Illuminate\Validation\Validator;

class SimpanBeritaRequest extends BaseAdminRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'judul_id' => ['nullable', 'string', 'max:200'],
            'judul_en' => ['nullable', 'string', 'max:200'],
            'ringkasan_id' => ['nullable', 'string', 'max:1000'],
            'ringkasan_en' => ['nullable', 'string', 'max:1000'],
            'isi_id' => ['nullable', 'string', 'max:20000'],
            'isi_en' => ['nullable', 'string', 'max:20000'],
            'penulis' => ['required', 'string', 'max:120'],
            'diterbitkan_pada' => ['nullable', 'date'],
            'status' => ['required', 'in:draf,terbit'],
            'gambar' => ['nullable', new ValidasiGambarAman()],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v): void {
            $this->validasiMinimalSatuBahasa($v, [
                'judul' => 'Judul Berita',
                'isi' => 'Isi Berita',
            ]);
        });
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'penulis.required' => 'Nama penulis berita wajib diisi.',
            'penulis.max' => 'Nama penulis maksimal 120 karakter.',
            'diterbitkan_pada.date' => 'Format tanggal terbit berita tidak valid.',
            'status.required' => 'Status publikasi berita wajib dipilih.',
            'status.in' => 'Status publikasi harus draf atau terbit.',
        ];
    }
}
