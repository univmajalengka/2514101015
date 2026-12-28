<?php
require 'config.php';
$packages = $pdo->query("SELECT * FROM packages ORDER BY id")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BaliExplore | Jelajahi Keindahan Bali</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
  <a class="brand" href="index.php"><span class="brand-mark">B</span><span>Bali<span class="brand-light">Explore</span></span></a>
  <button class="nav-toggle" aria-label="Buka navigasi">☰</button>
  <nav class="nav-menu">
    <a class="active" href="#beranda">Beranda</a>
    <a href="#paket">Paket Wisata</a>
    <a href="pesanan.php">Daftar Pesanan</a>
    <a class="nav-cta" href="#paket">Pesan Sekarang</a>
  </nav>
</header>

<main>
<section class="hero" id="beranda">
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <span class="eyebrow">THE ISLAND OF PARADISE</span>
    <h1>Temukan Cerita Indah<br><em>di Pulau Bali.</em></h1>
    <p>Jelajahi pantai, budaya, dan keindahan alam Bali. Rencanakan perjalananmu dengan mudah bersama BaliExplore.</p>
    <a class="btn btn-primary" href="#paket">Jelajahi Paket <span>↗</span></a>
  </div>
  <div class="hero-note"><span>01 / 04</span><span>Discover the beauty of Bali</span></div>
</section>

<section class="intro section-wrap">
  <div><span class="eyebrow eyebrow-dark">SELAMAT DATANG DI BALI</span><h2>Liburan yang berkesan,<br><em>dimulai dari sini.</em></h2></div>
  <p>Bali menawarkan pengalaman untuk setiap perjalanan. Dari alam Ubud yang hijau hingga pesisir Nusa Penida, pilih destinasi favorit dan sesuaikan layanan perjalananmu.</p>
</section>

<section class="packages-section section-wrap" id="paket">
  <div class="section-heading">
    <div><span class="eyebrow eyebrow-dark">PILIH PETUALANGANMU</span><h2>Paket Wisata <em>Bali</em></h2></div>
    <p>Temukan destinasi yang paling ingin kamu kunjungi.</p>
  </div>
  <div class="package-grid">
    <?php foreach ($packages as $package): ?>
    <article class="package-card">
      <div class="package-image">
        <img src="<?= e($package['image_url']) ?>" alt="<?= e($package['name']) ?>" loading="lazy">
        <span class="image-label">BALI, INDONESIA</span>
      </div>
      <div class="package-info">
        <span class="location">⌖ <?= e($package['location']) ?></span>
        <h3><?= e($package['name']) ?></h3>
        <p><?= e($package['description']) ?></p>
        <div class="card-actions">
          <a class="text-link" href="<?= e($package['youtube_url']) ?>" target="_blank" rel="noopener">▶ Video promosi</a>
          <a class="btn btn-small" href="pesan.php?paket=<?= (int)$package['id'] ?>">Pesan Paket <span>↗</span></a>
        </div>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="feature-band">
  <div class="feature-inner">
    <span class="eyebrow">YOUR JOURNEY, YOUR WAY</span>
    <h2>Bali menunggumu.<br><em>Saatnya berangkat.</em></h2>
    <a class="btn btn-light" href="#paket">Pilih Paket Wisata <span>↗</span></a>
  </div>
</section>
</main>
<footer class="footer"><a class="brand brand-footer" href="index.php"><span class="brand-mark">B</span><span>Bali<span class="brand-light">Explore</span></span></a><p>© <?= date('Y') ?> BaliExplore. Project Capstone Pariwisata.</p><a href="pesanan.php">Kelola Pesanan</a></footer>
<script src="script.js"></script>
</body>
</html>
