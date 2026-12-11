<?php
require_once 'classes/Parkir.php';
session_start();

if (!isset($_SESSION['data'])) {
    $_SESSION['data'] = [];
}

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $plat = strtoupper(trim($_POST['plat']));
    $jenis = $_POST['jenis'];
    $durasi = $_POST['durasi'];

    // Buat object dari class Parkir
    $parkir = new Parkir($plat, $jenis, $durasi);

    // Simpan object ke session
    $_SESSION['data'][] = $parkir;

    $pesan = "Kendaraan " . $parkir->getPlat() . " tersimpan. Biaya: Rp "
           . number_format($parkir->hitungBiaya(), 0, ',', '.');
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>ParkirKu - Pengelolaan Parkir Mobil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h1 class="text-center">ParkirKu</h1>
    <p class="text-center text-muted">Sistem Pengelolaan Parkir Mobil</p>

    <div class="card">
        <div class="card-header bg-primary text-white">Input Kendaraan</div>
        <div class="card-body">

            <?php if ($pesan != "") { ?>
                <div class="alert alert-success"><?php echo $pesan; ?></div>
            <?php } ?>

            <form method="POST">
                <div class="mb-2">
                    <label>Plat Nomor</label>
                    <input type="text" name="plat" class="form-control">
                </div>
                <div class="mb-2">
                    <label>Jenis Kendaraan</label>
                    <select name="jenis" class="form-control">
                        <option value="">-- Pilih --</option>
                        <option value="Mobil">Mobil</option>
                        <option value="SUV">SUV</option>
                        <option value="Truk">Truk</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label>Durasi Parkir (jam)</label>
                    <input type="number" name="durasi" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>

            <p class="mt-3">Jumlah data tersimpan: <?php echo count($_SESSION['data']); ?></p>
        </div>
    </div>
</div>
</body>
</html>