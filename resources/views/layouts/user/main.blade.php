<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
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
        .profile-container {
            max-width: 600px;
            margin: 30px auto;
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .profile-container h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #343a40;
        }
        .profile-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }
        .profile-row div {
            width: 48%;
        }
        .profile-row div strong {
            display: block;
            color: #6c757d;
            font-size: 0.9rem;
        }
        .profile-row div span {
            font-size: 1rem;
            font-weight: 500;
            color: #343a40;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="welcome-text">
            👍 Welcome back, {{ $user->name ?? 'User' }}
        </div>
        <img src="{{ asset('storage/images/Logo.jpg') }}" alt="Avatar" class="avatar">
    </nav>

    <!-- Navigasi Tengah -->
    <div class="nav-center">
        <a href="{{ route('dashboard') }}" class="btn {{ request()->routeIs('dashboard') ? 'btn-primary active' : 'btn-outline-light' }}">Home</a>
        <a href="{{ route('user.profil.show') }}" class="btn {{ request()->routeIs('user.profil.show') ? 'btn-primary active' : 'btn-outline-light' }}">Profil</a>
        <a href="{{ route('user.pinjam.index') }}" class="btn {{ request()->routeIs('user.pinjam.index') ? 'btn-primary active' : 'btn-outline-light' }}">Pinjam</a>
        <a href="{{ route('user.riwayat.show') }}" class="btn {{ request()->routeIs('user.riwayat.show') ? 'btn-primary active' : 'btn-outline-light' }}">Riwayat</a>
    </div>

    <!-- Content -->
    <div class="dashboard-container">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
