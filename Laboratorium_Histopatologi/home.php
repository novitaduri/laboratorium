<?php include 'index.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Rani_Sukses_Hospital - Laboratorium Histopatologi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <style>
  body {
    background: url("gambar/bgrs.png") no-repeat center center fixed;
    background-size: cover;
    min-height: 100vh;
    font-family: "Times New Roman", serif;
    font-size: 17px;        /* <<< Diperbesar */
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 30px;
}

.page-card {
    background: rgba(255, 255, 255, 0.85);
    border-radius: 25px;
    padding: 70px;          /* sedikit diperbesar biar proporsional */
    box-shadow: 0 10px 40px rgba(0,0,0,0.3);
    width: 95%;
    min-height: 90vh;
    margin: 20px auto;
    animation: fadeIn 1s ease;
}

.custom-card-body {
    padding: 30px; /* ditambah */
    border-radius: 15px;
    background: rgba(255, 255, 255, 0.3);
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    height: 100%;
    font-size: 25px;        /* <<< tulisan dalam card diperbesar */
}

h4, h3 {
    font-size: 30px;        /* <<< judul diperbesar */
    font-weight: bold;
}

ol li, p {
    font-size: 17px;        /* konten diperbesar */
}

    /* Card transparan */
    .custom-card {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
    }


    img.logo {
        width: 200px;
        height: 200px;
        object-fit: cover;
        border-radius: 50%;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>

<body>

<div class="page-card">

  <div class="row align-items-stretch">

    <!-- Card 1 -->
    <div class="col-sm-4 mb-4 d-flex align-items-stretch">
      <div class="custom-card w-100">
        <div class="custom-card-body text-center">
          <img src="gambar/logorsrani.png" class="logo mb-3" alt="Logo">
          <h4>Laboratorium Histopatologi</h4>
          <p>
            Laboratorium Histopatologi adalah bagian dari Rani Hospital, yang berdiri sejak tahun 2020 dengan tujuan mendukung pelayanan medis melalui analisis jaringan yang presisi, akurat, dan dapat dipertanggungjawabkan secara ilmiah. Laboratorium ini berperan penting dalam membantu dokter menegakkan diagnosis penyakit, khususnya yang berkaitan dengan kelainan jaringan dan keganasan, melalui pemeriksaan histopatologis yang komprehensif.
          </p>
          <a href="#" class="btn btn-primary px-4">See Profile</a>
        </div>
      </div>
    </div>

    <!-- Card 2 (Visi) -->
    <div class="col-sm-4 mb-4 d-flex align-items-stretch">
      <div class="custom-card w-100">
        <div class="custom-card-body">
          <h4 class="text-center">Visi</h4>
          <p style="text-align: justify;">
            Menjadi laboratorium histopatologi terpercaya yang unggul dalam ketepatan diagnosis dan pelayanan profesional.
          </p>
        </div>
      </div>
    </div>

    <!-- Card 3 (Misi) -->
    <div class="col-sm-4 mb-4 d-flex align-items-stretch">
      <div class="custom-card w-100">
        <div class="custom-card-body">
          <h4 class="text-center">Misi</h4>
          <ol style="text-align: justify;">
            <li>Menyediakan layanan pemeriksaan jaringan yang akurat dan cepat.</li>
            <li>Menggunakan teknologi diagnostik modern.</li>
            <li>Mengutamakan keselamatan pasien sesuai SOP.</li>
            <li>Meningkatkan kompetensi tenaga profesional.</li>
            <li>Memberikan pelayanan ramah dan informatif.</li>
            <li>Mendukung penelitian dan pengembangan histopatologi.</li>
          </ol>
        </div>
      </div>
    </div>

  </div>
</div>

</body>
</html>
