# Toko Seragam Sekolah Pak H. Hambali 🏫

Sebuah sistem e-commerce berbasis PHP Native (MVC Pattern) yang dirancang secara khusus untuk melayani penjualan seragam sekolah. Proyek ini dilengkapi dengan fitur keranjang belanja yang dinamis, perhitungan ongkos kirim otomatis, serta sistem pembayaran modern terintegrasi.

## ✨ Fitur Utama

- **Katalog & Keranjang Belanja**: Antarmuka responsif untuk memilih produk, menentukan kuantitas, dan melihat subtotal secara *real-time*.
- **Integrasi RajaOngkir API**: Perhitungan ongkos kirim otomatis (JNE, dll) berdasarkan kota/kabupaten tujuan secara *real-time*.
- **Integrasi Duitku Payment Gateway**: Mendukung pembayaran *Virtual Account*, QRIS, dan e-Wallet tanpa perlu berpindah halaman (*native integration*).
- **Checkout Dinamis**: Pilihan pembayaran Fleksibel (Bayar di Tempat/COD atau Transfer Duitku).
- **Admin Panel**: Dashboard lengkap untuk mengelola Produk, Kategori, Stok, dan melacak Status Pesanan (Pending, Dikirim, Selesai).
- **Keamanan**: Dilengkapi dengan validasi formulir dan pencegahan serangan CSRF.

## 💻 Tech Stack

- **Backend**: PHP 8.x (Native MVC Architecture)
- **Database**: MySQL
- **Frontend**: HTML5, Vanilla JavaScript, Tailwind CSS (via CDN/Compiled)
- **Library Tambahan**: SweetAlert2 (untuk notifikasi/toast dinamis), DOMPDF (Opsional untuk struk)

## 🚀 Cara Instalasi & Menjalankan di Localhost

Ikuti langkah-langkah berikut untuk menjalankan proyek ini di komputer Anda (XAMPP/Laragon/MAMP):

1. **Clone Repository**
   ```bash
   git clone https://github.com/username-anda/repo-ecommerce.git
   cd repo-ecommerce
   ```

2. **Install Dependencies (Opsional/Jika Ada)**
   Jika menggunakan library via Composer:
   ```bash
   composer install
   ```

3. **Konfigurasi Database**
   - Buat database baru di MySQL (misalnya `ecommerce_hambali`).
   - Import file `database.sql` yang telah disediakan ke dalam database tersebut.

4. **Konfigurasi Environment / API Keys**
   - Salin (copy) file konfigurasi contoh:
     ```bash
     cp config/app.example.php config/app.php
     ```
   - Buka `config/app.php` lalu sesuaikan konfigurasi berikut:
     - Atur koneksi database (jika ada di file `config/database.php`).
     - Masukkan **API Key RajaOngkir** milik Anda.
     - Masukkan **API Key & Merchant Code Duitku** milik Anda.

5. **Jalankan Server**
   Anda bisa menjalankannya lewat Apache XAMPP (akses `http://localhost/ecommerce`) atau menggunakan PHP Built-in Server:
   ```bash
   php -S localhost:8000
   ```
   Akses `http://localhost:8000` di browser Anda.

## 🔑 Akun Uji Coba (Bawaan Database)

Jika Anda telah meng-import `database.sql`, gunakan akun berikut untuk masuk:
- **Admin**
  - Email: `admin@toko.com`
  - Password: `admin123`

## 🛡️ Catatan Keamanan

File konfigurasi asli `config/app.php` sudah dimasukkan ke dalam `.gitignore` sehingga API Key dan konfigurasi kredensial sistem Anda **tidak akan terekspos** ke publik. Selalu gunakan `config/app.example.php` sebagai referensi tata letak variabel lingkungan (environment variables).

---
*Dibuat untuk mempermudah operasional Toko Seragam H. Hambali secara digital.*
