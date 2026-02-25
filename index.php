<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>PELAPOR - Sistem Pengaduan Masyarakat</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style-html.css">
  <script src="https://kit.fontawesome.com/a2e0d6cfb2.js" crossorigin="anonymous"></script>
</head>
<body>

  <!-- Navbar -->
  <header class="navbar fade-in">
    <div class="logo">
      <img src="images/Logo1bg.png" alt="PELAPOR Logo">
    </div>

    <nav>
      <a href="#tentang">Tentang PELAPOR</a>

      <?php if (isset($_SESSION['email'])): ?>
        <!-- Jika sudah login -->
        <a href="user/laporan_saya.php">Laporan</a>
      <?php else: ?>
        <!-- Jika belum login -->
        <a href="auth/login.php">Laporan</a>
      <?php endif; ?>
    </nav>

    <div class="auth-buttons">
      <?php if (!isset($_SESSION['email'])): ?>
        <a href="auth/login.php">Masuk</a>
        <a href="auth/daftar.php" class="primary">Daftar</a>
      <?php else: ?>
        <?php if ($_SESSION['role'] === 'admin'): ?>
          <a href="admin/dashboard_admin.php" class="primary">Dashboard</a>
        <?php else: ?>
          <a href="user/dashboard_user.php" class="primary">Dashboard</a>
        <?php endif; ?>
        <a href="auth/logout.php" class="logout-btn">Logout</a>
      <?php endif; ?>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-text fade-in">
      <h2>Sampaikan Aspirasi & Keluhan Desa<br>Anda Dengan Mudah</h2>
      <p>“PELAPOR membantu masyarakat desa untuk melaporkan masalah fasilitas, administrasi, atau pelayanan umum secara cepat dan transparan.”</p>
      <div class="hero-buttons">
        <?php if (isset($_SESSION['email'])): ?>
          <a href="user/buat_laporan.php" class="btn-yellow">Laporkan Sekarang</a>
        <?php else: ?>
          <a href="auth/login.php" class="btn-yellow">Laporkan Sekarang</a>
        <?php endif; ?>
        <a href="<?php echo isset($_SESSION['email']) ? 'user/laporan_saya.php' : 'auth/login.php'; ?>" class="btn-outline">Lihat Laporan</a>
      </div>
    </div>

    <div class="hero-img fade-in">
      <img src="images/Logo-content.png" alt="Pelapor Illustration">
    </div>

    <!-- WAVE -->
    <div class="wave-wrapper" aria-hidden="true">
      <svg class="wave-bg" viewBox="0 0 1440 220" preserveAspectRatio="none">
        <path d="M0,160 C120,180 240,200 360,192 C480,184 600,144 720,138 C840,132 960,160 1080,170 C1200,180 1320,170 1440,160 L1440,220 L0,220 Z" fill="#e9eef6"></path>
      </svg>
      <svg class="wave-fg" viewBox="0 0 1440 220" preserveAspectRatio="none">
        <path d="M0,180 C140,140 280,120 420,130 C560,140 700,180 840,190 C980,200 1120,190 1260,170 C1360,155 1440,150 1440,150 L1440,220 L0,220 Z" fill="#f4f6fa"></path>
      </svg>
    </div>
  </section>

  <!-- Benefit Section -->
  <section id="tentang" class="benefit-section fade-in">
    <h2>Kenapa Pilih <span>PELAPOR</span>?</h2>
    <p>Sistem pelaporan yang cepat, aman, dan transparan — dibuat untuk memudahkan masyarakat menyampaikan aspirasi mereka.</p>

    <div class="benefit-grid">
      <div class="benefit-card">
        <i class="fas fa-bolt"></i>
        <h3>Respons Cepat</h3>
        <p>Laporan ditindaklanjuti dengan cepat oleh pihak terkait.</p>
      </div>

      <div class="benefit-card">
        <i class="fas fa-shield-alt"></i>
        <h3>Aman & Terpercaya</h3>
        <p>Data pelapor dijamin aman dan terlindungi.</p>
      </div>

      <div class="benefit-card">
        <i class="fas fa-users"></i>
        <h3>Kolaborasi Bersama</h3>
        <p>Wujudkan desa lebih baik lewat partisipasi masyarakat.</p>
      </div>

      <div class="benefit-card">
        <i class="fas fa-globe"></i>
        <h3>Akses Dimana Saja</h3>
        <p>Bisa diakses kapan saja lewat perangkat digital Anda.</p>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="fade-in">
    <p>© 2025 PELAPOR - Sistem Pengaduan Masyarakat | Dibuat oleh Hafidz Al Ghazali</p>
  </footer>

  <!-- Animasi Scroll -->
  <script>
    const fadeElems = document.querySelectorAll('.fade-in');
    const appearOptions = { threshold: 0.2, rootMargin: "0px 0px -50px 0px" };

    const appearOnScroll = new IntersectionObserver(function(entries, appearOnScroll) {
      entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('appear');
        appearOnScroll.unobserve(entry.target);
      });
    }, appearOptions);

    fadeElems.forEach(el => appearOnScroll.observe(el));
  </script>

</body>
</html>
