<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .profile-container {
            max-width: 600px;
            margin: 50px auto;
            background: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            padding: 20px;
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
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="welcome-text">
            👍 Welcome back, {{ $user->name }}!
        </div>
        <img src="user-avatar.png" alt="Avatar" class="avatar">
    </nav>

    <!-- Navigasi Tengah -->
    <div class="nav-center">
        <a href="{{ route('dashboard') }}" class="btn btn-outline-light">Home</a>
        <a href="{{ route('user.profil.show') }}" class="btn btn-outline-light">Profil</a>
        <a href="{{ route('user.pinjam.index') }}" class="btn btn-outline-light">Pinjam</a>
        <a href="{{ route('user.riwayat.show') }}" class="btn btn-outline-light">Riwayat</a>
    </div>

    <!-- Profil Container -->
    <div class="container my-4">
        <div class="profile-container">
            <h1>Profil Saya</h1>
            <div class="profile-row">
                <div>
                    <strong>Nama Lengkap</strong>
                    <span>{{ $user->name }}</span>
                </div>
            </div>
            <div class="profile-row">
                <div>
                    <strong>Email</strong>
                    <span>{{ $user->email }}</span>
                </div>
            </div>
            <div class="profile-row">
                <div>
                    <strong>Dibuat pada</strong>
                    <span>{{ $user->created_at->format('d M Y') }}</span>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
