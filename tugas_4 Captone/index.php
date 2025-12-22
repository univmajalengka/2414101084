<?php
// Data paket wisata disimpan di variabel agar mudah dimodifikasi
$packages = [
    [
        "name" => "Eksplor Air Terjun Matano",
        "slug" => "air-terjun",
        "image" => "assets/air_terjun.jpg",
        "description" => "Nikmati petualangan alam dengan trekking ringan menuju air terjun jernih dan spot foto estetis.",
        "youtube" => "https://youtu.be/nlbHI2R2Kno?si=kZFNOJQXNFQSb6i-"
    ],
    [
        "name" => "Sunrise Bukit Kambo",
        "slug" => "bukit-kambo",
        "image" => "assets/bukit_kambo.jpg",
        "description" => "Pendakian singkat untuk melihat matahari terbit, cocok untuk konten kreator dan keluarga.",
        "youtube" => "https://youtu.be/ZvqY-unmviw?si=-k_uF_7mkI_mBH49"
    ],
    [
        "name" => "Pantai Labombo Chill",
        "slug" => "pantai-labombo",
        "image" => "assets/pantai_labombo.jpg",
        "description" => "Santai di pantai berpasir putih, lengkap dengan aktivitas banana boat dan kuliner UMKM lokal.",
        "youtube" => "https://youtu.be/Nun0GTepJRw?si=eFfPTKpAy3gJ8UsR"
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Capstone Wisata UMKM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        emeraldAccent: '#0ea66c',
                        deepGreen: '#064e3b'
                    }
                }
            },
            darkMode: 'class'
        };
    </script>
