<?php
// Koneksi MariaDB. Sesuaikan dengan konfigurasi MySQL/MariaDB di komputer Anda.
$host = 'localhost';
$db   = 'wisata_bali';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    exit('Koneksi database gagal. Pastikan MariaDB aktif dan database wisata_bali sudah diimpor. Detail: ' . htmlspecialchars($e->getMessage()));
}

function rupiah($angka) {
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function daftarLayanan() {
    return [
        'Penginapan' => 1000000,
        'Transportasi' => 1200000,
        'Makanan' => 500000,
    ];
}

function hitungBiaya($layanan, $hari, $peserta) {
    $tarif = daftarLayanan();
    $perOrangPerHari = 0;
    foreach ($layanan as $item) {
        if (isset($tarif[$item])) $perOrangPerHari += $tarif[$item];
    }
    return [$perOrangPerHari, $perOrangPerHari * (int)$hari * (int)$peserta];
}
