@extends('layouts.app')
@section('judul', 'Aplikasi Terkunci - Jajanin')
@section('konten')
<div class="min-h-[70vh] flex items-center justify-center">
    <div class="text-center">
        <i class="fa-solid fa-lock text-5xl text-gray-300 mb-4"></i>
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Aplikasi Terkunci</h1>
        <p class="text-gray-500 mb-6">Akses ke kantin sedang dikunci oleh petugas.<br>Mohon tunggu hingga dibuka kembali.</p>
        <a href="{{ route('siswa.beranda') }}" class="text-green-600 hover:underline text-sm"><i class="fa-solid fa-rotate-right mr-1"></i>Coba lagi</a>
    </div>
</div>
@endsection
