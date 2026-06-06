# Dokumen Desain: PHP E-Commerce

## Ikhtisar

Sistem e-commerce ini dibangun dengan PHP Native menggunakan pola arsitektur MVC sederhana tanpa framework besar. Composer digunakan untuk autoloading dan manajemen dependensi (firebase/php-jwt untuk token opsional, namun autentikasi utama menggunakan PHP Session yang terstruktur). Database MySQL diakses melalui PDO. Tampilan menggunakan Tailwind CSS (CDN atau build lokal) dengan Vanilla JavaScript untuk interaktivitas sisi klien.

---

## Arsitektur

Sistem menggunakan pola **Front Controller** dengan `index.php` sebagai entry point tunggal yang mendelegasikan request ke router.

```
Browser → index.php → Router → Controller → Model → Database
                                    ↓
                               View (PHP Template)
```

### Alur Request

```mermaid
sequenceDiagram
    participant B as Browser
    participant I as index.php
    participant R as Router
    participant C as Controller
    participant M as Model
    participant DB as MySQL
    participant V as View

    B->>I: HTTP Request
    I->>R: dispatch($uri, $method)
    R->>C: route ke controller yang sesuai
    C->>M: panggil method model
    M->>DB: PDO query (prepared statement)
    DB-->>M: result set
    M-->>C: data array / object
    C->>V: render view dengan data
    V-->>B: HTML response
```

### Struktur Folder

```
/
├── index.php                  # Front controller
├── composer.json
├── vendor/                    # Composer autoload
├── config/
│   ├── database.php           # Koneksi PDO
│   └── app.php                # Konstanta aplikasi (BASE_URL, dll)
├── routes/
│   └── web.php                # Definisi semua route
├── controllers/
│   ├── AuthController.php
│   ├── ProductController.php
│   ├── CartController.php
│   ├── OrderController.php
│   └── admin/
│       ├── DashboardController.php
│       ├── ProductController.php
│       └── OrderController.php
├── models/
│   ├── User.php
│   ├── Product.php
│   ├── Order.php
│   └── OrderItem.php
├── views/
│   ├── layouts/
│   │   ├── main.php           # Layout utama (customer)
│   │   └── admin.php          # Layout admin
│   ├── auth/
│   │   ├── login.php
│   │   └── register.php
│   ├── products/
│   │   ├── index.php          # Halaman utama / listing
│   │   └── show.php           # Detail produk
│   ├── cart/
│   │   └── index.php
│   ├── orders/
│   │   ├── checkout.php
│   │   ├── confirm.php
│   │   └── history.php
│   └── admin/
│       ├── dashboard.php
│       ├── products/
│       │   ├── index.php
│       │   ├── create.php
│       │   └── edit.php
│       └── orders/
│           ├── index.php
│           └── show.php
├── assets/
│   ├── css/
│   │   └── app.css            # Tailwind custom styles
│   ├── js/
│   │   ├── cart.js
│   │   ├── toast.js
│   │   └── admin.js
│   └── images/
│       └── products/          # Upload gambar produk
└── core/
    ├── Router.php
    ├── Controller.php         # Base controller
    ├── Model.php              # Base model (PDO wrapper)
    ├── Session.php            # Session helper
    ├── Auth.php               # Auth helper (cek login, role)
    ├── Csrf.php               # CSRF token generator/validator
    └── Validator.php          # Input validator
```

---

## Komponen dan Antarmuka

### Core Components

#### `core/Router.php`
Mencocokkan URI dan HTTP method ke controller/action yang terdaftar di `routes/web.php`.

```php
// Antarmuka publik
Router::get(string $uri, string $controller, string $action): void
Router::post(string $uri, string $controller, string $action): void
Router::dispatch(string $uri, string $method): void
```

#### `core/Auth.php`
Helper statik untuk pengecekan autentikasi dan otorisasi.

```php
Auth::check(): bool                  // apakah user sudah login
Auth::user(): array|null             // data user dari session
Auth::isAdmin(): bool                // apakah role = 'admin'
Auth::requireLogin(): void           // redirect ke login jika belum login
Auth::requireAdmin(): void           // redirect jika bukan admin
```

#### `core/Session.php`
Wrapper untuk PHP session dengan keamanan tambahan.

```php
Session::start(): void
Session::set(string $key, mixed $value): void
Session::get(string $key, mixed $default = null): mixed
Session::flash(string $key, mixed $value): void  // one-time message
Session::getFlash(string $key): mixed
Session::destroy(): void
```

