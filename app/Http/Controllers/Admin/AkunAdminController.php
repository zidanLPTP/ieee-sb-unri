<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PerbaruiAkunAdminRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AkunAdminController extends Controller
{
    public function edit(Request $request): View
    {
        return view('admin.akun.edit', [
            'pengguna' => $request->user(),
        ]);
    }

    public function update(PerbaruiAkunAdminRequest $request): RedirectResponse
    {
        $pengguna = $request->user();
        $data = $request->validated();

        $pembaruan = [
            'nama' => trim((string) $data['nama']),
            'email' => strtolower(trim((string) $data['email'])),
        ];

        $gantiPassword = ! empty($data['password_baru']);
        if ($gantiPassword) {
            $pembaruan['password'] = Hash::make((string) $data['password_baru']);
        }

        $pengguna->update($pembaruan);

        if ($gantiPassword) {
            $request->session()->regenerate();
        }

        return redirect()
            ->route('admin.akun.edit')
            ->with('sukses', $gantiPassword
                ? 'Profil dan password admin berhasil diperbarui.'
                : 'Profil akun admin berhasil diperbarui.');
    }
}
