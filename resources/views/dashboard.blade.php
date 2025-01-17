<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar {
            background-color: #0d6efd;
            padding: 10px 30px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .navbar .welcome-text {
            color: #fff;
            font-size: 18px;
            margin-right: 20px;
        }
        .navbar img.avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-left: 15px;
        }
        .nav-center {
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            background-color: #e9ecef;
            padding: 15px 0;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .nav-center a {
            margin: 0 15px;
            text-decoration: none;
            color: #0d6efd;
            font-weight: bold;
            padding: 10px 20px;
            border-radius: 5px;
            background-color: #fff;
            border: 1px solid #0d6efd;
        }
        .nav-center a.active {
            background-color: #0b5ed7;
            color: #fff;
        }
        .dashboard-container {
            margin: 30px auto;
            max-width: 1200px;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .dashboard-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .dashboard-header h1 {
            font-size: 2rem;
            color: #343a40;
        }
        .card {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border: none;
            border-radius: 10px;
            transition: transform 0.2s;
        }
        .card:hover {
            transform: scale(1.05);
        }
        .card img {
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="welcome-text">
            👍 Welcome back, Bot
        </div>
        <img src="{{ asset('storage/images/Logo.jpg') }}" alt="Avatar" class="avatar">
    </nav>

    <!-- Navigasi Tengah -->
    <div class="nav-center">
        <a href="#" class="btn btn-primary active">Home</a>
        <a href="{{ route('user.profil.show') }}" class="btn btn-outline-light">Profil</a>
        <a href="{{ route('user.pinjam.index') }}" class="btn btn-outline-light">Pinjam</a>
        <a href="{{ route('user.riwayat.show') }}" class="btn btn-outline-light">Riwayat</a>
    </div>

    <!-- Dashboard Content -->
    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1>Dashboard</h1>
            <p class="text-muted">Selamat datang di dashboard Anda. Akses semua fitur dengan mudah.</p>
        </div>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="feature-image-1.jpg" class="card-img-top" alt="Fitur 1">
                    <div class="card-body">
                        <h5 class="card-title">Fitur Pinjam</h5>
                        <p class="card-text">Ajukan peminjaman ruangan dengan mudah dan cepat.</p>
                        <a href="{{ route('user.pinjam.index') }}" class="btn btn-primary">Akses Fitur</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="feature-image-2.jpg" class="card-img-top" alt="Fitur 2">
                    <div class="card-body">
                        <h5 class="card-title">Riwayat Peminjaman</h5>
                        <p class="card-text">Lihat semua riwayat peminjaman Anda di satu tempat.</p>
                        <a href="{{ route('user.riwayat.show') }}" class="btn btn-primary">Akses Riwayat</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="feature-image-3.jpg" class="card-img-top" alt="Fitur 3">
                    <div class="card-body">
                        <h5 class="card-title">Profil Anda</h5>
                        <p class="card-text">Kelola informasi profil Anda dengan mudah.</p>
                        <a href="{{ route('user.profil.show') }}" class="btn btn-primary">Kelola Profil</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
