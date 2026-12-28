<?php
require 'config.php';
$packages = $pdo->query("SELECT id, name, location FROM packages ORDER BY name")->fetchAll();
$selected = (int)($_GET['paket'] ?? 0);
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $packageId = (int)($_POST['package_id'] ?? 0);
    $name = trim($_POST['customer_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $date = $_POST['travel_date'] ?? '';
    $duration = (int)($_POST['duration'] ?? 0);
    $participants = (int)($_POST['participants'] ?? 0);
    $services = $_POST['services'] ?? [];
    if (!is_array($services)) $services = [];

    if ($name === '' || $email === '' || $phone === '' || $date === '' || $packageId < 1 || $duration < 1 || $participants < 1 || count($services) < 1) {
        $errors[] = 'Mohon lengkapi seluruh data pemesanan dan pilih minimal satu layanan.';
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
    if ($duration > 30 || $participants > 100) $errors[] = 'Durasi maksimal 30 hari dan jumlah peserta maksimal 100 orang.';
    $packageCheck = $pdo->prepare("SELECT id FROM packages WHERE id = ?");
    $packageCheck->execute([$packageId]);
    if (!$packageCheck->fetch()) $errors[] = 'Paket wisata tidak ditemukan.';
    $allowed = daftarLayanan();
    $services = array_values(array_unique(array_filter($services, fn($s) => isset($allowed[$s]))));
    if (!$services) $errors[] = 'Pilih minimal satu layanan yang tersedia.';

    if (!$errors) {
        [$servicePrice, $total] = hitungBiaya($services, $duration, $participants);
        $stmt = $pdo->prepare("INSERT INTO bookings (package_id, customer_name, email, phone, travel_date, duration, participants, services, service_price, total_price) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$packageId, $name, $email, $phone, $date, $duration, $participants, implode(', ', $services), $servicePrice, $total]);
        header('Location: pesanan.php?success=1');
        exit;
    }
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Form Pemesanan | BaliExplore</title><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet"><link rel="stylesheet" href="style.css"></head><body>
<header class="site-header"><a class="brand" href="index.php"><span class="brand-mark">B</span><span>Bali<span class="brand-light">Explore</span></span></a><button class="nav-toggle" aria-label="Buka navigasi">☰</button><nav class="nav-menu"><a href="index.php">Beranda</a><a href="index.php#paket">Paket Wisata</a><a href="pesanan.php">Daftar Pesanan</a></nav></header>
<main class="form-page"><div class="form-heading"><span class="eyebrow eyebrow-dark">MULAI PERJALANANMU</span><h1>Form Pemesanan <em>Wisata</em></h1><p>Isi data berikut untuk merencanakan liburan di Bali.</p></div>
<div class="form-card">
<?php if ($errors): ?><div class="alert alert-error"><?php foreach ($errors as $err): ?><p><?= e($err) ?></p><?php endforeach; ?></div><?php endif; ?>
<form method="post" id="bookingForm">
  <div class="form-grid">
    <label class="field field-full">Pilih Paket Wisata<select name="package_id" required><option value="">-- Pilih destinasi --</option><?php foreach ($packages as $p): ?><option value="<?= (int)$p['id'] ?>" <?= ($selected === (int)$p['id'] || (int)($_POST['package_id'] ?? 0) === (int)$p['id']) ? 'selected' : '' ?>><?= e($p['name']) ?> — <?= e($p['location']) ?></option><?php endforeach; ?></select></label>
    <label class="field">Nama Pemesan<input type="text" name="customer_name" value="<?= e($_POST['customer_name'] ?? '') ?>" placeholder="Nama lengkap" required></label>
    <label class="field">Email<input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" placeholder="nama@email.com" required></label>
    <label class="field">Nomor Telepon<input type="tel" name="phone" value="<?= e($_POST['phone'] ?? '') ?>" placeholder="08xxxxxxxxxx" required></label>
    <label class="field">Tanggal Perjalanan<input type="date" name="travel_date" min="<?= date('Y-m-d') ?>" value="<?= e($_POST['travel_date'] ?? '') ?>" required></label>
    <label class="field">Waktu Perjalanan (hari)<input type="number" min="1" max="30" id="duration" name="duration" value="<?= e($_POST['duration'] ?? '1') ?>" required></label>
    <label class="field">Jumlah Peserta<input type="number" min="1" max="100" id="participants" name="participants" value="<?= e($_POST['participants'] ?? '1') ?>" required></label>
  </div>
  <div class="service-area"><div><h3>Pilih Layanan Perjalanan</h3><p class="muted">Harga dihitung per peserta per hari.</p></div>
    <div class="service-options">
    <?php foreach (daftarLayanan() as $service => $price): ?><label class="service-option"><input type="checkbox" name="services[]" value="<?= e($service) ?>" data-price="<?= $price ?>" <?= in_array($service, $_POST['services'] ?? [], true) ? 'checked' : '' ?>><span><strong><?= e($service) ?></strong><small><?= rupiah($price) ?></small></span></label><?php endforeach; ?>
    </div>
  </div>
  <div class="estimate"><div><span>Estimasi tagihan</span><small id="estimateNote">Pilih layanan untuk menghitung biaya.</small></div><strong id="estimateTotal">Rp 0</strong></div>
  <button class="btn btn-primary submit-btn" type="submit">Kirim Pemesanan <span>↗</span></button>
</form>
</div></main><footer class="footer"><a class="brand brand-footer" href="index.php"><span class="brand-mark">B</span><span>Bali<span class="brand-light">Explore</span></span></a><p>© <?= date('Y') ?> BaliExplore.</p><a href="index.php">Kembali ke Beranda</a></footer><script src="script.js"></script></body></html>