#### `core/Csrf.php`
Generator dan validator CSRF token.

```php
Csrf::generate(): string             // buat token baru, simpan di session
Csrf::validate(string $token): bool  // validasi token dari form
Csrf::field(): string                // render hidden input HTML
```

#### `core/Validator.php`
Validasi input server-side.

```php
Validator::make(array $data, array $rules): Validator
Validator::fails(): bool
Validator::errors(): array
```

### Controllers

#### `AuthController`
- `showLogin()` → render `views/auth/login.php`
- `login()` → proses POST login, buat session
- `showRegister()` → render `views/auth/register.php`
- `register()` → proses POST register, hash password
- `logout()` → destroy session, redirect

#### `ProductController` (Customer)
- `index()` → ambil semua produk aktif, render listing
- `show(int $id)` → ambil detail produk, render show

#### `CartController`
- `index()` → render halaman cart dari session
- `add()` → POST: tambah item ke session cart
- `update()` → POST: update kuantitas item
- `remove()` → POST: hapus item dari cart

#### `OrderController`
- `checkout()` → render form checkout
- `store()` → POST: validasi, buat order + order_items, kosongkan cart
- `confirm(string $orderId)` → render halaman konfirmasi
- `pay(string $orderId)` → POST: simulasi bayar, update status ke `paid`
- `history()` → render riwayat order user
- `show(int $id)` → render detail order

#### `admin/DashboardController`
- `index()` → ambil statistik, render dashboard

#### `admin/ProductController`
- `index()` → list semua produk
- `create()` → render form tambah
- `store()` → POST: simpan produk baru + upload gambar
- `edit(int $id)` → render form edit
- `update(int $id)` → POST: update produk
- `destroy(int $id)` → POST: hapus produk

#### `admin/OrderController`
- `index()` → list semua order
- `show(int $id)` → detail order
- `updateStatus(int $id)` → POST: update status order

---

## Model Data

### Skema Database

```sql
-- Tabel users
CREATE TABLE users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    role        ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel products
CREATE TABLE products (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(200) NOT NULL,
    description TEXT,
    price       DECIMAL(12, 2) NOT NULL,
    stock       INT NOT NULL DEFAULT 0,
    category    VARCHAR(100),
    image       VARCHAR(255),
    is_active   TINYINT(1) NOT NULL DEFAULT 1,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel orders
CREATE TABLE orders (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    order_code      VARCHAR(30) NOT NULL UNIQUE,  -- format: ORD-YYYYMMDD-XXXXX
    user_id         INT NOT NULL,
    recipient_name  VARCHAR(100) NOT NULL,
    address         TEXT NOT NULL,
    phone           VARCHAR(20) NOT NULL,
    payment_method  ENUM('transfer', 'gateway') NOT NULL,
    total_amount    DECIMAL(12, 2) NOT NULL,
    status          ENUM('pending', 'paid', 'failed', 'shipped') NOT NULL DEFAULT 'pending',
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Tabel order_items
CREATE TABLE order_items (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    order_id    INT NOT NULL,
    product_id  INT NOT NULL,
    product_name VARCHAR(200) NOT NULL,  -- snapshot nama saat order
    price       DECIMAL(12, 2) NOT NULL, -- snapshot harga saat order
    quantity    INT NOT NULL,
    subtotal    DECIMAL(12, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);
```

### Model PHP

#### `models/User.php`
```php
// Method utama
findByEmail(string $email): array|false
findById(int $id): array|false
create(array $data): int  // return last insert id
```

#### `models/Product.php`
```php
findAll(array $filters = []): array
findById(int $id): array|false
findActive(): array
create(array $data): int
update(int $id, array $data): bool
delete(int $id): bool
countActive(): int
```

#### `models/Order.php`
```php
create(array $data): int
findByCode(string $code): array|false
findById(int $id): array|false
findByUserId(int $userId): array
findAll(): array
updateStatus(int $id, string $status): bool
generateOrderCode(): string  // ORD-YYYYMMDD-XXXXX
totalRevenue(): float
countAll(): int
```

#### `models/OrderItem.php`
```php
createBatch(int $orderId, array $items): bool
findByOrderId(int $orderId): array
```

### Struktur Session Cart

Cart disimpan di `$_SESSION['cart']` sebagai array asosiatif:

```php
$_SESSION['cart'] = [
    'items' => [
        $productId => [
            'product_id' => int,
            'name'       => string,
            'price'      => float,
            'quantity'   => int,
            'image'      => string,
        ],
        // ...
    ],
    'total' => float,
];
```

