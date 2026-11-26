# Sistem Informasi Perpustakaan (CRUD PHP Native + PDO + MySQL)

Aplikasi web sederhana berbasis **PHP Native**, **PDO**, dan **MySQL** untuk pengelolaan data buku dan transaksi peminjaman perpustakaan menggunakan lingkungan lokal XAMPP.

## Fitur Utama

* **Manajemen Buku (`buku/`)**:
  * Menampilkan daftar buku dan pencarian berdasarkan judul buku atau penulis.
  * Menambah, mengubah, dan menghapus data buku menggunakan prepared statements.
  * Menangani penolakan penghapusan buku yang masih terkait riwayat peminjaman.
* **Manajemen Peminjaman (`peminjaman/`)**:
  * Mencatat peminjaman baru dan mengurangi stok buku secara otomatis dalam transaksi database (`beginTransaction` / `commit` / `rollBack`).
  * Memproses pengembalian buku, mencatat tanggal kembali, dan menambah kembali stok buku.
  * Menyaring status peminjaman (`Semua`, `Dipinjam`, `Kembali`) serta menghitung hari keterlambatan.
* **Antarmuka & Keamanan Dasar**:
  * Tata letak menggunakan Bootstrap 5 dan `assets/css/style.css`.
  * Escaping output HTML (`htmlspecialchars`) serta pola Post/Redirect/Get (PRG) dengan pesan *flash* berbasis session.

## Struktur Direktori

```text
perpus-php/
├── assets/
│   └── css/
│       └── style.css
├── buku/
│   ├── _form.php
│   ├── edit.php
│   ├── hapus.php
│   ├── index.php
│   └── tambah.php
├── config/
│   └── config.php
├── includes/
│   ├── footer.php
│   ├── functions.php
│   └── header.php
├── peminjaman/
│   ├── hapus.php
│   ├── index.php
│   ├── kembalikan.php
│   └── tambah.php
├── screenshots/
├── index.php
└── README.md