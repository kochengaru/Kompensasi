<!doctype html>
<html lang="en" data-bs-theme="auto">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.122.0">
    <title>Fast Kompensasi</title>

    <link rel="canonical" href="https://getbootstrap.com/docs/5.3/examples/carousel/">
    @vite([
    'resources/css/app.css',
    'resources/css/main.css',
    'resources/js/app.js'
    
    ])

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@docsearch/css@3">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="carousel.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

</head>
<body>
    <!-- SVG Symbols -->
    <svg xmlns="http://www.w3.org/2000/svg" class="d-none">
        <symbol id="check2" viewBox="0 0 16 16">
            <path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/>
        </symbol>
        <symbol id="circle-half" viewBox="0 0 16 16">
            <path d="M8 15A7 7 0 1 0 8 1v14zm0 1A8 8 0 1 1 8 0a8 8 0 0 1 0 16z"/>
        </symbol>
        <symbol id="moon-stars-fill" viewBox="0 0 16 16">
            <path d="M6 .278a.768.768 0 0 1 .08.858 7.208 7.208 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277.527 0 1.04-.055 1.533-.16a.787.787 0 0 1 .81.316.733.733 0 0 1-.031.893A8.349 8.349 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.752.752 0 0 1 6 .278z"/>
            <path d="M10.794 3.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387a1.734 1.734 0 0 0-1.097 1.097l-.387 1.162a.217.217 0 0 1-.412 0l-.387-1.162A1.734 1.734 0 0 0 9.31 6.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387a1.734 1.734 0 0 0 1.097-1.097l.387-1.162zM13.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.156 1.156 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.156 1.156 0 0 0-.732-.732l-.774-.258a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732L13.863.1z"/>
        </symbol>
        <symbol id="sun-fill" viewBox="0 0 16 16">
            <path d="M8 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0zm0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13zm8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5zM3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8zm10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0zm-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707zM4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708z"/>
        </symbol>
    </svg>

    <!-- Header -->
    <header data-bs-theme="dark" style="height: 120px;">
        <div class="container-fluid d-flex align-items-center justify-content-between">
            <span class="brand-title">Fast Kompensasi</span>
            <nav class="navbar navbar-expand-md navbar-dark">
                <div class="collapse navbar-collapse justify-content-center" id="navbarCollapse">
                    <ul class="navbar-nav mb-2 mb-md-0">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="#">Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#tentang">Tentang</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#profil">Profil Pengembang</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#kontak">Kontak</a>
                        </li>
                    </ul>
                </div>
            </nav>
            <div class="d-flex">
                <a href="{{ route('login') }}" class="btn btn-outline-light me-2">Login</a>
                <a href="{{ route('register') }}" class="btn btn-outline-success">Register</a>
            </div>
        </div>
    </header>

    <main>
        <!-- Carousel Section -->
        <div id="myCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="2"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active" style="background-image: url('/images/informatika.jpg.jpeg'); position: relative; background-size: cover; background-position: center;">
                    <div class="carousel-overlay"></div>
                    <div class="container">
                        <div class="carousel-caption text-start">
                            <h1>Pengelolaan Kompensasi Lebih Mudah</h1>
                            <p>Sistem yang mempermudah proses kompensasi dengan transparansi dan akurasi tinggi.</p>
                            <p><a class="btn btn-lg btn-primary" href="{{ route('login') }}">Mulai Sekarang</a></p>
                        </div>
                    </div>
                </div>
                <div class="carousel-item" style="background-image: url('/images/labor.jpeg'); position: relative; background-size: cover; background-position: center;">
                    <div class="carousel-overlay"></div>
                    <div class="container">
                        <div class="carousel-caption">
                            <h1>Manajemen Data Kompensasi Terintegrasi</h1>
                            <p>Pantau dan kelola data kompensasi mahasiswa secara efisien dengan sistem otomatisasi.</p>
                            <p><a class="btn btn-lg btn-primary" href="{{ route('login') }}">Pelajari Lebih Lanjut</a></p>
                        </div>
                    </div>
                </div>
                <div class="carousel-item" style="background-image: url('/images/labor2.jpeg'); position: relative; background-size: cover; background-position: center;">
                    <div class="carousel-overlay"></div>
                    <div class="container">
                        <div class="carousel-caption text-end">
                            <h1>Berikan Pengalaman Terbaik</h1>
                            <p>Sistem kami dirancang untuk memberikan pengalaman yang mudah bagi pengguna.</p>
                            <p><a class="btn btn-lg btn-primary" href="{{ route('login') }}">Jelajahi Fitur</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Marketing Section -->
        <div class="container marketing">
            <!-- Three columns section -->
            <!-- Three columns section -->