---

## Properti Kebenaran (Correctness Properties)

*Properti adalah karakteristik atau perilaku yang harus berlaku di semua eksekusi sistem yang valid — pada dasarnya, pernyataan formal tentang apa yang harus dilakukan sistem. Properti berfungsi sebagai jembatan antara spesifikasi yang dapat dibaca manusia dan jaminan kebenaran yang dapat diverifikasi oleh mesin.*


### Properti 1: Password Hashing Round-Trip
*Untuk semua* password plaintext yang valid, menyimpan password melalui `password_hash()` lalu memverifikasinya dengan `password_verify()` harus menghasilkan `true`.
**Memvalidasi: Persyaratan 1.1, 10.3**

### Properti 2: Autentikasi Session Round-Trip
*Untuk semua* user terdaftar, setelah login berhasil session harus mengandung data user; setelah logout session harus kosong dan tidak mengandung data user.
**Memvalidasi: Persyaratan 1.3, 1.5**

### Properti 3: Penolakan Kredensial Tidak Valid
*Untuk semua* kombinasi email/password yang tidak terdaftar atau salah, sistem harus menolak login dan tidak membuat session.
**Memvalidasi: Persyaratan 1.4**

### Properti 4: Kontrol Akses Halaman Terlindungi
*Untuk semua* request ke halaman yang memerlukan autentikasi (cart, checkout, order history, admin) tanpa session valid, sistem harus mengembalikan redirect ke halaman login.
**Memvalidasi: Persyaratan 1.6, 1.7**

### Properti 5: Filter Produk Aktif
*Untuk semua* query ke daftar produk publik, semua produk yang dikembalikan harus memiliki `is_active = 1`.
**Memvalidasi: Persyaratan 2.1**

### Properti 6: Filter Produk Berdasarkan Kategori
*Untuk semua* filter kategori yang dipilih, semua produk yang dikembalikan harus memiliki kategori yang sama dengan filter yang dipilih.
**Memvalidasi: Persyaratan 2.3**

### Properti 7: Invariant Total Cart
*Untuk semua* operasi pada cart (tambah, update kuantitas, hapus), nilai `cart.total` harus selalu sama dengan `sum(item.price * item.quantity)` untuk semua item yang ada di cart.
**Memvalidasi: Persyaratan 3.1, 3.2, 3.3, 3.5**

### Properti 8: Akumulasi Kuantitas Cart
*Untuk semua* produk yang sudah ada di cart, menambahkan produk yang sama ke cart harus menambah kuantitasnya sebesar 1 tanpa membuat entri duplikat.
**Memvalidasi: Persyaratan 3.2**

### Properti 9: Validasi Form Checkout
*Untuk semua* kombinasi input form checkout yang tidak lengkap atau tidak valid (field kosong, format HP salah), sistem harus menolak pembuatan order dan mengembalikan pesan error per field.
**Memvalidasi: Persyaratan 4.4, 4.5**

### Properti 10: Pembuatan Order dengan Status Awal Pending
*Untuk semua* checkout yang valid, order yang dibuat harus memiliki status `pending`, semua order_items tersimpan dengan benar (nama, harga snapshot, kuantitas, subtotal), dan cart dikosongkan.
**Memvalidasi: Persyaratan 4.6**

### Properti 11: Uniqueness dan Format Order Code
*Untuk semua* order yang dibuat, `order_code` harus unik di seluruh tabel orders dan mengikuti format `ORD-YYYYMMDD-XXXXX`.
**Memvalidasi: Persyaratan 4.7, 5.1**

### Properti 12: State Transition Pembayaran
*Untuk semua* order dengan status `pending`, setelah aksi "Bayar Sekarang" dieksekusi, status order harus berubah menjadi `paid`. Status tidak boleh berubah ke nilai lain selain yang didefinisikan dalam enum.
**Memvalidasi: Persyaratan 5.2, 5.3**

### Properti 13: Isolasi Order Per User
*Untuk semua* user yang login, daftar order yang ditampilkan di halaman riwayat harus hanya berisi order dengan `user_id` yang sesuai dengan user tersebut.
**Memvalidasi: Persyaratan 6.1**

### Properti 14: Akurasi Statistik Dashboard Admin
*Untuk semua* state database, total pendapatan yang ditampilkan di dashboard admin harus sama dengan `SUM(total_amount)` dari semua order dengan status `paid`.
**Memvalidasi: Persyaratan 7.1**

