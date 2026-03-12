<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\FotoMenu;
use App\Models\Kantin;
use App\Models\Kategori;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\Pengguna;
use App\Models\RiwayatSaldo;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SiswaController extends Controller
{
    public function beranda(Request $request)
    {
        $kantinList = Kantin::where('status_buka', true)
            ->with(['menu' => fn($q) => $q->where('status_tersedia', true)])
            ->withCount(['pesanan as antrean_aktif' => function ($q) {
                $q->where('status_pesanan', 'Diproses');
            }])
            ->get();

        return view('siswa.beranda', compact('kantinList'));
    }

    public function semuaKantin(Request $request)
    {
        $kategoriList = Kategori::all();

        $menuQuery = Menu::where('status_tersedia', true)
            ->whereHas('kantin', fn($q) => $q->where('status_buka', true))
            ->with(['kantin', 'ulasan', 'fotoMenu', 'kategori']);

        if ($request->filled('cari')) {
            $menuQuery->where('nama_menu', 'like', '%' . $request->cari . '%');
        }

        if ($request->filled('kategori')) {
            $menuQuery->where('id_kategori', $request->kategori);
        }

        if ($request->filled('jenis')) {
            $menuQuery->where('jenis_menu', $request->jenis);
        }

        $urutan = $request->get('urutan', 'terbaru');
        switch ($urutan) {
            case 'termurah':
                $menuQuery->orderBy('harga', 'asc');
                break;
            case 'terlaris':
                $menuQuery->withCount('detailPesanan')->orderByDesc('detail_pesanan_count');
                break;
            case 'rating':
                $menuQuery->withAvg('ulasan', 'rating')->orderByDesc('ulasan_avg_rating');
                break;
            default:
                $menuQuery->latest();
                break;
        }

        $semuaMenu = $menuQuery->get();

        // Group by kantin
        $menuPerKantin = $semuaMenu->groupBy(fn($m) => $m->kantin->nama_kantin);

        return view('siswa.semua-kantin', compact('menuPerKantin', 'kategoriList'));
    }

    public function lihatKantin($idKantin, Request $request)
    {
        $kantin = Kantin::findOrFail($idKantin);
        $query = Menu::where('id_kantin', $idKantin)->where('status_tersedia', true)->with(['ulasan', 'fotoMenu', 'detailPesanan']);

        // Filter by type
        if ($request->filled('jenis')) {
            $query->where('jenis_menu', $request->jenis);
        }

        // Filter by search
        if ($request->filled('search')) {
            $query->where('nama_menu', 'like', '%' . $request->search . '%');
        }

        // Sort
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'cheapest':
                $query->orderBy('harga', 'asc');
                break;
            case 'expensive':
                $query->orderBy('harga', 'desc');
                break;
            case 'popular':
                $query->withCount('detailPesanan')
                      ->orderByDesc('detail_pesanan_count');
                break;
            case 'rating':
                $query->withAvg('ulasan', 'rating')
                      ->orderByDesc('ulasan_avg_rating');
                break;
            case 'newest':
            default:
                $query->latest('id_menu');
                break;
        }

        $menu = $query->get();

        $antreanAktif = Pesanan::where('id_kantin', $idKantin)
            ->where('status_pesanan', 'Diproses')
            ->count();

        return view('siswa.kantin', compact('kantin', 'menu', 'antreanAktif'));
    }

    public function lihatMenu($idKantin, Request $request)
    {
        $kantin = Kantin::findOrFail($idKantin);
        $query = Menu::where('id_kantin', $idKantin)->where('status_tersedia', true)->with(['ulasan', 'fotoMenu', 'detailPesanan']);

        // Filter by type
        if ($request->filled('jenis')) {
            $query->where('jenis_menu', $request->jenis);
        }

        // Filter by search
        if ($request->filled('search')) {
            $query->where('nama_menu', 'like', '%' . $request->search . '%');
        }

        // Sort
        $sort = $request->get('sort', '');
        switch ($sort) {
            case 'cheapest':
                $query->orderBy('harga', 'asc');
                break;
            case 'expensive':
                $query->orderBy('harga', 'desc');
                break;
            case 'popular':
                $query->withCount('detailPesanan')
                      ->orderByDesc('detail_pesanan_count');
                break;
            case 'rating':
                $query->withAvg('ulasan', 'rating')
                      ->orderByDesc('ulasan_avg_rating');
                break;
            case 'newest':
            default:
                $query->latest('id_menu');
                break;
        }

        $menu = $query->get();

        return view('siswa.menu', compact('kantin', 'menu'));
    }

    public function detailMenu($idMenu)
    {
        $menu = Menu::with(['kantin', 'fotoMenu', 'ulasan.pengguna'])->findOrFail($idMenu);
        
        // Get recommended menus from same kantin (excluding current menu), limit 6
        $rekomendasi = Menu::where('id_kantin', $menu->id_kantin)
            ->where('id_menu', '!=', $idMenu)
            ->where('status_tersedia', true)
            ->with(['fotoMenu', 'ulasan'])
            ->inRandomOrder()
            ->limit(6)
            ->get();

        return view('siswa.detail-menu', compact('menu', 'rekomendasi'));
    }

    public function keranjang()
    {
        $keranjang = session()->get('keranjang', []);
        $items = [];
        $total = 0;
        $idKantinKeranjang = null;

        foreach ($keranjang as $idMenu => $jumlah) {
            $menu = Menu::with(['kantin', 'fotoMenu'])->find($idMenu);
            if ($menu) {
                $subtotal = $menu->harga * $jumlah;
                $fotoUtama = $menu->fotoMenu->first();
                $items[] = [
                    'menu' => $menu,
                    'jumlah' => $jumlah,
                    'subtotal' => $subtotal,
                    'foto' => $fotoUtama ? $fotoUtama->path_foto : $menu->foto_menu,
                ];
                $total += $subtotal;
                $idKantinKeranjang = $menu->id_kantin;
            }
        }

        $pengguna = Auth::user();
        $sisaLimit = null;
        if ($pengguna->limit_harian > 0) {
            $totalHariIni = Pesanan::where('id_pengguna', $pengguna->id_pengguna)
                ->whereDate('waktu_pesan', today())
                ->where('status_pesanan', '!=', 'Dibatalkan')
                ->sum('total_harga');
            $sisaLimit = max(0, $pengguna->limit_harian - $totalHariIni);
        }

        $rekomendasi = collect();
        if ($idKantinKeranjang) {
            $rekomendasi = Menu::where('id_kantin', '!=', $idKantinKeranjang)
                ->where('status_tersedia', true)
                ->inRandomOrder()
                ->limit(3)
                ->with('kantin')
                ->get();
        }

        return view('siswa.keranjang', compact('items', 'total', 'rekomendasi', 'sisaLimit'));
    }

    public function keranjangData()
    {
        $keranjang = session()->get('keranjang', []);
        $items = [];
        $total = 0;
        $idKantinKeranjang = null;

        foreach ($keranjang as $idMenu => $jumlah) {
            $menu = Menu::with(['kantin', 'fotoMenu'])->find($idMenu);
            if ($menu) {
                $subtotal = $menu->harga * $jumlah;
                $fotoUtama = $menu->fotoMenu->first();
                $foto = $fotoUtama ? $fotoUtama->path_foto : $menu->foto_menu;
                $items[] = [
                    'id_menu' => $menu->id_menu,
                    'nama_menu' => $menu->nama_menu,
                    'harga' => $menu->harga,
                    'jumlah' => $jumlah,
                    'subtotal' => $subtotal,
                    'nama_kantin' => $menu->kantin->nama_kantin,
                    'foto' => $foto ? asset('storage/' . $foto) : null,
                ];
                $total += $subtotal;
                $idKantinKeranjang = $menu->id_kantin;
            }
        }

        $pengguna = Auth::user();
        $sisaLimit = null;
        if ($pengguna->limit_harian > 0) {
            $totalHariIni = Pesanan::where('id_pengguna', $pengguna->id_pengguna)
                ->whereDate('waktu_pesan', today())
                ->where('status_pesanan', '!=', 'Dibatalkan')
                ->sum('total_harga');
            $sisaLimit = max(0, $pengguna->limit_harian - $totalHariIni);
        }

        $rekomendasi = [];
        if ($idKantinKeranjang) {
            $rekomendasi = Menu::where('id_kantin', '!=', $idKantinKeranjang)
                ->where('status_tersedia', true)
                ->inRandomOrder()
                ->limit(3)
                ->with('kantin')
                ->get()
                ->map(fn($m) => [
                    'id_menu' => $m->id_menu,
                    'nama_menu' => $m->nama_menu,
                    'harga' => $m->harga,
                    'nama_kantin' => $m->kantin->nama_kantin,
                ]);
        }

        return response()->json([
            'items' => $items,
            'total' => $total,
            'saldo' => $pengguna->saldo,
            'limit_harian' => $pengguna->limit_harian ?? 0,
            'sisa_limit' => $sisaLimit,
            'rekomendasi' => $rekomendasi,
        ]);
    }

    public function tambahKeKeranjang(Request $request)
    {
        $request->validate([
            'id_menu' => 'required|exists:tabel_menu,id_menu',
            'jumlah' => 'required|integer|min:1',
        ]);

        $menu = Menu::findOrFail($request->id_menu);
        $keranjang = session()->get('keranjang', []);

        if (!empty($keranjang)) {
            $firstMenuId = array_key_first($keranjang);
            $firstMenu = Menu::find($firstMenuId);
            if ($firstMenu && $firstMenu->id_kantin !== $menu->id_kantin) {
                return back()->with('error', 'Anda hanya bisa memesan dari satu kantin dalam satu pesanan.');
            }
        }

        // Cek limit harian
        $pengguna = Auth::user();
        if ($pengguna->limit_harian > 0) {
            $totalHariIni = Pesanan::where('id_pengguna', $pengguna->id_pengguna)
                ->whereDate('waktu_pesan', today())
                ->where('status_pesanan', '!=', 'Dibatalkan')
                ->sum('total_harga');

            $totalKeranjang = 0;
            foreach ($keranjang as $idM => $jml) {
                $m = Menu::find($idM);
                if ($m) $totalKeranjang += $m->harga * $jml;
            }
            $totalBaru = $totalKeranjang + ($menu->harga * $request->jumlah);
            $sisaLimit = $pengguna->limit_harian - $totalHariIni;

            if ($totalBaru > $sisaLimit) {
                return back()->with('error', 'Tidak bisa menambah menu, sisa limit harian Anda: Rp ' . number_format(max(0, $sisaLimit), 0, ',', '.'));
            }
        }

        if (isset($keranjang[$request->id_menu])) {
            $keranjang[$request->id_menu] += $request->jumlah;
        } else {
            $keranjang[$request->id_menu] = $request->jumlah;
        }

        session()->put('keranjang', $keranjang);

        return back()->with('sukses', 'Menu ditambahkan ke keranjang.');
    }

    public function updateJumlahKeranjang(Request $request, $idMenu)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1|max:99',
        ]);

        $keranjang = session()->get('keranjang', []);
        if (isset($keranjang[$idMenu])) {
            $keranjang[$idMenu] = $request->jumlah;
            session()->put('keranjang', $keranjang);
        }

        if ($request->wantsJson()) {
            return response()->json(['sukses' => true]);
        }

        return back()->with('sukses', 'Jumlah berhasil diperbarui.');
    }

    public function hapusDariKeranjang($idMenu, Request $request)
    {
        $keranjang = session()->get('keranjang', []);
        unset($keranjang[$idMenu]);
        session()->put('keranjang', $keranjang);

        if ($request->wantsJson()) {
            return response()->json(['sukses' => true]);
        }

        return back()->with('sukses', 'Menu dihapus dari keranjang.');
    }

    public function checkout(Request $request)
    {
        $pengguna = Auth::user();
        $keranjang = session()->get('keranjang', []);

        if (empty($keranjang)) {
            return back()->with('error', 'Keranjang kosong.');
        }

        $totalHarga = 0;
        $idKantin = null;
        $detailPesanan = [];

        foreach ($keranjang as $idMenu => $jumlah) {
            $menu = Menu::findOrFail($idMenu);
            $subtotal = $menu->harga * $jumlah;
            $totalHarga += $subtotal;
            $idKantin = $menu->id_kantin;
            $detailPesanan[] = [
                'id_menu' => $idMenu,
                'jumlah' => $jumlah,
                'subtotal' => $subtotal,
            ];
        }

        // Cek limit harian siswa
        if ($pengguna->apakahSiswa() && $pengguna->limit_harian > 0) {
            $totalHariIni = Pesanan::where('id_pengguna', $pengguna->id_pengguna)
                ->whereDate('waktu_pesan', today())
                ->where('status_pesanan', '!=', 'Dibatalkan')
                ->sum('total_harga');

            if (($totalHariIni + $totalHarga) > $pengguna->limit_harian) {
                return back()->with('error', 'Pembelian melebihi limit harian Anda (Rp ' . number_format($pengguna->limit_harian, 0, ',', '.') . ').');
            }
        }

        // Cek saldo cukup
        if ($pengguna->saldo < $totalHarga) {
            return back()->with('error', 'Saldo tidak mencukupi. Saldo Anda: Rp ' . number_format($pengguna->saldo, 0, ',', '.'));
        }

        DB::transaction(function () use ($pengguna, $idKantin, $totalHarga, $detailPesanan) {
            // Generate nomor antrean
            $lastAntrean = Pesanan::where('id_kantin', $idKantin)
                ->whereDate('waktu_pesan', today())
                ->max('nomor_antrean');
            $nomorAntrean = str_pad(($lastAntrean ? intval($lastAntrean) + 1 : 1), 3, '0', STR_PAD_LEFT);

            // Buat pesanan
            $pesanan = Pesanan::create([
                'id_pengguna' => $pengguna->id_pengguna,
                'id_kantin' => $idKantin,
                'waktu_pesan' => now(),
                'total_harga' => $totalHarga,
                'status_pesanan' => 'Menunggu',
                'nomor_antrean' => $nomorAntrean,
            ]);

            // Detail pesanan
            foreach ($detailPesanan as $detail) {
                DetailPesanan::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'id_menu' => $detail['id_menu'],
                    'jumlah' => $detail['jumlah'],
                    'subtotal' => $detail['subtotal'],
                ]);
            }

            // Kurangi saldo
            $pengguna->decrement('saldo', $totalHarga);

            // Catat riwayat saldo
            RiwayatSaldo::create([
                'id_pengguna' => $pengguna->id_pengguna,
                'jenis_transaksi' => 'Pembayaran',
                'nominal' => $totalHarga,
                'waktu' => now(),
                'keterangan' => 'Pembayaran pesanan #' . $pesanan->nomor_antrean,
            ]);
        });

        session()->forget('keranjang');

        return redirect()->route('siswa.pesanan.saya')->with('sukses', 'Pesanan berhasil dibuat!');
    }

    public function pesananSaya()
    {
        $pengguna = Auth::user();
        $pesanan = Pesanan::where('id_pengguna', $pengguna->id_pengguna)
            ->with(['kantin', 'detailPesanan.menu', 'ulasan'])
            ->orderBy('waktu_pesan', 'desc')
            ->paginate(10);

        return view('siswa.pesanan', compact('pesanan'));
    }

    public function detailPesanan($idPesanan)
    {
        $pesanan = Pesanan::where('id_pengguna', Auth::user()->id_pengguna)
            ->with(['kantin', 'detailPesanan.menu'])
            ->findOrFail($idPesanan);

        return view('siswa.detail-pesanan', compact('pesanan'));
    }

    public function klaimPesanan($idPesanan)
    {
        $pesanan = Pesanan::where('id_pengguna', Auth::user()->id_pengguna)
            ->where('status_pesanan', 'Siap Diambil')
            ->with(['detailPesanan.menu', 'kantin.pengguna'])
            ->findOrFail($idPesanan);

        DB::transaction(function () use ($pesanan) {
            $pesanan->update(['status_pesanan' => 'Selesai']);

            // Transfer saldo ke penjual
            $kantin = $pesanan->kantin;
            $penjual = $kantin->pengguna;
            $totalHarga = $pesanan->total_harga;
            
            // Hitung total margin
            $totalMargin = 0;
            foreach ($pesanan->detailPesanan as $detail) {
                // Pastikan menu masih ada/relasi ada. Jika menu dihapus, ambil margin 0 atau dari history?
                // Idealnya detail pesanan menyimpan snapshot harga & margin. Tapi untuk sekarang ambil dari menu master.
                if ($detail->menu) {
                    $totalMargin += $detail->menu->margin_keuntungan * $detail->jumlah;
                }
            }

            // Tambah saldo penjual (Gross)
            $penjual->increment('saldo', $totalHarga);
            
            // Catat hutang margin
            if ($totalMargin > 0) {
                $kantin->increment('tagihan_margin', $totalMargin);
            }

            // Catat riwayat saldo penjual
            RiwayatSaldo::create([
                'id_pengguna' => $penjual->id_pengguna,
                'jenis_transaksi' => 'Pembayaran', // Masuk
                'nominal' => $totalHarga,
                'waktu' => now(),
                'keterangan' => 'Pendapatan pesanan #' . $pesanan->nomor_antrean,
            ]);
        });

        return response()->json(['sukses' => true]);
    }

    public function radarAntrean()
    {
        $kantinList = Kantin::where('status_buka', true)
            ->withCount(['pesanan as antrean_diproses' => fn($q) => $q->where('status_pesanan', 'Diproses')])
            ->get();

        return response()->json($kantinList);
    }

    public function leaderboard()
    {
        $leaderboard = Pengguna::whereHas('peran', fn($q) => $q->where('nama_peran', 'Siswa'))
            ->withCount(['pesanan as jumlah_kantin_dikunjungi' => function ($q) {
                $q->select(DB::raw('COUNT(DISTINCT id_kantin)'));
            }])
            ->orderByDesc('jumlah_kantin_dikunjungi')
            ->limit(20)
            ->get();

        return view('siswa.leaderboard', compact('leaderboard'));
    }

    public function simpanUlasan(Request $request)
    {
        $request->validate([
            'id_pesanan' => 'required|exists:tabel_pesanan,id_pesanan',
            'id_menu' => 'required|exists:tabel_menu,id_menu',
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:500',
        ]);

        Ulasan::create([
            'id_pesanan' => $request->id_pesanan,
            'id_pengguna' => Auth::user()->id_pengguna,
            'id_menu' => $request->id_menu,
            'rating' => $request->rating,
            'komentar' => $request->komentar,
        ]);

        return back()->with('sukses', 'Ulasan berhasil disimpan.');
    }

    public function profil()
    {
        $pengguna = Auth::user();
        // Import at top if needed
        $kelas = \App\Models\Kelas::all();
        $jurusan = \App\Models\Jurusan::all();
        return view('siswa.profil', compact('pengguna', 'kelas', 'jurusan'));
    }

    public function updateProfil(Request $request)
    {
        $pengguna = Auth::user();
        
        // Only allow non-Siswa roles or Siswa that hasn't filled profile yet
        if ($pengguna->apakahSiswa() && $pengguna->profil_sudah_diisi && $request->filled('id_kelas') && $request->filled('id_jurusan')) {
            return back()->with('error', 'Anda sudah mengisi profil sebelumnya dan hanya bisa mengisinya sekali saja.');
        }

        $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'foto_profil' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'limit_harian' => 'nullable|integer|min:0|max:50000',
            'id_kelas' => 'nullable|exists:tabel_kelas,id_kelas',
            'id_jurusan' => 'nullable|exists:tabel_jurusan,id_jurusan',
        ]);

        $pengguna->nama_lengkap = $request->nama_lengkap;

        if ($request->hasFile('foto_profil')) {
            if ($pengguna->foto_profil) {
                Storage::disk('public')->delete($pengguna->foto_profil);
            }
            $pengguna->foto_profil = $request->file('foto_profil')->store('foto-profil', 'public');
        }

        if ($request->has('limit_harian') && (int)$request->limit_harian !== (int)$pengguna->limit_harian) {
            if ($pengguna->limit_terakhir_diubah && $pengguna->limit_terakhir_diubah->diffInHours(now()) < 24) {
                return back()->with('error', 'Limit harian hanya dapat diubah 1x setiap 24 jam. Coba lagi nanti.');
            }
            $pengguna->limit_harian = $request->limit_harian;
            $pengguna->limit_terakhir_diubah = now();
        }

        // Update kelas dan jurusan if provided (for Siswa only, only once)
        if ($pengguna->apakahSiswa()) {
            if (!$pengguna->profil_sudah_diisi && $request->filled('id_kelas') && $request->filled('id_jurusan')) {
                $pengguna->id_kelas = $request->id_kelas;
                $pengguna->id_jurusan = $request->id_jurusan;
                $pengguna->profil_sudah_diisi = true;
            }
        } else {
            // Non-siswa (admin, guru, etc) can update anytime
            if ($request->filled('id_kelas')) {
                $pengguna->id_kelas = $request->id_kelas;
            }
            if ($request->filled('id_jurusan')) {
                $pengguna->id_jurusan = $request->id_jurusan;
            }
        }

        $pengguna->save();

        return back()->with('sukses', 'Profil berhasil diperbarui.');
    }

    public function halamanTopup()
    {
        $siswa = Auth::user();
        $riwayatTopup = \App\Models\PermohonanTopup::where('id_pengguna', $siswa->id_pengguna)
            ->orderBy('tanggal_permohonan', 'desc')
            ->paginate(10);

        return view('siswa.topup', compact('riwayatTopup', 'siswa'));
    }

    public function ajukanTopup(Request $request)
    {
        $siswa = Auth::user();

        $request->validate([
            'jumlah_topup' => 'required|integer|min:10000',
            'bukti_transfer' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Cek apakah ada permohonan pending
        if (\App\Models\PermohonanTopup::where('id_pengguna', $siswa->id_pengguna)->where('status', 'Pending')->exists()) {
            return back()->with('error', 'Anda masih memiliki permohonan top up yang belum diproses.');
        }

        $path = $request->file('bukti_transfer')->store('topup', 'public');

        \App\Models\PermohonanTopup::create([
            'id_pengguna' => $siswa->id_pengguna,
            'jumlah_topup' => $request->jumlah_topup,
            'bukti_transfer' => $path,
            'status' => 'Pending',
        ]);

        return redirect()->route('siswa.topup.index')->with('sukses', 'Permohonan top up berhasil diajukan. Tunggu persetujuan petugas.');
    }
}
