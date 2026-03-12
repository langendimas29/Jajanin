<?php

namespace App\Http\Middleware;

use App\Models\PengaturanSistem;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekKunciSistem
{
    public function handle(Request $request, Closure $next): Response
    {
        $pengguna = $request->user();

        if (!$pengguna) {
            return redirect()->route('login');
        }

        // Guru bypass kunci
        if ($pengguna->apakahGuru()) {
            return $next($request);
        }

        // Admin, Petugas, Penjual bypass kunci
        if ($pengguna->apakahAdmin() || $pengguna->apakahPetugas() || $pengguna->apakahPenjual()) {
            return $next($request);
        }

        // Cek kunci global
        $kunciGlobal = PengaturanSistem::where('nama_pengaturan', 'status_kunci_global')->first();

        if ($kunciGlobal && $kunciGlobal->nilai_pengaturan === '1') {
            // Global lock aktif - blokir SEMUA siswa kecuali di-unlock secara spesifik
            $unlockSpesifik = PengaturanSistem::where('nama_pengaturan', 'unlock_pengguna_' . $pengguna->id_pengguna)->first();
            if (!$unlockSpesifik || $unlockSpesifik->nilai_pengaturan !== '1') {
                return response()->view('terkunci', [], 423);
            }
        }

        // Cek kunci individual
        if ($pengguna->terkunci) {
            return response()->view('terkunci', [], 423);
        }

        return $next($request);
    }
}
