@extends('admin.template')
@section('content')
<div class="main-content">
    <div class="container py-4">
        <h2 class="mb-2">Selamat Datang di Dashboard Admin</h2>
        <p class="text-secondary mb-4">Ringkasan jumlah data dan menu pengelolaan sistem Company Profile.</p>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card shadow-sm border-start border-4 border-primary h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">Artikel / Berita</div>
                            <h3 class="mb-0 fw-bold">{{ $stats['articles'] ?? 0 }}</h3>
                        </div>
                        <a href="{{ route('articles.index') }}" class="btn btn-sm btn-outline-primary">Kelola</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm border-start border-4 border-success h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">Produk / Layanan</div>
                            <h3 class="mb-0 fw-bold">{{ $stats['products'] ?? 0 }}</h3>
                        </div>
                        <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-success">Kelola</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm border-start border-4 border-warning h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">Galeri</div>
                            <h3 class="mb-0 fw-bold">{{ $stats['galleries'] ?? 0 }}</h3>
                        </div>
                        <a href="{{ route('galleries.index') }}" class="btn btn-sm btn-outline-warning">Kelola</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm border-start border-4 border-info h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">Profil Perusahaan</div>
                            <h3 class="mb-0 fw-bold">{{ $stats['company_profiles'] ?? 0 }}</h3>
                        </div>
                        <a href="{{ route('company-profile.index') }}" class="btn btn-sm btn-outline-info">Kelola</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm border-start border-4 border-danger h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">Data Project</div>
                            <h3 class="mb-0 fw-bold">{{ $stats['projects'] ?? 0 }}</h3>
                        </div>
                        <a href="{{ route('project.index') }}" class="btn btn-sm btn-outline-danger">Kelola</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm border-start border-4 border-secondary h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">Data User</div>
                            <h3 class="mb-0 fw-bold">{{ $stats['users'] ?? 0 }}</h3>
                        </div>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary">Kelola</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-3">Akses Cepat Menu Pengelolaan</h5>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('company-profile.index') }}" class="btn btn-outline-primary">Profil Perusahaan</a>
                    <a href="{{ route('articles.index') }}" class="btn btn-outline-primary">Artikel / Berita</a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-primary">Produk / Layanan</a>
                    <a href="{{ route('galleries.index') }}" class="btn btn-outline-primary">Galeri</a>
                    <a href="{{ route('project.index') }}" class="btn btn-outline-primary">Data Project</a>
                    <a href="{{ route('project.pdf') }}" class="btn btn-danger" target="_blank">Cetak PDF Project</a>
                    <a href="{{ route('products.pdf') }}" class="btn btn-danger" target="_blank">Cetak PDF Produk</a>
                    <a href="{{ route('articles.pdf') }}" class="btn btn-danger" target="_blank">Cetak PDF Artikel</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
