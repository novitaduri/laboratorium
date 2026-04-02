<?php
session_start();

// Pastikan login
if (!isset($_SESSION['username'])) {
    die("Akses ditolak. Anda harus login terlebih dahulu.");
}

$username = $_SESSION['username'];

if (
    isset($_POST['nama_petugas']) &&
    isset($_POST['tanggal_pemeriksaan_lab']) &&
    isset($_POST['deskripsi_makroskopik']) &&
    isset($_POST['deskripsi_mikroskopik']) &&
    isset($_POST['kesimpulan']) &&
    isset($_POST['catatan'])
) {

    include_once('koneksi.php');

    $nama_petugas              = $_POST['nama_petugas'] ?? '';
    $tanggal_pemeriksaan_lab   = $_POST['tanggal_pemeriksaan_lab'] ?? '';
    $deskripsi_makroskopik     = $_POST['deskripsi_makroskopik'] ?? '';
    $deskripsi_mikroskopik     = $_POST['deskripsi_mikroskopik'] ?? '';
    $kesimpulan                = $_POST['kesimpulan'] ?? '';
    $catatan                   = $_POST['catatan'] ?? '';

    $sql = "UPDATE petugas SET
        nama_petugas='$nama_petugas',
        tanggal_pemeriksaan_lab='$tanggal_pemeriksaan_lab',
        deskripsi_makroskopik='$deskripsi_makroskopik',
        deskripsi_mikroskopik='$deskripsi_mikroskopik',
        kesimpulan='$kesimpulan',
        catatan='$catatan'
        WHERE username='$username'";

    $q = mysqli_query($koneksi, $sql);

    if ($q) {
        echo '
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Berhasil!</strong> Data pemeriksaan laboratorium berhasil disimpan.
        </div>';
        echo "
        <script>
            setTimeout(function() {
                window.location.href = 'inputpemeriksaan.php';
            }, 2000);
        </script>
        ";
    } else {
        echo '
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Gagal!</strong> Data gagal disimpan: " . mysqli_error($koneksi) . "
        </div>';
    }

} else {
    echo '
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Gagal!</strong> Data tidak lengkap.
    </div>';
}
?>
