<!doctype html>
<html lang="en" data-bs-theme="auto">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.122.0">
    <title>Fast Kompensasi</title>

    <!-- Stylesheets -->
    <link rel="canonical" href="https://getbootstrap.com/docs/5.3/examples/carousel/">
    @vite('resources/css/main.css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@docsearch/css@3">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="carousel.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- SVG Symbols -->
    <svg xmlns="http://www.w3.org/2000/svg" class="d-none">
        <!-- Define SVG icons -->
        <symbol id="check2" viewBox="0 0 16 16">
            <path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/>
        </symbol>
        <symbol id="circle-half" viewBox="0 0 16 16">
            <path d="M8 15A7 7 0 1 0 8 1v14zm0 1A8 8 0 1 1 8 0a8 8 0 0 1 0 16z"/>
        </symbol>
        <!-- Other symbols omitted for brevity -->
    </svg>

    <header data-bs-theme="dark" style="height: 120px;">
        <div class="container-fluid d-flex align-items-center justify-content-between">
            <span class="brand-title">Fast Kompensasi</span>
            <nav class="navbar navbar-expand-md navbar-dark">
                <div class="collapse navbar-collapse justify-content-center" id="navbarCollapse">
                    <ul class="navbar-nav mb-2 mb-md-0">
                        <li class="nav-item">
                            <a class="nav-link {{ Route::currentRouteName() == 'dashboard' ? 'active' : '' }}"
                               aria-current="page" href="{{ route('dashboard') }}">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Route::currentRouteName() == 'user.pinjam.index' ? 'active' : '' }}"
                               href="{{ route('user.pinjam.index') }}">Labor</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Route::currentRouteName() == 'user.riwayat.show' ? 'active' : '' }}"
                               href="{{ route('user.riwayat.show') }}">Riwayat</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Route::currentRouteName() == 'user.profil.show' ? 'active' : '' }}"
                               href="{{ route('user.profil.show') }}">Profil</a>
                        </li>
                    </ul>
                </div>
            </nav>
            <div class="d-flex">
                @auth
                    <div class="dropdown">
                        <button class="btn btn-outline-light dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user"></i> <!-- Ikon Profil -->
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                            <li><a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light me-2">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-success">Register</a>
                @endauth
            </div>


        </div>
    </header>


    <!-- Content -->
    <div class="dashboard-container">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="footer bg-dark text-white py-5">
        <div class="container">
            <!-- Header Section -->
            <div class="row">
                <div class="col-lg-12 text-center mb-4">
                    <h2 class="fw-bold">Kontak</h2>
                </div>
            </div>

            <!-- Main Content -->
            <div class="row text-start">
                <div class="col-md-2">
                    <h4 class="fw-bold">Website</h4>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white-50 text-decoration-none">Beranda</a></li>
                        <li><a href="#" class="text-white-50 text-decoration-none">Tentang</a></li>
                        <li><a href="#" class="text-white-50 text-decoration-none">Profil Pengembang</a></li>
                        <li><a href="#" class="text-white-50 text-decoration-none">Kontak</a></li>
                    </ul>
                </div>
                <div class="col-md-2">
                    <h4 class="fw-bold">Layanan</h4>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white-50 text-decoration-none">Manajemen Jadwal</a></li>
                        <li><a href="#" class="text-white-50 text-decoration-none">Laporan Kompensasi</a></li>
                        <li><a href="#" class="text-white-50 text-decoration-none">Notifikasi</a></li>
                    </ul>
                </div>
                <div class="col-md-2">
                    <h4 class="fw-bold">Bantuan</h4>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white-50 text-decoration-none">Hubungi Kami</a></li>
                        <li><a href="#" class="text-white-50 text-decoration-none">081266422466</a></li>
                        <li><a href="#" class="text-white-50 text-decoration-none">FAQ</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h4 class="fw-bold">Ikuti Kami</h4>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-white fs-5"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-white fs-5"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white fs-5"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white fs-5"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
                <div class="col-md-3 d-flex align-items-center">
                    <p class="text-white-50 fst-italic mb-0">
                        "Meningkatkan transparansi, mempercepat penyelesaian tugas, dan mendukung keadilan dalam setiap langkah kompensasi."
                    </p>
                </div>
            </div>

            <!-- Footer Section -->
            <div class="row mt-4">
                <div class="col-12 text-center">
                    <p class="text-white-50">&copy; 2025 Aplikasi Kompensasi. Semua hak dilindungi.</p>
                </div>
            </div>
        </div>
    </footer>



    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
