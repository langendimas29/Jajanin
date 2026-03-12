@extends('layouts.app')
@section('judul', 'Detail Kantin - Admin Jajanin')
@section('konten')
<div class="mb-5 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">{{ $kantin->nama_kantin }}</h1>
        <p class="text-sm text-gray-500 mt-1">Penjual: {{ $kantin->penjual->nama_lengkap }}</p>
    </div>
    <a href="{{ route('admin.kantin.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded text-sm hover:bg-gray-700 transition">
        <i class="fa-solid fa-arrow-left mr-1"></i> Kembali
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="p-5 border-b border-gray-100 flex justify-between items-center">
        <h2 class="font-bold text-gray-700">Daftar Menu</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-gray-600">
            <thead class="bg-gray-50 text-gray-700 uppercase font-semibold">
                <tr>
                    <th class="px-6 py-3">Nama Menu</th>
                    <th class="px-6 py-3">Kategori</th>
                    <th class="px-6 py-3 text-right">Harga</th>
                    <th class="px-6 py-3 text-right">Margin Keuntungan</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($kantin->menu as $menu)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $menu->nama_menu }}</td>
                    <td class="px-6 py-4">{{ $menu->jenis_menu }}</td>
                    <td class="px-6 py-4 text-right">Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-right font-medium text-yellow-600">Rp {{ number_format($menu->margin_keuntungan, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-center">
                        <button onclick="editMargin({{ $menu->id_menu }}, '{{ $menu->nama_menu }}', {{ $menu->margin_keuntungan }})" class="bg-yellow-100 text-yellow-700 p-2 rounded hover:bg-yellow-200 transition" title="Atur Margin">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Edit Margin --}}
<div id="modalMargin" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50">
    <div class="bg-white p-6 rounded-lg w-full max-w-sm mx-4">
        <h3 class="font-bold text-lg text-gray-800 mb-4">Atur Margin Keuntungan</h3>
        <p id="namaMenuMargin" class="text-sm text-gray-500 mb-4"></p>
        <form id="formMargin" method="POST" action="">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Margin (Rp)</label>
                <input type="number" name="margin_keuntungan" id="inputMargin" min="0" class="w-full border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500" required>
                <p class="text-xs text-gray-400 mt-1">Keuntungan yang diambil platform per penjualan menu ini.</p>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modalMargin').classList.add('hidden')" class="px-4 py-2 text-gray-600 hover:text-gray-800 text-sm">Batal</button>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded text-sm hover:bg-green-700">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function editMargin(id, nama, margin) {
        document.getElementById('modalMargin').classList.remove('hidden');
        document.getElementById('namaMenuMargin').innerText = nama;
        document.getElementById('inputMargin').value = margin;
        document.getElementById('formMargin').action = `/admin/menu/${id}/margin`;
    }
</script>
@endsection