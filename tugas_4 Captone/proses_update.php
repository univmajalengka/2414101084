<?php
require_once "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: modifikasi_pesanan.php");
    exit;
}

$servicePrices = [
    "Penginapan" => 1000000,
    "Transportasi" => 1200000,
    "Service / Makan" => 500000
];

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$nama = isset($_POST['nama_pemesan']) ? trim($_POST['nama_pemesan']) : '';
$noHp = isset($_POST['no_hp']) ? trim($_POST['no_hp']) : '';
$tanggal = isset($_POST['tanggal_pesan']) ? $_POST['tanggal_pesan'] : '';
$hari = isset($_POST['hari']) ? (int) $_POST['hari'] : 0;
$peserta = isset($_POST['jumlah_peserta']) ? (int) $_POST['jumlah_peserta'] : 0;
$layanan = isset($_POST['layanan']) ? $_POST['layanan'] : [];

if ($id <= 0 || $nama === '' || $noHp === '' || $tanggal === '' || $hari <= 0 || $peserta <= 0 || empty($layanan)) {
    header("Location: edit_pesanan.php?id=" . $id . "&error=Lengkapi+data");
    exit;
}

$hargaPaket = 0;
$layananValid = [];
foreach ($layanan as $item) {
    if (isset($servicePrices[$item])) {
        $hargaPaket += $servicePrices[$item];
        $layananValid[] = $item;
    }
}

if ($hargaPaket === 0) {
    header("Location: edit_pesanan.php?id=" . $id . "&error=Layanan+tidak+valid");
    exit;
}

$jumlahTagihan = $hargaPaket * $hari * $peserta;
$layananString = implode(",", $layananValid);

$stmt = $conn->prepare("UPDATE pesanan SET nama_pemesan = ?, no_hp = ?, tanggal_pesan = ?, hari = ?, jumlah_peserta = ?, layanan = ?, harga_paket = ?, jumlah_tagihan = ? WHERE id = ?");

if ($stmt === false) {
    die("Query error: " . $conn->error);
}

$stmt->bind_param("sssiisiii", $nama, $noHp, $tanggal, $hari, $peserta, $layananString, $hargaPaket, $jumlahTagihan, $id);
$stmt->execute();
$stmt->close();
$conn->close();

header("Location: modifikasi_pesanan.php?status=update");
exit;
