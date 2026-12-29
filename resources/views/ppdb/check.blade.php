@extends('layouts.app')

@section('title', 'Cek Status Pendaftaran PPDB - MTs Ma\'arif NU 01 Sidareja')

@section('content')
<div class="bg-gradient-to-r from-emerald-950 via-emerald-900 to-teal-950 text-white py-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-2">
        <span class="text-xs font-bold text-amber-400 uppercase tracking-wider">Layanan Mandiri</span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white">Cek Status Seleksi PPDB Online</h1>
        <p class="text-xs sm:text-sm text-emerald-200/80">Masukkan Nomor Pendaftaran atau NISN untuk melihat status penerimaan siswa baru.</p>
    </div>
</div>

<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <!-- Form Search -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm">
        <form action="{{ route('ppdb.check') }}" method="GET" class="space-y-4">
            <div class="space-y-1">
                <label class="block text-xs font-bold text-slate-700">Nomor Pendaftaran atau NISN</label>
                <div class="flex gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" required placeholder="Contoh: PPDB-2026-0001 atau 0081234567" class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-emerald-600">
                    <button type="submit" class="px-6 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl transition">
                        Cek Status
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Result Box -->
    @if(request()->filled('search'))
        @if($registration)
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-6">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div>
                        <span class="text-xs text-slate-400">Nomor Pendaftaran</span>
                        <h3 class="text-lg font-mono font-bold text-slate-900">{{ $registration->registration_number }}</h3>
                    </div>
                    <div>
                        @if($registration->status === 'accepted')
                            <span class="px-3.5 py-1.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-extrabold flex items-center gap-1.5">
                                <i class="fa-solid fa-circle-check text-emerald-600"></i> DITERIMA (LOLOS)
                            </span>
                        @elseif($registration->status === 'verified')
                            <span class="px-3.5 py-1.5 rounded-full bg-blue-100 text-blue-800 text-xs font-extrabold flex items-center gap-1.5">
                                <i class="fa-solid fa-clock text-blue-600"></i> BERKAS TERVERIFIKASI
                            </span>
                        @elseif($registration->status === 'pending')
                            <span class="px-3.5 py-1.5 rounded-full bg-amber-100 text-amber-800 text-xs font-extrabold flex items-center gap-1.5">
                                <i class="fa-solid fa-spinner text-amber-600"></i> MENUNGGU VERIFIKASI
                            </span>
                        @elseif($registration->status === 'reserved')
                            <span class="px-3.5 py-1.5 rounded-full bg-purple-100 text-purple-800 text-xs font-extrabold">
                                CADANGAN
                            </span>
                        @else
                            <span class="px-3.5 py-1.5 rounded-full bg-red-100 text-red-800 text-xs font-extrabold">
                                TIDAK DITERIMA
                            </span>
                        @endif
                    </div>
                </div>

                <div class="space-y-3 text-xs">
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-500">Nama Calon Siswa:</span>
                        <span class="font-bold text-slate-800">{{ $registration->full_name }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-500">NISN:</span>
                        <span class="font-bold text-slate-800">{{ $registration->nisn }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-500">Asal SD/MI:</span>
                        <span class="font-bold text-slate-800">{{ $registration->school_origin }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-500">Pilihan Program:</span>
                        <span class="font-bold text-emerald-700 capitalize">{{ $registration->program_choice }}</span>
                    </div>
                </div>

                @if($registration->admin_notes)
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs space-y-1">
                        <span class="font-bold text-slate-800">Catatan Panitia PPDB:</span>
                        <p class="text-slate-600 leading-relaxed">{{ $registration->admin_notes }}</p>
                    </div>
                @endif

                <div class="pt-2">
                    <a href="{{ route('ppdb.print', $registration->registration_number) }}" target="_blank" class="w-full py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs flex items-center justify-center gap-2 transition">
                        <i class="fa-solid fa-print"></i>
                        <span>Cetak Bukti Pendaftaran</span>
                    </a>
                </div>
            </div>
        @else
            <div class="bg-white rounded-3xl p-8 border border-slate-200 text-center space-y-3">
                <i class="fa-solid fa-circle-question text-amber-500 text-4xl"></i>
                <h3 class="font-bold text-slate-900 text-base">Data Pendaftaran Tidak Ditemukan</h3>
                <p class="text-xs text-slate-500 max-w-sm mx-auto">
                    Pastikan Nomor Pendaftaran atau NISN yang Anda masukkan sudah sesuai saat pendaftaran awal.
                </p>
            </div>
        @endif
    @endif
</div>
@endsection
