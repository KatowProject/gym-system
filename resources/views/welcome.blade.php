<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitZone - Sistem Informasi Gym</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #ff6b35;
            --secondary: #004e89;
            --dark: #1a1a2e;
            --light: #f7f7f7;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background: rgba(26, 26, 46, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
            color: var(--primary) !important;
        }

        .nav-link {
            color: #fff !important;
            margin: 0 10px;
            transition: color 0.3s;
        }

        .nav-link:hover {
            color: var(--primary) !important;
        }

        .hero {
            background: linear-gradient(135deg, var(--dark) 0%, var(--secondary) 100%);
            color: white;
            padding: 120px 0 80px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ff6b35" fill-opacity="0.1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,144C960,149,1056,139,1152,128C1248,117,1344,107,1392,101.3L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
            opacity: 0.5;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 1.3rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        .btn-primary {
            background: var(--primary);
            border: none;
            padding: 12px 40px;
            font-size: 1.1rem;
            border-radius: 50px;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background: #ff8555;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(255, 107, 53, 0.4);
        }

        .btn-outline-light {
            border: 2px solid white;
            padding: 12px 40px;
            font-size: 1.1rem;
            border-radius: 50px;
            transition: all 0.3s;
        }

        .btn-outline-light:hover {
            background: white;
            color: var(--dark);
            transform: translateY(-2px);
        }

        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary), #ff8555);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2rem;
            color: white;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 15px;
            color: var(--dark);
        }

        .section-subtitle {
            color: #666;
            font-size: 1.1rem;
            margin-bottom: 50px;
        }

        .stats {
            background: var(--primary);
            color: white;
            padding: 60px 0;
        }

        .stat-item h3 {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .pricing-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 5px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
            height: 100%;
        }

        .pricing-card:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 50px rgba(0, 0, 0, 0.2);
        }

        .pricing-card.featured {
            border: 3px solid var(--primary);
            transform: scale(1.05);
        }

        .price {
            font-size: 3rem;
            font-weight: bold;
            color: var(--primary);
        }

        footer {
            background: var(--dark);
            color: white;
            padding: 40px 0 20px;
        }

        .social-icon {
            width: 40px;
            height: 40px;
            background: var(--primary);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 0 5px;
            transition: all 0.3s;
        }

        .social-icon:hover {
            background: #ff8555;
            transform: translateY(-3px);
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="fas fa-dumbbell"></i> FitZone
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#fitur">Fitur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#harga">Harga</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#kontak">Kontak</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light ms-lg-3 mt-2 mt-lg-0" href="{{ route('login') }}">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary ms-2 mt-2 mt-lg-0" href="{{ route('register') }}">
                            <i class="fas fa-user-plus"></i> Daftar
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <h1>Kelola Gym Anda dengan Mudah</h1>
                    <p>Sistem informasi gym terlengkap untuk manajemen member, jadwal kelas, pembayaran, dan laporan
                        dalam satu platform.</p>
                    <div class="d-flex gap-3">
                        <a href="{{ route('register') }}" class="btn btn-primary">
                            <i class="fas fa-rocket"></i> Mulai Gratis
                        </a>
                        <a href="#fitur" class="btn btn-outline-light">
                            <i class="fas fa-info-circle"></i> Pelajari Lebih Lanjut
                        </a>
                    </div>
                    <p class="mt-3" style="font-size: 0.9rem; opacity: 0.8;">
                        Sudah punya akun? <a href="{{ route('login') }}" class="text-white" style="text-decoration: underline;">Login di sini</a>
                    </p>
                </div>
                <div class="col-lg-6 text-center mt-5 mt-lg-0">
                    <i class="fas fa-laptop-code" style="font-size: 15rem; opacity: 0.8;"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 mb-4">
                    <div class="stat-item">
                        <h3><i class="fas fa-users"></i> 5000+</h3>
                        <p>Member Aktif</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-item">
                        <h3><i class="fas fa-dumbbell"></i> 150+</h3>
                        <p>Gym Partner</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-item">
                        <h3><i class="fas fa-calendar-check"></i> 10k+</h3>
                        <p>Kelas Terselenggara</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-item">
                        <h3><i class="fas fa-star"></i> 4.9</h3>
                        <p>Rating Pengguna</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5" id="fitur">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="section-title">Fitur Unggulan</h2>
                <p class="section-subtitle">Semua yang Anda butuhkan untuk mengelola gym modern</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-id-card"></i>
                        </div>
                        <h4 class="text-center mb-3">Manajemen Member</h4>
                        <p class="text-center">Kelola data member, membership, dan tracking kehadiran dengan sistem yang
                            terintegrasi dan mudah digunakan.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <h4 class="text-center mb-3">Jadwal Kelas</h4>
                        <p class="text-center">Atur jadwal kelas fitness, yoga, dan program latihan lainnya dengan
                            kalender interaktif dan notifikasi otomatis.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <h4 class="text-center mb-3">Sistem Pembayaran</h4>
                        <p class="text-center">Proses pembayaran membership, perpanjangan, dan transaksi lainnya dengan
                            aman dan efisien.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h4 class="text-center mb-3">Laporan & Analitik</h4>
                        <p class="text-center">Dashboard lengkap dengan grafik dan laporan real-time untuk monitoring
                            performa bisnis gym Anda.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h4 class="text-center mb-3">Aplikasi Mobile</h4>
                        <p class="text-center">Akses sistem dari mana saja dengan aplikasi mobile yang responsif dan
                            user-friendly untuk admin dan member.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-bell"></i>
                        </div>
                        <h4 class="text-center mb-3">Notifikasi Otomatis</h4>
                        <p class="text-center">Kirim pengingat otomatis untuk jadwal kelas, pembayaran, dan informasi
                            penting lainnya ke member.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="py-5 bg-light" id="harga">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="section-title">Paket Harga</h2>
                <p class="section-subtitle">Pilih paket yang sesuai dengan kebutuhan gym Anda</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="pricing-card text-center">
                        <h3 class="mb-3">Starter</h3>
                        <div class="price mb-3">Rp 500K<span style="font-size: 1rem;">/bulan</span></div>
                        <ul class="list-unstyled mb-4">
                            <li class="mb-2"><i class="fas fa-check text-success"></i> Hingga 100 Member</li>
                            <li class="mb-2"><i class="fas fa-check text-success"></i> Manajemen Jadwal</li>
                            <li class="mb-2"><i class="fas fa-check text-success"></i> Laporan Dasar</li>
                            <li class="mb-2"><i class="fas fa-check text-success"></i> Support Email</li>
                        </ul>
                        <a href="#" class="btn btn-outline-primary">Pilih Paket</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="pricing-card featured text-center">
                        <div class="badge bg-primary mb-3">POPULER</div>
                        <h3 class="mb-3">Professional</h3>
                        <div class="price mb-3">Rp 1.2JT<span style="font-size: 1rem;">/bulan</span></div>
                        <ul class="list-unstyled mb-4">
                            <li class="mb-2"><i class="fas fa-check text-success"></i> Hingga 500 Member</li>
                            <li class="mb-2"><i class="fas fa-check text-success"></i> Semua Fitur Starter</li>
                            <li class="mb-2"><i class="fas fa-check text-success"></i> Aplikasi Mobile</li>
                            <li class="mb-2"><i class="fas fa-check text-success"></i> Analitik Lanjutan</li>
                            <li class="mb-2"><i class="fas fa-check text-success"></i> Support Prioritas</li>
                        </ul>
                        <a href="#" class="btn btn-primary">Pilih Paket</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="pricing-card text-center">
                        <h3 class="mb-3">Enterprise</h3>
                        <div class="price mb-3">Custom</div>
                        <ul class="list-unstyled mb-4">
                            <li class="mb-2"><i class="fas fa-check text-success"></i> Member Unlimited</li>
                            <li class="mb-2"><i class="fas fa-check text-success"></i> Semua Fitur Pro</li>
                            <li class="mb-2"><i class="fas fa-check text-success"></i> Custom Integration</li>
                            <li class="mb-2"><i class="fas fa-check text-success"></i> Dedicated Support</li>
                            <li class="mb-2"><i class="fas fa-check text-success"></i> Training & Onboarding</li>
                        </ul>
                        <a href="#" class="btn btn-outline-primary">Hubungi Kami</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5" style="background: linear-gradient(135deg, var(--secondary), var(--primary));">
        <div class="container py-5 text-center text-white">
            <h2 class="mb-4">Siap Mengembangkan Gym Anda?</h2>
            <p class="lead mb-4">Bergabunglah dengan ratusan gym yang telah mempercayai sistem kami</p>
            <a href="{{ route('register') }}" class="btn btn-light btn-lg">
                <i class="fas fa-gift"></i> Coba Gratis 14 Hari
            </a>
            <p class="mt-3">Sudah punya akun? <a href="{{ route('login') }}" class="text-white" style="text-decoration: underline;">Login di sini</a></p>
        </div>
    </section>

    <!-- Footer -->
    <footer id="kontak">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5><i class="fas fa-dumbbell"></i> FitZone</h5>
                    <p class="mt-3">Solusi sistem informasi gym terpercaya untuk mengelola bisnis fitness Anda dengan
                        lebih efisien.</p>
                    <div class="mt-3">
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Link Cepat</h5>
                    <ul class="list-unstyled mt-3">
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Tentang Kami</a>
                        </li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Fitur</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Harga</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Blog</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Kontak</h5>
                    <ul class="list-unstyled mt-3">
                        <li class="mb-2"><i class="fas fa-envelope"></i> info@fitzone.id</li>
                        <li class="mb-2"><i class="fas fa-phone"></i> +62 812-3456-7890</li>
                        <li class="mb-2"><i class="fas fa-map-marker-alt"></i> Jakarta, Indonesia</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4" style="border-color: rgba(255,255,255,0.1);">
            <div class="text-center">
                <p class="mb-0">&copy; 2024 FitZone. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
