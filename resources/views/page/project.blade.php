@extends('layouts.app')

@section('title', 'Profile Mahasiswa')

@section('content')
<div class="container py-4">
    <div class="text-center my-4">
        <h2 class="fw-bold mb-2" style="font-size: 2rem;">Portofolio Project</h2>
        <p class="text-secondary mb-4" style="font-size: 1.05rem;">Daftar project yang pernah dikerjakan oleh mahasiswa</p>
    </div>

    <div class="row justify-content-center mb-4">
        <div class="col-md-10 col-lg-8">
            <form action="{{ route('project') }}" method="GET">
                <div class="input-group shadow-sm">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari berdasarkan Title, Description dan Teknologi"
                        value="{{ request('search') }}"
                    >
                    <button class="btn btn-primary px-4" type="submit">Cari</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-4 justify-content-center">
        @forelse ($projects as $project)
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm" style="border-radius: 8px; overflow: hidden; background-color: #ffffff;">
                    <img
                        src="{{ asset('images/' . rawurlencode($project->image)) }}"
                        class="card-img-top"
                        alt="{{ $project->title }}"
                        style="height: 220px; object-fit: cover;"
                    >
                    <div class="card-body p-4 d-flex flex-column">
                        <h5 class="card-title fw-bold text-dark mb-2" style="font-size: 1.15rem;">
                            {{ $project->title }}
                        </h5>
                        <p class="card-text text-secondary mb-3" style="font-size: 0.95rem; line-height: 1.5;">
                            {{ Str::limit($project->description, 50) }}
                        </p>
                        <div class="mt-auto mb-3">
                            <span class="text-secondary">
                                Tech: {{ $project->teknologi }}
                            </span>
                        </div>
                        <div>
                            <a href="{{ route('project.show', $project->id) }}" class="btn btn-primary w-100">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    Belum ada data project.
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $projects->links() }}
    </div>
</div>
@endsection