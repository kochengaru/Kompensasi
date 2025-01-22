@extends('layouts.user.tail')

@section('title', 'Profil Saya')

@section('content')
<div class="mb-20"></div>
<div class="container mx-auto mt-10 px-4">
    <div class="bg-white shadow-md rounded-lg p-6 max-w-4xl mx-auto border border-gray-200">
        <div class="flex flex-col md:flex-row items-center md:items-start gap-8">
            <!-- Bagian Avatar dan Sapaan -->
            <div class="flex flex-col items-center">
                <div class="relative">
                    @if ($user->profile_picture)
                        <img src="{{ asset($user->profile_picture) }}"
                             alt="{{ $user->name }}"
                             class="h-32 w-32 rounded-full object-cover border border-gray-300 shadow">
                    @else
                        <div class="h-32 w-32 flex items-center justify-center bg-gray-200 rounded-full border border-gray-300 shadow">
                            <span class="text-gray-500 text-sm">Tidak ada foto</span>
                        </div>
                    @endif
                </div>
                <h2 class="mt-4 text-2xl font-semibold text-gray-800">
                    👋 Hi, {{ $user->name }}!
                </h2>
            </div>

            <!-- Informasi Profil -->
            <div class="flex-grow grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Kolom Kiri -->
                <div>
                    <div class="mb-4">
                        <p class="text-sm text-gray-500 font-medium">Status</p>
                        <p class="font-bold text-gray-800">{{ $user->status }}</p>
                    </div>
                    <div class="mb-4">
                        <p class="text-sm text-gray-500 font-medium">Nama Lengkap</p>
                        <p class="font-bold text-gray-800">{{ $user->name }}</p>
                    </div>
                    <div class="mb-4">
                        <p class="text-sm text-gray-500 font-medium">NIM</p>
                        <p class="font-bold text-gray-800">{{ $user->nim }}</p>
                    </div>
                    <div class="mb-4">
                        <p class="text-sm text-gray-500 font-medium">Email</p>
                        <p class="font-bold text-gray-800">{{ $user->email }}</p>
                    </div>
                </div>

                <!-- Kolom Kanan -->
                <div>
                    <div class="mb-4">
                        <p class="text-sm text-gray-500 font-medium">Nomor HP</p>
                        <p class="font-bold text-gray-800">{{ $user->phone }}</p>
                    </div>
                    <div class="mb-4">
                        <p class="text-sm text-gray-500 font-medium">Jurusan</p>
                        <p class="font-bold text-gray-800">{{ $user->department }}</p>
                    </div>
                    <div class="mb-4">
                        <p class="text-sm text-gray-500 font-medium">Prodi</p>
                        <p class="font-bold text-gray-800">{{ $user->program }}</p>
                    </div>
                    <div class="mb-4">
                        <p class="text-sm text-gray-500 font-medium">Angkatan</p>
                        <p class="font-bold text-gray-800">{{ $user->year }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Menambahkan jarak bawah untuk footer -->
<div class="mb-20"></div> <!-- Jarak bawah untuk memberi ruang antara konten dan footer -->
@endsection
