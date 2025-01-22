<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Pengguna</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center">

  <!-- Main Content -->
  <div class="bg-white shadow-lg rounded-lg w-full max-w-3xl p-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">Tambah Pengguna</h1>

    <!-- Error Messages -->
    @if($errors->any())
      <div class="bg-red-100 text-red-700 p-4 rounded mb-6">
        <ul>
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('create_user.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
      @csrf

      <!-- Profile Picture -->
      <div>
        <label for="profile_picture" class="block font-medium text-gray-700">Gambar Profil</label>
        <input type="file" name="profile_picture" id="profile_picture" class="mt-2 block w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500">
      </div>

      <!-- Name -->
      <div>
        <label for="name" class="block font-medium text-gray-700">Nama</label>
        <input type="text" name="name" id="name" class="mt-2 block w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500" required>
      </div>

      <!-- Email -->
      <div>
        <label for="email" class="block font-medium text-gray-700">Email</label>
        <input type="email" name="email" id="email" class="mt-2 block w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500" required>
      </div>

      <!-- Password -->
      <div>
        <label for="password" class="block font-medium text-gray-700">Password</label>
        <input type="password" name="password" id="password" class="mt-2 block w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500" required>
      </div>

      <!-- Confirm Password -->
      <div>
        <label for="password_confirmation" class="block font-medium text-gray-700">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" id="password_confirmation" class="mt-2 block w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500" required>
      </div>

      <!-- NIM -->
      <div>
        <label for="nim" class="block font-medium text-gray-700">NIM</label>
        <input type="text" name="nim" id="nim" class="mt-2 block w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500" required>
      </div>

      <!-- Phone -->
      <div>
        <label for="phone" class="block font-medium text-gray-700">Nomor Telepon</label>
        <input type="tel" name="phone" id="phone" class="mt-2 block w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500" required>
      </div>

      <!-- Department -->
      <div>
        <label for="department" class="block font-medium text-gray-700">Departemen</label>
        <input type="text" name="department" id="department" class="mt-2 block w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500" required>
      </div>

      <!-- Program -->
      <div>
        <label for="program" class="block font-medium text-gray-700">Program</label>
        <input type="text" name="program" id="program" class="mt-2 block w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500" required>
      </div>

      <!-- Year -->
      <div>
        <label for="year" class="block font-medium text-gray-700">Tahun</label>
        <input type="number" name="year" id="year" class="mt-2 block w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500" required>
      </div>

      <!-- Status -->
      <div>
        <label for="status" class="block font-medium text-gray-700">Status</label>
        <select name="status" id="status" class="mt-2 block w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500">
          <option value="active">Aktif</option>
          <option value="inactive">Tidak Aktif</option>
        </select>
      </div>

      <!-- Buttons -->
      <div class="flex justify-end space-x-4">
        <a href="{{ route('create_user.index') }}" class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg shadow-md">Batal</a>
        <button type="submit" class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg shadow-md">Simpan</button>
      </div>
    </form>
  </div>

</body>
</html>
