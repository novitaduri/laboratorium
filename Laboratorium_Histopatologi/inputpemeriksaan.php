<?php include 'menupetugas.php';?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Form Input Pemeriksaan Laboratorium</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            background: url("gambar/bgrs.png") no-repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
            padding-top: 20%; /* ⬅ PENTING: agar tidak tertutup navbar */
        }

        .card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 25px;
            box-shadow: 0 15px 25px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 700px;
            padding: 40px 50px;
        }

        .header-title {
            text-align: center;
            margin-bottom: 30px;
        }

        .header-title img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin: 0 15px;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
        }

        .header-title h2 {
            color: #000000 !important;
            font-weight: 700 !important;
            font-family: "Times New Roman", Times, serif !important;
        }

        .form-control,
        .form-select {
            border-radius: 15px;
            padding: 12px 18px;
            border: 1px solid #0099cc;
        }

        .form-section {
            margin-bottom: 16px;
        }

        .form-section label {
            font-family: "Times New Roman", Times, serif;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 6px;
            display: block;
            color: #000;
        }

   /* Tombol Close (a tag) */
a.btn-detail {
    display: block;
    width: 100%;
    padding: 12px;
    border-radius: 25px;
    background: linear-gradient(45deg, #0078a6, #00a3d8);
    color: #fff;
    font-weight: 600;
    text-align: center;
    text-decoration: none;
    margin-bottom: 10px;
    cursor: pointer;
}

/* Hover Close */
a.btn-detail:hover {
    background: linear-gradient(45deg, #2a5298, #1e3c72);
    transform: scale(1.03);
}
        /* Tombol submit (input) */
input[type="submit"] {
    width: 100%;
    padding: 12px;
    border-radius: 25px;
    background: linear-gradient(45deg, #0099cc, #00c6ff);
    color: #fff;
    font-weight: 600;
    border: none;
    margin-bottom: 10px;
    cursor: pointer;
    text-align: center;
}

/* Hover submit */
input[type="submit"]:hover {
    background: linear-gradient(45deg, #0078a6, #00a3d8);
    transform: scale(1.03);
}
    </style>

</head>
<body>

  <div class="card">
    <div class="header-title">
      <div class="d-flex justify-content-center align-items-center">
        <img src="gambar/logors.jpg" alt="Logo Kiri">
        <img src="gambar/logorsrani.png" alt="Logo Kanan">
      </div>
      <h2>Form Pemeriksaan Laboratorium</h2>
    </div>

    <form method="post" action="simpanpemeriksaan.php">

      <div class="form-section">
        
      <div class="form-section">
        <label>Nama Petugas</label>
        <input type="text" name="nama_petugas" class="form-control" required>
      </div>

      <div class="form-section">
        <label>Tanggal Pemeriksaan</label>
        <input type="datetime-local" name="tanggal_pemeriksaan_lab" class="form-control" required>
      </div>

      <div class="form-section">
        <label>Deskripsi Makroskopik</label>
        <textarea name="deskripsi_makroskopik" class="form-control" rows="4" required></textarea>
      </div>

      <div class="form-section">
        <label>Deskripsi Mikroskopik</label>
        <textarea name="deskripsi_mikroskopik" class="form-control" rows="4" required></textarea>
      </div>

      <div class="form-section">
        <label>Kesimpulan</label>
        <textarea name="kesimpulan" class="form-control" rows="3" required></textarea>
      </div>

      <div class="form-section">
        <label>Catatan</label>
        <textarea name="catatan" class="form-control" rows="3" required></textarea>
      </div>
          <br><br>

<input
    type="submit"
    name="submit"
    value="Simpan Data Pemeriksaan"
    class="btn btn-primary w-100 mb-2"
>

<a
    href="#"
    class="btn btn-detail w-100 text-center"
    onclick="return confirm('Perubahan belum disimpan. Yakin ingin keluar?') && (window.location.href='datapemeriksaan.php')">
    Close
</a>

      <div class="footer-text text-center mt-3">
        © 2025 Sistem Laboratorium RS • Data dijamin kerahasiaannya
      </div>

    </form>
  </div>

</body>
</html>
