@extends('layouts.app')
@section('judul', 'Kelola Jurusan - Admin')
@section('breadcrumb')
<a href="{{ route('admin.dashboard') }}" class="text-green-600 hover:underline">Dashboard</a>
<i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
<span class="text-gray-700 font-medium">Kelola Jurusan</span>
@endsection
@section('konten')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-800"><i class="fa-solid fa-book mr-2 text-green-600"></i>Kelola Jurusan</h1>
        <p class="text-sm text-gray-500 mt-1">Daftar semua jurusan yang tersedia di sistem</p>
    </div>
    <button onclick="openTambahModal()" class="px-6 py-2.5 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition flex items-center gap-2">
        <i class="fa-solid fa-plus"></i> Tambah Jurusan
    </button>
</div>

@if($jurusan->count() > 0)
<div class="space-y-3">
    @foreach($jurusan as $j)
    <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center justify-between hover:shadow-md transition">
        <div>
            <h3 class="font-semibold text-gray-800">{{ $j->nama_jurusan }}</h3>
            <p class="text-xs text-gray-500 mt-0.5">{{ $j->pengguna->count() }} siswa</p>
        </div>
        <div class="flex gap-2">
            <button onclick="openEditModal({{ $j->id_jurusan }}, '{{ $j->nama_jurusan }}')"
                class="px-3 py-1.5 bg-blue-50 text-blue-600 rounded-lg text-sm font-medium hover:bg-blue-100 transition">
                <i class="fa-solid fa-edit"></i>
            </button>
            <form method="POST" action="{{ route('admin.jurusan.hapus', $j->id_jurusan) }}" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus jurusan ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3 py-1.5 bg-red-50 text-red-600 rounded-lg text-sm font-medium hover:bg-red-100 transition">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </form>
        </div>
    </div>
    @endforeach
</div>

{{-- Pagination --}}
<div class="mt-6">
    {{ $jurusan->links() }}
</div>
@else
<div class="bg-white rounded-xl border border-gray-200 p-12 text-center">
    <i class="fa-solid fa-inbox text-4xl text-gray-300 mb-3"></i>
    <p class="text-gray-500 font-medium">Belum ada jurusan</p>
    <p class="text-xs text-gray-400 mt-1">Mulai dengan menambahkan jurusan baru</p>
</div>
@endif

{{-- Tambah/Edit Modal --}}
<div id="modalJurusan" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl max-w-md w-full">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-bold text-gray-800" id="modalTitle">Tambah Jurusan</h2>
        </div>
        <form id="formJurusan" method="POST" action="{{ route('admin.jurusan.simpan') }}" class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="_method" id="methodField" value="POST">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Jurusan</label>
                <input type="text" name="nama_jurusan" id="nama_jurusan" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none"
                    placeholder="Contoh: Rekayasa Perangkat Lunak">
            </div>
            <div class="flex gap-2">
                <button type="button" onclick="closeModal()" class="flex-1 px-4 py-2 bg-gray-200 text-gray-800 rounded-lg font-semibold hover:bg-gray-300 transition">
                    Batal
                </button>
                <button type="submit" class="flex-1 px-4 py-2 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition">
                    <i class="fa-solid fa-save mr-1"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openTambahModal() {
        document.getElementById('modalTitle').textContent = 'Tambah Jurusan';
        document.getElementById('nama_jurusan').value = '';
        document.getElementById('formJurusan').action = '{{ route('admin.jurusan.simpan') }}';
        document.getElementById('methodField').value = 'POST';
        document.getElementById('modalJurusan').classList.remove('hidden');
    }

    function openEditModal(id, nama) {
        document.getElementById('modalTitle').textContent = 'Edit Jurusan';
        document.getElementById('nama_jurusan').value = nama;
        document.getElementById('formJurusan').action = `/admin/jurusan/${id}`;
        document.getElementById('methodField').value = 'PUT';
        document.getElementById('modalJurusan').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('modalJurusan').classList.add('hidden');
    }

    // Close on Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeModal();
    });
</script>
@endsection
