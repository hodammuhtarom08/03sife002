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
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}