<div class="row text-center">
    <div class="col-lg-4">
        <img src="/images/kompen.jpg" alt="Proses Kompensasi" class="rounded-circle mb-3" width="140" height="140">
        <h2 class="fw-normal">Proses Kompensasi</h2>
        <p>Mempermudah mahasiswa dalam mengajukan dan menyelesaikan kompensasi tanpa prosedur yang rumit.</p>
        <p><a class="btn btn-secondary" href="#">Pelajari Selengkapnya &raquo;</a></p>
    </div>
    <div class="col-lg-4">
        <img src="/images/monitoring.jpg" alt="Monitoring Data" class="rounded-circle mb-3" width="140" height="140">
        <h2 class="fw-normal">Monitoring Data</h2>
        <p>Admin labor dapat memantau semua data kompensasi mahasiswa dengan transparansi dan akurasi tinggi.</p>
        <p><a class="btn btn-secondary" href="#">Lihat Detail &raquo;</a></p>
    </div>
    <div class="col-lg-4">
        <img src="/images/akses.jpg" alt="Sistem Terintegrasi" class="rounded-circle mb-3" width="140" height="140">
        <h2 class="fw-normal">Kemudahan Akses</h2>
        <p>Sistem dirancang agar mahasiswa dapat mengakses informasi kompensasi kapan saja dan di mana saja secara online.</p>
        <p><a class="btn btn-secondary" href="#">Jelajahi Sistem &raquo;</a></p>
    </div>
