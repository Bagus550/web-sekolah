@extends('layouts.app')

@section('title', 'Pusat Unduhan & Dokumen - MTs Ma\'arif NU 01 Sidareja')

@section('content')
<div class="bg-gradient-to-r from-emerald-950 via-emerald-900 to-teal-950 text-white py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-2">
        <span class="text-xs font-bold text-amber-400 uppercase tracking-wider">Arsip Digital</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-white">Pusat Unduhan (Downloads)</h1>
        <p class="text-sm text-emerald-200/80 max-w-xl mx-auto">Unduh brosur PPDB, kalender pendidikan, formulir administrasi madrasah, dan dokumen penting lainnya.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-8">
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($downloads as $file)
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition flex flex-col justify-between space-y-4">
                <div class="flex items-start gap-3.5">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-xl shrink-0">
                        <i class="fa-solid fa-file-pdf"></i>
                    </div>
                    <div>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-600">{{ $file->category }}</span>
                        <h3 class="font-bold text-slate-900 text-sm mt-1 leading-snug">{{ $file->title }}</h3>
                        <p class="text-[11px] text-slate-400 mt-1">Ukuran: {{ $file->file_size ?? 'PDF Document' }} • {{ $file->download_count }} kali diunduh</p>
                    </div>
                </div>

                <a href="{{ route('downloads.download', $file->id) }}" class="w-full py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-xs flex items-center justify-center gap-2 transition">
                    <i class="fa-solid fa-download"></i>
                    <span>Unduh Berkas</span>
                </a>
            </div>
        @empty
            <div class="col-span-3 text-center py-10 bg-white rounded-2xl border border-dashed border-slate-300">
                <p class="text-slate-500 text-sm">Belum ada file dokumen unduhan.</p>
            </div>
        @endforelse
    </div>

    <div>
        {{ $downloads->links() }}
    </div>

</div>
@endsection
