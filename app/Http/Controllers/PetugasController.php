<?php

namespace App\Http\Controllers;

use App\Models\PengaturanSistem;
use App\Models\Pengguna;
use App\Models\RiwayatSaldo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\PenarikanSaldo;
use App\Models\PermohonanTopup;

class PetugasController extends Controller
{
    // ... existing ...

    public function halamanPenarikan()
    {
        $penarikan = PenarikanSaldo::with('kantin.pengguna')
            ->orderByRaw("FIELD(status, 'Pending', 'Disetujui', 'Ditolak')")
            ->orderBy('tanggal_pengajuan', 'desc')
            ->paginate(15);
            
        return view('petugas.penarikan', compact('penarikan'));
    }

    public function setujuiPenarikan(Request $request, $id)
    {
        $penarikan = PenarikanSaldo::with('kantin.pengguna')->findOrFail($id);

        if ($penarikan->status !== 'Pending') {
            return back()->with('error', 'Status penarikan tidak valid.');
        }

        $kantin = $penarikan->kantin;
        $pengguna = $kantin->pengguna;

        // Validasi saldo cukup
        if ($pengguna->saldo < $penarikan->jumlah_penarikan) {
            return back()->with('error', 'Saldo penjual tidak mencukupi untuk penarikan ini.');
        }

        DB::transaction(function () use ($penarikan, $kantin, $pengguna) {
            // Kurangi saldo pengguna (Gross)
            $pengguna->decrement('saldo', $penarikan->jumlah_penarikan);

            // Kurangi tagihan margin (Bayar hutang)
            $kantin->decrement('tagihan_margin', $penarikan->biaya_layanan);

            // Update status penarikan
            $penarikan->update([
                'status' => 'Disetujui',
                'tanggal_disetujui' => now(),
            ]);

            // Catat Riwayat
            RiwayatSaldo::create([
                'id_pengguna' => $pengguna->id_pengguna,
                'jenis_transaksi' => 'Pembayaran', // Out
                'nominal' => -$penarikan->jumlah_penarikan, // Negatif untuk keluar? Atau handling view?
                // Biasanya riwayat saldo disimpan positif, jenis transaksi menentukan +/-
                // Tapi logika di SiswaController checkout: decrement saldo, create riwayat nominal positif jenis Pembayaran.
                // Jadi Pembayaran = Keluar.
                // Topup = Masuk.
                // Penjualan (Tadi saya buat) = Pembayaran? No.
                // SiswaController checkout: decrement saldo, jenis 'Pembayaran'.
                // Saya mau 'Penarikan' = 'Pembayaran' (Keluar)?
                // Atau tambah enum baru? Enum: Topup, Pembayaran.
                // Saya harus cek Enum di database.
                // Enum('Topup', 'Pembayaran').
                // Jadi 'Pembayaran' berarti uang keluar.
                'nominal' => $penarikan->jumlah_penarikan,
                'waktu' => now(),
                'keterangan' => 'Penarikan Saldo (Biaya Layanan: Rp ' . number_format($penarikan->biaya_layanan, 0, ',', '.') . ')',
            ]);
        });

        return back()->with('sukses', 'Penarikan saldo disetujui.');
    }

    public function tolakPenarikan(Request $request, $id)
    {
        $penarikan = PenarikanSaldo::findOrFail($id);
        if ($penarikan->status !== 'Pending') {
            return back()->with('error', 'Status penarikan tidak valid.');
        }

        $penarikan->update(['status' => 'Ditolak']);
        
        return back()->with('sukses', 'Penarikan saldo ditolak.');
    }

    public function dashboard()
    {
        $kunciGlobal = PengaturanSistem::where('nama_pengaturan', 'status_kunci_global')->first();
        $statusKunci = $kunciGlobal ? $kunciGlobal->nilai_pengaturan === '1' : false;

        $daftarKelas = Pengguna::whereHas('peran', fn($q) => $q->where('nama_peran', 'Siswa'))
            ->whereNotNull('kelas')
            ->distinct()
            ->pluck('kelas');

        $daftarJurusan = Pengguna::whereHas('peran', fn($q) => $q->where('nama_peran', 'Siswa'))
            ->whereNotNull('jurusan')
            ->distinct()
            ->pluck('jurusan');

        return view('petugas.dashboard', compact('statusKunci', 'daftarKelas', 'daftarJurusan'));
    }

