<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Post;
use App\Models\Teacher;
use App\Models\Achievement;
use App\Models\Facility;
use App\Models\Banner;
use App\Models\PpdbPeriod;
use App\Models\Download;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles & Super Admin User
        $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin']);
        $humasRole = Role::firstOrCreate(['name' => 'Humas']);
        $ppdbRole = Role::firstOrCreate(['name' => 'Panitia PPDB']);

        $admin = User::firstOrCreate(
            ['email' => 'admin@mtsnu1sdr.sch.id'],
            [
                'name' => 'Administrator MTs NU 1 Sidareja',
                'password' => Hash::make('admin12345'),
            ]
        );
        $admin->assignRole($superAdminRole);

        // 2. Site Settings
        $settings = [
            // General
            ['key' => 'school_name', 'value' => 'MTs Ma\'arif NU 01 Sidareja', 'group' => 'general'],
            ['key' => 'school_nickname', 'value' => 'MANUSASI', 'group' => 'general'],
            ['key' => 'school_npsn', 'value' => '69788336', 'group' => 'general'],
            ['key' => 'school_foundation', 'value' => 'LP Ma\'arif NU & Yayasan Hidayatul Mubtadiin', 'group' => 'general'],
            ['key' => 'school_tagline', 'value' => 'Unggul dalam Prestasi, Santun dalam Budi Pekerti, Teguh Berhaluan Ahlussunnah Wal Jama\'ah', 'group' => 'general'],
            ['key' => 'admin_theme_color', 'value' => 'Emerald', 'group' => 'general'],
            
            // Contact
            ['key' => 'school_address', 'value' => 'Jl. Serbaguna RT. 001 / RW. 003, Desa Sudagaran, Kec. Sidareja, Kab. Cilacap, Jawa Tengah 53261', 'group' => 'contact'],
            ['key' => 'school_phone', 'value' => '(0280) 5260111', 'group' => 'contact'],
            ['key' => 'school_email', 'value' => 'mts.manusasi@gmail.com', 'group' => 'contact'],
            ['key' => 'school_whatsapp', 'value' => '6285726123456', 'group' => 'contact'],
            
            // Social Media
            ['key' => 'social_facebook', 'value' => 'https://facebook.com/mtsnu1sidareja', 'group' => 'social'],
            ['key' => 'social_instagram', 'value' => 'https://instagram.com/mtsnu1sidareja', 'group' => 'social'],
            ['key' => 'social_youtube', 'value' => 'https://youtube.com/@mtsmaarifnu01sidareja', 'group' => 'social'],
            ['key' => 'social_tiktok', 'value' => 'https://tiktok.com/@mtsnu1sidareja', 'group' => 'social'],

            // Headmaster
            ['key' => 'headmaster_name', 'value' => 'Drs. H. Masruri, M.Pd.I.', 'group' => 'headmaster'],
            ['key' => 'headmaster_speech', 'value' => 'Assalamu’alaikum Warahmatullahi Wabarakatuh. Puji syukur ke hadirat Allah SWT, shalawat serta salam semoga tercurah kepada Baginda Nabi Muhammad SAW. Selamat datang di portal resmi MTs Ma\'arif NU 01 Sidareja (MANUSASI). Sebagai institusi madrasah di bawah naungan LP Ma\'arif NU dan Yayasan Hidayatul Mubtadiin, kami berkomitmen menyajikan pendidikan terpadu yang memadukan keunggulan akademik, literasi teknologi, dan akhlakul karimah berbasis pesantren. Melalui website ini, kami berharap dapat mempererat silaturahmi dengan segenap keluarga besar madrasah, wali murid, alumni, dan masyarakat luas. Wassalamu’alaikum Warahmatullahi Wabarakatuh.', 'group' => 'headmaster'],

            // Profile
            ['key' => 'vision', 'value' => 'Terwujudnya Generasi Muslim yang Beriman, Bertaqwa, Unggul dalam Prestasi Akademik & Sains, Terampil, serta Berakhlakul Karimah Berhaluan Ahlussunnah Wal Jama\'ah An-Nahdliyyah.', 'group' => 'profile'],
            ['key' => 'mission', 'value' => "1. Menumbuhkembangkan pengamalan ajaran Islam Ahlussunnah wal Jama'ah An-Nahdliyyah dalam kehidupan sehari-hari.\n2. Melaksanakan pembelajaran yang inovatif, variatif, dan memanfaatkan media digital berbasis teknologi informasi.\n3. Membimbing peserta didik mengembangkan potensi bakat, minat, sains, seni, dan olahraga hingga meraih prestasi tingkat kabupaten hingga nasional.\n4. Menyelenggarakan program terpadu dengan pesantren mitra (PP. Hidayatul Mubtadi-in & PP. El-Firdaus) untuk pembinaan tahfidz Al-Qur'an dan kitab kuning.\n5. Menumbuhkan budaya disiplin, peduli sesama, dan cinta lingkungan.", 'group' => 'profile'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(['key' => $setting['key']], $setting);
        }

        // 3. Categories
        $categories = [
            ['name' => 'Warta Madrasah', 'slug' => 'warta-madrasah', 'description' => 'Berita terkini seputar aktivitas dan agenda madrasah.'],
            ['name' => 'Prestasi & Karya', 'slug' => 'prestasi-dan-karya', 'description' => 'Dokumentasi prestasi siswa, guru, dan karya inovatif.'],
            ['name' => 'Kesiswaan & Ekstrakurikuler', 'slug' => 'kesiswaan-dan-ekstrakurikuler', 'description' => 'Aktivitas IPNU-IPPNU, Pramuka, Hadroh, dan keagamaan.'],
            ['name' => 'Pengumuman Resmi', 'slug' => 'pengumuman-resmi', 'description' => 'Pengumuman resmi dari madrasah untuk siswa dan wali murid.'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        $wartaCat = Category::where('slug', 'warta-madrasah')->first();
        $prestasiCat = Category::where('slug', 'prestasi-dan-karya')->first();
        $kesiswaanCat = Category::where('slug', 'kesiswaan-dan-ekstrakurikuler')->first();
        $pengumumanCat = Category::where('slug', 'pengumuman-resmi')->first();

        // 4. Sample Posts
        $posts = [
            [
                'title' => 'Peringatan Harlah LP Ma\'arif NU dan Gebyar Sholawat di MTs Ma\'arif NU 01 Sidareja',
                'slug' => 'peringatan-harlah-lp-maarif-nu-dan-gebyar-sholawat',
                'excerpt' => 'Kemeriahan peringatan Harlah LP Ma\'arif NU dirangkai dengan gebyar sholawat bersama seluruh civitas akademika dan santri pondok pesantren.',
                'content' => '<p>Sidareja — Dalam rangka memperingati Hari Lahir LP Ma\'arif NU, MTs Ma\'arif NU 01 Sidareja menyelenggarakan rangkaian kegiatan keagamaan dan gebyar sholawat yang berlangsung khidmat dan meriah di halaman madrasah.</p><p>Kegiatan ini dihadiri oleh jajaran pengurus Yayasan Hidayatul Mubtadiin, para kiai pimpinan pondok pesantren mitra, seluruh dewan guru, staf, serta ratusan siswa dan santri. Kepala madrasah menyampaikan apresiasi tinggi atas semangat kebersamaan dan dedikasi seluruh panitia.</p>',
                'category_id' => $wartaCat->id,
                'author_id' => $admin->id,
                'type' => 'news',
                'status' => 'published',
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Siswa MTs NU 01 Sidareja Raih Juara 1 Kompetisi Sains Madrasah (KSM) Tingkat Kabupaten Cilacap',
                'slug' => 'siswa-mts-nu-01-sidareja-raih-juara-1-ksm-kabupaten-cilacap',
                'excerpt' => 'Prestasi membanggakan kembali ditorehkan oleh kontingen MTs Ma\'arif NU 01 Sidareja dalam ajang KSM tingkat Kabupaten.',
                'content' => '<p>Alhamdulillah, puji syukur ke hadirat Allah SWT, ananda siswa MTs Ma\'arif NU 01 Sidareja berhasil meraih Juara 1 pada cabang Matematika Terintegrasi dalam ajang bergengsi Kompetisi Sains Madrasah (KSM) tingkat Kabupaten Cilacap.</p><p>Hasil ini mengantarkan kontingen MANUSASI melaju mewakili Kabupaten Cilacap ke tingkat Provinsi Jawa Tengah. Selamat dan terima kasih kepada para guru pembimbing atas dedikasinya.</p>',
                'category_id' => $prestasiCat->id,
                'author_id' => $admin->id,
                'type' => 'news',
                'status' => 'published',
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Sosialisasi Pemanfaatan Platform Digital dan Laboratorium Komputer untuk Asesmen Madrasah',
                'slug' => 'sosialisasi-pemanfaatan-platform-digital-asesmen-madrasah',
                'excerpt' => 'MTs NU 01 Sidareja terus memperkuat kesiapan infrastruktur IT guna mendukung pembelajaran dan ujian digital modern.',
                'content' => '<p>Sebagai wujud transformasi digital madrasah, tim IT MTs Ma\'arif NU 01 Sidareja melaksanakan sosialisasi pemanfaatan platform pembelajaran daring serta kesiapan sarana laboratorium komputer berkapasitas tinggi untuk menyambut Asesmen Madrasah.</p>',
                'category_id' => $wartaCat->id,
                'author_id' => $admin->id,
                'type' => 'article',
                'status' => 'published',
                'published_at' => now()->subDays(10),
            ],
            [
                'title' => 'Pengumuman Pelaksanaan Ujian Penilaian Akhir Semester (PAS) Genap',
                'slug' => 'pengumuman-pelaksanaan-ujian-pas-genap',
                'excerpt' => 'Diberitahukan kepada seluruh siswa kelas VII, VIII, dan IX mengenai jadwal dan tata tertib pelaksanaan PAS.',
                'content' => '<p>Diberitahukan dengan hormat kepada seluruh wali murid dan siswa MTs Ma\'arif NU 01 Sidareja bahwa Penilaian Akhir Semester (PAS) Genap akan dilaksanakan mulai hari Senin pekan depan. Diharapkan seluruh siswa mempersiapkan diri dengan belajar giat dan menyelesaikan seluruh administrasi terkait.</p>',
                'category_id' => $pengumumanCat->id,
                'author_id' => $admin->id,
                'type' => 'announcement',
                'status' => 'published',
                'published_at' => now()->subDays(1),
            ],
            [
                'title' => 'Peringatan Isra Mi\'raj Nabi Muhammad SAW & Khataman Juz \'Amma',
                'slug' => 'peringatan-isra-miraj-dan-khataman-juz-amma',
                'excerpt' => 'Agenda rutin peringatan hari besar Islam dan khataman hafalan Al-Qur\'an Juz 30 siswa kelas Full Day School.',
                'content' => '<p>Kegiatan peringatan Isra Mi\'raj Nabi Muhammad SAW dirangkaikan dengan wisuda tahfidz Juz 30 program Full Day School dan program terpadu pesantren.</p>',
                'category_id' => $kesiswaanCat->id,
                'author_id' => $admin->id,
                'type' => 'agenda',
                'status' => 'published',
                'published_at' => now(),
                'event_date' => now()->addDays(7),
                'event_location' => 'Aula Serbaguna MTs NU 01 Sidareja',
            ],
        ];

        foreach ($posts as $postData) {
            Post::firstOrCreate(['slug' => $postData['slug']], $postData);
        }

        // 5. Teachers & Staff
        $teachers = [
            [
                'name' => 'Drs. H. Masruri, M.Pd.I.',
                'position' => 'Kepala Madrasah',
                'subject' => 'Pendidikan Agama Islam',
                'type' => 'guru',
                'order' => 1,
                'nip' => '197005122000031001',
            ],
            [
                'name' => 'K.H. Ahmad Subhan, S.Pd.I.',
                'position' => 'Waka Kurikulum',
                'subject' => 'Fiqih & Ushul Fiqih',
                'type' => 'guru',
                'order' => 2,
                'nip' => '197508102005011003',
            ],
            [
                'name' => 'Siti Nurjanah, S.Pd., M.Si.',
                'position' => 'Waka Kesiswaan',
                'subject' => 'Matematika',
                'type' => 'guru',
                'order' => 3,
                'nip' => '198203152009012010',
            ],
            [
                'name' => 'Muhammad Nur Hidayat, S.Hum.',
                'position' => 'Waka Humas & Keagamaan',
                'subject' => 'Bahasa Arab & Ke-NU-an',
                'type' => 'guru',
                'order' => 4,
            ],
            [
                'name' => 'Tri Wahyuni, S.Kom.',
                'position' => 'Koordinator Lab IT & Pembina Ekstra IT',
                'subject' => 'Informatika',
                'type' => 'guru',
                'order' => 5,
            ],
            [
                'name' => 'Bambang Supriyanto, S.Pd.',
                'position' => 'Waka Sarana & Prasarana',
                'subject' => 'PJOK',
                'type' => 'guru',
                'order' => 6,
            ],
            [
                'name' => 'Nurul Hidayati, S.E.',
                'position' => 'Kepala Tata Usaha (TU)',
                'subject' => null,
                'type' => 'staf',
                'order' => 7,
            ],
        ];

        foreach ($teachers as $t) {
            Teacher::firstOrCreate(['name' => $t['name']], $t);
        }

        // 6. Achievements
        $achievements = [
            [
                'title' => 'Kompetisi Sains Madrasah (KSM) Matematika Terintegrasi',
                'student_name' => 'Ahmad Raihan Zaidan',
                'category' => 'akademik',
                'level' => 'kabupaten',
                'year' => 2026,
                'rank' => 'Juara 1',
                'organizer' => 'Kementerian Agama Kab. Cilacap',
                'description' => 'Meraih medali emas dan mewakili Cilacap ke tingkat Provinsi Jawa Tengah.',
            ],
            [
                'title' => 'Musabaqah Tilawatil Qur\'an (MTQ) Tingkat Pelajar',
                'student_name' => 'Fatimah Az-Zahra',
                'category' => 'non_akademik',
                'level' => 'kabupaten',
                'year' => 2026,
                'rank' => 'Juara 2',
                'organizer' => 'LPTQ Cilacap',
                'description' => 'Kategori Tilawah Putri Tingkat MTs/SMP.',
            ],
            [
                'title' => 'Festival Rebana & Hadroh Pelajar An-Nahdliyyah',
                'student_name' => 'Grup Hadroh Ash-Shofa MANUSASI',
                'category' => 'non_akademik',
                'level' => 'kabupaten',
                'year' => 2025,
                'rank' => 'Juara 1',
                'organizer' => 'PC IPNU-IPPNU Kabupaten Cilacap',
                'description' => 'Penampilan terbaik kategori Hadroh Klasik & Modern.',
            ],
        ];

        foreach ($achievements as $ach) {
            Achievement::firstOrCreate(['title' => $ach['title']], $ach);
        }

        // 7. Facilities
        $facilities = [
            ['name' => 'Ruang Kelas Representatif & Ber-AC', 'total_units' => 12, 'description' => 'Dilengkapi proyektor LCD, ventilasi nyaman, dan sarana multimedia interaktif.'],
            ['name' => 'Laboratorium Komputer & CBT Center', 'total_units' => 2, 'description' => 'Dilengkapi 60 unit PC modern dengan koneksi internet fiber optic kecepatan tinggi.'],
            ['name' => 'Masjid / Musholla Madrasah', 'total_units' => 1, 'description' => 'Pusat ibadah harian, sholat dhuha, dhuhur berjamaah, dan pembinaan tahsin Al-Qur\'an.'],
            ['name' => 'Perpustakaan Digital & Konvensional', 'total_units' => 1, 'description' => 'Menyediakan ribuan koleksi buku teks, ensiklopedia, kitab kuning, serta pojok baca digital.'],
            ['name' => 'Lapangan Olahraga & Upacara Serbaguna', 'total_units' => 1, 'description' => 'Fasilitas basket, voli, futsal, dan sarana latihan Pramuka serta IPNU-IPPNU.'],
        ];

        foreach ($facilities as $fac) {
            Facility::firstOrCreate(['name' => $fac['name']], $fac);
        }

        // 8. Banners
        $banners = [
            [
                'title' => 'Selamat Datang di MTs Ma\'arif NU 01 Sidareja',
                'subtitle' => 'Mencetak Generasi Berakhlakul Karimah, Cerdas, dan Berhaluan Ahlussunnah Wal Jama\'ah',
                'image' => 'banners/banner-1.jpg',
                'button_text' => 'Jelajahi Profil Madrasah',
                'button_url' => '/profil',
                'order' => 1,
            ],
            [
                'title' => 'Penerimaan Peserta Didik Baru (PPDB) T.P 2026/2027',
                'subtitle' => 'Pilihan Program Reguler, Full Day School, dan Terpadu Pondok Pesantren',
                'image' => 'banners/banner-2.jpg',
                'button_text' => 'Daftar Online Sekarang',
                'button_url' => '/ppdb',
                'order' => 2,
            ],
        ];

        foreach ($banners as $ban) {
            Banner::firstOrCreate(['title' => $ban['title']], $ban);
        }

        // 9. PPDB Period
        $period = PpdbPeriod::firstOrCreate(
            ['name' => 'PPDB T.P 2026/2027 - Gelombang 1'],
            [
                'academic_year' => '2026/2027',
                'start_date' => now()->startOfYear(),
                'end_date' => now()->startOfYear()->addMonths(6),
                'announcement_date' => now()->startOfYear()->addMonths(7),
                'quota' => 160,
                'is_active' => true,
                'description' => "Persyaratan Pendaftaran:\n1. Mengisi formulir online/offline.\n2. Fotokopi Kartu Keluarga (KK).\n3. Fotokopi Akta Kelahiran.\n4. Fotokopi Ijazah/Surat Keterangan Lulus (SKL) SD/MI.\n5. Pas foto ukuran 3x4 (3 lembar).\n\nPilihan Program:\n- Program Reguler\n- Program Full Day School\n- Program Boarding / Pesantren (Kerjasama PP. Hidayatul Mubtadi-in & PP. El-Firdaus)",
            ]
        );

        // 10. Downloads
        $downloads = [
            ['title' => 'Brosur Informasi PPDB T.P 2026/2027 (PDF)', 'file_path' => 'downloads/brosur-ppdb.pdf', 'file_size' => '2.4 MB', 'category' => 'PPDB'],
            ['title' => 'Kalender Akademik Madrasah Semester Genap', 'file_path' => 'downloads/kalender-akademik.pdf', 'file_size' => '1.1 MB', 'category' => 'Kalender Pendidikan'],
            ['title' => 'Tata Tertib & Buku Panduan Peserta Didik Baru', 'file_path' => 'downloads/tata-tertib-siswa.pdf', 'file_size' => '850 KB', 'category' => 'Umum'],
        ];

        foreach ($downloads as $dl) {
            Download::firstOrCreate(['title' => $dl['title']], $dl);
        }

        // 11. Galleries
        \App\Models\Gallery::firstOrCreate(
            ['slug' => 'harlah-maarif-nu-sidareja'],
            [
                'title' => 'Peringatan Harlah LP Ma\'arif NU dan Gebyar Sholawat Santri',
                'description' => 'Dokumentasi kegiatan peringatan Harlah LP Ma\'arif NU ke-95 di MTs Ma\'arif NU 01 Sidareja.',
                'event_date' => now()->subDays(5),
            ]
        );
    }
}
