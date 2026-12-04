<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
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
                'image' => 'Sistem Informasi Akademik.png',
                'status' => 'selesai',
                'created_at' => '15 Okt 2026'
            ],
            (object) [
                'id' => 2,
                'title' => 'E-Commerce SEO Optimization',
                'description' => 'Aplikasi optimalisasi struktur heading dan indexin...',
                'teknologi' => 'JavaScript, React',
                'image' => 'E-Commerce.webp',
                'status' => 'selesai',
                'created_at' => '15 Okt 2026'
            ],
            (object) [
                'id' => 3,
                'title' => 'Redesign Cover dan Branding',
                'description' => 'Deskripsi project 3',
                'teknologi' => 'Figma & Canva',
                'image' => 'Design Cover.avif',
                'status' => 'selesai',
                'created_at' => '15 Okt 2026'
            ],
            (object) [
                'id' => 4,
                'title' => 'Enterprise Resource Planning (ERP)',
                'description' => 'Sistem terintegrasi untuk mengelola operasional perusahaan mulai dari keuangan, pengadaan, hingga pelaporan manajemen secara real-time.',
                'teknologi' => 'Laravel, Vue.js, PostgreSQL',
                'image' => 'Dashboard Page UMKM.png',
                'status' => 'completed',
                'created_at' => '20 Okt 2026'
            ],
            (object) [
                'id' => 5,
                'title' => 'Human Resource Information System (HRIS)',
                'description' => 'Aplikasi manajemen SDM yang mencakup absensi online, pengajuan cuti, penilaian kinerja karyawan, serta penggajian otomatis.',
                'teknologi' => 'Laravel, Bootstrap, MySQL',
                'image' => 'Database Akademik.png',
                'status' => 'completed',
                'created_at' => '25 Okt 2026'
            ],
            (object) [
                'id' => 6,
                'title' => 'Supply Chain Management (SCM)',
                'description' => 'Platform pemantauan rantai pasok dari pemasok hingga distribusi ke pelanggan dengan fitur pelacakan pengiriman dan kontrol stok.',
                'teknologi' => 'PHP, CodeIgniter, MySQL',
                'image' => 'Website Company Profile.webp',
                'status' => 'completed',
                'created_at' => '02 Nov 2026'
            ],
            (object) [
                'id' => 7,
                'title' => 'Warehouse Management System (WMS)',
                'description' => 'Sistem manajemen gudang berbasis barcode untuk pencatatan barang masuk, barang keluar, penempatan rak, dan stock opname.',
                'teknologi' => 'Laravel, Livewire, MySQL',
                'image' => 'Sistem WMS.jpg',
                'status' => 'active',
                'created_at' => '10 Nov 2026'
            ],
            (object) [
                'id' => 8,
                'title' => 'Portal Informasi Kampus UNPAM',
                'description' => 'Portal web informasi akademik, pengumuman kegiatan mahasiswa, jadwal perkuliahan, dan layanan administrasi kampus terpadu.',
                'teknologi' => 'Laravel, Tailwind CSS, MySQL',
                'image' => 'unpam.jpg',
                'status' => 'completed',
                'created_at' => '18 Nov 2026'
            ],
            (object) [
                'id' => 9,
                'title' => 'Aplikasi Monitoring Proyek & Keuangan',
                'description' => 'Dashboard monitoring progres proyek, alokasi anggaran, pencatatan transaksi kas, dan visualisasi laporan keuangan bulanan.',
                'teknologi' => 'React, Node.js, REST API',
                'image' => 'Website berbasis Laravel.jpg',
                'status' => 'active',
                'created_at' => '25 Nov 2026'
            ]
        ];
    }

    private function paginateFallbackProjects(Request $request, int $perPage = 6, string $search = ''): LengthAwarePaginator
    {
        $items = collect($this->getFallbackProjects());

        if ($search !== '') {
            $needle = mb_strtolower($search);
            $items = $items->filter(function ($project) use ($needle) {
                return str_contains(mb_strtolower($project->title), $needle)
                    || str_contains(mb_strtolower($project->description), $needle)
                    || str_contains(mb_strtolower($project->teknologi), $needle);
            })->values();
        }

        $page = LengthAwarePaginator::resolveCurrentPage();

        return new LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );
    }

    private function resolveProjectImage($project): string
    {
        $imagesDir = public_path('images');
        $files = is_dir($imagesDir) ? array_values(array_diff(scandir($imagesDir), ['.', '..'])) : [];

        $raw = trim((string) ($project->image ?? ''));
        $raw = str_replace('\\', '/', $raw);
        $raw = preg_replace('#^(public/)?(images/)?#i', '', $raw);

        if ($raw !== '' && is_file($imagesDir . DIRECTORY_SEPARATOR . $raw)) {
            return $raw;
        }

        $rawStem = mb_strtolower(pathinfo($raw, PATHINFO_FILENAME));
        $titleLower = mb_strtolower(trim((string) ($project->title ?? '')));

        foreach ($files as $file) {
            $fileLower = mb_strtolower($file);
            $fileStem = mb_strtolower(pathinfo($file, PATHINFO_FILENAME));

            if ($raw !== '' && ($fileLower === mb_strtolower($raw) || $fileStem === $rawStem)) {
                return $file;
            }
        }

        foreach ($files as $file) {
            $fileStem = mb_strtolower(pathinfo($file, PATHINFO_FILENAME));
            if ($titleLower !== '' && ($fileStem === $titleLower || str_contains($titleLower, $fileStem) || str_contains($fileStem, $titleLower))) {
                return $file;
            }
        }

        return 'logo.png';
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        try {
            if (Project::count() === 0) {
                $projects = $this->paginateFallbackProjects($request, 6, $search);
            } else {
                $query = Project::query();
                if ($search !== '') {
                    $query->where(function ($q) use ($search) {
                        $q->where('title', 'like', "%{$search}%")
                          ->orWhere('description', 'like', "%{$search}%")
                          ->orWhere('teknologi', 'like', "%{$search}%");
                    });
                }
                $projects = $query->paginate(6)->withQueryString();
            }
        } catch (\Throwable $e) {
            Log::error('Gagal mengambil data project: ' . $e->getMessage());
            $projects = $this->paginateFallbackProjects($request, 6, $search);
        }

        $projects->getCollection()->transform(function ($project) {
            $project->image = $this->resolveProjectImage($project);
            return $project;
        });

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

        $project->image = $this->resolveProjectImage($project);

        return view('page.project-detail', compact('project'));
    }
}