@extends('layouts.app')

@section('title', $post->title . ' - MTs Ma\'arif NU 01 Sidareja')

@section('content')
<div class="bg-slate-100 py-6 border-b border-slate-200">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 text-xs text-slate-500">
            <a href="{{ route('home') }}" class="hover:text-emerald-700">Beranda</a>
            <span>/</span>
            <a href="{{ route('posts.index') }}" class="hover:text-emerald-700">Berita</a>
            <span>/</span>
            <span class="text-slate-800 truncate font-medium">{{ $post->title }}</span>
        </div>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <article class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/80 shadow-sm space-y-6">
        
        <div class="space-y-3">
            <div class="flex items-center gap-3 text-xs">
                <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 font-semibold">
                    {{ $post->category->name ?? 'Warta Madrasah' }}
                </span>
                <span class="text-slate-400">•</span>
                <span class="text-slate-500">
                    <i class="fa-regular fa-calendar mr-1"></i>
                    {{ $post->published_at ? $post->published_at->format('d F Y') : $post->created_at->format('d F Y') }}
                </span>
                <span class="text-slate-400">•</span>
                <span class="text-slate-500">
                    <i class="fa-regular fa-eye mr-1"></i>
                    {{ $post->views_count }} views
                </span>
            </div>
            
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 leading-tight">
                {{ $post->title }}
            </h1>
        </div>

        @if($post->featured_image)
            <div class="rounded-2xl overflow-hidden max-h-96 w-full">
                <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
            </div>
        @endif

        @if($post->type === 'agenda' && $post->event_date)
            <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs sm:text-sm space-y-1">
                <p><strong><i class="fa-solid fa-calendar-day mr-1.5 text-amber-600"></i> Tanggal Agenda:</strong> {{ $post->event_date->format('d F Y') }}</p>
                @if($post->event_location)
                    <p><strong><i class="fa-solid fa-location-dot mr-1.5 text-amber-600"></i> Lokasi:</strong> {{ $post->event_location }}</p>
                @endif
            </div>
        @endif

        <div class="prose prose-emerald max-w-none text-slate-700 text-sm sm:text-base leading-relaxed space-y-4 pt-4 border-t border-slate-100">
            {!! $post->content !!}
        </div>

        <!-- Social Share -->
        <div class="pt-6 border-t border-slate-100 flex items-center justify-between flex-wrap gap-4">
            <span class="text-xs font-semibold text-slate-500">Bagikan Informasi Ini:</span>
            <div class="flex items-center gap-2">
                <a href="https://api.whatsapp.com/send?text={{ urlencode($post->title . ' ' . url()->current()) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 transition">
                    <i class="fa-brands fa-whatsapp mr-1"></i> WhatsApp
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700 transition">
                    <i class="fa-brands fa-facebook mr-1"></i> Facebook
                </a>
            </div>
        </div>
    </article>

    <!-- Berita Terkait -->
    @if($relatedPosts->count() > 0)
        <div class="space-y-4">
            <h3 class="font-bold text-slate-900 text-lg">Informasi Terkait Lainnya</h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach($relatedPosts as $rel)
                    <a href="{{ route('posts.show', $rel->slug) }}" class="p-4 rounded-2xl bg-white border border-slate-200 hover:border-emerald-600 transition space-y-1.5 block">
                        <span class="text-[10px] text-slate-400">{{ $rel->created_at->format('d M Y') }}</span>
                        <h4 class="font-bold text-slate-900 text-xs line-clamp-2 hover:text-emerald-700">{{ $rel->title }}</h4>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
