@extends('layouts.app')
@section('judul', 'Leaderboard - Jajanin')
@section('breadcrumb')
<a href="{{ route('siswa.beranda') }}" class="text-green-600 hover:underline">Beranda</a>
<i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
<span class="text-gray-700 font-medium">Leaderboard</span>
@endsection
@section('konten')
<h1 class="text-xl font-bold text-gray-800 mb-1"><i class="fa-solid fa-trophy mr-2 text-green-600"></i>Leaderboard Food Explorer</h1>
<p class="text-sm text-gray-500 mb-5">Siapa yang paling banyak menjelajahi kantin?</p>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="divide-y divide-gray-100">
        @forelse($leaderboard as $index => $siswa)
        <div class="flex items-center px-4 py-3.5 {{ $index < 3 ? 'bg-green-50' : '' }}">
            <div class="w-10 text-center">
                @if($index === 0)
                <i class="fa-solid fa-trophy text-xl text-yellow-500"></i>
                @elseif($index === 1)
                <i class="fa-solid fa-medal text-xl text-gray-400"></i>
                @elseif($index === 2)
                <i class="fa-solid fa-medal text-xl text-amber-700"></i>
                @else
                <span class="text-lg font-bold text-gray-400">{{ $index + 1 }}</span>
                @endif
            </div>
            <div class="flex items-center gap-3 flex-1 ml-2">
                @if($siswa->foto_profil)
                <img src="{{ asset('storage/' . $siswa->foto_profil) }}" class="w-9 h-9 rounded-full object-cover">
                @else
                <div class="w-9 h-9 rounded-full bg-green-600 flex items-center justify-center">
                    <span class="text-white text-xs font-bold">{{ strtoupper(substr($siswa->nama_lengkap, 0, 1)) }}</span>
                </div>
                @endif
                <div>
                    <p class="font-semibold text-sm text-gray-800">{{ $siswa->nama_lengkap }}</p>
                    <p class="text-xs text-gray-500">{{ $siswa->kelas }} {{ $siswa->jurusan }}</p>
                </div>
            </div>
            <div class="text-right">
                <span class="bg-green-100 text-green-700 px-2.5 py-1 rounded-full text-xs font-bold border border-green-200">
                    {{ $siswa->jumlah_kantin_dikunjungi }} kantin
                </span>
            </div>
        </div>
        @empty
        <div class="text-center py-12 text-gray-400 text-sm">Belum ada data</div>
        @endforelse
    </div>
</div>
@endsection
