<?php
include 'db.php';

function getProductById(mysqli $conn, int $id): ?array
{
  $stmt = $conn->prepare('SELECT id, nama, deskripsi, harga, gambar FROM produk WHERE id = ?');
  if (!$stmt) {
    return null;
  }
  $stmt->bind_param('i', $id);
  $stmt->execute();
  $result = $stmt->get_result();
  $product = $result->fetch_assoc() ?: null;
  $stmt->close();

  return $product;
}

function getProductImage(mysqli $conn, int $id): ?string
{
  $stmt = $conn->prepare('SELECT gambar FROM produk WHERE id = ?');
  if (!$stmt) {
    return null;
  }
  $stmt->bind_param('i', $id);
  $stmt->execute();
  $result = $stmt->get_result();
  $row = $result->fetch_assoc();
  $stmt->close();

  return $row['gambar'] ?? null;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
  echo 'ID produk tidak valid.';
  exit();
}

$row = getProductById($conn, $id);

if (!$row) {
  echo 'Data tidak ditemukan!';
  exit();
}

if (isset($_POST['edit'])) {
  $id = (int)$_POST['id'];
  $nama = trim($_POST['nama'] ?? '');
  $deskripsi = trim($_POST['deskripsi'] ?? '');
  $harga = isset($_POST['harga']) ? (float)$_POST['harga'] : 0;
  $gambarBaru = $_FILES['gambar']['name'] ?? '';
  $target_dir = 'gambar/';

  if (!is_dir($target_dir)) {
    mkdir($target_dir, 0755, true);
  }

  if (!empty($gambarBaru)) {
    $fileExtension = pathinfo($gambarBaru, PATHINFO_EXTENSION);
    $safeName = pathinfo($gambarBaru, PATHINFO_FILENAME);
    $safeName = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $safeName);
    $newFileName = time() . '_' . $safeName . '.' . strtolower($fileExtension);
    $target_file = $target_dir . $newFileName;

    if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file)) {
      $oldImage = getProductImage($conn, $id);
      $stmt = $conn->prepare('UPDATE produk SET nama = ?, deskripsi = ?, harga = ?, gambar = ? WHERE id = ?');
      $stmt->bind_param('ssdsi', $nama, $deskripsi, $harga, $newFileName, $id);
      if ($stmt->execute()) {
        if ($oldImage && $oldImage !== $newFileName && file_exists($target_dir . $oldImage)) {
          unlink($target_dir . $oldImage);
        }
        echo "<script>alert('Produk berhasil diperbarui!');window.location.href='dashboard.php';</script>";
      } else {
        echo 'Error: ' . $stmt->error;
      }
      $stmt->close();
    } else {
      echo 'Gagal upload gambar.';
    }
  } else {
    $stmt = $conn->prepare('UPDATE produk SET nama = ?, deskripsi = ?, harga = ? WHERE id = ?');
    $stmt->bind_param('ssdi', $nama, $deskripsi, $harga, $id);
    if ($stmt->execute()) {
      echo "<script>alert('Produk berhasil diperbarui!');window.location.href='dashboard.php';</script>";
    } else {
      echo 'Error: ' . $stmt->error;
    }
    $stmt->close();
  }
  exit();
}

$currentImage = $row['gambar'] ?? '';
$currentImagePath = $currentImage ? 'gambar/' . $currentImage : 'https://via.placeholder.com/200x200?text=Tidak+ada+gambar';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Produk - Toserba Surya</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['"Segoe UI"', "Tahoma", "Geneva", "Verdana", "sans-serif"],
          },
          colors: {
            suryaGreen: "#2e7d32",
            suryaRed: "#d32f2f",
          },
        },
      },
    };
  </script>
</head>

