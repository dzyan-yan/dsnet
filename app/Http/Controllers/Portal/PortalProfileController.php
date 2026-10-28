<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PortalProfileController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::findOrFail(
            session('pelanggan_id')
        );

        return view('portal.profile', compact('pelanggan'));
    }

    public function update(Request $request)
    {
        $pelanggan = Pelanggan::findOrFail(
            session('pelanggan_id')
        );

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string', 'max:500'],
            'no_hp' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $pelanggan->update($data);

        // Update nama yang tersimpan di session
        session()->put('pelanggan_nama', $pelanggan->nama);

        return redirect()
            ->route('portal.profile')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
