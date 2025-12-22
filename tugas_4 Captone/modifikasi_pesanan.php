<?php
require_once "koneksi.php";

function formatRupiah($value)
{
    return "Rp " . number_format($value, 0, ',', '.');
}

$status = isset($_GET['status']) ? $_GET['status'] : '';

$stmt = $conn->prepare("SELECT id, nama_pemesan, no_hp, tanggal_pesan, hari, jumlah_peserta, layanan, harga_paket, jumlah_tagihan FROM pesanan ORDER BY created_at DESC");
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifikasi Pesanan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        emeraldAccent: '#0ea66c',
                        deepGreen: '#064e3b'
                    }
                }
            }
        };
    </script>
</head>
<body class="bg-emerald-50 text-slate-900 transition-colors duration-300 dark:bg-slate-950 dark:text-slate-100">
    <header class="sticky top-0 z-40 bg-white/90 backdrop-blur shadow dark:bg-slate-900/80">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="index.php" class="flex items-center gap-2">
                <div class="h-10 w-10 rounded-xl bg-emeraldAccent/20 text-emerald-700 flex items-center justify-center font-bold">WU</div>
                <div>
                    <p class="font-semibold text-deepGreen dark:text-emerald-300">Wisata UMKM</p>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Modifikasi Pesanan</p>
                </div>
            </a>
            <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
                <a href="index.php" class="hover:text-emeraldAccent">Home</a>
                <a href="pemesanan.php" class="hover:text-emeraldAccent">Pesan Paket</a>
                <a href="modifikasi_pesanan.php" class="text-emeraldAccent font-semibold">Daftar Pesanan</a>
            </nav>
            <div class="flex items-center gap-3">
                <a href="pemesanan.php" class="px-4 py-2 rounded-xl bg-emeraldAccent text-white font-semibold shadow hover:bg-emerald-600 transition">Tambah Pesanan</a>
                <button id="themeToggle" class="text-sm px-3 py-1 rounded-full border border-emeraldAccent text-emeraldAccent hover:bg-emeraldAccent hover:text-white transition">Dark</button>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-10 space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-emeraldAccent font-semibold">Data Pesanan</p>
                <h1 class="text-3xl font-bold text-deepGreen dark:text-emerald-200">Modifikasi & Monitoring</h1>
            </div>
            <a href="schema.sql" class="text-sm text-slate-500 hover:text-emeraldAccent">Lihat schema.sql</a>
        </div>

        <?php if ($status === 'sukses'): ?>
            <div class="rounded-xl border border-emeraldAccent/30 bg-emeraldAccent/10 text-emerald-800 dark:text-emerald-200 px-4 py-3">Berhasil menyimpan data pesanan.</div>
        <?php elseif ($status === 'update'): ?>
            <div class="rounded-xl border border-emeraldAccent/30 bg-emeraldAccent/10 text-emerald-800 dark:text-emerald-200 px-4 py-3">Berhasil memperbarui pesanan.</div>
        <?php elseif ($status === 'hapus'): ?>
            <div class="rounded-xl border border-red-300 bg-red-50 text-red-800 px-4 py-3">Pesanan berhasil dihapus.</div>
        <?php endif; ?>

        <div class="overflow-x-auto bg-white dark:bg-slate-900 rounded-3xl shadow-xl border border-emeraldAccent/10">
            <table class="min-w-full divide-y divide-emeraldAccent/10">
                <thead class="bg-emeraldAccent/10 text-left text-xs font-semibold text-deepGreen dark:text-emerald-200">
                    <tr>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">No HP</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Hari</th>
                        <th class="px-4 py-3">Peserta</th>
                        <th class="px-4 py-3">Layanan</th>
                        <th class="px-4 py-3">Harga Paket</th>
                        <th class="px-4 py-3">Jumlah Tagihan</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-emeraldAccent/10 text-sm">
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                        <tr class="hover:bg-emeraldAccent/5 transition">
                            <td class="px-4 py-3 font-medium"><?php echo htmlspecialchars($row['nama_pemesan']); ?></td>
                            <td class="px-4 py-3"><?php echo htmlspecialchars($row['no_hp']); ?></td>
                            <td class="px-4 py-3"><?php echo htmlspecialchars($row['tanggal_pesan']); ?></td>
                            <td class="px-4 py-3 text-center"><?php echo htmlspecialchars($row['hari']); ?></td>
                            <td class="px-4 py-3 text-center"><?php echo htmlspecialchars($row['jumlah_peserta']); ?></td>
                            <td class="px-4 py-3"><?php echo htmlspecialchars(str_replace(",", ", ", $row['layanan'])); ?></td>
                            <td class="px-4 py-3 font-semibold text-deepGreen dark:text-emerald-200"><?php echo formatRupiah($row['harga_paket']); ?></td>
                            <td class="px-4 py-3 font-semibold text-deepGreen dark:text-emerald-200"><?php echo formatRupiah($row['jumlah_tagihan']); ?></td>
                            <td class="px-4 py-3 text-center space-x-2">
                                <a href="edit_pesanan.php?id=<?php echo $row['id']; ?>" class="px-3 py-1 rounded-lg bg-emeraldAccent text-white text-xs font-semibold hover:bg-emerald-600 transition">Edit</a>
                                <a href="hapus_pesanan.php?id=<?php echo $row['id']; ?>" onclick="return confirmDelete();" class="px-3 py-1 rounded-lg bg-red-500 text-white text-xs font-semibold hover:bg-red-600 transition">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="px-4 py-6 text-center text-slate-500">Belum ada data pesanan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <script>
        const root = document.documentElement;
        const toggleButton = document.getElementById('themeToggle');
        const savedTheme = localStorage.getItem('theme-mode');
        if (savedTheme === 'dark') {
            root.classList.add('dark');
        }
        toggleButton.addEventListener('click', () => {
            root.classList.toggle('dark');
            const mode = root.classList.contains('dark') ? 'dark' : 'light';
            toggleButton.textContent = mode === 'dark' ? 'Light' : 'Dark';
            localStorage.setItem('theme-mode', mode);
        });
        toggleButton.textContent = root.classList.contains('dark') ? 'Light' : 'Dark';

        function confirmDelete() {
            return confirm("Yakin ingin menghapus pesanan ini?");
        }
    </script>
<?php
$stmt->close();
$conn->close();
?>
</body>
</html>
