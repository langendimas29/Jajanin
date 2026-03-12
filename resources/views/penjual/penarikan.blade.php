@extends('layouts.app')
@section('judul', 'Penarikan Saldo - Jajanin')
@section('konten')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Ajukan Penarikan</h2>
        
        <div class="mb-6 p-4 bg-green-50 rounded-lg border border-green-100 dark:bg-gray-800 dark:border-gray-700">
            <p class="text-gray-600 dark:text-gray-400 text-sm">Saldo Saat Ini</p>
            <p class="text-3xl font-bold text-green-600">Rp {{ number_format(Auth::user()->saldo, 0, ',', '.') }}</p>
            <p class="text-gray-400 text-xs mt-1">Dapat dicairkan kapan saja</p>
        </div>

        <div class="mb-6 p-4 bg-yellow-50 rounded-lg border border-yellow-100 dark:bg-gray-800 dark:border-gray-700">
            <p class="text-gray-600 dark:text-gray-400 text-sm">Tagihan Margin Aplikasi</p>
            <p class="text-xl font-bold text-yellow-600">Rp {{ number_format($kantin->tagihan_margin, 0, ',', '.') }}</p>
            <p class="text-gray-400 text-xs mt-1">Biaya ini akan dipotong saat penarikan saldo.</p>
        </div>

        <form action="{{ route('penjual.penarikan.ajukan') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="jumlah" class="block text-sm font-medium text-gray-700 mb-1">Jumlah Penarikan (Rp)</label>
                <input type="number" name="jumlah" id="jumlah" min="10000" max="{{ Auth::user()->saldo }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500" required>
                <p class="text-xs text-gray-500 mt-1">Minimal Rp 10.000</p>
            </div>
            
            <button type="submit" class="w-full bg-green-600 text-white py-2.5 rounded-lg font-semibold hover:bg-green-700 transition">
                <i class="fa-solid fa-money-bill-transfer mr-2"></i> Ajukan Penarikan
            </button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Riwayat Penarikan</h2>
        <div class="overflow-y-auto max-h-[500px]">
            @if($riwayatPenarikan->isEmpty())
                <p class="text-center text-gray-500 py-10">Belum ada riwayat penarikan.</p>
            @else
                <div class="space-y-4">
                    @foreach($riwayatPenarikan as $p)
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <p class="font-bold text-gray-800">Rp {{ number_format($p->jumlah_penarikan, 0, ',', '.') }}</p>
                                <p class="text-xs text-gray-500">{{ $p->tanggal_pengajuan->format('d M Y H:i') }}</p>
                            </div>
                            <span class="px-2 py-1 rounded text-xs font-semibold
                                {{ $p->status === 'Pending' ? 'bg-yellow-100 text-yellow-800' : 
                                   ($p->status === 'Disetujui' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800') }}">
                                {{ $p->status }}
                            </span>
                        </div>
                        <div class="grid grid-cols-2 gap-4 text-xs text-gray-600 mt-2 pt-2 border-t border-gray-100">
                            <div>
                                <p>Biaya Layanan</p>
                                <p class="font-medium text-red-500">- Rp {{ number_format($p->biaya_layanan, 0, ',', '.') }}</p>
                            </div>
                            <div class="text-right">
                                <p>Diterima Bersih</p>
                                <p class="font-bold text-green-600">Rp {{ number_format($p->saldo_diterima, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection