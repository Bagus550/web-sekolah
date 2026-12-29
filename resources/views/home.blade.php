@extends('layouts.app')

@section('title', 'MTs Ma\'arif NU 01 Sidareja - Berakhlakul Karimah, Unggul & Berkarakter Pesantren')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-emerald-950 via-emerald-900 to-teal-950 text-white overflow-hidden py-16 sm:py-24">
    <!-- Decorative background elements -->
    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#10b981_1px,transparent_1px)] [background-size:16px_16px]"></div>
    <div class="absolute -top-40 -right-40 w-96 h-96 bg-emerald-500/20 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <!-- Hero Text Left -->
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-800/80 border border-emerald-600/40 text-emerald-200 text-xs sm:text-sm font-medium">
                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                    <span>Tahun Pelajaran 2026/2027 Telah Dibuka</span>
                </div>
                
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-white leading-tight">
                    Mencetak Generasi Santri Cerdas, Berakhlak, dan <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-300 via-emerald-200 to-teal-200">Berprestasi Global</span>
                </h1>
                
                <p class="text-emerald-100/90 text-base sm:text-lg max-w-2xl mx-auto lg:mx-0 leading-relaxed font-light">
                    Selamat datang di website resmi <strong>MTs Ma'arif NU 01 Sidareja</strong> (MANUSASI). Memadukan kurikulum nasional, penguatan sains-teknologi, dan nilai-nilai luhur kepesantrenan berhaluan <em>Ahlussunnah wal Jama'ah An-Nahdliyyah</em>.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-4">
                    <a href="{{ route('ppdb.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-7 py-3.5 rounded-xl bg-gradient-to-r from-amber-500 to-amber-600 text-slate-950 font-bold text-sm shadow-xl shadow-amber-500/20 hover:from-amber-400 hover:to-amber-500 transition transform hover:-translate-y-0.5">
                        <i class="fa-solid fa-user-plus"></i>
                        <span>Daftar PPDB Online</span>
                    </a>
                    <a href="{{ route('profile.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-emerald-800/60 border border-emerald-600/50 text-white font-semibold text-sm hover:bg-emerald-800 transition">
                        <i class="fa-solid fa-compass text-emerald-400"></i>
                        <span>Profil Madrasah</span>
                    </a>
                </div>

                <!-- Keunggulan Cepat -->
                <div class="grid grid-cols-3 gap-4 pt-6 border-t border-emerald-800/60 max-w-lg mx-auto lg:mx-0">
                    <div>
                        <span class="block text-xl sm:text-2xl font-extrabold text-amber-400">3 Pilihan</span>
                        <span class="block text-xs text-emerald-200/80">Program Unggulan</span>
                    </div>
                    <div>
                        <span class="block text-xl sm:text-2xl font-extrabold text-amber-400">2 Pondok</span>
                        <span class="block text-xs text-emerald-200/80">Pesantren Mitra</span>
                    </div>
                    <div>
                        <span class="block text-xl sm:text-2xl font-extrabold text-amber-400">100%</span>
                        <span class="block text-xs text-emerald-200/80">Terakreditasi</span>
                    </div>
                </div>
            </div>

            <!-- Hero Card Right (Banner & Highlights) -->
            <div class="lg:col-span-5">
                <div class="relative bg-emerald-900/40 border border-emerald-700/40 backdrop-blur-xl rounded-2xl p-6 shadow-2xl space-y-6">
                    <div class="flex items-center justify-between pb-4 border-b border-emerald-700/40">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-amber-500/20 text-amber-400 flex items-center justify-center text-lg">
                                <i class="fa-solid fa-bullhorn"></i>
                            </div>
                            <div>
                                <h2 class="text-sm font-bold text-white">Informasi PPDB 2026/2027</h2>
                                <p class="text-xs text-emerald-300">Penerimaan Peserta Didik Baru</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-md bg-emerald-500/20 text-emerald-300 text-xs font-semibold">Aktif</span>
                    </div>

                    <div class="space-y-3.5 text-xs text-emerald-100">
                        <div class="flex items-start gap-2.5">
                            <i class="fa-solid fa-circle-check text-amber-400 mt-0.5"></i>
                            <span><strong>Program Reguler:</strong> Kurikulum Merdeka & Kurikulum Kemenag.</span>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <i class="fa-solid fa-circle-check text-amber-400 mt-0.5"></i>
                            <span><strong>Full Day School:</strong> Pendalaman Tahfidz & Penguatan B. Arab/Inggris.</span>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <i class="fa-solid fa-circle-check text-amber-400 mt-0.5"></i>
                            <span><strong>Terpadu Pesantren:</strong> Asrama santri di PP. Hidayatul Mubtadi-in & PP. El-Firdaus.</span>
                        </div>
                    </div>

                    <div class="p-3.5 bg-emerald-950/60 rounded-xl border border-emerald-800/80 flex items-center justify-between">
                        <div>
                            <span class="block text-[11px] text-emerald-400">Punya Nomor Pendaftaran?</span>
                            <span class="block text-xs font-medium text-white">Cek Hasil Verifikasi Berkas</span>
                        </div>
                        <a href="{{ route('ppdb.check') }}" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold transition">
                            Cek Status
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Quick Stats Bar -->
<section class="bg-white border-b border-slate-200 py-6 relative shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center divide-y md:divide-y-0 md:divide-x divide-slate-100">
            <div class="pt-2 md:pt-0">
                <span class="block text-3xl font-extrabold text-emerald-800">69788336</span>
                <span class="text-xs text-slate-500 font-medium">NPSN Resmi Madrasah</span>
            </div>
            <div class="pt-4 md:pt-0">
                <span class="block text-3xl font-extrabold text-emerald-800">{{ $teachersCount ?? 20 }}+</span>
                <span class="text-xs text-slate-500 font-medium">Dewan Guru & Tenaga Ahli</span>
            </div>
            <div class="pt-4 md:pt-0">
                <span class="block text-3xl font-extrabold text-emerald-800">{{ $achievementsCount ?? 15 }}+</span>
                <span class="text-xs text-slate-500 font-medium">Prestasi Tingkat Kab. & Prov.</span>
            </div>
            <div class="pt-4 md:pt-0">
                <span class="block text-3xl font-extrabold text-emerald-800">100%</span>
                <span class="text-xs text-slate-500 font-medium">Aswaja An-Nahdliyyah</span>
            </div>
        </div>
    </div>
