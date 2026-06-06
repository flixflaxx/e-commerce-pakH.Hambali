# Rencana Implementasi: PHP E-Commerce

## Ikhtisar

Implementasi dilakukan secara bertahap menggunakan PHP Native dengan pola MVC sederhana. Setiap task membangun di atas task sebelumnya, dimulai dari fondasi (core, database, auth) hingga fitur customer, fitur admin, dan diakhiri dengan integrasi penuh.

Bahasa implementasi: **PHP 8.x**, Database: **MySQL**, CSS: **Tailwind CSS**, JS: **Vanilla JavaScript**.

---

## Tasks

- [ ] 1. Setup fondasi proyek dan konfigurasi
  - Buat struktur folder sesuai desain: `/config`, `/controllers`, `/models`, `/views`, `/assets`, `/routes`, `/core`, `/vendor`
  - Buat `composer.json` dengan autoload PSR-4 untuk namespace `App\` dan require `eris/eris` untuk property testing
  - Buat `config/database.php` — koneksi PDO dengan error mode exception dan charset utf8mb4
  - Buat `config/app.php` — konstanta `BASE_URL`, `APP_NAME`, `UPLOAD_DIR`, `MAX_FILE_SIZE`
  - Buat `index.php` sebagai front controller yang memuat autoloader, config, session, dan mendispatch ke router
  - Buat file SQL `database.sql` berisi DDL lengkap untuk tabel `users`, `products`, `orders`, `order_items`
  - _Persyaratan: 10.1_

- [ ] 2. Implementasi Core Components
  - [ ] 2.1 Implementasi `core/Router.php`
    - Dukung method GET dan POST
    - Parsing URI, strip query string, cocokkan ke route yang terdaftar
    - Instantiate controller dan panggil action yang sesuai
    - _Persyaratan: semua routing_

  - [ ] 2.2 Implementasi `core/Session.php`
    - Method: `start()`, `set()`, `get()`, `flash()`, `getFlash()`, `destroy()`
    - Panggil `session_regenerate_id(true)` setelah login untuk mencegah session fixation
    - _Persyaratan: 1.3, 1.5_

  - [ ] 2.3 Implementasi `core/Auth.php`
    - Method: `check()`, `user()`, `isAdmin()`, `requireLogin()`, `requireAdmin()`
    - `requireLogin()` redirect ke `/login` jika belum login
    - `requireAdmin()` redirect ke `/` jika bukan admin
    - _Persyaratan: 1.6, 1.7_

  - [ ] 2.4 Implementasi `core/Csrf.php`
    - `generate()` — buat token acak 32 byte, simpan di session
    - `validate(string $token): bool` — bandingkan dengan `hash_equals()`
    - `field(): string` — render `<input type="hidden" name="_csrf" value="...">`
    - _Persyaratan: 10.5_

  - [ ] 2.5 Implementasi `core/Validator.php`
    - Rules yang didukung: `required`, `email`, `min`, `max`, `numeric`, `regex`
    - Method: `make(array $data, array $rules): self`, `fails(): bool`, `errors(): array`
    - _Persyaratan: 1.8, 4.4, 4.5_

  - [ ]* 2.6 Tulis property test untuk `core/Validator.php`
    - **Property 9: Validasi Form Checkout**
    - **Memvalidasi: Persyaratan 4.4, 4.5**
    - Generate kombinasi input tidak valid secara acak, verifikasi `fails()` selalu `true`

  - [ ]* 2.7 Tulis property test untuk `core/Csrf.php`
    - **Property 18: Validasi CSRF Token**
    - **Memvalidasi: Persyaratan 10.5**
    - Verifikasi token valid lolos, token acak/dimodifikasi ditolak

- [ ] 3. Implementasi Base Model dan Models
  - [ ] 3.1 Implementasi `core/Model.php`
    - Konstruktor menerima instance PDO dari `config/database.php`
    - Method helper: `query(string $sql, array $params): PDOStatement`
    - _Persyaratan: 10.1_

  - [ ] 3.2 Implementasi `models/User.php`
    - Method: `findByEmail()`, `findById()`, `create(array $data): int`
    - `create()` harus menerima password yang sudah di-hash (hashing dilakukan di controller)
    - _Persyaratan: 1.1, 1.3_

  - [ ] 3.3 Implementasi `models/Product.php`
    - Method: `findAll(array $filters)`, `findById()`, `findActive()`, `create()`, `update()`, `delete()`, `countActive()`
    - `findAll()` mendukung filter `category` dan `search` (LIKE)
    - `findActive()` hanya mengembalikan produk dengan `is_active = 1`
    - _Persyaratan: 2.1, 2.3, 8.1_

  - [ ]* 3.4 Tulis property test untuk `models/Product.php`
    - **Property 5: Filter Produk Aktif**
    - **Memvalidasi: Persyaratan 2.1**
    - Generate produk acak dengan berbagai nilai `is_active`, verifikasi `findActive()` tidak pernah mengembalikan produk dengan `is_active = 0`

  - [ ] 3.5 Implementasi `models/Order.php`
    - Method: `create()`, `findByCode()`, `findById()`, `findByUserId()`, `findAll()`, `updateStatus()`, `generateOrderCode()`, `totalRevenue()`, `countAll()`
    - `generateOrderCode()` menghasilkan string format `ORD-YYYYMMDD-XXXXX` (5 karakter alfanumerik acak)
    - _Persyaratan: 5.1, 5.2, 6.1, 9.1_

  - [ ]* 3.6 Tulis property test untuk `models/Order.php`
    - **Property 11: Uniqueness dan Format Order Code**
    - **Memvalidasi: Persyaratan 4.7, 5.1**
    - Generate 1000 order code, verifikasi semua unik dan cocok dengan regex `ORD-\d{8}-[A-Z0-9]{5}`

  - [ ] 3.7 Implementasi `models/OrderItem.php`
    - Method: `createBatch(int $orderId, array $items): bool`, `findByOrderId(int $orderId): array`
    - `createBatch()` menggunakan transaksi PDO untuk atomisitas
    - _Persyaratan: 4.6_

- [ ] 4. Checkpoint — Verifikasi fondasi
  - Pastikan semua test pada task 2 dan 3 lulus. Tanyakan ke user jika ada pertanyaan.

- [ ] 5. Implementasi Autentikasi
  - [ ] 5.1 Implementasi `controllers/AuthController.php`
    - `showLogin()`, `login()` — verifikasi dengan `password_verify()`, buat session, redirect berdasarkan role
    - `showRegister()`, `register()` — validasi input, hash password dengan `password_hash(PASSWORD_BCRYPT)`, simpan user
    - `logout()` — destroy session, redirect ke `/login`
    - Semua form POST harus memvalidasi CSRF token
    - _Persyaratan: 1.1, 1.2, 1.3, 1.4, 1.5, 1.8_

  - [ ] 5.2 Buat views autentikasi
    - `views/auth/login.php` — form login dengan field email, password, CSRF hidden input
    - `views/auth/register.php` — form register dengan field nama, email, password, konfirmasi password
    - Tampilkan flash error dari session di atas form
    - Gunakan Tailwind CSS, warna solid, tanpa gradient
    - _Persyaratan: 11.4_

  - [ ]* 5.3 Tulis property test untuk autentikasi
    - **Property 1: Password Hashing Round-Trip**
    - **Memvalidasi: Persyaratan 1.1, 10.3**
    - Generate password acak, hash, verifikasi `password_verify()` selalu `true`
    - **Property 2: Autentikasi Session Round-Trip**
    - **Memvalidasi: Persyaratan 1.3, 1.5**
    - Simulasi login → cek session ada → logout → cek session kosong
    - **Property 3: Penolakan Kredensial Tidak Valid**
    - **Memvalidasi: Persyaratan 1.4**
    - Generate kredensial acak yang tidak terdaftar, verifikasi login selalu gagal

  - [ ]* 5.4 Tulis property test untuk kontrol akses
    - **Property 4: Kontrol Akses Halaman Terlindungi**
    - **Memvalidasi: Persyaratan 1.6, 1.7**
    - Verifikasi `Auth::requireLogin()` redirect jika tidak ada session
    - Verifikasi `Auth::requireAdmin()` redirect jika role bukan admin

- [ ] 6. Implementasi Fitur Customer — Produk dan Cart
  - [ ] 6.1 Implementasi `controllers/ProductController.php`
    - `index()` — ambil semua produk aktif, kirim ke view
    - `show(int $id)` — ambil detail produk, kirim ke view
    - _Persyaratan: 2.1, 2.4, 2.5_

  - [ ] 6.2 Buat views produk
    - `views/products/index.php` — grid produk responsif (4 kolom desktop, 2 tablet, 1 mobile), search bar, filter kategori
    - `views/products/show.php` — gambar, nama, harga, deskripsi, tombol "Tambah ke Keranjang"
    - Tampilkan badge "Stok Habis" dan disable tombol jika stok = 0
    - _Persyaratan: 2.1, 2.4, 2.5, 11.1, 11.2_

  - [ ] 6.3 Implementasi `controllers/CartController.php`
    - `index()` — render halaman cart dari `$_SESSION['cart']`
    - `add()` — POST: tambah/akumulasi item di session cart, return JSON response
    - `update()` — POST: update kuantitas, hapus jika qty = 0, return JSON
    - `remove()` — POST: hapus item dari cart, return JSON
    - Semua POST harus validasi CSRF
    - _Persyaratan: 3.1, 3.2, 3.3, 3.4, 3.5, 3.6_

  - [ ] 6.4 Buat `views/cart/index.php`
    - Tabel daftar item cart dengan kolom: gambar, nama, harga, kontrol kuantitas (+/-), subtotal, hapus
    - Total keseluruhan di bagian bawah
    - Tombol "Checkout"
    - _Persyaratan: 3.3, 3.5, 3.6_

  - [ ]* 6.5 Tulis property test untuk Cart
    - **Property 7: Invariant Total Cart**
    - **Memvalidasi: Persyaratan 3.1, 3.2, 3.3, 3.5**
    - Generate array cart acak, verifikasi `total` selalu = `sum(price * qty)`
    - **Property 8: Akumulasi Kuantitas Cart**
    - **Memvalidasi: Persyaratan 3.2**
    - Tambah produk yang sama dua kali, verifikasi qty = 2 dan tidak ada duplikat entri

  - [ ]* 6.6 Tulis property test untuk filter produk
    - **Property 6: Filter Produk Berdasarkan Kategori**
    - **Memvalidasi: Persyaratan 2.3**
    - Generate produk dengan berbagai kategori, filter per kategori, verifikasi semua hasil memiliki kategori yang benar

- [ ] 7. Implementasi Fitur Customer — Checkout dan Order
  - [ ] 7.1 Implementasi `controllers/OrderController.php`
    - `checkout()` — render form checkout, redirect ke login jika belum login
    - `store()` — POST: validasi form, buat order + order_items dalam transaksi PDO, kosongkan cart, redirect ke confirm
    - `confirm(string $orderId)` — render halaman konfirmasi, verifikasi order milik user yang login
    - `pay(string $orderId)` — POST: update status ke `paid`, return JSON
    - `history()` — ambil order milik user yang login, render view
    - `show(int $id)` — ambil detail order, verifikasi kepemilikan, render view
    - _Persyaratan: 4.1–4.7, 5.2–5.5, 6.1–6.3_

  - [ ] 7.2 Buat views order
    - `views/orders/checkout.php` — form (nama, alamat, HP), ringkasan order, pilihan metode pembayaran, loading indicator saat submit
    - `views/orders/confirm.php` — tampilkan order ID, status, instruksi transfer (jika transfer bank), tombol "Bayar Sekarang"
    - `views/orders/history.php` — tabel daftar order dengan badge status berwarna
    - `views/orders/detail.php` — detail lengkap order dan order_items
    - _Persyaratan: 4.1–4.3, 5.4, 6.1–6.3, 11.3, 11.5_

  - [ ]* 7.3 Tulis property test untuk Order
    - **Property 10: Pembuatan Order dengan Status Awal Pending**
    - **Memvalidasi: Persyaratan 4.6**
    - Generate data checkout acak yang valid, buat order, verifikasi status = 'pending' dan semua items tersimpan
    - **Property 12: State Transition Pembayaran**
    - **Memvalidasi: Persyaratan 5.2, 5.3**
    - Verifikasi order pending → bayar → status = 'paid'
    - **Property 13: Isolasi Order Per User**
    - **Memvalidasi: Persyaratan 6.1**
    - Generate beberapa user dengan order masing-masing, verifikasi `findByUserId()` tidak pernah mengembalikan order milik user lain

- [ ] 8. Checkpoint — Verifikasi fitur customer
  - Pastikan semua test pada task 5, 6, dan 7 lulus. Tanyakan ke user jika ada pertanyaan.

- [ ] 9. Implementasi Admin Panel
  - [ ] 9.1 Implementasi `controllers/admin/DashboardController.php`
    - `index()` — ambil `Product::countActive()`, `Order::countAll()`, `Order::totalRevenue()`, render dashboard
    - Semua method admin harus memanggil `Auth::requireAdmin()` di awal
    - _Persyaratan: 7.1, 7.2_

  - [ ]* 9.2 Tulis property test untuk statistik dashboard
    - **Property 14: Akurasi Statistik Dashboard Admin**
    - **Memvalidasi: Persyaratan 7.1**
    - Generate order acak dengan berbagai status, verifikasi `totalRevenue()` = sum dari order berstatus 'paid' saja

  - [ ] 9.3 Implementasi `controllers/admin/ProductController.php`
    - `index()`, `create()`, `store()`, `edit()`, `update()`, `destroy()`
    - `store()` dan `update()`: validasi file upload (tipe MIME: image/jpeg, image/png, image/webp; ukuran maks 2MB), pindahkan file ke `assets/images/products/`
    - Semua POST harus validasi CSRF
    - _Persyaratan: 8.1–8.6_

  - [ ]* 9.4 Tulis property test untuk CRUD produk
    - **Property 15: CRUD Produk Round-Trip**
    - **Memvalidasi: Persyaratan 8.2, 8.4**
    - Generate data produk acak, create, findById, verifikasi data identik
    - Generate update acak, update, findById, verifikasi data terupdate

  - [ ] 9.5 Implementasi `controllers/admin/OrderController.php`
    - `index()` — list semua order dari semua user
    - `show(int $id)` — detail order lengkap
    - `updateStatus(int $id)` — POST: validasi transisi status (pending→paid→shipped), update DB
    - _Persyaratan: 9.1–9.4_

  - [ ]* 9.6 Tulis property test untuk state machine order admin
    - **Property 16: State Machine Status Order (Admin)**
    - **Memvalidasi: Persyaratan 9.3, 9.4**
    - Verifikasi transisi valid (pending→paid, paid→shipped) berhasil
    - Verifikasi transisi tidak valid (shipped→pending, paid→pending) ditolak

  - [ ] 9.7 Buat views admin
    - `views/layouts/admin.php` — sidebar navigasi admin, header dengan nama user
    - `views/admin/dashboard.php` — 3 kartu statistik (produk, order, pendapatan)
    - `views/admin/products/index.php` — tabel produk dengan aksi edit/hapus, tombol konfirmasi hapus via JS
    - `views/admin/products/create.php` dan `edit.php` — form produk dengan preview gambar
    - `views/admin/orders/index.php` — tabel semua order dengan badge status
    - `views/admin/orders/show.php` — detail order + dropdown update status
    - _Persyaratan: 7.1, 8.1, 8.4, 8.6, 9.1, 9.2, 11.4_

- [ ] 10. Implementasi JavaScript Interaktivitas
  - [ ] 10.1 Buat `assets/js/cart.js`
    - Fungsi `addToCart(productId)` — fetch POST ke `/cart/add`, update badge navbar
    - Fungsi `updateQty(productId, qty)` — fetch POST ke `/cart/update`, update subtotal dan total di DOM
    - Fungsi `removeItem(productId)` — fetch POST ke `/cart/remove`, hapus baris dari DOM
    - Semua request menyertakan CSRF token dari meta tag
    - _Persyaratan: 3.1, 3.3, 3.4_

  - [ ] 10.2 Buat `assets/js/toast.js`
    - Fungsi `showToast(message, type)` — tampilkan notifikasi (success/error) di pojok kanan atas
    - Auto-dismiss setelah 3 detik
    - _Persyaratan: 11.3_

  - [ ] 10.3 Tambahkan search dan filter produk di `views/products/index.php`
    - Event listener `input` pada search bar — filter produk di DOM secara real-time
    - Event listener `change` pada dropdown kategori — filter produk di DOM
    - _Persyaratan: 2.2, 2.3_

  - [ ] 10.4 Tambahkan loading indicator di form checkout
    - Disable tombol submit dan tampilkan spinner saat form di-submit
    - _Persyaratan: 11.5_

  - [ ] 10.5 Implementasi hamburger menu di navbar mobile
    - Toggle class `hidden` pada menu navigasi saat hamburger diklik
    - _Persyaratan: 11.2_

- [ ] 11. Implementasi Layout dan Routing
  - [ ] 11.1 Buat `views/layouts/main.php`
    - Navbar: logo, link navigasi, ikon cart dengan badge jumlah item, link login/logout
    - Footer sederhana
    - Include Tailwind CSS (CDN), meta CSRF token di `<head>`
    - _Persyaratan: 11.1, 11.4_

  - [ ] 11.2 Daftarkan semua route di `routes/web.php`
    - Route customer: GET `/`, GET `/products/{id}`, GET `/cart`, POST `/cart/add`, POST `/cart/update`, POST `/cart/remove`
    - Route order: GET `/checkout`, POST `/orders`, GET `/orders/confirm/{code}`, POST `/orders/{code}/pay`, GET `/orders/history`, GET `/orders/{id}`
    - Route auth: GET `/login`, POST `/login`, GET `/register`, POST `/register`, POST `/logout`
    - Route admin: semua route di bawah prefix `/admin/`
    - _Persyaratan: semua routing_

- [ ] 12. Implementasi Keamanan dan Sanitasi Output
  - [ ] 12.1 Tambahkan sanitasi output di semua views
    - Bungkus semua output data dari database dengan `htmlspecialchars($value, ENT_QUOTES, 'UTF-8')`
    - Buat helper function `e(string $value): string` di `core/helpers.php` untuk shorthand
    - _Persyaratan: 10.2_

  - [ ]* 12.2 Tulis property test untuk sanitasi output
    - **Property 17: Sanitasi Output HTML**
    - **Memvalidasi: Persyaratan 10.2**
    - Generate string acak yang mengandung karakter HTML khusus, verifikasi `e()` selalu menghasilkan output yang aman

- [ ] 13. Checkpoint Final — Verifikasi integrasi penuh
  - Pastikan semua test lulus (unit test dan property test)
  - Verifikasi semua route terdaftar dan dapat diakses
  - Verifikasi CSRF token berfungsi di semua form
  - Tanyakan ke user jika ada pertanyaan sebelum dianggap selesai

---

## Catatan

- Task yang ditandai `*` bersifat opsional dan dapat dilewati untuk MVP yang lebih cepat
- Setiap task mereferensikan persyaratan spesifik untuk keterlacakan
- Checkpoint memastikan validasi bertahap di setiap milestone
- Property test memvalidasi properti kebenaran universal
- Unit test memvalidasi contoh spesifik dan edge case
- Semua operasi database menggunakan PDO Prepared Statements (tidak ada query string concatenation)
