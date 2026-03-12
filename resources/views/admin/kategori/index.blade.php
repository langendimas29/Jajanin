@extends('layouts.app')
@section('judul', 'Kategori Menu - Jajanin')
@section('breadcrumb')
<a href="{{ route('admin.dashboard') }}" class="text-green-600 hover:underline">Dashboard</a>
<i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
<span class="text-gray-700 font-medium">Kategori Menu</span>
@endsection
@section('konten')
<div class="flex justify-between items-center mb-5">
    <h1 class="text-xl font-bold text-gray-800"><i class="fa-solid fa-tags mr-2 text-green-600"></i>Kategori Menu</h1>
    <button onclick="document.getElementById('modalTambahKategori').classList.remove('hidden')" class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-green-700 transition">
        <i class="fa-solid fa-plus mr-1"></i> Tambah
    </button>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($kategori as $k)
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex justify-between items-start">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-tag text-green-600"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800">{{ $k->nama_kategori }}</h3>
                    <p class="text-xs text-gray-500">{{ $k->menu_count }} menu</p>
                </div>
            </div>
            <div class="flex gap-2">
                <button onclick="bukaModalEditKategori({{ $k->id_kategori }}, '{{ e($k->nama_kategori) }}')" class="text-blue-600 hover:text-blue-800 text-xs"><i class="fa-solid fa-pen-to-square"></i></button>
                <form method="POST" action="{{ route('admin.kategori.hapus', $k->id_kategori) }}" onsubmit="return confirm('Yakin hapus kategori ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-800 text-xs"><i class="fa-solid fa-trash"></i></button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full text-center py-12 text-gray-400">
        <i class="fa-solid fa-tags text-3xl mb-2 block"></i>
        <p class="text-sm">Belum ada kategori</p>
    </div>
    @endforelse
</div>

{{-- Modal Tambah Kategori --}}
<div id="modalTambahKategori" class="hidden fixed inset-0 z-50 flex items-center justify-center">
    <div class="absolute inset-0 bg-black/40" onclick="this.parentElement.classList.add('hidden')"></div>
    <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-md mx-4 p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-gray-800">Tambah Kategori</h2>
            <button onclick="this.closest('#modalTambahKategori').classList.add('hidden')" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100"><i class="fa-solid fa-xmark text-gray-500"></i></button>
        </div>
        <form method="POST" action="{{ route('admin.kategori.simpan') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori</label>
                <input type="text" name="nama_kategori" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none" placeholder="Contoh: Makanan Berat">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="flex-1 bg-green-600 text-white px-4 py-2.5 rounded-lg font-medium text-sm hover:bg-green-700 transition"><i class="fa-solid fa-floppy-disk mr-1"></i> Simpan</button>
                <button type="button" onclick="this.closest('#modalTambahKategori').classList.add('hidden')" class="flex-1 bg-gray-100 text-gray-700 px-4 py-2.5 rounded-lg font-medium text-sm hover:bg-gray-200 transition">Batal</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Kategori --}}
<div id="modalEditKategori" class="hidden fixed inset-0 z-50 flex items-center justify-center">
    <div class="absolute inset-0 bg-black/40" onclick="this.parentElement.classList.add('hidden')"></div>
    <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-md mx-4 p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-gray-800">Edit Kategori</h2>
            <button onclick="this.closest('#modalEditKategori').classList.add('hidden')" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100"><i class="fa-solid fa-xmark text-gray-500"></i></button>
        </div>
        <form id="formEditKategori" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori</label>
                <input type="text" name="nama_kategori" id="editNamaKategori" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="flex-1 bg-green-600 text-white px-4 py-2.5 rounded-lg font-medium text-sm hover:bg-green-700 transition"><i class="fa-solid fa-floppy-disk mr-1"></i> Update</button>
                <button type="button" onclick="this.closest('#modalEditKategori').classList.add('hidden')" class="flex-1 bg-gray-100 text-gray-700 px-4 py-2.5 rounded-lg font-medium text-sm hover:bg-gray-200 transition">Batal</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function bukaModalEditKategori(id, nama) {
    document.getElementById('formEditKategori').action = `/admin/kategori/${id}`;
    document.getElementById('editNamaKategori').value = nama;
    document.getElementById('modalEditKategori').classList.remove('hidden');
}
</script>
@endpush
@endsection
