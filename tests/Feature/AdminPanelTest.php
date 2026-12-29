<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    public function test_admin_login_page_is_accessible(): void
    {
        $response = $this->get('/admin/login');
        $response->assertStatus(200);
        $response->assertSee('MTs NU 1 SIDAREJA');
    }

    public function test_admin_dashboard_renders_with_widgets_when_authenticated(): void
    {
        $admin = User::where('email', 'admin@mtsnu1sdr.sch.id')->first();
        if ($admin) {
            $response = $this->actingAs($admin)->get('/admin');
            $response->assertStatus(200);
            $response->assertSee('MTs NU 1 SIDAREJA');
            $response->assertSee('PPDB Online');
            $response->assertSee('Konten &amp; Publikasi', false);
        }
    }
}
