<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Pengguna</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">

  <!-- Navbar -->
  <nav class="bg-white border-b border-gray-200 shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between h-16 items-center">

        <!-- Logo -->
        <div class="flex items-center space-x-4">
          <a href="{{ route('admin.dashboard') }}" class="text-xl font-semibold text-gray-800">
            Logo
          </a>
        </div>

        <!-- Navigation Links -->
        <div class="hidden sm:flex sm:space-x-8">
          <a href="{{ route('admin.dashboard') }}" class="text-gray-700 hover:text-gray-900 font-medium">
            Dashboard
          </a>
          <a href="{{ route('create_admin_labor.create') }}" class="text-gray-700 hover:text-gray-900 font-medium">
            Admin Labor
          </a>
          <a href="{{ route('create_user.index') }}" class="text-gray-700 hover:text-gray-900 font-medium">
            User
          </a>
        </div>

        <!-- Profile Dropdown -->
        <div class="relative flex items-center">
          <button
            onclick="toggleDropdown()"
            aria-haspopup="true"
            aria-expanded="false"
            class="flex items-center text-gray-700 hover:text-gray-900 font-medium px-4 py-2 rounded-md focus:outline-none"
          >
            Admin
            <svg class="ml-2 h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
            </svg>
          </button>

          <!-- Dropdown Menu -->
          <div
            id="dropdown"
            class="absolute right-0 mt-2 w-48 bg-white border border-gray-100 rounded-md shadow-lg hidden"
            role="menu"
          >
            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">
              Profile
            </a>
            <form method="POST" action="{{ route('logout') }}" class="block">
              @csrf
              <button
                type="submit"
                class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                onclick="return confirm('Are you sure you want to log out?');"
              >
                Log Out
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </nav>


  <!-- Main Content -->
  <div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-6">Daftar Pengguna</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('create_user.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-medium px-4 py-2 rounded mb-4 inline-block">
      Tambah Pengguna
    </a>

    <div class="overflow-x-auto">
      <table class="table-auto border-collapse border border-gray-200 w-full text-left">
        <thead class="bg-gray-100">
          <tr>
            <th class="border border-gray-300 px-4 py-2">Gambar Profil</th>
            <th class="border border-gray-300 px-4 py-2">Nama</th>
            <th class="border border-gray-300 px-4 py-2">Email</th>
            <th class="border border-gray-300 px-4 py-2">NIM</th>
            <th class="border border-gray-300 px-4 py-2">Phone</th>
            <th class="border border-gray-300 px-4 py-2">Departemen</th>
            <th class="border border-gray-300 px-4 py-2">Program</th>
            <th class="border border-gray-300 px-4 py-2">Year</th>
            <th class="border border-gray-300 px-4 py-2">Status</th>
            <th class="border border-gray-300 px-4 py-2 text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($users as $user)
          <tr>
            <td class="border border-gray-300 px-4 py-2 text-center">
                @if ($user->profile_picture)
                  <img src="{{ asset($user->profile_picture) }}" alt="{{ $user->name }}" class="w-16 h-16 rounded-full object-cover mx-auto">
                @else
                  <span class="text-gray-500">Tidak ada foto</span>
                @endif
              </td>
            <td class="border border-gray-300 px-4 py-2">{{ $user->name }}</td>
            <td class="border border-gray-300 px-4 py-2">{{ $user->email }}</td>
            <td class="border border-gray-300 px-4 py-2">{{ $user->nim }}</td>
            <td class="border border-gray-300 px-4 py-2">{{ $user->phone }}</td>
            <td class="border border-gray-300 px-4 py-2">{{ $user->department }}</td>
            <td class="border border-gray-300 px-4 py-2">{{ $user->program }}</td>
            <td class="border border-gray-300 px-4 py-2">{{ $user->year }}</td>
            <td class="border border-gray-300 px-4 py-2">{{ $user->status }}</td>
            <td class="border border-gray-300 px-4 py-2 text-center">
              <a href="{{ route('create_user.edit', $user->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm">Edit</a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

</body>
</html>
