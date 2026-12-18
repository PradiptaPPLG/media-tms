@extends('layouts.media')

@section('title', 'Beranda')

@section('content')
<!-- Full-Width Editorial Hero Carousel (ITB Style) -->
@php $heroSlides = !empty($featured) ? $featured : array_slice($latest, 0, 3); @endphp
@if(!empty($heroSlides))
<section id="beranda" class="relative w-full h-[380px] sm:h-[460px] lg:h-[520px] overflow-hidden bg-slate-900 select-none scroll-mt-20">
    <div id="heroCarouselTrack" class="flex h-full transition-transform duration-700 ease-out">
        @foreach($heroSlides as $slide)
            <div class="relative w-full h-full shrink-0 flex items-end">
                <img src="{{ $slide['image'] }}" alt="{{ $slide['title'] }}" class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/45 to-black/20"></div>
                <div class="relative z-10 max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pb-12 sm:pb-16">
                    <div class="max-w-2xl space-y-3">
                        <div class="flex items-center gap-2 text-[11px] font-bold">
                            <span class="px-2.5 py-0.5 rounded bg-red-600 text-white uppercase tracking-wider">{{ $slide['category'] }}</span>
                            <span class="text-slate-200">{{ \Carbon\Carbon::parse($slide['published_at'])->translatedFormat('d M Y') }}</span>
                            <span class="text-slate-300">• {{ $slide['read_time'] }}</span>
                        </div>
                        <h1 class="text-2xl sm:text-4xl font-extrabold text-white leading-tight">
                            {{ $slide['title'] }}
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-200 line-clamp-2 leading-relaxed">
                            {{ $slide['excerpt'] }}
                        </p>
                        <div class="pt-1">
                            <a href="{{ route('media.show', $slide['slug']) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition shadow-lg">
                                <span>Baca Selengkapnya</span>
                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if(count($heroSlides) > 1)
        <!-- Prev / Next Arrows -->
        <button type="button" onclick="moveHeroSlide(-1)" class="hidden sm:flex absolute left-4 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-black/45 hover:bg-black/75 text-white items-center justify-center transition cursor-pointer">
            <i data-lucide="chevron-left" class="w-5 h-5"></i>
        </button>
        <button type="button" onclick="moveHeroSlide(1)" class="hidden sm:flex absolute right-4 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-black/45 hover:bg-black/75 text-white items-center justify-center transition cursor-pointer">
            <i data-lucide="chevron-right" class="w-5 h-5"></i>
        </button>

        <!-- ITB-Style Pill Indicators -->
        <div id="heroDots" class="absolute bottom-5 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2">
            @foreach($heroSlides as $idx => $s)
                <button type="button" onclick="goToHeroSlide({{ $idx }})"
                        class="h-1.5 rounded-full transition-all duration-300 cursor-pointer {{ $idx === 0 ? 'w-8 bg-white' : 'w-3 bg-white/45 hover:bg-white/75' }}"></button>
            @endforeach
        </div>
    @endif
