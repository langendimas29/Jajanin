<?php

namespace Database\Seeders;

use App\Models\Kantin;
use App\Models\Kategori;
use App\Models\Kelas;
use App\Models\Jurusan;
use App\Models\Menu;
use App\Models\PengaturanSistem;
use App\Models\Pengguna;
use App\Models\Peran;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Kelas
        $kelasX = Kelas::create(['nama_kelas' => 'X RPL 1']);
        $kelasXa = Kelas::create(['nama_kelas' => 'X RPL 2']);
        $kelasXb = Kelas::create(['nama_kelas' => 'XI RPL 1']);
        $kelasXIII = Kelas::create(['nama_kelas' => 'XII RPL 1']);

        // Create Jurusan
        $jurusanRPL = Jurusan::create(['nama_jurusan' => 'Rekayasa Perangkat Lunak']);
        $jurusanTKJ = Jurusan::create(['nama_jurusan' => 'Teknik Komputer Jaringan']);
        $jurusanMM = Jurusan::create(['nama_jurusan' => 'Multimedia']);

        $peranAdmin = Peran::create(['nama_peran' => 'Admin']);
        $peranPetugas = Peran::create(['nama_peran' => 'Petugas Kantin']);
        $peranGuru = Peran::create(['nama_peran' => 'Guru']);
        $peranPenjual = Peran::create(['nama_peran' => 'Penjual']);
        $peranSiswa = Peran::create(['nama_peran' => 'Siswa']);

        Pengguna::create([
            'id_peran' => $peranAdmin->id_peran,
            'nama_lengkap' => 'Administrator',
            'email' => 'admin@jajanin.com',
            'kata_sandi' => Hash::make('password'),
        ]);

        Pengguna::create([
            'id_peran' => $peranPetugas->id_peran,
            'nama_lengkap' => 'Budi Petugas',
            'email' => 'petugas@jajanin.com',
            'kata_sandi' => Hash::make('password'),
        ]);

        Pengguna::create([
            'id_peran' => $peranGuru->id_peran,
            'nama_lengkap' => 'Ibu Sari Guru',
            'email' => 'guru@jajanin.com',
            'kata_sandi' => Hash::make('password'),
            'saldo' => 100000,
        ]);

        $penjual = Pengguna::create([
            'id_peran' => $peranPenjual->id_peran,
            'nama_lengkap' => 'Pak Joko Penjual',
            'email' => 'penjual@jajanin.com',
            'kata_sandi' => Hash::make('password'),
        ]);

        Pengguna::create([
            'id_peran' => $peranSiswa->id_peran,
            'nama_lengkap' => 'Andi Siswa',
            'email' => 'siswa@jajanin.com',
            'kata_sandi' => Hash::make('password'),
            'saldo' => 50000,
            'limit_harian' => 25000,
            'id_kelas' => $kelasXIII->id_kelas,
            'id_jurusan' => $jurusanRPL->id_jurusan,
            'profil_sudah_diisi' => true,
        ]);

        // Kategori
        $katMakanan = Kategori::create(['nama_kategori' => 'Makanan Berat']);
        $katMinuman = Kategori::create(['nama_kategori' => 'Minuman']);
        Kategori::create(['nama_kategori' => 'Snack']);
        Kategori::create(['nama_kategori' => 'Dessert']);

        $kantin = Kantin::create([
            'id_pengguna' => $penjual->id_pengguna,
            'nama_kantin' => 'Kantin Pak Joko',
            'deskripsi' => 'Menyediakan aneka makanan dan minuman lezat.',
            'status_buka' => true,
        ]);

        Menu::create([
            'id_kantin' => $kantin->id_kantin,
            'id_kategori' => $katMakanan->id_kategori,
            'nama_menu' => 'Nasi Goreng Spesial',
            'deskripsi' => 'Nasi goreng dengan telur, ayam, dan sayuran segar.',
            'harga' => 15000,
            'status_tersedia' => true,
            'jenis_menu' => 'Makanan',
        ]);

        Menu::create([
            'id_kantin' => $kantin->id_kantin,
            'id_kategori' => $katMinuman->id_kategori,
            'nama_menu' => 'Es Teh Manis',
            'deskripsi' => 'Teh manis dingin yang menyegarkan.',
            'harga' => 5000,
            'status_tersedia' => true,
            'jenis_menu' => 'Minuman',
        ]);

        PengaturanSistem::create([
            'nama_pengaturan' => 'status_kunci_global',
            'nilai_pengaturan' => '0',
        ]);
    }
}