<body class="bg-gray-100 font-sans text-gray-900">
  <header
    class="rounded-b-[40px] bg-gradient-to-r from-suryaGreen to-suryaRed py-10 text-center text-white shadow-[0_10px_40px_rgba(0,0,0,0.2)]">
    <img
      src="https://www.citrabarubusana.com/public/uploads/surya%20toserba.png"
      alt="logo"
      class="mx-auto h-16" />
    <h1 class="mt-3 text-3xl font-bold">Dashboard Admin</h1>
    <p class="mt-1 text-lg font-medium opacity-90">
      Perbarui Informasi Produk
    </p>
  </header>

  <nav class="sticky top-0 z-50 bg-white shadow-md">
    <div
      class="mx-auto flex max-w-5xl items-center justify-between px-6 py-4">
      <div class="flex items-center gap-3 text-suryaGreen">
        <span class="text-xl font-bold">Admin Panel</span>
        <span
          class="rounded-full bg-suryaRed/10 px-3 py-1 text-xs font-semibold text-suryaRed">Edit Produk</span>
      </div>
      <div class="flex items-center gap-5">
        <a
          href="dashboard.php"
          class="font-semibold text-suryaGreen transition-colors hover:text-suryaRed">Kembali ke Dashboard</a>
        <button
          class="rounded-full bg-suryaGreen px-4 py-2 text-sm font-semibold text-white shadow-lg transition-colors hover:bg-green-700">
          Logout
        </button>
      </div>
    </div>
  </nav>

  <main class="mx-auto max-w-6xl space-y-12 px-4 py-12">
    <section class="rounded-3xl bg-white p-8 shadow-xl">
      <div
        class="flex flex-col gap-4 border-b pb-6 md:flex-row md:items-center md:justify-between">
        <div>
          <h2 class="text-2xl font-bold text-suryaRed">Edit Produk</h2>
          <p class="text-sm text-gray-500">
            Mengedit:
            <span class="font-semibold text-suryaGreen"><?php echo htmlspecialchars($row['nama'], ENT_QUOTES); ?></span>
            · ID #<?php echo htmlspecialchars((string)$row['id'], ENT_QUOTES); ?>
          </p>
        </div>
        <div
          class="rounded-full bg-green-50 px-4 py-2 text-sm font-semibold text-suryaGreen">
          Perubahan belum disimpan.
        </div>
      </div>

      <form
        action="edit.php?id=<?php echo htmlspecialchars((string)$id, ENT_QUOTES); ?>"
        method="post"
        enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars((string)$row['id'], ENT_QUOTES); ?>" />
        <div class="md:col-span-1">
          <label class="block text-sm font-semibold text-suryaGreen">Nama Produk</label>
          <input
            type="text"
            name="nama"
            value="<?php echo htmlspecialchars($row['nama'], ENT_QUOTES); ?>"
            class="mt-1 w-full rounded-lg border border-gray-200 px-4 py-2 text-gray-700 focus:border-suryaGreen focus:outline-none focus:ring-2 focus:ring-suryaGreen/30" />
        </div>
        <div class="md:col-span-2 lg:col-span-3">
          <label class="block text-sm font-semibold text-suryaGreen">Deskripsi Produk</label>
          <textarea
            name="deskripsi"
            rows="3"
            class="mt-1 w-full rounded-lg border border-gray-200 px-4 py-2 text-gray-700 focus:border-suryaGreen focus:outline-none focus:ring-2 focus:ring-suryaGreen/30"><?php echo htmlspecialchars($row['deskripsi'], ENT_QUOTES); ?></textarea>
        </div>
        <div>
          <label class="block text-sm font-semibold text-suryaGreen">Harga</label>
          <input
            type="number"
            name="harga"
            value="<?php echo htmlspecialchars((string)$row['harga'], ENT_QUOTES); ?>"
            class="mt-1 w-full rounded-lg border border-gray-200 px-4 py-2 text-gray-700 focus:border-suryaGreen focus:outline-none focus:ring-2 focus:ring-suryaGreen/30" />
        </div>
        <div class="md:col-span-2 lg:col-span-3">
          <label class="block text-sm font-semibold text-suryaGreen">Upload Gambar</label>
          <input
            type="file"
            name="gambar"
            accept="image/*"
            class="mt-1 w-full rounded-lg border border-gray-200 px-4 py-2 text-gray-700 file:mr-4 file:rounded-lg file:border-0 file:bg-suryaGreen file:px-4 file:py-2 file:font-semibold file:text-white hover:file:bg-green-700 focus:border-suryaGreen focus:outline-none focus:ring-2 focus:ring-suryaGreen/30" />
          <p class="mt-2 text-xs text-gray-500">
            Format gambar yang diterima: JPG, PNG, atau WEBP (maksimal 2 MB).
          </p>
          <?php if (!empty($currentImage)): ?>
            <p class="mt-1 text-xs text-gray-500">Gambar saat ini: <?php echo htmlspecialchars($currentImage, ENT_QUOTES); ?></p>
          <?php endif; ?>
        </div>
        <div class="col-span-full flex flex-wrap items-center gap-3">
          <button
            type="submit"
            name="edit"
            class="rounded-lg bg-suryaGreen px-6 py-2 font-semibold text-white shadow-lg transition-colors hover:bg-green-700">
            Simpan Perubahan
          </button>
          <a
            href="dashboard.php"
            class="rounded-lg border border-suryaGreen px-5 py-2 font-semibold text-suryaGreen transition-colors hover:bg-suryaGreen/10">Batal</a>
          <span class="text-sm text-gray-500">Pastikan semua data sudah sesuai sebelum menyimpan.</span>
        </div>
      </form>
    </section>

    <section class="rounded-3xl bg-white p-8 shadow-xl">
      <h3 class="text-lg font-semibold text-suryaGreen">Pratinjau Produk</h3>
      <div
        class="mt-4 flex flex-col gap-4 rounded-2xl bg-gray-50 p-6 md:flex-row md:items-center md:gap-6">
        <img
          src="<?php echo htmlspecialchars($currentImagePath, ENT_QUOTES); ?>"
          alt="Produk <?php echo htmlspecialchars($row['nama'], ENT_QUOTES); ?>"
          class="h-32 w-32 rounded-2xl object-cover shadow-lg ring-4 ring-white" />
        <div class="space-y-2">
          <h4 class="text-xl font-bold text-suryaGreen"><?php echo htmlspecialchars($row['nama'], ENT_QUOTES); ?></h4>
          <p class="text-sm font-semibold text-gray-500">
            Deskripsi: <?php echo htmlspecialchars($row['deskripsi'], ENT_QUOTES); ?>
          </p>
          <p class="text-lg font-semibold text-suryaRed">
            <?php echo 'Rp' . number_format(isset($row['harga']) ? (float)$row['harga'] : 0, 0, ',', '.'); ?>
          </p>
          <p class="text-sm text-gray-600">Stok tersedia: -</p>
          <p class="text-sm text-gray-700">
            <?php echo htmlspecialchars($row['deskripsi'], ENT_QUOTES); ?>
          </p>
        </div>
      </div>
    </section>
  </main>

  <footer
    class="mt-16 rounded-t-[25px] bg-gradient-to-r from-suryaGreen to-suryaRed py-5 text-center text-sm font-medium text-white">
    <p>
      &copy; 2025 Toserba Surya - Jatiwangi, Majalengka. All Rights Reserved.
    </p>
  </footer>
</body>

</html>
