@extends('layouts.user.tail')

@section('title', 'Detail Lab')

@section('content')
<div class="bg-gray-100 min-h-screen">
    <!-- Header -->
    <div class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8 py-6">
        <h1 class="text-3xl font-bold text-gray-800">Laboratorium</h1>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8 pb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Detail LAB -->
            <div class="col-span-2 bg-white rounded-lg shadow-md p-6">
                <h2 class="text-2xl font-bold text-gray-800">{{ $labor->name }}</h2>
                <p class="text-sm text-gray-500 mt-1"><strong>Lokasi:</strong> {{ $labor->location }}</p>
                <p class="mt-4 text-gray-800"><strong>Deskripsi:</strong></p>
                <p class="text-gray-600">{{ $labor->description }}</p>

                <!-- Fasilitas -->
                <p class="mt-4 text-gray-800"><strong>Fasilitas:</strong></p>
                <ul class="list-disc list-inside space-y-1 text-gray-600">
                    @if ($labor->facilities && json_decode($labor->facilities))
                        @foreach (json_decode($labor->facilities) as $facility)
                            <li>{{ $facility }}</li>
                        @endforeach
                    @else
                        <li>Tidak ada fasilitas tersedia</li>
                    @endif
                </ul>

                <!-- Informasi Tambahan -->
                <p class="mt-4 text-gray-800"><strong>Informasi Tambahan:</strong></p>
                <ul class="list-disc list-inside space-y-1 text-gray-600">
                    <li><strong>Kapasitas:</strong> {{ $labor->capacity ?? 'Tidak diketahui' }} orang</li>
                    <li><strong>Jam Operasional:</strong> {{ $labor->operational_hours ?? 'Tidak tersedia' }}</li>
                </ul>

                <!-- Tombol -->
                <div class="mt-6 flex justify-start gap-4">
                    <a href="{{ route('user.pinjam.create', ['labor_id' => $labor->id]) }}" class="px-6 py-2 bg-blue-600 text-white rounded-md shadow hover:bg-blue-700">
                        Pinjam Ruangan
                    </a>
                    <a href="{{ route('user.pinjam.index') }}" class="px-6 py-2 bg-gray-500 text-white rounded-md shadow hover:bg-gray-600">
                        Kembali
                    </a>
                </div>
            </div>

            <!-- Foto LAB -->
            <div class="bg-white rounded-lg shadow-md p-4">
                <div class="text-center">
                    @if ($labor->photo)
                        <img src="{{ asset($labor->photo) }}" alt="{{ $labor->name }}" class="rounded-lg object-cover h-72 w-full">
                    @else
                        <div class="text-gray-500">Tidak ada foto tersedia</div>
                    @endif
                </div>
            </div>
        </div>
    </div>


</div>

@endsection
