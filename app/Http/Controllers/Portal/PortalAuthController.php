<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PortalAuthController extends Controller
{
    /**
     * Halaman login pelanggan.
     */
    public function showLogin()
    {
        // Jika sudah login, langsung ke dashboard
        if (session()->has('pelanggan_id')) {
            return redirect()->route('portal.dashboard');
        }

        return view('portal.login');
    }

    /**
     * Proses login pelanggan.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'no_pelanggan' => [
                'required',
                'string',
            ],
            'password' => [
                'required',
                'string',
            ],
        ], [
            'no_pelanggan.required' => 'Nomor pelanggan wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $pelanggan = Pelanggan::where(
            'no_pelanggan',
            $credentials['no_pelanggan']
        )->first();

        /*
         * Pelanggan tidak ditemukan
         * atau password tidak cocok.
         */
        if (
            !$pelanggan ||
            !Hash::check($credentials['password'], $pelanggan->password)
        ) {
            return back()
                ->withInput($request->only('no_pelanggan'))
                ->with('error', 'Nomor pelanggan atau password salah.');
        }

        /*
         * Cek status pelanggan.
         */
        if ($pelanggan->status !== 'aktif') {
            return back()
                ->withInput($request->only('no_pelanggan'))
                ->with('error', 'Akun pelanggan tidak aktif.');
        }

        /*
         * Regenerasi session untuk keamanan.
         */
        $request->session()->regenerate();

        /*
         * Simpan identitas pelanggan di session.
         */
        $request->session()->put('pelanggan_id', $pelanggan->id);

        /*
         * Simpan beberapa data dasar untuk kebutuhan portal.
         */
        $request->session()->put('pelanggan_no', $pelanggan->no_pelanggan);
        $request->session()->put('pelanggan_nama', $pelanggan->nama);

        return redirect()
            ->intended(route('portal.dashboard'));
    }

    /**
     * Logout pelanggan.
     */
    public function logout(Request $request)
    {
        $request->session()->forget([
            'pelanggan_id',
            'pelanggan_no',
            'pelanggan_nama',
        ]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('portal.login')
            ->with('success', 'Anda berhasil logout.');
    }
}
