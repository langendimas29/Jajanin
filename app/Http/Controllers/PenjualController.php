<?php

namespace App\Http\Controllers;

use App\Models\FotoMenu;
use App\Models\Kantin;
use App\Models\Kategori;
use App\Models\Menu;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

use App\Models\PenarikanSaldo;
use App\Models\RiwayatSaldo;
use App\Models\PermohonanTopup;
use Illuminate\Support\Facades\DB;

class PenjualController extends Controller
{
    private function getKantin()
    {
        return Kantin::where('id_pengguna', Auth::user()->id_pengguna)->first();
    }

    public function halamanPenarikan()
    {
        $kantin = $this->getKantin();
        if (!$kantin) abort(404);

        $riwayatPenarikan = PenarikanSaldo::where('id_kantin', $kantin->id_kantin)
            ->orderBy('tanggal_pengajuan', 'desc')
            ->paginate(10);

        return view('penjual.penarikan', compact('kantin', 'riwayatPenarikan'));
    }

    public function ajukanPenarikan(Request $request)
    {
        $kantin = $this->getKantin();
        if (!$kantin) abort(403);

        $penjual = Auth::user();

        $request->validate([
            'jumlah' => 'required|integer|min:10000|max:' . $penjual->saldo,
        ]);

        // Cek apakah ada penarikan pending
        if (PenarikanSaldo::where('id_kantin', $kantin->id_kantin)->where('status', 'Pending')->exists()) {
            return back()->with('error', 'Anda masih memiliki penarikan yang belum diproses.');
        }

        // Logic:
        // Margin Fee is DEDUCTED from the payout if possible.
        // Or simply recorded?
        // Let's deduct margin from the payout amount to get NET receive.
        // If margin debt > withdrawal amount? Then payout is 0, and remaining debt stays.
        // Wait, debt is reduced by (Amount - Payout).
        
        $jumlahTarik = $request->jumlah;
        $totalTagihan = $kantin->tagihan_margin;
        
        // Fee Application is limited to the margin debt, but maybe cap at withdrawal amount?
        // Scenario 1: Withdraw 100k. Debt 10k. Receive 90k. Debt becomes 0.
        // Scenario 2: Withdraw 10k. Debt 100k. Receive 0. Debt becomes 90k.
        
        $biayaLayanan = min($jumlahTarik, $totalTagihan);
        $saldoDiterima = $jumlahTarik - $biayaLayanan;

        PenarikanSaldo::create([
            'id_kantin' => $kantin->id_kantin,
            'jumlah_penarikan' => $jumlahTarik,
            'biaya_layanan' => $biayaLayanan,
            'saldo_diterima' => $saldoDiterima,
            'status' => 'Pending',
        ]);

        return back()->with('sukses', 'Pengajuan penarikan berhasil dibuat. Dana akan cair sebesar Rp ' . number_format($saldoDiterima, 0, ',', '.'));
    }

    public function dashboard()
    {
        $kantin = $this->getKantin();

        if (!$kantin) {
            return view('penjual.belum-ada-kantin');
        }

        $pesananAktif = Pesanan::where('id_kantin', $kantin->id_kantin)
            ->whereIn('status_pesanan', ['Menunggu', 'Diproses'])
            ->with(['pengguna', 'detailPesanan.menu'])
            ->orderBy('waktu_pesan', 'asc')
            ->get();

        $pesananSiapDiambil = Pesanan::where('id_kantin', $kantin->id_kantin)
            ->where('status_pesanan', 'Siap Diambil')
            ->with(['pengguna'])
            ->orderBy('waktu_pesan', 'asc')
            ->get();

        $menu = Menu::where('id_kantin', $kantin->id_kantin)->with('kategori')->get();
        $kategori = Kategori::all();

        return view('penjual.dashboard', compact('kantin', 'pesananAktif', 'pesananSiapDiambil', 'menu', 'kategori'));
    }