</section>
@endif

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-12">

    <!-- Portal TMS (ITB-Style Quick Cards) -->
    @if(!empty($portals))
    @php
        $portalColors = [
            'rose' => 'bg-rose-50/80 border-rose-200/80 hover:border-rose-300 text-rose-700 icon-bg:bg-rose-100',
            'red' => 'bg-red-50/80 border-red-200/80 hover:border-red-300 text-red-700 icon-bg:bg-red-100',
            'blue' => 'bg-blue-50/80 border-blue-200/80 hover:border-blue-300 text-blue-700 icon-bg:bg-blue-100',
            'emerald' => 'bg-emerald-50/80 border-emerald-200/80 hover:border-emerald-300 text-emerald-700 icon-bg:bg-emerald-100',
            'amber' => 'bg-amber-50/80 border-amber-200/80 hover:border-amber-300 text-amber-700 icon-bg:bg-amber-100',
            'slate' => 'bg-slate-100/80 border-slate-200 hover:border-slate-300 text-slate-700 icon-bg:bg-slate-200',
        ];
    @endphp
    <section class="space-y-6">
        <div class="text-center space-y-1">
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">Portal TMS</h2>
            <p class="text-xs sm:text-sm text-slate-500">Temukan layanan dan informasi penting PT. Teknologi Multi Sistem</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($portals as $pt)
                @php
                    $c = $pt['color'] ?? 'blue';
                    $bgMap = [
                        'rose' => 'bg-rose-50/70 border-rose-200/80 hover:border-rose-300',
                        'red' => 'bg-red-50/70 border-red-200/80 hover:border-red-300',
                        'blue' => 'bg-blue-50/70 border-blue-200/80 hover:border-blue-300',
                        'emerald' => 'bg-emerald-50/70 border-emerald-200/80 hover:border-emerald-300',
                        'amber' => 'bg-amber-50/70 border-amber-200/80 hover:border-amber-300',
                        'slate' => 'bg-slate-100/80 border-slate-200 hover:border-slate-300',
                    ];
                    $iconMap = [
                        'rose' => 'bg-rose-100 text-rose-600',
                        'red' => 'bg-red-100 text-red-600',
                        'blue' => 'bg-blue-100 text-blue-600',
                        'emerald' => 'bg-emerald-100 text-emerald-600',
                        'amber' => 'bg-amber-100 text-amber-600',
                        'slate' => 'bg-slate-200 text-slate-700',
                    ];
                    $textMap = [
                        'rose' => 'text-rose-700',
                        'red' => 'text-red-700',
                        'blue' => 'text-blue-700',
                        'emerald' => 'text-emerald-700',
                        'amber' => 'text-amber-700',
                        'slate' => 'text-slate-800',
                    ];
                @endphp
                <a href="{{ $pt['url'] }}" target="_blank" rel="noopener"
                   class="media-card flex items-center justify-between gap-3 p-4 rounded-2xl border transition {{ $bgMap[$c] ?? $bgMap['blue'] }}">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center shrink-0 {{ $iconMap[$c] ?? $iconMap['blue'] }}">
                            @include('partials.portal-icon', ['name' => $pt['icon'] ?? 'globe', 'class' => 'w-5 h-5'])
                        </div>
                        <div class="min-w-0">
                            <div class="text-sm font-extrabold truncate {{ $textMap[$c] ?? $textMap['blue'] }}">{{ $pt['name'] }}</div>
                            <div class="text-[11px] text-slate-500 truncate">{{ $pt['subtitle'] }}</div>
                        </div>
                    </div>
                    <i data-lucide="arrow-up-right" class="w-4 h-4 shrink-0 {{ $textMap[$c] ?? $textMap['blue'] }}"></i>
                </a>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Berita Utama (Max 3, Caption di Gambar) -->
    @php $topThree = array_slice($latest, 0, 3); @endphp
    @if(!empty($topThree))
    <section class="space-y-5">
        <div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">Berita Utama</h2>
            <div class="w-10 h-1 bg-red-600 rounded-full mt-2"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-5">
            @foreach($topThree as $item)
                <a href="{{ route('media.show', $item['slug']) }}" class="group block">
                    <div class="relative aspect-video md:aspect-[4/3] rounded-2xl overflow-hidden bg-slate-900 border border-slate-200 flex items-end">
                        <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="absolute inset-0 w-full h-full object-cover md:group-hover:scale-105 transition-transform duration-500">
                        <div class="hidden md:block absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-black/15"></div>
                        <div class="hidden md:block relative z-10 p-5">
                            <h3 class="text-sm sm:text-base font-bold text-white leading-snug line-clamp-3 group-hover:text-red-300 transition-colors">
                                {{ $item['title'] }}
                            </h3>
                        </div>
                    </div>
                    <h3 class="md:hidden mt-2.5 text-sm font-bold text-slate-900 leading-snug line-clamp-3">
                        {{ $item['title'] }}
                    </h3>
                </a>
            @endforeach
        </div>
    </section>
    @endif
</div>

