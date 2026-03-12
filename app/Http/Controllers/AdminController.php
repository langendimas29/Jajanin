<?php

namespace App\Http\Controllers;

use App\Models\Kantin;
use App\Models\Kategori;
use App\Models\Kelas;
use App\Models\Jurusan;
use App\Models\Menu;
use App\Models\Pengguna;
use App\Models\Peran;
use App\Models\Pesanan;
use App\Models\PengaturanSistem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalTransaksiHarian = Pesanan::whereDate('waktu_pesan', today())
            ->where('status_pesanan', '!=', 'Dibatalkan')
            ->sum('total_harga');

        $jumlahPesananHarian = Pesanan::whereDate('waktu_pesan', today())->count();
        $jumlahPengguna = Pengguna::count();
        $jumlahKantin = Kantin::count();
        $jumlahKategori = Kategori::count();

        return view('admin.dashboard', compact(
            'totalTransaksiHarian',
            'jumlahPesananHarian',
            'jumlahPengguna',
            'jumlahKantin',
            'jumlahKategori'
        ));
    }

    // ========== PENGGUNA ==========

    public function daftarPengguna()
    {
        $pengguna = Pengguna::with('peran')->latest()->paginate(15);
        $peran = Peran::all();
        return view('admin.pengguna.index', compact('pengguna', 'peran'));
    }

    public function simpanPengguna(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|email|unique:tabel_pengguna,email',
            'kata_sandi' => 'required|string|min:6',
            'id_peran' => 'required|exists:tabel_peran,id_peran',
            'kelas' => 'nullable|string|max:50',
            'jurusan' => 'nullable|string|max:100',
            'limit_harian' => 'nullable|integer|min:0',
        ]);

        Pengguna::create([
            'nama_lengkap' => $request->nama_lengkap,
            'email' => $request->email,
            'kata_sandi' => Hash::make($request->kata_sandi),
            'id_peran' => $request->id_peran,
            'kelas' => $request->kelas,
            'jurusan' => $request->jurusan,
            'limit_harian' => $request->limit_harian ?? 0,
        ]);

        return redirect()->route('admin.pengguna.index')->with('sukses', 'Pengguna berhasil ditambahkan.');
    }

    public function updatePengguna(Request $request, $id)
    {
        $pengguna = Pengguna::findOrFail($id);

        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|email|unique:tabel_pengguna,email,' . $id . ',id_pengguna',
            'id_peran' => 'required|exists:tabel_peran,id_peran',
            'kelas' => 'nullable|string|max:50',
            'jurusan' => 'nullable|string|max:100',
            'limit_harian' => 'nullable|integer|min:0',
        ]);

        $data = $request->only(['nama_lengkap', 'email', 'id_peran', 'kelas', 'jurusan', 'limit_harian']);
        if ($request->filled('kata_sandi')) {
            $data['kata_sandi'] = Hash::make($request->kata_sandi);
        }

        $pengguna->update($data);

        return redirect()->route('admin.pengguna.index')->with('sukses', 'Pengguna berhasil diperbarui.');
    }

    public function hapusPengguna($id)
    {
        Pengguna::findOrFail($id)->delete();
        return redirect()->route('admin.pengguna.index')->with('sukses', 'Pengguna berhasil dihapus.');
    }

    // ========== KANTIN ==========

    public function daftarKantin()
    {
        $kantin = Kantin::with('penjual')->latest()->get();
        $penjual = Pengguna::whereHas('peran', fn($q) => $q->where('nama_peran', 'Penjual'))
            ->doesntHave('kantin')
            ->get();
        return view('admin.kantin.index', compact('kantin', 'penjual'));
    }

    public function detailKantin($id)
    {
        $kantin = Kantin::with('menu')->findOrFail($id);
        return view('admin.kantin.detail', compact('kantin'));
    }

    public function halamanAturMargin()
    {
        $marginGlobal = PengaturanSistem::where('nama_pengaturan', 'margin_keuntungan_global')
            ->first()?->nilai_pengaturan ?? 0;
        $kantin = Kantin::with('menu')->get();
        return view('admin.atur-margin', compact('marginGlobal', 'kantin'));
    }

    public function setMarginGlobal(Request $request)
    {
        $request->validate([
            'margin_keuntungan' => 'required|integer|min:0',
        ]);

        PengaturanSistem::updateOrCreate(
            ['nama_pengaturan' => 'margin_keuntungan_global'],
            ['nilai_pengaturan' => $request->margin_keuntungan]
        );

        return back()->with('sukses', 'Margin keuntungan global berhasil diperbarui.');
    }

    public function setMarginKantin(Request $request, $idKantin)
    {
        $request->validate([
            'margin_keuntungan' => 'required|integer|min:0',
        ]);

        $kantin = Kantin::findOrFail($idKantin);
        $kantin->update(['margin_keuntungan' => $request->margin_keuntungan]);

        return back()->with('sukses', 'Margin keuntungan kantin berhasil diperbarui.');
    }

    public function updateMarginMenu(Request $request, $id)
    {
        $request->validate([
            'margin_keuntungan' => 'required|integer|min:0',
        ]);

        $menu = Menu::findOrFail($id);
        
        // Ensure margin is not greater than price? Optional.
        if ($request->margin_keuntungan > $menu->harga) {
            return back()->with('error', 'Margin keuntungan tidak boleh lebih besar dari harga menu.');
        }

        $menu->update(['margin_keuntungan' => $request->margin_keuntungan]);

        return back()->with('sukses', 'Margin keuntungan menu berhasil diperbarui.');
    }

    public function simpanKantin(Request $request)
    {
        $request->validate([
            'id_pengguna' => 'required|exists:tabel_pengguna,id_pengguna',
            'nama_kantin' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        Kantin::create($request->only(['id_pengguna', 'nama_kantin', 'deskripsi']));

        return redirect()->route('admin.kantin.index')->with('sukses', 'Kantin berhasil ditambahkan.');
    }

    // ========== KATEGORI ==========

    public function daftarKategori()
    {
        $kategori = Kategori::withCount('menu')->latest()->get();
        return view('admin.kategori.index', compact('kategori'));
    }

    public function simpanKategori(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100',
        ]);

        Kategori::create(['nama_kategori' => $request->nama_kategori]);

        return redirect()->route('admin.kategori.index')->with('sukses', 'Kategori berhasil ditambahkan.');
    }

    public function updateKategori(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);

        $request->validate([
            'nama_kategori' => 'required|string|max:100',
        ]);

        $kategori->update(['nama_kategori' => $request->nama_kategori]);

        return redirect()->route('admin.kategori.index')->with('sukses', 'Kategori berhasil diperbarui.');
    }

    public function hapusKategori($id)
    {
        Kategori::findOrFail($id)->delete();
        return redirect()->route('admin.kategori.index')->with('sukses', 'Kategori berhasil dihapus.');
    }

    // ========== KELAS ==========

    public function daftarKelas()
    {
        $kelas = Kelas::latest()->paginate(15);
        return view('admin.kelas.index', compact('kelas'));
    }

    public function simpanKelas(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:100|unique:tabel_kelas',
        ]);

        Kelas::create($request->only('nama_kelas'));

        return redirect()->route('admin.kelas.index')->with('sukses', 'Kelas berhasil ditambahkan.');
    }

    public function updateKelas(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);

        $request->validate([
            'nama_kelas' => 'required|string|max:100|unique:tabel_kelas,nama_kelas,' . $id . ',id_kelas',
        ]);

        $kelas->update(['nama_kelas' => $request->nama_kelas]);

        return redirect()->route('admin.kelas.index')->with('sukses', 'Kelas berhasil diperbarui.');
    }

    public function hapusKelas($id)
    {
        Kelas::findOrFail($id)->delete();
        return redirect()->route('admin.kelas.index')->with('sukses', 'Kelas berhasil dihapus.');
    }

    // ========== JURUSAN ==========

    public function daftarJurusan()
    {
        $jurusan = Jurusan::latest()->paginate(15);
        return view('admin.jurusan.index', compact('jurusan'));
    }

    public function simpanJurusan(Request $request)
    {
        $request->validate([
            'nama_jurusan' => 'required|string|max:100|unique:tabel_jurusan',
        ]);

        Jurusan::create($request->only('nama_jurusan'));

        return redirect()->route('admin.jurusan.index')->with('sukses', 'Jurusan berhasil ditambahkan.');
    }

    public function updateJurusan(Request $request, $id)
    {
        $jurusan = Jurusan::findOrFail($id);

        $request->validate([
            'nama_jurusan' => 'required|string|max:100|unique:tabel_jurusan,nama_jurusan,' . $id . ',id_jurusan',
        ]);

        $jurusan->update(['nama_jurusan' => $request->nama_jurusan]);

        return redirect()->route('admin.jurusan.index')->with('sukses', 'Jurusan berhasil diperbarui.');
    }

    public function hapusJurusan($id)
    {
        Jurusan::findOrFail($id)->delete();
        return redirect()->route('admin.jurusan.index')->with('sukses', 'Jurusan berhasil dihapus.');
    }
}
