@extends('layouts.app')

@section('title', 'Sarana & Fasilitas Madrasah - MTs Ma\'arif NU 01 Sidareja')

@section('content')
<div class="bg-gradient-to-r from-emerald-950 via-emerald-900 to-teal-950 text-white py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-2">
        <span class="text-xs font-bold text-amber-400 uppercase tracking-wider">Infrastruktur</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-white">Sarana & Prasarana Madrasah</h1>
        <p class="text-sm text-emerald-200/80 max-w-xl mx-auto">Fasilitas belajar representatif yang menunjang kenyamanan kegiatan belajar mengajar dan pengembangan potensi santri.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($facilities as $fac)
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition space-y-4">
                <div class="h-48 bg-gradient-to-br from-emerald-800 to-teal-700 flex items-center justify-center text-white/30 text-5xl">
                    @if($fac->photo)
                        <img src="{{ asset('storage/' . $fac->photo) }}" alt="{{ $fac->name }}" class="w-full h-full object-cover">
                    @else
                        <i class="fa-solid fa-building-columns"></i>
                    @endif
                </div>
                <div class="p-6 pt-0 space-y-2">
                    <div class="flex items-center justify-between">
                        <h3 class="font-bold text-slate-900 text-base">{{ $fac->name }}</h3>
                        <span class="text-xs bg-emerald-50 text-emerald-700 px-2.5 py-0.5 rounded-full font-semibold">{{ $fac->total_units }} Unit/Ruang</span>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed">{{ $fac->description }}</p>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-10 bg-white rounded-2xl border border-dashed border-slate-300">
                <p class="text-slate-500 text-sm">Data sarana prasarana belum tersedia.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