<!-- Berita Terbaru (Full-Width Soft Reddish Container, ITB Style) -->
@if(!empty($latest))
@php
    $mainLatest = $latest[0];
    $sideLatest = array_slice($latest, 1, 3);
@endphp
<section id="berita" class="w-full bg-red-50/50 border-y border-red-100/80 py-12 scroll-mt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <div class="flex items-end justify-between">
            <div>
                <div class="text-xs font-bold text-red-600 uppercase tracking-wider">Informasi dan Publikasi</div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Berita Terbaru</h2>
            </div>
            <a href="{{ route('media.news') }}" class="text-xs font-bold text-red-600 hover:text-red-700">Lihat Semua →</a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left: Kabar Terkini List -->
            <div class="lg:col-span-5 space-y-4">
                <div class="text-xs font-extrabold text-slate-700 uppercase tracking-wider">Kabar Terkini</div>
                <div class="space-y-4">
                    @foreach($sideLatest as $post)
                        <a href="{{ route('media.show', $post['slug']) }}" class="group flex gap-3.5 items-start">
                            <img src="{{ $post['image'] }}" alt="{{ $post['title'] }}" class="w-28 h-20 rounded-xl object-cover shrink-0 border border-slate-200">
                            <div class="min-w-0">
                                <h3 class="text-xs sm:text-sm font-bold text-slate-900 leading-snug line-clamp-3 md:group-hover:text-red-600 transition-colors">
                                    {{ $post['title'] }}
                                </h3>
                                <div class="flex items-center gap-1.5 text-[11px] text-slate-500 mt-1.5">
                                    <i data-lucide="calendar" class="w-3 h-3 shrink-0"></i>
                                    <span>{{ \Carbon\Carbon::parse($post['published_at'])->translatedFormat('d F Y') }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Right: Large Featured News Card -->
            <div class="lg:col-span-7">
                <a href="{{ route('media.show', $mainLatest['slug']) }}" class="group relative block rounded-2xl overflow-hidden bg-slate-900 aspect-[16/10] border border-slate-200">
                    <img src="{{ $mainLatest['image'] }}" alt="{{ $mainLatest['title'] }}" class="absolute inset-0 w-full h-full object-cover md:group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/35 to-transparent"></div>
                    <div class="relative z-10 h-full flex flex-col justify-end p-6 sm:p-8 space-y-2">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-red-400">Berita Terbaru</span>
                        <h3 class="text-lg sm:text-2xl font-extrabold text-white leading-snug md:group-hover:text-red-200 transition-colors">
                            {{ $mainLatest['title'] }}
                        </h3>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>
@endif

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-12">

    <!-- Galeri TMS Strip -->
    <section id="galeri" class="space-y-5 scroll-mt-20">
        <div class="flex items-center justify-between border-b border-slate-200 pb-3">
            <div>
                <h2 class="text-lg sm:text-xl font-extrabold text-slate-900">Galeri Kegiatan TMS</h2>
                <p class="text-xs text-slate-500">Dokumentasi visual pelatihan, kolaborasi tim, dan aktivitas kantor</p>
            </div>
            <a href="{{ route('media.gallery') }}" class="text-xs font-bold text-red-600 hover:text-red-700">Buka Galeri →</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($gallery as $g)
                @php
                    $gImgs = !empty($g['images']) && is_array($g['images']) ? $g['images'] : [$g['image']];
                    $gTotal = count($gImgs);
                @endphp
                <div class="group relative aspect-[4/3] rounded-2xl overflow-hidden bg-slate-900 border border-slate-200 select-none"
                     data-home-carousel="{{ $g['id'] }}"
                     data-total="{{ $gTotal }}">
                    <div id="homeGalTrack_{{ $g['id'] }}" class="flex h-full transition-transform duration-500 ease-out">
                        @foreach($gImgs as $gImgUrl)
                            <img src="{{ $gImgUrl }}" alt="{{ $g['title'] }}" class="w-full h-full object-cover shrink-0">
                        @endforeach
                    </div>
                    @if($gTotal > 1)
                        <div id="homeGalCounter_{{ $g['id'] }}" class="absolute top-2.5 right-2.5 z-20 px-2 py-0.5 rounded-full bg-black/70 text-white text-[10px] font-bold">
                            1 / {{ $gTotal }}
                        </div>
                        <button type="button" onclick="slideHomeGal({{ $g['id'] }}, -1, event)"
                                class="absolute left-2 top-1/2 -translate-y-1/2 z-20 w-7 h-7 rounded-full bg-black/60 hover:bg-black/85 text-white flex items-center justify-center opacity-90 sm:opacity-0 sm:group-hover:opacity-100 transition cursor-pointer">
                            <i data-lucide="chevron-left" class="w-4 h-4"></i>
                        </button>
                        <button type="button" onclick="slideHomeGal({{ $g['id'] }}, 1, event)"
                                class="absolute right-2 top-1/2 -translate-y-1/2 z-20 w-7 h-7 rounded-full bg-black/60 hover:bg-black/85 text-white flex items-center justify-center opacity-90 sm:opacity-0 sm:group-hover:opacity-100 transition cursor-pointer">
                            <i data-lucide="chevron-right" class="w-4 h-4"></i>
                        </button>
                    @endif
                    <a href="{{ route('media.gallery') }}" class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent flex items-end p-3.5 z-10">
                        <div class="min-w-0">
                            <div class="text-[10px] font-bold text-red-400 uppercase">{{ $g['category'] }}</div>
                            <div class="text-xs font-bold text-white truncate">{{ $g['title'] }}</div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    @push('scripts')
    <script>
        let heroIdx = 0;
        const heroTotal = {{ count($heroSlides ?? []) }};
        function goToHeroSlide(idx) {
            if (heroTotal <= 1) return;
            heroIdx = (idx + heroTotal) % heroTotal;
            const track = document.getElementById('heroCarouselTrack');
            if (track) track.style.transform = `translateX(-${heroIdx * 100}%)`;
            document.querySelectorAll('#heroDots button').forEach((btn, i) => {
                btn.className = 'h-1.5 rounded-full transition-all duration-300 cursor-pointer ' + (i === heroIdx ? 'w-8 bg-white' : 'w-3 bg-white/45 hover:bg-white/75');
            });
        }
        function moveHeroSlide(dir) { goToHeroSlide(heroIdx + dir); }
        if (heroTotal > 1) { setInterval(() => moveHeroSlide(1), 5000); }

        const homeGalIdx = {};
        function slideHomeGal(id, dir, e) {
            e.preventDefault();
            e.stopPropagation();
            const card = document.querySelector(`[data-home-carousel="${id}"]`);
            if (!card) return;
            const total = parseInt(card.dataset.total || '1', 10);
            if (total <= 1) return;
            const curr = homeGalIdx[id] || 0;
            const next = (curr + dir + total) % total;
            homeGalIdx[id] = next;
            const track = document.getElementById('homeGalTrack_' + id);
            if (track) track.style.transform = `translateX(-${next * 100}%)`;
            const counter = document.getElementById('homeGalCounter_' + id);
            if (counter) counter.textContent = (next + 1) + ' / ' + total;
        }
    </script>
    @endpush

    <!-- Tentang Media TMS -->
    <section id="tentang" class="scroll-mt-20">
        <div class="media-card p-6 sm:p-8 rounded-2xl bg-white border border-slate-200 space-y-4">
            <span class="text-xs font-extrabold uppercase tracking-wider text-red-600">Tentang Kami</span>
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">Portal Media Resmi PT. Teknologi Multi Sistem</h2>
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                <strong>Media TMS</strong> (<code>media.tms.web.id</code>) adalah kanal publikasi resmi PT. Teknologi Multi Sistem yang menyajikan berita perusahaan, artikel teknologi dan kecerdasan buatan, liputan kegiatan bimbingan teknologi (Bimtek), serta galeri dokumentasi karya dan kolaborasi tim.
            </p>
        </div>
    </section>

</div>
@endsection
