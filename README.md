# E-Voting Pemilihan Ketua Organisasi

Aplikasi web E-Voting lengkap untuk pemilihan ketua organisasi dengan fitur login token, login RFID, panel admin, dan quick count hasil.

## 🚀 Fitur Utama

### Untuk Pemilih
- **Login Token**: Masuk menggunakan token unik (contoh: `EV001A`)
- **Login RFID**: Tap kartu RFID (keyboard-wedge USB reader support)
- **Bilik Suara Digital**: Pilih kandidat dengan foto, visi, misi
- **Konfirmasi Suara**: Dialog konfirmasi sebelum suara dikirim
- **Auto Logout**: Keluar otomatis setelah memilih

### Untuk Admin
- **Dashboard**: Statistik real-time (total pemilih, sudah/belum memilih, partisipasi)
- **CRUD Kandidat**: Tambah/edit/hapus + upload foto
- **CRUD Pemilih**: Kelola data siswa + status memilih
- **Generate Token**: Otomatis (acak) atau manual
- **Kelola RFID**: Hubungkan UID kartu ke data pemilih
- **Pengaturan**: Buka/tutup pemilihan, reset semua data
- **Hasil Quick Count**: Grafik Chart.js (bar & pie), pemenang, persentase

### Keamanan
- ✅ PDO Prepared Statements (prevent SQL Injection)
- ✅ `password_hash()` & `password_verify()` untuk admin
- ✅ Database Transaction + `FOR UPDATE` + `UNIQUE` constraint (prevent double voting)
- ✅ Session protection pada semua halaman
- ✅ RFID UID tidak ditampilkan di halaman publik/hasil
- ✅ Hasil hanya tampil setelah pemilihan ditutup

## 📋 Persyaratan Sistem

- PHP 7.4+ dengan ekstensi PDO MySQL
- MySQL 5.7+ / MariaDB 10.2+
- Web Server (Apache/Nginx) - XAMPP/WAMP/Laragon direkomendasikan
- Browser modern dengan JavaScript enabled

## 🛠️ Instalasi

### 1. Clone/Extract ke htdocs
```bash
# Letakkan folder project di:
C:\xampp\htdocs\E-voting\
```

### 2. Buat Database
```sql
-- Buka phpMyAdmin (http://localhost/phpmyadmin)
-- Import file: evoting_db.sql
-- Atau jalankan query SQL di file evoting_db.sql
```

### 3. Konfigurasi Database
Edit `koneksi.php` jika perlu:
```php
$host = 'localhost';
$dbname = 'evoting_db';
$username = 'root';      // default XAMPP
$password = '';          // default XAMPP kosong
```

### 4. Permission Folder Upload (Linux/Mac)
```bash
chmod 755 uploads/kandidat
```

### 5. Akses Aplikasi
- **Pemilih**: http://localhost/E-voting/login_pemilih.php
- **Admin**: http://localhost/E-voting/login_admin.php

## 🔐 Akun Default

### Admin
- **Username**: `admin`
- **Password**: `admin123`

### Data Dummy (Untuk Testing)
| Nama | Kelas | Token | RFID UID |
|------|-------|-------|----------|
| Andi Wijaya | X IPA 1 | EV001A | A1B2C3D4 |
| Rina Marlina | X IPA 2 | EV002B | B2C3D4E5 |
| Doni Kurniawan | X IPS 1 | EV003C | C3D4E5F6 |

### Kandidat Dummy
1. Ahmad Rizki Pratama (XII IPA 1)
2. Siti Nurhaliza (XII IPA 2)
3. Budi Santoso (XII IPS 1)

## 📁 Struktur Folder

```
E-voting/
├── index.php                 # Redirect ke login pemilih
├── koneksi.php               # Koneksi database PDO
├── login_admin.php           # Login admin
├── login_pemilih.php         # Login pemilih (tab Token & RFID)
├── login_rfid.php            # Endpoint AJAX login RFID
├── logout.php                # Logout & destroy session
├── evoting_db.sql            # File SQL database
├── .htaccess                 # Security rules
├── admin/
│   ├── header.php            # Template header admin
│   ├── footer.php            # Template footer admin
│   ├── dashboard.php         # Statistik & overview
│   ├── kandidat.php          # CRUD kandidat + upload foto
│   ├── pemilih.php           # CRUD pemilih + reset status
│   ├── buat_token.php        # Generate token otomatis/manual
│   ├── daftar_rfid.php       # Kelola RFID UID
│   ├── pengaturan.php        # Buka/tutup pemilihan, reset all
│   └── hasil.php             # Quick Count + Chart.js
├── pemilih/
│   ├── kandidat.php          # Bilik suara digital
│   └── simpan_suara.php      # Proses simpan suara (transaction)
├── assets/
│   ├── css/style.css         # Custom CSS (Bootstrap 5 based)
│   ├── js/main.js            # Utility JavaScript
│   └── img/                  # Gambar statis
└── uploads/
    └── kandidat/             # Foto kandidat (auto-created)
```

