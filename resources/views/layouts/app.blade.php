<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Jajanin')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        hijau: { 50:'#f0fdf4', 100:'#dcfce7', 200:'#bbf7d0', 500:'#22c55e', 600:'#16a34a', 700:'#15803d', 800:'#166534' }
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Inter', sans-serif; }
        .sidebar-overlay { background: rgba(0,0,0,0.4); }
        @keyframes pulse-green {
            0%, 100% { box-shadow: 0 0 0 0 rgba(22,163,74,0.4); }
            50% { box-shadow: 0 0 0 12px rgba(22,163,74,0); }
        }
        .antrean-pulse { animation: pulse-green 2s infinite; }
        @keyframes slideInRight { from { transform: translateX(100%); } to { transform: translateX(0); } }
        @keyframes slideOutRight { from { transform: translateX(0); } to { transform: translateX(100%); } }
        @keyframes slideInLeft { from { transform: translateX(-100%); } to { transform: translateX(0); } }
        @keyframes slideOutLeft { from { transform: translateX(0); } to { transform: translateX(-100%); } }
        @keyframes toastIn { from { transform: translateX(100%); opacity:0; } to { transform: translateX(0); opacity:1; } }
        @keyframes toastOut { from { transform: translateX(0); opacity:1; } to { transform: translateX(100%); opacity:0; } }
        .cart-sidebar-enter { animation: slideInRight 0.3s ease forwards; }
        .cart-sidebar-exit { animation: slideOutRight 0.3s ease forwards; }
        .nav-sidebar-enter { animation: slideInLeft 0.3s ease forwards; }
        .nav-sidebar-exit { animation: slideOutLeft 0.3s ease forwards; }
        .toast-enter { animation: toastIn 0.4s ease forwards; }
        .toast-exit { animation: toastOut 0.4s ease forwards; }
        .line-clamp-1 { display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50 min-h-screen text-gray-800">

    {{-- Top Bar --}}
    @auth
    <header class="bg-white border-b border-gray-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 h-14 flex items-center justify-between">
            {{-- Left: Hamburger --}}
            <button onclick="toggleNavSidebar()" class="w-10 h-10 flex items-center justify-center rounded-lg hover:bg-gray-100 transition">
                <i class="fa-solid fa-bars text-gray-700 text-lg"></i>
            </button>

            {{-- Center: Brand --}}
            <span class="text-lg font-bold text-green-600">Jajanin</span>

            {{-- Right: Balance, Cart, Name --}}
            <div class="flex items-center gap-3">
                <span class="text-xs bg-green-50 text-green-700 px-2.5 py-1 rounded-full font-semibold border border-green-200">
                    <i class="fa-solid fa-wallet mr-1"></i>Rp {{ number_format(Auth::user()->saldo, 0, ',', '.') }}
                </span>
                <button onclick="toggleCartSidebar()" class="relative w-10 h-10 flex items-center justify-center rounded-lg hover:bg-gray-100 transition">
                    <i class="fa-solid fa-cart-shopping text-gray-700"></i>
                    @php $jmlKeranjang = count(session('keranjang', [])); @endphp
                    @if($jmlKeranjang > 0)
                    <span class="absolute top-1 right-1 bg-green-600 text-white text-[10px] rounded-full w-4 h-4 flex items-center justify-center font-bold">{{ $jmlKeranjang }}</span>
                    @endif
                </button>
                <div class="hidden sm:flex items-center gap-2">
                    @if(Auth::user()->foto_profil)
                    <img src="{{ asset('storage/' . Auth::user()->foto_profil) }}" class="w-7 h-7 rounded-full object-cover">
                    @else
                    <div class="w-7 h-7 rounded-full bg-green-600 flex items-center justify-center">
                        <span class="text-white text-xs font-bold">{{ strtoupper(substr(Auth::user()->nama_lengkap, 0, 1)) }}</span>
                    </div>
                    @endif
                    <span class="text-sm font-medium text-gray-700 max-w-[120px] truncate">{{ Auth::user()->nama_lengkap }}</span>
                </div>
            </div>
        </div>
    </header>
    @endauth

    {{-- Navigation Sidebar (left) --}}
    @auth
    <div id="navOverlay" class="fixed inset-0 sidebar-overlay z-50 hidden" onclick="toggleNavSidebar()"></div>
    <aside id="navSidebar" class="fixed top-0 left-0 h-full w-72 bg-white shadow-xl z-50 -translate-x-full transition-transform flex flex-col">
        {{-- Sidebar Header --}}
        <div class="p-5 border-b border-gray-100">
            <div class="flex items-center gap-3">
                @if(Auth::user()->foto_profil)
                <img src="{{ asset('storage/' . Auth::user()->foto_profil) }}" class="w-11 h-11 rounded-full object-cover">
                @else
                <div class="w-11 h-11 rounded-full bg-green-600 flex items-center justify-center">
                    <span class="text-white text-lg font-bold">{{ strtoupper(substr(Auth::user()->nama_lengkap, 0, 1)) }}</span>
                </div>
                @endif
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-gray-800 truncate">{{ Auth::user()->nama_lengkap }}</p>
                    <p class="text-xs text-gray-500">{{ Auth::user()->peran->nama_peran }}</p>
                </div>
                <button onclick="toggleNavSidebar()" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100">
                    <i class="fa-solid fa-xmark text-gray-500"></i>
                </button>
            </div>
        </div>

        {{-- Sidebar Nav Links --}}
        <nav class="flex-1 overflow-y-auto py-3 px-3">
            <a href="{{ route('siswa.beranda') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('siswa.beranda') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }} transition">
                <i class="fa-solid fa-house w-5 text-center"></i> Beranda
            </a>
            <a href="{{ route('siswa.pesanan.saya') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('siswa.pesanan.*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }} transition">
                <i class="fa-solid fa-clipboard-list w-5 text-center"></i> Pesanan Saya
            </a>
            <a href="{{ route('siswa.leaderboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('siswa.leaderboard') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }} transition">
                <i class="fa-solid fa-trophy w-5 text-center"></i> Leaderboard
            </a>
            <a href="{{ route('siswa.profil') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('siswa.profil') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }} transition">
                <i class="fa-solid fa-user w-5 text-center"></i> Profil
            </a>
            <a href="{{ route('siswa.topup.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('siswa.topup.*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }} transition">
                <i class="fa-solid fa-plus-circle w-5 text-center"></i> Top Up Saldo
            </a>

            @if(Auth::user()->apakahAdmin())
            <div class="border-t border-gray-100 my-2"></div>
            <p class="px-3 text-[10px] font-semibold text-gray-400 uppercase tracking-wider mb-1">Admin</p>
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }} transition">
                <i class="fa-solid fa-gauge-high w-5 text-center"></i> Dashboard
            </a>
            <a href="{{ route('admin.pengguna.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('admin.pengguna.*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }} transition">
                <i class="fa-solid fa-users w-5 text-center"></i> Manajemen Pengguna
            </a>
            <a href="{{ route('admin.kantin.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('admin.kantin.*') || request()->routeIs('admin.menu.margin') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }} transition">
                <i class="fa-solid fa-store w-5 text-center"></i> Manajemen Kantin & Margin
            </a>
            <a href="{{ route('admin.atur-margin') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('admin.atur-margin') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }} transition">
                <i class="fa-solid fa-percent w-5 text-center"></i> Atur Margin
            </a>
            <a href="{{ route('admin.kelas.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('admin.kelas.*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }} transition">
                <i class="fa-solid fa-graduation-cap w-5 text-center"></i> Kelola Kelas
            </a>
            <a href="{{ route('admin.jurusan.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('admin.jurusan.*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }} transition">
                <i class="fa-solid fa-book w-5 text-center"></i> Kelola Jurusan
            </a>
            <a href="{{ route('admin.kategori.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('admin.kategori.*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }} transition">
                <i class="fa-solid fa-tags w-5 text-center"></i> Kategori Menu
            </a>
            @endif

            @if(Auth::user()->apakahPetugas())
            <div class="border-t border-gray-100 my-2"></div>
            <p class="px-3 text-[10px] font-semibold text-gray-400 uppercase tracking-wider mb-1">Petugas</p>
            <a href="{{ route('petugas.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('petugas.*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }} transition">
                <i class="fa-solid fa-gauge-high w-5 text-center"></i> Dashboard Petugas
            </a>
            <a href="{{ route('petugas.penarikan.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('petugas.penarikan.*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }} transition">
                <i class="fa-solid fa-money-check-dollar w-5 text-center"></i> Penarikan Penjual
            </a>
            <a href="{{ route('petugas.topup.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('petugas.topup.*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }} transition">
                <i class="fa-solid fa-plus-circle w-5 text-center"></i> Persetujuan Top Up
            </a>
            @endif

            @if(Auth::user()->apakahPenjual())
            <div class="border-t border-gray-100 my-2"></div>
            <p class="px-3 text-[10px] font-semibold text-gray-400 uppercase tracking-wider mb-1">Penjual</p>
            <a href="{{ route('penjual.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('penjual.*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }} transition">
                <i class="fa-solid fa-kitchen-set w-5 text-center"></i> Dashboard Dapur
            </a>
            <a href="{{ route('penjual.pesanan-masuk') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('penjual.pesanan-masuk') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }} transition">
                <i class="fa-solid fa-history w-5 text-center"></i> Riwayat Pesanan
            </a>
            <a href="{{ route('penjual.penarikan.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('penjual.penarikan.*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }} transition">
                <i class="fa-solid fa-wallet w-5 text-center"></i> Tarik Saldo
            </a>
            <a href="{{ route('penjual.topup.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('penjual.topup.*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }} transition">
                <i class="fa-solid fa-plus-circle w-5 text-center"></i> Top Up Saldo
            </a>
            @endif
        </nav>

        {{-- Sidebar Footer --}}
        <div class="p-3 border-t border-gray-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-red-600 hover:bg-red-50 transition">
                    <i class="fa-solid fa-right-from-bracket w-5 text-center"></i> Keluar
                </button>
            </form>
        </div>
    </aside>
    @endauth

    {{-- Cart Sidebar (right) --}}
    @auth
    <div id="cartOverlay" class="fixed inset-0 sidebar-overlay z-50 hidden" onclick="toggleCartSidebar()"></div>
    <aside id="cartSidebar" class="fixed top-0 right-0 h-full w-full sm:w-[380px] bg-white shadow-xl z-50 translate-x-full transition-transform flex flex-col">
        <div class="p-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="font-bold text-gray-800"><i class="fa-solid fa-cart-shopping mr-2 text-green-600"></i>Keranjang</h2>
            <button onclick="toggleCartSidebar()" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100">
                <i class="fa-solid fa-xmark text-gray-500"></i>
            </button>
        </div>
        <div id="cartContent" class="flex-1 overflow-y-auto p-4">
            <div class="text-center text-gray-400 py-8">
                <i class="fa-solid fa-cart-shopping text-3xl mb-2"></i>
                <p class="text-sm">Memuat keranjang...</p>
            </div>
        </div>
    </aside>
    @endauth

    {{-- Toast Container --}}
    <div id="toastContainer" class="fixed top-16 right-4 z-[100] space-y-2 max-w-sm"></div>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
        @hasSection('breadcrumb')
        <nav class="mb-4 text-sm text-gray-500 flex items-center gap-1.5 flex-wrap">
            @yield('breadcrumb')
        </nav>
        @endif
        @yield('konten')
    </main>

    {{-- Toast + Sidebar Scripts --}}
    <script>
        // Toast notifications
        function showToast(message, type = 'success') {
            const container = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            const icon = type === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation';
            const colors = type === 'success'
                ? 'bg-green-600 text-white'
                : 'bg-red-600 text-white';

            toast.className = `${colors} px-4 py-3 rounded-lg shadow-lg text-sm font-medium flex items-center gap-2 toast-enter`;
            toast.innerHTML = `<i class="fa-solid ${icon}"></i><span>${message}</span>`;
            container.appendChild(toast);

            setTimeout(() => {
                toast.classList.remove('toast-enter');
                toast.classList.add('toast-exit');
                setTimeout(() => toast.remove(), 400);
            }, 3500);
        }

        @if(session('sukses'))
        showToast(@json(session('sukses')), 'success');
        @endif
        @if(session('error'))
        showToast(@json(session('error')), 'error');
        @endif
        @if($errors->any())
        @foreach($errors->all() as $err)
        showToast(@json($err), 'error');
        @endforeach
        @endif

        // Nav Sidebar
        const navSidebar = document.getElementById('navSidebar');
        const navOverlay = document.getElementById('navOverlay');
        let navOpen = false;

        function toggleNavSidebar() {
            navOpen = !navOpen;
            if (navOpen) {
                navSidebar.classList.remove('-translate-x-full');
                navSidebar.classList.add('nav-sidebar-enter');
                navOverlay.classList.remove('hidden');
            } else {
                navSidebar.classList.add('-translate-x-full');
                navSidebar.classList.remove('nav-sidebar-enter');
                navOverlay.classList.add('hidden');
            }
        }

        // Cart Sidebar
        const cartSidebar = document.getElementById('cartSidebar');
        const cartOverlay = document.getElementById('cartOverlay');
        let cartOpen = false;

        function toggleCartSidebar() {
            if (!cartSidebar) return;
            cartOpen = !cartOpen;
            if (cartOpen) {
                cartSidebar.classList.remove('translate-x-full');
                cartSidebar.classList.add('cart-sidebar-enter');
                cartOverlay.classList.remove('hidden');
                loadCart();
            } else {
                cartSidebar.classList.add('translate-x-full');
                cartSidebar.classList.remove('cart-sidebar-enter');
                cartOverlay.classList.add('hidden');
            }
        }

        function loadCart() {
            const content = document.getElementById('cartContent');
            if (!content) return;
            fetch('{{ Auth::check() ? route("siswa.keranjang.data") : "#" }}', {
                headers: { 'Accept': 'application/json' }
            })
            .then(r => r.json())
            .then(data => {
                if (!data.items || data.items.length === 0) {
                    content.innerHTML = `<div class="text-center text-gray-400 py-12">
                        <i class="fa-solid fa-cart-shopping text-4xl mb-3"></i>
                        <p class="text-sm">Keranjang masih kosong</p>
                        <a href="{{ route('siswa.beranda') }}" class="inline-block mt-3 text-green-600 text-sm font-medium hover:underline">Mulai Belanja</a>
                    </div>`;
                    return;
                }
                let html = '<div class="space-y-3">';
                data.items.forEach(item => {
                    html += `<div class="flex gap-3 p-3 bg-gray-50 rounded-xl">
                        ${item.foto ? `<img src="${item.foto}" class="w-14 h-14 rounded-lg object-cover flex-shrink-0">` : `<div class="w-14 h-14 rounded-lg bg-green-50 flex items-center justify-center flex-shrink-0"><i class="fa-solid fa-bowl-food text-green-300"></i></div>`}
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-sm text-gray-800 truncate">${item.nama_menu}</p>
                            <p class="text-xs text-gray-500">${item.nama_kantin}</p>
                            <p class="text-xs text-gray-600 mt-0.5">Rp ${Number(item.harga).toLocaleString('id-ID')}</p>
                            <div class="flex items-center gap-2 mt-1">
                                <label class="text-xs text-gray-600">Qty:</label>
                                <input type="number" id="cart-qty-${item.id_menu}" value="${item.jumlah}" min="1" max="99" 
                                    onchange="updateJumlahCart(${item.id_menu}, this.value)"
                                    class="w-12 px-2 py-1 border border-gray-300 rounded text-xs font-semibold text-center focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                            </div>
                        </div>
                        <div class="text-right flex flex-col items-end justify-between">
                            <span class="text-sm font-bold text-green-600">Rp ${Number(item.subtotal).toLocaleString('id-ID')}</span>
                            <button onclick="hapusDariKeranjang(${item.id_menu})" class="text-red-500 hover:text-red-700 text-xs mt-1"><i class="fa-solid fa-trash"></i></button>
                        </div>
                    </div>`;
                });
                html += '</div>';

                // Summary
                html += `<div class="mt-4 pt-4 border-t border-gray-200">
                    <div class="flex justify-between text-sm text-gray-600 mb-1">
                        <span>Saldo Anda</span>
                        <span>Rp ${Number(data.saldo).toLocaleString('id-ID')}</span>
                    </div>
                    <div class="flex justify-between font-bold text-base mt-2">
                        <span>Total</span>
                        <span class="text-green-600">Rp ${Number(data.total).toLocaleString('id-ID')}</span>
                    </div>`;
                if (data.limit_harian > 0) {
                    html += `<p class="text-xs text-gray-400 mt-1">Limit harian: Rp ${Number(data.limit_harian).toLocaleString('id-ID')}</p>`;
                    if (data.sisa_limit !== null) {
                        html += `<p class="text-xs ${data.sisa_limit < data.total ? 'text-red-500 font-medium' : 'text-green-600'} mt-0.5">Sisa limit: Rp ${Number(data.sisa_limit).toLocaleString('id-ID')}</p>`;
                    }
                }
                html += `<form method="POST" action="{{ route('siswa.checkout') }}" class="mt-3">
                        <input type="hidden" name="_token" value="${document.querySelector('meta[name=csrf-token]').content}">
                        <button type="submit" class="w-full py-3 rounded-xl font-semibold text-sm transition ${data.saldo < data.total ? 'bg-gray-300 text-gray-500 cursor-not-allowed' : 'bg-green-600 text-white hover:bg-green-700'}" ${data.saldo < data.total ? 'disabled' : ''}>
                            ${data.saldo < data.total ? 'Saldo Tidak Cukup' : '<i class="fa-solid fa-bag-shopping mr-1"></i> Bayar & Pesan'}
                        </button>
                    </form>
                </div>`;

                // Rekomendasi
                if (data.rekomendasi && data.rekomendasi.length > 0) {
                    html += `<div class="mt-4 pt-4 border-t border-gray-200">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2"><i class="fa-solid fa-wand-magic-sparkles mr-1"></i>Rekomendasi</p>`;
                    data.rekomendasi.forEach(r => {
                        html += `<div class="flex justify-between items-center py-2 border-b border-gray-100 last:border-0">
                            <div><p class="text-sm font-medium text-gray-700">${r.nama_menu}</p><p class="text-xs text-gray-400">${r.nama_kantin}</p></div>
                            <span class="text-sm font-semibold text-green-600">Rp ${Number(r.harga).toLocaleString('id-ID')}</span>
                        </div>`;
                    });
                    html += '</div>';
                }

                content.innerHTML = html;
            })
            .catch(() => {
                content.innerHTML = '<p class="text-center text-gray-400 py-8 text-sm">Gagal memuat keranjang</p>';
            });
        }

        function updateQty(idMenu, jumlah) {
            jumlah = parseInt(jumlah);
            if (jumlah < 1 || isNaN(jumlah)) {
                document.getElementById(`qty-${idMenu}`).value = 1;
                return;
            }
            if (jumlah > 99) {
                document.getElementById(`qty-${idMenu}`).value = 99;
                jumlah = 99;
            }
            fetch(`/keranjang/${idMenu}`, {
                method: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ jumlah: jumlah })
            })
            .then(r => r.json())
            .then(() => loadCart());
        }

        function updateJumlahCart(idMenu, jumlah) {
            jumlah = parseInt(jumlah);
            if (jumlah < 1 || isNaN(jumlah)) {
                document.getElementById(`cart-qty-${idMenu}`).value = 1;
                return;
            }
            if (jumlah > 99) {
                document.getElementById(`cart-qty-${idMenu}`).value = 99;
                jumlah = 99;
            }
            fetch(`/keranjang/${idMenu}`, {
                method: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ jumlah: jumlah })
            })
            .then(r => r.json())
            .then(() => loadCart());
        }

        function hapusDariKeranjang(idMenu) {
            fetch(`/keranjang/${idMenu}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json'
                }
            })
            .then(r => r.json())
            .then(data => {
                loadCart();
                showToast('Menu dihapus dari keranjang', 'success');
                // Update badge
                const badges = document.querySelectorAll('.cart-badge');
                badges.forEach(b => {
                    if (data.jumlah_keranjang > 0) {
                        b.textContent = data.jumlah_keranjang;
                        b.classList.remove('hidden');
                    } else {
                        b.classList.add('hidden');
                    }
                });
                setTimeout(() => location.reload(), 500);
            });
        }
    </script>

    @stack('scripts')
</body>
</html>
