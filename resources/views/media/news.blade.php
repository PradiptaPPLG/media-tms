@extends('layouts.media')

@section('title', 'Berita & Artikel')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-slate-200 pb-6">
        <div>
            <span class="text-xs font-extrabold uppercase tracking-wider text-red-600">Arsip Publikasi</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Berita & Artikel TMS</h1>
        </div>
        <form action="{{ route('media.news') }}" method="GET" class="flex items-center gap-2 w-full md:w-80">
            @if($category)
                <input type="hidden" name="kategori" value="{{ $category }}">
            @endif
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari berita atau topik..."
                   class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs focus:outline-none focus:border-red-500">
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold shrink-0 cursor-pointer">Cari</button>
        </form>
    </div>

    <!-- Category Filter -->
    <div class="flex flex-wrap items-center gap-2">
        @foreach($categories as $cat)
            @php $active = ($category ?: 'Semua') === $cat; @endphp
            <a href="{{ route('media.news', ['kategori' => $cat === 'Semua' ? null : $cat, 'q' => $search ?: null]) }}"
               class="px-3.5 py-1.5 rounded-full text-xs font-bold transition {{ $active ? 'bg-red-600 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100' }}">
                {{ $cat }}
            </a>
        @endforeach
    </div>

    <!-- Posts Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($posts as $post)
            <a href="{{ route('media.show', $post['slug']) }}" class="media-card group rounded-2xl bg-white border border-slate-200 overflow-hidden flex flex-col hover:shadow-md transition">
                <div class="aspect-video overflow-hidden bg-slate-100">
                    <img src="{{ $post['image'] }}" alt="{{ $post['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between space-y-3">
                    <div>
                        <div class="flex items-center justify-between text-[11px] mb-2">
                            <span class="font-bold text-red-600 uppercase">{{ $post['category'] }}</span>
                            <span class="text-slate-400">{{ $post['read_time'] }}</span>
                        </div>
                        <h3 class="text-base font-extrabold text-slate-900 leading-snug group-hover:text-red-600 transition-colors line-clamp-2">
                            {{ $post['title'] }}
                        </h3>
                        <p class="text-xs text-slate-600 mt-2 line-clamp-2 leading-relaxed">
                            {{ $post['excerpt'] }}
                        </p>
                    </div>
                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                        <span class="font-semibold text-slate-600">{{ $post['author'] }}</span>
                        <span>{{ \Carbon\Carbon::parse($post['published_at'])->translatedFormat('d M Y') }}</span>
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-full media-card p-12 rounded-2xl bg-white border border-slate-200 text-center text-sm text-slate-500">
                Tidak ada artikel yang sesuai dengan pencarian Anda.
            </div>
        @endforelse
    </div>
</div>
@endsection
