<?php include 'index.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tentang Rumah Sakit Bima Santika</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    body {
      background: url("gambar/bgrs.png") no-repeat center center fixed;
      background-size: cover;
      font-family: 'Poppins', sans-serif;
      padding-top: 80px;
      color: #333;
    }

    h2.section-title {
      text-align: center;
      color: #0d3b66;
      font-weight: 700;
      margin-bottom: 30px;
      position: relative;
    }

    h2.section-title::after {
      content: '';
      display: block;
      width: 80px;
      height: 4px;
      background: #0d3b66;
      margin: 10px auto 0;
      border-radius: 2px;
    }

    .section-card {
      background: rgba(255,255,255,0.95);
      border-radius: 15px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
      padding: 40px;
      margin-bottom: 40px;
    }
    .section-card p {
      text-align: center;
     }

    /* ===== CARD PROFIL ===== */
    .profile-card {
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 12px 25px rgba(0,0,0,0.25);
      transition: transform 0.3s ease;
      width: auto;        /* lebar mengikuti konten */
      height: auto;       /* tinggi mengikuti konten */
      display: inline-block;
    }
    .profile-card:hover {
      transform: translateY(-5px);
    }
    .profile-card img {
      object-fit: cover;
      width: 100%;        /* foto mengikuti lebar card */
      height: 450px;       /* tinggi foto proporsional */
      display: block;
    }
    .profile-card .btn {
      border-radius: 20px;
      padding: 6px 18px;
    }

    /* ===== LAYANAN ===== */
    .service-item {
      background: #f8f9fa;
      border-radius: 15px;
      padding: 20px;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      transition: transform 0.3s, box-shadow 0.3s, background 0.3s;
    }
    .service-item:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0,0,0,0.25);
      background: #e3f2fd;
    }
    .service-item i {
      font-size: 32px;
      color: #0d3b66;
      margin-right: 20px;
    }

    /* ===== FASILITAS ===== */
    .facility-img {
      width: 100%;
      border-radius: 12px;
      margin-bottom: 10px;
      object-fit: cover;
      height: 250px;
    }

    .map-container {
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 10px 20px rgba(0,0,0,0.2);
      margin-bottom: 50px;
    }
  </style>
</head>

<body>

<div class="container mt-4">

  <!-- TENTANG RS -->
  <div class="section-card">
    <h2 class="section-title">Pemilik Rani Hospital</h2>

    <div class="row justify-content-center">
      <div class="col-md-4 col-sm-6">
        <div class="card profile-card text-center">
          <img src="gambar/dokterrani.png" class="card-img-top" alt="rani novita duri">
          <div class="card-body">
            <h4 class="card-title mb-1">Rani Novita Duri</h4>
            <p class="card-text text-muted mb-3">
              Dr. Rani Novita Duri, Sp.PD-Kidney
            </p>
              <a href="https://www.instagram.com/rani_vita30?igsh=MW5xNGE2MjEya3F4cQ==" 
         target="_blank" 
         class="btn btn-danger me-2 mb-2">
         <i class="bi bi-instagram"></i> Instagram
      </a>

      <!-- Tombol Facebook -->
      <a href="https://www.facebook.com/rani.novita.3386585" 
         target="_blank" 
         class="btn btn-primary me-2 mb-2">
         <i class="bi bi-facebook"></i> Facebook
      </a>
    
 <!-- Tombol Facebook -->
      <a href="https://github.com/novitaduri" 
         target="_blank" 
         class="btn btn-danger me-2 mb-2">
         <i class="bi bi-facebook"></i> GitHub   
      </a>
     <!-- Tombol Facebook -->
      <a href="http://www.linkedin.com/in/rani-novita-duri-9512a3323" 
         target="_blank" 
         class="btn btn-primary me-2 mb-2">
         <i class="bi bi-facebook"></i> Linkedin
      </a>
    
     <!-- Tombol Facebook -->
      <a href="https://docs.google.com/presentation/d/1Qyzd-_nko6UbrFbWN0thgKQaXZ4lMg_b/edit?usp=drive_link&ouid=104490512172804004339&rtpof=true&sd=true%20" 
         target="_blank" 
         class="btn btn-danger me-2 mb-2">
         <i class="bi bi-facebook"></i> Portofolio
      </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- LAYANAN UNGGULAN -->
  <div class="section-card">
    <h2 class="section-title">Layanan Unggulan</h2>
    <div class="row g-3">
      <div class="col-md-6">
        <div class="service-item">
          <i class="fas fa-briefcase-medical"></i>
          <div>
            <strong>Unit Gawat Darurat 24 jam</strong>
            <p>Pelayanan darurat cepat dan profesional dengan peralatan modern.</p>
          </div>
        </div>
        <div class="service-item">
          <i class="fas fa-stethoscope"></i>
          <div>
            <strong>Poliklinik Spesialis Lengkap</strong>
            <p>Jantung, Anak, Bedah, Kandungan, Neurologi, Ortopedi, dan lainnya.</p>
          </div>
        </div>
        <div class="service-item">
          <i class="fas fa-vials"></i>
          <div>
            <strong>Laboratorium & Radiologi</strong>
            <p>Peralatan canggih untuk pemeriksaan cepat dan akurat.</p>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="service-item">
          <i class="fas fa-procedures"></i>
          <div>
            <strong>Rawat Inap & Rawat Jalan</strong>
            <p>Ruang perawatan nyaman dan higienis dengan layanan 24 jam.</p>
          </div>
        </div>
        <div class="service-item">
          <i class="fas fa-pills"></i>
          <div>
            <strong>Farmasi Internal</strong>
            <p>Obat terjamin kualitas dan ketersediaannya setiap saat.</p>
          </div>
        </div>
        <div class="service-item">
          <i class="fas fa-laptop-medical"></i>
          <div>
            <strong>Home Care & Telemedicine</strong>
            <p>Layanan konsultasi dan perawatan jarak jauh untuk kenyamanan pasien.</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- FASILITAS -->
  <div class="section-card">
    <h2 class="section-title">Fasilitas Rumah Sakit</h2>
    <div class="row g-3">
      <div class="col-md-4">
        <img src="gambar/lobi.png" class="facility-img">
        <p class="text-center">Lobi & Area Tunggu Nyaman</p>
      </div>
      <div class="col-md-4">
        <img src="gambar/kamar.png" class="facility-img">
        <p class="text-center">Ruang Perawatan Modern</p>
      </div>
      <div class="col-md-4">
        <img src="gambar/operasi.png" class="facility-img">
        <p class="text-center">Laboratorium & Radiologi</p>
      </div>
    </div>
  </div>

  <!-- KONTAK -->
  <div class="section-card">
    <h2 class="section-title">Kontak & Lokasi</h2>
    <p><strong>Alamat:</strong> Jl. Kalimantan , Rawa Makmur Permai , Kota Bengkulu</p>
    <p><strong>Telepon:</strong> (+62) 8228-1996-362</p>
    <p><strong>Email:</strong> raniraninovita30@gmail.com</p>
  </div>

  <!-- MAP -->
  <div class="map-container">
    <iframe src="https://www.google.com/maps?q=Rawa+Makmur+Permai,+Kota+Bengkulu&output=embed"
      width="100%" height="400" style="border:0;" loading="lazy">
    </iframe>
  </div>

</div>

</body>
</html>
