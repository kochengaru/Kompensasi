<!doctype html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">



</head>
<body>
  <nav class="bg-gray-800">
    <div class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">
      <div class="relative flex h-16 items-center justify-between">
        <!-- Logo -->
        <div class="flex-shrink-0">
            <a href="/" class="text-xl font-bold text-white tracking-wide">
            <span class="bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 text-transparent bg-clip-text">
                Fast Kompensasi
            </span>
            </a>
        </div>

        <!-- Desktop Navigation -->
        <div class="hidden sm:block">
          <div class="flex space-x-4">
            <a href="{{ route('dashboard') }}"
            class="{{ Request::is('dashboard*') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }} px-3 py-2 rounded-md text-sm font-medium">
            Dashboard
            </a>
            <a href="{{ route('user.pinjam.index') }}"
            class="{{ Request::is('user/pinjam*') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }} px-3 py-2 rounded-md text-sm font-medium">
            Pinjam
            </a>
            <a href="{{ route('user.riwayat.show') }}"
            class="{{ Request::is('riwayat*') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }} px-3 py-2 rounded-md text-sm font-medium">
            Riwayat
            </a>
            <a href="{{ route('user.profil.show') }}"
            class="{{ Request::is('user/profil*') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }} px-3 py-2 rounded-md text-sm font-medium">
            Profil
            </a>

          </div>
        </div>

        <!-- Mobile menu button -->
        <div class="sm:hidden">
          <button
            type="button"
            class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white"
            aria-controls="mobile-menu"
            aria-expanded="false"
            onclick="toggleMobileMenu()">
            <span class="sr-only">Open main menu</span>
            <svg class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16m-7 6h7" />
            </svg>
            <svg class="hidden h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Profile dropdown -->
        <div class="relative ml-3">
          <div>
            <button
              type="button"
              class="flex rounded-full bg-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-gray-800"
              id="user-menu-button"
              aria-expanded="false"
              aria-haspopup="true"
              onclick="toggleDropdown()">
              <span class="sr-only">Open user menu</span>
              <img class="h-8 w-8 rounded-full" src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="">
            </button>
          </div>

          <div
            id="user-menu"
            class="hidden absolute right-0 z-10 mt-2 w-48 origin-top-right rounded-md bg-white py-1 shadow-lg ring-1 ring-black/5 focus:outline-none"
            role="menu"
            aria-orientation="vertical"
            aria-labelledby="user-menu-button">
            <a href="#" class="block px-4 py-2 text-sm text-gray-700" role="menuitem">Profil</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="block px-4 py-2 text-sm text-gray-700" role="menuitem">
                    Logout
                </button>
            </form>

          </div>
        </div>
      </div>
    </div>

    <!-- Mobile Navigation -->
    <div class="hidden sm:hidden" id="mobile-menu">
      <div class="space-y-1 px-2 pb-3 pt-2">
        <a href="#" class="bg-gray-900 text-white block px-3 py-2 rounded-md text-base font-medium">Dashboard</a>
        <a href="#" class="text-gray-300 hover:bg-gray-700 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Team</a>
        <a href="#" class="text-gray-300 hover:bg-gray-700 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Projects</a>
        <a href="#" class="text-gray-300 hover:bg-gray-700 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Calendar</a>
      </div>
    </div>
  </nav>

  <script>
    function toggleDropdown() {
      const dropdown = document.getElementById('user-menu');
      dropdown.classList.toggle('hidden');
    }

    function toggleMobileMenu() {
      const mobileMenu = document.getElementById('mobile-menu');
      mobileMenu.classList.toggle('hidden');
    }
  </script>
      <!-- Content -->
      <div class="dashboard-container">
        @yield('content')
    </div>


    <footer class="bg-gray-800 text-white py-10">
        <div class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">
            <!-- Header Section -->
            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold">Kontak</h2>
            </div>

            <!-- Main Content -->
            <div class="grid grid-cols-1 md:grid-cols-5 gap-6 text-sm">
                <!-- Website Links -->
                <div>
                    <h4 class="font-semibold text-lg">Website</h4>
                    <ul class="mt-4 space-y-2">
                        <li><a href="#" class="text-gray-300 hover:text-white">Dashboard</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">Pinjam</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">Riwayat</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">Tentang</a></li>
                    </ul>
                </div>

                <!-- Layanan Links -->
                <div>
                    <h4 class="font-semibold text-lg">Layanan</h4>
                    <ul class="mt-4 space-y-2">
                        <li><a href="#" class="text-gray-300 hover:text-white">Manajemen Jadwal</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">Laporan Kompensasi</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">Notifikasi</a></li>
                    </ul>
                </div>

                <!-- Bantuan Links -->
                <div>
                    <h4 class="font-semibold text-lg">Bantuan</h4>
                    <ul class="mt-4 space-y-2">
                        <li><a href="#" class="text-gray-300 hover:text-white">Hubungi Kami</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">WhatsApp</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">FAQ</a></li>
                    </ul>
                </div>

                <!-- Ikuti Kami -->
                <div>
                    <h4 class="font-semibold text-lg">Ikuti Kami</h4>
                    <div class="flex gap-4 mt-4">
                        <a href="#" class="text-gray-300 hover:text-white text-xl"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-gray-300 hover:text-white text-xl"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-300 hover:text-white text-xl"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-gray-300 hover:text-white text-xl"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>

                <!-- Ikuti Universitas -->
                <div>
                    <h4 class="font-semibold text-lg">Ikuti Universitas Kami</h4>
                    <div class="flex gap-4 mt-4">
                        <a href="#" class="text-gray-300 hover:text-white text-xl"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-gray-300 hover:text-white text-xl"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-300 hover:text-white text-xl"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-gray-300 hover:text-white text-xl"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>

            <!-- Footer Bottom Section -->
            <div class="text-center mt-10">
                <p class="text-gray-500">&copy; 2025 Aplikasi Kompensasi. Semua hak dilindungi.</p>
            </div>
        </div>
    </footer>


</body>
</html>
