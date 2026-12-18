<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/webp" href="{{ asset('images/tms-logo.webp') }}">
    <title>@yield('title', 'Panel Admin') — TMS Media</title>

    <!-- AdminLTE 3 & FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .main-header.tms-navbar { background-color: #dc2626 !important; border-bottom: 1px solid #b91c1c !important; }
        .main-header.tms-navbar .nav-link { color: #ffffff !important; }
        .sidebar-dark-danger .nav-sidebar > .nav-item > .nav-link.active { background-color: #dc2626 !important; color: #ffffff !important; }
        .nav-sidebar .nav-link { font-size: 0.84rem !important; font-weight: 500 !important; padding: 0.52rem 0.9rem !important; border-radius: 0.45rem !important; display: flex !important; align-items: center !important; gap: 0.65rem !important; }
        .nav-sidebar .nav-link.active { font-weight: 600 !important; }
        .brand-link { display: flex !important; align-items: center !important; gap: 0.65rem !important; padding: 0.75rem 1rem !important; }
        .brand-link .brand-text { font-size: 1.05rem !important; font-weight: 700 !important; letter-spacing: -0.01em !important; }
        .skeleton-shine { position: relative; overflow: hidden; background-color: #e2e8f0; }
        body.dark-mode .skeleton-shine { background-color: #2f3031; }
        .skeleton-shine::after {
            content: ''; position: absolute; inset: 0; transform: translateX(-100%);
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.85), transparent);
            animation: tmsShimmer 0.9s infinite;
        }
        body.dark-mode .skeleton-shine::after { background: linear-gradient(90deg, transparent, rgba(255,255,255,0.18), transparent); }
        @keyframes tmsShimmer { 100% { transform: translateX(100%); } }
        body.dark-mode .content-wrapper { background-color: #18191a !important; color: #f4f4f5 !important; }
        body.dark-mode .media-card,
        body.dark-mode .bg-white { background-color: #242526 !important; border-color: #3a3b3c !important; color: #f4f4f5 !important; }
        body.dark-mode .bg-slate-100,
        body.dark-mode .bg-slate-50 { background-color: #303134 !important; }
        body.dark-mode .border-slate-200,
        body.dark-mode .border-slate-100,
        body.dark-mode .divide-slate-100 > :not([hidden]) ~ :not([hidden]) { border-color: #3a3b3c !important; }
        body.dark-mode .text-slate-900, body.dark-mode .text-slate-800 { color: #f4f4f5 !important; }
        body.dark-mode .text-slate-700, body.dark-mode .text-slate-600 { color: #d4d4d8 !important; }
        body.dark-mode .text-slate-500, body.dark-mode .text-slate-400 { color: #a1a1aa !important; }
        body.dark-mode input, body.dark-mode select, body.dark-mode textarea { background-color: #18191a !important; color: #f4f4f5 !important; border-color: #3e4042 !important; }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
    <!-- Top Navbar (TMS Red AdminLTE Style) -->
    <nav class="main-header navbar navbar-expand navbar-dark tms-navbar">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center" data-widget="pushmenu" href="#" role="button"><i data-lucide="menu" class="w-4 h-4"></i></a>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto align-items-center">
            <li class="nav-item">
                <button type="button" onclick="toggleAdminTheme()" class="btn btn-link nav-link d-flex align-items-center" title="Ganti Tema (Light / Dark)">
                    <i data-lucide="moon" class="w-4 h-4" id="adminMoon"></i>
                    <i data-lucide="sun" class="w-4 h-4 d-none text-white" id="adminSun"></i>
                </button>
            </li>
        </ul>
    </nav>

    <!-- Left Sidebar (AdminLTE Dark Charcoal + Red Active) -->
    <aside class="main-sidebar sidebar-dark-danger elevation-4">
        <a href="{{ route('media.admin.index') }}" class="brand-link">
            <img src="{{ asset('images/tms-logo.webp') }}" alt="TMS Logo" class="w-8 h-8 object-contain shrink-0">
            <span class="brand-text text-white">TMS Media</span>
        </a>

        <div class="sidebar px-0">
            @php
                $sbFile = storage_path('app/media_sidebar_banner.json');
                $sbData = file_exists($sbFile) ? (json_decode(file_get_contents($sbFile), true) ?: []) : [];
                $hasSb = !empty($sbData['image']) || !empty($sbData['title']) || !empty($sbData['subtitle']);
            @endphp
            @if($hasSb)
                <div class="relative w-full h-24 overflow-hidden bg-slate-900 hidden lg:flex items-end border-b border-slate-700">
                    @if(!empty($sbData['image']))
                        <img src="{{ asset($sbData['image']) }}" alt="Banner" class="absolute inset-0 w-full h-full object-cover">
                    @endif
                    <div class="relative z-10 w-full px-3 py-2 bg-gradient-to-t from-black/85 via-black/45 to-transparent">
                        @if(!empty($sbData['title']))
                            <div class="text-xs font-bold text-white leading-tight truncate">{{ $sbData['title'] }}</div>
                        @endif
                        @if(!empty($sbData['subtitle']))
                            <div class="text-[10px] text-slate-200 truncate">{{ $sbData['subtitle'] }}</div>
                        @endif
                    </div>
                </div>
            @endif
            <nav class="mt-2 px-2">
                <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
                    <li class="nav-item">
                        <a href="#kelola-berita" class="nav-link admin-nav-link active">
                            <i data-lucide="newspaper" class="w-4 h-4 shrink-0"></i>
                            <p>Berita & Artikel</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#kelola-galeri" class="nav-link admin-nav-link">
                            <i data-lucide="images" class="w-4 h-4 shrink-0"></i>
                            <p>Galeri TMS</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#kelola-portal" class="nav-link admin-nav-link">
                            <i data-lucide="layout-grid" class="w-4 h-4 shrink-0"></i>
                            <p>Portal TMS</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#kelola-tentang" class="nav-link admin-nav-link">
                            <i data-lucide="info" class="w-4 h-4 shrink-0"></i>
                            <p>Tentang TMS</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#kelola-user" class="nav-link admin-nav-link">
                            <i data-lucide="users" class="w-4 h-4 shrink-0"></i>
                            <p>Data User</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#kelola-banner" class="nav-link admin-nav-link">
                            <i data-lucide="image" class="w-4 h-4 shrink-0"></i>
                            <p>Banner Sidebar</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('media.home') }}" class="nav-link">
                            <i data-lucide="globe" class="w-4 h-4 shrink-0"></i>
                            <p>Lihat Beranda Web</p>
                        </a>
                    </li>
                    <li class="nav-item mt-2">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="nav-link text-danger w-100 text-left border-0 bg-transparent cursor-pointer">
                                <i data-lucide="log-out" class="w-4 h-4 shrink-0"></i>
                                <p>Logout</p>
                            </button>
                        </form>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Content Wrapper -->
    <div class="content-wrapper p-3 p-md-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show text-xs font-weight-bold" role="alert">
                <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif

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
    </div>
</div>

<!-- jQuery, Bootstrap 4, AdminLTE 3 -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script>
    lucide.createIcons();

    function syncAdminTheme() {
        const isDark = document.body.classList.contains('dark-mode');
        document.getElementById('adminMoon')?.classList.toggle('d-none', !isDark);
        document.getElementById('adminSun')?.classList.toggle('d-none', isDark);
    }
    function toggleAdminTheme() {
        const isDark = document.body.classList.toggle('dark-mode');
        localStorage.setItem('media_tms_theme', isDark ? 'dark' : 'light');
        syncAdminTheme();
    }
    if (localStorage.getItem('media_tms_theme') === 'dark') {
        document.body.classList.add('dark-mode');
    }
    syncAdminTheme();

    function activateAdminTab(targetId) {
        const sections = ['#kelola-berita', '#kelola-galeri', '#kelola-portal', '#kelola-tentang', '#kelola-user', '#kelola-banner'];
        if (!sections.includes(targetId)) targetId = '#kelola-berita';

        const targetEl = document.querySelector(targetId);
        const itemCount = targetEl ? parseInt(targetEl.getAttribute('data-count') || '0', 10) : 0;

        sections.forEach(sel => {
            const el = document.querySelector(sel);
            if (el) el.classList.toggle('hidden', sel !== targetId);
        });

        document.querySelectorAll('.admin-nav-link').forEach(el => {
            el.classList.toggle('active', el.getAttribute('href') === targetId);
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
