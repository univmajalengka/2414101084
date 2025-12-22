<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM destinasi WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>

<h2>Edit Destinasi</h2>

<form method="post">
  <input name="nama" value="<?= $d['nama']; ?>"><br>
  <input name="kategori" value="<?= $d['kategori']; ?>"><br>
  <textarea name="deskripsi"><?= $d['deskripsi']; ?></textarea><br>
  <input name="aktivitas" value="<?= $d['aktivitas']; ?>"><br>
  <input name="gambar" value="<?= $d['gambar']; ?>"><br>
  <button name="update">Update</button>
</form>

<?php
if(isset($_POST['update'])){
  mysqli_query($koneksi, "UPDATE destinasi SET
    nama='$_POST[nama]',
    kategori='$_POST[kategori]',
    deskripsi='$_POST[deskripsi]',
    aktivitas='$_POST[aktivitas]',
    gambar='$_POST[gambar]'
    WHERE id='$id'
  ");
  header("location:index.php");
}
?>
