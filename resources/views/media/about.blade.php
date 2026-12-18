@extends('layouts.media')

@section('title', $about['header_title'] ?? 'Tentang TMS')

@section('content')
<!-- Full-Width Header Banner (ITB Tentang Style) -->
<section class="relative w-full h-[260px] sm:h-[340px] lg:h-[400px] overflow-hidden bg-slate-900 flex items-center justify-center">
    <img src="{{ $about['header_image'] ?? '' }}" alt="{{ $about['header_title'] ?? 'Tentang TMS' }}" class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 bg-black/45"></div>
    <h1 class="relative z-10 text-3xl sm:text-5xl font-extrabold text-white tracking-tight text-center px-4 drop-shadow-md">
        {{ $about['header_title'] ?? 'Tentang TMS' }}
    </h1>
</section>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-14">
    <!-- Deskripsi Tentang TMS -->
    <section class="max-w-4xl mx-auto text-center">
        <p class="text-sm sm:text-base text-slate-700 leading-relaxed font-medium">
            {{ $about['description'] ?? '' }}
        </p>
    </section>

    <!-- Section Program (ITB Kunjungan Card Style) -->
    @if(!empty($about['programs']))
    <section class="space-y-6">
        <div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Program</h2>
            <div class="w-10 h-1 bg-red-600 rounded-full mt-2"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($about['programs'] as $prog)
                <div class="rounded-2xl bg-slate-900 text-white p-6 sm:p-7 flex flex-col items-center text-center space-y-4 shadow-lg border-t-4 border-red-600">
                    <div class="w-24 h-24 rounded-full overflow-hidden border-4 border-white/25 bg-white shrink-0 shadow-md">
                        <img src="{{ $prog['image'] }}" alt="{{ $prog['title'] }}" class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-base sm:text-lg font-extrabold text-white">{{ $prog['title'] }}</h3>
                    <p class="text-xs text-slate-300 leading-relaxed flex-1">
                        {{ $prog['subtitle'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </section>
    @endif
</div>
@endsection
