<?php
require_once "koneksi.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header("Location: modifikasi_pesanan.php");
    exit;
}

$stmt = $conn->prepare("SELECT id, nama_pemesan, no_hp, tanggal_pesan, hari, jumlah_peserta, layanan, harga_paket, jumlah_tagihan FROM pesanan WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

if (!$data) {
    header("Location: modifikasi_pesanan.php");
    exit;
}

$layananTerpilih = array_map('trim', explode(",", $data['layanan']));
$servicePrices = [
    "Penginapan" => 1000000,
    "Transportasi" => 1200000,
    "Service / Makan" => 500000
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pesanan</title>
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
        <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="index.php" class="flex items-center gap-2">
                <div class="h-10 w-10 rounded-xl bg-emeraldAccent/20 text-emerald-700 flex items-center justify-center font-bold">WU</div>
                <div>
                    <p class="font-semibold text-deepGreen dark:text-emerald-300">Wisata UMKM</p>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Edit Pesanan</p>
                </div>
            </a>
            <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
                <a href="index.php" class="hover:text-emeraldAccent">Home</a>
                <a href="pemesanan.php" class="hover:text-emeraldAccent">Pesan Baru</a>
                <a href="modifikasi_pesanan.php" class="text-emeraldAccent font-semibold">Daftar Pesanan</a>
            </nav>
            <button id="themeToggle" class="text-sm px-3 py-1 rounded-full border border-emeraldAccent text-emeraldAccent hover:bg-emeraldAccent hover:text-white transition">Dark</button>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 py-10">
        <div class="bg-white dark:bg-slate-900 rounded-3xl shadow-xl border border-emeraldAccent/10 p-6 space-y-4">
            <div>
                <p class="text-sm text-emeraldAccent font-semibold">Edit data</p>
                <h1 class="text-3xl font-bold text-deepGreen dark:text-emerald-200">Perbarui Pesanan</h1>
            </div>
            <form id="editForm" action="proses_update.php" method="POST" class="space-y-4">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($data['id']); ?>">
                <div class="flex flex-col gap-2">
                    <label class="text-sm font-medium text-slate-700 dark:text-slate-200">Nama Pemesan</label>
                    <input type="text" name="nama_pemesan" value="<?php echo htmlspecialchars($data['nama_pemesan']); ?>" class="w-full rounded-xl border border-emeraldAccent/30 focus:border-emeraldAccent focus:ring-2 focus:ring-emeraldAccent/20 px-4 py-3 bg-white/80 dark:bg-slate-800">
                </div>
                <div class="flex flex-col gap-2">
                    <label class="text-sm font-medium text-slate-700 dark:text-slate-200">Nomor HP / Telepon</label>
                    <input type="text" name="no_hp" value="<?php echo htmlspecialchars($data['no_hp']); ?>" class="w-full rounded-xl border border-emeraldAccent/30 focus:border-emeraldAccent focus:ring-2 focus:ring-emeraldAccent/20 px-4 py-3 bg-white/80 dark:bg-slate-800">
                </div>
                <div class="flex flex-col gap-2">
                    <label class="text-sm font-medium text-slate-700 dark:text-slate-200">Tanggal Pesan</label>
                    <input type="date" name="tanggal_pesan" value="<?php echo htmlspecialchars($data['tanggal_pesan']); ?>" class="w-full rounded-xl border border-emeraldAccent/30 focus:border-emeraldAccent focus:ring-2 focus:ring-emeraldAccent/20 px-4 py-3 bg-white/80 dark:bg-slate-800">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex flex-col gap-2">
                        <label class="text-sm font-medium text-slate-700 dark:text-slate-200">Waktu Perjalanan (Hari)</label>
                        <input type="number" name="hari" min="1" value="<?php echo htmlspecialchars($data['hari']); ?>" class="w-full rounded-xl border border-emeraldAccent/30 focus:border-emeraldAccent focus:ring-2 focus:ring-emeraldAccent/20 px-4 py-3 bg-white/80 dark:bg-slate-800">
                    </div>
                    <div class="flex flex-col gap-2">
                        <label class="text-sm font-medium text-slate-700 dark:text-slate-200">Jumlah Peserta</label>
                        <input type="number" name="jumlah_peserta" min="1" value="<?php echo htmlspecialchars($data['jumlah_peserta']); ?>" class="w-full rounded-xl border border-emeraldAccent/30 focus:border-emeraldAccent focus:ring-2 focus:ring-emeraldAccent/20 px-4 py-3 bg-white/80 dark:bg-slate-800">
                    </div>
                </div>
                <div class="flex flex-col gap-2">
                    <label class="text-sm font-medium text-slate-700 dark:text-slate-200">Pelayanan</label>
                    <div class="grid sm:grid-cols-3 gap-2">
                        <?php foreach ($servicePrices as $name => $price): ?>
                        <label class="flex items-center gap-2 rounded-xl border border-emeraldAccent/30 px-3 py-2 bg-white/70 dark:bg-slate-800">
                            <input type="checkbox" name="layanan[]" value="<?php echo $name; ?>" data-price="<?php echo $price; ?>" class="w-4 h-4 text-emeraldAccent focus:ring-emeraldAccent" <?php echo in_array($name, $layananTerpilih) ? 'checked' : ''; ?>>
                            <span class="text-sm"><?php echo $name; ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex flex-col gap-2">
                        <label class="text-sm font-medium text-slate-700 dark:text-slate-200">Harga Paket Perjalanan</label>
                        <input type="text" id="hargaPaket" name="harga_paket" readonly value="<?php echo "Rp " . number_format($data['harga_paket'], 0, ',', '.'); ?>" class="w-full rounded-xl border border-emeraldAccent/30 bg-emeraldAccent/10 dark:bg-slate-800 px-4 py-3 font-semibold text-deepGreen dark:text-emerald-200">
                    </div>
                    <div class="flex flex-col gap-2">
                        <label class="text-sm font-medium text-slate-700 dark:text-slate-200">Jumlah Tagihan</label>
                        <input type="text" id="jumlahTagihan" name="jumlah_tagihan" readonly value="<?php echo "Rp " . number_format($data['jumlah_tagihan'], 0, ',', '.'); ?>" class="w-full rounded-xl border border-emeraldAccent/30 bg-emeraldAccent/10 dark:bg-slate-800 px-4 py-3 font-semibold text-deepGreen dark:text-emerald-200">
                    </div>
                </div>
                <div id="errorBox" class="hidden bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm"></div>
                <div class="flex gap-3">
                    <a href="modifikasi_pesanan.php" class="flex-1 py-3 rounded-xl border border-emeraldAccent text-emeraldAccent font-semibold text-center hover:bg-emeraldAccent hover:text-white transition">Batal</a>
                    <button type="submit" class="flex-1 py-3 rounded-xl bg-emeraldAccent text-white font-semibold shadow-lg shadow-emeraldAccent/30 hover:-translate-y-0.5 transition">Update</button>
                </div>
            </form>
        </div>
    </main>

    <script>
        const root = document.documentElement;
        const themeToggle = document.getElementById('themeToggle');
        const savedTheme = localStorage.getItem('theme-mode');
        if (savedTheme === 'dark') {
            root.classList.add('dark');
        }
        themeToggle.addEventListener('click', () => {
            root.classList.toggle('dark');
            const mode = root.classList.contains('dark') ? 'dark' : 'light';
            themeToggle.textContent = mode === 'dark' ? 'Light' : 'Dark';
            localStorage.setItem('theme-mode', mode);
        });
        themeToggle.textContent = root.classList.contains('dark') ? 'Light' : 'Dark';

        const checkboxes = document.querySelectorAll('input[type="checkbox"][name="layanan[]"]');
        const hariInput = document.querySelector('input[name="hari"]');
        const pesertaInput = document.querySelector('input[name="jumlah_peserta"]');
        const hargaPaketInput = document.getElementById('hargaPaket');
        const jumlahTagihanInput = document.getElementById('jumlahTagihan');
        const form = document.getElementById('editForm');
        const errorBox = document.getElementById('errorBox');

        function formatRupiah(value) {
            return "Rp " + value.toLocaleString('id-ID');
        }

        function hitungTotal() {
            let hargaPaket = 0;
            checkboxes.forEach(cb => {
                if (cb.checked) {
                    hargaPaket += Number(cb.dataset.price);
                }
            });
            const hari = Number(hariInput.value) || 0;
            const peserta = Number(pesertaInput.value) || 0;
            const total = hargaPaket * hari * peserta;
            hargaPaketInput.value = hargaPaket ? formatRupiah(hargaPaket) : "";
            jumlahTagihanInput.value = total ? formatRupiah(total) : "";
        }

        checkboxes.forEach(cb => cb.addEventListener('change', hitungTotal));
        hariInput.addEventListener('input', hitungTotal);
        pesertaInput.addEventListener('input', hitungTotal);
        hitungTotal();

        form.addEventListener('submit', (e) => {
            const data = new FormData(form);
            const errors = [];
            if (!data.get('nama_pemesan')) errors.push("Nama pemesan wajib diisi.");
            if (!data.get('no_hp')) errors.push("Nomor HP/Telepon wajib diisi.");
            if (!data.get('tanggal_pesan')) errors.push("Tanggal pesan wajib diisi.");
            if (!data.get('hari')) errors.push("Waktu perjalanan (hari) wajib diisi.");
            if (!data.get('jumlah_peserta')) errors.push("Jumlah peserta wajib diisi.");
            if (!data.getAll('layanan[]').length) errors.push("Pilih minimal satu layanan.");

            if (errors.length) {
                e.preventDefault();
                errorBox.innerHTML = errors.map(msg => `<div>• ${msg}</div>`).join("");
                errorBox.classList.remove('hidden');
            }
        });
    </script>
<?php $conn->close(); ?>
</body>
</html>
