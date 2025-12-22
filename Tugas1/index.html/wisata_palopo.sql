-- ===== schema.sql =====

-- 1. Buat database
CREATE DATABASE IF NOT EXISTS wisata_palopo;
USE wisata_palopo;

-- 2. Tabel paket_wisata
CREATE TABLE IF NOT EXISTS paket_wisata (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_paket VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    deskripsi TEXT NOT NULL,
    aktivitas TEXT,
    gambar VARCHAR(255),
    video_promo VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert data 3 destinasi
INSERT INTO paket_wisata (nama_paket, kategori, deskripsi, aktivitas, gambar, video_promo)
VALUES
('Air Terjun Latuppa', 'Air Terjun', 'Air Terjun Latuppa adalah destinasi wisata alam favorit di Palopo, cocok untuk trekking ringan dan rekreasi keluarga.', 'Trekking ringan, rekreasi keluarga', 'https://images.unsplash.com/photo-1501785888041-af3ef285b470', 'https://www.youtube.com/watch?v=VIDEO_LATUPPA'),
('Pantai Labombo', 'Pantai', 'Pantai Labombo menawarkan pemandangan laut indah dan suasana santai untuk keluarga.', 'Berenang, piknik, sunset', 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e', 'https://www.youtube.com/watch?v=VIDEO_LABOMBO'),
('Bukit Kambo', 'Bukit', 'Bukit Kambo menyajikan panorama kota Palopo dan pegunungan yang menawan.', 'Pendakian ringan, foto landscape', 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e', 'https://www.youtube.com/watch?v=VIDEO_KAMBO');

-- 3. Tabel pemesanan
CREATE TABLE IF NOT EXISTS pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    paket_id INT NOT NULL,
    nama_pemesan VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    tanggal_pesan DATE NOT NULL,
    hari INT NOT NULL,
    jumlah_peserta INT NOT NULL,
    layanan VARCHAR(255),
    harga_paket DECIMAL(15,2),
    jumlah_tagihan DECIMAL(15,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (paket_id) REFERENCES paket_wisata(id)
);

-- Contoh insert dummy pemesanan
INSERT INTO pesanan (paket_id, nama_pemesan, no_hp, tanggal_pesan, hari, jumlah_peserta, layanan, harga_paket, jumlah_tagihan)
VALUES
(1, 'Alma', '08123456789', '2025-12-23', 2, 4, 'Penginapan, Transportasi', 2200000, 17600000),
(2, 'Budi', '08234567890', '2025-12-24', 1, 2, 'Transportasi, Makan', 1700000, 3400000),
(3, 'Citra', '08345678901', '2025-12-25', 3, 3, 'Penginapan, Transportasi, Makan', 2700000, 24300000);
