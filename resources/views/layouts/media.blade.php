<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/webp" href="{{ asset('images/tms-logo.webp') }}">
    <title>@hasSection('title')@yield('title') — TMS Media @else TMS Media — PT. Teknologi Multi Sistem @endif</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="https://unpkg.com/lenis@1.1.18/dist/lenis.css">
    <script src="https://unpkg.com/lenis@1.1.18/dist/lenis.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @media (hover: none), (max-width: 767px) {
            .group:hover img,
            .group:hover h1,
            .group:hover h2,
            .group:hover h3 {
                transform: none !important;
            }
        }
        html.dark body { background-color: #18191a !important; color: #f4f4f5 !important; }
        html.dark header,
        html.dark footer,
        html.dark .media-card { background-color: #242526 !important; border-color: #3a3b3c !important; color: #f4f4f5 !important; }
        html.dark .bg-slate-50 { background-color: #18191a !important; }
        html.dark .bg-slate-100 { background-color: #3a3b3c !important; }
        html.dark .border-slate-200,
        html.dark .border-slate-100 { border-color: #3a3b3c !important; }
        html.dark .text-slate-900,
        html.dark .text-slate-800 { color: #f4f4f5 !important; }
        html.dark .text-slate-700,
        html.dark .text-slate-600 { color: #d4d4d8 !important; }
        html.dark .text-slate-500,
        html.dark .text-slate-400 { color: #a1a1aa !important; }
        html.dark input, html.dark select, html.dark textarea { background-color: #18191a !important; color: #f4f4f5 !important; border-color: #3e4042 !important; }
        /* Skeleton Shine */
        .skeleton-shine {
            position: relative;
            overflow: hidden;
            background-color: #e2e8f0;
        }
        html.dark .skeleton-shine { background-color: #2f3031; }
        .skeleton-shine::after {
            content: '';
            position: absolute;
            inset: 0;
            transform: translateX(-100%);
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.55), transparent);
            animation: tmsShimmer 1.2s infinite;
        }
        html.dark .skeleton-shine::after {
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.08), transparent);
        }
        @keyframes tmsShimmer { 100% { transform: translateX(100%); } }
        /* Hide Google Translate top banner */
        .goog-te-banner-frame.skiptranslate, .VIpgJd-ZVi9od-ORHb-OEVmcd { display: none !important; }
        body { top: 0px !important; }
        .goog-tooltip { display: none !important; }
    </style>
    <script>
        if (localStorage.getItem('media_tms_theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 flex flex-col">
    <!-- Top Editorial Navbar -->
    <header id="mediaNavbar" class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200 transition-transform duration-300 ease-in-out">
        <!-- Top Utility Bar (ITB Style) -->
        <div class="bg-slate-900 text-slate-300 text-[11px] border-b border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-8 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-1.5">
                        <button type="button" onclick="setMediaLang('id')" id="langBtnId" class="p-1 rounded transition cursor-pointer bg-white/15 inline-flex items-center" title="Bahasa Indonesia">
                            <svg class="w-4 h-3 rounded-[2px] shrink-0" viewBox="0 0 24 16"><rect width="24" height="8" fill="#DC2626"/><rect y="8" width="24" height="8" fill="#FFFFFF"/></svg>
                        </button>
                        <button type="button" onclick="setMediaLang('en')" id="langBtnEn" class="p-1 rounded transition cursor-pointer opacity-60 hover:opacity-100 inline-flex items-center" title="English">
                            <svg class="w-4 h-3 rounded-[2px] shrink-0" viewBox="0 0 24 16"><rect width="24" height="16" fill="#012169"/><path d="M0 0L24 16M24 0L0 16" stroke="#FFF" stroke-width="2.5"/><path d="M0 0L24 16M24 0L0 16" stroke="#C8102E" stroke-width="1.2"/><path d="M12 0V16M0 8H24" stroke="#FFF" stroke-width="4"/><path d="M12 0V16M0 8H24" stroke="#C8102E" stroke-width="2.4"/></svg>
                        </button>
                    </div>
                    <span class="text-slate-700">|</span>
                    <a href="https://www.instagram.com/tms.official.2005" target="_blank" rel="noopener" class="hover:text-white transition flex items-center gap-1" title="Instagram @tms.official.2005">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>
                    </a>
                    <a href="https://tms.web.id/" target="_blank" rel="noopener" class="hover:text-white transition flex items-center gap-1" title="Website Resmi tms.web.id">
                        <i data-lucide="globe" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
                <button type="button" onclick="document.getElementById('topSearchBar').classList.toggle('hidden')" class="flex items-center gap-1.5 font-semibold text-slate-300 hover:text-white transition cursor-pointer">
                    <i data-lucide="search" class="w-3.5 h-3.5"></i>
                    <span data-i18n="search">Cari</span>
                </button>
            </div>
            <!-- Quick Search Bar -->
            <div id="topSearchBar" class="hidden border-t border-slate-800 bg-slate-950/90 px-4 py-2">
                <form action="{{ route('media.news') }}" method="GET" class="max-w-7xl mx-auto flex items-center gap-2">
                    <input type="text" name="q" placeholder="Cari berita atau artikel TMS..." class="w-full px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-white text-xs focus:outline-none focus:border-red-500">
                    <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs font-bold cursor-pointer">Cari</button>
                </form>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <!-- Brand -->
            <a href="{{ route('media.home') }}" class="flex items-center gap-3 shrink-0">
                <img src="{{ asset('images/tms-logo.webp') }}" alt="TMS Logo" class="w-10 h-10 rounded-full object-contain bg-white p-0.5 border border-slate-200 shadow-xs shrink-0">
                <span class="font-extrabold text-sm sm:text-base tracking-tight text-slate-900 uppercase">Teknologi Multi Sistem</span>
            </a>

            <!-- Desktop Nav -->
            @php $onHome = request()->routeIs('media.home'); @endphp
            <nav class="hidden md:flex items-center gap-1">
                <a href="{{ $onHome ? '#beranda' : route('media.home') }}" class="px-3.5 py-2 rounded-lg text-xs font-bold transition {{ $onHome ? 'text-red-600 bg-red-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Beranda</a>
                <a href="{{ $onHome ? '#berita' : route('media.home') . '#berita' }}" class="px-3.5 py-2 rounded-lg text-xs font-bold transition {{ request()->routeIs('media.news', 'media.show') ? 'text-red-600 bg-red-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Berita & Artikel</a>
                <a href="{{ $onHome ? '#galeri' : route('media.home') . '#galeri' }}" class="px-3.5 py-2 rounded-lg text-xs font-bold transition {{ request()->routeIs('media.gallery') ? 'text-red-600 bg-red-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Galeri TMS</a>
                <a href="{{ route('media.about') }}" class="px-3.5 py-2 rounded-lg text-xs font-bold transition {{ request()->routeIs('media.about') ? 'text-red-600 bg-red-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Tentang TMS</a>
            </nav>

            <!-- Right Controls -->
            <div class="flex items-center gap-2 shrink-0">
                <button type="button" onclick="toggleMediaTheme()" class="w-9 h-9 rounded-lg hover:bg-slate-100 text-slate-600 flex items-center justify-center transition cursor-pointer" title="Ganti Tema (Light / Dark)">
                    <i data-lucide="moon" id="mediaMoon" class="w-4 h-4"></i>
                    <i data-lucide="sun" id="mediaSun" class="w-4 h-4 hidden text-amber-400"></i>
                </button>
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('media.admin.index') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-slate-900 hover:bg-black text-white text-xs font-bold transition">
                            <i data-lucide="pen-square" class="w-3.5 h-3.5 text-red-400"></i>
                            <span>Panel Admin</span>
                        </a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="hidden sm:block">
                        @csrf
                        <button type="submit" class="w-9 h-9 rounded-lg hover:bg-red-50 text-slate-500 hover:text-red-600 flex items-center justify-center transition cursor-pointer" title="Keluar">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                        </button>
                    </form>
                @endauth
                <button type="button" onclick="document.getElementById('mobileMenu').classList.toggle('hidden')" class="md:hidden w-9 h-9 rounded-lg hover:bg-slate-100 text-slate-700 flex items-center justify-center cursor-pointer">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden border-t border-slate-200 px-4 py-3 space-y-1 bg-white">
            <a href="{{ route('media.home') }}" class="block px-3 py-2 rounded-lg text-xs font-bold {{ request()->routeIs('media.home') ? 'text-red-600 bg-red-50' : 'text-slate-700' }}">Beranda</a>
            <a href="{{ route('media.news') }}" class="block px-3 py-2 rounded-lg text-xs font-bold {{ request()->routeIs('media.news', 'media.show') ? 'text-red-600 bg-red-50' : 'text-slate-700' }}">Berita & Artikel</a>
            <a href="{{ route('media.gallery') }}" class="block px-3 py-2 rounded-lg text-xs font-bold {{ request()->routeIs('media.gallery') ? 'text-red-600 bg-red-50' : 'text-slate-700' }}">Galeri TMS</a>
            <a href="{{ route('media.about') }}" class="block px-3 py-2 rounded-lg text-xs font-bold {{ request()->routeIs('media.about') ? 'text-red-600 bg-red-50' : 'text-slate-700' }}">Tentang TMS</a>
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('media.admin.index') }}" class="block px-3 py-2 rounded-lg text-xs font-bold text-red-600">Panel Admin</a>
                @endif
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="block w-full text-left px-3 py-2 rounded-lg text-xs font-bold text-slate-600">Keluar</button>
                </form>
            @endauth
        </div>
    </header>

    @if(session('success'))
        <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-4">
            <div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-xs font-semibold flex items-center gap-2">
                <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <main class="flex-1 relative">
        <!-- Skeleton Loading Overlay -->
        <div id="pageSkeleton" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6 transition-opacity duration-300">
            <div class="w-full h-64 sm:h-80 rounded-2xl skeleton-shine"></div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="h-44 rounded-2xl skeleton-shine"></div>
                <div class="h-44 rounded-2xl skeleton-shine"></div>
                <div class="h-44 rounded-2xl skeleton-shine"></div>
            </div>
        </div>
        <div id="pageContent" class="hidden">
            @yield('content')
        </div>
    </main>

    <footer class="relative bg-slate-900 text-slate-300 mt-16 border-t-4 border-red-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
                <!-- Left: Brand & Socials -->
                <div class="md:col-span-4 space-y-4 text-center md:text-left flex flex-col items-center md:items-start">
                    <img src="{{ asset('images/tms-logo.webp') }}" alt="TMS Logo" class="w-16 h-16 rounded-full object-contain bg-white p-1 shadow-md">
                    <div>
                        <div class="text-sm font-extrabold text-white">PT. Teknologi Multi Sistem</div>
                        <div class="text-xs text-slate-400 mt-0.5">media.tms.web.id</div>
                    </div>
                    <div class="flex items-center gap-2 pt-1">
                        <a href="https://www.instagram.com/tms.official.2005" target="_blank" rel="noopener" class="w-9 h-9 rounded-lg border border-slate-700 hover:border-red-500 hover:text-white flex items-center justify-center transition" title="Instagram">
                            @include('partials.portal-icon', ['name' => 'instagram', 'class' => 'w-4 h-4'])
                        </a>
                        <a href="#" class="w-9 h-9 rounded-lg border border-slate-700 hover:border-red-500 hover:text-white flex items-center justify-center transition" title="YouTube">
                            @include('partials.portal-icon', ['name' => 'youtube', 'class' => 'w-4 h-4'])
                        </a>
                        <a href="#" class="w-9 h-9 rounded-lg border border-slate-700 hover:border-red-500 hover:text-white flex items-center justify-center transition" title="LinkedIn">
                            @include('partials.portal-icon', ['name' => 'linkedin', 'class' => 'w-4 h-4'])
                        </a>
                        <a href="#" class="w-9 h-9 rounded-lg border border-slate-700 hover:border-red-500 hover:text-white flex items-center justify-center transition" title="GitHub">
                            @include('partials.portal-icon', ['name' => 'github', 'class' => 'w-4 h-4'])
                        </a>
                    </div>
                </div>

                <!-- Right: Multi-Column Links (Accordion on Mobile, Grid on Desktop) -->
                <div class="md:col-span-8 grid grid-cols-1 sm:grid-cols-4 gap-2 sm:gap-6 text-xs">
                    <div class="border-b border-slate-800 sm:border-0 pb-2 sm:pb-0">
                        <button type="button" onclick="this.nextElementSibling.classList.toggle('hidden'); this.querySelector('svg').classList.toggle('rotate-180')" class="w-full flex items-center justify-between py-2 sm:py-0 font-extrabold text-white sm:pointer-events-none cursor-pointer">
                            <span>Tentang TMS</span>
                            <i data-lucide="chevron-down" class="w-4 h-4 sm:hidden transition-transform"></i>
                        </button>
                        <ul class="hidden sm:block space-y-1.5 text-slate-400 pt-1 sm:pt-2.5 pb-2 sm:pb-0">
                            <li><a href="{{ route('media.about') }}" class="hover:text-white transition">Profil Perusahaan</a></li>
                            <li><a href="{{ route('media.home') }}#tentang" class="hover:text-white transition">Visi & Misi</a></li>
                            <li><a href="{{ route('media.gallery') }}" class="hover:text-white transition">Dokumentasi Tim</a></li>
                        </ul>
                    </div>
                    <div class="border-b border-slate-800 sm:border-0 pb-2 sm:pb-0">
                        <button type="button" onclick="this.nextElementSibling.classList.toggle('hidden'); this.querySelector('svg').classList.toggle('rotate-180')" class="w-full flex items-center justify-between py-2 sm:py-0 font-extrabold text-white sm:pointer-events-none cursor-pointer">
                            <span>Publikasi</span>
                            <i data-lucide="chevron-down" class="w-4 h-4 sm:hidden transition-transform"></i>
                        </button>
                        <ul class="hidden sm:block space-y-1.5 text-slate-400 pt-1 sm:pt-2.5 pb-2 sm:pb-0">
                            <li><a href="{{ route('media.news') }}" class="hover:text-white transition">Berita TMS</a></li>
                            <li><a href="{{ route('media.news', ['kategori' => 'Teknologi & AI']) }}" class="hover:text-white transition">Teknologi & AI</a></li>
                            <li><a href="{{ route('media.news', ['kategori' => 'Event & Bimtek']) }}" class="hover:text-white transition">Event & Bimtek</a></li>
                            <li><a href="{{ route('media.news', ['kategori' => 'Karya & Inovasi']) }}" class="hover:text-white transition">Karya & Inovasi</a></li>
                        </ul>
                    </div>
                    <div class="border-b border-slate-800 sm:border-0 pb-2 sm:pb-0">
                        <button type="button" onclick="this.nextElementSibling.classList.toggle('hidden'); this.querySelector('svg').classList.toggle('rotate-180')" class="w-full flex items-center justify-between py-2 sm:py-0 font-extrabold text-white sm:pointer-events-none cursor-pointer">
                            <span>Ekosistem</span>
                            <i data-lucide="chevron-down" class="w-4 h-4 sm:hidden transition-transform"></i>
                        </button>
                        <ul class="hidden sm:block space-y-1.5 text-slate-400 pt-1 sm:pt-2.5 pb-2 sm:pb-0">
                            <li><a href="#" class="hover:text-white transition">SIMAK-TMS (PKL)</a></li>
                            <li><a href="#" class="hover:text-white transition">MIT-LMS (Bimtek)</a></li>
                            <li><a href="{{ route('media.home') }}" class="hover:text-white transition">Media TMS</a></li>
                        </ul>
                    </div>
                    <div class="border-b border-slate-800 sm:border-0 pb-2 sm:pb-0">
                        <button type="button" onclick="this.nextElementSibling.classList.toggle('hidden'); this.querySelector('svg').classList.toggle('rotate-180')" class="w-full flex items-center justify-between py-2 sm:py-0 font-extrabold text-white sm:pointer-events-none cursor-pointer">
                            <span>Akses</span>
                            <i data-lucide="chevron-down" class="w-4 h-4 sm:hidden transition-transform"></i>
                        </button>
                        <ul class="hidden sm:block space-y-1.5 text-slate-400 pt-1 sm:pt-2.5 pb-2 sm:pb-0">
                            <li><a href="{{ route('login') }}" class="hover:text-white transition">Login Admin</a></li>
                            <li><a href="{{ route('media.gallery') }}" class="hover:text-white transition">Galeri Foto</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Bottom Pill Bar + Scroll to Top -->
            <div class="pt-6 border-t border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-[11px] text-slate-500">
                    &copy; {{ date('Y') }} PT. Teknologi Multi Sistem. All rights reserved.
                </div>
                <div class="inline-flex flex-wrap items-center justify-center gap-2 px-5 py-2 rounded-full border border-slate-700 text-[11px] font-semibold text-slate-300">
                    <a href="{{ route('media.news') }}" class="hover:text-white transition">Berita</a>
                    <span class="text-slate-600">•</span>
                    <a href="{{ route('media.gallery') }}" class="hover:text-white transition">Galeri</a>
                    <span class="text-slate-600">•</span>
                    <a href="{{ route('media.about') }}" class="hover:text-white transition">Tentang</a>
                    <span class="text-slate-600">•</span>
                    <a href="{{ route('login') }}" class="hover:text-white transition">Admin</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Hidden Google Translate Element -->
    <div id="google_translate_element" class="hidden"></div>

    <!-- Floating Back to Top Button -->
    <button type="button" id="floatingBackToTop" onclick="window.scrollTo({ top: 0, behavior: 'smooth' })"
            class="fixed bottom-5 right-5 z-40 w-10 h-10 rounded-xl bg-slate-900 hover:bg-red-600 text-white shadow-lg border border-slate-700 flex items-center justify-center opacity-0 pointer-events-none translate-y-3 transition-all duration-300 cursor-pointer"
            title="Kembali ke Atas">
        <i data-lucide="arrow-up" class="w-4 h-4"></i>
    </button>

    <script>
        lucide.createIcons();
        window.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                document.getElementById('pageSkeleton')?.classList.add('hidden');
                document.getElementById('pageContent')?.classList.remove('hidden');
            }, 140);
        });
        function syncMediaThemeIcon() {
            const isDark = document.documentElement.classList.contains('dark');
            document.getElementById('mediaMoon')?.classList.toggle('hidden', isDark);
            document.getElementById('mediaSun')?.classList.toggle('hidden', !isDark);
        }
        function toggleMediaTheme() {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('media_tms_theme', isDark ? 'dark' : 'light');
            syncMediaThemeIcon();

        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'id',
                includedLanguages: 'id,en',
                autoDisplay: false
            }, 'google_translate_element');
        }

        function syncLangButtons(lang) {
            const idBtn = document.getElementById('langBtnId');
            const enBtn = document.getElementById('langBtnEn');
            if (idBtn && enBtn) {
                idBtn.className = 'p-1 rounded transition cursor-pointer inline-flex items-center ' + (lang === 'id' ? 'bg-white/15 opacity-100' : 'opacity-60 hover:opacity-100');
                enBtn.className = 'p-1 rounded transition cursor-pointer inline-flex items-center ' + (lang === 'en' ? 'bg-white/15 opacity-100' : 'opacity-60 hover:opacity-100');
            }
        }

        function triggerGoogleTranslate(lang, tries = 0) {
            const combo = document.querySelector('.goog-te-combo');
            if (combo) {
                combo.value = lang;
                combo.dispatchEvent(new Event('change'));
            } else if (tries < 20) {
                setTimeout(() => triggerGoogleTranslate(lang, tries + 1), 100);
            }
        }

        function setMediaLang(lang) {
            localStorage.setItem('media_tms_lang', lang);
            syncLangButtons(lang);
            const target = lang === 'en' ? '/id/en' : '/id/id';
            document.cookie = 'googtrans=' + target + '; path=/';
            location.reload();
        }
        syncLangButtons(localStorage.getItem('media_tms_lang') || 'id');

        (function() {
            const navbar = document.getElementById('mediaNavbar');
            const backBtn = document.getElementById('floatingBackToTop');
            let lastY = window.scrollY;
            window.addEventListener('scroll', () => {
                const currY = window.scrollY;
                if (currY > 80 && currY > lastY) {
                    navbar.classList.add('-translate-y-full');
                } else {
                    navbar.classList.remove('-translate-y-full');
                }
                if (backBtn) {
                    const show = currY > 300;
                    backBtn.classList.toggle('opacity-0', !show);
                    backBtn.classList.toggle('pointer-events-none', !show);
                    backBtn.classList.toggle('translate-y-3', !show);
                }
                lastY = currY <= 0 ? 0 : currY;
            }, { passive: true });

            if (typeof Lenis !== 'undefined') {
                const lenis = new Lenis({
                    duration: 1.1,
                    smoothWheel: true,
                });
                function raf(time) {
                    lenis.raf(time);
                    requestAnimationFrame(raf);
                }
                requestAnimationFrame(raf);

                document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                    anchor.addEventListener('click', function(e) {
                        const target = document.querySelector(this.getAttribute('href'));
                        if (target) {
                            e.preventDefault();
                            lenis.scrollTo(target, { offset: -72 });
                        }
                    });
                });
            }
        })();
        }
        syncMediaThemeIcon();

        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'id',
                includedLanguages: 'id,en',
                autoDisplay: false
            }, 'google_translate_element');
        }

        function syncLangButtons(lang) {
            const idBtn = document.getElementById('langBtnId');
            const enBtn = document.getElementById('langBtnEn');
            if (idBtn && enBtn) {
                idBtn.className = 'p-1 rounded transition cursor-pointer inline-flex items-center ' + (lang === 'id' ? 'bg-white/15 opacity-100' : 'opacity-60 hover:opacity-100');
                enBtn.className = 'p-1 rounded transition cursor-pointer inline-flex items-center ' + (lang === 'en' ? 'bg-white/15 opacity-100' : 'opacity-60 hover:opacity-100');
            }
        }

        function triggerGoogleTranslate(lang, tries = 0) {
            const combo = document.querySelector('.goog-te-combo');
            if (combo) {
                combo.value = lang;
                combo.dispatchEvent(new Event('change'));
            } else if (tries < 20) {
                setTimeout(() => triggerGoogleTranslate(lang, tries + 1), 100);
            }
        }

        function setMediaLang(lang) {
            localStorage.setItem('media_tms_lang', lang);
            syncLangButtons(lang);
            const target = lang === 'en' ? '/id/en' : '/id/id';
            document.cookie = 'googtrans=' + target + '; path=/';
            location.reload();
        }
        syncLangButtons(localStorage.getItem('media_tms_lang') || 'id');

        (function() {
            const navbar = document.getElementById('mediaNavbar');
            const backBtn = document.getElementById('floatingBackToTop');
            let lastY = window.scrollY;
            window.addEventListener('scroll', () => {
                const currY = window.scrollY;
                if (currY > 80 && currY > lastY) {
                    navbar.classList.add('-translate-y-full');
                } else {
                    navbar.classList.remove('-translate-y-full');
                }
                if (backBtn) {
                    const show = currY > 300;
                    backBtn.classList.toggle('opacity-0', !show);
                    backBtn.classList.toggle('pointer-events-none', !show);
                    backBtn.classList.toggle('translate-y-3', !show);
                }
                lastY = currY <= 0 ? 0 : currY;
            }, { passive: true });

            if (typeof Lenis !== 'undefined') {
                const lenis = new Lenis({
                    duration: 1.1,
                    smoothWheel: true,
                });
                function raf(time) {
                    lenis.raf(time);
                    requestAnimationFrame(raf);
                }
                requestAnimationFrame(raf);

                document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                    anchor.addEventListener('click', function(e) {
                        const target = document.querySelector(this.getAttribute('href'));
                        if (target) {
                            e.preventDefault();
                            lenis.scrollTo(target, { offset: -72 });
                        }
                    });
                });
            }
        })();
    </script>
    @stack('scripts')
    <script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
</body>
</html>
