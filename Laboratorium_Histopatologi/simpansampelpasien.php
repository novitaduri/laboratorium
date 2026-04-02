<?php
session_start();

// Pastikan login
if (!isset($_SESSION['username'])) {
    die("Akses ditolak. Anda harus login terlebih dahulu.");
}

$username = $_SESSION['username'];

if (
    isset($_POST['nama_dokter']) &&
    isset($_POST['nama_rs']) &&
    isset($_POST['nama_unit']) &&
    isset($_POST['no_lab']) &&
    isset($_POST['waktu_pemeriksaan']) &&
    isset($_POST['jenis_pemeriksaan']) &&
    isset($_POST['jenis_sampel']) &&
    isset($_POST['waktu_pengambilan']) &&
    isset($_POST['metode_pengambilan'])
) {

    include_once('koneksi.php');

    $nama_dokter        = $_POST['nama_dokter'] ?? '';
    $nama_rs            = $_POST['nama_rs'] ?? '';
    $nama_unit          = $_POST['nama_unit'] ?? '';
    $no_lab             = $_POST['no_lab'] ?? '';
    $waktu_pemeriksaan  = $_POST['waktu_pemeriksaan'] ?? '';
    $jenis_pemeriksaan  = $_POST['jenis_pemeriksaan'] ?? '';
    $jenis_sampel       = $_POST['jenis_sampel'] ?? '';
    $waktu_pengambilan  = $_POST['waktu_pengambilan'] ?? '';
    $metode_pengambilan = $_POST['metode_pengambilan'] ?? '';

    /* ================= UPDATE TABEL DOKTER (ASLI KAMU) ================= */
    $sql = "UPDATE dokter SET
        nama_dokter='$nama_dokter',
        nama_rs='$nama_rs',
        nama_unit='$nama_unit',
        no_lab='$no_lab',
        waktu_pemeriksaan='$waktu_pemeriksaan',
        jenis_pemeriksaan='$jenis_pemeriksaan',
        jenis_sampel='$jenis_sampel',
        waktu_pengambilan='$waktu_pengambilan',
        metode_pengambilan='$metode_pengambilan'
        WHERE username='$username'";

    $q = mysqli_query($koneksi, $sql);

    if ($q) {

        /* ================= TAMBAHAN LOGIKA (TANPA UBAH KODE LAMA) ================= */

        // Ambil id_dokter dari username
        $qd = mysqli_query(
            $koneksi,
            "SELECT id_dokter FROM dokter WHERE username='$username'"
        );
        $dd = mysqli_fetch_assoc($qd);
        $id_dokter = $dd['id_dokter'];

        // Update tabel pemeriksaan (sinkron no_lab & waktu_pemeriksaan)
        mysqli_query(
            $koneksi,
            "
            UPDATE pemeriksaan
            SET
                no_lab = '$no_lab',
                tanggal_pemeriksaan = '$waktu_pemeriksaan'
            WHERE id_dokter = '$id_dokter'
            ORDER BY created_at DESC
            LIMIT 1
            "
        );

        /* ================= END TAMBAHAN ================= */

        echo '
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Berhasil!</strong> Data pemeriksaan dokter & pemeriksaan telah disimpan.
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
