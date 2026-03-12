@extends('layouts.app')
@section('judul', 'Login - Jajanin')
@section('konten')
<div class="min-h-[80vh] flex items-center justify-center">
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-200 w-full max-w-md">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-green-600 rounded-2xl flex items-center justify-center mx-auto mb-3">
                <i class="fa-solid fa-utensils text-white text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-gray-800">Jajanin</h1>
            <p class="text-gray-500 text-sm mt-1">Masuk ke akun Anda</p>
        </div>

        <form method="POST" action="{{ route('login.proses') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><i class="fa-solid fa-envelope text-sm"></i></span>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-1 focus:ring-green-500 focus:border-green-500 outline-none transition"
                        placeholder="email@jajanin.com">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kata Sandi</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><i class="fa-solid fa-lock text-sm"></i></span>
                    <input type="password" name="kata_sandi" required
                        class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-1 focus:ring-green-500 focus:border-green-500 outline-none transition"
                        placeholder="Masukkan kata sandi">
                </div>
            </div>
            <div class="flex items-center">
                <input type="checkbox" name="ingat_saya" id="ingat_saya" class="rounded text-green-600 border-gray-300">
                <label for="ingat_saya" class="ml-2 text-sm text-gray-600">Ingat saya</label>
            </div>
            <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-xl font-semibold text-sm hover:bg-green-700 transition">
                <i class="fa-solid fa-right-to-bracket mr-1"></i> Masuk
            </button>
        </form>

        <div class="mt-6 pt-6 border-t border-gray-100">
            <p class="text-center text-sm text-gray-600">Belum punya akun? <a href="{{ route('daftar') }}" class="text-green-600 font-semibold hover:underline">Daftar di sini</a></p>
        </div>
    </div>
</div>
@endsection