</head>
<body class="bg-emerald-50 text-slate-900 transition-colors duration-300 dark:bg-slate-950 dark:text-slate-100">
    <header class="sticky top-0 z-40 bg-white/90 backdrop-blur shadow dark:bg-slate-900/80">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="h-10 w-10 rounded-xl bg-emeraldAccent/20 text-emerald-700 flex items-center justify-center font-bold">WU</div>
                <div>
                    <p class="font-semibold text-deepGreen dark:text-emerald-300">Wisata UMKM</p>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Capstone Pengelolaan Paket</p>
                </div>
            </div>
            <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
                <a href="#home" class="hover:text-emeraldAccent">Home</a>
                <a href="#paket" class="hover:text-emeraldAccent">Paket Wisata</a>
                <a href="pemesanan.php" class="hover:text-emeraldAccent">Pesan Paket</a>
                <a href="modifikasi_pesanan.php" class="hover:text-emeraldAccent">Daftar Pesanan</a>
            </nav>
            <div class="flex items-center gap-3">
                <button id="themeToggle" class="text-sm px-3 py-1 rounded-full border border-emeraldAccent text-emeraldAccent hover:bg-emeraldAccent hover:text-white transition">
                    Dark
                </button>
                <a href="pemesanan.php" class="hidden sm:inline-flex px-4 py-2 rounded-xl bg-emeraldAccent text-white font-semibold shadow hover:bg-emerald-600 transition">
                    Pesan Sekarang
                </a>
            </div>
        </div>
    </header>

    <main id="home" class="max-w-6xl mx-auto px-4 py-10">
        <section class="grid md:grid-cols-2 gap-8 items-center">
            <div class="space-y-4">
                <p class="text-sm uppercase tracking-[0.3em] text-emerald-600 font-semibold">Aplikasi UMKM</p>
                <h1 class="text-4xl md:text-5xl font-bold leading-tight text-deepGreen dark:text-emerald-200">Kelola & Pesan Paket Wisata Andalan</h1>
                <p class="text-slate-600 dark:text-slate-300">Platform sederhana untuk promosi paket wisata UMKM. Semua pesanan tercatat rapi, layanan transparan, dan perhitungan biaya otomatis.</p>
                <div class="flex flex-wrap gap-3">
                    <a href="pemesanan.php" class="px-5 py-3 rounded-xl bg-emeraldAccent text-white font-semibold shadow-lg shadow-emeraldAccent/30 hover:-translate-y-0.5 transition">Mulai Pesan</a>
                    <a href="#paket" class="px-5 py-3 rounded-xl border border-emeraldAccent text-emeraldAccent font-semibold hover:bg-emeraldAccent hover:text-white transition">Lihat Paket</a>
                </div>
                <div class="flex items-center gap-3 text-sm text-slate-600 dark:text-slate-300">
                    <span class="inline-flex h-3 w-3 rounded-full bg-emeraldAccent"></span>
                    <span>Realtime kalkulasi biaya & CRUD pesanan</span>
                </div>
            </div>
            <div class="relative">
                <div class="absolute -inset-6 bg-gradient-to-br from-emeraldAccent/20 via-white to-transparent rounded-3xl blur-2xl"></div>
                <div class="relative rounded-3xl overflow-hidden shadow-2xl border border-emeraldAccent/20">
                    <img src="assets/bukit_kambo.jpg" alt="Hero Wisata" class="w-full h-full object-cover">
                </div>
            </div>
        </section>

        <section id="paket" class="mt-14 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-emeraldAccent font-semibold">Paket Unggulan</p>
                    <h2 class="text-2xl font-bold text-deepGreen dark:text-emerald-200">Pilih Paket Favoritmu</h2>
                </div>
                <a href="modifikasi_pesanan.php" class="text-emeraldAccent font-semibold hover:underline">Lihat Pesanan</a>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                <?php foreach ($packages as $package): ?>
                <div class="group bg-white dark:bg-slate-900 rounded-2xl shadow-lg hover:shadow-emeraldAccent/30 border border-emeraldAccent/10 overflow-hidden transition">
                    <div class="h-44 overflow-hidden">
                        <img src="<?php echo htmlspecialchars($package['image']); ?>" alt="<?php echo htmlspecialchars($package['name']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <div class="p-5 space-y-3">
                        <div class="flex items-center justify-between">
                            <h3 class="font-semibold text-lg text-deepGreen dark:text-emerald-200"><?php echo htmlspecialchars($package['name']); ?></h3>
                            <span class="text-xs px-2 py-1 rounded-full bg-emeraldAccent/15 text-emeraldAccent">UMKM</span>
                        </div>
                        <p class="text-sm text-slate-600 dark:text-slate-300"><?php echo htmlspecialchars($package['description']); ?></p>
                        <div class="flex gap-3 pt-2">
                            <a href="<?php echo htmlspecialchars($package['youtube']); ?>" target="_blank" class="px-3 py-2 text-sm rounded-xl border border-emeraldAccent text-emeraldAccent hover:bg-emeraldAccent hover:text-white transition">Video Promo</a>
                            <a href="pemesanan.php?paket=<?php echo urlencode($package['slug']); ?>" class="px-3 py-2 text-sm rounded-xl bg-emeraldAccent text-white font-semibold hover:bg-emerald-600 transition">Pesan Sekarang</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <footer class="mt-16 border-t border-emeraldAccent/10 bg-white dark:bg-slate-900">
        <div class="max-w-6xl mx-auto px-4 py-6 flex flex-col md:flex-row items-center justify-between gap-3 text-sm text-slate-600 dark:text-slate-400">
            <p>© <?php echo date('Y'); ?> Wisata UMKM. Semua hak dilindungi.</p>
            <div class="flex gap-4">
                <a href="pemesanan.php" class="hover:text-emeraldAccent">Pesan Paket</a>
                <a href="modifikasi_pesanan.php" class="hover:text-emeraldAccent">Kelola Pesanan</a>
            </div>
        </div>
    </footer>

    <script>
        const toggleButton = document.getElementById('themeToggle');
        const root = document.documentElement;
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
    </script>
</body>
</html>
