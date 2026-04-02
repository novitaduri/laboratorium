<?php
include_once('koneksi.php');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $prefix = $_POST['prefix'] ?? '';
    $username_input = strtolower(trim($_POST['username'] ?? ''));
    $password_input = trim($_POST['password'] ?? '');

    if ($prefix === '' || $username_input === '' || $password_input === '') {
        echo "<script>alert('Semua field wajib diisi!'); history.back();</script>";
        exit;
    }

    try {
        mysqli_begin_transaction($koneksi);

        /* ================= AMBIL COUNTER ================= */
        $sqlCounter = "SELECT number FROM username_counter WHERE prefix = ? FOR UPDATE";
        $stmtCounter = mysqli_prepare($koneksi, $sqlCounter);
        mysqli_stmt_bind_param($stmtCounter, "s", $prefix);
        mysqli_stmt_execute($stmtCounter);
        $resultCounter = mysqli_stmt_get_result($stmtCounter);

        if ($resultCounter->num_rows === 0) {
            throw new Exception("Prefix tidak valid!");
        }

        $row = mysqli_fetch_assoc($resultCounter);
        $nextNumber = $row['number'] + 1;
        $numberFormatted = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        $username_final = $prefix . $numberFormatted . $username_input;
        $password_hash = password_hash($password_input, PASSWORD_DEFAULT);

        /* ================= INSERT AKUN (TANPA RELASI) ================= */
        if ($prefix === "P-") {

            $sqlInsert = "INSERT INTO pasien (username, password) VALUES (?, ?)";
            $stmtInsert = mysqli_prepare($koneksi, $sqlInsert);
            mysqli_stmt_bind_param($stmtInsert, "ss", $username_final, $password_hash);
            mysqli_stmt_execute($stmtInsert);

        } elseif ($prefix === "D-") {

            $sqlInsert = "INSERT INTO dokter (username, password) VALUES (?, ?)";
            $stmtInsert = mysqli_prepare($koneksi, $sqlInsert);
            mysqli_stmt_bind_param($stmtInsert, "ss", $username_final, $password_hash);
            mysqli_stmt_execute($stmtInsert);

        } elseif ($prefix === "L-") {

            $sqlInsert = "INSERT INTO petugas (username, password) VALUES (?, ?)";
            $stmtInsert = mysqli_prepare($koneksi, $sqlInsert);
            mysqli_stmt_bind_param($stmtInsert, "ss", $username_final, $password_hash);
            mysqli_stmt_execute($stmtInsert);

        } else {
            throw new Exception("Prefix tidak dikenal!");
        }

        /* ================= UPDATE COUNTER ================= */
        $sqlUpdate = "UPDATE username_counter SET number = ? WHERE prefix = ?";
        $stmtUpdate = mysqli_prepare($koneksi, $sqlUpdate);
        mysqli_stmt_bind_param($stmtUpdate, "is", $nextNumber, $prefix);
        mysqli_stmt_execute($stmtUpdate);

        mysqli_commit($koneksi);

        echo "
        <div class='alert alert-success alert-dismissible fade show' role='alert'>
            <strong><h3>Berhasil!</strong> Akun <b>$username_final</b> berhasil dibuat.</h3> <br><h2>Kode diatas merupakan USERNAME ANDA untuk LOGIN</h2>
            <script>
                setTimeout(function() {
                    window.location.href = 'index.php';
                }, 3000);
            </script>
        </div>";

    } catch (Exception $e) {

        mysqli_rollback($koneksi);

        echo "
        <div class='alert alert-danger alert-dismissible fade show' role='alert'>
            <strong>Gagal!</strong> {$e->getMessage()}
            <script>
                setTimeout(function() {
                    window.history.back();
                }, 3000);
            </script>
        </div>";
    }
}
?>
