<?php
$selectedPackage = isset($_GET['paket']) ? $_GET['paket'] : '';
$packageNames = [
    "air-terjun" => "Eksplor Air Terjun Matano",
    "bukit-kambo" => "Sunrise Bukit Kambo",
    "pantai-labombo" => "Pantai Labombo Chill"
];
$displayPackage = $selectedPackage && isset($packageNames[$selectedPackage]) ? $packageNames[$selectedPackage] : "Pilih layanan sesuai kebutuhan Anda";
$errorMessage = isset($_GET['error']) ? $_GET['error'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pemesanan Paket Wisata</title>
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
                    <p class="text-sm text-slate-500 dark:text-slate-400">Form Pemesanan</p>
                </div>
            </a>
            <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
                <a href="index.php" class="hover:text-emeraldAccent">Home</a>
                <a href="pemesanan.php" class="text-emeraldAccent font-semibold">Pesan Paket</a>
                <a href="modifikasi_pesanan.php" class="hover:text-emeraldAccent">Daftar Pesanan</a>
            </nav>
            <button id="themeToggle" class="text-sm px-3 py-1 rounded-full border border-emeraldAccent text-emeraldAccent hover:bg-emeraldAccent hover:text-white transition">
                Dark
            </button>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 py-10">
        <div class="grid md:grid-cols-2 gap-6 items-start">
            <div class="space-y-3">
                <p class="text-sm text-emeraldAccent font-semibold">Paket dipilih</p>
                <h1 class="text-3xl font-bold text-deepGreen dark:text-emerald-200"><?php echo htmlspecialchars($displayPackage); ?></h1>
                <p class="text-slate-600 dark:text-slate-300">Isi data dengan benar untuk memudahkan tim UMKM memproses perjalanan Anda. Harga paket dihitung otomatis dari layanan yang dipilih.</p>
                <div class="p-4 rounded-2xl bg-white/70 border border-emeraldAccent/10 shadow dark:bg-slate-900">
                    <p class="text-sm text-slate-600 dark:text-slate-300">Referensi harga layanan:</p>
                    <ul class="mt-2 space-y-1 text-sm">
                        <li class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-emeraldAccent"></span>Penginapan - Rp 1.000.000</li>
                        <li class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-emeraldAccent"></span>Transportasi - Rp 1.200.000</li>
                        <li class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-emeraldAccent"></span>Service / Makan - Rp 500.000</li>
                    </ul>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-3xl shadow-xl border border-emeraldAccent/10 p-6">
                <form id="orderForm" action="proses_simpan.php" method="POST" class="space-y-4">
                    <div class="flex flex-col gap-2">
                        <label class="text-sm font-medium text-slate-700 dark:text-slate-200">Nama Pemesan</label>
                        <input type="text" name="nama_pemesan" class="w-full rounded-xl border border-emeraldAccent/30 focus:border-emeraldAccent focus:ring-2 focus:ring-emeraldAccent/20 px-4 py-3 bg-white/80 dark:bg-slate-800" placeholder="Nama lengkap">
                    </div>
                    <div class="flex flex-col gap-2">
                        <label class="text-sm font-medium text-slate-700 dark:text-slate-200">Nomor HP / Telepon</label>
                        <input type="text" name="no_hp" class="w-full rounded-xl border border-emeraldAccent/30 focus:border-emeraldAccent focus:ring-2 focus:ring-emeraldAccent/20 px-4 py-3 bg-white/80 dark:bg-slate-800" placeholder="08xxx">
                    </div>
                    <div class="flex flex-col gap-2">
                        <label class="text-sm font-medium text-slate-700 dark:text-slate-200">Tanggal Pesan</label>
                        <input type="date" name="tanggal_pesan" class="w-full rounded-xl border border-emeraldAccent/30 focus:border-emeraldAccent focus:ring-2 focus:ring-emeraldAccent/20 px-4 py-3 bg-white/80 dark:bg-slate-800">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-medium text-slate-700 dark:text-slate-200">Waktu Perjalanan (Hari)</label>
                            <input type="number" name="hari" min="1" class="w-full rounded-xl border border-emeraldAccent/30 focus:border-emeraldAccent focus:ring-2 focus:ring-emeraldAccent/20 px-4 py-3 bg-white/80 dark:bg-slate-800" placeholder="Misal 2">
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-medium text-slate-700 dark:text-slate-200">Jumlah Peserta</label>
                            <input type="number" name="jumlah_peserta" min="1" class="w-full rounded-xl border border-emeraldAccent/30 focus:border-emeraldAccent focus:ring-2 focus:ring-emeraldAccent/20 px-4 py-3 bg-white/80 dark:bg-slate-800" placeholder="Misal 5">
                        </div>
                    </div>
                    <div class="flex flex-col gap-2">
                        <label class="text-sm font-medium text-slate-700 dark:text-slate-200">Pelayanan</label>
                        <div class="grid sm:grid-cols-3 gap-2">
                            <label class="flex items-center gap-2 rounded-xl border border-emeraldAccent/30 px-3 py-2 bg-white/70 dark:bg-slate-800">
                                <input type="checkbox" name="layanan[]" value="Penginapan" data-price="1000000" class="w-4 h-4 text-emeraldAccent focus:ring-emeraldAccent">
                                <span class="text-sm">Penginapan</span>
                            </label>
                            <label class="flex items-center gap-2 rounded-xl border border-emeraldAccent/30 px-3 py-2 bg-white/70 dark:bg-slate-800">
                                <input type="checkbox" name="layanan[]" value="Transportasi" data-price="1200000" class="w-4 h-4 text-emeraldAccent focus:ring-emeraldAccent">
                                <span class="text-sm">Transportasi</span>
                            </label>
                            <label class="flex items-center gap-2 rounded-xl border border-emeraldAccent/30 px-3 py-2 bg-white/70 dark:bg-slate-800">
                                <input type="checkbox" name="layanan[]" value="Service / Makan" data-price="500000" class="w-4 h-4 text-emeraldAccent focus:ring-emeraldAccent">
                                <span class="text-sm">Service / Makan</span>
                            </label>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-medium text-slate-700 dark:text-slate-200">Harga Paket Perjalanan</label>
                            <input type="text" name="harga_paket" id="hargaPaket" readonly class="w-full rounded-xl border border-emeraldAccent/30 bg-emeraldAccent/10 dark:bg-slate-800 px-4 py-3 font-semibold text-deepGreen dark:text-emerald-200">
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-medium text-slate-700 dark:text-slate-200">Jumlah Tagihan</label>
                            <input type="text" name="jumlah_tagihan" id="jumlahTagihan" readonly class="w-full rounded-xl border border-emeraldAccent/30 bg-emeraldAccent/10 dark:bg-slate-800 px-4 py-3 font-semibold text-deepGreen dark:text-emerald-200">
                        </div>
                    </div>
                    <div id="errorBox" class="<?php echo $errorMessage ? '' : 'hidden'; ?> bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                        <?php echo htmlspecialchars($errorMessage); ?>
                    </div>
                    <button type="submit" class="w-full py-3 rounded-xl bg-emeraldAccent text-white font-semibold shadow-lg shadow-emeraldAccent/30 hover:-translate-y-0.5 transition">Simpan & Pesan</button>
                </form>
            </div>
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
        const form = document.getElementById('orderForm');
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
                errorBox.classList.add('animate-pulse');
                setTimeout(() => errorBox.classList.remove('animate-pulse'), 600);
            }
        });
    </script>
</body>
</html>
