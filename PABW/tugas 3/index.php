<?php

$status = $_GET['status'] ?? '';

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Status Pendaftaran</title>
</head>
<body>

    <h2>Hasil Pendaftaran Siswa</h2>

    <?php if ($status == 'sukses') { ?>

        <p>Data siswa berhasil disimpan!</p>

    <?php } elseif ($status == 'gagal') { ?>

        <p>Maaf, data siswa gagal disimpan.</p>

    <?php } else { ?>

        <p>Belum ada informasi pendaftaran.</p>

    <?php } ?>

    <a href="form-daftar.php">Kembali ke Formulir</a>

</body>
</html>