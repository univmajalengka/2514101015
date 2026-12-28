<?php
require 'config.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT b.*, p.name AS package_name FROM bookings b JOIN packages p ON p.id=b.package_id WHERE b.id=?");
$stmt->execute([$id]);
$booking = $stmt->fetch();
if (!$booking) { http_response_code(404); exit('Data pesanan tidak ditemukan. <a href="pesanan.php">Kembali</a>'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm'])) {
    $delete = $pdo->prepare("DELETE FROM bookings WHERE id=?");
    $delete->execute([$id]);
    header('Location: pesanan.php?deleted=1'); exit;
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Hapus Pesanan | BaliExplore</title><link rel="stylesheet" href="style.css"></head><body><main class="confirm-page"><div class="confirm-card"><div class="confirm-icon">!</div><h1>Hapus Pesanan?</h1><p>Apakah kamu yakin ingin menghapus pesanan atas nama <strong><?= e($booking['customer_name']) ?></strong> untuk paket <strong><?= e($booking['package_name']) ?></strong>?</p><p class="muted">Data yang sudah dihapus tidak dapat dikembalikan.</p><form method="post"><button class="btn btn-danger" name="confirm" value="1">Ya, Hapus</button><a class="btn btn-outline" href="pesanan.php">Batalkan</a></form></div></main></body></html>
