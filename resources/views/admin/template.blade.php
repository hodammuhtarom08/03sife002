<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Web Profil')</title>

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <script>
        const API_TOKEN = "{{ session('api_token') }}";
        console.log("API Token:", API_TOKEN); // Log the API token to the console
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<style>
    body {
        background-color: #f8f9fa;
        padding-top: 56px;
    }

    .sidebar {
        width: 200px;
        min-height: 100vh;
        background-color: #343a40;
        position: fixed;
        top: 56px;
    }

    .sidebar a {
        display: block;
        color: #ffffff;
        padding: 10px 15px;
        text-decoration: none;
    }

    .sidebar a:hover {
        background-color: #495057;
    }

    .content {
        margin-top: 14px;
        margin-left: 200px;
        padding: 20px;
    }
    .card {
        border: 0;
        border-radius: 10px;
    }
    html, body {
    height: 100%;
    }
    body {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }
    .content {
        flex: 1 0 auto;
    }
    footer {
        flex-shrink: 0;
    }
</style>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-warning fixed-top shadow-sm px-3">
    <div class="container-fluid px-4">
        <a class="navbar-brand ps-1" href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" height="45">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto pe-2">
                <li class="nav-item">
                    <a class="nav-link fw-semibold" href="{{ route('home') }}">Dashboard</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fw-semibold" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li class="dropdown-item-text text-muted">
                            <small>{{ Auth::user()->email }}</small>
                        </li>
                        <li>
                            <form method="POST" action="{{ route('admin.logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">Logout</button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
    </nav>
    <div class="sidebar shadow-sm">
        <h5 class="text-center text-white py-3">Admin Menu</h5>
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('company-profile.index') }}">Profil Perusahaan</a>
        <a href="{{ route('articles.index') }}">Artikel / Berita</a>
        <a href="{{ route('products.index') }}">Produk / Layanan</a>
        <a href="{{ route('galleries.index') }}">Galeri</a>
        <a href="{{ route('project.index') }}">Data Project</a>
        <a href="{{ route('admin.users.index') }}">Data User</a>
    </div>

    <div class="content p-3 d-flex-column">
        <div class="flex-grow-1">
            @yield('content')
        </div>
    </div>
    <footer class="bg-white text-dark text-center border-top py-3">
    <div class="container">
        <p class="mb-0">&copy; 2026 MyProfile. All rights reserved.</p>
    </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    @yield('scripts')
</body>

</html>