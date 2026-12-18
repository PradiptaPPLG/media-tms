@extends('layouts.admin')

@section('title', 'Kelola Media')

@section('content')
<div class="space-y-8">
    <!-- 1. Master Data Berita & Artikel (Full Width) -->
    <div id="kelola-berita" data-count="{{ count($posts) }}" class="media-card rounded-2xl bg-white border border-slate-200 scroll-mt-20">
        <div class="px-5 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <h2 class="text-sm font-extrabold text-slate-900">Daftar Berita & Artikel</h2>
                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600">{{ count($posts) }} Artikel</span>
            </div>
            <button type="button" onclick="openPostModal()" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition shadow-sm cursor-pointer">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tambah Berita</span>
            </button>
        </div>

        <div class="divide-y divide-slate-100">
            @foreach($posts as $post)
                <div class="p-4 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <img src="{{ $post['image'] }}" alt="" class="w-16 h-11 rounded-lg object-cover shrink-0 border border-slate-200">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 text-[10px] font-bold text-red-600 uppercase">
                                <span>{{ $post['category'] }}</span>
                                <span class="text-slate-400">• {{ $post['published_at'] }}</span>
                                @if(!empty($post['is_featured']))
                                    <span class="px-1.5 py-0.5 rounded bg-amber-50 text-amber-700 border border-amber-200">Hero</span>
                                @endif
                            </div>
                            <a href="{{ route('media.show', $post['slug']) }}" class="text-xs sm:text-sm font-bold text-slate-900 hover:text-red-600 truncate block">{{ $post['title'] }}</a>
                        </div>
                    </div>
                    <div class="relative shrink-0">
                        <button type="button" onclick="togglePostMenu({{ $post['id'] }}, event)" class="p-2 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-100 transition cursor-pointer" title="Aksi">
                            <i data-lucide="more-vertical" class="w-4 h-4"></i>
                        </button>
                        <div id="postMenu_{{ $post['id'] }}" class="post-action-menu hidden absolute right-0 mt-1 w-40 bg-white rounded-xl border border-slate-200 shadow-lg py-1.5 z-30">
                            <button type="button"
                                    data-id="{{ $post['id'] }}"
                                    data-title="{{ $post['title'] }}"
                                    data-category="{{ $post['category'] }}"
                                    data-author="{{ $post['author'] }}"
                                    data-image="{{ $post['image'] }}"
                                    data-excerpt="{{ $post['excerpt'] }}"
                                    data-content="{{ $post['content'] }}"
                                    data-featured="{{ !empty($post['is_featured']) ? '1' : '0' }}"
                                    onclick="openEditPostModal(this)"
                                    class="w-full px-3.5 py-2 text-left text-xs font-semibold text-slate-700 hover:bg-slate-50 flex items-center gap-2 cursor-pointer">
                                <i data-lucide="pencil" class="w-3.5 h-3.5 text-slate-500"></i>
                                <span>Edit</span>
                            </button>
                            <form action="{{ route('media.admin.posts.destroy', $post['id']) }}" method="POST" onsubmit="return confirm('Hapus artikel ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full px-3.5 py-2 text-left text-xs font-semibold text-red-600 hover:bg-red-50 flex items-center gap-2 cursor-pointer">
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- 2. Master Data Galeri TMS (Full Width) -->
    <div id="kelola-galeri" data-count="{{ count($gallery) }}" class="media-card rounded-2xl bg-white border border-slate-200 overflow-hidden scroll-mt-20">
        <div class="px-5 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <h2 class="text-sm font-extrabold text-slate-900">Daftar Foto Galeri TMS</h2>
                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600">{{ count($gallery) }} Postingan</span>
            </div>
            <button type="button" onclick="openModal('galleryModal')" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-black text-white text-xs font-bold transition shadow-sm cursor-pointer">
                <i data-lucide="image-plus" class="w-4 h-4"></i>
                <span>Tambah Galeri</span>
            </button>
        </div>

        <div class="divide-y divide-slate-100">
            @foreach($gallery as $g)
                @php $gCount = !empty($g['images']) && is_array($g['images']) ? count($g['images']) : 1; @endphp
                <div class="p-4 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <img src="{{ $g['image'] }}" alt="" class="w-16 h-11 rounded-lg object-cover shrink-0 border border-slate-200">
                        <div class="min-w-0">
                            <div class="text-[10px] font-bold text-red-600 uppercase">{{ $g['category'] }} • {{ $g['date'] }} • {{ $gCount }} Foto</div>
                            <div class="text-xs sm:text-sm font-bold text-slate-900 truncate">{{ $g['title'] }}</div>
                        </div>
                    </div>
                    <form action="{{ route('media.admin.gallery.destroy', $g['id']) }}" method="POST" onsubmit="return confirm('Hapus foto ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition cursor-pointer" title="Hapus">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>

    <!-- 3. Master Data Portal TMS (Full Width) -->
    <div id="kelola-portal" data-count="{{ count($portals) }}" class="media-card rounded-2xl bg-white border border-slate-200 scroll-mt-20">
        <div class="px-5 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <h2 class="text-sm font-extrabold text-slate-900">Daftar Portal TMS</h2>
                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600">{{ count($portals) }} Portal</span>
            </div>
            <button type="button" onclick="openPortalModal()" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition shadow-sm cursor-pointer">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tambah Portal</span>
            </button>
        </div>

        <div class="divide-y divide-slate-100">
            @foreach($portals as $pt)
                <div class="p-4 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                            @include('partials.portal-icon', ['name' => $pt['icon'], 'class' => 'w-4 h-4'])
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="text-xs sm:text-sm font-bold text-slate-900 truncate">{{ $pt['name'] }}</span>
                                <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-slate-100 text-slate-600">{{ $pt['color'] }}</span>
                            </div>
                            <div class="text-[11px] text-slate-500 truncate">{{ $pt['subtitle'] }} • <span class="font-mono">{{ $pt['url'] }}</span></div>
                        </div>
                    </div>
                    <div class="relative shrink-0">
                        <button type="button" onclick="togglePortalMenu({{ $pt['id'] }}, event)" class="p-2 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-100 transition cursor-pointer" title="Aksi">
                            <i data-lucide="more-vertical" class="w-4 h-4"></i>
                        </button>
                        <div id="portalMenu_{{ $pt['id'] }}" class="post-action-menu hidden absolute right-0 mt-1 w-40 bg-white rounded-xl border border-slate-200 shadow-lg py-1.5 z-30">
                            <button type="button"
                                    data-id="{{ $pt['id'] }}"
                                    data-name="{{ $pt['name'] }}"
                                    data-subtitle="{{ $pt['subtitle'] }}"
                                    data-icon="{{ $pt['icon'] }}"
                                    data-url="{{ $pt['url'] }}"
                                    data-color="{{ $pt['color'] }}"
                                    onclick="openEditPortalModal(this)"
                                    class="w-full px-3.5 py-2 text-left text-xs font-semibold text-slate-700 hover:bg-slate-50 flex items-center gap-2 cursor-pointer">
                                <i data-lucide="pencil" class="w-3.5 h-3.5 text-slate-500"></i>
                                <span>Edit</span>
                            </button>
                            <form action="{{ route('media.admin.portals.destroy', $pt['id']) }}" method="POST" onsubmit="return confirm('Hapus portal {{ $pt['name'] }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full px-3.5 py-2 text-left text-xs font-semibold text-red-600 hover:bg-red-50 flex items-center gap-2 cursor-pointer">
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- 4. Master Data Tentang TMS & Program (Full Width) -->
    <div id="kelola-tentang" class="media-card rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-6 scroll-mt-20">
        <div class="border-b border-slate-200 pb-3">
            <h2 class="text-sm font-extrabold text-slate-900">Kelola Halaman Tentang TMS & Program</h2>
            <p class="text-[11px] text-slate-500">Atur header banner, deskripsi, dan daftar program (bisa tambah bertumpuk langsung).</p>
        </div>

        <!-- Edit Header & Deskripsi -->
        <form action="{{ route('media.admin.about.update') }}" method="POST" class="space-y-3 pb-6 border-b border-slate-200">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul Header Banner</label>
                    <input type="text" name="header_title" value="{{ $about['header_title'] ?? 'Tentang TMS' }}" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">URL Gambar Header Banner</label>
                    <input type="url" name="header_image" value="{{ $about['header_image'] ?? '' }}" placeholder="https://..." class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Tentang TMS</label>
                <textarea name="description" rows="3" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">{{ $about['description'] ?? '' }}</textarea>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-black text-white text-xs font-bold cursor-pointer">
                    Simpan Header & Deskripsi
                </button>
            </div>
        </form>

        <!-- Stackable Tambah Program -->
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">Tambah Program (Bisa Ditumpuk)</h3>
                <button type="button" onclick="addProgramRow()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold cursor-pointer">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Tambah Baris Program</span>
                </button>
            </div>

            <form action="{{ route('media.admin.programs.store') }}" method="POST" class="space-y-4">
                @csrf
                <div id="programStackContainer" class="space-y-3">
                    <!-- Row 0 -->
                    <div class="program-row p-4 rounded-xl border border-slate-200 bg-slate-50/70 grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                        <div class="md:col-span-3 flex items-center gap-3">
                            <img id="progPrev_0" src="https://via.placeholder.com/100?text=Logo" class="w-12 h-12 rounded-full object-cover border border-slate-300 shrink-0">
                            <div class="min-w-0 flex-1">
                                <input type="hidden" name="cropped_images[]" id="progCropped_0">
                                <input type="file" accept="image/*" onchange="openProgCropper(event, 0)" class="block w-full text-[11px] text-slate-500 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-red-50 file:text-red-600 cursor-pointer">
                            </div>
                        </div>
                        <div class="md:col-span-4">
                            <input type="text" name="titles[]" placeholder="Title Program..." class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs">
                        </div>
                        <div class="md:col-span-5">
                            <input type="text" name="subtitles[]" placeholder="Subtitle / Deskripsi singkat..." class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs">
                        </div>
                    </div>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold cursor-pointer">
                        Simpan Semua Program
                    </button>
                </div>
            </form>
        </div>

        <!-- Daftar Program Aktif -->
        @if(!empty($about['programs']))
        <div class="pt-4 border-t border-slate-200 space-y-2">
            <div class="text-xs font-bold text-slate-700">Program Terdaftar ({{ count($about['programs']) }})</div>
            <div class="divide-y divide-slate-100 border border-slate-200 rounded-xl overflow-hidden">
                @foreach($about['programs'] as $prog)
                    <div class="p-3 flex items-center justify-between gap-3 bg-white">
                        <div class="flex items-center gap-3 min-w-0">
                            <img src="{{ $prog['image'] }}" alt="" class="w-10 h-10 rounded-full object-cover border border-slate-200 shrink-0">
                            <div class="min-w-0">
                                <div class="text-xs font-bold text-slate-900 truncate">{{ $prog['title'] }}</div>
                                <div class="text-[11px] text-slate-500 truncate">{{ $prog['subtitle'] }}</div>
                            </div>
                        </div>
                        <form action="{{ route('media.admin.programs.destroy', $prog['id']) }}" method="POST" onsubmit="return confirm('Hapus program {{ $prog['title'] }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition cursor-pointer">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <!-- 5. Master Data User (Full Width) -->
    <div id="kelola-user" data-count="{{ $users->total() }}" class="media-card rounded-2xl bg-white border border-slate-200 overflow-hidden scroll-mt-20">
        <div class="px-5 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <h2 class="text-sm font-extrabold text-slate-900">Daftar User Media TMS</h2>
                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600">{{ $users->total() }} User</span>
            </div>
            <button type="button" onclick="openModal('userModal')" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition shadow-sm cursor-pointer">
                <i data-lucide="user-plus" class="w-4 h-4"></i>
                <span>Tambah User</span>
            </button>
        </div>

        <div class="divide-y divide-slate-100">
            @foreach($users as $u)
                <div class="p-4 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="text-xs sm:text-sm font-bold text-slate-900 truncate">{{ $u->name }}</span>
                            <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded {{ $u->role === 'admin' ? 'bg-red-50 text-red-600' : 'bg-slate-100 text-slate-600' }}">{{ $u->role }}</span>
                        </div>
                        <div class="text-[11px] text-slate-500 font-mono truncate">{{ $u->email }}</div>
                    </div>
                    @if(auth()->id() !== $u->id)
                        <form action="{{ route('media.admin.users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Hapus user {{ $u->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition cursor-pointer" title="Hapus User">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
        @if($users->hasPages())
            <div class="px-5 py-3.5 border-t border-slate-200">
                {{ $users->fragment('kelola-user')->links() }}
            </div>
        @endif
    </div>

    <!-- 6. Banner Sidebar (Full Width) -->
    <div id="kelola-banner" data-count="1" class="media-card rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-5 scroll-mt-20">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-extrabold text-slate-900">Pengaturan Banner Sidebar</h2>
                <p class="text-[11px] text-slate-500">Tampil di bawah logo pada sidebar Admin (kosongkan/reset untuk tampilan default).</p>
            </div>
            @if(!empty($sidebarBanner['image']) || !empty($sidebarBanner['title']))
                <form action="{{ route('media.admin.banner.destroy') }}" method="POST" onsubmit="return confirm('Hapus banner sidebar?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-red-50 text-slate-600 hover:text-red-600 text-xs font-bold cursor-pointer">
                        Reset ke Default
                    </button>
                </form>
            @endif
        </div>

        <form action="{{ route('media.admin.banner.store') }}" method="POST" class="space-y-4 max-w-lg">
            @csrf
            <input type="hidden" name="cropped_image" id="sbCroppedInput">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Gambar Banner (Rasio 16:7)</label>
                <input type="file" accept="image/*" onchange="openSbCropper(event)" class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-red-50 file:text-red-600 cursor-pointer">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Title</label>
                    <input type="text" name="title" value="{{ $sidebarBanner['title'] ?? '' }}" placeholder="Selamat Datang" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Sub Title</label>
                    <input type="text" name="subtitle" value="{{ $sidebarBanner['subtitle'] ?? '' }}" placeholder="Semangat, Tetap Produktif" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                </div>
            </div>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold cursor-pointer">
                Simpan Banner Sidebar
            </button>
        </form>
    </div>
