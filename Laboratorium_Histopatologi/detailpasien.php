<?php
session_start();
include 'koneksi.php';
include 'menudokter.php';

/* ================= AMBIL ID PASIEN ================= */
if (isset($_GET['id_pasien'])) {
    $id_pasien = mysqli_real_escape_string($koneksi, $_GET['id_pasien']);
} elseif (isset($_GET['username'])) {
    $username = mysqli_real_escape_string($koneksi, $_GET['username']);
    $q = mysqli_query($koneksi, "SELECT id_pasien FROM pasien WHERE username='$username'");
    $d = mysqli_fetch_assoc($q);
    if (!$d) {
        die("Pasien tidak ditemukan.");
    }
    $id_pasien = $d['id_pasien'];
} else {
    die("ID pasien tidak ditemukan.");
}

/* ================= DATA PASIEN ================= */
$q_pasien = mysqli_query(
    $koneksi,
    "SELECT * FROM pasien WHERE id_pasien = '$id_pasien'"
);
$data_pasien = mysqli_fetch_assoc($q_pasien);

if (!$data_pasien) {
    die("Data pasien tidak ditemukan.");
}

/* ================= DATA DOKTER + PETUGAS (LEWAT PEMERIKSAAN) ================= */
$data_dokter  = [];
$data_petugas = [];

$q_all = mysqli_query(
    $koneksi,
    "
    SELECT
        d.nama_dokter,
        d.no_lab,
        d.waktu_pemeriksaan,
        d.jenis_pemeriksaan,
        d.jenis_sampel,
        d.waktu_pengambilan,
        d.metode_pengambilan,
        d.saran,                 -- 🔑 PENTING: ambil saran dari dokter

        pt.nama_petugas,
        pt.tanggal_pemeriksaan_lab,
        pt.deskripsi_makroskopik,
        pt.deskripsi_mikroskopik,
        pt.kesimpulan,
        pt.catatan
    FROM pemeriksaan pr
    JOIN dokter d   ON pr.id_dokter  = d.id_dokter
    JOIN petugas pt ON pr.id_petugas = pt.id_petugas
    WHERE pr.id_pasien = '$id_pasien'
    ORDER BY pr.tanggal_pemeriksaan DESC
    LIMIT 1
    "
);

if (mysqli_num_rows($q_all) > 0) {
    $row = mysqli_fetch_assoc($q_all);
    $data_dokter  = $row;
    $data_petugas = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Lengkap Pasien</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: url('gambar/bgrs.png') no-repeat center center fixed;
    background-size: cover;
    margin-top: 2%;
}
*{
    font-family: "Times New Roman", Times, serif;
}
.card-main{
    background: rgba(255,255,255,0.88);
    border-radius: 25px;
    padding: 30px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
}
.section-title{
    font-size:22px;
    font-weight:700;
    color:#1e3c72;
    border-bottom:2px solid #1e3c72;
    margin-bottom:15px;
}
.data-item{
    display:flex;
    align-items:center;
    margin-bottom:10px;
}
.data-label{
    width:220px;
    font-weight:700;
    color:#000;
}
.btn-action{
    width:100%;
    max-width:420px;
    background: linear-gradient(180deg,#1aa3c8,#0b6fa4);
    color:#fff;
    border-radius:35px;
    padding:15px 0;
    text-decoration:none;
    font-weight:700;
    font-size:16px;
    display:inline-block;
    margin-bottom:18px;
    transition:0.3s;
}
.btn-action:hover{
    background: linear-gradient(180deg,#0b6fa4,#084e77);
    color:#fff;
    transform:translateY(-2px);
}
</style>
</head>

<body>

<div class="container mt-5 mb-5">
<div class="card-main">

<h2 class="text-center mb-4 fw-bold">
📋 Data Lengkap Pasien – <?= htmlspecialchars($data_pasien['nama']) ?>
</h2>

<div class="row">

<!-- PASIEN -->
<div class="col-md-6 mb-4">
<div class="card p-4 shadow-sm">
<div class="section-title">Data Pasien</div>
<?php foreach (['nama','tanggal_lahir','jenis_kelamin','keluhan','riwayat_dulu','riwayat_keluarga','alergi','pengobatan'] as $f): ?>
<div class="data-item">
    <label class="data-label"><?= ucwords(str_replace('_',' ',$f)) ?></label>
    <input class="form-control" value="<?= htmlspecialchars($data_pasien[$f] ?? '-') ?>" readonly>
</div>
<?php endforeach; ?>
</div>
</div>

<!-- DOKTER -->
<div class="col-md-6 mb-4">
<div class="card p-4 shadow-sm">
<div class="section-title">Data Dokter</div>
<?php foreach (['nama_dokter','no_lab','waktu_pemeriksaan','jenis_pemeriksaan','jenis_sampel','waktu_pengambilan','metode_pengambilan'] as $f): ?>
<div class="data-item">
    <label class="data-label"><?= ucwords(str_replace('_',' ',$f)) ?></label>
    <input class="form-control" value="<?= htmlspecialchars($data_dokter[$f] ?? '-') ?>" readonly>
</div>
<?php endforeach; ?>
</div>
</div>

<!-- PETUGAS -->
<div class="col-md-12 mb-4">
<div class="card p-4 shadow-sm">
<div class="section-title">Data Petugas Laboratorium</div>
<?php foreach (['nama_petugas','tanggal_pemeriksaan_lab','deskripsi_makroskopik','deskripsi_mikroskopik','kesimpulan','catatan'] as $f): ?>
<div class="data-item">
    <label class="data-label"><?= ucwords(str_replace('_',' ',$f)) ?></label>
    <input class="form-control" value="<?= htmlspecialchars($data_petugas[$f] ?? '-') ?>" readonly>
</div>
<?php endforeach; ?>
</div>
</div>

<!-- BUTTON -->
<div class="text-center mt-4">

<?php if (empty($data_dokter['saran'])): ?>
    <a href="inputsarandokter.php?id_pasien=<?= $id_pasien ?>" class="btn-action">
        Saran
    </a>
<?php else: ?>
    <a href="cetak.php?id_pasien=<?= $id_pasien ?>" class="btn-action">
        Cetak
    </a>
<?php endif; ?>

<a href="datasampelpasien.php" class="btn-action">Close</a>

</div>

</div>
</div>

<p class="text-center mt-4 text-light fw-semibold">
© 2025 Sistem Laboratorium RS • Data dijamin kerahasiaannya
</p>

</body>
</html>
