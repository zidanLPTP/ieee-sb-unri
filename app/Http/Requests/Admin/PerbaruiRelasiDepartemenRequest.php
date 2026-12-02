<?php

namespace App\Http\Requests\Admin;

use App\Models\Departemen;
use Illuminate\Validation\Validator;

class PerbaruiRelasiDepartemenRequest extends BaseAdminRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'periode_id' => ['required', 'integer', 'exists:periode_kepengurusan,id'],
            'relasi' => ['required', 'array', 'min:1'],
            'relasi.*' => ['required', 'in:vice_director_1,vice_director_2,vice_director_3'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v): void {
            $relasi = $this->input('relasi');
            if (! is_array($relasi)) {
                return;
            }

            $idValid = Departemen::query()
                ->whereIn('id', array_keys($relasi))
                ->pluck('id')
                ->all();

            foreach (array_keys($relasi) as $deptId) {
                if (! in_array((int) $deptId, $idValid, true)) {
                    $v->errors()->add(
                        'relasi',
                        'Terdapat ID departemen yang tidak ditemukan pada basis data.'
                    );
                    break;
                }
            }
        });
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'periode_id.required' => 'Periode kepengurusan wajib dipilih.',
            'periode_id.exists' => 'Periode kepengurusan yang dipilih tidak valid.',
            'relasi.required' => 'Data relasi departemen wajib dikirim.',
            'relasi.*.in' => 'Koordinator harus Vice Director I, II, atau III.',
        ];
    }
}
