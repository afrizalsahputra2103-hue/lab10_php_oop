# Lab10Web - PHP OOP dan Framework Modular

- **Nama:** Afrisal Sahputra
- **NIM:** 312510398
- **Mata Kuliah:** Pemrograman Web (Praktikum 10)

## 1. Deskripsi Project
Aplikasi web berbasis **PHP Object-Oriented Programming (OOP)** dengan arsitektur **Framework Modular**. Seluruh bahasa dipisahkan sesuai tanggung jawabnya:
- **PHP Class Library (`class/`):** `Form.php` dan `Database.php` (Prepared Statement MySQLi).
- **HTML Template (`template/`):** `header.php`, `sidebar.php`, dan `footer.php`.
- **CSS (`assets/css/style.css`):** Styling terpisah dari HTML dan PHP.
- **SQL (`database.sql`):** Skema database `latihan_oop` beserta tabel `users`, `artikel`, dan `kategori`.
- **Apache Rewrite (`.htaccess`) & Router (`index.php`, `router_cli.php`):** Front controller dengan whitelist routing.

## 2. Kebutuhan Perangkat
- PHP >= 8.0 (dengan ekstensi `mysqli`)
- MySQL / MariaDB (XAMPP / Laragon)
- Visual Studio Code + Terminal

## 3. Instalasi & Menjalankan di VS Code
1. Import file `database.sql` ke MySQL / phpMyAdmin untuk membuat database `latihan_oop`.
2. Sesuaikan koneksi pada `config.php` jika password root MySQL berbeda.
3. Buka folder `lab10_php_oop` di **Visual Studio Code**.
4. Buka terminal VS Code (`Ctrl + ~`), lalu jalankan perintah:
   ```bash
   php -S localhost:8000 router_cli.php
   ```
5. Buka browser dan akses `http://localhost:8000/artikel/index`.
   *(Jika menggunakan XAMPP `htdocs/lab10_php_oop`, akses `http://localhost/lab10_php_oop/artikel/index`)*.

## 4. Daftar Route
- `/artikel/index` -> Menampilkan daftar artikel
- `/artikel/tambah` -> Form tambah artikel dinamis
- `/artikel/ubah?id=1` -> Form ubah artikel
- `/kategori/index` -> Menampilkan daftar kategori
- `/kategori/tambah` -> Form tambah kategori
- `/kategori/ubah?id=1` -> Form ubah kategori
- `/admin/rahasia` -> Mengembalikan halaman **404 Not Found**
