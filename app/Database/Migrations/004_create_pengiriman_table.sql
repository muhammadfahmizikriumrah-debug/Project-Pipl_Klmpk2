-- Migration: Create Pengiriman Table
-- Table: pengiriman

CREATE TABLE IF NOT EXISTS pengiriman (
    id_pengiriman INT AUTO_INCREMENT PRIMARY KEY,
    id_pengirim INT NOT NULL,
    id_kurir INT NULL,
    kode_penerimaan VARCHAR(50) UNIQUE NOT NULL,
    nama_penerima VARCHAR(255) NOT NULL,
    alamat_penerima TEXT NOT NULL,
    no_hp_penerima VARCHAR(20) NOT NULL,
    tanggal_kirim DATE NOT NULL,
    rute VARCHAR(255) NOT NULL,
    status ENUM('pending', 'diproses', 'dikirim', 'sampai', 'selesai') DEFAULT 'pending',
    total_biaya DOUBLE NOT NULL,
    konfirmasi_penerima TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (id_pengirim) REFERENCES users(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_kurir) REFERENCES kurir(id_kurir) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
