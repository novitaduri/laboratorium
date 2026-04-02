<?php
session_start();

if (!isset($_SESSION['username'])) {
    die("Akses ditolak. Anda harus login terlebih dahulu.");
}

$username = $_SESSION['username'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    include_once('koneksi.php');

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $nama              = $_POST['nama'] ?? '';
    $tempat_lahir      = $_POST['tempat_lahir'] ?? '';
    $tanggal_lahir     = $_POST['tanggal_lahir'] ?? '';
    $jenis_kelamin     = $_POST['jenis_kelamin'] ?? '';
    $alamat            = $_POST['alamat'] ?? '';
    $no                = $_POST['no'] ?? '';
    $keluhan           = $_POST['keluhan'] ?? '';
    $riwayat_dulu      = $_POST['riwayat_dulu'] ?? '';
    $riwayat_keluarga  = $_POST['riwayat_keluarga'] ?? '';
    $alergi            = $_POST['alergi'] ?? '';
    $pengobatan        = $_POST['pengobatan'] ?? '';

    $sql = "UPDATE pasien SET
        nama='$nama',
        tempat_lahir='$tempat_lahir',
        tanggal_lahir='$tanggal_lahir',
        jenis_kelamin='$jenis_kelamin',
        alamat='$alamat',
        no='$no',
        keluhan='$keluhan',
        riwayat_dulu='$riwayat_dulu',
        riwayat_keluarga='$riwayat_keluarga',
        alergi='$alergi',
        pengobatan='$pengobatan'
        WHERE username='$username'";

    $q = mysqli_query($koneksi, $sql);

    if ($q) {
        echo '
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Berhasil!</strong> Data Pasien telah disimpan ke database.
        </div>';
        echo "
        <script>
            setTimeout(function() {
                window.location.href = 'inputpasien.php';
            }, 2000);
        </script>
        ";
    } else {
        echo '
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Gagal!</strong> " . mysqli_error($koneksi) . "
        </div>';
    }

}
?>
