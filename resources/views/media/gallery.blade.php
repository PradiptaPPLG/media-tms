@extends('layouts.media')

@section('title', 'Galeri TMS')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="border-b border-slate-200 pb-6">
        <span class="text-xs font-extrabold uppercase tracking-wider text-red-600">Dokumentasi Visual</span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Galeri PT. Teknologi Multi Sistem</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Momen kegiatan kantor, bimbingan teknologi, dan kolaborasi tim.</p>
    </div>

    <!-- Category Filter -->
    <div class="flex flex-wrap items-center gap-2">
        @foreach($categories as $cat)
            @php $active = ($category ?: 'Semua') === $cat; @endphp
            <a href="{{ route('media.gallery', ['kategori' => $cat === 'Semua' ? null : $cat]) }}"
               class="px-3.5 py-1.5 rounded-full text-xs font-bold transition {{ $active ? 'bg-red-600 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100' }}">
                {{ $cat }}
            </a>
        @endforeach
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($items as $item)
            @php
                $imgs = !empty($item['images']) && is_array($item['images']) ? $item['images'] : [$item['image']];
                $totalImgs = count($imgs);
            @endphp
            <div class="media-card rounded-2xl bg-white border border-slate-200 overflow-hidden hover:shadow-md transition"
                 data-carousel-id="{{ $item['id'] }}"
                 data-images="{{ json_encode($imgs) }}"
                 data-title="{{ $item['title'] }}"
                 data-category="{{ $item['category'] }}">
                <div class="relative aspect-[4/3] overflow-hidden bg-slate-900 group select-none">
                    <img id="cardImg_{{ $item['id'] }}"
                         src="{{ $imgs[0] }}"
                         alt="{{ $item['title'] }}"
                         onclick="openLightboxFromCard({{ $item['id'] }})"
                         class="w-full h-full object-cover cursor-pointer transition-opacity duration-200">

                    @if($totalImgs > 1)
                        <!-- Instagram-style 1/N Counter -->
                        <div id="cardCounter_{{ $item['id'] }}" class="absolute top-3 right-3 px-2.5 py-0.5 rounded-full bg-black/70 text-white text-[10px] font-bold backdrop-blur-xs">
                            1 / {{ $totalImgs }}
                        </div>

                        <!-- Prev / Next Arrows -->
                        <button type="button" onclick="slideCard({{ $item['id'] }}, -1, event)"
                                class="absolute left-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/60 hover:bg-black/80 text-white flex items-center justify-center opacity-90 sm:opacity-0 sm:group-hover:opacity-100 transition cursor-pointer">
                            <i data-lucide="chevron-left" class="w-4 h-4"></i>
                        </button>
                        <button type="button" onclick="slideCard({{ $item['id'] }}, 1, event)"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/60 hover:bg-black/80 text-white flex items-center justify-center opacity-90 sm:opacity-0 sm:group-hover:opacity-100 transition cursor-pointer">
                            <i data-lucide="chevron-right" class="w-4 h-4"></i>
                        </button>

                        <!-- Dots -->
                        <div id="cardDots_{{ $item['id'] }}" class="absolute bottom-2.5 left-1/2 -translate-x-1/2 flex items-center gap-1.5 px-2 py-1 rounded-full bg-black/40">
                            @foreach($imgs as $idx => $imgUrl)
                                <span class="w-1.5 h-1.5 rounded-full transition-all {{ $idx === 0 ? 'bg-white scale-125' : 'bg-white/45' }}"></span>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="p-4 flex items-center justify-between gap-2">
                    <div class="min-w-0">
                        <div class="text-[10px] font-bold text-red-600 uppercase">{{ $item['category'] }}</div>
                        <div class="text-sm font-bold text-slate-900 truncate mt-0.5">{{ $item['title'] }}</div>
                    </div>
                    <span class="text-[11px] text-slate-400 shrink-0">{{ \Carbon\Carbon::parse($item['date'])->translatedFormat('d M Y') }}</span>
                </div>
            </div>
        @empty
            <div class="col-span-full media-card p-12 rounded-2xl bg-white border border-slate-200 text-center text-sm text-slate-500">
                Belum ada foto di kategori ini.
            </div>
        @endforelse
    </div>
