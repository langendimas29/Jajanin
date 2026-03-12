@extends('layouts.app')
@section('judul', 'Pesanan Saya - Jajanin')
@section('breadcrumb')
<a href="{{ route('siswa.beranda') }}" class="text-green-600 hover:underline">Beranda</a>
<i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
<span class="text-gray-700 font-medium">Pesanan Saya</span>
@endsection
@section('konten')
<h1 class="text-xl font-bold text-gray-800 mb-5"><i class="fa-solid fa-clipboard-list mr-2 text-green-600"></i>Pesanan Saya</h1>

<div class="space-y-4">
    @forelse($pesanan as $p)
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <div class="flex justify-between items-start mb-3">
            <div>
                <span class="text-2xl font-black text-green-600">#{{ $p->nomor_antrean }}</span>
                <p class="text-sm text-gray-500 mt-0.5">{{ $p->kantin->nama_kantin }}</p>
                <p class="text-xs text-gray-400">{{ $p->waktu_pesan->format('d M Y, H:i') }}</p>
            </div>
            @php
                $statusIcon = match($p->status_pesanan) {
                    'Menunggu' => 'fa-clock',
                    'Diproses' => 'fa-fire-burner',
                    'Siap Diambil' => 'fa-bell',
                    'Selesai' => 'fa-circle-check',
                    default => 'fa-circle-xmark',
                };
                $statusColor = match($p->status_pesanan) {
                    'Menunggu' => 'bg-yellow-50 text-yellow-700 border-yellow-200',
                    'Diproses' => 'bg-blue-50 text-blue-700 border-blue-200',
                    'Siap Diambil' => 'bg-green-50 text-green-700 border-green-200',
                    'Selesai' => 'bg-gray-50 text-gray-600 border-gray-200',
                    default => 'bg-red-50 text-red-700 border-red-200',
                };
            @endphp
            <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs rounded-full font-medium border {{ $statusColor }}">
                <i class="fa-solid {{ $statusIcon }} text-[10px]"></i> {{ $p->status_pesanan }}
            </span>
        </div>

        <div class="space-y-1 mb-3">
            @foreach($p->detailPesanan as $d)
            <div class="flex justify-between text-sm">
                <span class="text-gray-600">{{ $d->menu->nama_menu }} x {{ $d->jumlah }}</span>
                <span class="text-gray-500">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</span>
            </div>
            @endforeach
        </div>

        <div class="flex justify-between items-center border-t border-gray-100 pt-3">
            <span class="font-bold text-green-600">Rp {{ number_format($p->total_harga, 0, ',', '.') }}</span>

            @if($p->status_pesanan === 'Siap Diambil')
            <div class="relative w-56 h-11 bg-gray-200 rounded-full overflow-hidden select-none" id="slider-{{ $p->id_pesanan }}">
                <div class="absolute inset-0 flex items-center justify-center text-xs text-gray-500 font-medium pointer-events-none">
                    Geser untuk ambil <i class="fa-solid fa-arrow-right ml-1"></i>
                </div>
                <div class="absolute left-0 top-0 w-11 h-11 bg-green-600 rounded-full flex items-center justify-center cursor-grab active:cursor-grabbing shadow-lg z-10 slider-thumb"
                    data-pesanan="{{ $p->id_pesanan }}">
                    <i class="fa-solid fa-check text-white"></i>
                </div>
            </div>
            @endif
        </div>

        {{-- Ulasan --}}
        @if($p->status_pesanan === 'Selesai' && $p->ulasan->isEmpty())
        <div class="mt-3 border-t border-gray-100 pt-3">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2"><i class="fa-solid fa-star mr-1"></i>Beri Ulasan</p>
            @foreach($p->detailPesanan as $d)
            <form method="POST" action="{{ route('siswa.ulasan') }}" class="flex items-center gap-2 mb-2">
                @csrf
                <input type="hidden" name="id_pesanan" value="{{ $p->id_pesanan }}">
                <input type="hidden" name="id_menu" value="{{ $d->menu->id_menu }}">
                <span class="text-sm text-gray-600 w-24 truncate">{{ $d->menu->nama_menu }}</span>
                <select name="rating" required class="px-2 py-1.5 border border-gray-200 rounded-lg text-xs focus:ring-1 focus:ring-green-500 focus:border-green-500 outline-none">
                    <option value="5">5</option>
                    <option value="4">4</option>
                    <option value="3">3</option>
                    <option value="2">2</option>
                    <option value="1">1</option>
                </select>
                <input type="text" name="komentar" placeholder="Komentar..." class="flex-1 px-3 py-1.5 border border-gray-200 rounded-lg text-xs focus:ring-1 focus:ring-green-500 focus:border-green-500 outline-none">
                <button type="submit" class="bg-green-600 text-white px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-green-700 transition">Kirim</button>
            </form>
            @endforeach
        </div>
        @endif
    </div>
    @empty
    <div class="text-center py-16">
        <i class="fa-solid fa-clipboard-list text-4xl text-gray-300 mb-3"></i>
        <p class="text-gray-500 mb-4">Belum ada pesanan</p>
        <a href="{{ route('siswa.beranda') }}" class="bg-green-600 text-white px-6 py-2.5 rounded-lg text-sm font-medium hover:bg-green-700 transition">Mulai Pesan</a>
    </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $pesanan->links() }}
</div>

@push('scripts')
<script>
    document.querySelectorAll('.slider-thumb').forEach(thumb => {
        let startX = 0;
        let currentX = 0;
        let sliderWidth = 0;
        let isDragging = false;
        const idPesanan = thumb.dataset.pesanan;
        const slider = thumb.parentElement;

        thumb.style.touchAction = 'none';

        function onStart(e) {
            isDragging = true;
            startX = e.clientX;
            currentX = 0;
            sliderWidth = slider.offsetWidth - thumb.offsetWidth;
            thumb.setPointerCapture(e.pointerId);
        }

        function onMove(e) {
            if (!isDragging) return;
            currentX = e.clientX - startX;
            if (currentX < 0) currentX = 0;
            if (currentX > sliderWidth) currentX = sliderWidth;
            thumb.style.transform = `translateX(${currentX}px)`;
        }

        function onEnd(e) {
            if (!isDragging) return;
            isDragging = false;
            thumb.releasePointerCapture(e.pointerId);

            if (currentX >= sliderWidth * 0.85) {
                fetch(`/pesanan/${idPesanan}/klaim`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                    },
                    body: new URLSearchParams({ _method: 'PUT' }).toString()
                })
                .then(async (r) => {
                    if (!r.ok) {
                        const text = await r.text();
                        throw new Error(text || 'Gagal klaim pesanan');
                    }
                    return r.json();
                })
                .then(() => location.reload())
                .catch(() => {
                    thumb.style.transform = 'translateX(0)';
                    if (typeof showToast === 'function') {
                        showToast('Gagal klaim pesanan. Coba lagi.', 'error');
                    }
                });
            } else {
                thumb.style.transform = 'translateX(0)';
            }
        }

        thumb.addEventListener('pointerdown', onStart);
        thumb.addEventListener('pointermove', onMove);
        thumb.addEventListener('pointerup', onEnd);
        thumb.addEventListener('pointercancel', () => {
            isDragging = false;
            thumb.style.transform = 'translateX(0)';
        });
    });
</script>
@endpush
@endsection
