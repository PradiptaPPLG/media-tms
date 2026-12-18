@extends('layouts.media')

@section('title', $post['title'])

@section('content')
<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="space-y-4">
        <a href="{{ route('media.news') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-red-600 transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Berita & Artikel</span>
        </a>

        <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
            <span class="px-2.5 py-0.5 rounded bg-red-600 text-white uppercase">{{ $post['category'] }}</span>
            <span class="text-slate-500">{{ \Carbon\Carbon::parse($post['published_at'])->translatedFormat('d F Y') }}</span>
            <span class="text-slate-400">• {{ $post['read_time'] }} baca</span>
        </div>

        <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 leading-tight">
            {{ $post['title'] }}
        </h1>

        <div class="flex items-center justify-between pt-2 border-t border-slate-200">
            <div class="text-xs text-slate-600">
                Ditulis oleh <span class="font-bold text-slate-900">{{ $post['author'] }}</span>
            </div>
            <button type="button" onclick="navigator.clipboard.writeText(window.location.href); this.textContent='Link Disalin!';"
                    class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition cursor-pointer">
                Salin Link
            </button>
        </div>
    </div>

    <div class="rounded-2xl overflow-hidden border border-slate-200 bg-slate-100 aspect-video">
        <img src="{{ $post['image'] }}" alt="{{ $post['title'] }}" class="w-full h-full object-cover">
    </div>

    <div class="media-card p-6 sm:p-8 rounded-2xl bg-white border border-slate-200 space-y-4 text-sm sm:text-base text-slate-700 leading-relaxed">
        @foreach(explode("\n\n", $post['content']) as $paragraph)
            <p>{{ $paragraph }}</p>
        @endforeach
    </div>

    @if(!empty($related))
        <section class="pt-6 border-t border-slate-200 space-y-4">
            <h2 class="text-base font-extrabold text-slate-900">Artikel Terkait</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach($related as $rel)
                    <a href="{{ route('media.show', $rel['slug']) }}" class="media-card group rounded-xl bg-white border border-slate-200 overflow-hidden hover:border-red-300 transition">
                        <img src="{{ $rel['image'] }}" alt="{{ $rel['title'] }}" class="w-full h-32 object-cover">
                        <div class="p-3.5">
                            <div class="text-[10px] font-bold text-red-600 uppercase">{{ $rel['category'] }}</div>
                            <h3 class="text-xs font-bold text-slate-900 mt-1 line-clamp-2 group-hover:text-red-600">{{ $rel['title'] }}</h3>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</article>
@endsection
