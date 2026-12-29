<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\PpdbPeriod;
use App\Models\PpdbRegistration;
use Tests\TestCase;

class SchoolWebsiteTest extends TestCase
{
    public function test_homepage_is_accessible(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('MTs NU 1 SIDAREJA');
        $response->assertSee('PPDB Online');
    }

    public function test_profile_pages_are_accessible(): void
    {
        $this->get('/profil')->assertStatus(200)->assertSee('Visi Utama');
        $this->get('/profil/guru-staf')->assertStatus(200)->assertSee('Tenaga Kependidikan');
        $this->get('/profil/prestasi')->assertStatus(200)->assertSee('Prestasi Siswa');
        $this->get('/profil/fasilitas')->assertStatus(200)->assertSee('Prasarana Madrasah');
        $this->get('/profil/pesantren-boarding')->assertStatus(200)->assertSee('Pondok Pesantren');
    }

    public function test_posts_index_and_detail_are_accessible(): void
    {
        $post = Post::published()->first();
        if ($post) {
            $this->get('/berita')->assertStatus(200)->assertSee($post->title);
            $this->get('/berita/' . $post->slug)->assertStatus(200)->assertSee($post->title);
        }
    }

    public function test_downloads_page_is_accessible(): void
    {
        $this->get('/unduhan')->assertStatus(200)->assertSee('Pusat Unduhan');
    }

    public function test_ppdb_flow(): void
    {
        $this->get('/ppdb')->assertStatus(200)->assertSee('PPDB Online');
        $this->get('/ppdb/daftar')->assertStatus(200)->assertSee('Formulir Pendaftaran');

        // Test submission
        $payload = [
            'full_name' => 'Santri Baru Test',
            'nisn' => '0091234567',
            'gender' => 'L',
            'birth_place' => 'Cilacap',
            'birth_date' => '2012-01-01',
            'religion' => 'Islam',
            'address' => 'Sidareja, Cilacap',
            'school_origin' => 'MI Al-Huda Sidareja',
            'program_choice' => 'full_day',
            'parent_name' => 'Wali Santri',
            'parent_phone' => '081234567890',
        ];

        $postResponse = $this->post('/ppdb/daftar', $payload);
        $postResponse->assertRedirect();

        $registration = PpdbRegistration::where('nisn', '0091234567')->first();
        $this->assertNotNull($registration);

        // Check success page
        $this->get('/ppdb/sukses/' . $registration->registration_number)
            ->assertStatus(200)
            ->assertSee($registration->registration_number);

        // Check print page (full name is uppercase in print card)
        $this->get('/ppdb/cetak/' . $registration->registration_number)
            ->assertStatus(200)
            ->assertSee(strtoupper($registration->full_name));

        // Check status checking page
        $this->get('/ppdb/cek-status?search=' . $registration->registration_number)
            ->assertStatus(200)
            ->assertSee($registration->full_name);
    }
}
