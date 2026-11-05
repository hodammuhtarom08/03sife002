@extends('layouts.app')

@section('title', 'Profile Mahasiswa')

@section('content')
<div class="container py-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold mb-2" style="font-size: 2rem;">Contact</h2>
        <p class="text-secondary" style="font-size: 1.05rem;">Silakan hubungi saya melalui form di bawah ini</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success text-center" style="max-width: 600px; margin: 0 auto 1.5rem;">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('contact.submit') }}" method="POST" style="max-width: 600px; margin: 0 auto;">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Nama</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="mb-3">
            <label for="message" class="form-label">Pesan</label>
            <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Kirim Pesan</button>
    </form>
</div>
@endsection