</div>

<!-- Modal Crop Banner Sidebar (16:7) -->
<div id="sbCropperModal" class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-900/70 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-lg p-5">
        <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-100">
            <h3 class="text-sm font-extrabold text-slate-900">Crop Banner Sidebar (16:7)</h3>
            <button type="button" onclick="closeSbCropper()" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 flex items-center justify-center cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div class="w-full max-h-80 overflow-hidden bg-slate-900 rounded-xl">
            <img id="sbCropperImage" src="" alt="" class="max-w-full block">
        </div>
        <div class="flex justify-end gap-2 mt-4">
            <button type="button" onclick="closeSbCropper()" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold cursor-pointer">Batal</button>
            <button type="button" onclick="applySbCrop()" class="px-4 py-2 rounded-xl bg-red-600 text-white text-xs font-bold cursor-pointer">OK, Terapkan</button>
        </div>
    </div>
</div>

<script>
    let sbCropper = null;
    function openSbCropper(event) {
        const file = event.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.getElementById('sbCropperImage');
            img.src = e.target.result;
            openModal('sbCropperModal');
            if (sbCropper) sbCropper.destroy();
            sbCropper = new Cropper(img, { aspectRatio: 16 / 7, viewMode: 1, autoCropArea: 1 });
        };
        reader.readAsDataURL(file);
    }
    function closeSbCropper() {
        closeModal('sbCropperModal');
        if (sbCropper) { sbCropper.destroy(); sbCropper = null; }
    }
    function applySbCrop() {
        if (!sbCropper) return;
        document.getElementById('sbCroppedInput').value = sbCropper.getCroppedCanvas({ width: 512, height: 224 }).toDataURL('image/jpeg', 0.88);
        closeSbCropper();
    }
