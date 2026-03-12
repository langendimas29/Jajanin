@extends('layouts.app')
@section('judul', 'Dashboard Penjual - Jajanin')
@section('konten')
<div class="mb-4 flex justify-between items-center">
    <div>
        <h1 class="text-xl font-bold text-gray-800"><i class="fa-solid fa-fire-burner text-green-600 mr-2"></i>Dapur {{ $kantin->nama_kantin }}</h1>
    </div>
    <span class="px-3 py-1 rounded-full text-sm font-medium {{ $kantin->status_buka ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
        <i class="fa-solid fa-circle text-[6px] mr-1"></i>{{ $kantin->status_buka ? 'Buka' : 'Tutup' }}
    </span>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Pesanan Masuk --}}
    <div class="lg:col-span-2">
        <h2 class="text-lg font-bold text-gray-800 mb-3"><i class="fa-solid fa-clipboard-list text-green-600 mr-2"></i>Pesanan Masuk</h2>
        <div id="daftarPesananAktif" class="space-y-3">
            @forelse($pesananAktif as $p)
            <div class="bg-white rounded-xl border-2 {{ $p->status_pesanan === 'Menunggu' ? 'border-yellow-300' : 'border-blue-300' }} p-4" id="pesanan-{{ $p->id_pesanan }}">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <span class="text-2xl font-black text-green-600">#{{ $p->nomor_antrean }}</span>
                        <p class="text-sm text-gray-600 font-medium">{{ $p->pengguna->nama_lengkap }}</p>
                    </div>
                    <span class="px-2 py-1 text-xs rounded-full {{ $p->status_pesanan === 'Menunggu' ? 'bg-yellow-100 text-yellow-700' : 'bg-blue-100 text-blue-700' }}">
                        {{ $p->status_pesanan }}
                    </span>
                </div>
                <div class="space-y-1 mb-3">
                    @foreach($p->detailPesanan as $d)
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-700">{{ $d->menu->nama_menu }} x {{ $d->jumlah }}</span>
                        <span class="text-gray-500">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</span>
                    </div>
                    @endforeach
                    <div class="border-t pt-1 flex justify-between font-semibold text-sm">
                        <span>Total</span>
                        <span class="text-green-600">Rp {{ number_format($p->total_harga, 0, ',', '.') }}</span>
                    </div>
                </div>
                <div class="flex gap-2">
                    @if($p->status_pesanan === 'Menunggu')
                    <button onclick="prosesPesanan({{ $p->id_pesanan }})" class="flex-1 bg-blue-600 text-white py-3 rounded-lg text-lg font-bold hover:bg-blue-700 transition">
                        <i class="fa-solid fa-play mr-1"></i> PROSES
                    </button>
                    @endif
                    @if($p->status_pesanan === 'Diproses')
                    <button onclick="siapDiambil({{ $p->id_pesanan }})" class="flex-1 bg-green-600 text-white py-4 rounded-lg text-xl font-black hover:bg-green-700 transition antrean-pulse">
                        <i class="fa-solid fa-check mr-1"></i> SIAP DIAMBIL
                    </button>
                    @endif
                </div>
            </div>
            @empty
            <div class="text-center py-12 text-gray-400 bg-white rounded-xl border border-gray-200">
                <i class="fa-solid fa-utensils text-3xl mb-2 block"></i>
                <p>Belum ada pesanan masuk</p>
            </div>
            @endforelse
        </div>

        {{-- Pesanan Siap Diambil --}}
        <h2 class="text-lg font-bold text-gray-800 mb-3 mt-6"><i class="fa-solid fa-box text-green-600 mr-2"></i>Siap Diambil</h2>
        <div id="daftarPesananSiap" class="space-y-2">
            @forelse($pesananSiapDiambil as $p)
            <div class="bg-green-50 rounded-xl border border-green-200 p-4 flex justify-between items-center">
                <div>
                    <span class="text-xl font-black text-green-600">#{{ $p->nomor_antrean }}</span>
                    <span class="text-sm text-gray-600 ml-2">{{ $p->pengguna->nama_lengkap }}</span>
                </div>
                <span class="text-xs text-green-600 font-medium">Menunggu diambil</span>
            </div>
            @empty
            <p class="text-sm text-gray-400 text-center py-4">Tidak ada pesanan siap diambil</p>
            @endforelse
        </div>
    </div>

    {{-- Menu Management --}}
    <div>
        <div class="flex justify-between items-center mb-3">
            <h2 class="text-lg font-bold text-gray-800"><i class="fa-solid fa-bowl-food text-green-600 mr-2"></i>Daftar Menu</h2>
            <button onclick="document.getElementById('modalTambahMenu').classList.remove('hidden')" class="bg-green-600 text-white px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-green-700 transition">
                <i class="fa-solid fa-plus mr-1"></i> Tambah
            </button>
        </div>
        <div class="space-y-2">
            @foreach($menu as $m)
            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <div class="flex justify-between items-start">
                    <div class="flex-1 min-w-0 mr-3">
                        <p class="font-medium text-gray-800 text-sm truncate">{{ $m->nama_menu }}</p>
                        <p class="text-xs text-gray-500">Rp {{ number_format($m->harga, 0, ',', '.') }}</p>
                        @if($m->kategori)
                        <span class="inline-flex items-center gap-1 text-[10px] text-green-600 mt-0.5"><i class="fa-solid fa-tag text-[8px]"></i>{{ $m->kategori->nama_kategori }}</span>
                        @endif
                    </div>
                    <div class="flex items-center gap-2">
                        <button onclick="bukaModalEditMenu({{ json_encode($m) }})" class="text-blue-500 hover:text-blue-700"><i class="fa-solid fa-pen-to-square text-xs"></i></button>
                        <form method="POST" action="{{ route('penjual.menu.hapus', $m->id_menu) }}" onsubmit="return confirm('Yakin hapus menu ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700"><i class="fa-solid fa-trash text-xs"></i></button>
                        </form>
                        <button onclick="toggleMenu({{ $m->id_menu }}, this)"
                            class="w-12 h-7 rounded-full transition-colors duration-200 {{ $m->status_tersedia ? 'bg-green-600' : 'bg-gray-300' }} relative">
                            <span class="absolute top-0.5 {{ $m->status_tersedia ? 'right-0.5' : 'left-0.5' }} w-6 h-6 bg-white rounded-full shadow transition-all duration-200"></span>
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Modal Tambah Menu --}}
<div id="modalTambahMenu" class="hidden fixed inset-0 z-50 flex items-center justify-center">
    <div class="absolute inset-0 bg-black/40" onclick="this.parentElement.classList.add('hidden')"></div>
    <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-lg mx-4 p-6 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-gray-800">Tambah Menu</h2>
            <button onclick="this.closest('#modalTambahMenu').classList.add('hidden')" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100"><i class="fa-solid fa-xmark text-gray-500"></i></button>
        </div>
        <form method="POST" action="{{ route('penjual.menu.simpan') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Menu</label>
                <input type="text" name="nama_menu" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                    <input type="number" name="harga" required min="0" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="id_kategori" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                        <option value="">Tanpa Kategori</option>
                        @foreach($kategori as $kat)
                        <option value="{{ $kat->id_kategori }}">{{ $kat->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Menu</label>
                <select name="jenis_menu" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                    <option value="Makanan">Makanan</option>
                    <option value="Minuman">Minuman</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Foto Utama</label>
                <input type="file" name="foto_menu" accept="image/*" class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Foto Tambahan</label>
                <input type="file" name="foto_tambahan[]" accept="image/*" multiple class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="flex-1 bg-green-600 text-white px-4 py-2.5 rounded-lg font-medium text-sm hover:bg-green-700 transition"><i class="fa-solid fa-floppy-disk mr-1"></i> Simpan</button>
                <button type="button" onclick="this.closest('#modalTambahMenu').classList.add('hidden')" class="flex-1 bg-gray-100 text-gray-700 px-4 py-2.5 rounded-lg font-medium text-sm hover:bg-gray-200 transition">Batal</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Menu --}}
