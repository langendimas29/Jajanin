@extends('layouts.app')
@section('judul', 'Manajemen Penarikan Saldo - Petugas Jajanin')
@section('konten')
<div class="bg-white rounded-xl shadow-sm p-6 overflow-hidden">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-gray-800">Daftar Permintaan Penarikan</h2>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th class="px-6 py-3">Tanggal</th>
                    <th class="px-6 py-3">Kantin</th>
                    <th class="px-6 py-3">Jumlah Penarikan</th>
                    <th class="px-6 py-3">Biaya Layanan</th>
                    <th class="px-6 py-3">Total Cair</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($penarikan as $p)
                <tr class="bg-white border-b hover:bg-gray-50">
                    <td class="px-6 py-4">{{ $p->tanggal_pengajuan->format('d M Y H:i') }}</td>
                    <td class="px-6 py-4 font-medium text-gray-900">
                        {{ $p->kantin->nama_kantin }}
                        <div class="text-xs text-gray-500">{{ $p->kantin->pengguna->nama_lengkap }}</div>
                    </td>
                    <td class="px-6 py-4 font-medium">Rp {{ number_format($p->jumlah_penarikan, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-red-600">- Rp {{ number_format($p->biaya_layanan, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 font-bold text-green-600">Rp {{ number_format($p->saldo_diterima, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded text-xs font-semibold
                            {{ $p->status === 'Pending' ? 'bg-yellow-100 text-yellow-800' : 
                               ($p->status === 'Disetujui' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800') }}">
                            {{ $p->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($p->status === 'Pending')
                        <div class="flex justify-center gap-2">
                            <form action="{{ route('petugas.penarikan.setujui', $p->id_penarikan) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin menyetujui penarikan ini? Saldo penjual akan dikurangi.')">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="p-2 bg-green-100 text-green-600 rounded hover:bg-green-200 transition" title="Setujui">
                                    <i class="fa-solid fa-check"></i>
                                </button>
                            </form>
                            <form action="{{ route('petugas.penarikan.tolak', $p->id_penarikan) }}" method="POST" onsubmit="return confirm('Tolak penarikan ini?')">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="p-2 bg-red-100 text-red-600 rounded hover:bg-red-200 transition" title="Tolak">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </form>
                        </div>
                        @else
                        <span class="text-gray-400 text-xs">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                        Tidak ada permintaan penarikan saldo.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $penarikan->links() }}
    </div>
</div>
@endsection