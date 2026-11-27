<?php
include "config/koneksi.php";

// Total Pemilik
$queryPemilik = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pemilik");
$pemilik = mysqli_fetch_assoc($queryPemilik);

// Total Kucing
$queryKucing = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM kucing");
$kucing = mysqli_fetch_assoc($queryKucing);

// Total Pendapatan
$queryPendapatan = mysqli_query($koneksi, "SELECT SUM(biaya) AS total FROM kucing");
$pendapatan = mysqli_fetch_assoc($queryPendapatan);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Cat Hotel</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="sidebar">
    <h2>🐱 Cat Hotel</h2>

    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="pemilik/index.php">👤 Data Pemilik</a>
    <a href="kucing/index.php">🐈 Data Kucing</a>
</div>

<div class="main">

    <div class="header">
        <h1>Dashboard</h1>

        <div class="tanggal">
    <p><?= date("l, d F Y"); ?></p>
    <h3 id="jam"></h3>
</div>
    </div>

    <div class="card-container">

        <div class="card1">
            <h3>Total Pemilik</h3>
            <h1><?= $pemilik['total']; ?></h1>
        </div>

        <div class="card2">
            <h3>Total Kucing</h3>
            <h1><?= $kucing['total']; ?></h1>
        </div>

        <div class="card3">
    <h3>Total Pendapatan</h3>
    <h1>Rp<?= number_format($pendapatan['total'] ?? 0, 0, ',', '.'); ?></h1>
</div>

<div class="welcome-box">
    <h2>🐱 Selamat Datang di Cat Hotel</h2>
    <p>
        Sistem Informasi Cat Hotel digunakan untuk mengelola data pemilik,
        data kucing, serta biaya penitipan dengan cepat dan mudah.
    </p>

    <div class="info">
        <div class="info-item">
            <h3>👤 Pemilik</h3>
            <p>Mengelola data pemilik kucing.</p>
        </div>

        <div class="info-item">
            <h3>🐈 Kucing</h3>
            <p>Mengelola data kucing yang dititipkan.</p>
        </div>

        <div class="info-item">
            <h3>💰 Pendapatan</h3>
            <p>Melihat total biaya penitipan.</p>
        </div>
    </div>
</div>

    </div>

</div>

<script>
function tampilJam() {
    const sekarang = new Date();

    let jam = sekarang.getHours().toString().padStart(2, '0');
    let menit = sekarang.getMinutes().toString().padStart(2, '0');
    let detik = sekarang.getSeconds().toString().padStart(2, '0');

    document.getElementById("jam").innerHTML =
        jam + ":" + menit + ":" + detik;
}

setInterval(tampilJam, 1000);
tampilJam();
</script>


</body>
</html>