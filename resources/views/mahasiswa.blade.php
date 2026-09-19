<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profile Mahasiswa</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-light d-flex flex-column min-vh-100">

    <nav class="navbar navbar-dark bg-primary shadow-sm mb-4">
    <div class="container justify-content-center">
        <a href="#" class="navbar-brand fw-bold">UNPAM - Profile Mahasiswa</a>
    </div>
    </nav>

    <!-- PERBAIKAN 1: Menggunakan d-flex justify-content-center untuk memastikan card benar-benar di tengah -->
    <div class="container flex-grow-1 d-flex justify-content-center align-items-start">
        
        <!-- Saya hapus row & col, ganti dengan max-width agar lebih stabil -->
        <div class="card shadow-sm w-100" style="max-width: 600px;">
            
            <!-- Header: Warna Kuning -->
            <div class="card-header text-center py-4 text-dark" style="background-color: #ffc107;">
                
                <img src="{{ asset('b2d9e74cfd6f82e3f7f8e0d5b81d456b.jpg') }}" alt="Foto Profil" class="rounded-circle img-thumbnail shadow-sm d-block mx-auto mb-3" style="width: 120px; height: 120px; object-fit: cover;">
                
                <!-- Title di tengah -->
                <h5 class="card-title text-center mb-0">Profile Mahasiswa</h5>
            </div>

            <!-- PERBAIKAN 2: Memaksa background putih dan teks hitam agar tidak terkena efek Dark Mode browser -->
            <div class="card-body text-center" style="background-color: #ffffff !important; color: #000000 !important;">
                <p><strong>Nama:</strong> {{ $mahasiswa['nama'] }}</p>
                <p><strong>NIM:</strong> {{ $mahasiswa['nim'] }}</p>
                <p><strong>Prodi:</strong> {{ $mahasiswa['prodi'] }}</p>
                <p><strong>Email:</strong> {{ $mahasiswa['email'] }}</p>
                <p><strong>Kampus:</strong> {{ $mahasiswa['kampus'] }}</p>
                <p><strong>Status:</strong> <span class="badge bg-success">{{ $mahasiswa['status'] }}</span></p>
            </div>

        </div>
    </div>

    <footer class="bg-white text-dark border-top text-center py-3 mt-auto">
        <p>&copy; {{ date('Y') }} UNPAM. All rights reserved.</p>
    </footer>

</body>

</html>