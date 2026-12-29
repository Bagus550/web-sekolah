<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MTs Ma\'arif NU 01 Sidareja - Beriman, Cerdas, dan Berakhlakul Karimah')</title>
    <meta name="description"
        content="@yield('meta_description', 'Website Resmi MTs Ma\'arif NU 01 Sidareja (MANUSASI), Cilacap. Menyelenggarakan pendidikan madrasah terpadu berhaluan Ahlussunnah Wal Jama\'ah.')">
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Amiri:wght@400;700&display=swap"
        rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Alpine.js for interactivity -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>

    <!-- Tailwind CSS - Load dari file build yang sudah dikompilasi (compatible dengan ngrok/tunnel) -->
    @php
        $manifest = public_path('build/manifest.json');
        $cssFile = null;
        $jsFile = null;
        if (file_exists($manifest)) {
            $man = json_decode(file_get_contents($manifest), true);
            $cssFile = $man['resources/css/app.css']['file'] ?? null;
            $jsFile  = $man['resources/js/app.js']['file'] ?? null;
        }
    @endphp
    @if($cssFile && $jsFile)
        <link rel="stylesheet" href="/build/{{ $cssFile }}">
        <script defer src="/build/{{ $jsFile }}"></script>
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            nu: {
                                50: '#ecfdf5',
                                100: '#d1fae5',
                                500: '#10b981',
                                600: '#059669',
                                700: '#047857',
                                800: '#065f46',
                                900: '#064e3b',
                            },
                            gold: {
                                400: '#fbbf24',
                                500: '#f59e0b',
                                600: '#d97706',
                            }
                        },
                        fontFamily: {
                            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                            arabic: ['"Amiri"', 'serif'],
                        }
                    }
                }
            }
        </script>
    @endif

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
    @stack('styles')
</head>

