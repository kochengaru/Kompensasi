@extends('layouts.user.tail')

@section('title', 'Cek Ketersediaan LAB')

@section('content')

<div class="mb-20"></div>

<div class="max-w-7xl mx-auto mt-5 px-2 sm:px-6 lg:px-8">
    <!-- Judul dan Keterangan -->
    <div class="mb-4">
        <h1 class="text-2xl font-bold text-gray-800">Riwayat Pemesanan</h1>
        <p class="text-gray-600">Berikut adalah daftar pemesanan laboratorium yang telah Anda lakukan. Anda dapat melihat status dan detailnya di bawah ini.</p>
    </div>

    <!-- Card -->
    <div class="bg-white shadow rounded-lg">
        <div class="bg-gray-700 text-white p-4">
            <h2 class="text-lg font-semibold">Daftar Pemesanan</h2>
        </div>
        <div class="p-6 overflow-x-auto">
            <table class="min-w-full border-collapse border border-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border border-gray-300 px-4 py-2 text-left text-sm font-medium text-gray-700">No</th>
                        <th class="border border-gray-300 px-4 py-2 text-left text-sm font-medium text-gray-700">Nama Laboratorium</th>
                        <th class="border border-gray-300 px-4 py-2 text-left text-sm font-medium text-gray-700">Deskripsi</th>
                        <th class="border border-gray-300 px-4 py-2 text-left text-sm font-medium text-gray-700">Tanggal Pemesanan</th>
                        <th class="border border-gray-300 px-4 py-2 text-left text-sm font-medium text-gray-700">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($laporans as $laporan)
                    <tr class="{{ $loop->even ? 'bg-gray-50' : 'bg-white' }}">
                        <td class="border border-gray-300 px-4 py-2 text-sm text-gray-700">{{ $loop->iteration }}</td>
                        <td class="border border-gray-300 px-4 py-2 text-sm text-gray-700">{{ $laporan->labor->name ?? 'Data Tidak Tersedia' }}</td>
                        <td class="border border-gray-300 px-4 py-2 text-sm text-gray-700">{{ $laporan->description }}</td>
                        <td class="border border-gray-300 px-4 py-2 text-sm text-gray-700">{{ $laporan->created_at->format('d-m-Y H:i') }}</td>
                        <td class="border border-gray-300 px-4 py-2 text-sm text-gray-700">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold
                                @if($laporan->status === 'Approved') bg-green-100 text-green-800
                                @elseif($laporan->status === 'Rejected') bg-red-100 text-red-800
                                @else bg-yellow-100 text-yellow-800 @endif">
                                {{ $laporan->status ?? 'Diterima' }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Menambahkan jarak bawah untuk footer -->
<div class="mb-20"></div> <!-- Jarak bawah untuk memberi ruang antara konten dan footer -->

@endsection
