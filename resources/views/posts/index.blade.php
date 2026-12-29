@extends('layouts.app')

@section('title', 'Warta & Publikasi - MTs Ma\'arif NU 01 Sidareja')

@section('content')
<div class="bg-gradient-to-r from-emerald-950 via-emerald-900 to-teal-950 text-white py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-2">
        <span class="text-xs font-bold text-amber-400 uppercase tracking-wider">Kanal Informasi</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-white">Warta & Publikasi Madrasah</h1>
        <p class="text-sm text-emerald-200/80 max-w-xl mx-auto">Kabar terkini seputar aktivitas madrasah, prestasi, pengumuman, dan agenda kegiatan.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        
        <!-- Post Listing Left -->
        <div class="lg:col-span-8 space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($posts as $post)
                    <article class="bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-sm hover:shadow-md transition flex flex-col">
                        <div class="h-44 bg-gradient-to-br from-emerald-800 to-teal-700 relative overflow-hidden flex items-center justify-center text-white/40">
                            @if($post->featured_image)
                                <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                            @else
                                <i class="fa-regular fa-image text-3xl"></i>
                            @endif
                            <span class="absolute top-3 right-3 px-2 py-0.5 rounded bg-emerald-900/80 text-white text-[10px] font-semibold">
                                {{ $post->category->name ?? 'Warta' }}
                            </span>
                        </div>
                        <div class="p-5 flex-grow flex flex-col justify-between space-y-3">
                            <div class="space-y-1.5">
                                <div class="text-[11px] text-slate-400 flex items-center gap-2">
                                    <i class="fa-regular fa-calendar"></i>
                                    <span>{{ $post->published_at ? $post->published_at->format('d M Y') : $post->created_at->format('d M Y') }}</span>
                                </div>
                                <h3 class="font-bold text-slate-900 text-sm leading-snug line-clamp-2 hover:text-emerald-700">
                                    <a href="{{ route('posts.show', $post->slug) }}">{{ $post->title }}</a>
                                </h3>
                                <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                                    {{ $post->excerpt ?? Str::limit(strip_tags($post->content), 100) }}
                                </p>
                            </div>
                            <div class="pt-2 border-t border-slate-100 flex items-center justify-between">
                                <a href="{{ route('posts.show', $post->slug) }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-800">
                                    Baca &rarr;
                                </a>
                                <span class="text-[11px] text-slate-400"><i class="fa-regular fa-eye mr-1"></i>{{ $post->views_count }}</span>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-2 text-center py-12 bg-white rounded-2xl border border-dashed border-slate-300">
                        <p class="text-slate-500 text-sm">Tidak ditemukan artikel pada kategori ini.</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="pt-4">
                {{ $posts->links() }}
            </div>
        </div>

        <!-- Sidebar Right -->
        <div class="lg:col-span-4 space-y-6">
            <!-- Search Box -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                <h4 class="font-bold text-slate-900 text-sm mb-3">Cari Berita</h4>
                <form action="{{ route('posts.index') }}" method="GET" class="flex gap-2">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Ketik kata kunci..." class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300 focus:outline-none focus:border-emerald-600">
                    <button type="submit" class="px-4 py-2 bg-emerald-700 text-white text-xs font-semibold rounded-xl hover:bg-emerald-800 transition">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </form>
            </div>

            <!-- Categories -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm space-y-3">
                <h4 class="font-bold text-slate-900 text-sm border-l-4 border-emerald-600 pl-2">Kategori</h4>
                <ul class="space-y-1.5 text-xs">
                    <li>
                        <a href="{{ route('posts.index') }}" class="flex justify-between items-center py-1.5 px-2 rounded-lg hover:bg-emerald-50 text-slate-700">
                            <span>Semua Kategori</span>
                        </a>
                    </li>
                    @foreach($categories as $cat)
                        <li>
                            <a href="{{ route('posts.index', ['category' => $cat->slug]) }}" class="flex justify-between items-center py-1.5 px-2 rounded-lg hover:bg-emerald-50 text-slate-700 {{ request('category') === $cat->slug ? 'bg-emerald-50 text-emerald-800 font-bold' : '' }}">
                                <span>{{ $cat->name }}</span>
                                <span class="bg-slate-100 text-slate-600 px-2 py-0.5 rounded-full text-[10px]">{{ $cat->posts_count }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

    </div>
</div>
@endsection
