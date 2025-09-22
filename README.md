# SungLaundry - Laundry Management System  

## 📌 Deskripsi  
SungLaundry adalah aplikasi web untuk mengelola sistem laundry berbasis **PHP & MySQL**.  
Aplikasi ini memiliki fitur login, manajemen pelanggan, outlet, paket, transaksi, hingga laporan.  

Struktur project terdiri dari beberapa folder utama:  
- `app/` → berisi file inti seperti `auth.php` dan `init.php` untuk konfigurasi & autentikasi.  
- `assets/` → menyimpan gambar (`logo_laundry.jpeg`) dan folder video.  
- `docs/` → dokumentasi tambahan, termasuk `manual_test.md`.  
- `public/` → halaman utama aplikasi (`index.php`, `login.php`, `transaksi.php`, dll).  
- `sql/` → file database (`create_db.sql`) untuk setup awal.  
- `seed.php` → script untuk inisialisasi data awal (seed).  

## ✨ Fitur Utama  
- 🔑 Login & Logout user (auth.php, login.php, logout.php)  
- 👤 Manajemen Member (member.php)  
- 🏬 Manajemen Outlet (outlet.php)  
- 📦 Manajemen Paket (paket.php)  
- 📊 Transaksi & Status order (transaksi.php)  
- 📑 Laporan transaksi (laporan.php)  
- 👥 Manajemen User (user.php)  

## 🛠️ Teknologi yang Digunakan  
- **Backend**: PHP (prosedural dengan struktur modular)  
- **Database**: MySQL (`create_db.sql`)  
- **Frontend**: HTML, CSS, Bootstrap (via file publik)  
- **Web Server**: XAMPP / Apache  

## 🚀 Cara Menjalankan Project  
1. Install **XAMPP** (Apache & MySQL).  
2. Clone/copy folder `SungLaundry` ke:  
3. Jalankan **Apache** & **MySQL** di XAMPP Control Panel.  
4. Buka phpMyAdmin → buat database baru → import file:  
5. Akses aplikasi di browser:  


## 📖 Alur Penggunaan  
1. Login dengan akun yang tersedia.  
2. Tambahkan member, outlet, dan paket layanan.  
3. Input transaksi laundry.  
4. Update status transaksi hingga selesai.  
5. Lihat laporan transaksi di menu laporan.  

## 📂 Struktur Folder  
SungLaundry/
├── app/ # File inti (auth, init)
├── assets/ # Gambar & video
├── docs/ # Dokumentasi manual
├── public/ # File PHP utama (index, transaksi, laporan, dll)
├── sql/ # File database SQL
├── seed.php # Seeder data awal
└── README.md # Dokumentasi


## 📜 Lisensi  
Project ini dibuat untuk tujuan pembelajaran dan referensi.  
Boleh dimodifikasi dan digunakan bebas untuk keperluan belajar.  
   