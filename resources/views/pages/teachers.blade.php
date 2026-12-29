@extends('layouts.app')

@section('title', 'Direktori Pendidik & Tenaga Kependidikan - MTs Ma\'arif NU 01 Sidareja')

@section('content')
<div class="bg-gradient-to-r from-emerald-950 via-emerald-900 to-teal-950 text-white py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-2">
        <span class="text-xs font-bold text-amber-400 uppercase tracking-wider">Sumber Daya Manusia</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-white">Guru & Tenaga Kependidikan (GTK)</h1>
        <p class="text-sm text-emerald-200/80 max-w-xl mx-auto">Pendidik profesional, berdedikasi tinggi, dan menguasai disiplin ilmu keagamaan serta sains modern.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
        @forelse($teachers as $teacher)
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition group text-center p-6 space-y-4">
                <div class="w-32 h-32 rounded-full overflow-hidden mx-auto bg-gradient-to-tr from-emerald-700 to-teal-500 p-1 shadow-md group-hover:scale-105 transition">
                    <div class="w-full h-full rounded-full bg-slate-100 flex items-center justify-center text-slate-400 overflow-hidden">
                        @if($teacher->photo)
                            <img src="{{ asset('storage/' . $teacher->photo) }}" alt="{{ $teacher->name }}" class="w-full h-full object-cover">
                        @else
                            <i class="fa-solid fa-user text-5xl text-emerald-800/30"></i>
                        @endif
                    </div>
                </div>
                <div class="space-y-1">
                    <h3 class="font-bold text-slate-900 text-base">{{ $teacher->name }}</h3>
                    <p class="text-xs font-semibold text-emerald-700">{{ $teacher->position }}</p>
                    @if($teacher->subject)
                        <p class="text-xs text-slate-500">Mapel: {{ $teacher->subject }}</p>
                    @endif
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $teacher->type === 'guru' ? 'bg-emerald-50 text-emerald-700' : 'bg-blue-50 text-blue-700' }}">
                        {{ $teacher->type === 'guru' ? 'Tenaga Pendidik' : 'Staf Kependidikan' }}
                    </span>
                </div>
            </div>
        @empty
            <div class="col-span-4 text-center py-10 bg-white rounded-2xl border border-dashed border-slate-300">
                <p class="text-slate-500 text-sm">Data guru belum tersedia.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
