@extends('layouts.app')
@section('judul', 'Top Up Saldo - Penjual')
@section('breadcrumb')
<a href="{{ route('penjual.dashboard') }}" class="text-green-600 hover:underline">Dashboard</a>
<i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
<span class="text-gray-700 font-medium">Top Up Saldo</span>
@endsection
@section('konten')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800"><i class="fa-solid fa-plus-circle mr-2 text-green-600"></i>Top Up Saldo</h1>
    <p class="text-sm text-gray-500 mt-1">Ajukan permohonan top up saldo Anda</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Form Top Up --}}
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-5">Ajukan Top Up</h2>
            
            <form method="POST" action="{{ route('penjual.topup.ajukan') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Top Up (Rp)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-bold">Rp</span>
                        <input type="number" name="jumlah_topup" min="10000" step="1000" value="{{ old('jumlah_topup') }}" required
                            class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none"
                            placeholder="Minimun Rp 10.000">
                    </div>
                    @error('jumlah_topup')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    <p class="text-xs text-gray-500 mt-1">Minimum top up adalah Rp 10.000</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bukti Transfer</label>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center cursor-pointer hover:border-green-500 hover:bg-green-50 transition" onclick="document.getElementById('buktiTransfer').click()">
                        <input type="file" id="buktiTransfer" name="bukti_transfer" accept="image/*" required hidden
                            onchange="updateFileName(this)">
                        <i class="fa-solid fa-cloud-arrow-up text-3xl text-gray-400 mb-2"></i>
                        <p class="text-sm font-medium text-gray-700" id="fileName">Klik atau drag file ke sini</p>
                        <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF (Max 2MB)</p>
                    </div>
                    @error('bukti_transfer')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition">
                    <i class="fa-solid fa-paper-plane mr-1"></i> Ajukan Top Up
                </button>
            </form>
        </div>
    </div>

    {{-- Info Box --}}
    <div>
        <div class="bg-green-50 border border-green-200 rounded-xl p-5">
            <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-wallet text-green-600"></i> Saldo Saat Ini
            </h3>
            <div class="text-3xl font-bold text-green-600 mb-4">
                Rp {{ number_format($penjual->saldo, 0, ',', '.') }}
            </div>
            <div class="bg-white rounded-lg p-4 space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-600">Status Akun:</span>
                    <span class="font-semibold text-green-600">Aktif</span>
                </div>
                <div class="border-t border-gray-100 pt-3">
                    <p class="text-xs text-gray-500">Masukkan jumlah yang ingin di-top up dan sertakan bukti transfer dari bank atau dompet digital Anda.</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Riwayat Top Up --}}
<div class="mt-8">
    <h2 class="text-lg font-bold text-gray-800 mb-4"><i class="fa-solid fa-history mr-2 text-green-600"></i>Riwayat Top Up</h2>
    
    @if($riwayatTopup->count() > 0)
    <div class="space-y-3">
        @foreach($riwayatTopup as $topup)
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h3 class="font-semibold text-gray-800">Rp {{ number_format($topup->jumlah_topup, 0, ',', '.') }}</h3>
                    <p class="text-xs text-gray-500">{{ $topup->tanggal_permohonan->format('d M Y H:i') }}</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ 
                    $topup->status === 'Pending' ? 'bg-yellow-100 text-yellow-700' :
                    ($topup->status === 'Disetujui' ? 'bg-green-100 text-green-700' :
                    'bg-red-100 text-red-700')
                }}">
                    {{ $topup->status }}
                </span>
            </div>

            @if($topup->status === 'Ditolak' && $topup->keterangan_tolak)
            <div class="bg-red-50 border border-red-200 rounded-lg p-3 mt-2 text-sm text-red-700">
                <strong>Alasan Penolakan:</strong> {{ $topup->keterangan_tolak }}
            </div>
            @endif

            @if($topup->bukti_transfer)
            <p class="text-xs text-gray-500 mt-2">
                <i class="fa-solid fa-file-image mr-1"></i>
                <a href="{{ asset('storage/' . $topup->bukti_transfer) }}" target="_blank" class="text-green-600 hover:underline">
                    Lihat Bukti Transfer
                </a>
            </p>
            @endif
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $riwayatTopup->links() }}
    </div>
    @else
    <div class="bg-white rounded-xl border border-gray-200 p-12 text-center">
        <i class="fa-solid fa-inbox text-4xl text-gray-300 mb-3"></i>
        <p class="text-gray-500 font-medium">Belum ada riwayat top up</p>
        <p class="text-xs text-gray-400 mt-1">Ajukan top up saldo untuk melihat riwayat di sini</p>
    </div>
    @endif
</div>

<script>
    function updateFileName(input) {
        const fileName = document.getElementById('fileName');
        if (input.files && input.files[0]) {
            fileName.textContent = input.files[0].name;
        }
    }
</script>
@endsection