    public function ambilPesananBaru()
    {
        $kantin = $this->getKantin();

        if (!$kantin) {
            return response()->json([]);
        }

        $pesanan = Pesanan::where('id_kantin', $kantin->id_kantin)
            ->whereIn('status_pesanan', ['Menunggu', 'Diproses'])
            ->with(['pengguna', 'detailPesanan.menu'])
            ->orderBy('waktu_pesan', 'asc')
            ->get();

        $pesananSiap = Pesanan::where('id_kantin', $kantin->id_kantin)
            ->where('status_pesanan', 'Siap Diambil')
            ->with(['pengguna'])
            ->orderBy('waktu_pesan', 'asc')
            ->get();

        return response()->json([
            'pesanan_aktif' => $pesanan,
            'pesanan_siap' => $pesananSiap,
        ]);
    }

    public function toggleMenu(Request $request, $idMenu)
    {
        $menu = Menu::findOrFail($idMenu);
        $kantin = $this->getKantin();

        if (!$kantin || $menu->id_kantin !== $kantin->id_kantin) {
            abort(403);
        }

        $menu->update(['status_tersedia' => !$menu->status_tersedia]);

        return response()->json(['status_tersedia' => $menu->status_tersedia]);
    }

    public function simpanMenu(Request $request)
    {
        $kantin = $this->getKantin();
        if (!$kantin) abort(403);

        $request->validate([
            'nama_menu' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|integer|min:0',
            'id_kategori' => 'nullable|exists:tabel_kategori,id_kategori',
            'jenis_menu' => 'required|in:Makanan,Minuman',
            'foto_menu' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'foto_tambahan.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only(['nama_menu', 'deskripsi', 'harga', 'jenis_menu']);
        $data['id_kantin'] = $kantin->id_kantin;
        $data['id_kategori'] = $request->id_kategori ?: null;
        $data['status_tersedia'] = true;

        if ($request->hasFile('foto_menu')) {
            $data['foto_menu'] = $request->file('foto_menu')->store('foto-menu', 'public');
        }

        $menu = Menu::create($data);

        if ($request->hasFile('foto_tambahan')) {
            $urutan = 1;
            foreach ($request->file('foto_tambahan') as $foto) {
                FotoMenu::create([
                    'id_menu' => $menu->id_menu,
                    'path_foto' => $foto->store('foto-menu', 'public'),
                    'urutan' => $urutan++,
                ]);
            }
        }

        return redirect()->route('penjual.dashboard')->with('sukses', 'Menu berhasil ditambahkan.');
    }

    public function updateMenu(Request $request, $idMenu)
    {
        $kantin = $this->getKantin();
        $menu = Menu::findOrFail($idMenu);

        if (!$kantin || $menu->id_kantin !== $kantin->id_kantin) {
            abort(403);
        }

        $request->validate([
            'nama_menu' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|integer|min:0',
            'id_kategori' => 'nullable|exists:tabel_kategori,id_kategori',
            'jenis_menu' => 'required|in:Makanan,Minuman',
            'foto_menu' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'foto_tambahan.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only(['nama_menu', 'deskripsi', 'harga', 'jenis_menu']);
        $data['id_kategori'] = $request->id_kategori ?: null;

        if ($request->hasFile('foto_menu')) {
            if ($menu->foto_menu) {
                Storage::disk('public')->delete($menu->foto_menu);
            }
            $data['foto_menu'] = $request->file('foto_menu')->store('foto-menu', 'public');
        }

        $menu->update($data);

        if ($request->hasFile('foto_tambahan')) {
            $lastUrutan = $menu->fotoMenu()->max('urutan') ?? 0;
            foreach ($request->file('foto_tambahan') as $foto) {
                FotoMenu::create([
                    'id_menu' => $menu->id_menu,
                    'path_foto' => $foto->store('foto-menu', 'public'),
                    'urutan' => ++$lastUrutan,
                ]);
            }
        }

        return redirect()->route('penjual.dashboard')->with('sukses', 'Menu berhasil diperbarui.');
    }

    public function hapusMenu($idMenu)
    {
        $kantin = $this->getKantin();
        $menu = Menu::findOrFail($idMenu);

        if (!$kantin || $menu->id_kantin !== $kantin->id_kantin) {
            abort(403);
        }

        if ($menu->foto_menu) {
            Storage::disk('public')->delete($menu->foto_menu);
        }

        foreach ($menu->fotoMenu as $foto) {
            Storage::disk('public')->delete($foto->path_foto);
        }

        $menu->delete();

        return redirect()->route('penjual.dashboard')->with('sukses', 'Menu berhasil dihapus.');
    }

    public function hapusFotoMenu($idFoto)
    {
        $kantin = $this->getKantin();
        $foto = FotoMenu::findOrFail($idFoto);

        if (!$kantin || $foto->menu->id_kantin !== $kantin->id_kantin) {
            abort(403);
        }

        Storage::disk('public')->delete($foto->path_foto);
        $foto->delete();

        return response()->json(['sukses' => true]);
    }

    public function tandaiSiapDiambil($idPesanan)
    {
        $kantin = $this->getKantin();
        $pesanan = Pesanan::findOrFail($idPesanan);

        if (!$kantin || $pesanan->id_kantin !== $kantin->id_kantin) {
            abort(403);
        }

        $pesanan->update(['status_pesanan' => 'Siap Diambil']);

        return response()->json(['sukses' => true]);
    }

    public function prosesPesanan($idPesanan)
    {
        $kantin = $this->getKantin();
        $pesanan = Pesanan::findOrFail($idPesanan);

        if (!$kantin || $pesanan->id_kantin !== $kantin->id_kantin) {
            abort(403);
        }

        $pesanan->update(['status_pesanan' => 'Diproses']);

        return response()->json(['sukses' => true]);
    }

    public function pesananMasuk(Request $request)
    {
        $kantin = $this->getKantin();
        if (!$kantin) abort(404);

        $query = Pesanan::where('id_kantin', $kantin->id_kantin);

        // Filter berdasarkan search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('pengguna', fn($q) => $q->where('nama_lengkap', 'like', "%$search%"));
        }

        // Filter berdasarkan range tanggal
        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('waktu_pesan', [
                $request->tanggal_mulai . ' 00:00:00',
                $request->tanggal_akhir . ' 23:59:59'
            ]);
        } elseif ($request->filled('bulan') && $request->filled('tahun')) {
            $query->whereYear('waktu_pesan', $request->tahun)
                  ->whereMonth('waktu_pesan', $request->bulan);
        } elseif ($request->filled('tahun')) {
            $query->whereYear('waktu_pesan', $request->tahun);
        }

        $pesanan = $query->orderBy('waktu_pesan', 'desc')->paginate(15);

        return view('penjual.pesanan-masuk', compact('kantin', 'pesanan'));
    }

    public function halamanTopup()
    {
        $penjual = Auth::user();
        $riwayatTopup = PermohonanTopup::where('id_pengguna', $penjual->id_pengguna)
            ->orderBy('tanggal_permohonan', 'desc')
            ->paginate(10);

        return view('penjual.topup', compact('riwayatTopup', 'penjual'));
    }

    public function ajukanTopup(Request $request)
    {
        $penjual = Auth::user();

        $request->validate([
            'jumlah_topup' => 'required|integer|min:10000',
            'bukti_transfer' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Cek apakah ada permohonan pending
        if (PermohonanTopup::where('id_pengguna', $penjual->id_pengguna)->where('status', 'Pending')->exists()) {
            return back()->with('error', 'Anda masih memiliki permohonan top up yang belum diproses.');
        }

        $path = $request->file('bukti_transfer')->store('topup', 'public');

        PermohonanTopup::create([
            'id_pengguna' => $penjual->id_pengguna,
            'jumlah_topup' => $request->jumlah_topup,
            'bukti_transfer' => $path,
            'status' => 'Pending',
        ]);

        return redirect()->route('penjual.topup.index')->with('sukses', 'Permohonan top up berhasil diajukan. Tunggu persetujuan petugas.');
    }
}
