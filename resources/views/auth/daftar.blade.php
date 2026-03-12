@extends('layouts.app')
@section('judul', 'Daftar - Jajanin')
@section('konten')
<div class="min-h-[80vh] flex items-center justify-center">
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-200 w-full max-w-md">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-green-600 rounded-2xl flex items-center justify-center mx-auto mb-3">
                <i class="fa-solid fa-utensils text-white text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-gray-800">Jajanin</h1>
            <p class="text-gray-500 text-sm mt-1">Buat akun baru Anda</p>
        </div>

        <form method="POST" action="{{ route('daftar.proses') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><i class="fa-solid fa-user text-sm"></i></span>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required
                        class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-1 focus:ring-green-500 focus:border-green-500 outline-none transition"
                        placeholder="Nama lengkap Anda">
                </div>
                @error('nama_lengkap')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><i class="fa-solid fa-envelope text-sm"></i></span>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-1 focus:ring-green-500 focus:border-green-500 outline-none transition"
                        placeholder="email@jajanin.com">
                </div>
                @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kata Sandi</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><i class="fa-solid fa-lock text-sm"></i></span>
                    <input type="password" name="kata_sandi" required
                        class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-1 focus:ring-green-500 focus:border-green-500 outline-none transition"
                        placeholder="Minimal 6 karakter">
                </div>
                @error('kata_sandi')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Kata Sandi</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><i class="fa-solid fa-lock text-sm"></i></span>
                    <input type="password" name="kata_sandi_confirmation" required
                        class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-1 focus:ring-green-500 focus:border-green-500 outline-none transition"
                        placeholder="Konfirmasi kata sandi">
                </div>
            </div>
            <p class="text-xs text-gray-500 mt-3">Akun Anda akan dibuat dengan role <strong>Siswa</strong></p>
            <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-xl font-semibold text-sm hover:bg-green-700 transition">
                <i class="fa-solid fa-user-plus mr-1"></i> Daftar
            </button>
        </form>

        <div class="mt-6 pt-6 border-t border-gray-100">
            <p class="text-center text-sm text-gray-600">Sudah punya akun? <a href="{{ route('login') }}" class="text-green-600 font-semibold hover:underline">Masuk di sini</a></p>
        </div>
    </div>
</div>
@endsection
