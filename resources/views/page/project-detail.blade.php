@extends('layouts.app')

@section('title', 'Project Detail - ' . $project->title)

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <a href="{{ route('project') }}" class="btn btn-primary" style="padding: 6px 18px; border-radius: 4px;">
            &larr; Kembali
        </a>
    </div>

    <div class="card shadow-sm border-0 overflow-hidden" style="border-radius: 8px;">
        <div class="row g-0">
            <div class="col-md-7">
                 <img
                    src="{{ asset('images/' . rawurlencode($project->image)) }}"
                    class="img-fluid w-100 h-100"
                    style="min-height: 350px; max-height: 480px; object-fit: cover;"
                    alt="{{ $project->title }}"
                >
            </div>
            <div class="col-md-5 p-4 p-lg-5 d-flex flex-column justify-content-between">
                <div>
                    <div class="mb-3">
                        <span
                            class="badge"
                            style="background-color: #ff9800; color: #ffffff; font-size: 0.75rem; font-weight: 500; border-radius: 4px; padding: 4px 8px;"
                        >
                            {{ strtolower($project->status) }}
                        </span>
                    </div>

                    <h3 class="card-title fw-bold text-dark mb-3">{{ $project->title }}</h3>

                    <p class="card-text text-secondary mb-4" style="font-size: 1rem; line-height: 1.6;">
                        {{ $project->description }}
                    </p>

                    <div class="mb-3">
                        <span class="text-secondary fw-semibold">Tech :</span>
                        <span class="text-secondary">{{ $project->teknologi }}</span>
                    </div>
                </div>

                <div>
                    <hr class="my-4">
                    <div class="text-muted small">
                        <span>Dibuat pada : {{ !empty($project->created_at) ? (is_string($project->created_at) ? $project->created_at : $project->created_at->format('d M Y')) : '15 Okt 2026' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection