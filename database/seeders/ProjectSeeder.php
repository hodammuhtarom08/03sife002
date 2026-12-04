<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Sistem Informasi Akademik',
                'description' => 'Aplikasi berbasis web untuk mengelola data akademi...',
                'teknologi' => 'Laravel, MySQL',
                'image' => 'project1.jpg',
                'status' => 'selesai',
            ],
            [
                'title' => 'E-Commerce SEO Optimization',
                'description' => 'Aplikasi optimalisasi struktur heading dan indexin...',
                'teknologi' => 'JavaScript, React',
                'image' => 'project2.jpg',
                'status' => 'selesai',
            ],
            [
                'title' => 'Redesign Cover dan Branding',
                'description' => 'Deskripsi project 3',
                'teknologi' => 'Figma & Canva',
                'image' => 'project3.jpg',
                'status' => 'selesai',
            ],
            [
                'title' => 'Enterprise Resource Planning (ERP)',
                'description' => 'Sistem terintegrasi untuk mengelola operasional perusahaan mulai dari keuangan, pengadaan, hingga pelaporan manajemen secara real-time.',
                'teknologi' => 'Laravel, Vue.js, PostgreSQL',
                'image' => 'ERP.jpg',
                'status' => 'completed',
            ],
            [
                'title' => 'Human Resource Information System (HRIS)',
                'description' => 'Aplikasi manajemen SDM yang mencakup absensi online, pengajuan cuti, penilaian kinerja karyawan, serta penggajian otomatis.',
                'teknologi' => 'Laravel, Bootstrap, MySQL',
                'image' => 'HRIS.jpg',
                'status' => 'completed',
            ],
            [
                'title' => 'Supply Chain Management (SCM)',
                'description' => 'Platform pemantauan rantai pasok dari pemasok hingga distribusi ke pelanggan dengan fitur pelacakan pengiriman dan kontrol stok.',
                'teknologi' => 'PHP, CodeIgniter, MySQL',
                'image' => 'SCM.jpg',
                'status' => 'completed',
            ],
            [
                'title' => 'Warehouse Management System (WMS)',
                'description' => 'Sistem manajemen gudang berbasis barcode untuk pencatatan barang masuk, barang keluar, penempatan rak, dan stock opname.',
                'teknologi' => 'Laravel, Livewire, MySQL',
                'image' => 'WMS.jpg',
                'status' => 'active',
            ],
            [
                'title' => 'Portal Informasi Kampus UNPAM',
                'description' => 'Portal web informasi akademik, pengumuman kegiatan mahasiswa, jadwal perkuliahan, dan layanan administrasi kampus terpadu.',
                'teknologi' => 'Laravel, Tailwind CSS, MySQL',
                'image' => 'unpam.jpg',
                'status' => 'completed',
            ],
            [
                'title' => 'Aplikasi Monitoring Proyek & Keuangan',
                'description' => 'Dashboard monitoring progres proyek, alokasi anggaran, pencatatan transaksi kas, dan visualisasi laporan keuangan bulanan.',
                'teknologi' => 'React, Node.js, REST API',
                'image' => 'logo.png',
                'status' => 'active',
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}