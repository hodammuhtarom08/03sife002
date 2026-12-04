<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CompanyContentSeeder extends Seeder
{
    public function run(): void
    {
        if (CompanyProfile::count() === 0) {
            CompanyProfile::create([
                'company_name' => 'PT Digital Solusi Nusantara',
                'tagline' => 'Solusi Teknologi & Pengembangan Web Terpercaya',
                'description' => 'Perusahaan yang bergerak di bidang pengembangan perangkat lunak, sistem informasi perusahaan, dan konsultasi transformasi digital.',
                'vision' => 'Menjadi mitra teknologi terdepan bagi bisnis di Indonesia.',
                'mission' => 'Menghadirkan solusi digital yang inovatif, aman, dan mudah digunakan.',
                'email' => 'info@digitalsolusi.id',
                'phone' => '081234567890',
                'address' => 'Jl. Raya Serpong No. 10, Tangerang Selatan',
                'logo' => 'logo.png',
            ]);
        }

        if (Article::count() === 0) {
            Article::create([
                'title' => 'Pentingnya Digitalisasi Proses Bisnis di Era Modern',
                'category' => 'Teknologi',
                'content' => 'Transformasi digital membantu perusahaan meningkatkan efisiensi operasional, mempercepat pelaporan, dan mengurangi kesalahan pencatatan manual.',
                'image' => 'Website berbasis Laravel.jpg',
                'status' => 'published',
            ]);
            Article::create([
                'title' => 'Tips Memilih Sistem ERP untuk UMKM dan Perusahaan Berkembang',
                'category' => 'Bisnis',
                'content' => 'Pemilihan sistem ERP harus disesuaikan dengan kebutuhan modul keuangan, gudang, dan SDM agar implementasi berjalan efektif.',
                'image' => 'Dashboard Page UMKM.png',
                'status' => 'published',
            ]);
        }

        if (Product::count() === 0) {
            Product::create([
                'name' => 'Pembuatan Website Company Profile',
                'category' => 'Jasa Web',
                'price' => 3500000,
                'description' => 'Layanan pembuatan website company profile responsif dengan panel admin Laravel untuk pengelolaan konten.',
                'image' => 'Website Company Profile.webp',
                'status' => 'active',
            ]);
            Product::create([
                'name' => 'Sistem Manajemen Gudang (WMS)',
                'category' => 'Aplikasi Enterprise',
                'price' => 12000000,
                'description' => 'Aplikasi pengelolaan stok, barang masuk/keluar, dan laporan inventaris secara real-time.',
                'image' => 'Sistem WMS.jpg',
                'status' => 'active',
            ]);
        }

        if (Gallery::count() === 0) {
            Gallery::create([
                'title' => 'Implementasi Sistem Akademik Kampus',
                'category' => 'Kegiatan',
                'description' => 'Dokumentasi implementasi dan pelatihan sistem informasi akademik.',
                'image' => 'Sistem Informasi Akademik.png',
            ]);
            Gallery::create([
                'title' => 'Workshop IoT ESP32 & Arduino',
                'category' => 'Workshop',
                'description' => 'Kegiatan pelatihan pengembangan perangkat IoT berbasis ESP32 dan Arduino.',
                'image' => 'ESP32 & Arduino.PNG',
            ]);
        }
    }
}
