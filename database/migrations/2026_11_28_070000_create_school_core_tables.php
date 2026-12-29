<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Kategori Konten
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. Postingan (Berita, Artikel, Pengumuman, Agenda)
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->longText('content');
            $table->string('featured_image')->nullable();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('type', ['news', 'article', 'announcement', 'agenda'])->default('news');
            $table->enum('status', ['draft', 'published', 'archived'])->default('published');
            $table->timestamp('published_at')->nullable();
            $table->date('event_date')->nullable();
            $table->string('event_location')->nullable();
            $table->unsignedBigInteger('views_count')->default(0);
            $table->timestamps();
        });

        // 3. Guru & Tenaga Kependidikan (GTK)
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nip')->nullable();
            $table->string('nuptk')->nullable();
            $table->string('position'); // Kepala Madrasah, Waka, Guru Fiqih, Staf TU
            $table->string('subject')->nullable();
            $table->enum('type', ['guru', 'staf'])->default('guru');
            $table->string('photo')->nullable();
            $table->string('phone')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 4. Prestasi Siswa & Madrasah
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('student_name')->nullable();
            $table->enum('category', ['akademik', 'non_akademik'])->default('akademik');
            $table->enum('level', ['kecamatan', 'kabupaten', 'provinsi', 'nasional', 'internasional'])->default('kabupaten');
            $table->integer('year');
            $table->string('rank'); // Juara 1, Juara Harapan 1, Medali Perunggu
            $table->string('organizer')->nullable();
            $table->string('photo')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 5. Sarana & Prasarana / Fasilitas
        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('photo')->nullable();
            $table->text('description')->nullable();
            $table->integer('total_units')->default(1);
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        // 6. Galeri Foto & Kegiatan
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('cover_image')->nullable();
            $table->date('event_date')->nullable();
            $table->timestamps();
        });

        Schema::create('gallery_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gallery_id')->constrained('galleries')->cascadeOnDelete();
            $table->string('image_path');
            $table->string('caption')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        // 7. Pusat Unduhan (Downloads)
        Schema::create('downloads', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('file_path');
            $table->string('file_size')->nullable();
            $table->string('category')->default('Umum');
            $table->integer('download_count')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 8. Slider Banner Beranda
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('image');
            $table->string('button_text')->nullable();
            $table->string('button_url')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 9. PPDB: Periode / Gelombang Pendaftaran
        Schema::create('ppdb_periods', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // misal: PPDB 2026/2027 Gelombang 1
            $table->string('academic_year'); // 2026/2027
            $table->date('start_date');
            $table->date('end_date');
            $table->date('announcement_date')->nullable();
            $table->integer('quota')->default(120);
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 10. PPDB: Data Pendaftar
        Schema::create('ppdb_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('period_id')->constrained('ppdb_periods')->cascadeOnDelete();
            $table->string('registration_number')->unique();
            $table->string('full_name');
            $table->string('nisn')->index();
            $table->string('nik')->nullable();
            $table->enum('gender', ['L', 'P']);
            $table->string('birth_place');
            $table->date('birth_date');
            $table->string('religion')->default('Islam');
            $table->text('address');
            $table->string('school_origin');
            $table->enum('program_choice', ['reguler', 'full_day', 'pesantren'])->default('reguler');
            $table->string('parent_name');
            $table->string('parent_phone');
            $table->string('parent_job')->nullable();
            $table->text('parent_address')->nullable();
            $table->string('file_kk')->nullable();
            $table->string('file_akta')->nullable();
            $table->string('file_raport')->nullable();
            $table->enum('status', ['pending', 'verified', 'accepted', 'reserved', 'rejected'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });

        // 11. Pengaturan Situs (Site Settings)
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->longText('value')->nullable();
            $table->string('group')->default('general');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
        Schema::dropIfExists('ppdb_registrations');
        Schema::dropIfExists('ppdb_periods');
        Schema::dropIfExists('banners');
        Schema::dropIfExists('downloads');
        Schema::dropIfExists('gallery_items');
        Schema::dropIfExists('galleries');
        Schema::dropIfExists('facilities');
        Schema::dropIfExists('achievements');
        Schema::dropIfExists('teachers');
        Schema::dropIfExists('posts');
        Schema::dropIfExists('categories');
    }
};
