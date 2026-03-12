@extends('layouts.app')
@section('judul', 'Tambah Kantin - Jajanin')
@section('konten')
<div class="max-w-xl mx-auto">
    <a href="{{ route('admin.kantin.index') }}" class="inline-flex items-center gap-1 text-sm text-green-600 hover:underline mb-4"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
    <h1 class="text-xl font-bold text-gray-800 mb-5">Tambah Kantin</h1>

    <form method="POST" action="{{ route('admin.kantin.simpan') }}" class="bg-white rounded-xl border border-gray-200 p-5 space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Penjual</label>
            <select name="id_pengguna" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                <option value="">Pilih Penjual</option>
                @foreach($penjual as $p)
                <option value="{{ $p->id_pengguna }}">{{ $p->nama_lengkap }} ({{ $p->email }})</option>
                @endforeach
            </select>
            @if($penjual->isEmpty())
            <p class="text-xs text-red-500 mt-1">Tidak ada penjual yang belum memiliki kantin. Tambahkan akun penjual terlebih dahulu.</p>
            @endif
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kantin</label>
            <input type="text" name="nama_kantin" value="{{ old('nama_kantin') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
            <textarea name="deskripsi" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">{{ old('deskripsi') }}</textarea>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="bg-green-600 text-white px-6 py-2.5 rounded-lg font-medium text-sm hover:bg-green-700 transition"><i class="fa-solid fa-floppy-disk mr-1"></i> Simpan</button>
            <a href="{{ route('admin.kantin.index') }}" class="bg-gray-100 text-gray-700 px-6 py-2.5 rounded-lg font-medium text-sm hover:bg-gray-200 transition">Batal</a>
        </div>
    </form>
</div>
@endsection
