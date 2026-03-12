<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PenjualController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

// Auth
Route::get('/', [AuthController::class, 'tampilkanLogin'])->name('login');
Route::get('/login', [AuthController::class, 'tampilkanLogin'])->name('login');
Route::get('/daftar', [AuthController::class, 'tampilkanDaftar'])->name('daftar');
Route::post('/daftar', [AuthController::class, 'prosesDaftar'])->name('daftar.proses');
Route::post('/login', [AuthController::class, 'prosesLogin'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin
Route::prefix('admin')->middleware(['auth', 'cek.peran:Admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/pengguna', [AdminController::class, 'daftarPengguna'])->name('admin.pengguna.index');
    Route::post('/pengguna', [AdminController::class, 'simpanPengguna'])->name('admin.pengguna.simpan');
    Route::put('/pengguna/{id}', [AdminController::class, 'updatePengguna'])->name('admin.pengguna.update');
    Route::delete('/pengguna/{id}', [AdminController::class, 'hapusPengguna'])->name('admin.pengguna.hapus');
    Route::get('/kantin', [AdminController::class, 'daftarKantin'])->name('admin.kantin.index');
    Route::post('/kantin', [AdminController::class, 'simpanKantin'])->name('admin.kantin.simpan');
    Route::get('/kantin/{id}', [AdminController::class, 'detailKantin'])->name('admin.kantin.detail');
    Route::get('/atur-margin', [AdminController::class, 'halamanAturMargin'])->name('admin.atur-margin');
    Route::post('/margin/global', [AdminController::class, 'setMarginGlobal'])->name('admin.margin.global');
    Route::post('/margin/kantin/{idKantin}', [AdminController::class, 'setMarginKantin'])->name('admin.margin.kantin');
    Route::put('/menu/{id}/margin', [AdminController::class, 'updateMarginMenu'])->name('admin.menu.margin');
    Route::get('/kategori', [AdminController::class, 'daftarKategori'])->name('admin.kategori.index');
    Route::post('/kategori', [AdminController::class, 'simpanKategori'])->name('admin.kategori.simpan');
    Route::put('/kategori/{id}', [AdminController::class, 'updateKategori'])->name('admin.kategori.update');
    Route::delete('/kategori/{id}', [AdminController::class, 'hapusKategori'])->name('admin.kategori.hapus');
    
    Route::get('/kelas', [AdminController::class, 'daftarKelas'])->name('admin.kelas.index');
    Route::post('/kelas', [AdminController::class, 'simpanKelas'])->name('admin.kelas.simpan');
    Route::put('/kelas/{id}', [AdminController::class, 'updateKelas'])->name('admin.kelas.update');
    Route::delete('/kelas/{id}', [AdminController::class, 'hapusKelas'])->name('admin.kelas.hapus');
    
    Route::get('/jurusan', [AdminController::class, 'daftarJurusan'])->name('admin.jurusan.index');
    Route::post('/jurusan', [AdminController::class, 'simpanJurusan'])->name('admin.jurusan.simpan');
    Route::put('/jurusan/{id}', [AdminController::class, 'updateJurusan'])->name('admin.jurusan.update');
    Route::delete('/jurusan/{id}', [AdminController::class, 'hapusJurusan'])->name('admin.jurusan.hapus');
});

// Petugas Kantin
Route::prefix('petugas')->middleware(['auth', 'cek.peran:Petugas Kantin'])->group(function () {
    Route::get('/dashboard', [PetugasController::class, 'dashboard'])->name('petugas.dashboard');
    Route::get('/cari-siswa', [PetugasController::class, 'cariSiswa'])->name('petugas.cari-siswa');
    Route::post('/topup', [PetugasController::class, 'topupSaldo'])->name('petugas.topup');
    Route::post('/kunci-global', [PetugasController::class, 'toggleKunciGlobal'])->name('petugas.kunci-global');
    Route::post('/unlock-siswa', [PetugasController::class, 'unlockSiswa'])->name('petugas.unlock-siswa');
    Route::post('/lock-siswa', [PetugasController::class, 'lockSiswa'])->name('petugas.lock-siswa');
    Route::post('/toggle-kunci-individu', [PetugasController::class, 'toggleKunciIndividu'])->name('petugas.toggle-kunci-individu');
    Route::get('/daftar-siswa-kunci', [PetugasController::class, 'daftarSiswaKunci'])->name('petugas.daftar-siswa-kunci');

    Route::get('/penarikan', [PetugasController::class, 'halamanPenarikan'])->name('petugas.penarikan.index');
    Route::put('/penarikan/{id}/setujui', [PetugasController::class, 'setujuiPenarikan'])->name('petugas.penarikan.setujui');
    Route::put('/penarikan/{id}/tolak', [PetugasController::class, 'tolakPenarikan'])->name('petugas.penarikan.tolak');

    Route::get('/topup', [PetugasController::class, 'halamanTopup'])->name('petugas.topup.index');
    Route::put('/topup/{id}/setujui', [PetugasController::class, 'setujuiTopup'])->name('petugas.topup.setujui');
    Route::put('/topup/{id}/tolak', [PetugasController::class, 'tolakTopup'])->name('petugas.topup.tolak');
});

// Penjual
Route::prefix('penjual')->middleware(['auth', 'cek.peran:Penjual'])->group(function () {
    Route::get('/dashboard', [PenjualController::class, 'dashboard'])->name('penjual.dashboard');
    Route::get('/pesanan-baru', [PenjualController::class, 'ambilPesananBaru'])->name('penjual.pesanan-baru');
    Route::put('/menu/{idMenu}/toggle', [PenjualController::class, 'toggleMenu'])->name('penjual.toggle-menu');
    Route::post('/menu', [PenjualController::class, 'simpanMenu'])->name('penjual.menu.simpan');
    Route::put('/menu/{idMenu}', [PenjualController::class, 'updateMenu'])->name('penjual.menu.update');

    Route::get('/penarikan', [PenjualController::class, 'halamanPenarikan'])->name('penjual.penarikan.index');
    Route::post('/penarikan', [PenjualController::class, 'ajukanPenarikan'])->name('penjual.penarikan.ajukan');
    
    Route::get('/pesanan-masuk', [PenjualController::class, 'pesananMasuk'])->name('penjual.pesanan-masuk');
    Route::get('/topup', [PenjualController::class, 'halamanTopup'])->name('penjual.topup.index');
    Route::post('/topup', [PenjualController::class, 'ajukanTopup'])->name('penjual.topup.ajukan');
    Route::delete('/menu/{idMenu}', [PenjualController::class, 'hapusMenu'])->name('penjual.menu.hapus');
    Route::delete('/foto-menu/{idFoto}', [PenjualController::class, 'hapusFotoMenu'])->name('penjual.foto-menu.hapus');
    Route::put('/pesanan/{idPesanan}/proses', [PenjualController::class, 'prosesPesanan'])->name('penjual.proses-pesanan');
    Route::put('/pesanan/{idPesanan}/siap', [PenjualController::class, 'tandaiSiapDiambil'])->name('penjual.siap-diambil');
});

// Kantin - Semua role bisa bertransaksi
Route::middleware(['auth', 'cek.kunci'])->group(function () {
    Route::get('/beranda', [SiswaController::class, 'beranda'])->name('siswa.beranda');
    Route::get('/semua-kantin', [SiswaController::class, 'semuaKantin'])->name('siswa.semua-kantin');
    Route::get('/kantin/{idKantin}', [SiswaController::class, 'lihatKantin'])->name('siswa.kantin');
    Route::get('/kantin/{idKantin}/menu', [SiswaController::class, 'lihatMenu'])->name('siswa.menu');
    Route::get('/menu/{idMenu}', [SiswaController::class, 'detailMenu'])->name('siswa.detail-menu');
    Route::get('/keranjang', [SiswaController::class, 'keranjang'])->name('siswa.keranjang');
    Route::get('/keranjang/data', [SiswaController::class, 'keranjangData'])->name('siswa.keranjang.data');
    Route::post('/keranjang/tambah', [SiswaController::class, 'tambahKeKeranjang'])->name('siswa.keranjang.tambah');
    Route::put('/keranjang/{idMenu}', [SiswaController::class, 'updateJumlahKeranjang'])->name('siswa.keranjang.update');
    Route::delete('/keranjang/{idMenu}', [SiswaController::class, 'hapusDariKeranjang'])->name('siswa.keranjang.hapus');
    Route::post('/checkout', [SiswaController::class, 'checkout'])->name('siswa.checkout');
    Route::get('/pesanan-saya', [SiswaController::class, 'pesananSaya'])->name('siswa.pesanan.saya');
    Route::get('/pesanan/{idPesanan}', [SiswaController::class, 'detailPesanan'])->name('siswa.pesanan.detail');
    Route::match(['put', 'post', 'get'], '/pesanan/{idPesanan}/klaim', [SiswaController::class, 'klaimPesanan'])->name('siswa.pesanan.klaim');
    Route::get('/radar-antrean', [SiswaController::class, 'radarAntrean'])->name('siswa.radar-antrean');
    Route::get('/leaderboard', [SiswaController::class, 'leaderboard'])->name('siswa.leaderboard');
    Route::post('/ulasan', [SiswaController::class, 'simpanUlasan'])->name('siswa.ulasan');
    Route::get('/profil', [SiswaController::class, 'profil'])->name('siswa.profil');
    Route::put('/profil', [SiswaController::class, 'updateProfil'])->name('siswa.profil.update');
    
    Route::get('/topup', [SiswaController::class, 'halamanTopup'])->name('siswa.topup.index');
    Route::post('/topup', [SiswaController::class, 'ajukanTopup'])->name('siswa.topup.ajukan');
});
