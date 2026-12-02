<?php

namespace App\Http\Requests\Admin;

use App\Rules\ValidasiGambarAman;
use Illuminate\Validation\Validator;

class SimpanGaleriRequest extends BaseAdminRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $gambarRules = $this->isMethod('POST')
            ? ['required', new ValidasiGambarAman()]
            : ['nullable', new ValidasiGambarAman()];

        return [
            'judul_id' => ['nullable', 'string', 'max:180'],
            'judul_en' => ['nullable', 'string', 'max:180'],
            'keterangan_id' => ['nullable', 'string', 'max:1000'],
            'keterangan_en' => ['nullable', 'string', 'max:1000'],
            'nama_album' => ['required', 'string', 'in:acara,organisasi,komunitas,dokumentasi,momen-acak'],
            'tanggal_kegiatan' => ['required', 'date'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'gambar' => $gambarRules,
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v): void {
            $this->validasiMinimalSatuBahasa($v, [
                'judul' => 'Judul Foto',
            ]);
        });
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_album.required' => 'Kategori album galeri wajib dipilih.',
            'nama_album.in' => 'Kategori album galeri harus salah satu dari Acara, Organisasi, Komunitas, Dokumentasi, atau Momen Acak.',
            'tanggal_kegiatan.required' => 'Tanggal kegiatan wajib diisi.',
            'tanggal_kegiatan.date' => 'Format tanggal kegiatan tidak valid.',
            'urutan.integer' => 'Urutan tampil harus berupa angka bulat.',
            'urutan.min' => 'Urutan tampil minimal bernilai 0.',
            'urutan.max' => 'Urutan tampil maksimal bernilai 9999.',
            'gambar.required' => 'Berkas gambar wajib diunggah saat menambahkan foto galeri baru.',
        ];
    }
}
