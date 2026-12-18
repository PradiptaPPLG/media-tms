<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Admin') — MEDIA TMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @media (min-width: 768px) {
            html.sidebar-collapsed #desktopSidebar { transform: translateX(-100%); }
            html.sidebar-collapsed #mainContentWrapper { padding-left: 0 !important; }
        }
        html.dark body,
        html.dark #mainContentWrapper,
        html.dark .bg-slate-50 { background-color: #18191a !important; color: #f4f4f5 !important; }
        html.dark aside,
        html.dark header,
        html.dark .media-card,
        html.dark .bg-white { background-color: #242526 !important; border-color: #3a3b3c !important; color: #f4f4f5 !important; }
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
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.85), transparent);
            animation: tmsShimmer 0.9s infinite;
        }
        html.dark .skeleton-shine::after {
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.18), transparent);
        }
        @keyframes tmsShimmer { 100% { transform: translateX(100%); } }
    </style>
    <script>
        if (localStorage.getItem('media_admin_sidebar_collapsed') === '1') {
            document.documentElement.classList.add('sidebar-collapsed');
        }
        if (localStorage.getItem('media_tms_theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <!-- Desktop Left Sidebar -->
    <aside id="desktopSidebar" class="fixed inset-y-0 left-0 w-64 bg-white border-r border-slate-200 hidden md:flex flex-col justify-between z-30 overflow-y-auto transition-transform duration-300 ease-in-out">
        <div>
            <div class="h-16 flex items-center px-6 border-b border-slate-100 gap-3">
                <img src="{{ asset('images/tms-logo.webp') }}" alt="TMS Logo" class="w-9 h-9 rounded-full object-contain bg-white p-0.5 border border-slate-200 shrink-0">
                <div>
                    <div class="font-black text-sm tracking-tight text-slate-900 flex items-center gap-1.5">
                        <span>MEDIA TMS</span>
                        <span class="text-[9px] font-bold uppercase px-1.5 py-0.5 rounded bg-red-50 text-red-600 border border-red-200">CMS</span>
                    </div>
                    <div class="text-[10px] text-slate-400 font-medium">PT. Teknologi Multi Sistem</div>
                </div>
            </div>

            <nav class="py-4 space-y-0.5">
                <div class="px-6 pb-1.5 text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kelola Konten Media</div>
                <a href="#kelola-berita" class="admin-nav-link flex items-center gap-2.5 px-6 py-2.5 text-[13px] bg-red-50 text-red-600 font-semibold border-l-4 border-red-600">
                    <i data-lucide="newspaper" class="w-4 h-4 shrink-0"></i>
                    <span>Berita & Artikel</span>
                </a>
                <a href="#kelola-galeri" class="admin-nav-link flex items-center gap-2.5 px-6 py-2.5 text-[13px] text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium border-l-4 border-transparent">
                    <i data-lucide="images" class="w-4 h-4 shrink-0 text-slate-400"></i>
                    <span>Galeri TMS</span>
                </a>
                <a href="#kelola-portal" class="admin-nav-link flex items-center gap-2.5 px-6 py-2.5 text-[13px] text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium border-l-4 border-transparent">
                    <i data-lucide="layout-grid" class="w-4 h-4 shrink-0 text-slate-400"></i>
                    <span>Portal TMS</span>
                </a>
                <a href="#kelola-tentang" class="admin-nav-link flex items-center gap-2.5 px-6 py-2.5 text-[13px] text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium border-l-4 border-transparent">
                    <i data-lucide="info" class="w-4 h-4 shrink-0 text-slate-400"></i>
                    <span>Tentang TMS</span>
                </a>
                <a href="#kelola-user" class="admin-nav-link flex items-center gap-2.5 px-6 py-2.5 text-[13px] text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium border-l-4 border-transparent">
                    <i data-lucide="users" class="w-4 h-4 shrink-0 text-slate-400"></i>
                    <span>Data User</span>
                </a>

                <div class="px-6 pt-4 pb-1.5 text-[10px] font-bold text-slate-400 uppercase tracking-wider">Publik</div>
                <a href="{{ route('media.home') }}" class="flex items-center gap-2.5 px-6 py-2.5 text-[13px] text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium border-l-4 border-transparent">
                    <i data-lucide="globe" class="w-4 h-4 shrink-0 text-slate-400"></i>
                    <span>Lihat Beranda Web</span>
                </a>
            </nav>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div id="mainContentWrapper" class="md:pl-64 flex flex-col min-h-screen transition-[padding] duration-300 ease-in-out">
        <header class="sticky top-0 z-20 bg-white/95 backdrop-blur-md border-b border-slate-200 h-16 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleDesktopSidebar()" class="hidden md:flex w-9 h-9 rounded-xl hover:bg-slate-100 text-slate-700 items-center justify-center shrink-0 cursor-pointer" title="Sembunyikan / Tampilkan Sidebar">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <div class="min-w-0">
                    <h1 class="text-base sm:text-lg font-bold text-slate-900 truncate">@yield('page_title', 'Panel Admin Media TMS')</h1>
                    <p class="text-[11px] text-slate-500 hidden sm:block truncate">@yield('page_subtitle', 'Kelola Berita, Galeri Multi-Slide, dan Data User')</p>
                </div>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                <button type="button" onclick="toggleAdminTheme()" class="w-9 h-9 rounded-xl hover:bg-slate-100 text-slate-700 flex items-center justify-center transition cursor-pointer" title="Ganti Tema">
                    <i data-lucide="moon" id="adminMoon" class="w-4 h-4"></i>
                    <i data-lucide="sun" id="adminSun" class="w-4 h-4 hidden text-amber-400"></i>
                </button>
                <div class="flex items-center gap-2.5 pl-2.5 sm:border-l border-slate-200">
                    <div class="w-9 h-9 rounded-xl bg-slate-900 text-white flex items-center justify-center font-bold text-xs shrink-0">
                        {{ strtoupper(substr(auth()->user()->name ?? 'AD', 0, 2)) }}
                    </div>
                    <div class="hidden sm:block text-left">
                        <div class="text-xs font-bold text-slate-800 leading-tight uppercase">{{ auth()->user()->name ?? 'Admin' }}</div>
                        <div class="text-[10px] font-semibold text-red-600 uppercase">ADMIN MEDIA</div>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-9 h-9 rounded-xl hover:bg-red-50 text-slate-500 hover:text-red-600 flex items-center justify-center transition cursor-pointer" title="Keluar">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
        </header>

        @if(session('success'))
            <div class="px-4 sm:px-6 lg:px-8 pt-4 max-w-7xl w-full mx-auto">
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-xs font-semibold flex items-center gap-2">
                    <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
            <div id="adminSkeleton" class="hidden opacity-0 transition-opacity duration-300 media-card rounded-2xl bg-white border border-slate-200 p-5 space-y-5">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="h-5 w-40 rounded-lg skeleton-shine"></div>
                        <div class="h-5 w-16 rounded-full skeleton-shine"></div>
                    </div>
                    <div class="h-9 w-28 rounded-xl skeleton-shine"></div>
                </div>
                <div class="space-y-4">
                    @for($s = 0; $s < 6; $s++)
                        <div class="flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3 flex-1">
                                <div class="w-10 h-10 rounded-xl skeleton-shine shrink-0"></div>
                                <div class="space-y-2 flex-1 max-w-md">
                                    <div class="h-3.5 w-3/4 rounded-md skeleton-shine"></div>
                                    <div class="h-2.5 w-1/2 rounded-md skeleton-shine"></div>
                                </div>
                            </div>
                            <div class="h-6 w-16 rounded-lg skeleton-shine shrink-0"></div>
                        </div>
                    @endfor
                </div>
            </div>
            <div id="adminContent" class="transition-opacity duration-300 opacity-100">
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        lucide.createIcons();
        function toggleDesktopSidebar() {
            const collapsed = document.documentElement.classList.toggle('sidebar-collapsed');
            localStorage.setItem('media_admin_sidebar_collapsed', collapsed ? '1' : '0');
        }
        function syncAdminTheme() {
            const isDark = document.documentElement.classList.contains('dark');
            document.getElementById('adminMoon')?.classList.toggle('hidden', isDark);
            document.getElementById('adminSun')?.classList.toggle('hidden', !isDark);
        }
        function toggleAdminTheme() {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('media_tms_theme', isDark ? 'dark' : 'light');
            syncAdminTheme();
        }
        syncAdminTheme();

        function activateAdminTab(targetId) {
            const sections = ['#kelola-berita', '#kelola-galeri', '#kelola-portal', '#kelola-tentang', '#kelola-user'];
            if (!sections.includes(targetId)) targetId = '#kelola-berita';

            const targetEl = document.querySelector(targetId);
            const itemCount = targetEl ? parseInt(targetEl.getAttribute('data-count') || '0', 10) : 0;

            sections.forEach(sel => {
                const el = document.querySelector(sel);
                if (el) el.classList.toggle('hidden', sel !== targetId);
            });

            document.querySelectorAll('.admin-nav-link').forEach(el => {
                const isActive = el.getAttribute('href') === targetId;
                el.className = isActive
                    ? 'admin-nav-link flex items-center gap-2.5 px-6 py-2.5 text-[13px] bg-red-50 text-red-600 font-semibold border-l-4 border-red-600'
                    : 'admin-nav-link flex items-center gap-2.5 px-6 py-2.5 text-[13px] text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium border-l-4 border-transparent';
            });

            localStorage.setItem('media_admin_active_tab', targetId);

            const skel = document.getElementById('adminSkeleton');
            const cont = document.getElementById('adminContent');
            if (itemCount > 10 && skel && cont) {
                cont.classList.add('hidden', 'opacity-0');
                cont.classList.remove('opacity-100');
                skel.classList.remove('hidden', 'opacity-0');
                skel.classList.add('opacity-100');
                setTimeout(() => {
                    skel.classList.remove('opacity-100');
                    skel.classList.add('opacity-0');
                    setTimeout(() => {
                        skel.classList.add('hidden');
                        cont.classList.remove('hidden');
                        requestAnimationFrame(() => {
                            cont.classList.remove('opacity-0');
                            cont.classList.add('opacity-100');
                        });
                    }, 220);
                }, 700);
            } else if (skel && cont) {
                skel.classList.add('hidden', 'opacity-0');
                cont.classList.remove('hidden', 'opacity-0');
                cont.classList.add('opacity-100');
            }
        }

        document.querySelectorAll('.admin-nav-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const target = this.getAttribute('href');
                history.replaceState(null, '', target);
                activateAdminTab(target);
            });
        });

        activateAdminTab(window.location.hash || localStorage.getItem('media_admin_active_tab') || '#kelola-berita');

        // Unsaved Changes Warning
        (function() {
            let isDirty = false;
            document.addEventListener('input', (e) => {
                const form = e.target.closest('form');
                if (form && (form.method || '').toUpperCase() !== 'GET') isDirty = true;
            });
            document.addEventListener('change', (e) => {
                const form = e.target.closest('form');
                if (form && (form.method || '').toUpperCase() !== 'GET') isDirty = true;
            });
            document.addEventListener('submit', () => { isDirty = false; });
            window.addEventListener('beforeunload', (e) => {
                if (isDirty) { e.preventDefault(); e.returnValue = ''; }
            });
        })();
    </script>
</body>
</html>
