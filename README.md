<p align="center">
<a href="#" target="_blank">
<img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
</a>
</p>

<h1 align="center">💄 Toko Kosmetik - CRUD Laravel 12</h1>

<p align="center">
A simple CRUD application for managing cosmetic products using Laravel 12
</p>

---

## 📌 About Project

Project ini adalah aplikasi berbasis Laravel untuk mengelola data produk pada toko kosmetik.
Fitur utama mencakup operasi CRUD (Create, Read, Update, Delete).

---

## 🚀 Features

* 📄 Menampilkan data produk (Read)
* ➕ Menambahkan produk (Create)
* ✏️ Mengedit produk (Update)
* 🗑️ Menghapus produk (Delete)

---

## 🛠️ Tech Stack

* Laravel 12
* PHP
* MySQL / MariaDB
* Blade Template

---

## 📂 Project Structure

```bash
app/
 └── Models/
      └── Produk.php

app/
 └── Http/
      └── Controllers/
           └── ProdukController.php

resources/
 └── views/
      └── produk/
           ├── index.blade.php
           ├── create.blade.php
           ├── edit.blade.php
           └── show.blade.php

routes/
 └── web.php
```

---

## ⚙️ Installation

### 1. Clone repository

```bash
git clone https://github.com/username/toko-kosmetik.git
```

### 2. Masuk ke folder project

```bash
cd toko-kosmetik
```

### 3. Install dependency

```bash
composer install
```

### 4. Copy file environment

```bash
cp .env.example .env
```

### 5. Generate application key

```bash
php artisan key:generate
```

### 6. Setup database (.env)

```env
DB_DATABASE=toko_kosmetik
DB_USERNAME=root
DB_PASSWORD=
```

### 7. Run migration

```bash
php artisan migrate
```

---

## ▶️ Running Application

```bash
php artisan serve
```

Buka di browser:

```
http://127.0.0.1:8000/produk
```

---

## 🗄️ Database Structure

Table: `produks`

| Field       | Type      |
| ----------- | --------- |
| id          | bigint    |
| nama_produk | varchar   |
| kategori    | varchar   |
| harga       | int       |
| stok        | int       |
| created_at  | timestamp |
| updated_at  | timestamp |

---

## 📸 Screenshot (Optional)

Tambahkan screenshot tampilan aplikasi di sini

---

## 📌 Notes

* Menggunakan **1 Model & 1 Controller**
* Cocok untuk pembelajaran dasar Laravel CRUD

---

## 👨‍💻 Author

Nama: (Isi Nama Kamu)
Project: Tugas / Pembelajaran Laravel

---

## 📜 License

Project ini menggunakan lisensi MIT (bebas digunakan untuk belajar)
