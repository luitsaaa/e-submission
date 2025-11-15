<!-- ========================================== -->
<!-- resources/views/welcome.blade.php -->
<!-- ========================================== -->

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Submission Platform - Sistem Pengumpulan Tugas</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4f46e5;
            --secondary: #6366f1;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .hero {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .feature-card {
            transition: all 0.3s;
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.15);
        }
        .feature-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-3 fw-bold mb-4">E-Submission Platform</h1>
                    <p class="lead mb-4">
                        Platform modern untuk pengumpulan tugas mahasiswa. 
                        Kelola tugas dengan mudah, berikan feedback secara real-time, 
                        dan pantau progress mahasiswa dalam satu tempat.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="{{ route('login') }}" class="btn btn-light btn-lg px-5">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg px-5">
                            <i class="fas fa-user-plus me-2"></i>Register
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <i class="fas fa-graduation-cap" style="font-size: 300px; opacity: 0.2;"></i>
                </div>
            </div>
        </div>
    </div>

    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Fitur Unggulan</h2>
                <p class="text-muted">Semua yang Anda butuhkan untuk mengelola tugas mahasiswa</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center">
                            <div class="feature-icon mx-auto">
                                <i class="fas fa-upload"></i>
                            </div>
                            <h5 class="card-title">Upload Mudah</h5>
                            <p class="card-text text-muted">
                                Mahasiswa dapat mengupload tugas dalam berbagai format (PDF, DOC, ZIP) 
                                dengan antarmuka yang user-friendly.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center">
                            <div class="feature-icon mx-auto">
                                <i class="fas fa-star"></i>
                            </div>
                            <h5 class="card-title">Penilaian Real-time</h5>
                            <p class="card-text text-muted">
                                Dosen dapat memberikan nilai dan feedback langsung. 
                                Mahasiswa akan menerima notifikasi instant.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center">
                            <div class="feature-icon mx-auto">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h5 class="card-title">Tracking Progress</h5>
                            <p class="card-text text-muted">
                                Dashboard interaktif untuk memantau statistik pengumpulan 
                                dan performa mahasiswa.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center">
                            <div class="feature-icon mx-auto">
                                <i class="fas fa-search"></i>
                            </div>
                            <h5 class="card-title">Pencarian Canggih</h5>
                            <p class="card-text text-muted">
                                Cari tugas berdasarkan nama mahasiswa, judul tugas, 
                                atau mata kuliah dengan cepat.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center">
                            <div class="feature-icon mx-auto">
                                <i class="fas fa-lock"></i>
                            </div>
                            <h5 class="card-title">Keamanan Terjamin</h5>
                            <p class="card-text text-muted">
                                Sistem autentikasi dan role-based access control 
                                untuk keamanan data maksimal.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center">
                            <div class="feature-icon mx-auto">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <h5 class="card-title">Responsive Design</h5>
                            <p class="card-text text-muted">
                                Akses dari mana saja, kapan saja. 
                                Tampilan optimal di desktop, tablet, dan mobile.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container text-center">
            <h2 class="fw-bold mb-4">Siap Untuk Memulai?</h2>
            <p class="lead text-muted mb-4">
                Bergabunglah dengan ribuan institusi pendidikan yang telah menggunakan platform kami
            </p>
            <div class="d-flex gap-3 justify-content-center">
                <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-5">
                    <i class="fas fa-rocket me-2"></i>Mulai Sekarang
                </a>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-white py-4">
        <div class="container text-center">
            <p class="mb-0">&copy; {{ date('Y') }} E-Submission Platform. All rights reserved.</p>
            <small class="text-muted">Built with Laravel & Bootstrap</small>
        </div>
    </footer>
</body>
</html>