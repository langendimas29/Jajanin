<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function tampilkanLogin()
    {
        if (Auth::check()) {
            return $this->arahkanSesuaiPeran(Auth::user());
        }
        return view('auth.login');
    }

    public function tampilkanDaftar()
    {
        if (Auth::check()) {
            return $this->arahkanSesuaiPeran(Auth::user());
        }
        return view('auth.daftar');
    }

    public function prosesDaftar(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|min:3',
            'email' => 'required|email|unique:tabel_pengguna,email',
            'kata_sandi' => 'required|string|min:6|confirmed',
        ]);

        // Get Siswa role
        $peranSiswa = \App\Models\Peran::where('nama_peran', 'Siswa')->first();
        
        if (!$peranSiswa) {
            return back()->withErrors(['error' => 'Role Siswa tidak ditemukan.'])->withInput();
        }

        Pengguna::create([
            'id_peran' => $peranSiswa->id_peran,
            'nama_lengkap' => $request->nama_lengkap,
            'email' => $request->email,
            'kata_sandi' => Hash::make($request->kata_sandi),
            'saldo' => 0,
            'limit_harian' => 0,
            'terkunci' => false,
        ]);

        return redirect()->route('login')->with('sukses', 'Pendaftaran berhasil! Silakan login dengan akun Anda.');
    }

    public function prosesLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'kata_sandi' => 'required|string|min:6',
        ]);

        $pengguna = Pengguna::where('email', $request->email)->first();

        if (!$pengguna || !Hash::check($request->kata_sandi, $pengguna->kata_sandi)) {
            return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->withInput();
        }

        Auth::login($pengguna, $request->boolean('ingat_saya'));

        $request->session()->regenerate();

        return $this->arahkanSesuaiPeran($pengguna);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    private function arahkanSesuaiPeran($pengguna)
    {
        return match ($pengguna->peran->nama_peran) {
            'Admin' => redirect()->route('admin.dashboard'),
            'Petugas Kantin' => redirect()->route('petugas.dashboard'),
            'Guru' => redirect()->route('siswa.beranda'),
            'Penjual' => redirect()->route('penjual.dashboard'),
            'Siswa' => redirect()->route('siswa.beranda'),
            default => redirect()->route('login'),
        };
    }
}
