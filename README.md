# DreamConnect - Platform Berbagi Inspirasi

DreamConnect adalah aplikasi web CRUD sederhana yang dibangun dengan PHP Native untuk berbagi postingan dan inspirasi antar pengguna. Aplikasi ini memiliki sistem role user dan admin dengan fitur lengkap untuk mengelola konten dan user.

## Fitur yang Tersedia

### Untuk Semua Pengguna

- **Registrasi & Login** - Sistem autentikasi yang aman
- **Lihat Semua Postingan** - Jelajahi konten dari semua user
- **Pencarian** - Cari postingan berdasarkan judul, konten, atau penulis
- **Detail Postingan** - Lihat lengkap isi postingan
- **Pagination** - Navigasi halaman yang user-friendly (5 data per halaman)

### Untuk User Terdaftar

- **CRUD Postingan Pribadi** - Buat, baca, edit, hapus postingan sendiri
- **Upload Gambar** - Tambahkan gambar ke postingan
- **Dashboard Pribadi** - Statistik dan aktivitas pribadi
- **Kelola Profil** - Edit data akun

### Untuk Admin

- **Kelola Semua User** - Lihat, edit, hapus, dan lihat detail semua user
- **Kelola Semua Postingan** - Modifikasi seluruh konten platform
- **Dashboard Admin** - Statistik sistem lengkap
- **System Monitoring** - Info server dan performa
- **CRUD Postingan** - Bisa buat, edit, hapus postingan milik siapa saja

## Kebutuhan Sistem

- **PHP** 8.0 atau lebih tinggi
- **MySQL** 5.7+ atau **MariaDB** 10.2+
- **Web Server** (Apache/Nginx)
- **Ekstensi PDO MySQL**
- **Akses Write** untuk folder `uploads/`

## Cara Instalasi dan Konfigurasi

### 1. Persiapan Database

**sql**
-- Import file dreamconnect.sql melalui phpMyAdmin atau command line:
mysql -u username -p dreamconnect < dreamconnect.sql atau buat database dreamconnect.sql:
```plaintext
CREATE DATABASE IF NOT EXISTS dreamconnect;
USE dreamconnect;

CREATE TABLE users (
id INT AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(50) UNIQUE NOT NULL,
email VARCHAR(100) UNIQUE NOT NULL,
password VARCHAR(255) NOT NULL,
role ENUM('admin', 'user') DEFAULT 'user',
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE posts (
id INT AUTO_INCREMENT PRIMARY KEY,
title VARCHAR(255) NOT NULL,
content TEXT NOT NULL,
image VARCHAR(255),
user_id INT,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- (password: password) untuk admin
INSERT INTO users (username, email, password, role)
VALUES ('admin', 'admin@dreamconnect.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
```

### 2. Konfigurasi database

File konfigurasi sudah tersedia di config/database.php dan hanya perlu menyesuaikan setting database sesuai environment lokal. Buka file config/database.php dan sesuaikan 4 setting-nya.

### 3. Setup Environment

Buat folder uploads dan set permission:
mkdir uploads
chmod 755 uploads

### 4. Akses Aplikasi
```plaintext
Buka browser: http://localhost/dreamconnect
Login Admin: username : admin, password : password
Login User Demo: username nabilah, password : nabilah (bisa lihat semua user ketika login sebagai admin)
```

## Struktur Folder

```plaintext
dreamconnect/
├── config/
│   ├── database.php              # Konfigurasi database
│   └── app.php                   # Konfigurasi path dan URL base
├── includes/
│   ├── auth.php                  # Helper authentication
│   ├── header.php                # Template header
│   └── footer.php                # Template footer
├── admin/
│   ├── index.php                 # Dashboard admin
│   ├── users.php                 # Kelola user
│   ├── posts.php                 # Kelola semua postingan
│   ├── user_edit.php             # Edit user
│   ├── user_detail.php           # Detail user
│   └── user_delete.php           # Hapus user
├── user/
│   ├── index.php                 # Dashboard user
│   ├── posts.php                 # Kelola postingan pribadi
│   ├── all_posts.php             # Lihat semua postingan
│   ├── post_form.php             # Form buat/edit postingan
│   ├── post_detail.php           # Detail postingan
│   └── post_delete.php           # Hapus postingan
├── auth/
│   ├── login.php                 # Halaman login
│   ├── register.php              # Halaman registrasi
│   └── logout.php                # Proses logout
├── assets/
│   ├── css/
│   │   └── style.css             # Styling utama
│   ├── js/
│   │   └── script.js             # JavaScript functionality
│   └── images/                   # Gambar assets dan screenshoot aplikasi
├── uploads/                      # Folder penyimpanan gambar postingan
├── index.php                     # Halaman utama
├── dreamconnect.sql              # Struktur database
└── README.md                     # Dokumentasi ini
```

## Contoh Environment Config

```plaintext
private $host = "localhost";
private $db_name = "dreamconnect";
private $username = "root";
private $password = "";

Atau lihat di database.php

Contoh konfigurasi untuk environment berbeda:
XAMPP: username = "root", password = ""
Laragon: username = "root", password = ""
```

## Screenshot Aplikasi

![alt text](./assets/images/home1.png)

![alt text](./assets/images/home2.png)

![alt text](./assets/images/home3.png)

![alt text](./assets/images/register.png)

![alt text](./assets/images/login.png)

![alt text](./assets/images/dashboardAdmin1.png)

![alt text](./assets/images/dashboardAdmin2.png)

![alt text](./assets/images/kelolaPostingan.png)

![alt text](./assets/images/tambahPostingan.png)

![alt text](./assets/images/detailPostinganAdmin.png)

![alt text](./assets/images/editPostingan.png)

![alt text](./assets/images/hapusPostingan.png)

![alt text](./assets/images/kelolaUser.png)

![alt text](./assets/images/detailUser.png)

![alt text](./assets/images/editUser.png)

![alt text](./assets/images/hapusUser.png)

![alt text](./assets/images/dashboardUser1.png)

![alt text](./assets/images/dashboardUser2.png)

![alt text](./assets/images/semuaPostingan.png)

![alt text](./assets/images/postinganSaya.png)
