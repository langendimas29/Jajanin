@extends('layouts.app')
@section('judul', 'Keranjang - Jajanin')
@section('breadcrumb')
<a href="{{ route('siswa.beranda') }}" class="text-green-600 hover:underline">Beranda</a>
<i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
<span class="text-gray-700 font-medium">Keranjang</span>
@endsection
@section('konten')
<h1 class="text-xl font-bold text-gray-800 mb-5"><i class="fa-solid fa-cart-shopping mr-2 text-green-600"></i>Keranjang Belanja</h1>

@if(count($items) > 0)
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <div class="lg:col-span-2 space-y-3">
        @foreach($items as $item)
        <div class="bg-white rounded-xl border border-gray-200 p-4 flex gap-3 items-center">
            @if($item['foto'])
            <img src="{{ asset('storage/' . $item['foto']) }}" class="w-16 h-16 rounded-lg object-cover flex-shrink-0">
            @else
            <div class="w-16 h-16 rounded-lg bg-green-50 flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-bowl-food text-green-300 text-lg"></i>
            </div>
            @endif
            <div class="min-w-0 flex-1">
                <h3 class="font-semibold text-gray-800 text-sm">{{ $item['menu']->nama_menu }}</h3>
                <p class="text-xs text-gray-500">{{ $item['menu']->kantin->nama_kantin }}</p>
                <p class="text-xs text-green-600 font-medium mt-0.5">Rp {{ number_format($item['menu']->harga, 0, ',', '.') }}</p>
                <div class="flex items-center gap-2 mt-2">
                    <label class="text-xs text-gray-600">Qty:</label>
                    <input type="number" id="qty-{{ $item['menu']->id_menu }}" value="{{ $item['jumlah'] }}" min="1" max="99" 
                        onchange="updateQty({{ $item['menu']->id_menu }}, this.value)"
                        class="w-12 px-2 py-1 border border-gray-300 rounded text-sm font-semibold text-center focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                </div>
            </div>
            <div class="flex flex-col items-end gap-2 ml-3">
                <span class="font-bold text-green-600 text-sm">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                <form method="POST" action="{{ route('siswa.keranjang.hapus', $item['menu']->id_menu) }}">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-red-400 hover:text-red-600 transition"><i class="fa-solid fa-trash text-sm"></i></button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    <div>
        <div class="bg-white rounded-xl border border-gray-200 p-5 sticky top-20">
            <h3 class="font-semibold text-gray-800 mb-3 text-sm">Ringkasan Pesanan</h3>
            <div class="flex justify-between text-sm text-gray-600 mb-2">
                <span>Saldo Anda</span>
                <span>Rp {{ number_format(Auth::user()->saldo, 0, ',', '.') }}</span>
            </div>
            @if(Auth::user()->limit_harian > 0 && $sisaLimit !== null)
            <div class="flex justify-between text-sm text-gray-600 mb-2">
                <span>Sisa Limit Harian</span>
                <span class="{{ $sisaLimit < $total ? 'text-red-600 font-medium' : 'text-green-600' }}">Rp {{ number_format($sisaLimit, 0, ',', '.') }}</span>
            </div>
            @endif
            <div class="flex justify-between font-bold text-base border-t border-gray-100 pt-3 mt-2">
                <span>Total</span>
                <span class="text-green-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>

            @php
                $limitTerlampaui = Auth::user()->limit_harian > 0 && $sisaLimit !== null && $total > $sisaLimit;
                $saldoKurang = Auth::user()->saldo < $total;
                $tidakBisa = $limitTerlampaui || $saldoKurang;
            @endphp

            @if($limitTerlampaui)
            <p class="text-xs text-red-500 mt-2"><i class="fa-solid fa-exclamation-triangle mr-1"></i>Total melebihi sisa limit harian Anda</p>
            @endif

            <form method="POST" action="{{ route('siswa.checkout') }}" class="mt-4">
                @csrf
                <button type="submit" class="w-full py-3 rounded-xl font-semibold text-sm transition {{ $tidakBisa ? 'bg-gray-300 text-gray-500 cursor-not-allowed' : 'bg-green-600 text-white hover:bg-green-700' }}"
                    {{ $tidakBisa ? 'disabled' : '' }}>
                    {{ $saldoKurang ? 'Saldo Tidak Cukup' : ($limitTerlampaui ? 'Melebihi Limit Harian' : 'Bayar & Pesan Sekarang') }}
                </button>
            </form>
        </div>

        @if($rekomendasi->count() > 0)
        <div class="mt-4 bg-white rounded-xl border border-gray-200 p-5">
            <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3"><i class="fa-solid fa-wand-magic-sparkles mr-1"></i>Cobain juga</h4>
            @foreach($rekomendasi as $r)
            <div class="flex justify-between items-center py-2 border-b border-gray-100 last:border-0">
                <div>
                    <p class="text-sm font-medium text-gray-700">{{ $r->nama_menu }}</p>
                    <p class="text-xs text-gray-400">{{ $r->kantin->nama_kantin }}</p>
                </div>
                <span class="text-sm font-semibold text-green-600">Rp {{ number_format($r->harga, 0, ',', '.') }}</span>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>
@else
<div class="text-center py-16">
    <i class="fa-solid fa-cart-shopping text-4xl text-gray-300 mb-3"></i>
    <p class="text-gray-500 mb-4">Keranjang masih kosong</p>
    <a href="{{ route('siswa.beranda') }}" class="bg-green-600 text-white px-6 py-2.5 rounded-lg text-sm font-medium hover:bg-green-700 transition">Mulai Belanja</a>
</div>
@endif
@endsection
