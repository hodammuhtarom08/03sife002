<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AdminProjectController extends Controller
{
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

    public function index()
    {
        $projects = Project::latest()->get()->transform(function ($project) {
            $project->image = $this->resolveProjectImage($project);
            return $project;
        });
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'teknologi' => 'required',
            'status' => 'required|in:active,inactive,completed',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('images'), $imagePath);
        }

        Project::create([
            'title' => $request->title,
            'description' => $request->description,
            'teknologi' => $request->teknologi,
            'image' => $imagePath,
            'status' => $request->status,
        ]);

        return redirect()->route('project.index')->with('success', 'Project created successfully.');
    }

    public function edit($id)
    {
        $project = Project::findOrFail($id);
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'teknologi' => 'required',
            'status' => 'required|in:active,inactive,completed',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $project = Project::findOrFail($id);
        $imagePath = $project->image;

        if ($request->hasFile('image')) {
            $imagePath = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('images'), $imagePath);
        }

        $project->update([
            'title' => $request->title,
            'description' => $request->description,
            'teknologi' => $request->teknologi,
            'image' => $imagePath,
            'status' => $request->status,
        ]);

        return redirect()->route('project.index')->with('success', 'Project updated successfully.');
    }

    public function destroy($id)
    {
        $project = Project::findOrFail($id);
        $project->delete();

        return redirect()->route('project.index')->with('success', 'Project deleted successfully.');
    }

    private function toPdfImageDataUri(string $filename): ?string
    {
        $path = public_path('images/' . $filename);
        if (!is_file($path)) {
            return null;
        }

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        if (in_array($ext, ['png', 'jpg', 'jpeg', 'gif'], true)) {
            $mime = $ext === 'jpg' ? 'jpeg' : $ext;
            return 'data:image/' . $mime . ';base64,' . base64_encode(file_get_contents($path));
        }

        if ($ext === 'webp' && function_exists('imagecreatefromwebp')) {
            $img = @imagecreatefromwebp($path);
            if ($img) {
                ob_start();
                imagepng($img);
                $data = ob_get_clean();
                imagedestroy($img);
                return 'data:image/png;base64,' . base64_encode($data);
            }
        }

        if ($ext === 'avif' && function_exists('imagecreatefromavif')) {
            $img = @imagecreatefromavif($path);
            if ($img) {
                ob_start();
                imagepng($img);
                $data = ob_get_clean();
                imagedestroy($img);
                return 'data:image/png;base64,' . base64_encode($data);
            }
        }

        $fallback = public_path('images/logo.png');
        if (is_file($fallback)) {
            return 'data:image/png;base64,' . base64_encode(file_get_contents($fallback));
        }

        return null;
    }

    public function cetakPdf()
    {
        $projects = Project::all()->transform(function ($project) {
            $filename = $this->resolveProjectImage($project);
            $project->pdf_image = $this->toPdfImageDataUri($filename);
            return $project;
        });
        $pdf = Pdf::loadView('admin.projects.pdf', compact('projects'));
        return $pdf->stream('projects.pdf');
    }
}