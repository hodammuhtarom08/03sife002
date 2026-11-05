@extends('layouts.app')

@section('title', 'Profile Mahasiswa')

@section('content')
<div class="container flex-grow-1 py-5">
    <div class="text-center">
        <h1 class="fw-normal mb-4" style="font-size: 2.3rem;">
            Halo, Saya {{ $nama }}
        </h1>

        @if (file_exists(public_path('images/foto.jpg')))
    <img
        src="{{ asset('images/foto.jpg') }}"
        alt="{{ $nama }}"
        class="rounded-circle shadow-sm mb-4"
        style="width: 180px; height: 180px; object-fit: cover;"
    >
@else@extends('layouts.app')

@section('title', 'Profile Mahasiswa')

@section('content')
<div class="container flex-grow-1 py-5">
    <div class="text-center">
        <h1 class="fw-normal mb-4" style="font-size: 2.3rem;">
            Halo, Saya {{ $nama }}
        </h1>

        @if (file_exists(public_path('images/foto.jpg')))
            <img
                src="{{ asset('images/foto.jpg') }}"
                alt="{{ $nama }}"
                class="rounded-circle shadow-sm mb-4"
                style="width: 180px; height: 180px; object-fit: cover;"
            >
        @else
            <div
                class="rounded-circle shadow-sm mb-4 bg-light text-secondary d-flex align-items-center justify-content-center mx-auto"
                style="width: 180px; height: 180px; font-size: 0.9rem;"
            >
                Foto Profil
            </div>
        @endif

        <p class="text-secondary mb-3" style="font-size: 1.05rem;">
            Saya seorang Web Developer yang passionate dalam membuat aplikasi web modern.
        </p>

        <p class="text-secondary mb-4" style="font-size: 1rem; max-width: 650px; margin-left: auto; margin-right: auto;">
            Selamat datang di portofolio website saya. Saya memiliki pengalaman dalam Laravel, Bootstrap,
            dan berbagai teknologi web lainnya.
        </p>

        <a href="{{ route('project') }}" class="btn btn-primary px-4 py-2" style="font-size: 1rem;">
            Lihat Projects
        </a>
    </div>
</div>
@endsection
    <div
        class="rounded-circle shadow-sm mb-4 bg-light text-secondary d-flex align-items-center justify-content-center mx-auto"
        style="width: 180px; height: 180px; font-size: 0.9rem;"
    >
        Foto Profil
    </div>
@endif
        >

        <p class="text-secondary mb-3" style="font-size: 1.05rem;">
            Saya seorang Web Developer yang passionate dalam membuat aplikasi web modern.
        </p>

        <p class="text-secondary mb-4" style="font-size: 1rem; max-width: 650px; margin-left: auto; margin-right: auto;">
            Selamat datang di portofolio website saya. Saya memiliki pengalaman dalam Laravel, Bootstrap,
            dan berbagai teknologi web lainnya.
        </p>

        <a href="{{ route('project') }}" class="btn btn-primary px-4 py-2" style="font-size: 1rem;">
    Lihat Projects
        </a>
    </div>
</div>
@endsection