</script>

<!-- Modal Tambah / Edit Berita -->
<div id="postModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-lg p-5 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
            <h3 id="postModalTitle" class="text-sm font-extrabold text-slate-900">Tulis Berita / Artikel Baru</h3>
            <button type="button" onclick="closeModal('postModal')" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <form id="postModalForm" action="{{ route('media.admin.posts.store') }}" method="POST" class="space-y-3">
            @csrf
            <input type="hidden" name="_method" id="postMethodInput" value="POST">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Judul Artikel</label>
                <input type="text" name="title" id="post_title" required placeholder="Judul berita..." class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kategori</label>
                    <select name="category" id="post_category" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                        <option value="Berita TMS">Berita TMS</option>
                        <option value="Teknologi & AI">Teknologi & AI</option>
                        <option value="Event & Bimtek">Event & Bimtek</option>
                        <option value="Karya & Inovasi">Karya & Inovasi</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Penulis</label>
                    <input type="text" name="author" id="post_author" value="Redaksi TMS" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">URL Gambar Cover (Opsional)</label>
                <input type="url" name="image" id="post_image" placeholder="https://..." class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Ringkasan Singkat</label>
                <textarea name="excerpt" id="post_excerpt" rows="2" required placeholder="Ringkasan 1-2 kalimat..." class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs"></textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Isi Artikel</label>
                <textarea name="content" id="post_content" rows="5" required placeholder="Tuliskan isi artikel lengkap..." class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs"></textarea>
            </div>
            <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                <input type="checkbox" name="is_featured" id="post_featured" value="1" class="rounded border-slate-300 text-red-600">
                <span>Jadikan Sorotan Utama (Hero)</span>
            </label>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('postModal')" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold cursor-pointer">Simpan Artikel</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah Galeri -->
