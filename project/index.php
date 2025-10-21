<?php
include 'db.php';

$products = [];

$query = "SELECT id, nama, deskripsi, harga, gambar FROM produk ORDER BY id DESC";
$result = $conn->query($query);

if ($result) {
  while ($row = $result->fetch_assoc()) {
    $products[] = $row;
  }
  $result->free();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Toserba Surya - Jatiwangi</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['"Segoe UI"', 'Tahoma', 'Geneva', 'Verdana', 'sans-serif'],
          },
          colors: {
            suryaGreen: '#2e7d32',
            suryaRed: '#d32f2f',
          },
        },
      },
    };
  </script>
</head>

<body class="bg-gray-100 font-sans text-gray-900">

  <header class="rounded-b-[40px] bg-gradient-to-r from-suryaGreen to-suryaRed py-10 text-center text-white shadow-[0_10px_40px_rgba(0,0,0,0.2)]">
    <img src="https://www.citrabarubusana.com/public/uploads/surya%20toserba.png" alt="logo" class="mx-auto h-16">
    <h1 class="mt-3 text-3xl font-bold">Toserba Surya</h1>
    <p class="mt-1 text-lg font-medium opacity-90">Jatiwangi, Majalengka</p>
  </header>

  <nav class="sticky top-0 z-50 bg-white shadow-md">
    <div class="mx-auto flex max-w-4xl items-center justify-center gap-8 px-6 py-4">
      <a href="#products" class="font-semibold text-suryaGreen transition-colors hover:text-suryaRed">Produk</a>
      <a href="#orders" class="font-semibold text-suryaGreen transition-colors hover:text-suryaRed">Pesanan</a>
      <a href="dashboard.php" class="font-semibold text-suryaGreen transition-colors hover:text-suryaRed">Dashboard Admin</a>
    </div>
  </nav>

  <section id="products" class="mx-auto max-w-5xl px-4 py-12 text-center">
    <div class="flex flex-col items-center">
      <h2 class="text-3xl font-bold text-suryaRed">Produk Kami</h2>
      <div class="mt-3 h-1 w-20 rounded-full bg-suryaGreen"></div>
    </div>
    <div class="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
      <?php if (!empty($products)): ?>
        <?php foreach ($products as $product): ?>
          <?php
          $productName = htmlspecialchars($product['nama'] ?? 'Produk', ENT_QUOTES);
          $productDesc = htmlspecialchars($product['deskripsi'] ?? 'Deskripsi belum tersedia.', ENT_QUOTES);
          $rawImage = $product['gambar'] ?? '';
          $imageSrc = 'https://via.placeholder.com/600x400?text=Produk';
          if (!empty($rawImage)) {
            if (filter_var($rawImage, FILTER_VALIDATE_URL)) {
              $imageSrc = $rawImage;
            } else {
              $imageSrc = 'gambar/' . ltrim($rawImage, '/');
            }
          }
          $price = isset($product['harga']) ? (float)$product['harga'] : 0;
          $priceDisplay = $price > 0 ? 'Rp' . number_format($price, 0, ',', '.') : null;
          ?>
          <div class="product flex flex-col items-center rounded-3xl bg-white p-6 text-center shadow-xl transition-transform duration-300 hover:-translate-y-1"
            data-nama="<?php echo $productName; ?>">
            <img src="<?php echo htmlspecialchars($imageSrc, ENT_QUOTES); ?>" alt="<?php echo $productName; ?>" class="h-48 w-full rounded-2xl object-cover">
            <h3 class="mt-4 text-xl font-semibold text-suryaGreen"><?php echo $productName; ?></h3>
            <p class="mt-2 text-sm text-gray-600"><?php echo $productDesc; ?></p>
            <?php if ($priceDisplay): ?>
              <p class="mt-2 text-base font-semibold text-suryaRed"><?php echo $priceDisplay; ?></p>
            <?php endif; ?>
            <a href="#" class="buy-btn mt-4 inline-block rounded-lg bg-suryaRed px-5 py-2 font-semibold text-white transition-colors hover:bg-[#b71c1c]">Beli Sekarang</a>
            <div class="order-form mt-5 hidden w-full space-y-4 rounded-2xl bg-white p-5 text-left shadow-lg">
              <div>
                <label class="block text-sm font-semibold text-suryaGreen">Nama Barang</label>
                <input type="text" class="namaBarang mt-1 w-full rounded-lg border border-gray-200 px-4 py-2 text-gray-700 focus:border-suryaGreen focus:outline-none focus:ring-2 focus:ring-suryaGreen/30" disabled>
              </div>
              <div>
                <label class="block text-sm font-semibold text-suryaGreen">Nama Pemesan</label>
                <input type="text" class="nama mt-1 w-full rounded-lg border border-gray-200 px-4 py-2 text-gray-700 focus:border-suryaGreen focus:outline-none focus:ring-2 focus:ring-suryaGreen/30">
              </div>
              <div>
                <label class="block text-sm font-semibold text-suryaGreen">Jumlah Pesanan</label>
                <input type="number" class="jumlah mt-1 w-full rounded-lg border border-gray-200 px-4 py-2 text-gray-700 focus:border-suryaGreen focus:outline-none focus:ring-2 focus:ring-suryaGreen/30">
              </div>
              <div>
                <label class="block text-sm font-semibold text-suryaGreen">Alamat Pengiriman</label>
                <input type="text" class="alamat mt-1 w-full rounded-lg border border-gray-200 px-4 py-2 text-gray-700 focus:border-suryaGreen focus:outline-none focus:ring-2 focus:ring-suryaGreen/30">
              </div>
              <button type="button" class="btnOrder w-full rounded-lg bg-suryaGreen py-2 font-semibold text-white transition-colors hover:bg-green-700">Kirim Pesanan</button>
              <div class="thanks hidden rounded-lg bg-green-50 p-3 text-sm font-semibold text-suryaGreen">🎉 Terima kasih telah berbelanja! Pesanan Anda segera diproses.</div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-span-full rounded-3xl bg-white p-10 text-center shadow-lg">
          <p class="text-lg font-semibold text-gray-600">Produk belum tersedia. Silakan kembali lagi nanti.</p>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <footer class="mt-16 rounded-t-[25px] bg-gradient-to-r from-suryaGreen to-suryaRed py-5 text-center text-sm font-medium text-white">
    <p>&copy; 2025 Toserba Surya - Jatiwangi, Majalengka. All Rights Reserved.</p>
  </footer>

  <script>
    document.querySelectorAll('.buy-btn').forEach(btn => {
      btn.addEventListener('click', e => {
        e.preventDefault();
        const product = btn.closest('.product');
        const form = product.querySelector('.order-form');
        const namaBarang = product.dataset.nama;
        form.querySelector('.namaBarang').value = namaBarang;
        form.classList.toggle('hidden');
      });
    });

    document.querySelectorAll('.btnOrder').forEach(btn => {
      btn.addEventListener('click', e => {
        e.preventDefault();
        const form = btn.closest('.order-form');
        const nama = form.querySelector('.nama').value.trim();
        const jumlah = form.querySelector('.jumlah').value.trim();
        const alamat = form.querySelector('.alamat').value.trim();

        if (!nama || !jumlah || !alamat) {
          alert('Harap isi semua data pesanan!');
          return;
        }

        const thanks = form.querySelector('.thanks');
        thanks.classList.remove('hidden');
        setTimeout(() => thanks.classList.add('hidden'), 4000);
        form.querySelectorAll('input').forEach(input => {
          input.value = '';
        });
      });
    });
  </script>

</body>

</html>