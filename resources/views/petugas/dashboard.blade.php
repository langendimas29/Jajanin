@extends('layouts.app')
@section('judul', 'Dashboard Petugas - Jajanin')
@section('konten')
<div class="mb-6">
    <h1 class="text-xl font-bold text-gray-800"><i class="fa-solid fa-shield-halved text-green-600 mr-2"></i>Dashboard Petugas Kantin</h1>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Top-up Saldo --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4"><i class="fa-solid fa-wallet text-green-600 mr-2"></i>Top-up Saldo Pengguna</h2>
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Cari Pengguna</label>
            <input type="text" id="inputCariSiswa" placeholder="Ketik nama atau email pengguna..."
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            <div id="hasilCariSiswa" class="mt-2 space-y-2"></div>
        </div>

        <form method="POST" action="{{ route('petugas.topup') }}" id="formTopup" class="hidden space-y-4">
            @csrf
            <input type="hidden" name="id_pengguna" id="idPenggunaTopup">
            <div class="bg-green-50 rounded-lg p-3">
                <p class="text-sm text-green-800"><strong id="namaSiswaTopup"></strong></p>
                <p class="text-xs text-green-600">Saldo saat ini: <span id="saldoSiswaTopup"></span></p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nominal Top-up (Rp)</label>
                <input type="number" name="nominal" min="1000" step="1000" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>
            <button type="submit" class="w-full bg-green-600 text-white py-2.5 rounded-lg font-medium hover:bg-green-700 transition"><i class="fa-solid fa-plus mr-1"></i> Top-up Saldo</button>
        </form>
    </div>

    {{-- Sistem Kunci --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4"><i class="fa-solid fa-lock text-green-600 mr-2"></i>Sistem Kunci Aplikasi</h2>

        <div class="mb-4">
            <div class="flex items-center justify-between bg-{{ $statusKunci ? 'red' : 'green' }}-50 rounded-lg p-4">
                <div>
                    <p class="font-medium text-{{ $statusKunci ? 'red' : 'green' }}-800">
                        <i class="fa-solid fa-{{ $statusKunci ? 'lock' : 'lock-open' }} mr-1"></i>
                        Status: {{ $statusKunci ? 'Terkunci' : 'Terbuka' }}
                    </p>
                    <p class="text-xs text-{{ $statusKunci ? 'red' : 'green' }}-600">
                        {{ $statusKunci ? 'Siswa tidak bisa mengakses kantin' : 'Siswa bisa mengakses kantin' }}
                    </p>
                </div>
                <form method="POST" action="{{ route('petugas.kunci-global') }}">
                    @csrf
                    <button type="submit" class="bg-{{ $statusKunci ? 'green' : 'red' }}-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:opacity-90 transition">
                        <i class="fa-solid fa-{{ $statusKunci ? 'lock-open' : 'lock' }} mr-1"></i>{{ $statusKunci ? 'Buka Semua' : 'Kunci Semua' }}
                    </button>
                </form>
            </div>
        </div>

        {{-- Filter Kunci per Kelas/Jurusan --}}
        <h3 class="text-sm font-semibold text-gray-700 mb-3"><i class="fa-solid fa-filter mr-1"></i>Kunci/Buka per Kelas & Jurusan</h3>
        <div class="grid grid-cols-2 gap-3 mb-3">
            <div>
                <label class="block text-xs text-gray-500 mb-1">Filter Kelas</label>
                <select id="filterKelas" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                    <option value="">Semua Kelas</option>
                    @foreach($daftarKelas as $kelas)
                    <option value="{{ $kelas }}">{{ $kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs text-gray-500 mb-1">Filter Jurusan</label>
                <select id="filterJurusan" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                    <option value="">Semua Jurusan</option>
                    @foreach($daftarJurusan as $jurusan)
                    <option value="{{ $jurusan }}">{{ $jurusan }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="flex gap-2 mb-4">
            <form method="POST" action="{{ route('petugas.lock-siswa') }}" class="flex-1" id="formLockFilter">
                @csrf
                <input type="hidden" name="kelas" id="lockKelasInput">
                <input type="hidden" name="jurusan" id="lockJurusanInput">
                <button type="submit" class="w-full bg-red-600 text-white py-2 rounded-lg text-sm font-medium hover:bg-red-700 transition">
                    <i class="fa-solid fa-lock mr-1"></i> Kunci
                </button>
            </form>
            <form method="POST" action="{{ route('petugas.unlock-siswa') }}" class="flex-1" id="formUnlockFilter">
                @csrf
                <input type="hidden" name="kelas" id="unlockKelasInput">
                <input type="hidden" name="jurusan" id="unlockJurusanInput">
                <button type="submit" class="w-full bg-green-600 text-white py-2 rounded-lg text-sm font-medium hover:bg-green-700 transition">
                    <i class="fa-solid fa-lock-open mr-1"></i> Buka Kunci
                </button>
            </form>
        </div>

        {{-- Cari & Kunci Individu --}}
        <h3 class="text-sm font-semibold text-gray-700 mb-2"><i class="fa-solid fa-user-lock mr-1"></i>Kunci/Buka Siswa Individu</h3>
        <input type="text" id="cariSiswaKunci" placeholder="Cari nama siswa..."
            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none mb-2">
        <button onclick="muatDaftarSiswa()" class="w-full bg-gray-100 text-gray-700 py-2 rounded-lg text-sm font-medium hover:bg-gray-200 transition mb-3">
            <i class="fa-solid fa-list mr-1"></i> Tampilkan Daftar Siswa
        </button>
        <div id="daftarSiswaKunci" class="space-y-2 max-h-64 overflow-y-auto"></div>
    </div>
</div>

@push('scripts')
<script>
    const inputCari = document.getElementById('inputCariSiswa');
    const hasilCari = document.getElementById('hasilCariSiswa');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    let debounceTimer;

    inputCari.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        const query = this.value.trim();
        if (query.length < 2) { hasilCari.innerHTML = ''; return; }

        debounceTimer = setTimeout(() => {
            fetch(`{{ route('petugas.cari-siswa') }}?pencarian=${encodeURIComponent(query)}`, {
                headers: { 'Accept': 'application/json' }
            })
            .then(r => r.json())
            .then(data => {
                hasilCari.innerHTML = '';
                data.forEach(s => {
                    const div = document.createElement('div');
                    div.className = 'p-3 bg-gray-50 rounded-lg cursor-pointer hover:bg-green-50 transition';
                    div.innerHTML = `<p class="text-sm font-medium text-gray-800">${s.nama_lengkap}</p><p class="text-xs text-gray-500">${s.email} | Saldo: Rp ${Number(s.saldo).toLocaleString('id-ID')}</p>`;
                    div.onclick = () => pilihSiswa(s);
                    hasilCari.appendChild(div);
                });
            });
        }, 300);
    });

    function pilihSiswa(s) {
        document.getElementById('idPenggunaTopup').value = s.id_pengguna;
        document.getElementById('namaSiswaTopup').textContent = s.nama_lengkap;
        document.getElementById('saldoSiswaTopup').textContent = 'Rp ' + Number(s.saldo).toLocaleString('id-ID');
        document.getElementById('formTopup').classList.remove('hidden');
        hasilCari.innerHTML = '';
        inputCari.value = s.nama_lengkap;
    }

    // Sync filter selects ke hidden inputs
    const fKelas = document.getElementById('filterKelas');
    const fJurusan = document.getElementById('filterJurusan');
    function syncFilters() {
        document.getElementById('lockKelasInput').value = fKelas.value;
        document.getElementById('lockJurusanInput').value = fJurusan.value;
        document.getElementById('unlockKelasInput').value = fKelas.value;
        document.getElementById('unlockJurusanInput').value = fJurusan.value;
    }
    fKelas.addEventListener('change', syncFilters);
    fJurusan.addEventListener('change', syncFilters);

    // Daftar Siswa Kunci
    function muatDaftarSiswa() {
        const kelas = fKelas.value;
        const jurusan = fJurusan.value;
        const pencarian = document.getElementById('cariSiswaKunci').value.trim();
        let url = `{{ route('petugas.daftar-siswa-kunci') }}?`;
        if (kelas) url += `kelas=${encodeURIComponent(kelas)}&`;
        if (jurusan) url += `jurusan=${encodeURIComponent(jurusan)}&`;
        if (pencarian) url += `pencarian=${encodeURIComponent(pencarian)}&`;

        fetch(url, { headers: { 'Accept': 'application/json' } })
        .then(r => r.json())
        .then(data => {
            const container = document.getElementById('daftarSiswaKunci');
            container.innerHTML = '';
            if (data.length === 0) {
                container.innerHTML = '<p class="text-sm text-gray-400 text-center py-4">Tidak ada siswa ditemukan</p>';
                return;
            }
            data.forEach(s => {
                const isLocked = s.terkunci;
                const hasOverride = s.unlock_override;
                let statusLabel = '';
                let statusClass = '';
                if (isLocked) {
                    statusLabel = 'Terkunci';
                    statusClass = 'bg-red-100 text-red-700';
                } else if (hasOverride) {
                    statusLabel = 'Override Unlock';
                    statusClass = 'bg-blue-100 text-blue-700';
                } else {
                    statusLabel = 'Terbuka';
                    statusClass = 'bg-green-100 text-green-700';
                }

                const div = document.createElement('div');
                div.className = 'flex items-center justify-between p-3 bg-gray-50 rounded-lg';
                div.innerHTML = `
                    <div class="flex-1 min-w-0 mr-3">
                        <p class="text-sm font-medium text-gray-800 truncate">${s.nama_lengkap}</p>
                        <p class="text-xs text-gray-500">${s.kelas || '-'} / ${s.jurusan || '-'}</p>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-medium ${statusClass} mr-2">${statusLabel}</span>
                    <form method="POST" action="{{ route('petugas.toggle-kunci-individu') }}">
                        <input type="hidden" name="_token" value="${csrfToken}">
                        <input type="hidden" name="id_pengguna" value="${s.id_pengguna}">
                        <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-medium transition ${isLocked ? 'bg-green-600 text-white hover:bg-green-700' : 'bg-red-600 text-white hover:bg-red-700'}">
                            <i class="fa-solid fa-${isLocked ? 'lock-open' : 'lock'} mr-1"></i>${isLocked ? 'Buka' : 'Kunci'}
                        </button>
                    </form>
                `;
                container.appendChild(div);
            });
        });
    }

    // Auto-search on enter key in search field
    document.getElementById('cariSiswaKunci').addEventListener('keydown', function(e) {
        if (e.key === 'Enter') { e.preventDefault(); muatDaftarSiswa(); }
    });
</script>
@endpush
@endsection