## 🗄️ Struktur Database

### Tabel `admins`
| Field | Type | Key |
|-------|------|-----|
| id | INT | PK, AI |
| username | VARCHAR(50) | UNIQUE |
| password | VARCHAR(255) | |

### Tabel `candidates`
| Field | Type | Key |
|-------|------|-----|
| id | INT | PK, AI |
| nomor_urut | INT | UNIQUE |
| nama | VARCHAR(100) | |
| kelas | VARCHAR(30) | |
| foto | VARCHAR(255) | NULL |
| visi | TEXT | NULL |
| misi | TEXT | NULL |

### Tabel `voters`
| Field | Type | Key |
|-------|------|-----|
| id | INT | PK, AI |
| nama | VARCHAR(100) | |
| kelas | VARCHAR(30) | |
| token | VARCHAR(50) | UNIQUE |
| rfid_uid | VARCHAR(100) | UNIQUE, NULL |
| status_memilih | TINYINT | DEFAULT 0 |

### Tabel `votes`
| Field | Type | Key |
|-------|------|-----|
| id | INT | PK, AI |
| voter_id | INT | UNIQUE, FK |
| candidate_id | INT | FK |
| created_at | DATETIME | DEFAULT NOW |

### Tabel `settings`
| Field | Type | Key |
|-------|------|-----|
| id | INT | PK, AI |
| status_pemilihan | ENUM('dibuka','ditutup') | DEFAULT 'dibuka' |

## 🎯 Alur Kerja

### Setup Awal (Admin)
1. Login admin → Dashboard
2. **Kandidat** → Tambah minimal 3 kandidat + foto
3. **Pemilih** → Tambah data siswa (atau import via CSV manual)
4. **Buat Token** → Generate token otomatis untuk semua pemilih
5. **Daftar RFID** (opsional) → Scan/hubungkan kartu RFID ke pemilih
6. **Pengaturan** → Pastikan status "Dibuka"

### Pemilihan (Pemilih)
1. Buka `login_pemilih.php`
2. Pilih tab **Token** → masukkan token → Masuk
   - ATAU tab **RFID** → tap kartu RFID → Masuk
3. Di bilik suara → pilih 1 kandidat → klik "Konfirmasi & Kirim Suara"
4. Dialog konfirmasi → "Ya, Kirim Suara"
5. Otomatis logout & redirect ke login

### Hasil (Admin)
1. Setelah pemilihan selesai → **Pengaturan** → "Tutup Pemilihan"
2. Buka **Hasil** → Quick Count dengan grafik & pemenang

## 🔧 Troubleshooting

### RFID Reader tidak terdeteksi
- Pastikan RFID reader mode **keyboard-wedge** (HID)
- Test buka Notepad → tap kartu → harus muncul UID + Enter
- Input RFID di form sudah `autofocus` dan auto-submit on Enter

### Error "Database connection failed"
- Cek MySQL service running (XAMPP Control Panel)
- Cek kredensial di `koneksi.php`
- Cek database `evoting_db` sudah dibuat

### Foto kandidat tidak tampil
- Cek folder `uploads/kandidat/` writable
- Cek ekstensi file: JPG, PNG, GIF
- Cek path di database: hanya nama file (contoh: `kandidat_123.jpg`)

### Double voting masih bisa
- Pastikan tabel `votes` punya `UNIQUE KEY` pada `voter_id`
- Pastikan `simpan_suara.php` menggunakan transaction + `FOR UPDATE`

## 📝 Lisensi

Project ini dibuat untuk keperluan edukasi/pemilihan internal organisasi. Bebas dimodifikasi dan digunakan.

## 🤝 Kontribusi

Pull request dan issue welcome untuk perbaikan bug atau fitur baru.

---

**Dibuat dengan** ❤️ **menggunakan PHP Native, MySQL, Bootstrap 5, Chart.js**