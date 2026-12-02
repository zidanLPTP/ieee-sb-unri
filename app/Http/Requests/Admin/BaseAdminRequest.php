<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

abstract class BaseAdminRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Memastikan minimal salah satu bahasa (ID atau EN) terisi untuk daftar kolom bilingual.
     *
     * @param  array<string, string>  $kolomDenganLabel
     */
    protected function validasiMinimalSatuBahasa(Validator $validator, array $kolomDenganLabel): void
    {
        foreach ($kolomDenganLabel as $kolom => $label) {
            $id = trim((string) $this->input("{$kolom}_id"));
            $en = trim((string) $this->input("{$kolom}_en"));

            if ($id === '' && $en === '') {
                $validator->errors()->add(
                    "{$kolom}_id",
                    "Minimal salah satu kolom {$label} (Bahasa Indonesia atau Inggris) wajib diisi."
                );
            }
        }
    }
}
