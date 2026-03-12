@extends('layouts.app')
@section('judul', 'Edit Pengguna - Jajanin')
@section('konten')
<div class="max-w-xl mx-auto">
    <a href="{{ route('admin.pengguna.index') }}" class="inline-flex items-center gap-1 text-sm text-green-600 hover:underline mb-4"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
    <h1 class="text-xl font-bold text-gray-800 mb-5">Edit Pengguna</h1>

    <form method="POST" action="{{ route('admin.pengguna.update', $pengguna->id_pengguna) }}" class="bg-white rounded-xl border border-gray-200 p-5 space-y-4">
        @csrf @method('PUT')
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $pengguna->nama_lengkap) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email', $pengguna->email) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kata Sandi Baru (kosongkan jika tidak diubah)</label>
            <input type="password" name="kata_sandi" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Peran</label>
            <select name="id_peran" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                @foreach($peran as $p)
                <option value="{{ $p->id_peran }}" {{ $pengguna->id_peran == $p->id_peran ? 'selected' : '' }}>{{ $p->nama_peran }}</option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kelas</label>
                <input type="text" name="kelas" value="{{ old('kelas', $pengguna->kelas) }}" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jurusan</label>
                <input type="text" name="jurusan" value="{{ old('jurusan', $pengguna->jurusan) }}" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Limit Harian (Rp)</label>
            <input type="number" name="limit_harian" value="{{ old('limit_harian', $pengguna->limit_harian) }}" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
        </div>
        <div class="flex gap-3">
            <button type="submit" class="bg-green-600 text-white px-6 py-2.5 rounded-lg font-medium text-sm hover:bg-green-700 transition"><i class="fa-solid fa-floppy-disk mr-1"></i> Update</button>
            <a href="{{ route('admin.pengguna.index') }}" class="bg-gray-100 text-gray-700 px-6 py-2.5 rounded-lg font-medium text-sm hover:bg-gray-200 transition">Batal</a>
        </div>
    </form>
</div>
@endsection
