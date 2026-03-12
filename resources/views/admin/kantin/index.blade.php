@extends('layouts.app')
@section('judul', 'Manajemen Kantin - Jajanin')
@section('breadcrumb')
<a href="{{ route('admin.dashboard') }}" class="text-green-600 hover:underline">Dashboard</a>
<i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
<span class="text-gray-700 font-medium">Manajemen Kantin</span>
@endsection
@section('konten')
<div class="flex justify-between items-center mb-5">
    <h1 class="text-xl font-bold text-gray-800"><i class="fa-solid fa-store text-green-600 mr-2"></i>Manajemen Kantin</h1>
    <button onclick="document.getElementById('modalTambahKantin').classList.remove('hidden')" class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-green-700 transition"><i class="fa-solid fa-plus mr-1"></i> Tambah Kantin</button>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($kantin as $k)
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex justify-between items-start">
            <h3 class="font-semibold text-gray-800">{{ $k->nama_kantin }}</h3>
            <span class="px-2 py-1 text-xs rounded-full {{ $k->status_buka ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                <i class="fa-solid fa-circle text-[6px] mr-1"></i>{{ $k->status_buka ? 'Buka' : 'Tutup' }}
            </span>
        </div>
        <p class="text-sm text-gray-500 mt-1 mb-3">{{ $k->deskripsi }}</p>
        <div class="flex justify-between items-center mt-3 pt-3 border-t border-gray-100">
            <p class="text-xs text-gray-400"><i class="fa-solid fa-user mr-1"></i>{{ $k->penjual->nama_lengkap }}</p>
            <a href="{{ route('admin.kantin.detail', $k->id_kantin) }}" class="text-xs font-semibold text-green-600 hover:text-green-700">Atur Margin <i class="fa-solid fa-arrow-right ml-1"></i></a>
        </div>
    </div>
    @empty
    <div class="col-span-full text-center py-12 text-gray-400"><i class="fa-solid fa-store text-3xl mb-2 block"></i>Belum ada kantin terdaftar</div>
    @endforelse
</div>

{{-- Modal Tambah Kantin --}}
<div id="modalTambahKantin" class="hidden fixed inset-0 z-50 flex items-center justify-center">
    <div class="absolute inset-0 bg-black/40" onclick="this.parentElement.classList.add('hidden')"></div>
    <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-lg mx-4 p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-gray-800">Tambah Kantin</h2>
            <button onclick="this.closest('#modalTambahKantin').classList.add('hidden')" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100"><i class="fa-solid fa-xmark text-gray-500"></i></button>
        </div>
        <form method="POST" action="{{ route('admin.kantin.simpan') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Penjual</label>
                <select name="id_pengguna" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                    <option value="">Pilih Penjual</option>
                    @foreach($penjual as $p)
                    <option value="{{ $p->id_pengguna }}">{{ $p->nama_lengkap }} ({{ $p->email }})</option>
                    @endforeach
                </select>
                @if($penjual->isEmpty())
                <p class="text-xs text-red-500 mt-1">Tidak ada penjual yang belum memiliki kantin.</p>
                @endif
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kantin</label>
                <input type="text" name="nama_kantin" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none"></textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="flex-1 bg-green-600 text-white px-4 py-2.5 rounded-lg font-medium text-sm hover:bg-green-700 transition"><i class="fa-solid fa-floppy-disk mr-1"></i> Simpan</button>
                <button type="button" onclick="this.closest('#modalTambahKantin').classList.add('hidden')" class="flex-1 bg-gray-100 text-gray-700 px-4 py-2.5 rounded-lg font-medium text-sm hover:bg-gray-200 transition">Batal</button>
            </div>
        </form>
    </div>
</div>
@endsection
