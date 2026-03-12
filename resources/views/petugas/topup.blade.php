@extends('layouts.app')
@section('judul', 'Persetujuan Top Up - Petugas')
@section('breadcrumb')
<a href="{{ route('petugas.dashboard') }}" class="text-green-600 hover:underline">Dashboard</a>
<i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
<span class="text-gray-700 font-medium">Persetujuan Top Up</span>
@endsection
@section('konten')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800"><i class="fa-solid fa-check-circle mr-2 text-green-600"></i>Persetujuan Top Up Penjual</h1>
    <p class="text-sm text-gray-500 mt-1">Kelola permohonan top up saldo dari penjual</p>
</div>

@if($topup->count() > 0)
<div class="space-y-4">
    @foreach($topup as $item)
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="flex items-start justify-between mb-4">
            <div>
                <h3 class="font-semibold text-gray-800 text-lg">{{ $item->pengguna->nama_lengkap }}</h3>
                <p class="text-sm text-gray-500">{{ $item->pengguna->email }}</p>
            </div>
            <span class="px-4 py-2 rounded-full text-sm font-semibold {{ 
                $item->status === 'Pending' ? 'bg-yellow-100 text-yellow-700' :
                ($item->status === 'Disetujui' ? 'bg-green-100 text-green-700' :
                'bg-red-100 text-red-700')
            }}">
                {{ $item->status }}
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4 p-4 bg-gray-50 rounded-lg">
            <div>
                <p class="text-xs text-gray-500 mb-1">Jumlah Top Up</p>
                <p class="text-2xl font-bold text-gray-800">Rp {{ number_format($item->jumlah_topup, 0, ',', '.') }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-1">Tanggal Pengajuan</p>
                <p class="font-semibold text-gray-800">{{ $item->tanggal_permohonan->format('d M Y') }}</p>
                <p class="text-xs text-gray-500">{{ $item->tanggal_permohonan->format('H:i') }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-1">Saldo Penjual Saat Ini</p>
                <p class="font-semibold text-gray-800">Rp {{ number_format($item->pengguna->saldo, 0, ',', '.') }}</p>
            </div>
        </div>

        {{-- Bukti Transfer --}}
        @if($item->bukti_transfer)
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Bukti Transfer</label>
            <img src="{{ asset('storage/' . $item->bukti_transfer) }}" alt="Bukti Transfer" class="max-h-96 rounded-lg border border-gray-200 cursor-pointer"
                onclick="openImage('{{ asset('storage/' . $item->bukti_transfer) }}')">
        </div>
        @endif

        {{-- Reject Reason Display --}}
        @if($item->status === 'Ditolak' && $item->keterangan_tolak)
        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
            <h4 class="font-semibold text-red-700 mb-2"><i class="fa-solid fa-circle-xmark mr-2"></i>Alasan Penolakan</h4>
            <p class="text-red-600 text-sm">{{ $item->keterangan_tolak }}</p>
        </div>
        @endif

        {{-- Process timestamp --}}
        @if($item->tanggal_diproses)
        <div class="text-xs text-gray-500 mb-4">
            <i class="fa-solid fa-check-circle text-green-600 mr-1"></i> Diproses pada {{ $item->tanggal_diproses->format('d M Y H:i') }}
        </div>
        @endif

        {{-- Action Buttons --}}
        @if($item->status === 'Pending')
        <div class="flex gap-3">
            <form method="POST" action="{{ route('petugas.topup.setujui', $item->id_permohonan) }}" class="flex-1">
                @csrf
                @method('PUT')
                <button type="submit" class="w-full px-4 py-2.5 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition text-sm flex items-center justify-center gap-2">
                    <i class="fa-solid fa-check"></i> Setujui
                </button>
            </form>
            <button onclick="openRejectModal({{ $item->id_permohonan }})" class="flex-1 px-4 py-2.5 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition text-sm flex items-center justify-center gap-2">
                <i class="fa-solid fa-times"></i> Tolak
            </button>
        </div>
        @else
        <div class="text-center p-3 bg-gray-100 rounded-lg text-sm text-gray-600">
            Permohonan sudah diproses pada {{ $item->tanggal_diproses->format('d M Y H:i') }}
        </div>
        @endif
    </div>
    @endforeach
</div>

{{-- Pagination --}}
<div class="mt-6">
    {{ $topup->links() }}
</div>
@else
<div class="bg-white rounded-xl border border-gray-200 p-12 text-center">
    <i class="fa-solid fa-inbox text-4xl text-gray-300 mb-3"></i>
    <p class="text-gray-500 font-medium">Belum ada permohonan top up</p>
    <p class="text-xs text-gray-400 mt-1">Semua permohonan top up dari penjual akan muncul di sini</p>
</div>
@endif

{{-- Reject Modal --}}
<div id="rejectModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl max-w-md w-full">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-bold text-gray-800"><i class="fa-solid fa-circle-xmark text-red-600 mr-2"></i>Tolak Permohonan</h2>
        </div>
        <form id="rejectForm" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Penolakan</label>
                <textarea name="keterangan_tolak" required rows="4"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none"
                    placeholder="Jelaskan alasan penolakan permohonan..."></textarea>
            </div>
            <div class="flex gap-2">
                <button type="button" onclick="closeRejectModal()" class="flex-1 px-4 py-2 bg-gray-200 text-gray-800 rounded-lg font-semibold hover:bg-gray-300 transition">
                    Batal
                </button>
                <button type="submit" class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition">
                    <i class="fa-solid fa-check mr-1"></i> Tolak
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Image Preview Modal --}}
<div id="imageModal" class="fixed inset-0 bg-black/70 z-50 hidden flex items-center justify-center p-4" onclick="closeImage()">
    <div class="max-w-2xl w-full" onclick="event.stopPropagation()">
        <button onclick="closeImage()" class="absolute top-4 right-4 bg-white rounded-full w-10 h-10 flex items-center justify-center hover:bg-gray-100">
            <i class="fa-solid fa-xmark text-gray-700"></i>
        </button>
        <img id="modalImage" src="" alt="Bukti Transfer" class="w-full rounded-lg">
    </div>
</div>

<script>
    let currentRejectId = null;

    function openRejectModal(id) {
        currentRejectId = id;
        document.getElementById('rejectForm').action = `/petugas/topup/${id}/tolak`;
        document.getElementById('rejectModal').classList.remove('hidden');
    }

    function closeRejectModal() {
        document.getElementById('rejectModal').classList.add('hidden');
        currentRejectId = null;
    }

    function openImage(src) {
        document.getElementById('modalImage').src = src;
        document.getElementById('imageModal').classList.remove('hidden');
    }

    function closeImage() {
        document.getElementById('imageModal').classList.add('hidden');
    }

    // Close on Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeRejectModal();
            closeImage();
        }
    });
</script>
@endsection