<div id="modalEditMenu" class="hidden fixed inset-0 z-50 flex items-center justify-center">
    <div class="absolute inset-0 bg-black/40" onclick="this.parentElement.classList.add('hidden')"></div>
    <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-lg mx-4 p-6 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-gray-800">Edit Menu</h2>
            <button onclick="this.closest('#modalEditMenu').classList.add('hidden')" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100"><i class="fa-solid fa-xmark text-gray-500"></i></button>
        </div>
        <form id="formEditMenu" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Menu</label>
                <input type="text" name="nama_menu" id="editNamaMenu" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="deskripsi" id="editDeskripsiMenu" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                    <input type="number" name="harga" id="editHargaMenu" required min="0" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="id_kategori" id="editKategoriMenu" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                        <option value="">Tanpa Kategori</option>
                        @foreach($kategori as $kat)
                        <option value="{{ $kat->id_kategori }}">{{ $kat->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Menu</label>
                <select name="jenis_menu" id="editJenisMenu" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                    <option value="Makanan">Makanan</option>
                    <option value="Minuman">Minuman</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ganti Foto Utama</label>
                <input type="file" name="foto_menu" accept="image/*" class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tambah Foto Lainnya</label>
                <input type="file" name="foto_tambahan[]" accept="image/*" multiple class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="flex-1 bg-green-600 text-white px-4 py-2.5 rounded-lg font-medium text-sm hover:bg-green-700 transition"><i class="fa-solid fa-floppy-disk mr-1"></i> Update</button>
                <button type="button" onclick="this.closest('#modalEditMenu').classList.add('hidden')" class="flex-1 bg-gray-100 text-gray-700 px-4 py-2.5 rounded-lg font-medium text-sm hover:bg-gray-200 transition">Batal</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Wake Lock
    async function requestWakeLock() {
        try {
            if ('wakeLock' in navigator) {
                await navigator.wakeLock.request('screen');
            }
        } catch (e) { /* Permission denied or not supported */ }
    }
    requestWakeLock();
    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'visible') requestWakeLock();
    });

    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    function toggleMenu(idMenu, btn) {
        fetch(`/penjual/menu/${idMenu}/toggle`, {
            method: 'PUT',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json', 'Content-Type': 'application/json' }
        })
        .then(r => r.json())
        .then(data => {
            const span = btn.querySelector('span');
            if (data.status_tersedia) {
                btn.className = btn.className.replace('bg-gray-300', 'bg-green-600');
                span.classList.remove('left-0.5'); span.classList.add('right-0.5');
            } else {
                btn.className = btn.className.replace('bg-green-600', 'bg-gray-300');
                span.classList.remove('right-0.5'); span.classList.add('left-0.5');
            }
        });
    }

    function prosesPesanan(id) {
        fetch(`/penjual/pesanan/${id}/proses`, {
            method: 'PUT',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
        }).then(() => location.reload());
    }

    function siapDiambil(id) {
        fetch(`/penjual/pesanan/${id}/siap`, {
            method: 'PUT',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
        }).then(() => location.reload());
    }

    function bukaModalEditMenu(menu) {
        document.getElementById('formEditMenu').action = `/penjual/menu/${menu.id_menu}`;
        document.getElementById('editNamaMenu').value = menu.nama_menu;
        document.getElementById('editDeskripsiMenu').value = menu.deskripsi || '';
        document.getElementById('editHargaMenu').value = menu.harga;
        document.getElementById('editKategoriMenu').value = menu.id_kategori || '';
        document.getElementById('editJenisMenu').value = menu.jenis_menu || 'Makanan';
        document.getElementById('modalEditMenu').classList.remove('hidden');
    }

    // Polling setiap 5 detik
    setInterval(() => {
        fetch('{{ route("penjual.pesanan-baru") }}', { headers: { 'Accept': 'application/json' } })
        .then(r => r.json())
        .then(data => {
            const currentCount = document.querySelectorAll('[id^="pesanan-"]').length;
            const newCount = data.pesanan_aktif ? data.pesanan_aktif.length : 0;
            if (newCount !== currentCount) {
                location.reload();
            }
        });
    }, 5000);
</script>
@endpush
@endsection
