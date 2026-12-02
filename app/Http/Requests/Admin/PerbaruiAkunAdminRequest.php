<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class PerbaruiAkunAdminRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $penggunaId = $this->user()?->id;

        return [
            'nama' => ['required', 'string', 'max:120'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('pengguna', 'email')->ignore($penggunaId),
            ],
            'password_saat_ini' => ['nullable', 'string'],
            'password_baru' => [
                'nullable',
                'string',
                'min:10',
                'regex:/[A-Za-z]/',
                'regex:/[0-9]/',
                'confirmed',
            ],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $pengguna = $this->user();
            if ($pengguna === null) {
                return;
            }

            $emailBaru = strtolower(trim((string) $this->input('email')));
            $emailLama = strtolower(trim((string) $pengguna->email));
            $emailBerubah = $emailBaru !== '' && $emailBaru !== $emailLama;
            $inginGantiPassword = trim((string) $this->input('password_baru')) !== '';

            if (! $emailBerubah && ! $inginGantiPassword) {
                return;
            }

            $passwordSaatIni = (string) $this->input('password_saat_ini');
            if ($passwordSaatIni === '') {
                $validator->errors()->add(
                    'password_saat_ini',
                    'Masukkan password saat ini untuk mengonfirmasi perubahan email atau password.'
                );

                return;
            }

            if (! Hash::check($passwordSaatIni, $pengguna->password)) {
                $validator->errors()->add(
                    'password_saat_ini',
                    'Password saat ini tidak sesuai.'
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
            'nama.required' => 'Nama admin wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email sudah digunakan oleh akun lain.',
            'password_baru.min' => 'Password baru minimal 10 karakter.',
            'password_baru.regex' => 'Password baru harus memadukan huruf dan angka.',
            'password_baru.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ];
    }
}
