@extends('layouts.app')

@section('title', 'Profil Madrasah & Visi Misi - MTs Ma\'arif NU 01 Sidareja')

@section('content')
<!-- Header Page Banner -->
<div class="bg-gradient-to-r from-emerald-950 via-emerald-900 to-teal-950 text-white py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-2">
        <span class="text-xs font-bold text-amber-400 uppercase tracking-wider">Tentang Lembaga</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-white">Profil & Visi Misi Madrasah</h1>
        <p class="text-sm text-emerald-200/80 max-w-xl mx-auto">Mengenal lebih dekat sejarah, cita-cita luhur, dan komitmen MTs Ma'arif NU 01 Sidareja.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-16">
    
    <!-- Sejarah Singkat -->
    <div class="bg-white rounded-3xl p-8 sm:p-12 border border-slate-200/80 shadow-sm space-y-6">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-xs font-semibold">
            <i class="fa-solid fa-landmark text-amber-500"></i>
            <span>Sejarah & Latar Belakang</span>
        </div>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
            MTs Ma'arif NU 01 Sidareja (MANUSASI)
        </h2>
        <div class="prose prose-slate max-w-none text-slate-600 text-sm sm:text-base leading-relaxed space-y-4">
            <p>
                MTs Ma'arif NU 01 Sidareja didirikan pada tanggal <strong>15 Agustus 2012</strong> di bawah naungan Lembaga Pendidikan Ma'arif NU dan Yayasan Hidayatul Mubtadiin Sidareja, Kabupaten Cilacap. Kelahiran madrasah ini didorong oleh aspirasi para tokoh ulama dan masyarakat Sidareja yang menginginkan hadirnya lembaga pendidikan menengah tingkat Tsanawiyah yang kokoh berpegang teguh pada ajaran Islam <em>Ahlussunnah wal Jama'ah An-Nahdliyyah</em>.
            </p>
            <p>
                Berlokasi strategis di Jl. Serbaguna, Desa Sudagaran, Sidareja, madrasah ini terus bertransformasi menjadi salah satu madrasah rujukan di wilayah Cilacap barat. Untuk mengimbangi perkembangan zaman, MTs NU 01 Sidareja mengintegrasikan sistem pembelajaran modern berbasis teknologi informasi (IT) serta menyinergikan pendidikan formal dengan dua pondok pesantren terkemuka di sekitarnya, yakni <strong>PP. Hidayatul Mubtadi-in</strong> dan <strong>PP. El-Firdaus</strong>.
            </p>
        </div>
    </div>

    <!-- Visi & Misi -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Visi -->
        <div class="lg:col-span-5 bg-gradient-to-br from-emerald-900 to-teal-950 text-white rounded-3xl p-8 sm:p-10 shadow-lg space-y-4">
            <span class="text-xs font-bold text-amber-400 uppercase tracking-wider bg-amber-400/10 px-3 py-1 rounded-full">Visi Madrasah</span>
            <h2 class="text-2xl font-extrabold text-white">Visi Utama</h2>
            <div class="p-5 bg-emerald-950/60 rounded-2xl border border-emerald-800/80 text-emerald-100 font-medium text-base sm:text-lg italic leading-relaxed">
                "{{ $settings['vision'] ?? 'Terwujudnya Generasi Muslim yang Beriman, Bertaqwa, Unggul dalam Prestasi Akademik & Sains, Terampil, serta Berakhlakul Karimah Berhaluan Ahlussunnah Wal Jama\'ah An-Nahdliyyah.' }}"
            </div>
            <p class="text-xs text-emerald-300">Visi ini menjadi kompas seluruh aktivitas pembelajaran, bimbingan akhlak, dan pengembangan minat santri.</p>
        </div>

        <!-- Misi -->
        <div class="lg:col-span-7 bg-white rounded-3xl p-8 sm:p-10 border border-slate-200/80 shadow-sm space-y-6">
            <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider bg-emerald-50 px-3 py-1 rounded-full">Misi Madrasah</span>
            <h2 class="text-2xl font-extrabold text-slate-900">Misi Lembaga</h2>
            <div class="space-y-4 text-slate-600 text-sm leading-relaxed">
                <div class="flex items-start gap-3.5">
                    <div class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center text-xs shrink-0 mt-0.5">1</div>
                    <p>Menumbuhkembangkan pengamalan ajaran Islam <em>Ahlussunnah wal Jama'ah An-Nahdliyyah</em> dalam kehidupan ibadah praktis harian siswa.</p>
                </div>
                <div class="flex items-start gap-3.5">
                    <div class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center text-xs shrink-0 mt-0.5">2</div>
                    <p>Melaksanakan pembelajaran yang inovatif, variatif, dan memanfaatkan media digital berbasis teknologi informasi di laboratorium komputer.</p>
                </div>
                <div class="flex items-start gap-3.5">
                    <div class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center text-xs shrink-0 mt-0.5">3</div>
                    <p>Membimbing dan memfasilitasi peserta didik dalam mengembangkan potensi bakat, sains, seni, dan olahraga hingga meraih prestasi tingkat kabupaten, provinsi, dan nasional.</p>
                </div>
                <div class="flex items-start gap-3.5">
                    <div class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center text-xs shrink-0 mt-0.5">4</div>
                    <p>Menyelenggarakan program terpadu dengan pesantren mitra (PP. Hidayatul Mubtadi-in & PP. El-Firdaus) untuk pembinaan tahfidz Al-Qur'an dan kajian kitab kuning.</p>
                </div>
                <div class="flex items-start gap-3.5">
                    <div class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center text-xs shrink-0 mt-0.5">5</div>
                    <p>Menumbuhkan budaya disiplin, santun, mandiri, peduli sesama, dan cinta lingkungan hidup.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Identitas Madrasah Table -->
    <div class="bg-white rounded-3xl p-8 sm:p-10 border border-slate-200/80 shadow-sm space-y-6">
        <h2 class="text-xl font-bold text-slate-900 border-l-4 border-emerald-600 pl-3">Data Pokok Kelembagaan</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 flex justify-between items-center">
                <span class="text-slate-500">Nama Lembaga:</span>
                <span class="font-bold text-slate-800">MTs Ma'arif NU 01 Sidareja</span>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 flex justify-between items-center">
                <span class="text-slate-500">Nomor Pokok Sekolah Nasional (NPSN):</span>
                <span class="font-bold text-emerald-700">69788336</span>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 flex justify-between items-center">
                <span class="text-slate-500">Naungan:</span>
                <span class="font-bold text-slate-800">Kementerian Agama & LP Ma'arif NU</span>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 flex justify-between items-center">
                <span class="text-slate-500">Yayasan Pengelola:</span>
                <span class="font-bold text-slate-800">Yayasan Hidayatul Mubtadiin</span>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 flex justify-between items-center">
                <span class="text-slate-500">Alamat:</span>
                <span class="font-bold text-slate-800 text-right">Sudagaran, Sidareja, Cilacap</span>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 flex justify-between items-center">
                <span class="text-slate-500">Email Resmi:</span>
                <span class="font-bold text-slate-800">mts.manusasi@gmail.com</span>
            </div>
        </div>
    </div>

</div>
@endsection