</div>



            <hr class="featurette-divider">

            <!-- About Section -->
            <div class="container my-5">
                <div class="row align-items-center">
                    <div id="tentang" class="col-md-6">
                        <h2 class="fw-bold mb-3">Tentang Aplikasi Kompensasi</h2>
                        <div class="text-justify" style="font-family: 'Roboto', Arial, sans-serif; line-height: 1.8; text-align: justify;">
                            <h2 class="fw-bold mb-4" style="text-align: center;"></h2>
                            <p>
                                <strong>Aplikasi Kompensasi</strong> adalah sebuah inovasi digital yang dirancang untuk memudahkan pengelolaan aktivitas kompensasi di laboratorium.
                                Dengan pendekatan modern, aplikasi ini memberikan kemudahan dalam mengatur jadwal, mengelola laporan, dan menyediakan notifikasi yang informatif bagi seluruh pengguna.
                            </p>
                            <p>
                                Dibangun dengan teknologi terkini, aplikasi ini mendukung proses yang terstruktur dan efisien, memungkinkan mahasiswa untuk memenuhi tanggung jawab kompensasi mereka dengan lebih mudah.
                                Selain itu, aplikasi ini memberikan transparansi dalam setiap langkah, memastikan semua informasi dapat diakses secara real-time dan dapat dipercaya.
                            </p>
                            <p>
                                Fitur unggulan aplikasi ini meliputi:
                            </p>
                            <ul style="text-align: left; padding-left: 1.5rem; line-height: 1.8;">
                                <li><strong>Manajemen Jadwal:</strong> Kemudahan dalam mengatur jadwal kompensasi secara fleksibel dan terorganisir.</li>
                                <li><strong>Pengelolaan Laporan:</strong> Sistem terpusat untuk mencatat, menyimpan, dan memantau laporan kompensasi secara otomatis.</li>
                                <li><strong>Notifikasi Real-Time:</strong> Pemberitahuan langsung untuk mengingatkan mahasiswa dan pengelola tentang jadwal atau tugas yang harus diselesaikan.</li>
                                <li><strong>Transparansi Data:</strong> Memberikan akses mudah untuk memantau riwayat dan status kompensasi dengan akurasi tinggi.</li>
                            </ul>
                            <p>
                                Dengan fitur-fitur ini, aplikasi kompensasi tidak hanya membantu mempermudah pengelolaan laboratorium, tetapi juga memberikan pengalaman yang profesional, efisien, dan terpercaya bagi penggunanya.
                            </p>
                            <p style="text-align: center;">
                                <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Pelajari Lebih Lanjut</a>
                            </p>
                        </div>

                    </div>
                    <div class="col-md-6 text-center">
                        <img src="/images/canva.jpg" alt="Tentang Aplikasi Kompensasi" class="img-fluid rounded shadow">
                    </div>
                </div>
            </div>

            <hr class="featurette-divider">

            <!-- Additional Featurettes -->
            <div id="profil" class="container my-5">
                <h2 class="fw-bold text-center mb-4">Profil Pengembang</h2>
                <p class="text-justify" style="font-family: 'Roboto', Arial, sans-serif; line-height: 1.8; text-align: justify;">
                    Aplikasi ini dikembangkan oleh mahasiswa dalam rangka memenuhi tugas akhir untuk mata kuliah <strong>Pemrograman Web Framework</strong> pada semester 5. Proyek ini digunakan sebagai bahan pembelajaran untuk mahasiswa dalam memahami dan mengimplementasikan konsep-konsep pemrograman web, seperti pengelolaan basis data, manajemen jadwal, dan interaksi pengguna melalui antarmuka yang ramah.
                    <br><br>
                    Seluruh tim pengembang berfokus pada pembuatan aplikasi yang dapat mempermudah pengelolaan kompensasi di lingkungan laboratorium, dengan tetap mengutamakan efisiensi, kemudahan penggunaan, dan transparansi data. Proyek ini bertujuan untuk memberikan pengalaman belajar yang aplikatif, serta menjadi sarana bagi mahasiswa untuk mengasah keterampilan teknis dan kemampuan kerja tim dalam pengembangan perangkat lunak.
                </p>

                <div class="row text-center">
                    <!-- Pengembang 1 -->
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card border-0 shadow-sm">
                            <img src="/images/developer1.jpg" alt="Nama Pengembang 1" class="card-img-top rounded-circle mx-auto mt-3" style="width: 140px; height: 140px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title fw-bold">Lukman Nul Hakim</h5>
                                <p class="card-text fw-bold fst-italic mb-0">Programer</p>
                            </div>
                        </div>
                    </div>
                    <!-- Pengembang 2 -->
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card border-0 shadow-sm">
                            <img src="/images/developer2.jpg" alt="Nama Pengembang 2" class="card-img-top rounded-circle mx-auto mt-3" style="width: 140px; height: 140px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title fw-bold">Aryan Saputra</h5>
                                <p class="card-text fw-bold fst-italic mb-0">System Analyst</p>
                            </div>
                        </div>
                    </div>
                    <!-- Pengembang 3 -->
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card border-0 shadow-sm">
                            <img src="/images/developer3.jpg" alt="Nama Pengembang 3" class="card-img-top rounded-circle mx-auto mt-3" style="width: 140px; height: 140px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title fw-bold">Agung Romadhan</h5>
                                <p class="card-text fw-bold fst-italic mb-0">Programer</p>
                            </div>
                        </div>
                    </div>
                    <!-- Pengembang 4 -->
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card border-0 shadow-sm">
                            <img src="/images/sur.jpg" alt="Nama Pengembang 4" class="card-img-top rounded-circle mx-auto mt-3" style="width: 140px; height: 140px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title fw-bold">Surya Darma Putra</h5>
                                <p class="card-text fw-bold fst-italic mb-0">UI/UX Designer</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="featurette-divider">

            <div class="container my-5">
                <h2 class="fw-bold mb-4 text-center">Berita Terbaru Kampus</h2>
                <div class="row">
                    <!-- Article 1 -->
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm">
                            <!-- Gambar dari URL -->
                            <img src="https://diskominfotik.bengkaliskab.go.id/asset/berita/original/39015061939-limbah_oli_polbeng.jpg" class="card-img-top" alt="Artikel 1">
                            <div class="card-body">
                                <h5 class="card-title">Politeknik Negeri Bengkalis Gelar Workshop Inovasi Teknologi Pemanfaatan Limbah Oli</h5>
                                <p class="card-text">BENGKALIS - Politeknik Negeri Bengkalis mengadakan Workshop yang bertajuk Pemanfaatan Limbah Oli dan Bahaya Lingkungan dari Kegiatan Produksi UMKM, belum lama ini di Kampus Politeknik Negeri Bengkalis.

                                    Acara ini merupakan bagian dari Program Inovasi Kreatif Mitra Vokasi, Politeknik Negeri Bengkalis bersama dengan Direktorat Akademik Pendidikan Tinggi Vokasi. Klik untuk membaca lebih lanjut...</p>
                                <a href="https://diskominfotik.bengkaliskab.go.id/web/detailberita/19432/politeknik-negeri-bengkalis-gelar-workshop-inovasi-teknologi-pemanfaatan-limbah-oli" class="btn btn-primary">Baca Selengkapnya</a>
                            </div>
                        </div>
                    </div>

                    <!-- Article 2 -->
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm">
                            <!-- Gambar dari URL -->
                            <img src="https://www.riau1.com/assets/2024/12/17/1734420584-politeknik-negeri-bengkalis-diharapkan-mampu-bersaing-di-tingkat-global.jpg" class="card-img-top" alt="Artikel 2">
                            <div class="card-body">
                                <h5 class="card-title">Politeknik Negeri Bengkalis Diharapkan Mampu Bersaing di Tingkat Global</h5>
                                <p class="card-text">RIAU1.COM - Plt Staf Ahli Bupati Bidang Ekonomi, Keuangan dan Pembangunan Setdakab Bengkalis, H. Khairi Fahrizal, menghadiri Upacara Pelantikan Prodi Taruna Kemaritiman Politeknik Negeri Bengkalis, Senin 16 Desember 2024, di Desa Simpang Ayam, Kecamatan Bengkalis.

                                    Dalam sambutannya H. Khairi Fahrizal mengucapkan selamat dan tahniah kepada 60 orang taruna-taruni angkatan ke-X jurusan Kemaritiman Politeknik Negeri Bengkalis Tahun 2024 yang baru dilantik dan berharap... Klik untuk membaca selengkapnya dan mendapatkan informasi lebih lanjut.</p>
                                <a href="https://www.riau1.com/berita/bengkalis/politeknik-negeri-bengkalis-diharapkan-mampu-bersaing-di-tingkat-global" class="btn btn-primary">Baca Selengkapnya</a>
                            </div>
                        </div>
                    </div>

                    <!-- Article 3 -->
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm">
                            <!-- Gambar dari URL -->
                            <img src="https://diskominfotik.bengkaliskab.go.id/asset/berita/original/95318027430-img-20241128-wa0017.jpg" class="card-img-top" alt="Artikel 3">
                            <div class="card-body">
                                <h5 class="card-title">Bupati Bengkalis Sambut Baik Seminar Nasional Industri dan Teknologi 2024 Politeknik Negeri Bengkalis</h5>
                                <p class="card-text">BENGKALIS - Bupati Bengkalis diwakili Wakil Bupati H. Bagus Santoso menyambut baik Seminar Nasional Industri dan Teknologi (SNIT) 2024, yang diselenggarakan Politeknik Negeri Bengkalis. Kami menyediakan berita penting untuk mahasiswa.</p>
                                <a href="https://diskominfotik.bengkaliskab.go.id/web/detailberita/19594/bupati-bengkalis-sambut-baik-seminar-nasional-industri-dan-teknologi-2024-politeknik-negeri-bengkalis" class="btn btn-primary">Baca Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>




    <!-- /END THE FEATURETTES -->

  </div><!-- /.container -->