<div id="galleryModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-md p-5">
        <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
            <h3 class="text-sm font-extrabold text-slate-900">Tambah Postingan Galeri</h3>
            <button type="button" onclick="closeModal('galleryModal')" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <form action="{{ route('media.admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Judul / Keterangan Foto</label>
                <input type="text" name="title" required placeholder="Contoh: Kegiatan Bimtek Batch 2" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kategori</label>
                <select name="category" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                    <option value="Kegiatan Kantor">Kegiatan Kantor</option>
                    <option value="Bimtek & Pelatihan">Bimtek & Pelatihan</option>
                    <option value="Tim & Kolaborasi">Tim & Kolaborasi</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Upload Banyak Foto (Bisa pilih >1)</label>
                <input type="file" name="photos[]" multiple accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-red-50 file:text-red-600 cursor-pointer">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Atau URL Foto (1 URL per baris)</label>
                <textarea name="image" rows="2" placeholder="https://..." class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('galleryModal')" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold cursor-pointer">Simpan ke Galeri</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah / Edit Portal -->
<div id="portalModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-md p-5">
        <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
            <h3 id="portalModalTitle" class="text-sm font-extrabold text-slate-900">Tambah Portal TMS</h3>
            <button type="button" onclick="closeModal('portalModal')" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <form id="portalModalForm" action="{{ route('media.admin.portals.store') }}" method="POST" class="space-y-3">
            @csrf
            <input type="hidden" name="_method" id="portalMethodInput" value="POST">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Portal</label>
                <input type="text" name="name" id="portal_name" required placeholder="Contoh: SIMAK PKL" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Sub Nama</label>
                <input type="text" name="subtitle" id="portal_subtitle" required placeholder="Contoh: Sistem Monitoring Magang" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Icon Portal</label>
                    <input type="hidden" name="icon" id="portal_icon" value="globe">
                    <button type="button" onclick="openModal('iconPickerModal')" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-xs font-bold text-slate-700 flex items-center justify-between cursor-pointer">
                        <span id="selectedIconLabel" class="truncate">globe</span>
                        <span class="text-[10px] text-red-600 font-bold">Pilih Icon</span>
                    </button>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Warna Kartu</label>
                    <select name="color" id="portal_color" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                        <option value="blue">Biru</option>
                        <option value="rose">Rose / Pink</option>
                        <option value="red">Merah</option>
                        <option value="emerald">Hijau (Emerald)</option>
                        <option value="amber">Kuning / Amber</option>
                        <option value="slate">Abu-abu (Slate)</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Link URL</label>
                <input type="text" name="url" id="portal_url" required placeholder="https://..." class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-mono">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('portalModal')" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold cursor-pointer">Simpan Portal</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Popup Pilih Icon (Umum + Media Sosial) -->
