<nav class="navbar navbar-dark bg-primary shadow-sm py-2">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="navbar-brand text-white mb-0" href="{{ url('/') }}" style="font-size: 1.25rem;">
            UNPAM - Profile Mahasiswa
        </a>
        <div class="navbar-nav d-flex flex-row gap-4 align-items-center">
            <a href="{{ url('/') }}" class="nav-link text-white text-decoration-none" style="font-size: 1rem; opacity: {{ request()->is('/') ? '1' : '0.8' }};">
                Home
            </a>
            <a href="{{ url('/profile') }}" class="nav-link text-white text-decoration-none" style="font-size: 1rem; opacity: {{ request()->is('profile') ? '1' : '0.8' }};">
                Profile
            </a>
            <a href="{{ url('/project') }}" class="nav-link text-white text-decoration-none" style="font-size: 1rem; opacity: {{ request()->is('project*') ? '1' : '0.8' }};">
                Project
            </a>
            <a href="{{ url('/about') }}" class="nav-link text-white text-decoration-none" style="font-size: 1rem; opacity: {{ request()->is('about') ? '1' : '0.8' }};">
                About
            </a>
        </div>
    </div>
</nav>