### Properti 15: CRUD Produk Round-Trip
*Untuk semua* data produk valid yang dibuat atau diperbarui oleh admin, mengambil produk tersebut dari database dengan `findById()` harus mengembalikan data yang identik dengan data yang disimpan.
**Memvalidasi: Persyaratan 8.2, 8.4**

### Properti 16: State Machine Status Order (Admin)
*Untuk semua* order, perubahan status hanya boleh mengikuti alur yang valid: `pending → paid → shipped`. Transisi yang tidak valid (misalnya `shipped → pending`) harus ditolak oleh sistem.
**Memvalidasi: Persyaratan 9.3, 9.4**

### Properti 17: Sanitasi Output HTML
*Untuk semua* data yang mengandung karakter HTML khusus (`<`, `>`, `&`, `"`) yang disimpan di database, output yang dirender ke HTML harus di-escape menggunakan `htmlspecialchars()` sehingga karakter tersebut tidak dieksekusi sebagai HTML.
**Memvalidasi: Persyaratan 10.2**

### Properti 18: Validasi CSRF Token
*Untuk semua* request POST ke endpoint yang melakukan operasi write, request tanpa CSRF token yang valid harus ditolak dengan response error.
**Memvalidasi: Persyaratan 10.5**

---

## Penanganan Error

### Strategi Error Handling

1. **Database Error**: Semua query PDO dibungkus dalam try-catch. Jika terjadi `PDOException`, sistem mencatat error ke log dan menampilkan halaman error generik ke pengguna (tidak mengekspos detail query).

2. **Validasi Input**: `Validator` mengembalikan array error per field. Controller meneruskan error ke view melalui flash session. View menampilkan pesan error di bawah field yang bermasalah.

3. **Autentikasi/Otorisasi**: `Auth::requireLogin()` dan `Auth::requireAdmin()` melakukan redirect langsung. Tidak ada pesan error teknis yang ditampilkan.

4. **Upload File**: Validasi tipe MIME dan ukuran file dilakukan sebelum memindahkan file. Error dikembalikan sebagai pesan validasi biasa.

5. **Order Tidak Ditemukan**: Jika order ID tidak valid atau bukan milik user yang login, sistem mengembalikan halaman 404.

### HTTP Status Codes

- `200 OK`: Request berhasil
- `302 Found`: Redirect (setelah login, logout, form submit)
- `403 Forbidden`: Akses ditolak (bukan admin, bukan pemilik order)
- `404 Not Found`: Resource tidak ditemukan
- `422 Unprocessable Entity`: Validasi gagal (dikembalikan sebagai redirect dengan flash error)

---

## Strategi Pengujian

### Pendekatan Pengujian Ganda

Sistem menggunakan dua pendekatan pengujian yang saling melengkapi:

1. **Unit Test**: Memverifikasi contoh spesifik, edge case, dan kondisi error pada level fungsi/method.
2. **Property-Based Test**: Memverifikasi properti universal yang harus berlaku untuk semua input yang valid.

### Library yang Digunakan

- **PHPUnit**: Framework unit testing standar untuk PHP
- **eris/eris** atau **giorgiosironi/eris**: Library property-based testing untuk PHP (alternatif: implementasi manual dengan data generator sederhana menggunakan PHPUnit DataProvider)

### Konfigurasi Property-Based Test

- Minimum **100 iterasi** per property test
- Setiap property test harus memiliki komentar referensi ke properti di dokumen desain ini
- Format tag: `Feature: php-ecommerce, Property {N}: {judul_properti}`

### Cakupan Unit Test

Unit test difokuskan pada:
- Fungsi `generateOrderCode()` — verifikasi format output
- Fungsi `Validator::make()` — verifikasi rules validasi spesifik
- Fungsi `Csrf::validate()` — verifikasi token valid dan invalid
- Kalkulasi total cart — verifikasi dengan contoh konkret
- State transition order — verifikasi transisi valid dan invalid

### Cakupan Property-Based Test

Setiap properti yang didefinisikan di bagian Properti Kebenaran di atas harus diimplementasikan sebagai satu property-based test. Generator data harus menghasilkan:
- String acak untuk nama, email, password, alamat
- Integer acak untuk harga, stok, kuantitas
- Array cart acak dengan berbagai kombinasi produk
- Order dengan berbagai status

### Keseimbangan Pengujian

- Property test menangani cakupan input yang luas melalui randomisasi
- Unit test menangani kasus spesifik dan integrasi antar komponen
- Hindari menulis terlalu banyak unit test untuk hal yang sudah dicakup property test