<!-- Footer -->
<footer class="footer bg-dark text-white py-5">
    <div class="container">
        <!-- Bagian Header -->
        <div class="row">
            <div id="kontak" class="col-lg-12 text-center mb-4">
                <h2 class="fw-bold">Kontak</h2>
            </div>
        </div>

        <!-- Bagian Konten Utama -->
        <div class="d-flex justify-content-between flex-wrap text-start">
            <div class="col-md-2">
                <h4 class="fw-bold">Website</h4>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-white-50 text-decoration-none">Beranda</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Tentang</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Profil Pengembang</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Kontak</a></li>
                </ul>
            </div>
            <div class="col-md-2">
                <h4 class="fw-bold">Layanan</h4>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-white-50 text-decoration-none">Manajemen Jadwal</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Laporan Kompensasi</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Notifikasi</a></li>
                </ul>
            </div>

            <div class="col-md-2">
                <h4 class="fw-bold">Bantuan</h4>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-white-50 text-decoration-none">Hubungi Kami</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">081266422466</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">FAQ</a></li>
                </ul>
            </div>

            <div class="col-md-3">
                <h4 class="fw-bold">Ikuti Kami</h4>
                <div class="d-flex gap-3">
                    <a href="#" class="text-white fs-5"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-white fs-5"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-white fs-5"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-white fs-5"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>

            <!-- Pemanis -->
            <div class="col-md-3 d-flex align-items-center">
                <h4 class="fw-bold me-3"></h4>
                <p class="text-white-50 fst-italic mb-0">
                    "Meningkatkan transparansi, mempercepat penyelesaian tugas, dan mendukung keadilan dalam setiap langkah kompensasi."
                </p>
            </div>
        </div>

        <!-- Bagian Footer -->
        <div class="row mt-4">
            <div class="col-12 text-center">
                <p class="text-white-50">&copy; 2025 Aplikasi Kompensasi. Semua hak dilindungi.</p>
            </div>
        </div>
    </div>
</footer>


</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    </body>
</html>
