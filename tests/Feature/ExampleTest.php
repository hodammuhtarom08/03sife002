<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_home_page_returns_successful_response(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('UNPAM - Profile Mahasiswa');
        $response->assertSee('Home');
        $response->assertSee('Profile');
        $response->assertSee('Project');
        $response->assertSee('About');
    }

    public function test_about_page_returns_successful_response(): void
    {
        $response = $this->get('/about');
        $response->assertStatus(200);
        $response->assertSee('Tentang Aplikasi');
        $response->assertSee('Aplikasi ini dikembangkan sebagai materi praktikum rekayasa web prodi S1 UNPAM');
    }

    public function test_profile_page_returns_successful_response(): void
    {
        $response = $this->get('/profile');
        $response->assertStatus(200);
        $response->assertSee('123456789');
        $response->assertSee('Sistem Informasi');
        $response->assertSee('Universitas Pamulang');
        $response->assertSee('Aktif');
    }

    public function test_project_page_returns_successful_response(): void
    {
        $response = $this->get('/project');
        $response->assertStatus(200);
        $response->assertSee('Portofolio Project');
        $response->assertSee('Sistem Informasi Akademik');
        $response->assertSee('E-Commerce SEO Optimization');
        $response->assertSee('Redesign Cover dan Branding');
    }

    public function test_project_detail_page_returns_successful_response(): void
    {
        $response = $this->get('/project/1');
        $response->assertStatus(200);
        $response->assertSee('Sistem Informasi Akademik');
    }
}