<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

    <!-- Topbar Kontak & Sosmed -->
    <div class="bg-emerald-950 text-emerald-100 text-xs py-2 border-b border-emerald-900/60 hidden md:block">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <div class="flex items-center space-x-6">
                <span class="flex items-center gap-1.5">
                    <i class="fa-solid fa-location-dot text-amber-400"></i>
                    Sudagaran, Sidareja, Cilacap (NPSN: 69788336)
                </span>
                <span class="flex items-center gap-1.5">
                    <i class="fa-solid fa-phone text-amber-400"></i>
                    (0280) 5260111
                </span>
                <span class="flex items-center gap-1.5">
                    <i class="fa-solid fa-envelope text-amber-400"></i>
                    mts.manusasi@gmail.com
                </span>
            </div>
            <div class="flex items-center space-x-4">
                <span class="text-emerald-300 font-medium">LP Ma'arif NU & Yayasan Hidayatul Mubtadiin</span>
                <div class="flex items-center space-x-3 text-emerald-300 border-l border-emerald-800/80 pl-4">
                    <a href="https://facebook.com" target="_blank" class="hover:text-amber-400 transition"
                        aria-label="Facebook"><i class="fa-brands fa-facebook"></i></a>
                    <a href="https://instagram.com" target="_blank" class="hover:text-amber-400 transition"
                        aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://youtube.com" target="_blank" class="hover:text-amber-400 transition"
                        aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <header x-data="{ mobileMenuOpen: false, profileDropdown: false, newsDropdown: false }"
        class="bg-white/95 backdrop-blur-md sticky top-0 z-50 shadow-sm border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">

                <!-- Logo & Brand -->
                <a href="{{ route('home') }}" class="flex items-center gap-3.5 group">
                    <img src="{{ asset('images/logo.jpg') }}" alt="Logo LP Ma'arif NU MTs NU 1 Sidareja"
                        class="w-14 h-10 object-contain shadow-sm group-hover:scale-105 transition">
                    <div>
                        <span
                            class="block font-extrabold text-lg sm:text-xl text-emerald-950 tracking-tight leading-none group-hover:text-emerald-700 transition">
                            MTs NU 1 SIDAREJA
                        </span>
                        <span class="block text-xs font-semibold text-emerald-700 tracking-wider uppercase mt-1">
                            Ma'arif NU • MANUSASI Cilacap
                        </span>
                    </div>
                </a>

                <!-- Desktop Menu -->
                <nav class="hidden lg:flex items-center space-x-1 font-medium text-sm text-slate-700">
                    <a href="{{ route('home') }}"
                        class="px-3.5 py-2 rounded-lg hover:text-emerald-700 hover:bg-emerald-50 transition {{ request()->routeIs('home') ? 'text-emerald-700 font-semibold bg-emerald-50/80' : '' }}">
                        Beranda
                    </a>

                    <!-- Dropdown Profil -->
                    <div class="relative" @click.outside="profileDropdown = false">
                        <button @click="profileDropdown = !profileDropdown"
                            class="flex items-center gap-1.5 px-3.5 py-2 rounded-lg hover:text-emerald-700 hover:bg-emerald-50 transition {{ request()->is('profil*') ? 'text-emerald-700 font-semibold bg-emerald-50/80' : '' }}">
                            <span>Profil</span>
                            <i class="fa-solid fa-chevron-down text-xs transition duration-200"
                                :class="{ 'rotate-180': profileDropdown }"></i>
                        </button>
                        <div x-show="profileDropdown" x-transition.opacity.duration.200ms
                            class="absolute left-0 mt-2 w-56 bg-white rounded-xl shadow-xl border border-slate-100 py-2 z-50">
                            <a href="{{ route('profile.index') }}"
                                class="block px-4 py-2.5 text-sm hover:bg-emerald-50 hover:text-emerald-800 transition">Tentang
                                & Visi Misi</a>
                            <a href="{{ route('profile.teachers') }}"
                                class="block px-4 py-2.5 text-sm hover:bg-emerald-50 hover:text-emerald-800 transition">Guru
                                & Tenaga Kependidikan</a>
                            <a href="{{ route('profile.facilities') }}"
                                class="block px-4 py-2.5 text-sm hover:bg-emerald-50 hover:text-emerald-800 transition">Sarana
                                & Prasarana</a>
                            <a href="{{ route('profile.achievements') }}"
                                class="block px-4 py-2.5 text-sm hover:bg-emerald-50 hover:text-emerald-800 transition">Prestasi
                                Siswa</a>
                            <div class="border-t border-slate-100 my-1"></div>
                            <a href="{{ route('profile.boarding') }}"
                                class="block px-4 py-2.5 text-sm font-semibold text-emerald-700 hover:bg-emerald-50 transition">
                                <i class="fa-solid fa-mosque mr-1.5 text-amber-500"></i> Program Pesantren Mitra
                            </a>
                        </div>
                    </div>

                    <!-- Dropdown Berita & Informasi -->
                    <div class="relative" @click.outside="newsDropdown = false">
                        <button @click="newsDropdown = !newsDropdown"
                            class="flex items-center gap-1.5 px-3.5 py-2 rounded-lg hover:text-emerald-700 hover:bg-emerald-50 transition {{ request()->is('berita*') ? 'text-emerald-700 font-semibold bg-emerald-50/80' : '' }}">
                            <span>Informasi</span>
                            <i class="fa-solid fa-chevron-down text-xs transition duration-200"
                                :class="{ 'rotate-180': newsDropdown }"></i>
                        </button>
                        <div x-show="newsDropdown" x-transition.opacity.duration.200ms
                            class="absolute left-0 mt-2 w-52 bg-white rounded-xl shadow-xl border border-slate-100 py-2 z-50">
                            <a href="{{ route('posts.index') }}"
                                class="block px-4 py-2.5 text-sm hover:bg-emerald-50 hover:text-emerald-800 transition">Semua
                                Warta</a>
                            <a href="{{ route('posts.index', ['type' => 'news']) }}"
                                class="block px-4 py-2.5 text-sm hover:bg-emerald-50 hover:text-emerald-800 transition">Berita
                                Madrasah</a>
                            <a href="{{ route('posts.index', ['type' => 'announcement']) }}"
                                class="block px-4 py-2.5 text-sm hover:bg-emerald-50 hover:text-emerald-800 transition">Pengumuman</a>
                            <a href="{{ route('posts.index', ['type' => 'agenda']) }}"
                                class="block px-4 py-2.5 text-sm hover:bg-emerald-50 hover:text-emerald-800 transition">Agenda
                                Kegiatan</a>
                        </div>
                    </div>

                    <a href="{{ route('downloads.index') }}"
                        class="px-3.5 py-2 rounded-lg hover:text-emerald-700 hover:bg-emerald-50 transition {{ request()->routeIs('downloads*') ? 'text-emerald-700 font-semibold bg-emerald-50/80' : '' }}">
                        Unduhan
                    </a>

                    <a href="{{ route('gallery.index') }}"
                        class="px-3.5 py-2 rounded-lg hover:text-emerald-700 hover:bg-emerald-50 transition {{ request()->routeIs('gallery*') ? 'text-emerald-700 font-semibold bg-emerald-50/80' : '' }}">
                        Galeri
                    </a>

                    <a href="{{ route('ppdb.check') }}"
                        class="px-3.5 py-2 rounded-lg hover:text-emerald-700 hover:bg-emerald-50 transition {{ request()->routeIs('ppdb.check') ? 'text-emerald-700 font-semibold bg-emerald-50/80' : '' }}">
                        Cek Status PPDB
                    </a>
                </nav>

                <!-- CTA Button & Admin Link -->
                <div class="hidden lg:flex items-center gap-3">
                    <a href="{{ route('ppdb.index') }}"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-emerald-600 to-teal-700 text-white font-semibold text-sm shadow-md shadow-emerald-700/20 hover:from-emerald-700 hover:to-teal-800 hover:shadow-lg transition transform hover:-translate-y-0.5">
                        <i class="fa-solid fa-file-signature text-amber-300"></i>
                        <span>PPDB 2026/2027</span>
                    </a>
                    <a href="/admin" title="Login Admin"
                        class="w-10 h-10 rounded-full border border-slate-200 flex items-center justify-center text-slate-500 hover:text-emerald-700 hover:border-emerald-300 transition"
                        aria-label="Admin Portal">
                        <i class="fa-solid fa-lock text-xs"></i>
                    </a>
                </div>

                <!-- Mobile Hamburger Toggle -->
                <div class="flex items-center gap-2 lg:hidden">
                    <a href="{{ route('ppdb.index') }}"
                        class="px-3 py-1.5 rounded-full bg-emerald-600 text-white text-xs font-semibold">
                        PPDB
                    </a>
                    <button @click="mobileMenuOpen = !mobileMenuOpen"
                        class="w-10 h-10 rounded-lg flex items-center justify-center text-slate-700 hover:bg-slate-100 focus:outline-none"
                        aria-label="Toggle Menu">
                        <i class="fa-solid" :class="mobileMenuOpen ? 'fa-xmark text-xl' : 'fa-bars text-xl'"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer Menu -->
        <div x-show="mobileMenuOpen" x-transition
            class="lg:hidden bg-white border-b border-slate-200 px-4 pt-2 pb-6 space-y-2">
            <a href="{{ route('home') }}"
                class="block px-3 py-2 rounded-lg text-base font-medium text-slate-800 hover:bg-emerald-50">Beranda</a>
            <div class="px-3 py-1 text-xs font-semibold text-slate-400 uppercase tracking-wider">Profil</div>
            <a href="{{ route('profile.index') }}"
                class="block pl-6 pr-3 py-1.5 text-sm text-slate-700 hover:text-emerald-700">Tentang & Visi Misi</a>
            <a href="{{ route('profile.teachers') }}"
                class="block pl-6 pr-3 py-1.5 text-sm text-slate-700 hover:text-emerald-700">Guru & GTK</a>
            <a href="{{ route('profile.facilities') }}"
                class="block pl-6 pr-3 py-1.5 text-sm text-slate-700 hover:text-emerald-700">Sarana & Fasilitas</a>
            <a href="{{ route('profile.achievements') }}"
                class="block pl-6 pr-3 py-1.5 text-sm text-slate-700 hover:text-emerald-700">Prestasi</a>
            <a href="{{ route('profile.boarding') }}"
                class="block pl-6 pr-3 py-1.5 text-sm font-semibold text-emerald-700">Pesantren Mitra</a>

            <div class="px-3 py-1 text-xs font-semibold text-slate-400 uppercase tracking-wider mt-2">Informasi &
                Layanan</div>
            <a href="{{ route('posts.index') }}"
                class="block pl-6 pr-3 py-1.5 text-sm text-slate-700 hover:text-emerald-700">Warta & Berita</a>
            <a href="{{ route('downloads.index') }}"
                class="block pl-6 pr-3 py-1.5 text-sm text-slate-700 hover:text-emerald-700">Pusat Unduhan</a>
            <a href="{{ route('ppdb.check') }}"
                class="block pl-6 pr-3 py-1.5 text-sm text-slate-700 hover:text-emerald-700">Cek Status Seleksi PPDB</a>

            <div class="pt-4 border-t border-slate-100 flex flex-col gap-2">
                <a href="{{ route('ppdb.register') }}"
                    class="w-full text-center py-2.5 rounded-lg bg-emerald-600 text-white font-semibold text-sm">
                    Daftar Siswa Baru Sekarang
                </a>
                <a href="/admin"
                    class="w-full text-center py-2 rounded-lg bg-slate-100 text-slate-700 text-xs font-medium">
                    Portal Login Admin / Guru
                </a>
            </div>
        </div>
    </header>

    <!-- Content Body -->
    <main class="flex-grow">
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div
                    class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-lg"></i>
                        <span class="text-sm font-medium">{{ session('success') }}</span>
                    </div>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-exclamation text-red-600 text-lg"></i>
                        <span class="text-sm font-medium">{{ session('error') }}</span>
                    </div>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-300 pt-16 pb-8 border-t border-slate-800 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">

                <!-- Profil Singkat -->
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo.jpg') }}" alt="Logo LP Ma'arif NU MTs NU 1 Sidareja"
                            class="w-13 h-9 object-contain rounded-md shadow-sm bg-white p-0.5">
                        <div>
                            <span class="block font-bold text-white text-base leading-tight">MTs NU 1 SIDAREJA</span>
                            <span class="block text-xs text-emerald-400">LP Ma'arif NU Kab. Cilacap</span>
                        </div>
                    </div>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        Lembaga pendidikan madrasah terpadu yang memadukan keunggulan ilmu agama Islam Ahlussunnah Wal
                        Jama'ah, sains, teknologi, dan karakter luhur pesantren.
                    </p>
                    <div class="flex items-center gap-3 pt-2 text-slate-400">
                        <a href="#"
                            class="w-9 h-9 rounded-full bg-slate-800 flex items-center justify-center hover:bg-emerald-600 hover:text-white transition"><i
                                class="fa-brands fa-facebook-f text-sm"></i></a>
                        <a href="#"
                            class="w-9 h-9 rounded-full bg-slate-800 flex items-center justify-center hover:bg-emerald-600 hover:text-white transition"><i
                                class="fa-brands fa-instagram text-sm"></i></a>
                        <a href="#"
                            class="w-9 h-9 rounded-full bg-slate-800 flex items-center justify-center hover:bg-emerald-600 hover:text-white transition"><i
                                class="fa-brands fa-youtube text-sm"></i></a>
                        <a href="https://wa.me/6285726123456"
                            class="w-9 h-9 rounded-full bg-slate-800 flex items-center justify-center hover:bg-emerald-600 hover:text-white transition"><i
                                class="fa-brands fa-whatsapp text-sm"></i></a>
                    </div>
                </div>

                <!-- Tautan Cepat -->
                <div>
                    <h3
                        class="text-white font-semibold text-sm tracking-wider uppercase mb-4 border-l-4 border-emerald-500 pl-3">
                        Tautan Cepat</h3>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="{{ route('home') }}" class="hover:text-emerald-400 transition">Beranda</a></li>
                        <li><a href="{{ route('profile.index') }}" class="hover:text-emerald-400 transition">Visi, Misi
                                & Tujuan</a></li>
                        <li><a href="{{ route('profile.teachers') }}"
                                class="hover:text-emerald-400 transition">Direktori Guru & GTK</a></li>
                        <li><a href="{{ route('profile.achievements') }}"
                                class="hover:text-emerald-400 transition">Prestasi Siswa</a></li>
                        <li><a href="{{ route('profile.boarding') }}" class="hover:text-emerald-400 transition">Pondok
                                Pesantren Mitra</a></li>
                        <li><a href="{{ route('downloads.index') }}" class="hover:text-emerald-400 transition">Pusat
                                Unduhan & Brosur</a></li>
                    </ul>
                </div>

                <!-- Program Madrasah -->
                <div>
                    <h3
                        class="text-white font-semibold text-sm tracking-wider uppercase mb-4 border-l-4 border-emerald-500 pl-3">
                        Program Unggulan</h3>
                    <ul class="space-y-2.5 text-sm text-slate-400">
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-check text-emerald-500 text-xs mt-1"></i>
                            <span>Kelas Reguler (Kurikulum Kemenag & Merdeka)</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-check text-emerald-500 text-xs mt-1"></i>
                            <span>Kelas Full Day School</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-check text-emerald-500 text-xs mt-1"></i>
                            <span>Integrasi Pesantren (PP. Hidayatul Mubtadi-in)</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-check text-emerald-500 text-xs mt-1"></i>
                            <span>Integrasi Pesantren (PP. El-Firdaus)</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-check text-emerald-500 text-xs mt-1"></i>
                            <span>Tahfidz Juz 30 & Kajian Kitab Kuning</span>
                        </li>
                    </ul>
                </div>

                <!-- Kontak & Alamat -->
                <div>
                    <h3
                        class="text-white font-semibold text-sm tracking-wider uppercase mb-4 border-l-4 border-emerald-500 pl-3">
                        Kontak Madrasah</h3>
                    <ul class="space-y-3 text-sm text-slate-400">
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-location-dot text-emerald-400 mt-1"></i>
                            <span>Jl. Serbaguna RT. 001 / RW. 003, Sudagaran, Kec. Sidareja, Kab. Cilacap, Jawa Tengah
                                53261</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-phone text-emerald-400"></i>
                            <span>(0280) 5260111</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-brands fa-whatsapp text-emerald-400"></i>
                            <span>+62 857-2612-3456</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-envelope text-emerald-400"></i>
                            <span>mts.manusasi@gmail.com</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Copyright -->
            <div
                class="pt-8 border-t border-slate-800 text-center text-xs text-slate-500 flex flex-col sm:flex-row justify-between items-center gap-4">
                <div>
                    &copy; {{ date('Y') }} <strong>MTs Ma'arif NU 01 Sidareja</strong>. All rights reserved.
                </div>
                <div class="flex items-center gap-4">
                    <span>NPSN: 69788336</span>
                    <span>•</span>
                    <a href="/admin" class="hover:text-emerald-400 transition">Portal Admin CMS</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Floating Button -->
    <a href="https://wa.me/6285726123456?text=Assalamu'alaikum%20Admin%20MTs%20NU%201%20Sidareja,%20saya%20ingin%20bertanya%20seputar%20informasi%20madrasah%20dan%20PPDB."
        target="_blank"
        class="fixed bottom-6 right-6 z-40 bg-emerald-600 text-white w-14 h-14 rounded-full shadow-2xl flex items-center justify-center text-2xl hover:bg-emerald-500 hover:scale-110 transition duration-300 group"
        aria-label="Chat WhatsApp">
        <i class="fa-brands fa-whatsapp"></i>
        <span
            class="absolute right-16 bg-slate-900 text-white text-xs font-medium py-1.5 px-3 rounded-lg opacity-0 pointer-events-none group-hover:opacity-100 transition whitespace-nowrap shadow-lg">
            Hubungi Kami via WhatsApp
        </span>
    </a>

    @stack('scripts')
</body>

</html>