<?php
include 'koneksi.php';
$data = mysqli_query($koneksi, "SELECT * FROM destinasi ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Wisata Alam Palopo</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Wisata Alam Palopo</h1>
<a href="tambah.php">➕ Tambah Destinasi</a>

<div class="grid">
<?php while($d = mysqli_fetch_array($data)) { ?>
  <div class="card">
    <img src="<?= $d['gambar']; ?>" width="100%">
    <h3><?= $d['nama']; ?></h3>
    <p><b>Kategori:</b> <?= $d['kategori']; ?></p>
    <p><?= $d['deskripsi']; ?></p>
    <p><b>Aktivitas:</b> <?= $d['aktivitas']; ?></p>

    <a href="edit.php?id=<?= $d['id']; ?>">✏️ Edit</a> |
    <a href="hapus.php?id=<?= $d['id']; ?>" onclick="return confirm('Hapus data?')">🗑️ Hapus</a>
  </div>
<?php } ?>
</div>

</body>
</html>
