@extends('layouts.app')
@section('judul', $menu->nama_menu . ' - Jajanin')
@section('breadcrumb')
<a href="{{ route('siswa.beranda') }}" class="text-green-600 hover:underline">Beranda</a>
<i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
<a href="{{ route('siswa.kantin', $menu->id_kantin) }}" class="text-green-600 hover:underline">{{ $menu->kantin->nama_kantin }}</a>
<i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
<span class="text-gray-700 font-medium">{{ $menu->nama_menu }}</span>
@endsection
@section('konten')

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Image Slider --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        @php
            $fotos = $menu->fotoMenu;
            $hasFotoLama = $menu->foto_menu && $fotos->isEmpty();
        @endphp

        @if($fotos->count() > 1)
        <div class="relative">
            <div id="sliderContainer" class="overflow-hidden cursor-grab active:cursor-grabbing">
                <div id="sliderTrack" class="flex transition-transform duration-300" style="width: {{ $fotos->count() * 100 }}%">
                    @foreach($fotos as $foto)
                    <div class="w-full flex-shrink-0" style="width: {{ 100 / $fotos->count() }}%">
                        <img src="{{ asset('storage/' . $foto->path_foto) }}" alt="{{ $menu->nama_menu }}" class="w-full aspect-square object-contain bg-gray-50 cursor-pointer" onclick="bukaFullscreen('{{ asset('storage/' . $foto->path_foto) }}')">
                    </div>
                    @endforeach
                </div>
            </div>
            <button onclick="slideImage(-1)" class="absolute left-2 top-1/2 -translate-y-1/2 w-9 h-9 bg-white/80 rounded-full flex items-center justify-center shadow hover:bg-white transition">
                <i class="fa-solid fa-chevron-left text-gray-700 text-sm"></i>
            </button>
            <button onclick="slideImage(1)" class="absolute right-2 top-1/2 -translate-y-1/2 w-9 h-9 bg-white/80 rounded-full flex items-center justify-center shadow hover:bg-white transition">
                <i class="fa-solid fa-chevron-right text-gray-700 text-sm"></i>
            </button>
            <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex gap-1.5">
                @foreach($fotos as $i => $foto)
                <div class="slider-dot w-2 h-2 rounded-full {{ $i === 0 ? 'bg-green-600' : 'bg-gray-400' }} transition"></div>
                @endforeach
            </div>
        </div>
        @elseif($fotos->count() === 1)
        <img src="{{ asset('storage/' . $fotos->first()->path_foto) }}" alt="{{ $menu->nama_menu }}" class="w-full aspect-square object-contain bg-gray-50 cursor-pointer" onclick="bukaFullscreen('{{ asset('storage/' . $fotos->first()->path_foto) }}')">
        @elseif($hasFotoLama)
        <img src="{{ asset('storage/' . $menu->foto_menu) }}" alt="{{ $menu->nama_menu }}" class="w-full aspect-square object-contain bg-gray-50 cursor-pointer" onclick="bukaFullscreen('{{ asset('storage/' . $menu->foto_menu) }}')">
        @else
        <div class="w-full aspect-square bg-green-50 flex items-center justify-center">
            <i class="fa-solid {{ $menu->jenis_menu === 'Minuman' ? 'fa-mug-hot' : 'fa-bowl-food' }} text-6xl text-green-200"></i>
        </div>
        @endif
    </div>

    {{-- Fullscreen Image Modal --}}
    <div id="modalFullscreen" class="hidden fixed inset-0 z-[200] bg-black/90 flex items-center justify-center" onclick="tutupFullscreen()">
        <button class="absolute top-4 right-4 w-10 h-10 bg-white/20 rounded-full flex items-center justify-center text-white hover:bg-white/30 transition z-10">
            <i class="fa-solid fa-xmark text-xl"></i>
        </button>
        <img id="fullscreenImg" src="" class="max-w-full max-h-full object-contain" onclick="event.stopPropagation()">
    </div>

    {{-- Detail --}}
    <div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <h1 class="text-xl font-bold text-gray-800">{{ $menu->nama_menu }}</h1>
                    <p class="text-sm text-gray-500 mt-0.5">{{ $menu->kantin->nama_kantin }}</p>
                </div>
                @if($menu->jenis_menu)
                <span class="px-2 py-0.5 text-xs rounded-full {{ $menu->jenis_menu === 'Minuman' ? 'bg-blue-50 text-blue-600 border border-blue-200' : 'bg-orange-50 text-orange-600 border border-orange-200' }} font-medium">{{ $menu->jenis_menu }}</span>
                @endif
            </div>

            <p class="text-2xl font-bold text-green-600 mb-4">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>

            <p class="text-sm text-gray-600 leading-relaxed mb-5">{{ $menu->deskripsi }}</p>

            {{-- Rating Ringkasan --}}
            @php
                $rataRating = $menu->ulasan->count() > 0 ? round($menu->ulasan->avg('rating'), 1) : null;
                $totalUlasan = $menu->ulasan->count();
            @endphp
            @if($rataRating)
            <div class="flex items-center gap-2 mb-5 pb-5 border-b border-gray-100">
                <div class="flex items-center gap-1 text-yellow-500">
                    @for($i = 1; $i <= 5; $i++)
                    <i class="fa-{{ $i <= round($rataRating) ? 'solid' : 'regular' }} fa-star text-sm"></i>
                    @endfor
                </div>
                <span class="text-sm font-semibold text-gray-700">{{ $rataRating }}</span>
                <span class="text-xs text-gray-400">({{ $totalUlasan }} ulasan)</span>
            </div>
            @endif

            {{-- Add to Cart --}}
            <form method="POST" action="{{ route('siswa.keranjang.tambah') }}" class="flex items-center gap-3">
                @csrf
                <input type="hidden" name="id_menu" value="{{ $menu->id_menu }}">
                <div class="flex items-center border border-gray-200 rounded-lg">
                    <button type="button" onclick="kurangJumlah()" class="w-10 h-10 flex items-center justify-center text-gray-500 hover:text-gray-700 hover:bg-gray-50 rounded-l-lg transition">
                        <i class="fa-solid fa-minus text-xs"></i>
                    </button>
                    <input type="number" name="jumlah" id="inputJumlah" value="1" min="1" max="99" class="w-12 h-10 text-center border-x border-gray-200 text-sm font-medium focus:outline-none">
                    <button type="button" onclick="tambahJumlah()" class="w-10 h-10 flex items-center justify-center text-gray-500 hover:text-gray-700 hover:bg-gray-50 rounded-r-lg transition">
                        <i class="fa-solid fa-plus text-xs"></i>
                    </button>
                </div>
                <button type="submit" class="flex-1 bg-green-600 text-white py-2.5 rounded-lg font-semibold text-sm hover:bg-green-700 transition">
                    <i class="fa-solid fa-cart-plus mr-1"></i> Tambah ke Keranjang
                </button>
            </form>
        </div>

        {{-- Ulasan --}}
        @if($menu->ulasan->count() > 0)
        <div class="bg-white rounded-xl border border-gray-200 p-5 mt-4">
            <h3 class="font-semibold text-gray-800 mb-4"><i class="fa-solid fa-comments mr-1 text-green-600"></i> Ulasan ({{ $totalUlasan }})</h3>
            <div class="space-y-4">
                @foreach($menu->ulasan->take(10) as $u)
                <div class="flex gap-3">
                    @if($u->pengguna->foto_profil)
                    <img src="{{ asset('storage/' . $u->pengguna->foto_profil) }}" class="w-9 h-9 rounded-full object-cover flex-shrink-0">
                    @else
                    <div class="w-9 h-9 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                        <span class="text-green-700 text-xs font-bold">{{ strtoupper(substr($u->pengguna->nama_lengkap, 0, 1)) }}</span>
                    </div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-medium text-gray-800">{{ $u->pengguna->nama_lengkap }}</span>
                            <div class="flex items-center gap-0.5 text-yellow-500">
                                @for($i = 1; $i <= 5; $i++)
                                <i class="fa-{{ $i <= $u->rating ? 'solid' : 'regular' }} fa-star text-[10px]"></i>
                                @endfor
                            </div>
                        </div>
                        @if($u->komentar)
                        <p class="text-sm text-gray-600 mt-0.5">{{ $u->komentar }}</p>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @else
        <div class="bg-white rounded-xl border border-gray-200 p-5 mt-4">
            <h3 class="font-semibold text-gray-800 mb-4"><i class="fa-solid fa-comments mr-1 text-gray-400"></i> Ulasan</h3>
            <div class="text-center py-8">
                <i class="fa-solid fa-star text-4xl text-gray-200 mb-3 block"></i>
                <p class="text-gray-500 text-sm">Belum ada ulasan untuk menu ini</p>
                <p class="text-gray-400 text-xs mt-1">Jadilah yang pertama memberikan ulasan!</p>
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Rekomendasi Menu --}}
@if($rekomendasi->count() > 0)
<div class="mt-8">
    <h2 class="text-lg font-bold text-gray-800 mb-4"><i class="fa-solid fa-lightbulb text-yellow-500 mr-2"></i>Mungkin kamu juga suka menu ini:</h2>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
        @foreach($rekomendasi as $r)
        @php
            $ratingR = $r->ulasan->count() > 0 ? round($r->ulasan->avg('rating'), 1) : null;
            $fotoR = $r->fotoMenu->first();
        @endphp
        <a href="{{ route('siswa.detail-menu', $r->id_menu) }}" class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:border-green-400 hover:shadow-sm transition group">
            @if($fotoR)
            <div class="aspect-square bg-gray-100">
                <img src="{{ asset('storage/' . $fotoR->path_foto) }}" alt="{{ $r->nama_menu }}" class="w-full h-full object-cover">
            </div>
            @elseif($r->foto_menu)
            <div class="aspect-square bg-gray-100">
                <img src="{{ asset('storage/' . $r->foto_menu) }}" alt="{{ $r->nama_menu }}" class="w-full h-full object-cover">
            </div>
            @else
            <div class="aspect-square bg-green-50 flex items-center justify-center">
                <i class="fa-solid {{ $r->jenis_menu === 'Minuman' ? 'fa-mug-hot' : 'fa-bowl-food' }} text-3xl text-green-300"></i>
            </div>
            @endif
            <div class="p-3">
                <h3 class="font-semibold text-sm text-gray-800 group-hover:text-green-600 truncate">{{ $r->nama_menu }}</h3>
                <p class="text-xs text-gray-500 line-clamp-1 mt-0.5">{{ $r->deskripsi }}</p>
                <div class="flex items-center justify-between mt-2">
                    <span class="text-sm font-bold text-green-600">Rp {{ number_format($r->harga, 0, ',', '.') }}</span>
                    @if($ratingR)
                    <span class="flex items-center gap-0.5 text-xs text-yellow-600 font-medium">
                        <i class="fa-solid fa-star text-[10px]"></i> {{ $ratingR }}
                    </span>
                    @endif
                </div>
            </div>
        </a>
        @endforeach
    </div>
