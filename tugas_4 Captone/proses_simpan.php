<?php
require_once "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: pemesanan.php");
    exit;
}

$servicePrices = [
    "Penginapan" => 1000000,
    "Transportasi" => 1200000,
    "Service / Makan" => 500000
];

$nama = isset($_POST['nama_pemesan']) ? trim($_POST['nama_pemesan']) : '';
$noHp = isset($_POST['no_hp']) ? trim($_POST['no_hp']) : '';
$tanggal = isset($_POST['tanggal_pesan']) ? $_POST['tanggal_pesan'] : '';
$hari = isset($_POST['hari']) ? (int) $_POST['hari'] : 0;
$peserta = isset($_POST['jumlah_peserta']) ? (int) $_POST['jumlah_peserta'] : 0;
$layanan = isset($_POST['layanan']) ? $_POST['layanan'] : [];

if ($nama === '' || $noHp === '' || $tanggal === '' || $hari <= 0 || $peserta <= 0 || empty($layanan)) {
    header("Location: pemesanan.php?error=Lengkapi+semua+data");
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
    header("Location: pemesanan.php?error=Layanan+tidak+valid");
    exit;
}

$jumlahTagihan = $hargaPaket * $hari * $peserta;
$layananString = implode(",", $layananValid);

$stmt = $conn->prepare("INSERT INTO pesanan (nama_pemesan, no_hp, tanggal_pesan, hari, jumlah_peserta, layanan, harga_paket, jumlah_tagihan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

if ($stmt === false) {
    die("Query error: " . $conn->error);
}

$stmt->bind_param("sssiisii", $nama, $noHp, $tanggal, $hari, $peserta, $layananString, $hargaPaket, $jumlahTagihan);
$stmt->execute();
$stmt->close();
$conn->close();

header("Location: modifikasi_pesanan.php?status=sukses");
exit;
