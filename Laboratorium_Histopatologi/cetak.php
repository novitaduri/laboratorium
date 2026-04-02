<?php
ob_start();
error_reporting(0);
ini_set('display_errors', 0);

session_start();
include 'koneksi.php';

/* ================= AMBIL ID PASIEN ================= */
if (!empty($_GET['id_pasien'])) {
    $id_pasien = mysqli_real_escape_string($koneksi, $_GET['id_pasien']);
} elseif (!empty($_SESSION['id_pasien'])) {
    $id_pasien = $_SESSION['id_pasien'];
} else {
    die("ID pasien tidak ditemukan.");
}

/* ================= QUERY DATA SESUAI DATABASE ================= */
$sql = "
SELECT
    p.nama,
    p.jenis_kelamin,
    p.tanggal_lahir,
    p.alamat,

    d.nama_dokter,
    d.no_lab,
    d.jenis_pemeriksaan,
    d.jenis_sampel,
    d.waktu_pengambilan,

    pt.tanggal_pemeriksaan_lab,
    pt.deskripsi_makroskopik,
    pt.deskripsi_mikroskopik,
    pt.kesimpulan,
    pt.catatan

FROM pemeriksaan pr
JOIN pasien p   ON pr.id_pasien  = p.id_pasien
JOIN dokter d   ON pr.id_dokter  = d.id_dokter
LEFT JOIN petugas pt ON pr.id_petugas = pt.id_petugas
WHERE pr.id_pasien = '$id_pasien'
ORDER BY pr.created_at DESC
LIMIT 1
";

$q = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_assoc($q);

if (!$data) {
    die("Data pemeriksaan tidak ditemukan.");
}

/* ================= HITUNG UMUR ================= */
$tgl_lahir = new DateTime($data['tanggal_lahir']);
$sekarang  = new DateTime();
$umur      = $sekarang->diff($tgl_lahir)->y;

/* ================= TANGGAL CETAK ================= */
$tanggal_cetak = date("d F Y");

/* ================= DOMPDF ================= */
require_once 'dompdf/autoload.inc.php';
use Dompdf\Dompdf;
use Dompdf\Options;

$options = new Options();
$options->set('isRemoteEnabled', true);
$options->set('defaultFont', 'Times New Roman');

$dompdf = new Dompdf($options);

/* ================= HTML ================= */
$html = '
<style>
body{
    font-family:"Times New Roman";
    font-size:12pt;
    margin:20px;
}

.header-table{
    width:100%;
    border-collapse:collapse;
}

.header-table td{
    vertical-align:top;
}

.logo{
    width:180px;
    margin-top:-25px;
}

.header-center{
    text-align:center;
}

.lab-title{
    font-size:16pt;
    font-weight:bold;
}

.lab-sub{
    font-size:13pt;
    font-weight:bold;
    letter-spacing:2px;
}

.lab-alamat{
    font-size:9pt;
}

.line{
    border-top:2px solid #000;
    margin:10px 0 15px 0;
}

.judul{
    text-align:center;
    font-weight:bold;
    font-size:13pt;
    margin-bottom:15px;
}

/* ====== TABEL ATAS (2 KOLOM) ====== */
.data-top{
    width:100%;
    border-collapse:collapse;
    font-size:11pt;
}

.data-top td{
    padding:4px;
    vertical-align:top;
}

.label{
    width:120px;
}

.titik{
    width:10px;
}

/* ====== TABEL BAWAH (1 KOLOM) ====== */
.data-bottom{
    width:100%;
    border-collapse:collapse;
    font-size:11pt;
    margin-top:10px;
}

.data-bottom td{
    padding:6px 4px;
    vertical-align:top;
}

/* ====== TTD ====== */
.ttd{
    margin-top:40px;
    width:250px;
    float:right;
    text-align:left;
}
</style>

<!-- ===== HEADER ===== -->
<table class="header-table">
<tr>
<td width="15%">
    <img src="http://ranirani.kesug.com/Laboratorium_Histopatologi/gambar/logors.jpg" class="logo">

</td>

<td class="header-center" width="70%">
    <div class="lab-title">LABORATORIUM PATOLOGI ANATOMIK</div>
    <div class="lab-sub">WASKITHA</div>
    <div class="lab-alamat">
        Jl. Melati Wetan No. 45, Yogyakarta 55225<br>
        Telp. (0274) 633079 | 0877-2626-5258<br>
        ranihospital30@gmail.com
    </div>
</td>
<td width="15%" align="right">
    <img src="http://ranirani.kesug.com/Laboratorium_Histopatologi/gambar/logorsrani.png" class="logo">
</td>

</tr>
</table>

<div class="line"></div>

<div class="judul">JAWABAN PEMERIKSAAN HISTOPATOLOGI</div>

<!-- ===== DATA ATAS (DUA KOLOM) ===== -->
<table class="data-top">
<tr>
    <td class="label">Nomor Lab</td><td class="titik">:</td><td>'.$data["no_lab"].'</td>
    <td class="label">Tgl. Terima</td><td class="titik">:</td><td>'.$data["tanggal_pemeriksaan_lab"].'</td>
</tr>
<tr>
    <td class="label">Nama Pasien</td><td class="titik">:</td><td>'.$data["nama"].'</td>
    <td class="label">Tgl. Jawab</td><td class="titik">:</td><td>'.$tanggal_cetak.'</td>
</tr>
<tr>
    <td class="label">Jenis Kelamin</td><td class="titik">:</td><td>'.$data["jenis_kelamin"].'</td>
    <td class="label">Umur</td><td class="titik">:</td><td>'.$umur.' Tahun</td>
</tr>
<tr>
    <td class="label">Alamat</td><td class="titik">:</td><td colspan="4">'.$data["alamat"].'</td>
</tr>
</table>

<div class="line"></div>

<!-- ===== DATA BAWAH (SATU KOLOM) ===== -->
<table class="data-bottom">
<tr>
    <td class="label">Organ</td><td class="titik">:</td><td>'.$data["jenis_sampel"].'</td>
</tr>
<tr>
    <td class="label">Diterima</td><td class="titik">:</td><td>'.$data["waktu_pengambilan"].'</td>
</tr>
<tr>
    <td class="label">Makroskopik</td><td class="titik">:</td><td>'.$data["deskripsi_makroskopik"].'</td>
</tr>
<tr>
    <td class="label">Mikroskopik</td><td class="titik">:</td><td>'.$data["deskripsi_mikroskopik"].'</td>
</tr>
<tr>
    <td class="label">Kesimpulan</td><td class="titik">:</td><td>'.$data["kesimpulan"].'</td>
</tr>
<tr>
    <td class="label">Catatan</td><td class="titik">:</td><td>'.$data["catatan"].'</td>
</tr>
</table>

<!-- ===== TTD ===== -->
<div class="ttd">
Yogyakarta, '.$tanggal_cetak.'<br><br>
Pemeriksa,<br><br><br>
<b>'.$data["nama_dokter"].'</b>
</div>
';

$dompdf->loadHtml($html);
$dompdf->setPaper('A4','portrait');
$dompdf->render();

ob_end_clean();
$dompdf->stream("Hasil-Histopatologi-$id_pasien.pdf", ["Attachment"=>true]);
exit;
?>
