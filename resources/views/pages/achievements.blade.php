@extends('layouts.app')

@section('title', 'Prestasi Siswa & Madrasah - MTs Ma\'arif NU 01 Sidareja')

@section('content')
<div class="bg-gradient-to-r from-emerald-950 via-emerald-900 to-teal-950 text-white py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-2">
        <span class="text-xs font-bold text-amber-400 uppercase tracking-wider">Jejak Prestasi</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-white">Prestasi Siswa & Lembaga</h1>
        <p class="text-sm text-emerald-200/80 max-w-xl mx-auto">Bukti nyata dedikasi dan capaian prestasi santri MTs Ma'arif NU 01 Sidareja di berbagai ajang kejuaraan.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($achievements as $ach)
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition space-y-4">
                <div class="flex items-center justify-between">
                    <span class="px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-xs font-bold flex items-center gap-1.5">
                        <i class="fa-solid fa-trophy text-amber-500"></i>
                        <span>{{ $ach->rank }}</span>
                    </span>
                    <span class="text-xs font-bold text-slate-400">{{ $ach->year }}</span>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900 text-lg leading-snug">{{ $ach->title }}</h3>
                    @if($ach->student_name)
                        <p class="text-xs font-medium text-emerald-700 mt-1">Oleh: {{ $ach->student_name }}</p>
                    @endif
                </div>
                <p class="text-xs text-slate-600 leading-relaxed">
                    {{ $ach->description ?? 'Diselenggarakan oleh ' . ($ach->organizer ?? 'Kementerian Agama') }}
                </p>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                    <span class="capitalize">Tingkat {{ $ach->level }}</span>
                    <span class="capitalize">{{ str_replace('_', ' ', $ach->category) }}</span>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-10 bg-white rounded-2xl border border-dashed border-slate-300">
                <p class="text-slate-500 text-sm">Belum ada data prestasi.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
