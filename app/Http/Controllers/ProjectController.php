<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProjectController extends Controller
{
    private function getFallbackProjects()
    {
        return [
            (object) [
                'id' => 1,
                'title' => 'Sistem Informasi Akademik',
                'description' => 'Aplikasi berbasis web untuk mengelola data akademi...',
                'teknologi' => 'Laravel, MySQL',
                'image' => 'project1.jpg',
                'status' => 'selesai',
                'created_at' => '15 Okt 2026'
            ],
            (object) [
                'id' => 2,
                'title' => 'E-Commerce SEO Optimization',
                'description' => 'Aplikasi optimalisasi struktur heading dan indexin...',
                'teknologi' => 'JavaScript, React',
                'image' => 'project2.jpg',
                'status' => 'selesai',
                'created_at' => '15 Okt 2026'
            ],
            (object) [
                'id' => 3,
                'title' => 'Redesign Cover dan Branding',
                'description' => 'Deskripsi project 3',
                'teknologi' => 'Figma & Canva',
                'image' => 'project3.jpg',
                'status' => 'selesai',
                'created_at' => '15 Okt 2026'
            ]
        ];
    }

    public function index()
    {
        try {
            $projects = Project::take(3)->get();
            if ($projects->isEmpty()) {
                $projects = collect($this->getFallbackProjects());
            }
        } catch (\Throwable $e) {
            Log::error('Gagal mengambil data project: ' . $e->getMessage());
            $projects = collect($this->getFallbackProjects());
        }

        return view('page.project', compact('projects'));
    }

    public function show($id)
    {
        if (!ctype_digit((string) $id)) {
            abort(404);
        }

        try {
            $project = Project::find((int) $id);
            if (!$project) {
                $project = collect($this->getFallbackProjects())->firstWhere('id', (int) $id);
            }
        } catch (\Throwable $e) {
            Log::error('Gagal mengambil detail project id=' . $id . ': ' . $e->getMessage());
            $project = collect($this->getFallbackProjects())->firstWhere('id', (int) $id);
        }

        if (!$project) {
            abort(404);
        }

        return view('page.project-detail', compact('project'));
    }
}