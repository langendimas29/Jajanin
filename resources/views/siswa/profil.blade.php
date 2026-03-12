@extends('layouts.app')
@section('judul', 'Profil - Jajanin')
@section('breadcrumb')
<a href="{{ route('siswa.beranda') }}" class="text-green-600 hover:underline">Beranda</a>
<i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
<span class="text-gray-700 font-medium">Profil</span>
@endsection
@section('konten')
<h1 class="text-xl font-bold text-gray-800 mb-5"><i class="fa-solid fa-user mr-2 text-green-600"></i>Profil Saya</h1>

<div class="max-w-lg mx-auto">
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex items-center gap-4 mb-5">
            @if(Auth::user()->foto_profil)
            <img src="{{ asset('storage/' . Auth::user()->foto_profil) }}" class="w-20 h-20 rounded-full object-cover border-2 border-green-200">
            @else
            <div class="w-20 h-20 rounded-full bg-green-600 flex items-center justify-center border-2 border-green-200">
                <span class="text-white text-2xl font-bold">{{ strtoupper(substr(Auth::user()->nama_lengkap, 0, 1)) }}</span>
            </div>
            @endif
            <div>
                <h2 class="font-bold text-gray-800 text-lg">{{ Auth::user()->nama_lengkap }}</h2>
                <p class="text-sm text-gray-500">{{ Auth::user()->email }}</p>
                <p class="text-xs text-gray-400 mt-0.5">{{ Auth::user()->peran->nama_peran }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('siswa.profil.update') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Foto Profil</label>
                <input type="file" name="foto_profil" accept="image/*"
                    class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-green-50 file:text-green-700 hover:file:bg-green-100 transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="{{ Auth::user()->nama_lengkap }}" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-1 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>
            @if(Auth::user()->apakahSiswa())
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kelas <span class="text-red-500">*</span></label>
                <select name="id_kelas" {{ Auth::user()->profil_sudah_diisi ? 'disabled' : 'required' }}
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-1 focus:ring-green-500 focus:border-green-500 outline-none">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($kelas as $k)
                    <option value="{{ $k->id_kelas }}" {{ Auth::user()->id_kelas === $k->id_kelas ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
                @if(!Auth::user()->profil_sudah_diisi)
                <p class="text-xs text-blue-500 mt-1"><i class="fa-solid fa-info-circle mr-1"></i>Anda hanya bisa mengisi kelas sekali saja</p>
                @else
                <p class="text-xs text-gray-400 mt-1"><i class="fa-solid fa-check-circle mr-1 text-green-600"></i>Profil sudah selesai diisi</p>
                @endif
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jurusan <span class="text-red-500">*</span></label>
                <select name="id_jurusan" {{ Auth::user()->profil_sudah_diisi ? 'disabled' : 'required' }}
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-1 focus:ring-green-500 focus:border-green-500 outline-none">
                    <option value="">-- Pilih Jurusan --</option>
                    @foreach($jurusan as $j)
                    <option value="{{ $j->id_jurusan }}" {{ Auth::user()->id_jurusan === $j->id_jurusan ? 'selected' : '' }}>{{ $j->nama_jurusan }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Limit Harian (Rp) <span class="text-xs text-gray-400 font-normal">maks 50.000</span></label>
                <input type="number" name="limit_harian" value="{{ Auth::user()->limit_harian ?? 0 }}" min="0" max="50000"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-1 focus:ring-green-500 focus:border-green-500 outline-none"
                    {{ Auth::user()->limit_terakhir_diubah && Auth::user()->limit_terakhir_diubah->diffInHours(now()) < 24 ? 'disabled' : '' }}>
                @if(Auth::user()->limit_terakhir_diubah && Auth::user()->limit_terakhir_diubah->diffInHours(now()) < 24)
                @php $sisaJam = (int) ceil(24 - Auth::user()->limit_terakhir_diubah->floatDiffInHours(now())); @endphp
                <p class="text-xs text-orange-500 mt-1"><i class="fa-solid fa-clock mr-1"></i>Dapat diubah lagi dalam {{ $sisaJam }} jam</p>
                @else
                <p class="text-xs text-gray-400 mt-1">Limit harian hanya dapat diubah 1x setiap 24 jam</p>
                @endif
            </div>
            @endif
            <button type="submit" class="w-full bg-green-600 text-white py-2.5 rounded-lg font-semibold text-sm hover:bg-green-700 transition">
                <i class="fa-solid fa-floppy-disk mr-1"></i> Simpan Perubahan
            </button>
        </form>
    </div>
</div>
@endsection
