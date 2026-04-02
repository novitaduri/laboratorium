<?php include 'menudokter.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Input Pemeriksaan Sampel</title>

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
            padding-top: 5%; /* ⬅ PENTING: agar tidak tertutup navbar */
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

    <form method="post" action="simpansampelpasien.php">

        <div class="form-section">
            <label>Nama Dokter</label>
            <input type="text" name="nama_dokter" class="form-control" required>
        </div>

        <div class="form-section">
            <label>Nama Rumah Sakit</label>
            <input type="text" name="nama_rs" class="form-control" required>
        </div>

        <div class="form-section">
            <label>Nama Unit</label>
            <input type="text" name="nama_unit" class="form-control" required>
        </div>

        <div class="form-section">
            <label>Nomor Lab</label>
            <input type="text" name="no_lab" class="form-control" required>
        </div>

        <div class="form-section">
            <label>Waktu Pemeriksaan</label>
            <input type="datetime-local" name="waktu_pemeriksaan" class="form-control" required>
        </div>

        <div class="form-section">
            <label>Jenis Pemeriksaan</label>
            <input type="text" name="jenis_pemeriksaan" class="form-control" required>
        </div>

        <div class="form-section">
            <label>Jenis Sampel</label>
            <input type="text" name="jenis_sampel" class="form-control" required>
        </div>

        <div class="form-section">
            <label>Waktu Pengambilan Sampel</label>
            <input type="datetime-local" name="waktu_pengambilan" class="form-control" required>
        </div>

        <div class="form-section">
            <label>Metode Pengambilan Sampel</label>
            <input type="text" name="metode_pengambilan" class="form-control" required>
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
    onclick="return confirm('Perubahan belum disimpan. Yakin ingin keluar?') && (window.location.href='datasampelpasien.php')">
    Close
</a>

        <div class="footer-text text-center mt-3">
            © 2025 Sistem Laboratorium RS • Data dijamin kerahasiaannya
        </div>

    </form>
</div>

</body>
</html>
