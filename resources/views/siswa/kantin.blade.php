@extends('layouts.app')
@section('judul', $kantin->nama_kantin . ' - Jajanin')
@section('breadcrumb')
<a href="{{ route('siswa.beranda') }}" class="text-green-600 hover:underline">Beranda</a>
<i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
<span class="text-gray-700 font-medium">{{ $kantin->nama_kantin }}</span>
@endsection
@section('konten')

<div class="mb-5">
    <h1 class="text-xl font-bold text-gray-800">{{ $kantin->nama_kantin }}</h1>
    <p class="text-gray-500 text-sm mt-1">{{ $kantin->deskripsi }}</p>
    @php
        $warna = $antreanAktif == 0 ? 'green' : ($antreanAktif <= 3 ? 'yellow' : 'red');
    @endphp
    <span class="inline-flex items-center gap-1 mt-2 px-2.5 py-1 rounded-full bg-{{ $warna }}-100 text-{{ $warna }}-700 text-xs font-semibold">
        <i class="fa-solid fa-circle text-[6px]"></i> {{ $antreanAktif }} antrean aktif
    </span>
</div>

{{-- Filter --}}
<div class="bg-white rounded-xl border border-gray-200 p-4 mb-5">
    <form method="GET" action="{{ route('siswa.kantin', $kantin->id_kantin) }}" class="space-y-4">
        {{-- Filter Jenis --}}
        <div class="flex gap-2 flex-wrap">
            <a href="{{ route('siswa.kantin', ['idKantin' => $kantin->id_kantin, 'search' => request('search'), 'sort' => request('sort')]) }}"
                class="px-4 py-2 rounded-lg text-sm font-medium border transition {{ !request('jenis') ? 'bg-green-600 text-white border-green-600' : 'bg-white text-gray-600 border-gray-200 hover:border-green-300' }}">
                <i class="fa-solid fa-utensils mr-1"></i> Semua
            </a>
            <a href="{{ route('siswa.kantin', ['idKantin' => $kantin->id_kantin, 'jenis' => 'Makanan', 'search' => request('search'), 'sort' => request('sort')]) }}"
                class="px-4 py-2 rounded-lg text-sm font-medium border transition {{ request('jenis') === 'Makanan' ? 'bg-orange-500 text-white border-orange-500' : 'bg-white text-gray-600 border-gray-200 hover:border-orange-300' }}">
                <i class="fa-solid fa-bowl-food mr-1"></i> Makanan
            </a>
            <a href="{{ route('siswa.kantin', ['idKantin' => $kantin->id_kantin, 'jenis' => 'Minuman', 'search' => request('search'), 'sort' => request('sort')]) }}"
                class="px-4 py-2 rounded-lg text-sm font-medium border transition {{ request('jenis') === 'Minuman' ? 'bg-blue-500 text-white border-blue-500' : 'bg-white text-gray-600 border-gray-200 hover:border-blue-300' }}">
                <i class="fa-solid fa-mug-hot mr-1"></i> Minuman
            </a>
        </div>

        {{-- Search & Sort --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><i class="fa-solid fa-search text-xs"></i></span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari menu..."
                    class="w-full pl-9 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>
            <select name="sort"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                <option value="newest" {{ request('sort') === 'newest' || !request('sort') ? 'selected' : '' }}>Terbaru Ditambah</option>
                <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>Terbanyak Dibeli</option>
                <option value="rating" {{ request('sort') === 'rating' ? 'selected' : '' }}>Rating Tertinggi</option>
                <option value="cheapest" {{ request('sort') === 'cheapest' ? 'selected' : '' }}>Termurah</option>
                <option value="expensive" {{ request('sort') === 'expensive' ? 'selected' : '' }}>Termahal</option>
            </select>
        </div>
        <input type="hidden" name="jenis" value="{{ request('jenis') }}">
        <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-semibold hover:bg-green-700 transition">
            <i class="fa-solid fa-filter mr-1"></i> Terapkan Filter
        </button>
    </form>
</div>

{{-- Menu Grid --}}
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
    @forelse($menu as $m)
    @php
        $rataRating = $m->ulasan->count() > 0 ? round($m->ulasan->avg('rating'), 1) : null;
        $fotoUtama = $m->fotoMenu->first();
    @endphp
    <a href="{{ route('siswa.detail-menu', $m->id_menu) }}" class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:border-green-400 hover:shadow-sm transition group">
        @if($fotoUtama)
        <div class="aspect-square bg-gray-100">
            <img src="{{ asset('storage/' . $fotoUtama->path_foto) }}" alt="{{ $m->nama_menu }}" class="w-full h-full object-cover">
        </div>
        @elseif($m->foto_menu)
        <div class="aspect-square bg-gray-100">
            <img src="{{ asset('storage/' . $m->foto_menu) }}" alt="{{ $m->nama_menu }}" class="w-full h-full object-cover">
        </div>
        @else
        <div class="aspect-square bg-green-50 flex items-center justify-center">
            <i class="fa-solid {{ $m->jenis_menu === 'Minuman' ? 'fa-mug-hot' : 'fa-bowl-food' }} text-3xl text-green-300"></i>
        </div>
        @endif
        <div class="p-3">
            <h3 class="font-semibold text-sm text-gray-800 group-hover:text-green-600 truncate">{{ $m->nama_menu }}</h3>
            <p class="text-xs text-gray-500 line-clamp-1 mt-0.5">{{ $m->deskripsi }}</p>
            <div class="flex items-center justify-between mt-2">
                <span class="text-sm font-bold text-green-600">Rp {{ number_format($m->harga, 0, ',', '.') }}</span>
                @if($rataRating)
                <span class="flex items-center gap-0.5 text-xs text-yellow-600 font-medium">
                    <i class="fa-solid fa-star text-[10px]"></i> {{ $rataRating }}
                </span>
                @endif
            </div>
        </div>
    </a>
    @empty
    <div class="col-span-full text-center py-12 text-gray-400">
        <i class="fa-solid fa-bowl-food text-3xl mb-2"></i>
        <p class="text-sm">Tidak ada menu tersedia</p>
    </div>
    @endforelse
</div>
@endsection
