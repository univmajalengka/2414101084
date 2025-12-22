<?php include 'koneksi.php'; ?>

<h2>Tambah Destinasi</h2>

<form method="post">
  <input name="nama" placeholder="Nama destinasi" required><br>
  <input name="kategori" placeholder="Kategori"><br>
  <textarea name="deskripsi" placeholder="Deskripsi"></textarea><br>
  <input name="aktivitas" placeholder="Aktivitas"><br>
  <input name="gambar" placeholder="URL Gambar"><br>
  <button name="simpan">Simpan</button>
</form>

<?php
if(isset($_POST['simpan'])){
  mysqli_query($koneksi, "INSERT INTO destinasi VALUES(
    '',
    '$_POST[nama]',
    '$_POST[kategori]',
    '$_POST[deskripsi]',
    '$_POST[aktivitas]',
    '$_POST[gambar]'
  )");
  header("location:index.php");
}
?>
