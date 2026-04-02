<?php
session_start();
if (basename($_SERVER['PHP_SELF']) == 'index.php') {
    header("Refresh:0; url=home.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistem Rani Hospital</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    .custom-navbar {
      background-color:#0B1F33 !important;
      position: sticky;
      top: 0;
      z-index: 1000;
    }
    .custom-navbar .nav-link,
    .custom-navbar .navbar-brand {
      color: #ECE4BF !important;
      font-weight: 500;
    }
    .custom-navbar .nav-link:hover {
      color: #ffffff !important;
    }
    .custom-navbar .btn-outline-light {
      color: #ECE4BF;
      border-color: #ECE4BF;
    }
    .custom-navbar .btn-outline-light:hover {
      background-color: #ECE4BF;
      color: #0B1F33;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-sm navbar-dark bg-dark fixed-top custom-navbar">
  <div class="container-fluid">

    <a class="navbar-brand">
      <img src="gambar/logors.jpg" class="rounded-circle" width="50" height="50">
    </a>

    <div class="collapse navbar-collapse" id="mynavbar">

      <ul class="navbar-nav me-auto">

        <!-- Menu Home -->
        <li class="nav-item">
          <a class="nav-link" href="home.php">Home</a>
        </li>

        <!-- Menu khusus pasien -->
        <?php if (isset($_SESSION['show_pasien_menu']) && $_SESSION['show_pasien_menu'] === true): ?>
          <li class="nav-item">
            <a class="nav-link" href="inputpasien.php">Daftar Pemeriksaan</a>
          </li>
        <?php endif; ?>

        <!-- Menu Tentang -->
        <li class="nav-item">
          <a class="nav-link" href="tentang.php">Tentang</a>
        </li>

      </ul>

      <!-- LOGIN / LOGOUT -->
      <?php if (!isset($_SESSION['show_pasien_menu'])): ?>

        <a href="login.php" class="btn btn-outline-light me-2">Login</a>
        <a href="daftar.php" class="btn btn-primary">Daftar</a>

      <?php else: ?>

        <a href="logout.php" class="btn btn-danger">Logout</a>

      <?php endif; ?>

    </div>
  </div>
</nav>

</body>
</html>
