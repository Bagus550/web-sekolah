@extends('layouts.app')

@section('title', 'PPDB Online 2026/2027 - MTs Ma\'arif NU 01 Sidareja')

@section('content')
<div class="bg-gradient-to-r from-emerald-950 via-emerald-900 to-teal-950 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/20 text-amber-300 border border-amber-500/40 text-xs font-bold uppercase tracking-wider">
            <span class="w-2 h-2 rounded-full bg-amber-400 animate-ping"></span>
            Penerimaan Peserta Didik Baru
        </span>
        <h1 class="text-3xl sm:text-5xl font-extrabold text-white">PPDB Online Tahun Pelajaran 2026/2027</h1>
        <p class="text-sm sm:text-base text-emerald-200/90 max-w-2xl mx-auto">
            Bergabunglah bersama keluarga besar <strong>MTs Ma'arif NU 01 Sidareja</strong> (MANUSASI). Tersedia Program Reguler, Full Day School, dan Terpadu Pesantren.
        </p>

        <div class="flex flex-wrap items-center justify-center gap-4 pt-4">
            <a href="{{ route('ppdb.register') }}" class="px-8 py-3.5 rounded-xl bg-amber-500 text-slate-950 font-bold text-sm shadow-xl hover:bg-amber-400 transition transform hover:-translate-y-0.5">
                <i class="fa-solid fa-file-signature mr-2"></i>Daftar Sekarang
            </a>
            <a href="{{ route('ppdb.check') }}" class="px-7 py-3.5 rounded-xl bg-emerald-800/80 border border-emerald-600 text-white font-semibold text-sm hover:bg-emerald-800 transition">
                <i class="fa-solid fa-magnifying-glass mr-2"></i>Cek Status Pendaftaran
            </a>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-16">
    
    <!-- Alur Pendaftaran -->
    <div class="bg-white rounded-3xl p-8 sm:p-12 border border-slate-200/80 shadow-sm space-y-8">
        <div class="text-center max-w-xl mx-auto space-y-2">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full">Langkah Mudah</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Alur Pendaftaran Peserta Didik Baru</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100 space-y-3 text-center">
                <div class="w-12 h-12 rounded-xl bg-emerald-600 text-white font-extrabold flex items-center justify-center mx-auto text-lg shadow-md">1</div>
                <h3 class="font-bold text-slate-900 text-base">Isi Formulir Online</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Lengkapi data diri calon siswa, data orang tua/wali, dan pilih program yang diminati.</p>
            </div>
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100 space-y-3 text-center">
                <div class="w-12 h-12 rounded-xl bg-emerald-600 text-white font-extrabold flex items-center justify-center mx-auto text-lg shadow-md">2</div>
                <h3 class="font-bold text-slate-900 text-base">Simpan No. Daftar</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Dapatkan Nomor Pendaftaran unik dan cetak Bukti Kartu Pendaftaran dalam format PDF.</p>
            </div>
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100 space-y-3 text-center">
                <div class="w-12 h-12 rounded-xl bg-emerald-600 text-white font-extrabold flex items-center justify-center mx-auto text-lg shadow-md">3</div>
                <h3 class="font-bold text-slate-900 text-base">Verifikasi Berkas</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Panitia memverifikasi berkas pendaftaran (bisa upload online atau diserahkan ke madrasah).</p>
            </div>
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100 space-y-3 text-center">
                <div class="w-12 h-12 rounded-xl bg-amber-500 text-slate-950 font-extrabold flex items-center justify-center mx-auto text-lg shadow-md">4</div>
                <h3 class="font-bold text-slate-900 text-base">Pengumuman & Daftar Ulang</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Cek pengumuman hasil seleksi secara online dan lakukan daftar ulang santri baru.</p>
            </div>
        </div>
    </div>

    <!-- Syarat & Ketentuan -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">
        <div class="bg-white rounded-3xl p-8 border border-slate-200/80 shadow-sm space-y-4">
            <h3 class="text-xl font-bold text-slate-900 border-l-4 border-emerald-600 pl-3">Syarat Pendaftaran</h3>
            <ul class="space-y-3 text-sm text-slate-600">
                <li class="flex items-start gap-2.5">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-sm mt-0.5"></i>
                    <span>Tamatan / Lulusan SD / MI atau sederajat tahun 2026 atau sebelumnya.</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-sm mt-0.5"></i>
                    <span>Memiliki Nomor Induk Siswa Nasional (NISN) aktif.</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-sm mt-0.5"></i>
                    <span>Fotokopi Kartu Keluarga (KK) & Akta Kelahiran.</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-sm mt-0.5"></i>
                    <span>Pas foto formal ukuran 3x4 (3 lembar).</span>
                </li>
            </ul>
        </div>

        <div class="bg-gradient-to-br from-emerald-900 to-teal-950 text-white rounded-3xl p-8 shadow-sm space-y-4">
            <h3 class="text-xl font-bold text-white border-l-4 border-amber-400 pl-3">Pusat Bantuan PPDB</h3>
            <p class="text-xs text-emerald-100/90 leading-relaxed">
                Mengalami kesulitan dalam pengisian formulir online? Tim panitia PPDB MTs Ma'arif NU 01 Sidareja siap membantu Anda melalui layanan WhatsApp atau langsung di sekretariat madrasah.
            </p>
            <div class="space-y-2 pt-2 text-xs">
                <div class="flex items-center gap-2">
                    <i class="fa-brands fa-whatsapp text-amber-400 text-base"></i>
                    <span>WhatsApp Panitia: <strong>+62 857-2612-3456</strong></span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-clock text-amber-400 text-base"></i>
                    <span>Jam Pelayanan: Senin - Sabtu (08.00 - 14.00 WIB)</span>
                </div>
            </div>
            <div class="pt-2">
                <a href="https://wa.me/6285726123456" target="_blank" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-amber-500 text-slate-950 font-bold text-xs hover:bg-amber-400 transition">
                    <i class="fa-brands fa-whatsapp"></i> Chat Panitia PPDB
                </a>
            </div>
        </div>
    </div>

</div>
@endsection
