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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        html, body { margin: 0; padding: 0; width: 100%; height: 100%; font-family: 'Poppins', sans-serif; scroll-behavior: smooth; }
        .navbar { background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(12px); transition: background 0.3s ease-in-out, box-shadow 0.3s ease-in-out; z-index: 1000; }
        .navbar.scrolled { background: rgba(255, 255, 255, 0.95) !important; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .navbar-brand { font-weight: 700; font-size: 1.8rem; color: #fff !important; }
        .navbar.scrolled .navbar-brand { color: #007bff !important; }
        .nav-link { font-weight: 500; margin-left: 15px; color: #fff !important; transition: color 0.3s ease-in-out; }
        .navbar.scrolled .nav-link { color: #333 !important; }
        .nav-link:hover { color: #ffc107 !important; }
        .dropdown-menu { min-width: 180px; }
        .dropdown-menu .dropdown-item i { width: 18px; }
        .hero { position: relative; width: 100vw; height: 100vh; display: flex; align-items: center; justify-content: center; text-align: center; color: white; }
        .hero-bg { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-size: cover; background-position: center; background-repeat: no-repeat; transition: opacity 1.5s ease-in-out; z-index: -1; }
        .hero-content { position: relative; z-index: 2; }
        .hero h1 { font-size: 3.5rem; font-weight: 700; }
        .hero p { font-size: 1.2rem; margin-top: 10px; }
        .btn-custom { background: linear-gradient(45deg, #007bff, #0056b3); color: white; border: none; border-radius: 30px; padding: 10px 30px; font-weight: 500; transition: all 0.4s ease; margin-top: 20px; }
        .btn-custom:hover { background: linear-gradient(45deg, #0056b3, #007bff); transform: translateY(-2px); }
        .section-title { font-weight: 700; color: #222; margin-bottom: 50px; }
        .feature-box { text-align: center; padding: 20px; border-radius: 10px; background: #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.05); transition: transform 0.3s ease; }
        .feature-box:hover { transform: translateY(-10px); }
        .package-card { border-radius: 15px; overflow: hidden; background: white; transition: transform 0.4s ease, box-shadow 0.4s ease; }
        .package-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0, 123, 255, 0.2); }
        .package-card img { height: 200px; object-fit: cover; }
        .card-body h5 { font-weight: 600; }
        .card-body p { font-size: 1.1rem; color: #007bff; }
        .testimonial { background: #f8f9fa; padding: 40px; border-radius: 10px; }
        .faq-item { margin-bottom: 15px; }
        .faq-item button { width: 100%; text-align: left; }
        footer { background: #222; color: white; padding: 20px 0; margin-top: 50px; }
        #chatWidget { position: fixed; bottom: 20px; right: 20px; width: 300px; background: white; border: 1px solid #ccc; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); display: none; flex-direction: column; }
        #chatHeader { background: #007bff; color: white; padding: 10px; border-top-left-radius: 10px; border-top-right-radius: 10px; cursor: pointer; }
        #chatBody { height: 200px; overflow-y: auto; padding: 10px; }
        #chatFooter { display: flex; }
        #chatFooter input { flex: 1; border: none; border-top: 1px solid #ccc; padding: 10px; }
        #chatFooter button { border: none; background: #007bff; color: white; padding: 10px 15px; }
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
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#hero">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#features">Fitur</a></li>
                    <li class="nav-item"><a class="nav-link" href="#rute">Rute & Harga</a></li>
                    <li class="nav-item"><a class="nav-link" href="#testimoni">Testimoni</a></li>
                    <li class="nav-item"><a class="nav-link" href="#faq">FAQ</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
                    
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0d6efd&color=fff&size=32"
                                    alt="Avatar"
                                    class="rounded-circle me-2"
                                    width="32"
                                    height="32">
                                <span>{{ Auth::user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown">
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                        <i class="fas fa-user me-2"></i> Profil Saya
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-danger" href="#" 
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    @endauth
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

    <!-- Fitur -->
    <section class="container my-5" id="features">
        <h3 class="text-center section-title" data-aos="fade-down">Fitur Unggulan</h3>
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-box">
                    <h5>✅ Pemesanan Online</h5>
                    <p>Mudah pesan tiket tanpa ribet, langsung dari website.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-box">
                    <h5>🚌 Armada Terbaru</h5>
                    <p>Armada nyaman, aman, dan terawat untuk perjalanan terbaik.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-box">
                    <h5>💬 Chat Pemilik</h5>
                    <p>Chat langsung dengan pemilik mobil setelah booking.</p>
                </div>
            </div>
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

    <!-- Testimoni -->
    <section class="container my-5" id="testimoni">
        <h3 class="text-center section-title" data-aos="fade-down">Testimoni Pelanggan</h3>
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="testimonial text-center">
                    <p>"Perjalanan nyaman, driver ramah, recommended!"</p>
                    <h6>- Budi, Jakarta</h6>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="testimonial text-center">
                    <p>"Harga terjangkau, pelayanan memuaskan!"</p>
                    <h6>- Siti, Bandung</h6>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="testimonial text-center">
                    <p>"Pemesanan cepat dan gampang, mantap ZTravel!"</p>
                    <h6>- Andi, Yogyakarta</h6>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="container my-5" id="faq">
        <h3 class="text-center section-title" data-aos="fade-down">FAQ</h3>
        <div class="faq-item" data-aos="fade-up">
            <button class="btn btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#faq1">Bagaimana cara pesan tiket?</button>
            <div id="faq1" class="collapse mt-2">Anda bisa pesan tiket langsung melalui website kami di menu "Pesan Tiket".</div>
        </div>
        <div class="faq-item" data-aos="fade-up" data-aos-delay="100">
            <button class="btn btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#faq2">Apakah ada refund?</button>
            <div id="faq2" class="collapse mt-2">Refund dapat dilakukan sesuai dengan syarat & ketentuan yang berlaku.</div>
        </div>
    </section>

    <!-- Kontak -->
    <section class="container my-5" id="kontak">
        <h3 class="text-center section-title" data-aos="fade-down">Kontak Kami</h3>
        <form class="row g-3">
            <div class="col-md-6">
                <input type="text" class="form-control" placeholder="Nama Lengkap" required>
            </div>
            <div class="col-md-6">
                <input type="email" class="form-control" placeholder="Email" required>
            </div>
            <div class="col-12">
                <textarea class="form-control" placeholder="Pesan Anda" rows="4" required></textarea>
            </div>
            <div class="col-12 text-center">
                <button class="btn btn-custom" type="submit">Kirim Pesan</button>
            </div>
        </form>
    </section>

    <!-- Chat Widget -->
    @auth
    <div id="chatWidget">
        <div id="chatHeader">Chat dengan Pemilik Mobil</div>
        <div id="chatBody"></div>
        <div id="chatFooter">
            <input type="text" id="chatInput" placeholder="Ketik pesan...">
            <button id="sendChat">Kirim</button>
        </div>
    </div>
    @endauth

    <!-- Footer -->
    <footer class="text-center">
        <p class="mb-0">&copy; 2025 ZTRAVEL. Semua hak dilindungi.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init();
        window.addEventListener('scroll', () => {
            document.querySelector('.navbar').classList.toggle('scrolled', window.scrollY > 50);
        });

        const bg1 = document.getElementById('bg1'), bg2 = document.getElementById('bg2');
        let current = 1;
        setInterval(() => {
            if (current === 1) { bg1.style.opacity = "0"; bg2.style.opacity = "1"; current = 2; }
            else { bg1.style.opacity = "1"; bg2.style.opacity = "0"; current = 1; }
        }, 5000);

        const chatWidget = document.getElementById('chatWidget');
        const chatHeader = document.getElementById('chatHeader');
        const chatBody = document.getElementById('chatBody');
        const chatInput = document.getElementById('chatInput');
        const sendChat = document.getElementById('sendChat');

        if(chatHeader){
            chatHeader.addEventListener('click', () => {
                chatWidget.style.height = chatWidget.style.height === '300px' ? '40px' : '300px';
                chatBody.style.display = chatBody.style.display === 'none' ? 'block' : 'none';
                document.getElementById('chatFooter').style.display = document.getElementById('chatFooter').style.display === 'none' ? 'flex' : 'none';
            });

            sendChat.addEventListener('click', () => {
                if (chatInput.value.trim() !== "") {
                    const message = document.createElement('div');
                    message.textContent = chatInput.value;
                    message.style.padding = "5px";
                    chatBody.appendChild(message);
                    chatInput.value = "";
                    chatBody.scrollTop = chatBody.scrollHeight;
                }
            });
        }
    </script>
</body>
</html>
