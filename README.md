# SIRA-Enam - Sistem Manajemen Antrian Terpadu
**Versi 1.0 | Untuk Puskesmas / Faskes Tingkat 1**

---

## Instalasi Cepat (5 Menit)

### 1. Siapkan Web Server
Gunakan XAMPP, Laragon, atau web hosting PHP.

### 2. Copy File
Extract ZIP ke folder web server:
- XAMPP  : `C:/xampp/htdocs/simantri/`
- Laragon: `C:/laragon/www/simantri/`

### 3. Buat & Import Database
1. Buka **phpMyAdmin** → buat database `simantri_db`
2. Klik tab **Import** → pilih file `install.sql` → klik **Go**

### 4. Edit Konfigurasi
Buka file `config.php` dan sesuaikan:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // username MySQL Anda
define('DB_PASS', '');            // password MySQL Anda
define('DB_NAME', 'simantri_db');
define('FASKES_NAME', 'Nama Puskesmas Anda');
define('FASKES_ALAMAT', 'Alamat Puskesmas Anda');
define('FASKES_TELP', 'No. Telepon');
```

### 5. Akses Aplikasi
| Halaman | URL |
|---------|-----|
| Pendaftaran Pasien | http://localhost/simantri/ |
| Panel Admin | http://localhost/simantri/admin/ |
| Display TV | http://localhost/simantri/display.php |

---

## Akun Default

| Username | Password | Role |
|----------|----------|------|
| `admin` | `password` | Super Admin |
| `petugas1` | `password` | Petugas |

> ⚠️ **Segera ganti password** setelah instalasi pertama!

---

## Fitur Utama
- ✅ Form pendaftaran pasien (BPJS & Umum)
- ✅ Nomor antrian otomatis per poli per hari
- ✅ Cetak tiket antrian (print-ready)
- ✅ Layar Display TV (fullscreen, auto-refresh 15 detik)
- ✅ Panel admin lengkap dengan sorting semua kolom
- ✅ Filter antrian: tanggal, poli, status, jenis kunjungan
- ✅ Tombol panggil, selesai, batal antrian
- ✅ Laporan harian dengan cetak ke printer/PDF
- ✅ Live update daftar antrian via AJAX
- ✅ Responsif untuk mobile & desktop

---

## Struktur File
```
simantri/
├── config.php           ← Konfigurasi (edit ini dulu)
├── index.php            ← Halaman pendaftaran pasien
├── proses_daftar.php    ← Proses form pendaftaran
├── tiket.php            ← Cetak tiket antrian
├── display.php          ← Layar TV antrian
├── install.sql          ← Script database
├── README.md            ← Panduan ini
├── assets/
│   └── style.css        ← CSS custom
├── admin/
│   ├── index.php        ← Dashboard admin + tabel antrian
│   ├── login.php        ← Halaman login
│   ├── logout.php       ← Logout
│   ← panggil.php       ← Aksi panggil pasien
│   ├── selesai.php      ← Aksi selesai/batal
│   └── laporan.php      ← Laporan harian + cetak
└── api/
    └── antrian.php      ← Endpoint JSON (AJAX)
```

---

## Cara Penggunaan

### Alur Pasien
1. Pasien mengisi form di halaman **Pendaftaran** (`index.php`)
2. Pilih poli, isi data, klik **Ambil Nomor Antrian**
3. Halaman **Tiket** tampil otomatis → bisa dicetak

### Alur Petugas
1. Login ke **Panel Admin** (`admin/login.php`)
2. Lihat daftar antrian hari ini
3. Klik **🔊 (panggil)** untuk memanggil pasien
4. Klik **✓ (selesai)** setelah pasien dilayani
5. Klik **Cetak Laporan** untuk laporan harian

### Display TV
- Tampilkan `display.php` di monitor/TV menghadap ruang tunggu
- Layar auto-refresh setiap 15 detik
- Menampilkan nomor yang sedang dipanggil + daftar menunggu

---

## Kustomisasi

### Tambah / Edit Poli
Buka phpMyAdmin → tabel `poli` → tambah/edit data poli

### Ubah Nama Faskes
Edit `config.php`:
```php
define('FASKES_NAME', 'Puskesmas Anda');
define('FASKES_ALAMAT', 'Alamat Lengkap');
```

### Ganti Password Admin
Gunakan PHP password_hash atau via phpMyAdmin dengan hash baru:
```php
echo password_hash('passwordbaru', PASSWORD_DEFAULT);
```

---

## Persyaratan Sistem
- PHP 7.4 atau lebih baru
- MySQL 5.7+ / MariaDB 10.3+
- Web server Apache/Nginx
- Browser modern (Chrome, Firefox, Edge)

---

*SIRA-Enam v1.0 — Dibuat untuk Puskesmas Indonesia*
