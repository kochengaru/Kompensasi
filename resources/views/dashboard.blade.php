@extends('layouts.user.tail')

@section('title', 'Dashboard User')

@section('content')
<div class="relative isolate overflow-hidden bg-gray-900 py-10 sm:py-24"> <!-- Mengurangi py-24 menjadi py-16 untuk memperkecil jarak atas dan bawah -->
  <div class="mx-auto max-w-7xl px-6 lg:px-8">
    <h1 class="text-5xl font-bold tracking-tight text-white sm:text-6xl">
        Fast Kompensasi
    </h1>
    <p class="mt-4 text-lg leading-8 text-gray-300 sm:mt-6 sm:text-xl">
        Selamat datang di <strong>Fast Kompensasi</strong>! Platform yang dirancang untuk memudahkan pengelolaan kompensasi dan pengajuan pinjaman Anda secara cepat dan efisien. Kelola semua aktivitas Anda dengan lebih produktif, nikmati proses yang lebih cepat dan transparan, serta optimalkan pengalaman Anda bersama kami.
    </p>


    <div class="grid grid-cols-1 gap-8 mt-8 md:grid-cols-2 lg:grid-cols-3"> <!-- Mengurangi mt-16 menjadi mt-8 untuk memperkecil jarak antara paragraf dan grid -->
      <!-- Fitur Pinjam -->
      <div class="relative bg-white rounded-lg shadow-lg hover:shadow-2xl transition-all duration-300">
        <img src="{{ asset('storage/images/r3ugRAOxIhJvVIRyBwb61W9OiouFxG00q7IdmLwM.jpg') }}" alt="Fitur Pinjam" class="h-48 w-full rounded-t-lg object-cover">
        <div class="p-6">
          <h3 class="text-xl font-bold text-gray-900">Fitur Pinjam</h3>
          <p class="mt-2 text-gray-700">Ajukan peminjaman ruangan dengan mudah dan cepat.</p>
          <a href="{{ route('user.pinjam.index') }}" class="mt-4 inline-block text-indigo-600 hover:text-indigo-500">
            Akses Fitur &rarr;
          </a>
        </div>
      </div>

      <!-- Riwayat Peminjaman -->
      <div class="relative bg-white rounded-lg shadow-lg hover:shadow-2xl transition-all duration-300">
        <img src="{{ asset('storage/images/Analisa-Data-1.png') }}" alt="Riwayat Peminjaman" class="h-48 w-full rounded-t-lg object-cover">
        <div class="p-6">
          <h3 class="text-xl font-bold text-gray-900">Riwayat Peminjaman</h3>
          <p class="mt-2 text-gray-700">Lihat semua riwayat peminjaman Anda di satu tempat.</p>
          <a href="{{ route('user.riwayat.show') }}" class="mt-4 inline-block text-indigo-600 hover:text-indigo-500">
            Akses Riwayat &rarr;
          </a>
        </div>
      </div>

      <!-- Profil Anda -->
      <div class="relative bg-white rounded-lg shadow-lg hover:shadow-2xl transition-all duration-300">
        <img src="{{ asset('storage/images/pngtree-male-avatar-image-in-the-circle-image_2908803.jpg') }}" alt="Profil Anda" class="h-48 w-full rounded-t-lg object-cover">
        <div class="p-6">
          <h3 class="text-xl font-bold text-gray-900">Profil Anda</h3>
          <p class="mt-2 text-gray-700">Kelola informasi profil Anda dengan mudah.</p>
          <a href="{{ route('user.profil.show') }}" class="mt-4 inline-block text-indigo-600 hover:text-indigo-500">
            Kelola Profil &rarr;
          </a>
        </div>
      </div>
    </div>

    <!-- Additional Section with Icons -->
    <div class="mt-12 text-center"> <!-- Mengurangi mt-16 menjadi mt-12 untuk memperkecil jarak dengan bagian sebelumnya -->
      <h3 class="text-3xl font-bold text-white">Apa yang bisa Anda lakukan lebih?</h3>
      <p class="mt-4 text-lg text-gray-300">Tingkatkan efisiensi dan produktivitas Anda dengan fitur-fitur tambahan kami.</p>
      <div class="mt-8 grid grid-cols-2 gap-8 md:grid-cols-3 lg:grid-cols-4">
        <!-- Icon Feature 1 -->
        <div class="flex flex-col items-center text-white">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v18a2 2 0 002 2h10a2 2 0 002-2V3M10 8h4M10 12h4m-4 4h4" />
          </svg>
          <h4 class="mt-2 font-semibold text-lg">Peminjaman Ruangan</h4>
        </div>
        <!-- Icon Feature 2 -->
        <div class="flex flex-col items-center text-white">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9l4-4m0 0l-4-4m4 4H3m11 6l-4 4m0 0l-4-4m4 4h8" />
          </svg>
          <h4 class="mt-2 font-semibold text-lg">Pengaturan Notifikasi</h4>
        </div>
        <!-- Icon Feature 3 -->
        <div class="flex flex-col items-center text-white">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5v14l11-7z" />
          </svg>
          <h4 class="mt-2 font-semibold text-lg">Lihat Laporan</h4>
        </div>
        <!-- Icon Feature 4 -->
        <div class="flex flex-col items-center text-white">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6h4M6 10h12m-6 4h6M10 18h4M6 14h12" />
          </svg>
          <h4 class="mt-2 font-semibold text-lg">Analisa Data</h4>
        </div>
      </div>
    </div>

  </div>
</div>
@endsection
