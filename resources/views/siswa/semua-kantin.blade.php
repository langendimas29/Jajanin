@extends('layouts.app')
@section('judul', 'Semua Kantin - Jajanin')
@section('breadcrumb')
<a href="{{ route('siswa.beranda') }}" class="text-green-600 hover:underline">Beranda</a>
<i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
<span class="text-gray-700 font-medium">Semua Kantin</span>
@endsection
@section('konten')
<h1 class="text-xl font-bold text-gray-800 mb-4"><i class="fa-solid fa-store mr-2 text-green-600"></i>Semua Kantin</h1>

{{-- Search & Filters --}}
<form method="GET" action="{{ route('siswa.semua-kantin') }}" class="mb-5 space-y-3">
    <div class="relative">
        <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari menu..." class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-1 focus:ring-green-500 focus:border-green-500 outline-none bg-white">
    </div>
    <div class="flex gap-2 flex-wrap">
        <select name="kategori" onchange="this.form.submit()" class="px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white focus:ring-1 focus:ring-green-500 outline-none">
            <option value="">Semua Kategori</option>
            @foreach($kategoriList as $kat)
            <option value="{{ $kat->id_kategori }}" {{ request('kategori') == $kat->id_kategori ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
            @endforeach
        </select>
        <select name="jenis" onchange="this.form.submit()" class="px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white focus:ring-1 focus:ring-green-500 outline-none">
            <option value="">Semua Jenis</option>
            <option value="Makanan" {{ request('jenis') == 'Makanan' ? 'selected' : '' }}>Makanan</option>
            <option value="Minuman" {{ request('jenis') == 'Minuman' ? 'selected' : '' }}>Minuman</option>
        </select>
        <select name="urutan" onchange="this.form.submit()" class="px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white focus:ring-1 focus:ring-green-500 outline-none">
            <option value="terbaru" {{ request('urutan') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
            <option value="termurah" {{ request('urutan') == 'termurah' ? 'selected' : '' }}>Termurah</option>
            <option value="terlaris" {{ request('urutan') == 'terlaris' ? 'selected' : '' }}>Terlaris</option>
            <option value="rating" {{ request('urutan') == 'rating' ? 'selected' : '' }}>Rating Tertinggi</option>
        </select>
        @if(request('cari') || request('kategori') || request('urutan') || request('jenis'))
        <a href="{{ route('siswa.semua-kantin') }}" class="px-3 py-2 text-sm text-red-600 border border-red-200 rounded-lg hover:bg-red-50 transition"><i class="fa-solid fa-xmark mr-1"></i>Reset</a>
        @endif
    </div>
</form>

{{-- Menu dikelompokkan per Kantin --}}
@forelse($menuPerKantin as $namaKantin => $menus)
<div class="mb-8">
    <h2 class="text-lg font-bold text-gray-800 mb-3"><i class="fa-solid fa-store text-green-600 mr-2"></i>{{ $namaKantin }}</h2>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
        @foreach($menus as $m)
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
                <div class="flex items-center gap-1.5 mt-0.5">
                    <span class="text-[10px] px-1.5 py-0.5 rounded-full {{ $m->jenis_menu === 'Minuman' ? 'bg-blue-50 text-blue-600' : 'bg-orange-50 text-orange-600' }}">{{ $m->jenis_menu }}</span>
                    @if($m->kategori)
                    <span class="text-[10px] text-green-600"><i class="fa-solid fa-tag text-[8px] mr-0.5"></i>{{ $m->kategori->nama_kategori }}</span>
                    @endif
                </div>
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
        @endforeach
    </div>
</div>
@empty
<div class="text-center py-16 text-gray-400">
    <i class="fa-solid fa-store text-4xl mb-3"></i>
    <p class="text-sm">Tidak ada menu ditemukan</p>
</div>
@endforelse
@endsection
