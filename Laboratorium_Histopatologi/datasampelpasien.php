<?php
session_start();
include 'koneksi.php';
include 'menudokter.php';

$npm = $_SESSION['username'];

// Ambil semua data pasien
$sql = "SELECT * FROM pasien ORDER BY username ASC";
$q   = mysqli_query($koneksi, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Rani Sukses Hospital - Data Pasien</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<style>
    body {
        background: url("gambar/bgrs.png") no-repeat center center fixed;
        background-size: cover;
        padding: 40px; /* Agar background terlihat di semua sisi */
        font-family: "Poppins", sans-serif;
        margin-top:40px;
    }

    /* Bingkai semi transparan */
    .content-box {
        background: rgba(255, 255, 255, 0.75);
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    .btn-edit {
      background: linear-gradient(to right, #1e3c72, #2a5298);
      border: none;
      color: #fff;
      font-weight: 500;
      border-radius: 10px;
      width: 150px;
      padding: 10px;
      transition: all 0.3s ease;
    }
    .btn-edit:hover {
      transform: scale(1.05);
      background: linear-gradient(to right, #2a5298, #1e3c72);
    }
</style>
</head>

<body>

<div class="container content-box mt-4">

    <h3 class="text-center mb-4">📋 Data Semua Pasien</h3>

    <table class="table table-bordered table-striped">
        <thead>
            <tr class="text-center">
                <th>No</th>
                <th>Nama Pasien</th>
                <th>Jenis Kelamin</th>
                <th>Tanggal Lahir</th>
                <th>No Hp</th>
                <th>Aksi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            while($data = mysqli_fetch_assoc($q)) : ?>
            <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td><?= $data['nama']; ?></td>
                <td><?= $data['jenis_kelamin']; ?></td>
                <td><?= $data['tanggal_lahir']; ?></td>
                <td><?= $data['no']; ?></td>
                <td class="text-center">
                    <a href="inputsampelpasien.php?username=<?= $data['username']; ?>" 
                       class="btn-edit">
                       Input
                    </a>
                </td>
                <td class="text-center">
                    <a href="detailpasien.php?username=<?= $data['username']; ?>" 
                       class="btn-edit">
                       Detail
                    </a>
                </td>
              
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

</div>

</body>
</html>
