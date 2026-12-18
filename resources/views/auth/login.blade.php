<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — MEDIA TMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4 sm:p-6">
    <div class="w-full max-w-4xl bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden grid grid-cols-1 lg:grid-cols-12">

        <!-- Left Editorial Panel (Desktop) -->
        <div class="hidden lg:flex lg:col-span-5 bg-slate-900 text-white p-8 flex-col justify-between relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1.5 bg-red-600"></div>
            <div class="space-y-6 relative z-10">
                <a href="{{ route('media.home') }}" class="inline-flex items-center gap-3">
                    <img src="{{ asset('images/tms-logo.webp') }}" alt="TMS Logo" class="w-11 h-11 rounded-full object-contain bg-white p-1 shadow-md">
                    <div>
                        <div class="text-sm font-extrabold tracking-tight text-white">MEDIA TMS</div>
                        <div class="text-[10px] text-slate-400">PT. Teknologi Multi Sistem</div>
                    </div>
                </a>

                <div class="pt-6 space-y-3">
                    <span class="inline-block px-2.5 py-1 rounded bg-red-600/20 text-red-400 border border-red-500/30 text-[10px] font-bold uppercase tracking-wider">
                        Portal Redaksi & Galeri
                    </span>
                    <h2 class="text-2xl font-extrabold leading-snug">
                        Kelola Publikasi, Berita & Dokumentasi Resmi TMS.
                    </h2>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Masuk ke panel admin untuk menerbitkan artikel berita terbaru, mengelola galeri foto multi-slide, dan mengatur akses pengguna.
                    </p>
                </div>
            </div>

            <div class="pt-8 border-t border-slate-800 text-[11px] text-slate-500 relative z-10">
                &copy; {{ date('Y') }} PT. Teknologi Multi Sistem • media.tms.web.id
            </div>
        </div>

        <!-- Right Login Form -->
        <div class="lg:col-span-7 p-6 sm:p-10 flex flex-col justify-center space-y-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3 lg:hidden">
                    <img src="{{ asset('images/tms-logo.webp') }}" alt="TMS Logo" class="w-10 h-10 rounded-full object-contain bg-white p-0.5 border border-slate-200">
                    <div>
                        <div class="text-sm font-extrabold text-slate-900">MEDIA TMS</div>
                        <div class="text-[10px] text-slate-500">PT. Teknologi Multi Sistem</div>
                    </div>
                </div>
                <a href="{{ route('media.home') }}" class="text-xs font-bold text-slate-500 hover:text-red-600 transition ml-auto inline-flex items-center gap-1">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                    <span>Beranda</span>
                </a>
            </div>

            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">Masuk ke Panel Admin</h1>
                <p class="text-xs text-slate-500 mt-1">Gunakan akun redaksi atau administrator yang terdaftar.</p>
            </div>

            @if($errors->any())
                <div class="rounded-xl bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-xs font-semibold flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Email</label>
                    <div class="relative">
                        <i data-lucide="mail" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@tms.web.id"
                               class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-red-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Password</label>
                    <div class="relative">
                        <i data-lucide="lock" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input type="password" name="password" id="loginPassword" required placeholder="Masukkan password"
                               class="w-full pl-10 pr-10 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-red-500">
                        <button type="button" onclick="toggleLoginPw()" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 cursor-pointer">
                            <i data-lucide="eye" id="pwEyeIcon" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-red-600">
                    <span>Ingat saya di perangkat ini</span>
                </label>

                <button type="submit" class="w-full py-3 rounded-xl bg-red-600 hover:bg-red-700 active:scale-[0.99] text-white text-xs font-bold transition shadow-sm flex items-center justify-center gap-2 cursor-pointer">
                    <i data-lucide="log-in" class="w-4 h-4"></i>
                    <span>Masuk Sekarang</span>
                </button>
            </form>

            <div class="pt-4 border-t border-slate-100 text-[11px] text-slate-500">
                <div class="px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200/70 flex flex-wrap items-center justify-between gap-2">
                    <span class="font-bold text-slate-700">Akun Admin Default:</span>
                    <span class="font-mono text-slate-600">admin@tms.web.id / password</span>
                </div>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
        function toggleLoginPw() {
            const input = document.getElementById('loginPassword');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>
