<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    // -----------------------------------------------------------------------
    // LOGIN
    // -----------------------------------------------------------------------

    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole();
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string', 'max:25'],
            'password' => ['required', 'string'],
        ]);

        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return $this->redirectByRole();
        }

        return back()
            ->withInput($request->only('username'))
            ->with('error', 'Username atau password salah.');
    }

    // -----------------------------------------------------------------------
    // REGISTER (hanya untuk masyarakat)
    // -----------------------------------------------------------------------

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectByRole();
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nik'       => ['required', 'digits:16', 'unique:users,nik'],
            'nama'      => ['required', 'string', 'max:35'],
            'username'  => ['required', 'string', 'max:25', 'unique:users,username', 'alpha_dash'],
            'password'  => ['required', 'confirmed', Password::min(6)],
            'telp'      => ['required', 'digits_between:8,13'],
        ], [
            'nik.digits'        => 'NIK harus terdiri dari 16 digit angka.',
            'nik.unique'        => 'NIK sudah terdaftar.',
            'username.unique'   => 'Username sudah digunakan.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'telp.digits_between' => 'Nomor telepon harus terdiri dari 8-13 digit angka.',
        ]);

        User::create([
            'nik'      => $request->nik,
            'nama'     => $request->nama,
            'username' => strtolower($request->username),
            'password' => $request->password, // di-hash otomatis oleh model cast
            'telp'     => $request->telp,
            'role'     => 'masyarakat',
        ]);

        return redirect()->route('login')->with('success', 'Akun berhasil dibuat! Silakan login.');
    }

    // -----------------------------------------------------------------------
    // LOGOUT
    // -----------------------------------------------------------------------

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Anda telah keluar.');
    }

    // -----------------------------------------------------------------------
    // HELPER
    // -----------------------------------------------------------------------

    private function redirectByRole()
    {
        return match (Auth::user()->role) {
            'petugas'     => redirect()->route('petugas.dashboard'),
            default       => redirect()->route('masyarakat.dashboard'),
        };
    }
}