</div>

<!-- Lightbox Modal with Carousel -->
<div id="galleryLightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/90 p-4" onclick="closeLightbox()">
    <div class="max-w-4xl w-full space-y-3" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between text-white">
            <div>
                <div id="lbCategory" class="text-[11px] font-bold text-red-400 uppercase"></div>
                <div id="lbTitle" class="text-sm font-bold"></div>
            </div>
            <div class="flex items-center gap-3">
                <span id="lbCounter" class="text-xs font-bold text-slate-300 hidden"></span>
                <button type="button" onclick="closeLightbox()" class="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center cursor-pointer">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
        </div>
        <div class="relative flex items-center justify-center bg-black rounded-xl overflow-hidden">
            <img id="lbImage" src="" alt="" class="w-full max-h-[80vh] object-contain">
            <button type="button" id="lbPrev" onclick="slideLightbox(-1)" class="hidden absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/60 hover:bg-black/80 text-white items-center justify-center cursor-pointer">
                <i data-lucide="chevron-left" class="w-5 h-5"></i>
            </button>
            <button type="button" id="lbNext" onclick="slideLightbox(1)" class="hidden absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/60 hover:bg-black/80 text-white items-center justify-center cursor-pointer">
                <i data-lucide="chevron-right" class="w-5 h-5"></i>
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const cardSlideIndex = {};
    let lbImages = [];
    let lbIdx = 0;

    function slideCard(id, dir, e) {
        if (e) e.stopPropagation();
        const card = document.querySelector(`[data-carousel-id="${id}"]`);
        if (!card) return;
        const imgs = JSON.parse(card.dataset.images || '[]');
        if (imgs.length <= 1) return;

        const curr = cardSlideIndex[id] || 0;
        const next = (curr + dir + imgs.length) % imgs.length;
        cardSlideIndex[id] = next;

        document.getElementById('cardImg_' + id).src = imgs[next];
        const counter = document.getElementById('cardCounter_' + id);
        if (counter) counter.textContent = (next + 1) + ' / ' + imgs.length;

        const dots = document.querySelectorAll(`#cardDots_${id} span`);
        dots.forEach((d, i) => {
            d.className = 'w-1.5 h-1.5 rounded-full transition-all ' + (i === next ? 'bg-white scale-125' : 'bg-white/45');
        });
    }

    function openLightboxFromCard(id) {
        const card = document.querySelector(`[data-carousel-id="${id}"]`);
        if (!card) return;
        lbImages = JSON.parse(card.dataset.images || '[]');
        lbIdx = cardSlideIndex[id] || 0;

        document.getElementById('lbTitle').textContent = card.dataset.title || '';
        document.getElementById('lbCategory').textContent = card.dataset.category || '';
        renderLightbox();

        const lb = document.getElementById('galleryLightbox');
        lb.classList.remove('hidden');
        lb.classList.add('flex');
    }

    function renderLightbox() {
        document.getElementById('lbImage').src = lbImages[lbIdx] || '';
        const multi = lbImages.length > 1;
        const counter = document.getElementById('lbCounter');
        const prev = document.getElementById('lbPrev');
        const next = document.getElementById('lbNext');
        if (multi) {
            counter.textContent = (lbIdx + 1) + ' / ' + lbImages.length;
            counter.classList.remove('hidden');
            prev.classList.remove('hidden');
            prev.classList.add('flex');
            next.classList.remove('hidden');
            next.classList.add('flex');
        } else {
            counter.classList.add('hidden');
            prev.classList.add('hidden');
            prev.classList.remove('flex');
            next.classList.add('hidden');
            next.classList.remove('flex');
        }
    }

    function slideLightbox(dir) {
        if (lbImages.length <= 1) return;
        lbIdx = (lbIdx + dir + lbImages.length) % lbImages.length;
        renderLightbox();
    }

    function closeLightbox() {
        const lb = document.getElementById('galleryLightbox');
        lb.classList.add('hidden');
        lb.classList.remove('flex');
    }
</script>
@endpush
