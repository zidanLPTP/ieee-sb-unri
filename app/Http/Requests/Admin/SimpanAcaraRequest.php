<?php

namespace App\Http\Requests\Admin;

use App\Rules\UrlAman;
use App\Rules\ValidasiGambarAman;
use Illuminate\Validation\Validator;

class SimpanAcaraRequest extends BaseAdminRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'judul_id' => ['nullable', 'string', 'max:200'],
            'judul_en' => ['nullable', 'string', 'max:200'],
            'kategori' => ['required', 'in:Workshop,Seminar,Webinar,Competition,Tech Talk,Lainnya'],
            'deskripsi_id' => ['nullable', 'string', 'max:20000'],
            'deskripsi_en' => ['nullable', 'string', 'max:20000'],
            'waktu_mulai' => ['required', 'date'],
            'waktu_selesai' => ['nullable', 'date', 'after_or_equal:waktu_mulai'],
            'tipe_lokasi' => ['required', 'in:offline,online,hybrid'],
            'lokasi_detail' => ['required', 'string', 'max:255'],
            'tautan_pendaftaran' => ['nullable', 'max:255', new UrlAman()],
            'status' => ['required', 'in:draf,terbit'],
            'poster' => ['nullable', new ValidasiGambarAman()],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v): void {
            $this->validasiMinimalSatuBahasa($v, [
                'judul' => 'Judul Acara',
            ]);
        });
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kategori.required' => 'Kategori acara wajib dipilih.',
            'kategori.in' => 'Kategori acara yang dipilih tidak valid.',
            'waktu_mulai.required' => 'Waktu mulai acara wajib diisi.',
            'waktu_mulai.date' => 'Format tanggal waktu mulai acara tidak valid.',
            'waktu_selesai.date' => 'Format tanggal waktu selesai acara tidak valid.',
            'waktu_selesai.after_or_equal' => 'Waktu selesai acara tidak boleh lebih awal dari waktu mulai.',
            'tipe_lokasi.required' => 'Format lokasi acara wajib dipilih.',
            'tipe_lokasi.in' => 'Format lokasi acara harus offline, online, atau hybrid.',
            'lokasi_detail.required' => 'Detail lokasi atau tautan pertemuan wajib diisi.',
            'lokasi_detail.max' => 'Detail lokasi maksimal 255 karakter.',
            'status.required' => 'Status publikasi acara wajib dipilih.',
            'status.in' => 'Status publikasi harus draf atau terbit.',
        ];
    }
}
