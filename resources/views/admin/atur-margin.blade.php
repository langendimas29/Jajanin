@extends('layouts.app')
@section('judul', 'Atur Margin Keuntungan - Admin Jajanin')
@section('breadcrumb')
<a href="{{ route('admin.dashboard') }}" class="text-green-600 hover:underline">Dashboard</a>
<i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
<span class="text-gray-700 font-medium">Atur Margin Keuntungan</span>
@endsection
@section('konten')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800"><i class="fa-solid fa-percent mr-2 text-green-600"></i>Atur Margin Keuntungan</h1>
    <p class="text-sm text-gray-500 mt-1">Kelola margin dalam 3 level: global, per kantin, atau per menu</p>
</div>

{{-- Tabs Navigation --}}
<div class="flex border-b border-gray-200 mb-6 gap-1">
    <button onclick="switchTab('global')" id="tab-global" class="px-6 py-3 text-sm font-medium border-b-2 border-green-600 text-green-600">
        <i class="fa-solid fa-globe mr-2"></i>Global
    </button>
    <button onclick="switchTab('kantin')" id="tab-kantin" class="px-6 py-3 text-sm font-medium border-b-2 border-transparent text-gray-600 hover:text-gray-800">
        <i class="fa-solid fa-store mr-2"></i>Per Kantin
    </button>
    <button onclick="switchTab('menu')" id="tab-menu" class="px-6 py-3 text-sm font-medium border-b-2 border-transparent text-gray-600 hover:text-gray-800">
        <i class="fa-solid fa-utensils mr-2"></i>Per Menu
    </button>
</div>

{{-- Global Margin Tab --}}
<div id="content-global" class="tab-content">
    <div class="bg-white rounded-xl border border-gray-200 p-6 max-w-2xl">
        <h2 class="text-lg font-bold text-gray-800 mb-4">Margin Global (Default untuk semua kantin)</h2>
        <p class="text-sm text-gray-600 mb-4">Margin ini akan digunakan untuk menu atau kantin yang tidak memiliki margin spesifik.</p>
        <form method="POST" action="{{ route('admin.margin.global') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Margin Keuntungan (Rp)</label>
                <input type="number" name="margin_keuntungan" value="{{ $marginGlobal }}" min="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none" required>
                <p class="text-xs text-gray-400 mt-1">Nominal yang diambil platform dari setiap transaksi</p>
            </div>
            <button type="submit" class="px-6 py-2.5 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition">
                <i class="fa-solid fa-save mr-1"></i> Simpan
            </button>
        </form>
    </div>
</div>

{{-- Per Kantin Margin Tab --}}
<div id="content-kantin" class="tab-content hidden">
    <div class="space-y-4">
        @forelse($kantin as $k)
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">{{ $k->nama_kantin }}</h3>
                    <p class="text-sm text-gray-500">{{ $k->penjual->nama_lengkap }}</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $k->status_buka ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    {{ $k->status_buka ? 'Buka' : 'Tutup' }}
                </span>
            </div>
            <form method="POST" action="{{ route('admin.margin.kantin', $k->id_kantin) }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Margin Keuntungan (Rp)</label>
                    <input type="number" name="margin_keuntungan" value="{{ $k->margin_keuntungan }}" min="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none" required>
                    <p class="text-xs text-gray-400 mt-1">Jika dikosongkan atau 0, akan menggunakan margin global</p>
                </div>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-semibold hover:bg-green-700 transition">
                    <i class="fa-solid fa-save mr-1"></i> Simpan
                </button>
            </form>
        </div>
        @empty
        <p class="text-gray-500 py-8 text-center">Belum ada kantin terdaftar</p>
        @endforelse
    </div>
</div>

{{-- Per Menu Margin Tab --}}
<div id="content-menu" class="tab-content hidden">
    <div class="space-y-6">
        @forelse($kantin as $k)
        @if($k->menu->count() > 0)
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">{{ $k->nama_kantin }}</h3>
            <div class="space-y-3">
                @foreach($k->menu as $m)
                <form method="POST" action="{{ route('admin.menu.margin', $m->id_menu) }}" class="flex items-end gap-3 p-3 bg-gray-50 rounded-lg">
                    @csrf
                    @method('PUT')
                    <div class="flex-1">
                        <label class="block text-xs font-medium text-gray-700 mb-1">{{ $m->nama_menu }}</label>
                        <div class="flex items-center gap-2">
                            <span class="text-xs text-gray-500">Harga: Rp {{ number_format($m->harga, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <div class="w-40">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Margin (Rp)</label>
                        <input type="number" name="margin_keuntungan" value="{{ $m->margin_keuntungan }}" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none" required>
                    </div>
                    <button type="submit" class="px-3 py-2 bg-green-600 text-white rounded-lg text-xs font-semibold hover:bg-green-700 transition">
                        <i class="fa-solid fa-save"></i>
                    </button>
                </form>
                @endforeach
            </div>
        </div>
        @endif
        @empty
        <p class="text-gray-500 py-8 text-center">Belum ada kantin terdaftar</p>
        @endforelse
    </div>
</div>

<script>
    function switchTab(tab) {
        // Hide all tabs
        document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
        document.querySelectorAll('button[id^="tab-"]').forEach(el => {
            el.classList.remove('border-green-600', 'text-green-600');
            el.classList.add('border-transparent', 'text-gray-600');
        });
        
        // Show selected tab
        document.getElementById(`content-${tab}`).classList.remove('hidden');
        document.getElementById(`tab-${tab}`).classList.remove('border-transparent', 'text-gray-600');
        document.getElementById(`tab-${tab}`).classList.add('border-green-600', 'text-green-600');
    }
</script>
@endsection