    public function cariSiswa(Request $request)
    {
        $request->validate(['pencarian' => 'required|string|min:2']);

        $pengguna = Pengguna::whereHas('peran', fn($q) => $q->whereNotIn('nama_peran', ['Admin']))
            ->where(function ($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->pencarian . '%')
                  ->orWhere('email', 'like', '%' . $request->pencarian . '%');
            })
            ->get();

        return response()->json($pengguna);
    }

    public function topupSaldo(Request $request)
    {
        $request->validate([
            'id_pengguna' => 'required|exists:tabel_pengguna,id_pengguna',
            'nominal' => 'required|integer|min:1000',
        ]);

        DB::transaction(function () use ($request) {
            $pengguna = Pengguna::findOrFail($request->id_pengguna);
            $pengguna->increment('saldo', $request->nominal);

            RiwayatSaldo::create([
                'id_pengguna' => $request->id_pengguna,
                'jenis_transaksi' => 'Topup',
                'nominal' => $request->nominal,
                'waktu' => now(),
                'keterangan' => 'Top-up saldo oleh petugas',
            ]);
        });

        return back()->with('sukses', 'Top-up saldo berhasil.');
    }

    public function toggleKunciGlobal(Request $request)
    {
        $kunci = PengaturanSistem::firstOrCreate(
            ['nama_pengaturan' => 'status_kunci_global'],
            ['nilai_pengaturan' => '0']
        );

        $kunci->update([
            'nilai_pengaturan' => $kunci->nilai_pengaturan === '1' ? '0' : '1',
        ]);

        return back()->with('sukses', 'Status kunci global berhasil diubah.');
    }

    public function unlockSiswa(Request $request)
    {
        $request->validate([
            'kelas' => 'nullable|string',
            'jurusan' => 'nullable|string',
        ]);

        $query = Pengguna::whereHas('peran', fn($q) => $q->where('nama_peran', 'Siswa'));

        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }
        if ($request->filled('jurusan')) {
            $query->where('jurusan', $request->jurusan);
        }

        $siswaIds = $query->pluck('id_pengguna');

        foreach ($siswaIds as $id) {
            PengaturanSistem::updateOrCreate(
                ['nama_pengaturan' => 'unlock_pengguna_' . $id],
                ['nilai_pengaturan' => '1']
            );
        }

        // Juga buka kunci individual
        Pengguna::whereIn('id_pengguna', $siswaIds)->update(['terkunci' => false]);

        return back()->with('sukses', count($siswaIds) . ' siswa berhasil di-unlock.');
    }

    public function lockSiswa(Request $request)
    {
        $request->validate([
            'kelas' => 'nullable|string',
            'jurusan' => 'nullable|string',
        ]);

        $query = Pengguna::whereHas('peran', fn($q) => $q->where('nama_peran', 'Siswa'));

        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }
        if ($request->filled('jurusan')) {
            $query->where('jurusan', $request->jurusan);
        }

        $siswaIds = $query->pluck('id_pengguna');

        // Kunci individual
        Pengguna::whereIn('id_pengguna', $siswaIds)->update(['terkunci' => true]);

        // Hapus override unlock jika ada
        PengaturanSistem::where('nama_pengaturan', 'like', 'unlock_pengguna_%')
            ->whereIn(DB::raw("REPLACE(nama_pengaturan, 'unlock_pengguna_', '')"), $siswaIds->map(fn($id) => (string) $id))
            ->delete();

        return back()->with('sukses', count($siswaIds) . ' siswa berhasil dikunci.');
    }

    public function toggleKunciIndividu(Request $request)
    {
        $request->validate([
            'id_pengguna' => 'required|exists:tabel_pengguna,id_pengguna',
        ]);

        $pengguna = Pengguna::findOrFail($request->id_pengguna);
        $pengguna->terkunci = !$pengguna->terkunci;
        $pengguna->save();

        if ($pengguna->terkunci) {
            // Hapus unlock override
            PengaturanSistem::where('nama_pengaturan', 'unlock_pengguna_' . $pengguna->id_pengguna)->delete();
        } else {
            // Tambah unlock override jika global lock aktif
            $kunciGlobal = PengaturanSistem::where('nama_pengaturan', 'status_kunci_global')->first();
            if ($kunciGlobal && $kunciGlobal->nilai_pengaturan === '1') {
                PengaturanSistem::updateOrCreate(
                    ['nama_pengaturan' => 'unlock_pengguna_' . $pengguna->id_pengguna],
                    ['nilai_pengaturan' => '1']
                );
            }
        }

        $status = $pengguna->terkunci ? 'dikunci' : 'dibuka';
        return back()->with('sukses', "Siswa {$pengguna->nama_lengkap} berhasil {$status}.");
    }

    public function daftarSiswaKunci(Request $request)
    {
        $query = Pengguna::whereHas('peran', fn($q) => $q->where('nama_peran', 'Siswa'));

        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }
        if ($request->filled('jurusan')) {
            $query->where('jurusan', $request->jurusan);
        }
        if ($request->filled('pencarian')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->pencarian . '%')
                  ->orWhere('email', 'like', '%' . $request->pencarian . '%');
            });
        }

        $siswa = $query->orderBy('kelas')->orderBy('jurusan')->orderBy('nama_lengkap')->get();

        // Cek status unlock override untuk setiap siswa
        $unlockIds = PengaturanSistem::where('nama_pengaturan', 'like', 'unlock_pengguna_%')
            ->where('nilai_pengaturan', '1')
            ->pluck('nama_pengaturan')
            ->map(fn($n) => (int) str_replace('unlock_pengguna_', '', $n));

        $result = $siswa->map(fn($s) => [
            'id_pengguna' => $s->id_pengguna,
            'nama_lengkap' => $s->nama_lengkap,
            'email' => $s->email,
            'kelas' => $s->kelas,
            'jurusan' => $s->jurusan,
            'terkunci' => $s->terkunci,
            'unlock_override' => $unlockIds->contains($s->id_pengguna),
        ]);

        return response()->json($result);
    }

    public function halamanTopup()
    {
        $topup = PermohonanTopup::with('pengguna')
            ->orderByRaw("FIELD(status, 'Pending', 'Disetujui', 'Ditolak')")
            ->orderBy('tanggal_permohonan', 'desc')
            ->paginate(15);
            
        return view('petugas.topup', compact('topup'));
    }

    public function setujuiTopup(Request $request, $id)
    {
        $topup = PermohonanTopup::with('pengguna')->findOrFail($id);

        if ($topup->status !== 'Pending') {
            return back()->with('error', 'Status permohonan tidak valid.');
        }

        $pengguna = $topup->pengguna;

        DB::transaction(function () use ($topup, $pengguna) {
            // Tambah saldo pengguna
            $pengguna->increment('saldo', $topup->jumlah_topup);

            // Update status topup
            $topup->update([
                'status' => 'Disetujui',
                'tanggal_diproses' => now(),
            ]);

            // Catat di riwayat saldo
            RiwayatSaldo::create([
                'id_pengguna' => $pengguna->id_pengguna,
                'jenis_transaksi' => 'Topup',
                'nominal' => $topup->jumlah_topup,
                'waktu' => now(),
                'keterangan' => 'Top-up saldo (Disetujui Petugas)',
            ]);
        });

        return back()->with('sukses', 'Permohonan top up disetujui.');
    }

    public function tolakTopup(Request $request, $id)
    {
        $request->validate([
            'keterangan_tolak' => 'required|string|min:5',
        ]);

        $topup = PermohonanTopup::findOrFail($id);
        
        if ($topup->status !== 'Pending') {
            return back()->with('error', 'Status permohonan tidak valid.');
        }

        $topup->update([
            'status' => 'Ditolak',
            'keterangan_tolak' => $request->keterangan_tolak,
            'tanggal_diproses' => now(),
        ]);
        
        return back()->with('sukses', 'Permohonan top up ditolak.');
    }
}
