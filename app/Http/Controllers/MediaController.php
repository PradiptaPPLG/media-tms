<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    private string $postsFile;
    private string $galleryFile;
    private string $portalsFile;
    private string $aboutFile;

    public function __construct()
    {
        $this->postsFile = storage_path('app/media_posts.json');
        $this->galleryFile = storage_path('app/media_gallery.json');
        $this->portalsFile = storage_path('app/media_portals.json');
        $this->aboutFile = storage_path('app/media_about.json');
        $this->seedIfEmpty();
    }

    private function seedIfEmpty(): void
    {
        if (!file_exists($this->postsFile)) {
            $seedPosts = [
                [
                    'id' => 1,
                    'slug' => 'pt-tms-luncurkan-platform-bimtek-mit-lms-untuk-akselerasi-talenta-digital',
                    'title' => 'PT. Teknologi Multi Sistem Luncurkan Platform Bimtek MIT-LMS untuk Akselerasi Talenta Digital',
                    'excerpt' => 'Platform pembelajaran terpadu MIT-LMS resmi diperkenalkan guna mendukung program bimbingan teknologi, bootcamp, dan sertifikasi kompetensi industri.',
                    'content' => "PT. Teknologi Multi Sistem (TMS) resmi memperkenalkan MIT-LMS, sebuah platform Learning Management System yang dirancang khusus untuk kebutuhan bimbingan teknologi dan pelatihan intensif.\n\nMelalui MIT-LMS, peserta pelatihan dapat mengakses materi terstruktur per topik, mengunggah tugas proyek secara langsung, serta memantau progres belajar mereka secara real-time.\n\n\"Kami ingin menjembatani kesenjangan antara teori di bangku pendidikan dengan standar kerja nyata di industri perangkat lunak,\" ujar tim pengembang PT. TMS.",
                    'category' => 'Berita TMS',
                    'author' => 'Redaksi TMS',
                    'published_at' => '2026-12-15',
                    'read_time' => '3 menit',
                    'is_featured' => true,
                    'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=80',
                ],
                [
                    'id' => 2,
                    'slug' => 'integrasi-simak-tms-tingkatkan-transparansi-monitoring-pkl-smk-dan-kampus-mitra',
                    'title' => 'Integrasi SIMAK-TMS Tingkatkan Transparansi Monitoring PKL SMK dan Kampus Mitra',
                    'excerpt' => 'Sistem informasi manajemen magang dan portofolio karya siswa kini dilengkapi arsip proyek digital dan verifikasi e-sertifikat berbasis QR.',
                    'content' => "SIMAK-TMS terus mengalami pembaruan signifikan untuk memudahkan mentor industri dan sekolah mitra dalam memantau aktivitas harian peserta Praktik Kerja Lapangan (PKL).\n\nFitur terbaru mencakup arsip portofolio proyek digital yang terkurasi, validasi jurnal harian oleh mentor, serta penerbitan e-sertifikat kelulusan yang dapat diverifikasi keasliannya secara publik.",
                    'category' => 'Karya & Inovasi',
                    'author' => 'Tim Engineering TMS',
                    'published_at' => '2026-12-12',
                    'read_time' => '4 menit',
                    'is_featured' => true,
                    'image' => 'https://images.unsplash.com/photo-1551434678-e076c223a692?auto=format&fit=crop&w=1000&q=80',
                ],
                [
                    'id' => 3,
                    'slug' => 'workshop-penerapan-ai-dan-otomasi-workflow-untuk-pengembangan-aplikasi-web',
                    'title' => 'Workshop Penerapan AI dan Otomasi Workflow untuk Pengembangan Aplikasi Web',
                    'excerpt' => 'Puluhan peserta magang dan instruktur mengikuti sesi pendalaman arsitektur web modern dan pemanfaatan AI secara produktif.',
                    'content' => "Dalam rangkaian kegiatan internal PT. Teknologi Multi Sistem, digelar workshop intensif mengenai pemanfaatan kecerdasan buatan (AI) untuk mempercepat siklus pengembangan aplikasi web.\n\nPeserta diajak mempraktikkan perancangan database, pembuatan API, hingga pengujian antarmuka responsif dengan tetap menjaga kualitas kode dan keamanan sistem.",
                    'category' => 'Teknologi & AI',
                    'author' => 'Divisi Riset & AI',
                    'published_at' => '2026-12-08',
                    'read_time' => '5 menit',
                    'is_featured' => false,
                    'image' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1000&q=80',
                ],
                [
                    'id' => 4,
                    'slug' => 'kunjungan-industri-dan-penjajakan-kurikulum-vokasi-bersama-smkn-1-ciamis',
                    'title' => 'Kunjungan Industri dan Penjajakan Kurikulum Vokasi Bersama SMKN 1 Ciamis',
                    'excerpt' => 'Kolaborasi strategis antara dunia usaha dan dunia industri (DUDI) dengan sekolah kejuruan untuk menyelaraskan kompetensi lulusan.',
                    'content' => "PT. Teknologi Multi Sistem menyambut baik kunjungan tim pengajar dari SMKN 1 Ciamis dalam rangka sinkronisasi kurikulum rekayasa perangkat lunak.\n\nPertemuan ini membahas standar proyek nyata yang dikerjakan siswa selama masa PKL serta mekanisme evaluasi berbasis portofolio.",
                    'category' => 'Event & Bimtek',
                    'author' => 'Humas PT. TMS',
                    'published_at' => '2026-12-03',
                    'read_time' => '3 menit',
                    'is_featured' => false,
                    'image' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=1000&q=80',
                ],
            ];
            file_put_contents($this->postsFile, json_encode($seedPosts, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        }

        if (!file_exists($this->galleryFile)) {
            $seedGallery = [
                [
                    'id' => 1,
                    'title' => 'Sesi Kolaborasi Tim Engineering PT. TMS',
                    'category' => 'Tim & Kolaborasi',
                    'date' => '2026-12-14',
                    'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1000&q=80',
                ],
                [
                    'id' => 2,
                    'title' => 'Pelatihan & Bimtek Pengembangan Web Modern',
                    'category' => 'Bimtek & Pelatihan',
                    'date' => '2026-12-10',
                    'image' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1000&q=80',
                ],
                [
                    'id' => 3,
                    'title' => 'Diskusi Arsitektur Sistem & Review Kode',
                    'category' => 'Kegiatan Kantor',
                    'date' => '2026-12-06',
                    'image' => 'https://images.unsplash.com/photo-1551434678-e076c223a692?auto=format&fit=crop&w=1000&q=80',
                ],
                [
                    'id' => 4,
                    'title' => 'Kunjungan Mitra Pendidikan Vokasi',
                    'category' => 'Kegiatan Kantor',
                    'date' => '2026-12-02',
                    'image' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=1000&q=80',
                ],
            ];
            file_put_contents($this->galleryFile, json_encode($seedGallery, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        }

        if (!file_exists($this->portalsFile)) {
            $seedPortals = [
                ['id' => 1, 'name' => 'Instagram', 'subtitle' => '@tms.official.2005', 'icon' => 'instagram', 'url' => 'https://www.instagram.com/tms.official.2005', 'color' => 'rose'],
                ['id' => 2, 'name' => 'SIMAK PKL', 'subtitle' => 'Sistem Monitoring Magang', 'icon' => 'clipboard-check', 'url' => 'http://127.0.0.1:8000', 'color' => 'blue'],
                ['id' => 3, 'name' => 'Web TMS', 'subtitle' => 'tms.web.id', 'icon' => 'globe', 'url' => 'https://tms.web.id/', 'color' => 'emerald'],
                ['id' => 4, 'name' => 'LMS TMS', 'subtitle' => 'Platform Bimtek & Bootcamp', 'icon' => 'graduation-cap', 'url' => 'http://127.0.0.1:8001', 'color' => 'amber'],
            ];
            file_put_contents($this->portalsFile, json_encode($seedPortals, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        }

        if (!file_exists($this->aboutFile)) {
            $seedAbout = [
                'header_title' => 'Tentang TMS',
                'header_image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1400&q=80',
                'description' => 'PT. Teknologi Multi Sistem (TMS) adalah perusahaan teknologi informasi yang berfokus pada pengembangan perangkat lunak, sistem informasi terpadu, serta bimbingan teknologi dan kemitraan pendidikan vokasi di Indonesia.',
                'programs' => [
                    ['id' => 1, 'title' => 'SIMAK-TMS (PKL)', 'subtitle' => 'Program Praktik Kerja Lapangan terstruktur dengan monitoring jurnal harian, portofolio karya, dan e-sertifikat QR.', 'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=500&q=80'],
                    ['id' => 2, 'title' => 'MIT-LMS (Bimtek)', 'subtitle' => 'Platform bimbingan teknologi dan bootcamp intensif untuk akselerasi kompetensi talenta digital.', 'image' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=500&q=80'],
                    ['id' => 3, 'title' => 'Kemitraan Vokasi', 'subtitle' => 'Kolaborasi strategis bersama SMK dan perguruan tinggi dalam penyelarasan kurikulum industri.', 'image' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=500&q=80'],
                ],
            ];
            file_put_contents($this->aboutFile, json_encode($seedAbout, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        }
    }

    private function getPosts(): array
    {
        $posts = json_decode(file_get_contents($this->postsFile), true) ?: [];
        usort($posts, fn ($a, $b) => strcmp($b['published_at'], $a['published_at']));
        return $posts;
    }

    private function getGallery(): array
    {
        $items = json_decode(file_get_contents($this->galleryFile), true) ?: [];
        usort($items, fn ($a, $b) => strcmp($b['date'], $a['date']));
        return $items;
    }

    private function getPortals(): array
    {
        return json_decode(file_get_contents($this->portalsFile), true) ?: [];
    }

    private function getAbout(): array
    {
        return json_decode(file_get_contents($this->aboutFile), true) ?: [];
    }

    public function home()
    {
        $posts = $this->getPosts();
        $featured = array_values(array_filter($posts, fn ($p) => !empty($p['is_featured'])));
        if (empty($featured) && !empty($posts)) {
            $featured = [$posts[0]];
        }
        $latest = array_slice($posts, 0, 6);
        $gallery = array_slice($this->getGallery(), 0, 4);
        $portals = $this->getPortals();

        return view('media.home', compact('featured', 'latest', 'gallery', 'portals'));
    }

    public function news(Request $request)
    {
        $posts = $this->getPosts();
        $category = $request->query('kategori');
        $search = trim((string) $request->query('q'));

        if ($category && $category !== 'Semua') {
            $posts = array_values(array_filter($posts, fn ($p) => $p['category'] === $category));
        }
        if ($search !== '') {
            $posts = array_values(array_filter($posts, function ($p) use ($search) {
                return stripos($p['title'], $search) !== false || stripos($p['excerpt'], $search) !== false;
            }));
        }

        $categories = ['Semua', 'Berita TMS', 'Teknologi & AI', 'Event & Bimtek', 'Karya & Inovasi'];
        return view('media.news', compact('posts', 'categories', 'category', 'search'));
    }

    public function show(string $slug)
    {
        $posts = $this->getPosts();
        $post = collect($posts)->firstWhere('slug', $slug);
        if (!$post) {
            abort(404);
        }
        $related = array_values(array_filter($posts, fn ($p) => $p['slug'] !== $slug));
        $related = array_slice($related, 0, 3);

        return view('media.show', compact('post', 'related'));
    }

    public function gallery(Request $request)
    {
        $items = $this->getGallery();
        $category = $request->query('kategori');
        if ($category && $category !== 'Semua') {
            $items = array_values(array_filter($items, fn ($g) => $g['category'] === $category));
        }
        $categories = ['Semua', 'Kegiatan Kantor', 'Bimtek & Pelatihan', 'Tim & Kolaborasi'];
        return view('media.gallery', compact('items', 'categories', 'category'));
    }

    public function about()
    {
        $about = $this->getAbout();
        return view('media.about', compact('about'));
    }

    private function ensureAdmin(): void
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Akses khusus Admin Media TMS.');
        }
    }

    public function admin()
    {
        $this->ensureAdmin();
        $posts = $this->getPosts();
        $gallery = $this->getGallery();
        $portals = $this->getPortals();
        $about = $this->getAbout();
        $bannerFile = storage_path('app/media_sidebar_banner.json');
        $sidebarBanner = file_exists($bannerFile) ? (json_decode(file_get_contents($bannerFile), true) ?: []) : [];
        $users = User::orderBy('role')->orderBy('name')->paginate(10);
        return view('media.admin', compact('posts', 'gallery', 'portals', 'about', 'sidebarBanner', 'users'));
    }

    public function storeUser(Request $request)
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:admin,user',
            'password' => 'required|string|min:4',
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
        ]);

        return back()->with('success', 'User baru berhasil ditambahkan.');
    }

    public function destroyUser(int $id)
    {
        $this->ensureAdmin();
        if (Auth::id() === $id) {
            return back()->withErrors(['user' => 'Tidak dapat menghapus akun sendiri.']);
        }
        User::findOrFail($id)->delete();
        return back()->with('success', 'User berhasil dihapus.');
    }

    public function storePortal(Request $request)
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'name' => 'required|string|max:80',
            'subtitle' => 'required|string|max:120',
            'icon' => 'required|string|max:50',
            'url' => 'required|string|max:300',
            'color' => 'required|in:red,rose,blue,emerald,amber,slate',
        ]);

        $portals = $this->getPortals();
        $nextId = empty($portals) ? 1 : (max(array_column($portals, 'id')) + 1);
        $portals[] = array_merge(['id' => $nextId], $data);
        file_put_contents($this->portalsFile, json_encode($portals, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return back()->with('success', 'Portal TMS berhasil ditambahkan.');
    }

    public function updatePortal(Request $request, int $id)
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'name' => 'required|string|max:80',
            'subtitle' => 'required|string|max:120',
            'icon' => 'required|string|max:50',
            'url' => 'required|string|max:300',
            'color' => 'required|in:red,rose,blue,emerald,amber,slate',
        ]);

        $portals = $this->getPortals();
        foreach ($portals as &$pt) {
            if ((int) $pt['id'] === $id) {
                $pt = array_merge(['id' => $id], $data);
                break;
            }
        }
        file_put_contents($this->portalsFile, json_encode($portals, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return back()->with('success', 'Portal TMS berhasil diperbarui.');
    }

    public function destroyPortal(int $id)
    {
        $this->ensureAdmin();
        $portals = array_values(array_filter($this->getPortals(), fn ($pt) => (int) $pt['id'] !== $id));
        file_put_contents($this->portalsFile, json_encode($portals, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        return back()->with('success', 'Portal TMS berhasil dihapus.');
    }

    public function updateAbout(Request $request)
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'header_title' => 'required|string|max:120',
            'header_image' => 'nullable|string|max:500',
            'description' => 'required|string|max:1500',
        ]);

        $about = $this->getAbout();
        $about['header_title'] = $data['header_title'];
        $about['description'] = $data['description'];
        if (!empty($data['header_image'])) {
            $about['header_image'] = $data['header_image'];
        }
        file_put_contents($this->aboutFile, json_encode($about, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return back()->with('success', 'Header & deskripsi Tentang TMS berhasil diperbarui.');
    }

    public function storePrograms(Request $request)
    {
        $this->ensureAdmin();
        $titles = $request->input('titles', []);
        $subtitles = $request->input('subtitles', []);
        $croppedImages = $request->input('cropped_images', []);

        $about = $this->getAbout();
        $programs = $about['programs'] ?? [];
        $nextId = empty($programs) ? 1 : (max(array_column($programs, 'id')) + 1);

        $dir = public_path('uploads/programs');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $added = 0;
        foreach ($titles as $idx => $title) {
            $title = trim((string) $title);
            $subtitle = trim((string) ($subtitles[$idx] ?? ''));
            if ($title === '') {
                continue;
            }

            $imgUrl = 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=500&q=80';
            $b64 = $croppedImages[$idx] ?? '';
            if (!empty($b64) && str_starts_with($b64, 'data:image/')) {
                $parts = explode(',', $b64, 2);
                $decoded = base64_decode($parts[1] ?? '');
                if ($decoded !== false) {
                    $filename = 'prog_' . time() . '_' . $nextId . '.jpg';
                    file_put_contents($dir . DIRECTORY_SEPARATOR . $filename, $decoded);
                    $imgUrl = asset('uploads/programs/' . $filename);
                }
            }

            $programs[] = [
                'id' => $nextId++,
                'title' => $title,
                'subtitle' => $subtitle,
                'image' => $imgUrl,
            ];
            $added++;
        }

        $about['programs'] = $programs;
        file_put_contents($this->aboutFile, json_encode($about, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return back()->with('success', $added . ' program baru berhasil ditambahkan ke Tentang TMS.');
    }

    public function destroyProgram(int $id)
    {
        $this->ensureAdmin();
        $about = $this->getAbout();
        $about['programs'] = array_values(array_filter($about['programs'] ?? [], fn ($p) => (int) $p['id'] !== $id));
        file_put_contents($this->aboutFile, json_encode($about, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return back()->with('success', 'Program berhasil dihapus.');
    }

    public function storeBanner(Request $request)
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'title' => 'nullable|string|max:80',
            'subtitle' => 'nullable|string|max:120',
            'cropped_image' => 'nullable|string',
        ]);

        $bannerFile = storage_path('app/media_sidebar_banner.json');
        $banner = file_exists($bannerFile) ? (json_decode(file_get_contents($bannerFile), true) ?: []) : [];
        $existingImage = $banner['image'] ?? null;

        if (!empty($data['cropped_image']) && str_starts_with($data['cropped_image'], 'data:image/')) {
            $dir = public_path('uploads/sidebar-banners');
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $parts = explode(',', $data['cropped_image'], 2);
            $decoded = base64_decode($parts[1] ?? '');
            if ($decoded !== false) {
                $filename = 'media_admin_' . time() . '.jpg';
                file_put_contents($dir . DIRECTORY_SEPARATOR . $filename, $decoded);
                $existingImage = 'uploads/sidebar-banners/' . $filename;
            }
        }

        file_put_contents($bannerFile, json_encode([
            'image' => $existingImage,
            'title' => $data['title'] ?? '',
            'subtitle' => $data['subtitle'] ?? '',
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return back()->with('success', 'Banner sidebar berhasil disimpan.');
    }

    public function destroyBanner()
    {
        $this->ensureAdmin();
        $bannerFile = storage_path('app/media_sidebar_banner.json');
        if (file_exists($bannerFile)) @unlink($bannerFile);
        return back()->with('success', 'Banner sidebar berhasil dihapus (kembali ke default).');
    }

    public function storePost(Request $request)
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'title' => 'required|string|max:200',
            'category' => 'required|string|max:60',
            'author' => 'required|string|max:80',
            'excerpt' => 'required|string|max:300',
            'content' => 'required|string',
            'image' => 'nullable|string|max:500',
            'is_featured' => 'nullable|boolean',
        ]);

        $posts = $this->getPosts();
        $nextId = empty($posts) ? 1 : (max(array_column($posts, 'id')) + 1);
        $posts[] = [
            'id' => $nextId,
            'slug' => Str::slug($data['title']) . '-' . $nextId,
            'title' => $data['title'],
            'excerpt' => $data['excerpt'],
            'content' => $data['content'],
            'category' => $data['category'],
            'author' => $data['author'],
            'published_at' => date('Y-m-d'),
            'read_time' => max(1, (int) ceil(str_word_count($data['content']) / 180)) . ' menit',
            'is_featured' => $request->boolean('is_featured'),
            'image' => $data['image'] ?: 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1000&q=80',
        ];
        file_put_contents($this->postsFile, json_encode($posts, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return back()->with('success', 'Artikel berhasil dipublikasikan.');
    }

    public function updatePost(Request $request, int $id)
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'title' => 'required|string|max:200',
            'category' => 'required|string|max:60',
            'author' => 'required|string|max:80',
            'excerpt' => 'required|string|max:300',
            'content' => 'required|string',
            'image' => 'nullable|string|max:500',
            'is_featured' => 'nullable|boolean',
        ]);

        $posts = $this->getPosts();
        foreach ($posts as &$p) {
            if ((int) $p['id'] === $id) {
                $p['title'] = $data['title'];
                $p['category'] = $data['category'];
                $p['author'] = $data['author'];
                $p['excerpt'] = $data['excerpt'];
                $p['content'] = $data['content'];
                $p['read_time'] = max(1, (int) ceil(str_word_count($data['content']) / 180)) . ' menit';
                $p['is_featured'] = $request->boolean('is_featured');
                if (!empty($data['image'])) {
                    $p['image'] = $data['image'];
                }
                break;
            }
        }
        file_put_contents($this->postsFile, json_encode($posts, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return back()->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroyPost(int $id)
    {
        $this->ensureAdmin();
        $posts = array_values(array_filter($this->getPosts(), fn ($p) => (int) $p['id'] !== $id));
        file_put_contents($this->postsFile, json_encode($posts, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        return back()->with('success', 'Artikel berhasil dihapus.');
    }

    public function storeGallery(Request $request)
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'title' => 'required|string|max:150',
            'category' => 'required|string|max:60',
            'image' => 'nullable|string|max:2000',
            'photos.*' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:5120',
        ]);

        $images = [];
        if ($request->hasFile('photos')) {
            $dir = public_path('uploads/gallery');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            foreach ($request->file('photos') as $idx => $file) {
                $safeExt = $file->extension() ?: 'jpg';
                $filename = 'gal_' . time() . '_' . $idx . '.' . $safeExt;
                $file->move($dir, $filename);
                $images[] = asset('uploads/gallery/' . $filename);
            }
        }

        if (!empty($data['image'])) {
            foreach (preg_split('/\r\n|\r|\n/', $data['image']) as $line) {
                $url = trim($line);
                if ($url !== '') {
                    $images[] = $url;
                }
            }
        }

        if (empty($images)) {
            return back()->withErrors(['image' => 'Minimal unggah 1 foto atau masukkan 1 URL foto.']);
        }

        $items = $this->getGallery();
        $nextId = empty($items) ? 1 : (max(array_column($items, 'id')) + 1);
        $items[] = [
            'id' => $nextId,
            'title' => $data['title'],
            'category' => $data['category'],
            'date' => date('Y-m-d'),
            'image' => $images[0],
            'images' => $images,
        ];
        file_put_contents($this->galleryFile, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return back()->with('success', 'Postingan galeri (' . count($images) . ' foto) berhasil ditambahkan.');
    }

    public function destroyGallery(int $id)
    {
        $this->ensureAdmin();
        $items = array_values(array_filter($this->getGallery(), fn ($g) => (int) $g['id'] !== $id));
        file_put_contents($this->galleryFile, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        return back()->with('success', 'Foto galeri berhasil dihapus.');
    }
}
