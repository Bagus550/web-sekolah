@extends('layouts.app')

@section('title', $gallery->title . ' - Galeri MTs Ma\'arif NU 01 Sidareja')

@section('content')
<div class="bg-slate-100 py-6 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 text-xs text-slate-500">
            <a href="{{ route('home') }}" class="hover:text-emerald-700">Beranda</a>
            <span>/</span>
            <a href="{{ route('gallery.index') }}" class="hover:text-emerald-700">Galeri</a>
            <span>/</span>
            <span class="text-slate-800 truncate font-medium">{{ $gallery->title }}</span>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <div class="space-y-2">
        <span class="text-xs text-emerald-700 font-bold uppercase tracking-wider">Album Dokumentasi</span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $gallery->title }}</h1>
        @if($gallery->event_date)
            <p class="text-xs text-slate-500"><i class="fa-regular fa-calendar mr-1"></i> Tanggal Kegiatan: {{ $gallery->event_date->format('d F Y') }}</p>
        @endif
        @if($gallery->description)
            <p class="text-sm text-slate-600 max-w-3xl pt-2 leading-relaxed">{{ $gallery->description }}</p>
        @endif
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($gallery->items as $item)
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition">
                <div class="h-48 overflow-hidden bg-slate-100 flex items-center justify-center">
                    <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->caption ?? $gallery->title }}" class="w-full h-full object-cover hover:scale-105 transition duration-300">
                </div>
                @if($item->caption)
                    <div class="p-3 text-xs text-slate-600 border-t border-slate-100">
                        {{ $item->caption }}
                    </div>
                @endif
            </div>
        @empty
            <div class="col-span-4 text-center py-10 bg-white rounded-2xl border border-dashed border-slate-300">
                <p class="text-slate-500 text-xs">Belum ada foto yang dimasukkan ke dalam album ini.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
