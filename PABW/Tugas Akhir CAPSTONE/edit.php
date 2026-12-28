<?php
require 'config.php';
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM bookings WHERE id = ?");
$stmt->execute([$id]);
$booking = $stmt->fetch();
if (!$booking) { http_response_code(404); exit('Data pesanan tidak ditemukan. <a href="pesanan.php">Kembali</a>'); }
$packages = $pdo->query("SELECT id, name FROM packages ORDER BY name")->fetchAll();
$errors = [];
$currentServices = explode(', ', $booking['services']);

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
    $allowed = daftarLayanan();
    $services = array_values(array_unique(array_filter($services, fn($s) => isset($allowed[$s]))));
    if ($name === '' || $email === '' || $phone === '' || $date === '' || $packageId < 1 || $duration < 1 || $participants < 1 || !$services) $errors[] = 'Semua data wajib diisi dan minimal satu layanan harus dipilih.';
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
    if ($duration > 30 || $participants > 100) $errors[] = 'Durasi maksimal 30 hari dan peserta maksimal 100 orang.';
    if (!$errors) {
        [$servicePrice, $total] = hitungBiaya($services, $duration, $participants);
        $update = $pdo->prepare("UPDATE bookings SET package_id=?, customer_name=?, email=?, phone=?, travel_date=?, duration=?, participants=?, services=?, service_price=?, total_price=? WHERE id=?");
        $update->execute([$packageId, $name, $email, $phone, $date, $duration, $participants, implode(', ', $services), $servicePrice, $total, $id]);
        header('Location: pesanan.php?updated=1'); exit;
    }
    $booking = array_merge($booking, $_POST);
    $currentServices = $services;
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Edit Pesanan | BaliExplore</title><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet"><link rel="stylesheet" href="style.css"></head><body>
<header class="site-header"><a class="brand" href="index.php"><span class="brand-mark">B</span><span>Bali<span class="brand-light">Explore</span></span></a><nav class="nav-menu"><a href="index.php">Beranda</a><a href="pesanan.php">Daftar Pesanan</a></nav></header>
<main class="form-page"><div class="form-heading"><span class="eyebrow eyebrow-dark">KELOLA DATA</span><h1>Edit <em>Pemesanan</em></h1><p>Perbarui informasi perjalanan di bawah ini.</p></div><div class="form-card">
<?php if ($errors): ?><div class="alert alert-error"><?php foreach ($errors as $err): ?><p><?= e($err) ?></p><?php endforeach; ?></div><?php endif; ?>
<form method="post" id="bookingForm"><input type="hidden" name="id" value="<?= $id ?>"><div class="form-grid">
<label class="field field-full">Paket Wisata<select name="package_id" required><?php foreach ($packages as $p): ?><option value="<?= (int)$p['id'] ?>" <?= (int)$booking['package_id'] === (int)$p['id'] ? 'selected' : '' ?>><?= e($p['name']) ?></option><?php endforeach; ?></select></label>
<label class="field">Nama Pemesan<input name="customer_name" value="<?= e($booking['customer_name']) ?>" required></label><label class="field">Email<input type="email" name="email" value="<?= e($booking['email']) ?>" required></label><label class="field">Nomor Telepon<input name="phone" value="<?= e($booking['phone']) ?>" required></label><label class="field">Tanggal Perjalanan<input type="date" name="travel_date" value="<?= e($booking['travel_date']) ?>" required></label><label class="field">Durasi (hari)<input type="number" min="1" max="30" id="duration" name="duration" value="<?= e($booking['duration']) ?>" required></label><label class="field">Jumlah Peserta<input type="number" min="1" max="100" id="participants" name="participants" value="<?= e($booking['participants']) ?>" required></label></div>
<div class="service-area"><div><h3>Pilih Layanan</h3><p class="muted">Harga per peserta per hari.</p></div><div class="service-options"><?php foreach (daftarLayanan() as $service => $price): ?><label class="service-option"><input type="checkbox" name="services[]" value="<?= e($service) ?>" data-price="<?= $price ?>" <?= in_array($service, $currentServices, true) ? 'checked' : '' ?>><span><strong><?= e($service) ?></strong><small><?= rupiah($price) ?></small></span></label><?php endforeach; ?></div></div>
<div class="estimate"><div><span>Estimasi tagihan</span><small id="estimateNote"></small></div><strong id="estimateTotal">Rp 0</strong></div><button class="btn btn-primary submit-btn" type="submit">Simpan Perubahan <span>↗</span></button><a class="cancel-link" href="pesanan.php">Batal</a></form></div></main><script src="script.js"></script></body></html>
