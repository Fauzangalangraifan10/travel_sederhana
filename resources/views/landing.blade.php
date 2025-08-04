<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZTRAVEL - Travel Bus</title>

    <!-- Framework -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            font-family: 'Poppins', sans-serif;
            scroll-behavior: smooth;
        }

        /* Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            transition: background 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
            z-index: 1000;
        }
        .navbar.scrolled {
            background: rgba(255, 255, 255, 0.95) !important;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
            color: #fff !important;
        }
        .navbar.scrolled .navbar-brand {
            color: #007bff !important;
        }
        .nav-link {
            font-weight: 500;
            margin-left: 15px;
            color: #fff !important;
            transition: color 0.3s ease-in-out;
        }
        .navbar.scrolled .nav-link {
            color: #333 !important;
        }
        .nav-link:hover {
            color: #ffc107 !important;
        }

        /* Hero Section */
        .hero {
            position: relative;
            width: 100vw;
            height: 100vh;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }
        .hero-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            transition: opacity 1.5s ease-in-out;
            z-index: -1;
        }
        .hero-content {
            position: relative;
            z-index: 2;
        }
        .hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
        }
        .hero p {
            font-size: 1.2rem;
            margin-top: 10px;
        }
        .btn-custom {
            background: linear-gradient(45deg, #007bff, #0056b3);
            color: white;
            border: none;
            border-radius: 30px;
            padding: 10px 30px;
            font-weight: 500;
            transition: all 0.4s ease;
            margin-top: 20px;
        }
        .btn-custom:hover {
            background: linear-gradient(45deg, #0056b3, #007bff);
            transform: translateY(-2px);
        }

        /* Section Title */
        .section-title {
            font-weight: 700;
            color: #222;
            margin-bottom: 50px;
        }

        /* Rute & Harga */
        .package-card {
            border-radius: 15px;
            overflow: hidden;
            background: white;
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }
        .package-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 123, 255, 0.2);
        }
        .package-card img {
            height: 200px;
            object-fit: cover;
        }
        .card-body h5 {
            font-weight: 600;
        }
        .card-body p {
            font-size: 1.1rem;
            color: #007bff;
        }

        /* Footer */
        footer {
            background: #222;
            color: white;
            padding: 20px 0;
            margin-top: 50px;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="/">ZTRAVEL</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#rute">Rute & Harga</a></li>
                    <li class="nav-item"><a class="nav-link" href="/pesan">Pesan Tiket</a></li>
                    <li class="nav-item">
                        @auth
                            <a class="nav-link" href="/dashboard">Dashboard</a>
                            <a class="nav-link" href="{{ route('chat.index') }}">Chat</a>
                            <a class="nav-link" href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                               Logout
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                        @else
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        @endauth
                    </li>
                    
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="hero">
        <div id="bg1" class="hero-bg" style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('/images/desain1.png'); opacity: 1;"></div>
        <div id="bg2" class="hero-bg" style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('/images/desain2.png'); opacity: 0;"></div>

        <div class="hero-content" data-aos="fade-up" data-aos-duration="1000">
            <h1>Perjalanan Nyaman Bersama <span class="text-warning">ZTRAVEL</span></h1>
            <p>Nikmati pengalaman perjalanan terbaik dengan harga terjangkau</p>
            <a href="#rute" class="btn btn-custom">Lihat Rute</a>
        </div>
    </section>

    <!-- Rute & Harga -->
    <main class="container my-5" id="rute">
        <h3 class="text-center section-title" data-aos="fade-down">Rute & Harga Populer</h3>
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card package-card shadow">
                    <img src="https://source.unsplash.com/400x250/?bus,city" class="card-img-top" alt="Jakarta - Bandung">
                    <div class="card-body text-center">
                        <h5 class="card-title">Jakarta - Bandung</h5>
                        <p>Rp 150.000</p>
                        <a href="/pesan" class="btn btn-custom">Pesan Sekarang</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card package-card shadow">
                    <img src="https://source.unsplash.com/400x250/?bus,road" class="card-img-top" alt="Bandung - Yogyakarta">
                    <div class="card-body text-center">
                        <h5 class="card-title">Bandung - Yogyakarta</h5>
                        <p>Rp 300.000</p>
                        <a href="/pesan" class="btn btn-custom">Pesan Sekarang</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card package-card shadow">
                    <img src="https://source.unsplash.com/400x250/?bus,night" class="card-img-top" alt="Jakarta - Surabaya">
                    <div class="card-body text-center">
                        <h5 class="card-title">Jakarta - Surabaya</h5>
                        <p>Rp 400.000</p>
                        <a href="/pesan" class="btn btn-custom">Pesan Sekarang</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="text-center">
        <p class="mb-0">&copy; 2025 ZTRAVEL. Semua hak dilindungi.</p>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init();

        // Navbar scroll effect
        window.addEventListener('scroll', function () {
            const navbar = document.querySelector('.navbar');
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        });

        // Background slideshow fade
        const bg1 = document.getElementById('bg1');
        const bg2 = document.getElementById('bg2');
        let current = 1;

        setInterval(() => {
            if (current === 1) {
                bg1.style.opacity = "0";
                bg2.style.opacity = "1";
                current = 2;
            } else {
                bg1.style.opacity = "1";
                bg2.style.opacity = "0";
                current = 1;
            }
        }, 5000);
    </script>
</body>
</html>
