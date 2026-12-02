<?php

namespace App\Http\Requests\Admin;

use App\Models\Pengurus;
use App\Rules\UrlAman;
use App\Rules\ValidasiGambarAman;
use Illuminate\Validation\Validator;

class SimpanPengurusRequest extends BaseAdminRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'periode_id' => ['required', 'integer', 'exists:periode_kepengurusan,id'],
            'departemen_id' => ['nullable', 'integer', 'exists:departemen,id'],
            'nama' => ['required', 'string', 'max:150'],
            'jabatan' => [
                'required',
                'in:counselor_1,counselor_2,director,vice_director_1,vice_director_2,vice_director_3,kepala_departemen,anggota',
            ],
            'label_jabatan_id' => ['nullable', 'string', 'max:255'],
            'label_jabatan_en' => ['nullable', 'string', 'max:255'],
            'linkedin_url' => ['nullable', 'max:255', new UrlAman('linkedin.com')],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'foto' => ['nullable', new ValidasiGambarAman()],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v): void {
            if ($v->errors()->isNotEmpty()) {
                return;
            }

            $pengurus = $this->route('pengurus');
            $abaikanId = $pengurus instanceof Pengurus ? $pengurus->id : null;

            $jabatan = (string) $this->input('jabatan');
            $periodeId = (int) $this->input('periode_id');
            $departemenId = $this->filled('departemen_id') ? (int) $this->input('departemen_id') : null;

            $jabatanTunggal = [
                'counselor_1',
                'counselor_2',
                'director',
                'vice_director_1',
                'vice_director_2',
                'vice_director_3',
            ];

            if (in_array($jabatan, $jabatanTunggal, true)) {
                $sudahAda = Pengurus::query()
                    ->where('periode_id', $periodeId)
                    ->where('jabatan', $jabatan)
                    ->when($abaikanId !== null, fn ($q) => $q->where('id', '!=', $abaikanId))
                    ->exists();

                if ($sudahAda) {
                    $v->errors()->add(
                        'jabatan',
                        'Jabatan pimpinan ini sudah terisi pada periode terpilih (maksimal 1 orang per periode).'
                    );
                }

                return;
            }

            if (in_array($jabatan, ['kepala_departemen', 'anggota'], true) && $departemenId === null) {
                $v->errors()->add(
                    'departemen_id',
                    'Departemen wajib dipilih untuk jabatan Kepala Departemen atau Anggota.'
                );

                return;
            }

            if ($jabatan === 'kepala_departemen') {
                $sudahAda = Pengurus::query()
                    ->where('periode_id', $periodeId)
                    ->where('jabatan', 'kepala_departemen')
                    ->where('departemen_id', $departemenId)
                    ->when($abaikanId !== null, fn ($q) => $q->where('id', '!=', $abaikanId))
                    ->exists();

                if ($sudahAda) {
                    $v->errors()->add(
                        'jabatan',
                        'Kepala Departemen untuk departemen dan periode ini sudah terisi (maksimal 1 orang).'
                    );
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
            'periode_id.exists' => 'Periode kepengurusan tidak ditemukan.',
            'departemen_id.exists' => 'Departemen yang dipilih tidak ditemukan.',
            'nama.required' => 'Nama lengkap pengurus wajib diisi.',
            'nama.max' => 'Nama lengkap pengurus maksimal 150 karakter.',
            'jabatan.required' => 'Jabatan pengurus wajib dipilih.',
            'jabatan.in' => 'Jabatan pengurus yang dipilih tidak valid.',
            'urutan.integer' => 'Urutan tampil harus berupa angka bulat.',
            'urutan.min' => 'Urutan tampil minimal bernilai 0.',
            'urutan.max' => 'Urutan tampil maksimal bernilai 9999.',
        ];
    }
}
