@extends('layouts.app')

@section('title', 'Program Integrasi Pesantren - MTs Ma\'arif NU 01 Sidareja')

@section('content')
<div class="bg-gradient-to-r from-emerald-950 via-emerald-900 to-teal-950 text-white py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-2">
        <span class="text-xs font-bold text-amber-400 uppercase tracking-wider">Kemitraan Pesantren</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-white">Program Terpadu Boarding School</h1>
        <p class="text-sm text-emerald-200/80 max-w-xl mx-auto">Kolaborasi sinergis antara pendidikan madrasah formal dan tradisi keilmuan pondok pesantren.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-12">
    <div class="bg-white rounded-3xl p-8 sm:p-12 border border-slate-200/80 shadow-sm space-y-6">
        <h2 class="text-2xl font-extrabold text-slate-900">Sinergi Madrasah & Pondok Pesantren di Sidareja</h2>
        <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
            Salah satu keunggulan utama MTs Ma'arif NU 01 Sidareja adalah letak geografis dan kedekatan historis dengan lingkungan pondok pesantren di Sidareja, khususnya:
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-4">
            <div class="p-6 rounded-2xl bg-emerald-50/60 border border-emerald-200/60 space-y-3">
                <div class="w-12 h-12 rounded-xl bg-emerald-700 text-white flex items-center justify-center text-xl">
                    <i class="fa-solid fa-mosque"></i>
                </div>
                <h3 class="text-lg font-bold text-emerald-950">Pondok Pesantren Hidayatul Mubtadi-in</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Fokus pada pembinaan aqidah, akhlaqul karimah, tahfidz Al-Qur'an terstruktur, serta kajian dasar kitab-kitab kuning salafiyyah. Santri tinggal di asrama dengan pengawasan 24 jam.
                </p>
            </div>

            <div class="p-6 rounded-2xl bg-amber-50/60 border border-amber-200/60 space-y-3">
                <div class="w-12 h-12 rounded-xl bg-amber-600 text-white flex items-center justify-center text-xl">
                    <i class="fa-solid fa-kaaba"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Pondok Pesantren El-Firdaus</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Menyediakan lingkungan pondok yang kondusif dengan program penguatan bahasa Arab/Inggris harian, kajian fiqih praktis, dan tahsin tilawah Al-Qur'an.
                </p>
            </div>
        </div>
    </div>

    <!-- Jadwal Keseharian Santri -->
    <div class="bg-white rounded-3xl p-8 sm:p-10 border border-slate-200/80 shadow-sm space-y-6">
        <h2 class="text-xl font-bold text-slate-900 border-l-4 border-emerald-600 pl-3">Jadwal Harian Santri Terpadu</h2>
        <div class="space-y-3 text-sm text-slate-600">
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                <span class="font-semibold text-slate-800">04.00 - 05.30 WIB</span>
                <span class="text-xs text-emerald-700 font-medium">Sholat Subuh Berjamaah & Mudarosah Al-Qur'an</span>
            </div>
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                <span class="font-semibold text-slate-800">07.00 - 13.30 WIB</span>
                <span class="text-xs text-emerald-700 font-medium">KBM Formal di MTs Ma'arif NU 01 Sidareja</span>
            </div>
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                <span class="font-semibold text-slate-800">14.00 - 15.00 WIB</span>
                <span class="text-xs text-emerald-700 font-medium">Istirahat & Sholat Ashar Berjamaah</span>
            </div>
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                <span class="font-semibold text-slate-800">16.00 - 17.30 WIB</span>
                <span class="text-xs text-emerald-700 font-medium">Pengajian Sorogan & Bandongan Kitab Kuning</span>
            </div>
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                <span class="font-semibold text-slate-800">18.00 - 20.30 WIB</span>
                <span class="text-xs text-emerald-700 font-medium">Sholat Maghrib, Isya' & Bimbingan Belajar Malam</span>
            </div>
        </div>
    </div>
</div>
@endsection
