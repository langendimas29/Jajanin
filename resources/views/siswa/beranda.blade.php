@extends('layouts.app')
@section('judul', 'Beranda - Jajanin')
@section('konten')
<div class="mb-5">
    <h1 class="text-xl font-bold text-gray-800">Halo, {{ Auth::user()->nama_lengkap }}!</h1>
    <p class="text-gray-500 text-sm">Mau jajan apa hari ini?</p>
</div>

{{-- Radar Antrean --}}
<div class="mb-6">
    <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3"><i class="fa-solid fa-signal mr-1"></i>Radar Antrean</h2>
    <div class="flex gap-3 overflow-x-auto pb-2 -mx-4 px-4" id="radarAntrean">
        @foreach($kantinList as $k)
        <div class="flex-shrink-0 bg-white rounded-xl border border-gray-200 px-4 py-3 min-w-[140px]">
            <p class="text-sm font-medium text-gray-800 truncate">{{ $k->nama_kantin }}</p>
            @php
                $antrean = $k->antrean_aktif;
                $warna = $antrean == 0 ? 'green' : ($antrean <= 3 ? 'yellow' : 'red');
            @endphp
            <span class="inline-flex items-center gap-1 mt-1.5 px-2 py-0.5 text-xs rounded-full bg-{{ $warna }}-100 text-{{ $warna }}-700 font-semibold">
                <i class="fa-solid fa-circle text-[6px]"></i> {{ $antrean }} antrean
            </span>
        </div>
        @endforeach
    </div>
</div>

{{-- Daftar Kantin --}}
<div class="mb-6">
    <div class="flex justify-between items-center mb-3">
        <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wide"><i class="fa-solid fa-store mr-1"></i>Kantin Tersedia</h2>
        <a href="{{ route('siswa.semua-kantin') }}" class="text-sm text-green-600 font-medium hover:underline">Lihat Semua Kantin <i class="fa-solid fa-arrow-right text-xs ml-0.5"></i></a>
    </div>
    <div class="flex gap-3 overflow-x-auto pb-2 -mx-4 px-4">
        @foreach($kantinList as $k)
        <a href="{{ route('siswa.kantin', $k->id_kantin) }}" class="flex-shrink-0 bg-white rounded-xl border border-gray-200 px-4 py-3 min-w-[180px] hover:border-green-400 hover:shadow-sm transition group">
            <h3 class="font-semibold text-sm text-gray-800 group-hover:text-green-600 truncate">{{ $k->nama_kantin }}</h3>
            <p class="text-xs text-gray-500 line-clamp-1 mt-0.5">{{ $k->deskripsi }}</p>
            <p class="text-xs text-green-600 mt-2 font-medium">{{ $k->menu->count() }} menu <i class="fa-solid fa-arrow-right ml-0.5"></i></p>
        </a>
        @endforeach
    </div>
</div>
@endsection
