<?php

include("koneksi.php");

// Memeriksa apakah tombol daftar diklik
if (isset($_POST['daftar'])) {

    // Mengambil data formulir
    $nama = trim($_POST['nama'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $jk = $_POST['jenis_kelamin'] ?? '';
    $agama = $_POST['agama'] ?? '';
    $sekolah = trim($_POST['sekolah_asal'] ?? '');

    // Validasi data kosong
    if (
        $nama == '' ||
        $alamat == '' ||
        $jk == '' ||
        $agama == '' ||
        $sekolah == ''
    ) {
        die("Error: Semua data harus diisi!");
    }

    // Validasi panjang data
    if (
        strlen($nama) > 64 ||
        strlen($alamat) > 255 ||
        strlen($jk) > 16 ||
        strlen($agama) > 16 ||
        strlen($sekolah) > 64
    ) {
        die("Error: Panjang data melebihi batas!");
    }

    // Membuat query menggunakan prepared statement
    $sql = "INSERT INTO calon_siswa
    (nama, alamat, jenis_kelamin, agama, sekolah_asal)
    VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($db, $sql);

    if (!$stmt) {
        die("Error query: " . mysqli_error($db));
    }

    // Mengikat parameter
    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $nama,
        $alamat,
        $jk,
        $agama,
        $sekolah
    );

    // Menjalankan query
    if (mysqli_stmt_execute($stmt)) {

        header("Location: index.php?status=sukses");
        exit;

    } else {

        header("Location: index.php?status=gagal");
        exit;

    }

    mysqli_stmt_close($stmt);

} else {

    die("Akses dilarang...");

}