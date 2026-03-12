@extends('layouts.app')
@section('judul', 'Dashboard Admin - Jajanin')
@section('konten')
<div class="mb-5">
    <h1 class="text-xl font-bold text-gray-800">Dashboard Admin</h1>
    <p class="text-gray-500 text-sm">Selamat datang, {{ Auth::user()->nama_lengkap }}</p>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-6">
    <div class="bg-white rounded-xl p-4 border border-gray-200">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center"><i class="fa-solid fa-money-bill-wave text-green-600"></i></div>
            <div>
                <p class="text-xs text-gray-500">Transaksi Hari Ini</p>
                <p class="text-lg font-bold text-gray-800">Rp {{ number_format($totalTransaksiHarian, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl p-4 border border-gray-200">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center"><i class="fa-solid fa-clipboard-list text-blue-600"></i></div>
            <div>
                <p class="text-xs text-gray-500">Pesanan Hari Ini</p>
                <p class="text-lg font-bold text-gray-800">{{ $jumlahPesananHarian }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl p-4 border border-gray-200">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-purple-50 rounded-lg flex items-center justify-center"><i class="fa-solid fa-users text-purple-600"></i></div>
            <div>
                <p class="text-xs text-gray-500">Total Pengguna</p>
                <p class="text-lg font-bold text-gray-800">{{ $jumlahPengguna }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl p-4 border border-gray-200">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-orange-50 rounded-lg flex items-center justify-center"><i class="fa-solid fa-store text-orange-600"></i></div>
            <div>
                <p class="text-xs text-gray-500">Jumlah Kantin</p>
                <p class="text-lg font-bold text-gray-800">{{ $jumlahKantin }}</p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
    <a href="{{ route('admin.pengguna.index') }}" class="bg-white rounded-xl p-5 border border-gray-200 hover:border-green-400 transition group">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center group-hover:bg-green-100 transition">
                <i class="fa-solid fa-users-gear text-green-600 text-xl"></i>
            </div>
            <div>
                <p class="font-semibold text-gray-800 group-hover:text-green-600 transition">Manajemen Pengguna</p>
                <p class="text-xs text-gray-500">Kelola semua akun pengguna sistem</p>
            </div>
        </div>
    </a>
    <a href="{{ route('admin.kantin.index') }}" class="bg-white rounded-xl p-5 border border-gray-200 hover:border-green-400 transition group">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center group-hover:bg-green-100 transition">
                <i class="fa-solid fa-store text-green-600 text-xl"></i>
            </div>
            <div>
                <p class="font-semibold text-gray-800 group-hover:text-green-600 transition">Manajemen Kantin</p>
                <p class="text-xs text-gray-500">Kelola daftar kantin dan penjual</p>
            </div>
        </div>
    </a>
    <a href="{{ route('admin.kategori.index') }}" class="bg-white rounded-xl p-5 border border-gray-200 hover:border-green-400 transition group">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center group-hover:bg-green-100 transition">
                <i class="fa-solid fa-tags text-green-600 text-xl"></i>
            </div>
            <div>
                <p class="font-semibold text-gray-800 group-hover:text-green-600 transition">Kategori Menu</p>
                <p class="text-xs text-gray-500">Kelola kategori makanan & minuman</p>
            </div>
        </div>
    </a>
</div>
@endsection
