<?php
if (isset($_POST['tambah'])) {
  include 'db.php';

  $nama = $_POST['nama'];
  $deskripsi = $_POST['deskripsi'];
  $gambar = $_FILES['gambar']['name'] ?? '';
  $tempGambar = $_FILES['gambar']['tmp_name'] ?? '';
  $errorUpload = $_FILES['gambar']['error'] ?? UPLOAD_ERR_NO_FILE;

  $target_dir = realpath(__DIR__ . '/gambar');
  if ($target_dir === false) {
    $target_dir = __DIR__ . '/gambar';
    if (!is_dir($target_dir)) {
      mkdir($target_dir, 0775, true);
    }
  }

  $target_file = rtrim($target_dir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . basename($gambar);
  if (!is_writable($target_dir)) {
    echo "Folder tidak upload tidak diizinkan: $target_dir";
    exit;
  }

  if ($errorUpload === UPLOAD_ERR_OK && move_uploaded_file($tempGambar, $target_file)) {
    $sql = "INSERT INTO produk (nama, deskripsi, gambar) VALUES ('$nama', '$deskripsi', '$gambar')";

    if ($conn->query($sql) === TRUE) {
      echo "<script>alert('Data berhasil disimpan.'); window.location.href='dashboard.php';</script>";
    } else {
      echo "Error: " . $sql . "<br>" . $conn->error;
    }
  } else {
    echo "Error uploading file: " . $errorUpload;
  }

  $conn->close();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Admin - Toserba Surya</title>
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
      Kelola Produk Toserba Surya
    </p>
  </header>

  <nav class="sticky top-0 z-50 bg-white shadow-md">
    <div
      class="mx-auto flex max-w-5xl items-center justify-between px-6 py-4">
      <div class="flex items-center gap-3 text-suryaGreen">
        <span class="text-xl font-bold">Admin Panel</span>
        <span
          class="rounded-full bg-suryaGreen/10 px-3 py-1 text-xs font-semibold text-suryaGreen">Produk</span>
      </div>
      <div class="flex items-center gap-5">
        <a
          href="index.php"
          class="font-semibold text-suryaGreen transition-colors hover:text-suryaRed">Lihat Landing Page</a>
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
          <h2 class="text-2xl font-bold text-suryaRed">Form Produk</h2>
          <p class="text-sm text-gray-500">
            Tambah atau perbarui data produk.
          </p>
        </div>
        <div
          id="formAlert"
          class="hidden rounded-full bg-green-50 px-4 py-2 text-sm font-semibold text-suryaGreen">
          Produk berhasil disimpan.
        </div>
      </div>
      <form
        method="post"
        action=""
        id="productForm"
        class="mt-6 grid gap-5 md:grid-cols-2 lg:grid-cols-3"
        enctype="multipart/form-data">
        <div class="col-span-full md:col-span-1">
          <label class="block text-sm font-semibold text-suryaGreen">Nama Produk</label>
          <input
            type="text"
            name="nama"
            placeholder="Contoh: Sembako"
            class="mt-1 w-full rounded-lg border border-gray-200 px-4 py-2 text-gray-700 focus:border-suryaGreen focus:outline-none focus:ring-2 focus:ring-suryaGreen/30" />
        </div>
        <div class="col-span-full md:col-span-2 lg:col-span-3">
          <label class="block text-sm font-semibold text-suryaGreen">Deskripsi Produk</label>
          <textarea
            name="deskripsi"
            rows="3"
            placeholder="Contoh: Paket kebutuhan pokok rumah tangga."
            class="mt-1 w-full rounded-lg border border-gray-200 px-4 py-2 text-gray-700 focus:border-suryaGreen focus:outline-none focus:ring-2 focus:ring-suryaGreen/30"></textarea>
        </div>
        <div>
          <label class="block text-sm font-semibold text-suryaGreen">Harga</label>
          <input
            type="number"
            name="harga"
            placeholder="Contoh: 50000"
            class="mt-1 w-full rounded-lg border border-gray-200 px-4 py-2 text-gray-700 focus:border-suryaGreen focus:outline-none focus:ring-2 focus:ring-suryaGreen/30" />
        </div>
        <div class="col-span-full md:col-span-2 lg:col-span-3">
          <label class="block text-sm font-semibold text-suryaGreen">Upload Gambar</label>
          <input
            type="file"
            name="gambar"
            accept="image/*"
            class="mt-1 w-full rounded-lg border border-gray-200 px-4 py-2 text-gray-700 file:mr-4 file:rounded-lg file:border-0 file:bg-suryaGreen file:px-4 file:py-2 file:font-semibold file:text-white hover:file:bg-green-700 focus:border-suryaGreen focus:outline-none focus:ring-2 focus:ring-suryaGreen/30" />
          <p class="mt-2 text-xs text-gray-500">
            Format gambar yang diterima: JPG, PNG, atau WEBP (maksimal 2 MB).
          </p>
        </div>
        <div class="col-span-full flex flex-wrap items-center gap-3">
          <button
            type="submit"
            name="tambah"
            class="rounded-lg bg-suryaGreen px-6 py-2 font-semibold text-white shadow-lg transition-colors hover:bg-green-700">
            Simpan Produk
          </button>
          <a
            href="dashboard.php"
            class="rounded-lg border border-suryaGreen px-5 py-2 font-semibold text-suryaGreen transition-colors hover:bg-suryaGreen/10">
            Batal
          </a>
          <span id="formStatus" class="text-sm text-gray-500"></span>
        </div>
      </form>
    </section>
  </main>
</body>

</html>