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
      Kelola Produk Toserba Surya secara singkat dan jelas.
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
        class="flex flex-col gap-3 border-b pb-6 md:flex-row md:items-center md:justify-between">
        <div>
          <h2 class="text-2xl font-bold text-suryaRed">Daftar Produk</h2>
          <p class="text-sm text-gray-500">Ringkasan data produk terbaru.</p>
        </div>
        <a
          href="tambah.php"
          class="rounded-full bg-suryaGreen px-4 py-2 text-sm font-semibold text-white shadow-lg transition-colors hover:bg-green-700">Tambah Produk</a>
      </div>
      <div class="mt-6 overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr
              class="text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
              <th class="px-4 py-3">Produk</th>
              <th class="px-4 py-3">Deskripsi Produk</th>
              <th class="px-4 py-3">Harga</th>

              <th class="px-4 py-3">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 bg-white text-sm">
            <?php
            include 'db.php';

            $sql = "SELECT * FROM produk ORDER BY created_at DESC";
            $result = $conn->query($sql);
            ?>
            <?php if ($result && $result->num_rows > 0): ?>
              <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                  <td class="px-4 py-4">
                    <div class="flex items-center gap-3">
                      <img
                        src="gambar/<?= htmlspecialchars($row['gambar']) ?>"
                        alt="<?= htmlspecialchars($row['nama']) ?>"
                        class="h-12 w-12 rounded-xl object-cover ring-2 ring-white shadow" />
                      <div>
                        <p class="font-semibold text-suryaGreen"><?= htmlspecialchars($row['nama']) ?></p>
                        <p class="text-xs text-gray-500">
                          <?= htmlspecialchars($row['deskripsi']) ?>
                        </p>
                      </div>
                    </div>
                  </td>
                  <td class="px-4 py-4 text-gray-600"><?= htmlspecialchars($row['deskripsi']) ?></td>
                  <td class="px-4 py-4 font-semibold text-suryaRed">Rp<?= htmlspecialchars($row['harga']) ?></td>
                  <td class="px-4 py-4">
                    <div class="flex flex-wrap gap-2">
                      <a
                        href="edit.php?id=<?= urlencode($row['id']) ?>"
                        class="rounded-lg bg-suryaGreen/10 px-4 py-1 text-sm font-semibold text-suryaGreen transition hover:bg-suryaGreen/20">Edit</a>
                      <a href="hapus.php?id=<?= urlencode($row['id']) ?>"
                        class=" rounded-lg bg-suryaRed/10 px-4 py-1 text-sm font-semibold text-suryaRed transition hover:bg-suryaRed/20">
                        Hapus
                      </a>
                    </div>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <p class="col-span-full text-center text-gray-500">Belum ada data!</p>
            <?php endif; ?>
            <?php $conn->close(); ?>
          </tbody>
        </table>
      </div>
      <p class="mt-6 text-xs text-gray-500">
        Catatan: Data pada tabel bersifat statis untuk contoh tampilan.
        Sesuaikan dengan data aktual Anda.
      </p>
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