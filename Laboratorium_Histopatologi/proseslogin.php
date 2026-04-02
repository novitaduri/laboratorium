<?php
session_start();
ob_start();
include_once('koneksi.php');

/* ======================================================
   SECURITY HEADERS
====================================================== */
header('Content-Type: text/html; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Permissions-Policy: geolocation=(), microphone=(), camera=()");
header("Content-Security-Policy:
    default-src 'self';
    base-uri 'self';
    form-action 'self';
    frame-ancestors 'self';
    object-src 'none';
    img-src 'self' data:;
    style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net;
    script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net;
");

/* ======================================================
   HELPER
====================================================== */
function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

/* ======================================================
   KRIPTOGRAFI MODERN CONFIG
====================================================== */
define('APP_SECRET_KEY_B64', 'pl28I5dD1ev5obsBDUCJ9i3ElJX4JIW8n+Znagc8Eek=');

function app_secret_key() {
    $key = base64_decode(APP_SECRET_KEY_B64, true);
    if (!$key || strlen($key) !== 32) {
        die('Konfigurasi secret key tidak valid');
    }
    return $key;
}

/* ======================================================
   HASH PASSWORD
====================================================== */
function hash_password($password) {
    return password_hash($password, PASSWORD_ARGON2ID);
}

function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

/* ======================================================
   PROSES LOGIN
====================================================== */
if (isset($_POST['username'], $_POST['password'])) {

    if (
        !isset($_POST['csrf_token'], $_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        echo '<div class="alert alert-danger">CSRF token tidak valid</div>';
        exit;
    }

    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $prefix = substr($username, 0, 2);

    if ($prefix === 'D-') {
        $tabel = 'dokter';
        $redirect = 'menudokter.php';
    } elseif ($prefix === 'P-') {
        $tabel = 'pasien';
        $redirect = 'home.php'; // disesuaikan
    } elseif ($prefix === 'L-') {
        $tabel = 'petugas';
        $redirect = 'menupetugas.php';
    } else {
        $tabel = '';
    }

    if ($tabel !== '') {

        $sql = "SELECT * FROM $tabel WHERE username='$username' LIMIT 1";
        $query = mysqli_query($koneksi, $sql);

        if ($query && mysqli_num_rows($query) === 1) {

            $data = mysqli_fetch_assoc($query);

            if (verify_password($password, $data['password'])) {

                session_regenerate_id(true);
                $_SESSION['username'] = $username;
                $_SESSION['role'] = $tabel;

                if ($prefix === 'P-') {
                    $_SESSION['show_pasien_menu'] = true;
                    $_SESSION['first_show_pasien_menu'] = true;
                }

                header("Location: $redirect");
                exit;
            }
        }
    }

    echo '<div class="alert alert-danger">Username atau password salah</div>';
    echo "<script>setTimeout(()=>{window.location.href='index.php'},700);</script>";
    exit;
}
?>
