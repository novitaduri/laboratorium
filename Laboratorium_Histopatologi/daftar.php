<?php include 'index.php';?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistem Wisuda - Pendaftaran Peserta</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    body {
      background: url('gambar/bgrs.png') no-repeat center center fixed;
      background-size: cover;
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 30px;
      margin-top: 20px;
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
      object-fit: cover;
      border-radius: 50%;
      margin: 0 15px;
      box-shadow: 0 5px 10px rgba(0,0,0,0.2);
    }

    .header-title h2 {
      font-weight: 700;
      font-size: 1.4rem;
      color: #0099cc;
      margin-top: 15px;
    }

    .form-control, .form-select {
      border-radius: 15px;
      padding: 12px 18px;
      font-size: 15px;
      border: 1px solid #0099cc;
    }

    label {
      font-weight: 600;
      color: #333;
      margin-bottom: 6px;
    }

    button {
      width: 100%;
      padding: 12px;
      border-radius: 25px;
      font-weight: 600;
      border: none;
      background: #3D8C87 !important;
      color: #ECE4BF !important;
                            
    }
button:hover {
  background: #347a76 !important;
  color: #ECE4BF !important;
}

/* ============================
   JUDUL FORM
   ============================ */
.header-title h2 {
  color: #000000 !important;
  font-weight: 700 !important;
  font-family: "Times New Roman", Times, serif !important;
}

/* ============================
   BORDER INPUT & SELECT
   ============================ */
.form-control,
.form-select {
  border: 2px solid #3D8C87 !important;
}

.form-control:focus,
.form-select:focus {
  border-color: #3D8C87 !important;
  box-shadow: 0 0 0 0.15rem rgba(61, 140, 135, 0.3);
}

    .footer-text {
      text-align: center;
      margin-top: 20px;
      font-size: 14px;
      color: #555;
    }

    .form-section {
      margin-bottom: 15px;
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
    <h2>Formulir Pendaftaran Akun<br>Laboratorium Histopatologi</h2>
  </div>

  <form method="post" action="simpandaftar.php">
      
    <div class="form-section">
  <label for="prefix">Sebagai</label>
  <select name="prefix" id="prefix" class="form-control" required>
    <option value="">-- Pilih --</option>
    <option value="D-">D (Dokter)</option>
    <option value="L-">L (Laboratorium)</option>
    <option value="P-">P (Pasien)</option>
  </select>
</div>

    <div class="form-section">
      <label for="username">Username</label>
      <input type="text" name="username" id="username" class="form-control" required>
    </div>

    <div class="form-section">
      <label for="password">Kata Sandi</label>
      <input type="password" name="password" id="password" class="form-control" required>
    </div>



   
    <button type="submit" name="submit">Simpan Data</button>

    <div class="footer-text">
      © 2025 Laboratorium Histopatologi | Data Akun Laboratorium Histopatologi
    </div>

  </form>
</div>

</body>
</html>
