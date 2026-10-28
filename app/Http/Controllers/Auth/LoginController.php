<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $admin = Admin::where('username', $credentials['username'])->first();

        if (!$admin) {
            return back()
                ->withErrors([
                    'username' => 'Username atau password salah.',
                ])
                ->onlyInput('username');
        }

        $passwordValid = false;

        /*
         * 1. Password bcrypt Laravel
         */
        if (
            str_starts_with($admin->password, '$2y$') ||
            str_starts_with($admin->password, '$argon2')
        ) {
            $passwordValid = Hash::check(
                $credentials['password'],
                $admin->password
            );
        }

        /*
         * 2. Password MD5 legacy
         */ elseif (
            preg_match('/^[a-f0-9]{32}$/i', $admin->password)
        ) {
            $passwordValid = hash_equals(
                strtolower($admin->password),
                md5($credentials['password'])
            );
        }

        /*
         * 3. Password legacy plain text
         *
         * Hanya untuk migrasi data lama.
         */ else {
            $passwordValid = hash_equals(
                (string) $admin->password,
                $credentials['password']
            );
        }

        if (!$passwordValid) {
            return back()
                ->withErrors([
                    'username' => 'Username atau password salah.',
                ])
                ->onlyInput('username');
        }

        /*
         * Login berhasil.
         */
        Auth::login($admin);

        /*
         * Regenerate session untuk mencegah
         * session fixation.
         */
        $request->session()->regenerate();

        /*
         * Upgrade password legacy menjadi bcrypt.
         */
        if (
            !str_starts_with($admin->password, '$2y$') &&
            !str_starts_with($admin->password, '$argon2')
        ) {
            $admin->password = Hash::make($credentials['password']);
            $admin->save();
        }

        return redirect()->intended(
            route('dashboard')
        );
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