<div id="iconPickerModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-md p-5 max-h-[80vh] flex flex-col">
        <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-100 shrink-0">
            <h3 class="text-sm font-extrabold text-slate-900">Pilih Icon Portal</h3>
            <button type="button" onclick="closeModal('iconPickerModal')" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div class="overflow-y-auto space-y-5 pr-1">
            <div>
                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2">Icon Umum</div>
                <div class="grid grid-cols-4 gap-2">
                    @foreach(['globe' => 'Website', 'clipboard-check' => 'SIMAK', 'graduation-cap' => 'LMS', 'newspaper' => 'Berita', 'images' => 'Galeri', 'layers' => 'Sistem', 'building-2' => 'Kantor', 'book-open' => 'Modul', 'code-2' => 'Developer', 'shield-check' => 'Keamanan', 'sparkles' => 'Inovasi', 'external-link' => 'Tautan'] as $ic => $lbl)
                        <button type="button" onclick="selectPortalIcon('{{ $ic }}', '{{ $lbl }}')" class="p-2.5 rounded-xl border border-slate-200 hover:border-red-500 hover:bg-red-50 flex flex-col items-center gap-1.5 text-slate-700 transition cursor-pointer">
                            @include('partials.portal-icon', ['name' => $ic, 'class' => 'w-5 h-5'])
                            <span class="text-[10px] font-semibold truncate w-full text-center">{{ $lbl }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
            <div>
                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2">Media Sosial & Komunikasi</div>
                <div class="grid grid-cols-4 gap-2">
                    @foreach(['instagram' => 'Instagram', 'tiktok' => 'TikTok', 'youtube' => 'YouTube', 'x' => 'X / Twitter', 'facebook' => 'Facebook', 'whatsapp' => 'WhatsApp', 'telegram' => 'Telegram', 'discord' => 'Discord', 'gmail' => 'Gmail', 'github' => 'GitHub', 'linkedin' => 'LinkedIn'] as $ic => $lbl)
                        <button type="button" onclick="selectPortalIcon('{{ $ic }}', '{{ $lbl }}')" class="p-2.5 rounded-xl border border-slate-200 hover:border-red-500 hover:bg-red-50 flex flex-col items-center gap-1.5 text-slate-700 transition cursor-pointer">
                            @include('partials.portal-icon', ['name' => $ic, 'class' => 'w-5 h-5'])
                            <span class="text-[10px] font-semibold truncate w-full text-center">{{ $lbl }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Crop Foto Program (1:1) -->
<div id="progCropperModal" class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-900/70 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-md p-5">
        <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-100">
            <h3 class="text-sm font-extrabold text-slate-900">Crop Foto / Logo Program (1:1)</h3>
            <button type="button" onclick="closeProgCropper()" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div class="w-full max-h-80 overflow-hidden bg-slate-900 rounded-xl">
            <img id="progCropperImage" src="" alt="Crop Preview" class="max-w-full block">
        </div>
        <div class="flex items-center justify-end gap-2 mt-4">
            <button type="button" onclick="closeProgCropper()" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold cursor-pointer">Batal</button>
            <button type="button" onclick="applyProgCrop()" class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold cursor-pointer">OK, Terapkan</button>
        </div>
    </div>
</div>

<!-- Modal Tambah User -->
<div id="userModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-md p-5">
        <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
            <h3 class="text-sm font-extrabold text-slate-900">Tambah User Baru</h3>
            <button type="button" onclick="closeModal('userModal')" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <form action="{{ route('media.admin.users.store') }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" required placeholder="Nama..." class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Email</label>
                <input type="email" name="email" required placeholder="user@tms.web.id" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Role</label>
                    <select name="role" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Password</label>
                    <input type="password" name="password" value="password" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('userModal')" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-red-600 text-white text-xs font-bold cursor-pointer">Simpan User</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(id) {
        const m = document.getElementById(id);
        m.classList.remove('hidden');
        m.classList.add('flex');
    }
    function closeModal(id) {
        const m = document.getElementById(id);
        m.classList.add('hidden');
        m.classList.remove('flex');
    }
    function openPostModal() {
        document.getElementById('postModalTitle').textContent = 'Tulis Berita / Artikel Baru';
        document.getElementById('postModalForm').action = "{{ route('media.admin.posts.store') }}";
        document.getElementById('postMethodInput').value = 'POST';
        document.getElementById('post_title').value = '';
        document.getElementById('post_author').value = 'Redaksi TMS';
        document.getElementById('post_image').value = '';
        document.getElementById('post_excerpt').value = '';
        document.getElementById('post_content').value = '';
        document.getElementById('post_featured').checked = false;
        openModal('postModal');
    }
    function togglePostMenu(id, e) {
        e.stopPropagation();
        document.querySelectorAll('.post-action-menu').forEach(el => {
            if (el.id !== 'postMenu_' + id) el.classList.add('hidden');
        });
        document.getElementById('postMenu_' + id)?.classList.toggle('hidden');
    }
    document.addEventListener('click', function() {
        document.querySelectorAll('.post-action-menu').forEach(el => el.classList.add('hidden'));
    });

    function openEditPostModal(btn) {
        document.querySelectorAll('.post-action-menu').forEach(el => el.classList.add('hidden'));
        document.getElementById('postModalTitle').textContent = 'Edit Berita / Artikel';
        document.getElementById('postModalForm').action = '/admin/media/posts/' + btn.dataset.id;
        document.getElementById('postMethodInput').value = 'PUT';
        document.getElementById('post_title').value = btn.dataset.title || '';
        document.getElementById('post_category').value = btn.dataset.category || 'Berita TMS';
        document.getElementById('post_author').value = btn.dataset.author || '';
        document.getElementById('post_image').value = btn.dataset.image || '';
        document.getElementById('post_excerpt').value = btn.dataset.excerpt || '';
        document.getElementById('post_content').value = btn.dataset.content || '';
        document.getElementById('post_featured').checked = btn.dataset.featured === '1';
        openModal('postModal');
    }
    function togglePortalMenu(id, e) {
        e.stopPropagation();
        document.querySelectorAll('.post-action-menu').forEach(el => {
            if (el.id !== 'portalMenu_' + id) el.classList.add('hidden');
        });
        document.getElementById('portalMenu_' + id)?.classList.toggle('hidden');
    }
    function openPortalModal() {
        document.getElementById('portalModalTitle').textContent = 'Tambah Portal TMS';
        document.getElementById('portalModalForm').action = "{{ route('media.admin.portals.store') }}";
        document.getElementById('portalMethodInput').value = 'POST';
        document.getElementById('portal_name').value = '';
        document.getElementById('portal_subtitle').value = '';
        document.getElementById('portal_icon').value = 'globe';
        document.getElementById('selectedIconLabel').textContent = 'globe';
        document.getElementById('portal_color').value = 'blue';
        document.getElementById('portal_url').value = '';
        openModal('portalModal');
    }
    function selectPortalIcon(icon, label) {
        document.getElementById('portal_icon').value = icon;
        document.getElementById('selectedIconLabel').textContent = label + ' (' + icon + ')';
        closeModal('iconPickerModal');
    }
    function openEditPortalModal(btn) {
        document.querySelectorAll('.post-action-menu').forEach(el => el.classList.add('hidden'));
        document.getElementById('portalModalTitle').textContent = 'Edit Portal TMS';
        document.getElementById('portalModalForm').action = '/admin/media/portals/' + btn.dataset.id;
        document.getElementById('portalMethodInput').value = 'PUT';
        document.getElementById('portal_name').value = btn.dataset.name || '';
        document.getElementById('portal_subtitle').value = btn.dataset.subtitle || '';
        document.getElementById('portal_icon').value = btn.dataset.icon || 'globe';
        document.getElementById('selectedIconLabel').textContent = btn.dataset.icon || 'globe';
        document.getElementById('portal_color').value = btn.dataset.color || 'blue';
        document.getElementById('portal_url').value = btn.dataset.url || '';
        openModal('portalModal');
    }

    let progRowCount = 1;
    function addProgramRow() {
        const idx = progRowCount++;
        const container = document.getElementById('programStackContainer');
        const row = document.createElement('div');
        row.className = 'program-row p-4 rounded-xl border border-slate-200 bg-slate-50/70 grid grid-cols-1 md:grid-cols-12 gap-3 items-center';
        row.innerHTML = `
            <div class="md:col-span-3 flex items-center gap-3">
                <img id="progPrev_${idx}" src="https://via.placeholder.com/100?text=Logo" class="w-12 h-12 rounded-full object-cover border border-slate-300 shrink-0">
                <div class="min-w-0 flex-1">
                    <input type="hidden" name="cropped_images[]" id="progCropped_${idx}">
                    <input type="file" accept="image/*" onchange="openProgCropper(event, ${idx})" class="block w-full text-[11px] text-slate-500 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-red-50 file:text-red-600 cursor-pointer">
                </div>
            </div>
            <div class="md:col-span-4">
                <input type="text" name="titles[]" placeholder="Title Program..." class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs">
            </div>
            <div class="md:col-span-5">
                <input type="text" name="subtitles[]" placeholder="Subtitle / Deskripsi singkat..." class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs">
            </div>
        `;
        container.appendChild(row);
    }

    let progCropper = null;
    let activeProgIdx = 0;
    function openProgCropper(event, idx) {
        const file = event.target.files[0];
        if (!file) return;
        activeProgIdx = idx;
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.getElementById('progCropperImage');
            img.src = e.target.result;
            openModal('progCropperModal');
            if (progCropper) progCropper.destroy();
            progCropper = new Cropper(img, { aspectRatio: 1, viewMode: 1, autoCropArea: 1 });
        };
        reader.readAsDataURL(file);
    }
    function closeProgCropper() {
        closeModal('progCropperModal');
        if (progCropper) { progCropper.destroy(); progCropper = null; }
    }
    function applyProgCrop() {
        if (!progCropper) return;
        const dataUrl = progCropper.getCroppedCanvas({ width: 500, height: 500 }).toDataURL('image/jpeg', 0.88);
        document.getElementById('progCropped_' + activeProgIdx).value = dataUrl;
        document.getElementById('progPrev_' + activeProgIdx).src = dataUrl;
        closeProgCropper();
    }
</script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
@endsection
