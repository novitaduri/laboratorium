
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistem Wisuda</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    body {
      margin: 0;
      padding-top: 70px; /* tinggi navbar */
      background: url("gambar/bgrs.png") no-repeat center center fixed;
      background-size: cover;
      font-family: "Poppins", sans-serif;
    }

    .custom-navbar {
      background-color:#0B1F33 !important;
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

    iframe {
      width: 100%;
      height: calc(100vh - 70px);
      border: none;
      background: transparent;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-sm navbar-dark bg-dark fixed-top custom-navbar">
  <div class="container-fluid" >

    <a class="navbar-brand" href="homeD.php" target="framemenu">
      <img src="gambar/logors.jpg" class="rounded-circle" width="50" height="50">
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mynavbar">

      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link active" href="homeD.php" target="framemenu">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="datasampelpasien.php" target="framemenu">Data Pasien</a>
        </li>
      </ul>

      <form class="d-flex me-2">
        <input class="form-control me-2" type="search" placeholder="Search">
        <button class="btn btn-outline-light" type="submit">Search</button>
      </form>

      <a href="index.php" class="btn btn-danger">Logout</a>

    </div>
  </div>
</nav>


</body>
</html>
