<?php include 'index.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Form Data Pasien</title>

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
      margin-top:70px;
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
      box-shadow: 0 5px 10px rgba(0,0,0,0.2);
    }

    .header-title h2 {
      color: #000000 !important;
      font-weight: 700 !important;
      font-family: "Times New Roman", Times, serif !important;
    }

    .form-control, .form-select {
      border-radius: 15px;
      padding: 12px 18px;
      border: 1px solid #0099cc;
    }
      
      /* JARAK ANTAR FIELD */
.form-section {
  margin-bottom: 16px;
}

/* LABEL */
.form-section label {
  font-family: "Times New Roman", Times, serif;
  font-size: 18px;          /* diperbesar sedikit */
  font-weight: 600;
  margin-bottom: 6px;
  display: block;
  color: #000;
}

    button {
      width: 100%;
      padding: 12px;
      border-radius: 25px;
      background: linear-gradient(45deg, #0099cc, #00c6ff);
      color: #fff;
      font-weight: 600;
      border: none;
      margin-bottom: 10px; /* jarak bawah tombol */
    }

    button:hover {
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
      <h2>Form Data Pasien</h2>
    </div>

    <form method="post" action="simpanpasien.php">

      <div class="form-section">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" required>
      </div>

      <div class="form-section">
        <label>NIK</label>
        <input type="text" name="nik" class="form-control" required>
      </div>

      <div class="form-section">
        <label>Tempat Lahir</label>
        <input type="text" name="tempat_lahir" class="form-control" required>
      </div>

      <div class="form-section">
        <label>Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" class="form-control" required>
      </div>

      <div class="form-section">
        <label>Jenis Kelamin</label>
        <select name="jenis_kelamin" class="form-select" required>
          <option value="" disabled selected>Pilih Jenis Kelamin</option>
          <option value="Laki-laki">Laki-laki</option>
          <option value="Perempuan">Perempuan</option>
        </select>
      </div>

      <div class="form-section">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control" rows="2" required></textarea>
      </div>

      <div class="form-section">
        <label>No. HP / Telepon</label>
        <input type="text" name="no" class="form-control" required>
      </div>

      <div class="form-section">
        <label>Keluhan</label>
        <textarea name="keluhan" class="form-control" rows="3" required></textarea>
      </div>

      <div class="form-section">
        <label>Riwayat Penyakit</label>
        <textarea name="riwayat_dulu" class="form-control" rows="3"></textarea>
      </div>

      <div class="form-section">
        <label>Riwayat Keluarga</label>
        <textarea name="riwayat_keluarga" class="form-control" rows="3"></textarea>
      </div>

      <div class="form-section">
        <label>Alergi</label>
        <textarea name="alergi" class="form-control" rows="2"></textarea>
      </div>

      <div class="form-section">
        <label>Pengobatan</label>
        <textarea name="pengobatan" class="form-control" rows="3"></textarea>
      </div><br>

      <button type="submit" name="submit">Simpan Data</button>
      <button type="button" class="btn-detail"
              onclick="if(confirm('Perubahan belum disimpan. Yakin ingin keluar?')) history.back();">
          Close
      </button>

      <div class="footer-text text-center mt-3">
        © 2025 Sistem Laboratorium RS • Data dijamin kerahasiaannya
      </div>

    </form>
  </div>

</body>
</html>
