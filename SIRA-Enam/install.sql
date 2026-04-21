-- ============================================
-- SIMANTRI - Sistem Manajemen Antrian Terpadu
-- ============================================
CREATE DATABASE IF NOT EXISTS simantri_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE simantri_db;

CREATE TABLE IF NOT EXISTS poli (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(5) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  dokter VARCHAR(100) DEFAULT '-',
  jadwal VARCHAR(200) DEFAULT '-',
  aktif TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS antrian (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nomor_antrian VARCHAR(10) NOT NULL,
  nama_pasien VARCHAR(100) NOT NULL,
  tanggal_lahir DATE NULL,
  jenis_kelamin ENUM('L','P') DEFAULT 'L',
  no_bpjs VARCHAR(20) DEFAULT NULL,
  no_rm VARCHAR(20) DEFAULT NULL,
  no_hp VARCHAR(20) DEFAULT NULL,
  alamat TEXT DEFAULT NULL,
  poli_kode VARCHAR(5) NOT NULL,
  poli_nama VARCHAR(100) NOT NULL,
  keluhan TEXT DEFAULT NULL,
  jenis_kunjungan ENUM('BPJS','Umum') DEFAULT 'Umum',
  status ENUM('menunggu','dipanggil','dilayani','selesai','batal') DEFAULT 'menunggu',
  panggil_ke INT DEFAULT 0,
  waktu_panggil DATETIME DEFAULT NULL,
  waktu_selesai DATETIME DEFAULT NULL,
  petugas VARCHAR(100) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS admin_users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  nama_lengkap VARCHAR(100) NOT NULL,
  role ENUM('superadmin','admin','petugas') DEFAULT 'petugas',
  aktif TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO poli (kode, nama, dokter, jadwal) VALUES
('U','Poli Umum','dr. Budiman, Sp.U','Senin-Jumat 08:00-14:00'),
('G','Poli Gigi','drg. Sari Dewi','Senin-Kamis 09:00-13:00'),
('K','Poli KIA/KB','dr. Rina Hasanah','Selasa-Sabtu 08:00-12:00'),
('L','Poli Lansia','dr. Santoso','Senin-Rabu 10:00-14:00'),
('F','Farmasi','-','Senin-Jumat 08:00-15:00');

-- Password default untuk kedua akun: password
INSERT INTO admin_users (username, password, nama_lengkap, role) VALUES
('admin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Administrator','superadmin'),
('petugas1','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Petugas Loket 1','petugas');
