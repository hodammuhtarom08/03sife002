@extends('layouts.app')

@section('title', 'Document')

@section('content')
<div class="container flex-grow-1 d-flex justify-content-center align-items-center py-4">
    <div class="card shadow-sm border-0 w-100" style="max-width: 480px; border-radius: 4px; overflow: hidden;">
        <!-- Card Header: Biru dengan Foto & Badge Aktif -->
        <div class="card-header bg-primary text-center pt-4 pb-3 border-0">
            <div class="d-flex justify-content-center mb-2">
                <img
                    src="{{ asset('images/' . rawurlencode('pass foto.jpeg')) }}"
                    alt="Foto Profil"
                    class="rounded-circle shadow-sm"
                    style="width: 130px; height: 130px; object-fit: cover; border-radius: 50%; border: 3px solid #ffffff; background-color: #ffffff;"
                >
            </div>
            <div>
                <span class="badge bg-success px-3 py-1" style="font-size: 0.75rem; font-weight: 500;">
                    {{ $mahasiswa->status ?? 'Aktif' }}
                </span>
            </div>
        </div>

        <div class="card-body p-4 bg-white text-dark" style="font-size: 1rem; line-height: 1.8;">
            <p class="mb-2"><strong>Nama :</strong>{{ $mahasiswa->nama }}</p>
            <p class="mb-2"><strong>NIM :</strong>{{ $mahasiswa->nim }}</p>
            <p class="mb-2"><strong>Program Studi :</strong>{{ $mahasiswa->prodi }}</p>
            <p class="mb-2"><strong>Kampus :</strong>{{ $mahasiswa->kampus }}</p>
            <p class="mb-2"><strong>Email :</strong>{{ $mahasiswa->email }}</p>
            <p class="mb-0"><strong>Status :</strong>{{ $mahasiswa->status }}</p>
        </div>
    </div>
</div>
@endsection