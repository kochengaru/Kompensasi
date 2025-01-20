@extends('layouts.user.main')

@section('title', 'Dashboard User')

@section('content')
    <div class="dashboard-header">
        <h1>Dashboard</h1>
        <p class="text-muted">Selamat datang di dashboard Anda. Akses semua fitur dengan mudah.</p>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card">
                <img src="{{ asset('storage/images/r3ugRAOxIhJvVIRyBwb61W9OiouFxG00q7IdmLwM.jpg') }}" alt="Avatar" class="avatar">
                <div class="card-body">
                    <h5 class="card-title">Fitur Pinjam</h5>
                    <p class="card-text">Ajukan peminjaman ruangan dengan mudah dan cepat.</p>
                    <a href="{{ route('user.pinjam.index') }}" class="btn btn-primary">Akses Fitur</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card">
                <img src="{{ asset('storage/images/Analisa-Data-1.png') }}" alt="Avatar" class="avatar">
                <div class="card-body">
                    <h5 class="card-title">Riwayat Peminjaman</h5>
                    <p class="card-text">Lihat semua riwayat peminjaman Anda di satu tempat.</p>
                    <a href="{{ route('user.riwayat.show') }}" class="btn btn-primary">Akses Riwayat</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card">
                <img src="{{ asset('storage/images/pngtree-male-avatar-image-in-the-circle-image_2908803.jpg') }}" alt="Avatar" class="avatar">
                <div class="card-body">
                    <h5 class="card-title">Profil Anda</h5>
                    <p class="card-text">Kelola informasi profil Anda dengan mudah.</p>
                    <a href="{{ route('user.profil.show') }}" class="btn btn-primary">Kelola Profil</a>
                </div>
            </div>
        </div>
    </div>
@endsection
