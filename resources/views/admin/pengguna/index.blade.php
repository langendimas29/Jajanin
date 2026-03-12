@extends('layouts.app')
@section('judul', 'Manajemen Pengguna - Jajanin')
@section('breadcrumb')
<a href="{{ route('admin.dashboard') }}" class="text-green-600 hover:underline">Dashboard</a>
<i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
<span class="text-gray-700 font-medium">Manajemen Pengguna</span>
@endsection
@section('konten')
<div class="flex justify-between items-center mb-5">
    <h1 class="text-xl font-bold text-gray-800"><i class="fa-solid fa-users mr-2 text-green-600"></i>Manajemen Pengguna</h1>
    <button onclick="document.getElementById('modalTambahPengguna').classList.remove('hidden')" class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-green-700 transition">
        <i class="fa-solid fa-plus mr-1"></i> Tambah
    </button>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-3 font-medium text-gray-600">Nama</th>
                    <th class="text-left px-4 py-3 font-medium text-gray-600">Email</th>
                    <th class="text-left px-4 py-3 font-medium text-gray-600">Peran</th>
                    <th class="text-left px-4 py-3 font-medium text-gray-600">Saldo</th>
                    <th class="text-left px-4 py-3 font-medium text-gray-600">Kelas</th>
                    <th class="text-center px-4 py-3 font-medium text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($pengguna as $p)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $p->nama_lengkap }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $p->email }}</td>
                    <td class="px-4 py-3">
                        @php
                            $peranColor = match($p->peran->nama_peran) {
                                'Admin' => 'bg-purple-50 text-purple-700 border-purple-200',
                                'Penjual' => 'bg-orange-50 text-orange-700 border-orange-200',
                                'Guru' => 'bg-blue-50 text-blue-700 border-blue-200',
                                'Petugas Kantin' => 'bg-yellow-50 text-yellow-700 border-yellow-200',
                                default => 'bg-green-50 text-green-700 border-green-200',
                            };
                        @endphp
                        <span class="px-2 py-0.5 text-xs rounded-full border {{ $peranColor }}">{{ $p->peran->nama_peran }}</span>
                    </td>
                    <td class="px-4 py-3 text-gray-600">Rp {{ number_format($p->saldo, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $p->kelas ?? '-' }} {{ $p->jurusan ?? '' }}</td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex justify-center gap-2">
                            <button onclick="bukaModalEditPengguna({{ json_encode($p) }})" class="text-blue-600 hover:text-blue-800 text-xs"><i class="fa-solid fa-pen-to-square"></i> Edit</button>
                            <form method="POST" action="{{ route('admin.pengguna.hapus', $p->id_pengguna) }}" onsubmit="return confirm('Yakin hapus pengguna ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-xs"><i class="fa-solid fa-trash"></i> Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-8 text-gray-400 text-sm">Belum ada pengguna</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-t border-gray-100">
        {{ $pengguna->links() }}
    </div>
</div>

{{-- Modal Tambah Pengguna --}}
<div id="modalTambahPengguna" class="hidden fixed inset-0 z-50 flex items-center justify-center">
    <div class="absolute inset-0 bg-black/40" onclick="this.parentElement.classList.add('hidden')"></div>
    <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-lg mx-4 p-6 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-gray-800">Tambah Pengguna</h2>
            <button onclick="this.closest('#modalTambahPengguna').classList.add('hidden')" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100"><i class="fa-solid fa-xmark text-gray-500"></i></button>
        </div>
        <form method="POST" action="{{ route('admin.pengguna.simpan') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kata Sandi</label>
                <input type="password" name="kata_sandi" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Peran</label>
                <select name="id_peran" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                    @foreach($peran as $r)
                    <option value="{{ $r->id_peran }}">{{ $r->nama_peran }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kelas</label>
                    <input type="text" name="kelas" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none" placeholder="Opsional">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jurusan</label>
                    <input type="text" name="jurusan" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none" placeholder="Opsional">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Limit Harian (Rp)</label>
                <input type="number" name="limit_harian" value="0" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="flex-1 bg-green-600 text-white px-4 py-2.5 rounded-lg font-medium text-sm hover:bg-green-700 transition"><i class="fa-solid fa-floppy-disk mr-1"></i> Simpan</button>
                <button type="button" onclick="this.closest('#modalTambahPengguna').classList.add('hidden')" class="flex-1 bg-gray-100 text-gray-700 px-4 py-2.5 rounded-lg font-medium text-sm hover:bg-gray-200 transition">Batal</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Pengguna --}}
<div id="modalEditPengguna" class="hidden fixed inset-0 z-50 flex items-center justify-center">
    <div class="absolute inset-0 bg-black/40" onclick="this.parentElement.classList.add('hidden')"></div>
    <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-lg mx-4 p-6 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-gray-800">Edit Pengguna</h2>
            <button onclick="this.closest('#modalEditPengguna').classList.add('hidden')" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100"><i class="fa-solid fa-xmark text-gray-500"></i></button>
        </div>
        <form id="formEditPengguna" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" id="editNama" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" id="editEmail" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kata Sandi Baru (kosongkan jika tidak diubah)</label>
                <input type="password" name="kata_sandi" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Peran</label>
                <select name="id_peran" id="editPeran" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                    @foreach($peran as $r)
                    <option value="{{ $r->id_peran }}">{{ $r->nama_peran }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kelas</label>
                    <input type="text" name="kelas" id="editKelas" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jurusan</label>
                    <input type="text" name="jurusan" id="editJurusan" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Limit Harian (Rp)</label>
                <input type="number" name="limit_harian" id="editLimit" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="flex-1 bg-green-600 text-white px-4 py-2.5 rounded-lg font-medium text-sm hover:bg-green-700 transition"><i class="fa-solid fa-floppy-disk mr-1"></i> Update</button>
                <button type="button" onclick="this.closest('#modalEditPengguna').classList.add('hidden')" class="flex-1 bg-gray-100 text-gray-700 px-4 py-2.5 rounded-lg font-medium text-sm hover:bg-gray-200 transition">Batal</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function bukaModalEditPengguna(p) {
    document.getElementById('formEditPengguna').action = `/admin/pengguna/${p.id_pengguna}`;
    document.getElementById('editNama').value = p.nama_lengkap;
    document.getElementById('editEmail').value = p.email;
    document.getElementById('editPeran').value = p.id_peran;
    document.getElementById('editKelas').value = p.kelas || '';
    document.getElementById('editJurusan').value = p.jurusan || '';
    document.getElementById('editLimit').value = p.limit_harian || 0;
    document.getElementById('modalEditPengguna').classList.remove('hidden');
}
</script>
@endpush
@endsection