</div>
@endif

@push('scripts')
<script>
    let currentSlide = 0;
    const totalSlides = {{ $menu->fotoMenu->count() ?: 1 }};

    function slideImage(dir) {
        currentSlide = Math.max(0, Math.min(totalSlides - 1, currentSlide + dir));
        updateSlider();
    }

    function updateSlider() {
        const track = document.getElementById('sliderTrack');
        if (track) {
            track.style.transition = 'transform 0.3s ease-out';
            track.style.transform = `translateX(-${currentSlide * (100 / totalSlides)}%)`;
        }
        document.querySelectorAll('.slider-dot').forEach((dot, i) => {
            dot.className = `slider-dot w-2 h-2 rounded-full transition ${i === currentSlide ? 'bg-green-600' : 'bg-gray-400'}`;
        });
    }

    // Drag/Swipe support
    const sliderContainer = document.getElementById('sliderContainer');
    if (sliderContainer) {
        let startX = 0, isDragging = false, moved = false;
        const threshold = 50;

        function handleDragMove(x) {
            if (!isDragging) return;
            const diff = x - startX;
            if (Math.abs(diff) > 10) moved = true;
            
            const track = document.getElementById('sliderTrack');
            if (track) {
                const baseTranslate = -(currentSlide * (100 / totalSlides));
                // Use calc to combine % and px. Since the track is 100 * totalSlides %, 
                // we translate relative to the viewport.
                track.style.transform = `translateX(calc(${baseTranslate}% + ${diff}px))`;
            }
        }

        function handleDragEnd(x) {
            if (!isDragging) return;
            isDragging = false;
            
            const diff = x - startX;
            if (Math.abs(diff) > threshold) {
                slideImage(diff < 0 ? 1 : -1);
            } else {
                updateSlider(); // snap back if not enough drag
            }
        }

        sliderContainer.addEventListener('touchstart', (e) => {
            startX = e.touches[0].clientX;
            isDragging = true;
            moved = false;
            document.getElementById('sliderTrack').style.transition = 'none';
        }, { passive: true });

        sliderContainer.addEventListener('touchmove', (e) => {
            handleDragMove(e.touches[0].clientX);
        }, { passive: true });

        sliderContainer.addEventListener('touchend', (e) => {
            handleDragEnd(e.changedTouches[0].clientX);
        });

        // Mouse drag
        sliderContainer.addEventListener('mousedown', (e) => {
            startX = e.clientX;
            isDragging = true;
            moved = false;
            document.getElementById('sliderTrack').style.transition = 'none';
            e.preventDefault();
        });

        document.addEventListener('mousemove', (e) => {
            handleDragMove(e.clientX);
        });

        document.addEventListener('mouseup', (e) => {
            handleDragEnd(e.clientX);
        });

        // Prevent image drag
        sliderContainer.querySelectorAll('img').forEach(img => {
            img.addEventListener('dragstart', e => e.preventDefault());
            img.addEventListener('click', (e) => {
                if (moved) { e.preventDefault(); e.stopPropagation(); }
            });
        });
    }

    // Fullscreen modal
    function bukaFullscreen(src) {
        document.getElementById('fullscreenImg').src = src;
        document.getElementById('modalFullscreen').classList.remove('hidden');
    }

    function tutupFullscreen() {
        document.getElementById('modalFullscreen').classList.add('hidden');
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') tutupFullscreen();
    });

    function kurangJumlah() {
        const input = document.getElementById('inputJumlah');
        if (parseInt(input.value) > 1) input.value = parseInt(input.value) - 1;
    }
    function tambahJumlah() {
        const input = document.getElementById('inputJumlah');
        if (parseInt(input.value) < 99) input.value = parseInt(input.value) + 1;
    }
</script>
@endpush
@endsection
