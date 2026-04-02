<?php
session_start();
include 'koneksi.php';
include 'menupetugas.php';
/* ===============================
   TOTAL PASIEN
   =============================== */
$q1 = mysqli_query($koneksi, "SELECT COUNT(*) AS total_pasien FROM pasien");
$data1 = mysqli_fetch_assoc($q1);
$total_pasien = $data1['total_pasien'];

/* ===============================
   TOTAL SAMPEL
   =============================== */
$q2 = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total_sampel 
     FROM dokter 
     WHERE no_lab IS NOT NULL 
     AND no_lab != ''"
);
$data2 = mysqli_fetch_assoc($q2);
$total_sampel = $data2['total_sampel'];

/* ===============================
   TOTAL HASIL LAB
   =============================== */
$q3 = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total_hasil 
     FROM petugas 
     WHERE kesimpulan IS NOT NULL 
     AND kesimpulan != ''"
);
$data3 = mysqli_fetch_assoc($q3);
$total_hasil = $data3['total_hasil'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <title>Dashboard</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: url("gambar/bgrs.png") no-repeat center center fixed;
    background-size: cover;
    min-height: 100vh;
    font-family: "Times New Roman", serif;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px;
}

/* CARD UTAMA */
.dashboard-card {
    background: rgba(255, 255, 255, 0.78);
    border-radius: 28px;
    padding: 50px;
    box-shadow: 0 18px 45px rgba(0,0,0,0.35);
    width: 100%;
    max-width: 1200px;
}

/* HEADER */
.header-admin {
    font-size: 32px;
    font-weight: bold;
    color: #1E3A5F; /* biru gelap medis */
    margin-bottom: 30px;
}

/* CARD STATISTIK */
.my-card {
    background: linear-gradient(135deg, #2B6CB0, #1E3A5F);
    border-radius: 22px;
    color: #F7FAFC;
    height: 230px;
    padding: 25px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    box-shadow: 0 12px 30px rgba(30, 58, 95, 0.35);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.my-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 18px 40px rgba(30, 58, 95, 0.45);
}

/* JUDUL CARD */
.my-card h5 {
    font-weight: 600;
    font-size: 18px;
    margin-bottom: 10px;
    color: #E6F0FA;
}

/* ANGKA */
.my-card h2 {
    font-size: 40px;
    font-weight: bold;
    margin: 0;
    color: #FFFFFF;
}

/* KETERANGAN */
.my-card p {
    font-size: 15px;
    margin-top: 10px;
    color: #D6E6F5;
}
</style>
</head>

<body>

<div class="dashboard-card">

    <div class="header-admin">
        Selamat Datang
    </div>

    <div class="row g-4">

        <!-- TOTAL PASIEN -->
        <div class="col-md-4">
            <div class="my-card">
                <h5>🧑‍⚕️ Total Pasien</h5>
                <h2><?= $total_pasien; ?></h2>
                <p>Jumlah data pasien terdaftar</p>
            </div>
        </div>

        <!-- SAMPEL PASIEN -->
        <div class="col-md-4">
            <div class="my-card">
                <h5>🧪 Sampel Pasien</h5>
                <h2><?= $total_sampel; ?></h2>
                <p>Jumlah sampel pemeriksaan laboratorium</p>
            </div>
        </div>

        <!-- HASIL LAB -->
        <div class="col-md-4">
            <div class="my-card">
                <h5>📄 Hasil Laboratorium</h5>
                <h2><?= $total_hasil; ?></h2>
                <p>Jumlah hasil pemeriksaan yang tersedia</p>
            </div>
        </div>

    </div>

</div>

</body>
</html>