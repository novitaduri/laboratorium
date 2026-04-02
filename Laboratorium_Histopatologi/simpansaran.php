
<?php
session_start();

// Pastikan login
if (!isset($_SESSION['username'])) {
    die("Akses ditolak. Anda harus login terlebih dahulu.");
}

$username = $_SESSION['username'];

if (
    isset($_POST['saran'])
) {

    include_once('koneksi.php');

    $saran          = $_POST['saran'] ?? '';

    $sql = "UPDATE dokter SET
        saran='$saran'
        WHERE username='$username'";

    $q = mysqli_query($koneksi, $sql);

    if ($q) {
        echo '
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Berhasil!</strong> Data pemeriksaan telah disimpan.
        </div>';
        echo "
        <script>
            setTimeout(function() {
                window.location.href = 'datasampelpasien.php';
            }, 2000);
        </script>
        ";
    } else {
        echo '
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Gagal!</strong> Data gagal disimpan: ' . mysqli_error($koneksi) . '
        </div>';
    }

} else {
    echo '
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Gagal!</strong> Data tidak lengkap. Harap lengkapi semua field.
    </div>';
}
?>