</section>

<!-- Sambutan Kepala Madrasah -->
<section class="py-16 sm:py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-3xl p-8 sm:p-12 shadow-sm border border-slate-200/80">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                
                <div class="lg:col-span-4 text-center">
                    <div class="relative inline-block">
                        <div class="w-52 h-52 sm:w-64 sm:h-64 rounded-2xl overflow-hidden bg-gradient-to-tr from-emerald-800 to-teal-600 p-1 shadow-xl mx-auto">
                            <div class="w-full h-full bg-slate-100 rounded-xl flex items-center justify-center text-slate-400 overflow-hidden">
                                <i class="fa-solid fa-user-tie text-7xl text-emerald-800/40"></i>
                            </div>
                        </div>
                        <div class="absolute -bottom-3 left-1/2 transform -translate-x-1/2 bg-amber-500 text-slate-950 font-bold text-xs px-4 py-1 rounded-full shadow-md whitespace-nowrap">
                            Kepala Madrasah
                        </div>
                    </div>
                    <div class="mt-6">
                        <h2 class="text-lg font-bold text-slate-900">{{ $settings['headmaster_name'] ?? 'Drs. H. Masruri, M.Pd.I.' }}</h2>
                        <p class="text-xs text-emerald-700 font-medium">Kepala MTs Ma'arif NU 01 Sidareja</p>
                    </div>
                </div>

                <div class="lg:col-span-8 space-y-4 text-slate-600">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-xs font-semibold">
                        <i class="fa-solid fa-quote-left text-amber-500"></i>
                        <span>Sambutan Pimpinan</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Membangun Peradaban Melalui Pendidikan Madrasah & Pesantren
                    </h2>
                    <p class="text-sm sm:text-base leading-relaxed text-justify">
                        {{ $settings['headmaster_speech'] ?? 'Selamat datang di website resmi MTs Ma\'arif NU 01 Sidareja. Lembaga pendidikan kami hadir untuk menjawab tantangan zaman dengan memadukan keunggulan sains teknologi dan kedalaman spiritual kepesantrenan berhaluan Ahlussunnah wal Jama\'ah An-Nahdliyyah.' }}
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('profile.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-emerald-700 hover:text-emerald-800 hover:underline">
                            <span>Baca Profil & Visi Misi Selengkapnya</span>
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- 3 Program Unggulan Section -->
<section class="py-16 sm:py-20 bg-emerald-950 text-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center max-w-3xl mx-auto mb-14 space-y-3">
            <span class="text-xs font-bold uppercase tracking-wider text-amber-400 bg-amber-400/10 px-3 py-1 rounded-full">Program Pendidikan</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white">Tiga Jalur Program Unggulan</h2>
            <p class="text-emerald-200/80 text-sm sm:text-base">Pilihan program fleksibel yang dirancang sesuai minat bakat serta cita-cita masa depan santri dan peserta didik.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Program 1 -->
            <div class="bg-emerald-900/40 border border-emerald-800/80 rounded-2xl p-7 hover:border-amber-400/60 transition group space-y-4">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-700 text-white flex items-center justify-center text-2xl shadow-lg">
                    <i class="fa-solid fa-book-open-reader"></i>
                </div>
                <h3 class="text-xl font-bold text-white group-hover:text-amber-400 transition">Program Reguler</h3>
                <p class="text-xs text-emerald-100/80 leading-relaxed">
                    Pembelajaran berlandaskan Kurikulum Merdeka dan Kurikulum Kemenag dengan jam belajar pagi hingga siang. Menitikberatkan pada penguasaan mapel umum dan keagamaan.
                </p>
                <ul class="text-xs text-emerald-200/90 space-y-2 pt-2 border-t border-emerald-800/60">
                    <li class="flex items-center gap-2"><i class="fa-solid fa-check text-amber-400"></i> Standar Nasional Pendidikan</li>
                    <li class="flex items-center gap-2"><i class="fa-solid fa-check text-amber-400"></i> Pembiasaan Sholat Dhuha & Dhuhur</li>
                    <li class="flex items-center gap-2"><i class="fa-solid fa-check text-amber-400"></i> Pilihan Ekstrakurikuler Lengkap</li>
                </ul>
            </div>

            <!-- Program 2 -->
            <div class="bg-gradient-to-b from-emerald-900/70 to-emerald-950 border-2 border-amber-500/70 rounded-2xl p-7 relative shadow-2xl space-y-4">
                <div class="absolute -top-3.5 right-6 bg-amber-500 text-slate-950 font-extrabold text-[11px] uppercase tracking-wider px-3 py-1 rounded-full shadow">
                    Favorit
                </div>
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-amber-400 to-amber-600 text-slate-950 flex items-center justify-center text-2xl shadow-lg">
                    <i class="fa-solid fa-sun"></i>
                </div>
                <h3 class="text-xl font-bold text-amber-300">Full Day School</h3>
                <p class="text-xs text-emerald-100/80 leading-relaxed">
                    Program belajar intensif sehari penuh dengan pendampingan guru. Dilengkapi jam penguatan tahfidz Al-Qur'an, bimbel materi ujian, dan pengayaan bahasa.
                </p>
                <ul class="text-xs text-emerald-200/90 space-y-2 pt-2 border-t border-emerald-800/60">
                    <li class="flex items-center gap-2"><i class="fa-solid fa-check text-amber-400"></i> Target Hafalan Juz 30 Bersanad</li>
                    <li class="flex items-center gap-2"><i class="fa-solid fa-check text-amber-400"></i> Makan Siang & Sholat Berjamaah</li>
                    <li class="flex items-center gap-2"><i class="fa-solid fa-check text-amber-400"></i> Bimbingan Belajar Terpadu</li>
                </ul>
            </div>

            <!-- Program 3 -->
            <div class="bg-emerald-900/40 border border-emerald-800/80 rounded-2xl p-7 hover:border-amber-400/60 transition group space-y-4">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-teal-500 to-emerald-700 text-white flex items-center justify-center text-2xl shadow-lg">
                    <i class="fa-solid fa-mosque"></i>
                </div>
                <h3 class="text-xl font-bold text-white group-hover:text-amber-400 transition">Integrasi Pesantren</h3>
                <p class="text-xs text-emerald-100/80 leading-relaxed">
                    Program terpadu berasrama di pondok pesantren mitra (PP. Hidayatul Mubtadi-in & PP. El-Firdaus). Santri belajar madrasah di pagi hari dan mengaji kitab kuning di malam hari.
                </p>
                <ul class="text-xs text-emerald-200/90 space-y-2 pt-2 border-t border-emerald-800/60">
                    <li class="flex items-center gap-2"><i class="fa-solid fa-check text-amber-400"></i> Pengkajian Kitab Kuning Salaf</li>
                    <li class="flex items-center gap-2"><i class="fa-solid fa-check text-amber-400"></i> Asrama Santri & Pembinaan Karakter</li>
                    <li class="flex items-center gap-2"><i class="fa-solid fa-check text-amber-400"></i> Pengawasan 24 Jam Penuh</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Berita & Warta Terkini -->
<section class="py-16 sm:py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-10 gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700 bg-emerald-100 px-3 py-1 rounded-full">Publikasi Madrasah</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">Warta & Berita Terbaru</h2>
            </div>
            <a href="{{ route('posts.index') }}" class="text-sm font-bold text-emerald-700 hover:text-emerald-800 flex items-center gap-1.5">
                <span>Lihat Semua Berita</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($latestPosts as $post)
                <article class="bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-sm hover:shadow-md transition duration-300 flex flex-col">
                    <div class="h-48 bg-gradient-to-br from-emerald-800 to-teal-700 relative overflow-hidden flex items-center justify-center text-white/40">
                        @if($post->featured_image)
                            <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                        @else
                            <i class="fa-regular fa-image text-4xl"></i>
                        @endif
                        <span class="absolute top-3 right-3 px-2.5 py-1 rounded-md bg-emerald-900/80 text-white text-[11px] font-semibold backdrop-blur-sm">
                            {{ $post->category->name ?? 'Warta' }}
                        </span>
                    </div>
                    <div class="p-6 flex-grow flex flex-col justify-between space-y-4">
                        <div class="space-y-2">
                            <div class="text-xs text-slate-500 flex items-center gap-2">
                                <i class="fa-regular fa-calendar"></i>
                                <span>{{ $post->published_at ? $post->published_at->format('d M Y') : $post->created_at->format('d M Y') }}</span>
                            </div>
                            <h3 class="font-bold text-slate-900 text-base leading-snug line-clamp-2 hover:text-emerald-700">
                                <a href="{{ route('posts.show', $post->slug) }}">{{ $post->title }}</a>
                            </h3>
                            <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed">
                                {{ $post->excerpt ?? Str::limit(strip_tags($post->content), 120) }}
                            </p>
                        </div>
                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                            <a href="{{ route('posts.show', $post->slug) }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 flex items-center gap-1">
                                <span>Baca Selengkapnya</span>
                                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                            </a>
                            <span class="text-[11px] text-slate-400"><i class="fa-regular fa-eye mr-1"></i>{{ $post->views_count }}</span>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-3 text-center py-10 bg-white rounded-2xl border border-dashed border-slate-300">
                    <p class="text-slate-500 text-sm">Belum ada berita yang dipublikasikan.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Call to Action Banner PPDB -->
<section class="py-14 bg-gradient-to-r from-emerald-800 via-teal-800 to-emerald-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
        <h2 class="text-2xl sm:text-4xl font-extrabold">Mari Bergabung Bersama MTs Ma'arif NU 01 Sidareja</h2>
        <p class="text-emerald-100 max-w-2xl mx-auto text-sm sm:text-base">
            Pendaftaran peserta didik baru dapat dilakukan secara online melalui website ini, atau langsung datang ke kantor madrasah di Sudagaran, Sidareja.
        </p>
        <div class="flex flex-wrap items-center justify-center gap-4 pt-2">
            <a href="{{ route('ppdb.register') }}" class="px-8 py-3.5 rounded-xl bg-amber-500 text-slate-950 font-bold text-sm shadow-lg hover:bg-amber-400 transition">
                Daftar Online Sekarang
            </a>
            <a href="https://wa.me/6285726123456" target="_blank" class="px-7 py-3.5 rounded-xl bg-emerald-950/70 border border-emerald-600 text-white font-semibold text-sm hover:bg-emerald-950 transition">
                <i class="fa-brands fa-whatsapp text-emerald-400 mr-2"></i>Konsultasi via WhatsApp
            </a>
        </div>
    </div>
</section>
@endsection
