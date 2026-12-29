@extends('layouts.app')

@section('title', 'Galeri Kegiatan & Dokumentasi - MTs Ma\'arif NU 01 Sidareja')

@section('content')
<div class="bg-gradient-to-r from-emerald-950 via-emerald-900 to-teal-950 text-white py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-2">
        <span class="text-xs font-bold text-amber-400 uppercase tracking-wider">Dokumentasi</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-white">Galeri Kegiatan Madrasah</h1>
        <p class="text-sm text-emerald-200/80 max-w-xl mx-auto">Dokumentasi momen-momen istimewa pembelajaran, perlombaan, dan aktivitas santri MTs Ma'arif NU 01 Sidareja.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($galleries as $gal)
            <a href="{{ route('gallery.show', $gal->slug) }}" class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition group flex flex-col justify-between">
                <div class="h-48 bg-gradient-to-br from-emerald-800 to-teal-700 relative overflow-hidden flex items-center justify-center text-white/40">
                    @if($gal->cover_image)
                        <img src="{{ asset('storage/' . $gal->cover_image) }}" alt="{{ $gal->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    @else
                        <i class="fa-regular fa-images text-5xl"></i>
                    @endif
                    <span class="absolute bottom-3 right-3 px-2.5 py-1 rounded-md bg-slate-900/80 text-white text-[11px] font-semibold backdrop-blur-sm">
                        <i class="fa-solid fa-camera mr-1"></i> {{ $gal->items_count }} Foto
                    </span>
                </div>
                <div class="p-6 space-y-2">
                    <span class="text-[11px] text-slate-400 font-medium">
                        <i class="fa-regular fa-calendar mr-1"></i>
                        {{ $gal->event_date ? $gal->event_date->format('d F Y') : $gal->created_at->format('d F Y') }}
                    </span>
                    <h3 class="font-bold text-slate-900 text-base leading-snug group-hover:text-emerald-700 transition">
                        {{ $gal->title }}
                    </h3>
                    @if($gal->description)
                        <p class="text-xs text-slate-500 line-clamp-2">{{ $gal->description }}</p>
                    @endif
                </div>
            </a>
        @empty
            <div class="col-span-3 text-center py-12 bg-white rounded-2xl border border-dashed border-slate-300">
                <p class="text-slate-500 text-sm">Belum ada album foto galeri yang dipublikasikan.</p>
            </div>
        @endforelse
    </div>

    <div class="pt-8">
        {{ $galleries->links() }}
    </div>
</div>
@endsection
