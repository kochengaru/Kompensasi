<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Peminjaman Ruangan</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center">
  <div class="bg-white shadow-lg rounded-lg w-full max-w-2xl p-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Form Peminjaman Ruangan</h1>

    <!-- Notifikasi -->
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
            <strong class="font-bold">Sukses!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <form action="{{ route('jadwal_boking.store') }}" method="POST" class="space-y-6">
      @csrf

      @if(auth()->user()->isAdmin()) 
        <div>
            <label for="user_id" class="block text-sm font-medium text-gray-700">User</label>
            <select id="user_id" name="user_id" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
            <option value="">-- Pilih User --</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
            </select>
        </div>
        @else
            <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
        @endif

      <div>
        <label for="labor_id" class="block text-sm font-medium text-gray-700">Pilih LAB</label>
        <select id="labor_id" name="labor_id" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
          <option value="">-- Pilih LAB --</option>
          @foreach ($labors as $labor)
            <option value="{{ $labor->id }}">{{ $labor->name }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label for="slot_waktu_id" class="block text-sm font-medium text-gray-700">Slot Waktu</label>
        <select id="slot_waktu_id" name="slot_waktu_id" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
          <option value="">-- Pilih Slot Waktu --</option>
          @foreach ($slotWaktus as $slot)
            <option value="{{ $slot->id }}">{{ $slot->start_time }} - {{ $slot->end_time }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label for="date" class="block text-sm font-medium text-gray-700">Pilih Tanggal</label>
        <input type="date" id="date" name="date" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
      </div>

      <div class="flex justify-end space-x-4">
        <a href="{{ route('user.pinjam.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-medium px-4 py-2 rounded-md">
          Kembali
        </a>
        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-medium px-4 py-2 rounded-md">
          Simpan
        </button>
      </div>
    </form>
  </div>
</body>
</html>
