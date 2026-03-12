@extends('layouts.app')
@section('judul', 'Detail Pesanan - Jajanin')
@section('breadcrumb')
<a href="{{ route('siswa.beranda') }}" class="text-green-600 hover:underline">Beranda</a>
<i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
<a href="{{ route('siswa.pesanan.saya') }}" class="text-green-600 hover:underline">Pesanan Saya</a>
<i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
<span class="text-gray-700 font-medium">Detail Pesanan</span>
@endsection
@section('konten')

<div class="max-w-lg mx-auto">
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="text-center mb-5">
            <div class="bg-green-600 text-white rounded-2xl py-8 px-4 mb-4">
                <p class="text-xs uppercase tracking-widest opacity-80 mb-1">Nomor Antrean</p>
                <p class="text-6xl font-black">{{ $pesanan->nomor_antrean }}</p>
            </div>
            @php
                $statusIcon = match($pesanan->status_pesanan) {
                    'Menunggu' => 'fa-clock',
                    'Diproses' => 'fa-fire-burner',
                    'Siap Diambil' => 'fa-bell',
                    'Selesai' => 'fa-circle-check',
                    default => 'fa-circle-xmark',
                };
                $statusColor = match($pesanan->status_pesanan) {
                    'Menunggu' => 'bg-yellow-50 text-yellow-700 border-yellow-200',
                    'Diproses' => 'bg-blue-50 text-blue-700 border-blue-200',
                    'Siap Diambil' => 'bg-green-50 text-green-700 border-green-200',
                    'Selesai' => 'bg-gray-50 text-gray-600 border-gray-200',
                    default => 'bg-red-50 text-red-700 border-red-200',
                };
            @endphp
            <span class="inline-flex items-center gap-1 px-3 py-1.5 text-sm rounded-full font-medium border {{ $statusColor }}">
                <i class="fa-solid {{ $statusIcon }}"></i> {{ $pesanan->status_pesanan }}
            </span>
        </div>

        <div class="space-y-3">
            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Kantin</span>
                <span class="text-gray-800 font-medium">{{ $pesanan->kantin->nama_kantin }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Waktu Pesan</span>
                <span class="text-gray-800">{{ $pesanan->waktu_pesan->format('d M Y, H:i') }}</span>
            </div>
            <hr class="border-gray-100">
            @foreach($pesanan->detailPesanan as $d)
            <div class="flex justify-between text-sm">
                <span class="text-gray-600">{{ $d->menu->nama_menu }} x {{ $d->jumlah }}</span>
                <span class="text-gray-600">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</span>
            </div>
            @endforeach
            <hr class="border-gray-100">
            <div class="flex justify-between font-bold text-base">
                <span>Total</span>
                <span class="text-green-600">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</span>
            </div>
        </div>

        @if($pesanan->status_pesanan === 'Siap Diambil')
        <div class="mt-6">
            <div class="relative w-full h-14 bg-gray-200 rounded-full overflow-hidden select-none" id="slider-detail">
                <div class="absolute inset-0 flex items-center justify-center text-sm text-gray-500 font-medium pointer-events-none">
                    Geser untuk ambil pesanan <i class="fa-solid fa-arrow-right ml-1"></i>
                </div>
                <div class="absolute left-0 top-0 w-14 h-14 bg-green-600 rounded-full flex items-center justify-center cursor-grab active:cursor-grabbing shadow-lg z-10 slider-thumb-detail">
                    <i class="fa-solid fa-check text-white text-xl"></i>
                </div>
            </div>
        </div>

        @push('scripts')
        <script>
            const thumb = document.querySelector('.slider-thumb-detail');
            const slider = document.getElementById('slider-detail');
            let startX, currentX, sliderWidth;

            function onStart(e) {
                e.preventDefault();
                startX = e.type.includes('mouse') ? e.clientX : e.touches[0].clientX;
                sliderWidth = slider.offsetWidth - thumb.offsetWidth;
                document.addEventListener('mousemove', onMove);
                document.addEventListener('mouseup', onEnd);
                document.addEventListener('touchmove', onMove, {passive: false});
                document.addEventListener('touchend', onEnd);
            }

            function onMove(e) {
                e.preventDefault();
                currentX = (e.type.includes('mouse') ? e.clientX : e.touches[0].clientX) - startX;
                if (currentX < 0) currentX = 0;
                if (currentX > sliderWidth) currentX = sliderWidth;
                thumb.style.transform = `translateX(${currentX}px)`;
            }

            function onEnd() {
                document.removeEventListener('mousemove', onMove);
                document.removeEventListener('mouseup', onEnd);
                document.removeEventListener('touchmove', onMove);
                document.removeEventListener('touchend', onEnd);

                if (currentX >= sliderWidth * 0.85) {
                    fetch(`/pesanan/{{ $pesanan->id_pesanan }}/klaim`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                            'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                        },
                        body: new URLSearchParams({ _method: 'PUT' }).toString()
                    })
                    .then(r => r.json())
                    .then(() => location.reload());
                } else {
                    thumb.style.transform = 'translateX(0)';
                }
            }

            thumb.addEventListener('mousedown', onStart);
            thumb.addEventListener('touchstart', onStart, {passive: false});
        </script>
        @endpush
        @endif
    </div>
</div>
@endsection
