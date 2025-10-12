<!doctype html>
<html lang="id">
  <head>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laundry App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
      body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        position: relative;
        overflow-x: hidden;
        background-color: #f8f9fa;
      }
      
      /* Background dengan animasi looping yang lebih WAH */
      .animated-background {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        overflow: hidden;
        background: linear-gradient(135deg, #6A11CB 0%, #2575FC 50%, #8A2BE2 100%);
      }
      
      /* Particles animation - Lebih banyak dan lebih dinamis */
      .particles {
        position: absolute;
        width: 100%;
        height: 100%;
        z-index: 1;
        overflow: hidden;
      }
      
      .particle {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.8);
        animation: floatParticle 20s infinite ease-in-out;
      }
      
      /* Membuat partikel dengan berbagai ukuran dan posisi */
      .particle:nth-child(1) {
        width: 6px;
        height: 6px;
        top: 20%;
        left: 10%;
        animation-duration: 25s;
        animation-delay: 0s;
      }
      
      .particle:nth-child(2) {
        width: 10px;
        height: 10px;
        top: 60%;
        left: 20%;
        animation-duration: 20s;
        animation-delay: 2s;
        background: rgba(166, 110, 255, 0.7);
      }
      
      .particle:nth-child(3) {
        width: 8px;
        height: 8px;
        top: 40%;
        left: 35%;
        animation-duration: 30s;
        animation-delay: 4s;
        background: rgba(255, 255, 255, 0.9);
      }
      
      .particle:nth-child(4) {
        width: 12px;
        height: 12px;
        top: 70%;
        left: 50%;
        animation-duration: 22s;
        animation-delay: 1s;
        background: rgba(120, 160, 255, 0.7);
      }
      
      .particle:nth-child(5) {
        width: 5px;
        height: 5px;
        top: 30%;
        left: 55%;
        animation-duration: 28s;
        animation-delay: 3s;
      }
      
      .particle:nth-child(6) {
        width: 9px;
        height: 9px;
        top: 80%;
        left: 65%;
        animation-duration: 26s;
        animation-delay: 5s;
        background: rgba(200, 150, 255, 0.7);
      }
      
      .particle:nth-child(7) {
        width: 15px;
        height: 15px;
        top: 25%;
        left: 70%;
        animation-duration: 32s;
        animation-delay: 2s;
        background: rgba(150, 180, 255, 0.6);
      }
      
      .particle:nth-child(8) {
        width: 7px;
        height: 7px;
        top: 50%;
        left: 80%;
        animation-duration: 24s;
        animation-delay: 6s;
      }
      
      .particle:nth-child(9) {
        width: 11px;
        height: 11px;
        top: 65%;
        left: 30%;
        animation-duration: 29s;
        animation-delay: 3s;
        background: rgba(180, 140, 255, 0.7);
      }
      
      .particle:nth-child(10) {
        width: 14px;
        height: 14px;
        top: 15%;
        left: 90%;
        animation-duration: 35s;
        animation-delay: 1s;
        background: rgba(140, 170, 255, 0.6);
      }
      
      /* Tambahkan lebih banyak partikel untuk efek yang lebih kaya */
      .particle:nth-child(11) {
        width: 8px;
        height: 8px;
        top: 75%;
        left: 5%;
        animation-duration: 27s;
        animation-delay: 4s;
        background: rgba(220, 180, 255, 0.6);
      }
      
      .particle:nth-child(12) {
        width: 13px;
        height: 13px;
        top: 45%;
        left: 95%;
        animation-duration: 31s;
        animation-delay: 2s;
        background: rgba(170, 150, 255, 0.7);
      }
      
      @keyframes floatParticle {
        0% {
          transform: translate(0, 0) rotate(0deg) scale(1);
          opacity: 0.7;
        }
        25% {
          transform: translate(40px, 60px) rotate(90deg) scale(1.2);
          opacity: 1;
        }
        50% {
          transform: translate(80px, 20px) rotate(180deg) scale(0.8);
          opacity: 0.8;
        }
        75% {
          transform: translate(30px, 70px) rotate(270deg) scale(1.1);
          opacity: 0.9;
        }
        100% {
          transform: translate(0, 0) rotate(360deg) scale(1);
          opacity: 0.7;
        }
      }
      
      /* Gradient rings animation */
      .gradient-rings {
        position: absolute;
        width: 100%;
        height: 100%;
        overflow: hidden;
        z-index: 0;
      }
      
      .ring {
        position: absolute;
        border-radius: 50%;
        border: 2px solid transparent;
        animation: pulseRing 15s infinite linear;
        opacity: 0.3;
      }
      
      .ring-1 {
        width: 300px;
        height: 300px;
        top: -150px;
        left: -150px;
        border-image: linear-gradient(45deg, #6A11CB, #2575FC, #8A2BE2);
        border-image-slice: 1;
        animation-duration: 25s;
      }
      
      .ring-2 {
        width: 500px;
        height: 500px;
        bottom: -250px;
        right: -250px;
        border-image: linear-gradient(135deg, #8A2BE2, #2575FC, #6A11CB);
        border-image-slice: 1;
        animation-duration: 30s;
        animation-delay: 5s;
      }
      
      .ring-3 {
        width: 400px;
        height: 400px;
        top: 50%;
        left: 70%;
        border-image: linear-gradient(225deg, #2575FC, #6A11CB, #8A2BE2);
        border-image-slice: 1;
        animation-duration: 35s;
        animation-delay: 10s;
      }
      
      @keyframes pulseRing {
        0% {
          transform: scale(1) rotate(0deg);
          opacity: 0.2;
        }
        50% {
          transform: scale(1.2) rotate(180deg);
          opacity: 0.4;
        }
        100% {
          transform: scale(1) rotate(360deg);
          opacity: 0.2;
        }
      }
      
      /* Floating shapes yang lebih aesthetic */
      .floating-shapes {
        position: absolute;
        width: 100%;
        height: 100%;
        overflow: hidden;
        z-index: 0;
      }
      
      .shape {
        position: absolute;
        opacity: 0.15;
        animation: floatShape 30s infinite linear;
        background: linear-gradient(45deg, rgba(255, 255, 255, 0.2), rgba(200, 180, 255, 0.3));
        backdrop-filter: blur(2px);
      }
      
      .shape-circle {
        width: 250px;
        height: 250px;
        border-radius: 50%;
        top: 10%;
        left: 5%;
        animation-delay: 0s;
        animation-duration: 40s;
      }
      
      .shape-triangle {
        width: 0;
        height: 0;
        border-left: 120px solid transparent;
        border-right: 120px solid transparent;
        border-bottom: 208px solid rgba(255, 255, 255, 0.25);
        top: 60%;
        right: 8%;
        animation-delay: 8s;
        animation-duration: 45s;
        background: none;
      }
      
      .shape-square {
        width: 180px;
        height: 180px;
        bottom: 15%;
        left: 15%;
        animation-delay: 15s;
        animation-duration: 35s;
        transform: rotate(45deg);
      }
      
      .shape-blob {
        width: 220px;
        height: 220px;
        border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.2), rgba(170, 150, 255, 0.3));
        top: 20%;
        right: 20%;
        animation: morph 20s infinite linear, floatShape 25s infinite linear;
        animation-delay: 5s;
      }
      
      @keyframes floatShape {
        0% {
          transform: translate(0, 0) rotate(0deg);
        }
        25% {
          transform: translate(50px, 50px) rotate(90deg);
        }
        50% {
          transform: translate(100px, 0) rotate(180deg);
        }
        75% {
          transform: translate(50px, -50px) rotate(270deg);
        }
        100% {
          transform: translate(0, 0) rotate(360deg);
        }
      }
      
      @keyframes morph {
        0% {
          border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
        }
        25% {
          border-radius: 70% 30% 50% 50% / 30% 60% 70% 70%;
        }
        50% {
          border-radius: 50% 60% 30% 70% / 60% 30% 70% 40%;
        }
        75% {
          border-radius: 30% 70% 60% 40% / 50% 40% 30% 60%;
        }
        100% {
          border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
        }
      }
      
      /* Wave animation yang lebih halus dan aesthetic */
      .waves {
        position: absolute;
        bottom: 0;
        width: 100%;
        height: 20vh;
        min-height: 120px;
        max-height: 180px;
        z-index: 2;
      }
      
      .wave {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 200%;
        height: 100%;
        background-repeat: repeat-x;
        animation: wave 18s linear infinite;
        opacity: 0.5;
      }
      
      .wave1 {
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 120' preserveAspectRatio='none'%3E%3Cpath d='M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z' fill='%23ffffff'%3E%3C/path%3E%3C/svg%3E") repeat-x;
        background-position: 0 bottom;
        background-size: 1200px 120px;
        opacity: 0.4;
      }
      
      .wave2 {
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 120' preserveAspectRatio='none'%3E%3Cpath d='M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z' fill='%23ffffff'%3E%3C/path%3E%3C/svg%3E") repeat-x;
        background-position: 0 bottom;
        background-size: 1200px 110px;
        animation-delay: -5s;
        animation-duration: 22s;
        opacity: 0.3;
      }
      
      .wave3 {
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 120' preserveAspectRatio='none'%3E%3Cpath d='M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z' fill='%23ffffff'%3E%3C/path%3E%3C/svg%3E") repeat-x;
        background-position: 0 bottom;
        background-size: 1200px 100px;
        animation-delay: -2s;
        animation-duration: 25s;
        opacity: 0.2;
      }
      
      @keyframes wave {
        0% {
          transform: translateX(0);
        }
        50% {
          transform: translateX(-25%);
        }
        100% {
          transform: translateX(-50%);
        }
      }
      
      /* Glowing dots effect */
      .glowing-dots {
        position: absolute;
        width: 100%;
        height: 100%;
        z-index: 0;
      }
      
      .glow-dot {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.6);
        filter: blur(5px);
        animation: glowPulse 4s infinite ease-in-out alternate;
      }
      
      .glow-dot:nth-child(1) {
        width: 80px;
        height: 80px;
        top: 20%;
        left: 10%;
        animation-delay: 0s;
      }
      
      .glow-dot:nth-child(2) {
        width: 120px;
        height: 120px;
        bottom: 20%;
        right: 10%;
        animation-delay: 1s;
        background: rgba(170, 150, 255, 0.5);
      }
      
      .glow-dot:nth-child(3) {
        width: 100px;
        height: 100px;
        top: 60%;
        left: 20%;
        animation-delay: 2s;
        background: rgba(150, 180, 255, 0.4);
      }
      
      @keyframes glowPulse {
        0% {
          transform: scale(1);
          opacity: 0.3;
        }
        100% {
          transform: scale(1.2);
          opacity: 0.5;
        }
      }
      
      /* Hero section dengan gradient overlay */
      .hero {
        background: linear-gradient(rgba(106, 17, 203, 0.8), rgba(37, 117, 252, 0.8)), url('https://placehold.co/1200x600/6A11CB/FFFFFF/png?text=SungLaundry') center/cover no-repeat;
        color: #fff;
        padding: 150px 0;
        text-align: center;
        position: relative;
        z-index: 1;
        margin-top: 56px;
      }
      
      /* Icon styles untuk menu */
      .menu-icon {
        font-size: 2.5rem;
        margin-bottom: 15px;
        display: inline-block;
        background: linear-gradient(to right, #6A11CB, #2575FC);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        transition: all 0.3s ease;
      }
      
      /* Shortcut card dengan efek lebih menarik */
      .shortcut-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 15px;
        background-color: rgba(255, 255, 255, 0.95);
        border: none;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        height: 100%;
        position: relative;
        z-index: 2;
      }
      
      .shortcut-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(106, 17, 203, 0.1) 0%, rgba(37, 117, 252, 0.1) 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
        z-index: -1;
      }
      
      .shortcut-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
      }
      
      .shortcut-card:hover::before {
        opacity: 1;
      }
      
      .shortcut-card:hover .menu-icon {
        transform: scale(1.2) rotate(5deg);
      }
      
      .shortcut-card h4 {
        color: #6A11CB;
        font-weight: 600;
      }
      
      .shortcut-card p {
        color: #6c757d;
      }
      
      #shortcut, #about {
        position: relative;
        z-index: 1;
      }
      
      .bg-light {
        background-color: rgba(255, 255, 255, 0.95) !important;
      }
      
      footer {
        position: relative;
        z-index: 1;
        background-color: rgba(33, 37, 41, 0.95) !important;
      }
      
      .navbar {
        background-color: rgba(33, 37, 41, 0.95) !important;
        backdrop-filter: blur(10px);
        position: fixed;
        top: 0;
        width: 100%;
        z-index: 1000;
      }
      
      .btn-primary {
        background: linear-gradient(to right, #6A11CB, #2575FC);
        border: none;
        padding: 12px 30px;
        font-weight: 600;
        transition: all 0.3s ease;
      }
      
      .btn-primary:hover {
        background: linear-gradient(to right, #2575FC, #6A11CB);
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(106, 17, 203, 0.3);
      }
      
      /* Animasi untuk teks hero */
      .hero-text {
        animation: fadeInUp 1s ease-out;
      }
      
      @keyframes fadeInUp {
        from {
          opacity: 0;
          transform: translateY(20px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }
      
      /* Responsive adjustments */
      @media (max-width: 768px) {
        .hero {
          padding: 120px 0;
        }
        
        .hero h1 {
          font-size: 2.5rem;
        }
        
        .menu-icon {
          font-size: 2rem;
        }
      }
    </style>
  </head>
  <body>
    
    <!-- Background animasi yang lebih WAH dan aesthetic -->
    <div class="animated-background">
      <div class="particles" aria-hidden="true">
        <div class="particle" aria-hidden="true"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
      </div>
      
      <div class="gradient-rings" aria-hidden="true">
        <div class="ring ring-1"></div>
        <div class="ring ring-2"></div>
        <div class="ring ring-3"></div>
      </div>
      
      <div class="floating-shapes" aria-hidden="true">
        <div class="shape shape-circle"></div>
        <div class="shape shape-triangle"></div>
        <div class="shape shape-square"></div>
        <div class="shape shape-blob"></div>
      </div>
      
      <div class="glowing-dots" aria-hidden="true">
        <div class="glow-dot"></div>
        <div class="glow-dot"></div>
        <div class="glow-dot"></div>
      </div>
      
      <div class="waves" aria-hidden="true">
        <div class="wave wave1"></div>
        <div class="wave wave2"></div>
        <div class="wave wave3"></div>
      </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
      <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
          <i class="fas fa-tshirt me-2"></i>SungLaundry
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                data-bs-target="#navbarNav" aria-controls="navbarNav" 
                aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
            <li class="nav-item"><a class="nav-link" href="login.php">Logout</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
      <div class="container hero-text">
        <h1 class="display-4 fw-bold mb-3">Selamat Datang di SungLaundry</h1>
        <p class="lead mb-4">Solusi mudah, cepat, dan terpercaya untuk kebutuhan laundry Anda</p>
        <a href="#shortcut" class="btn btn-primary btn-lg mt-3">
          <i class="fas fa-play-circle me-2"></i>Mulai Sekarang
        </a>
      </div>
    </section>

    <!-- Shortcut Menu -->
    <section id="shortcut" class="py-5">
      <div class="container">
        <h2 class="text-center fw-bold mb-5">Fitur Laundry</h2>
        <div class="row g-4">
          <div class="col-md-4 col-lg-3">
            <a href="transaksi.php" class="text-decoration-none">
              <div class="card shortcut-card h-100 text-center p-4">
                <div class="menu-icon">
                  <i class="fas fa-exchange-alt"></i>
                </div>
                <h4>Transaksi</h4>
                <p>Kelola transaksi laundry</p>
              </div>
            </a>
          </div>
          <div class="col-md-4 col-lg-3">
            <a href="member.php" class="text-decoration-none">
              <div class="card shortcut-card h-100 text-center p-4">
                <div class="menu-icon">
                  <i class="fas fa-users"></i>
                </div>
                <h4>Member</h4>
                <p>Manajemen data member</p>
              </div>
            </a>
          </div>
          <div class="col-md-4 col-lg-3">
            <a href="outlet.php" class="text-decoration-none">
              <div class="card shortcut-card h-100 text-center p-4">
                <div class="menu-icon">
                  <i class="fas fa-store"></i>
                </div>
                <h4>Outlet</h4>
                <p>Data outlet laundry</p>
              </div>
            </a>
          </div>
          <div class="col-md-4 col-lg-3">
            <a href="user.php" class="text-decoration-none">
              <div class="card shortcut-card h-100 text-center p-4">
                <div class="menu-icon">
                  <i class="fas fa-user-cog"></i>
                </div>
                <h4>User</h4>
                <p>Pengelolaan pengguna</p>
              </div>
            </a>
          </div>
          <div class="col-md-4 col-lg-3">
            <a href="paket.php" class="text-decoration-none">
              <div class="card shortcut-card h-100 text-center p-4">
                <div class="menu-icon">
                  <i class="fas fa-box-open"></i>
                </div>
                <h4>Paket</h4>
                <p>Kelola paket laundry</p>
              </div>
            </a>
          </div>
          <div class="col-md-4 col-lg-3">
            <a href="laporan.php" class="text-decoration-none">
              <div class="card shortcut-card h-100 text-center p-4">
                <div class="menu-icon">
                  <i class="fas fa-chart-bar"></i>
                </div>
                <h4>Laporan</h4>
                <p>Lihat laporan lengkap</p>
              </div>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- About Section -->
    <section id="about" class="bg-light py-5">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-md-4 mb-4 mb-md-0">
            <img src="../assets/img/logo_laundry.jpeg" alt="About Laundry" class="img-fluid rounded shadow" loading="lazy" decoding="async">
          </div>
          <div class="col-md-6">
            <h2 class="fw-bold mb-4">Tentang SungLaundry</h2>
            <p class="mb-4">
              SungLaundry adalah sistem manajemen laundry modern yang memudahkan 
              pengelolaan transaksi, data pelanggan, paket, hingga outlet dalam satu aplikasi.
              Dengan desain simpel dan fitur lengkap, SungLaundry membantu bisnis laundry
              Anda lebih efisien dan profesional.
            </p>
    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-4">
      <div class="container">
        <div class="mb-3">
          <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
          <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
          <a href="#" class="text-white"><i class="fab fa-linkedin-in"></i></a>
        </div>
        <p class="mb-0">&copy; <?php echo date("Y"); ?> SungLaundry. All rights reserved.</p>
      </div>
    </footer>

    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      // Smooth scrolling untuk anchor links
      document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
          e.preventDefault();
          
          const targetId = this.getAttribute('href');
          if (targetId === '#') return;
          
          const targetElement = document.querySelector(targetId);
          if (targetElement) {
            window.scrollTo({
              top: targetElement.offsetTop - 70,
              behavior: 'smooth'
            });
          }
        });
      });
      
      // Animasi saat elemen masuk ke viewport
      const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
      };
      
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('animate__animated', 'animate__fadeInUp');
            observer.unobserve(entry.target);
          }
        });
      }, observerOptions);
      
      // Observe semua card menu
      document.querySelectorAll('.shortcut-card').forEach(card => {
        observer.observe(card);
      });
    </script>
  </body>
</html>