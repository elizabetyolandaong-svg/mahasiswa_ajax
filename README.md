# IMPLEMENTASI CRUD RESTFUL API MENGGUNAKAN AJAX

## 1. Pendahuluan

Project ini dibuat sebagai bentuk implementasi CRUD (Create, Read, Update, Delete) menggunakan Laravel RESTful API dan AJAX. Aplikasi digunakan untuk mengelola data mahasiswa, mulai dari menambahkan, menampilkan, mengubah, hingga menghapus data yang tersimpan di database.

Penggunaan AJAX memungkinkan proses pertukaran data antara halaman web dan server tanpa harus melakukan pemuatan ulang halaman secara keseluruhan.

## 2. Tujuan

Tujuan dari pembuatan project ini adalah:
1. Memahami penerapan RESTful API pada Laravel.
2. Mengimplementasikan proses CRUD menggunakan metode HTTP.
3. Menghubungkan frontend dengan backend menggunakan Fetch API.
4. Mengelola data mahasiswa menggunakan database MySQL.
5. Menerapkan validasi form dan notifikasi menggunakan SweetAlert2.

## 3. Teknologi yang Digunakan

1. Laravel 12 sebagai framework backend.
2. PHP 8.2 sebagai bahasa pemrograman.
3. MySQL sebagai sistem pengelolaan database.
4. Bootstrap 5 untuk membangun tampilan antarmuka.
5. JavaScript Fetch API untuk proses AJAX.
6. SweetAlert2 untuk notifikasi dan konfirmasi.

## 4. Implementasi Sistem

Aplikasi ini memiliki empat fungsi utama CRUD, yaitu:

- Create (POST): Menambahkan data mahasiswa melalui form.
- Read (GET): Mengambil dan menampilkan data mahasiswa dari database.
- Update (PUT): Memperbarui data mahasiswa yang sudah tersimpan.
- Delete (DELETE): Menghapus data mahasiswa dari database.

Seluruh proses tersebut dilakukan melalui halaman web dengan bantuan Fetch API yang terhubung ke Laravel RESTful API.

## 5. Database

Nama database: `db_mahasiswa_ajax`

Nama tabel: `mahasiswas`

Struktur tabel terdiri dari:
- id
- nim
- nama
- prodi
- created_at
- updated_at

## 6. Cara Menjalankan Aplikasi

1. Clone repository dari GitHub.
2. Jalankan perintah `composer install`.
3. Salin `.env.example` menjadi `.env`.
4. Sesuaikan konfigurasi database pada file `.env`.
5. Jalankan `php artisan key:generate`.
6. Jalankan `php artisan migrate`.
7. Jalankan aplikasi menggunakan `php artisan serve`.
8. Buka `http://127.0.0.1:8000` melalui browser.

## 7. Kesimpulan

Melalui project ini, proses pengelolaan data mahasiswa dapat dilakukan menggunakan Laravel RESTful API yang terintegrasi dengan AJAX. Setiap fungsi CRUD dapat dijalankan melalui halaman web tanpa perlu memuat ulang halaman. Project ini juga menerapkan validasi form dan SweetAlert2 untuk membantu memberikan informasi kepada pengguna selama menggunakan aplikasi.

## 8. Identitas Pembuat

Nama: Elizabet

Mata Kuliah: Rekayasa Web

Tugas: Pertemuan 12 – Implementasi CRUD API Menggunakan AJAX

Repository GitHub:  
https://github.com/elizabetyolandaong-svg/mahasiswa_ajax
