@extends('layouts.app')
@section('judul', 'Riwayat Pesanan - Penjual')
@section('breadcrumb')
<a href="{{ route('penjual.dashboard') }}" class="text-green-600 hover:underline">Dashboard</a>
<i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
<span class="text-gray-700 font-medium">Riwayat Pesanan</span>
@endsection
@section('konten')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800"><i class="fa-solid fa-history mr-2 text-green-600"></i>Riwayat Pesanan Masuk</h1>
    <p class="text-sm text-gray-500 mt-1">Semua pesanan yang masuk ke kantin Anda</p>
</div>

{{-- Filter Form --}}
<div class="bg-white rounded-xl border border-gray-200 p-6 mb-6">
    <form method="GET" action="{{ route('penjual.pesanan-masuk') }}" class="space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            {{-- Search --}}
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Cari Nama Pembeli</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><i class="fa-solid fa-search text-xs"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama pembeli..."
                        class="w-full pl-9 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                </div>
            </div>

            {{-- Range Tanggal --}}
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Dari Tanggal</label>
                <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>

            {{-- Bulan/Tahun --}}
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Bulan</label>
                <select name="bulan"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                    <option value="">Semua Bulan</option>
                    @for($i = 1; $i <= 12; $i++)
                    <option value="{{ $i }}" {{ request('bulan') == $i ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::createFromFormat('m', $i)->format('F') }}
                    </option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Tahun</label>
                <select name="tahun"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                    <option value="">Semua Tahun</option>
                    @for($year = date('Y'); $year >= 2024; $year--)
                    <option value="{{ $year }}" {{ request('tahun') == $year ? 'selected' : '' }}>{{ $year }}</option>
                    @endfor
                </select>
            </div>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="px-6 py-2.5 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition text-sm">
                <i class="fa-solid fa-filter mr-1"></i> Filter
            </button>
            <a href="{{ route('penjual.pesanan-masuk') }}" class="px-6 py-2.5 bg-gray-200 text-gray-800 rounded-lg font-semibold hover:bg-gray-300 transition text-sm">
                <i class="fa-solid fa-redo mr-1"></i> Reset
            </a>
        </div>
    </form>
</div>

{{-- Pesanan List --}}
@if($pesanan->count() > 0)
<div class="space-y-3">
    @foreach($pesanan as $p)
    <div class="bg-white rounded-xl border border-gray-200 p-4 hover:shadow-md transition">
        <div class="flex items-start justify-between mb-3">
            <div class="flex-1">
                <h3 class="font-semibold text-gray-800">{{ $p->pengguna->nama_lengkap }}</h3>
                <p class="text-xs text-gray-500">{{ $p->pengguna->email }}</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ 
                $p->status_pesanan === 'Menunggu' ? 'bg-yellow-100 text-yellow-700' :
                ($p->status_pesanan === 'Diproses' ? 'bg-blue-100 text-blue-700' :
                ($p->status_pesanan === 'Siap Diambil' ? 'bg-green-100 text-green-700' :
                'bg-gray-100 text-gray-700'))
            }}">
                {{ $p->status_pesanan }}
            </span>
        </div>

        {{-- Detail Pesanan --}}
        <div class="bg-gray-50 rounded-lg p-3 mb-3">
            <p class="text-sm font-medium text-gray-800 mb-2">Pesanan:</p>
            <ul class="text-sm text-gray-700 space-y-1">
                @foreach($p->detailPesanan as $detail)
                <li><i class="fa-solid fa-check text-green-600 mr-2"></i>{{ $detail->menu->nama_menu }} x{{ $detail->jumlah }}</li>
                @endforeach
            </ul>
        </div>

        <div class="flex items-center justify-between text-sm">
            <div>
                <span class="text-gray-600">Total: </span>
                <span class="font-bold text-gray-800">Rp {{ number_format($p->total_harga, 0, ',', '.') }}</span>
            </div>
            <div class="text-right text-xs text-gray-500">
                {{ $p->waktu_pesan->format('d M Y H:i') }}
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Pagination --}}
<div class="mt-6">
    {{ $pesanan->links() }}
</div>
@else
<div class="bg-white rounded-xl border border-gray-200 p-12 text-center">
    <i class="fa-solid fa-inbox text-4xl text-gray-300 mb-3"></i>
    <p class="text-gray-500 font-medium">Belum ada pesanan masuk</p>
    <p class="text-xs text-gray-400 mt-1">Pesanan dari pembeli akan muncul di sini</p>
</div>
@endif
@endsection
