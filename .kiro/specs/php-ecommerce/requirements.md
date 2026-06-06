# Dokumen Persyaratan

## Pendahuluan

Sistem ini adalah website e-commerce full-stack berbasis PHP Native dengan MySQL sebagai database, Tailwind CSS untuk tampilan, dan Vanilla JavaScript untuk interaktivitas. Sistem mendukung dua peran pengguna: **Customer** (pembeli) dan **Admin** (pengelola toko). Tujuan utama sistem adalah memungkinkan penjualan produk secara online dengan alur transaksi yang realistis, mulai dari browsing produk, keranjang belanja, checkout, hingga simulasi pembayaran dan manajemen order.

---

## Glosarium

- **System**: Aplikasi e-commerce PHP Native secara keseluruhan
- **Auth_System**: Komponen autentikasi berbasis Composer (session + password_hash)
- **Customer**: Pengguna terdaftar dengan peran pembeli
- **Admin**: Pengguna dengan akses penuh ke panel administrasi
- **Cart**: Keranjang belanja yang menyimpan produk yang dipilih Customer
- **Order**: Transaksi pembelian yang dibuat saat Customer melakukan checkout
- **Order_Item**: Baris detail produk dalam sebuah Order
- **Payment_Simulator**: Komponen yang mensimulasikan proses pembayaran
- **Product**: Entitas barang yang dijual di toko
- **PDO**: PHP Data Objects, lapisan abstraksi database yang digunakan
- **Session**: Mekanisme penyimpanan state pengguna di sisi server

---

## Persyaratan

### Persyaratan 1: Autentikasi Pengguna

**User Story:** Sebagai pengunjung, saya ingin mendaftar dan masuk ke akun saya, agar saya dapat berbelanja dan melihat riwayat transaksi saya.

#### Kriteria Penerimaan

1. WHEN seorang pengunjung mengisi form registrasi dengan email, password, dan nama yang valid, THE Auth_System SHALL membuat akun baru dengan password yang di-hash menggunakan `password_hash()` dan menyimpannya ke tabel `users`
2. WHEN seorang pengunjung mencoba mendaftar dengan email yang sudah terdaftar, THE Auth_System SHALL menolak pendaftaran dan menampilkan pesan error yang deskriptif
3. WHEN seorang pengguna mengisi form login dengan kredensial yang valid, THE Auth_System SHALL membuat session yang aman dan mengarahkan pengguna ke halaman yang sesuai berdasarkan role-nya
4. IF kredensial login tidak valid, THEN THE Auth_System SHALL menolak akses dan menampilkan pesan error tanpa mengungkap detail spesifik (email atau password yang salah)
5. WHEN seorang pengguna menekan tombol logout, THE Auth_System SHALL menghapus session aktif dan mengarahkan pengguna ke halaman login
6. WHILE seorang pengguna belum login, THE System SHALL membatasi akses ke halaman cart, checkout, dan order history
7. WHILE seorang pengguna login dengan role `user`, THE System SHALL membatasi akses ke semua halaman admin panel
8. THE Auth_System SHALL memvalidasi semua input form di sisi server sebelum memproses data

---

### Persyaratan 2: Manajemen Produk (Customer View)

**User Story:** Sebagai Customer, saya ingin melihat, mencari, dan memfilter produk, agar saya dapat menemukan barang yang ingin saya beli dengan mudah.

#### Kriteria Penerimaan

1. THE System SHALL menampilkan daftar produk aktif dalam layout grid responsif di halaman utama
2. WHEN seorang Customer mengetik kata kunci di kolom pencarian, THE System SHALL memfilter daftar produk secara real-time di sisi klien tanpa reload halaman
3. WHEN seorang Customer memilih kategori filter, THE System SHALL menampilkan hanya produk yang sesuai dengan kategori tersebut
4. WHEN seorang Customer mengklik sebuah produk, THE System SHALL menampilkan halaman detail produk yang berisi gambar, nama, harga, deskripsi, dan tombol "Tambah ke Keranjang"
5. IF sebuah produk memiliki stok 0, THEN THE System SHALL menampilkan label "Stok Habis" dan menonaktifkan tombol "Tambah ke Keranjang"

---

### Persyaratan 3: Keranjang Belanja

**User Story:** Sebagai Customer yang sudah login, saya ingin mengelola keranjang belanja saya, agar saya dapat mengontrol produk dan jumlah yang ingin saya beli sebelum checkout.

#### Kriteria Penerimaan

1. WHEN seorang Customer menekan tombol "Tambah ke Keranjang" pada halaman produk, THE Cart SHALL menambahkan produk tersebut ke session cart dan memperbarui ikon jumlah item di navbar tanpa reload halaman
2. WHEN seorang Customer menambahkan produk yang sudah ada di Cart, THE Cart SHALL menambah kuantitas produk tersebut sebesar 1
3. WHEN seorang Customer mengubah kuantitas item di halaman Cart, THE Cart SHALL memperbarui subtotal item dan total keseluruhan secara real-time di sisi klien
4. IF seorang Customer mengatur kuantitas item menjadi 0 atau menekan tombol hapus, THEN THE Cart SHALL menghapus item tersebut dari daftar
5. THE Cart SHALL menampilkan total harga keseluruhan yang selalu sinkron dengan isi cart
6. WHEN seorang Customer menekan tombol "Checkout", THE System SHALL mengarahkan Customer ke halaman checkout

---

### Persyaratan 4: Proses Checkout

**User Story:** Sebagai Customer, saya ingin mengisi data pengiriman dan memilih metode pembayaran, agar saya dapat menyelesaikan pembelian saya.

#### Kriteria Penerimaan

1. THE System SHALL menampilkan form checkout yang berisi field: Nama Penerima, Alamat Lengkap, dan Nomor HP
2. THE System SHALL menampilkan ringkasan order (daftar produk, kuantitas, harga satuan, dan total) di halaman checkout
3. THE System SHALL menyediakan pilihan metode pembayaran: Transfer Bank Manual dan Simulasi Payment Gateway
4. WHEN seorang Customer menekan tombol "Buat Order", THE System SHALL memvalidasi semua field form di sisi server
5. IF validasi form checkout gagal, THEN THE System SHALL menampilkan pesan error spesifik per field tanpa menghapus data yang sudah diisi
6. WHEN validasi berhasil, THE System SHALL membuat record `Order` baru dengan status `pending`, menyimpan semua `Order_Item`, dan mengosongkan Cart
7. WHEN Order berhasil dibuat, THE System SHALL mengarahkan Customer ke halaman konfirmasi order yang menampilkan Order ID unik

---

### Persyaratan 5: Sistem Pembayaran (Simulasi)

**User Story:** Sebagai Customer, saya ingin melakukan simulasi pembayaran, agar saya dapat melihat alur transaksi yang realistis.

#### Kriteria Penerimaan

1. THE Payment_Simulator SHALL menghasilkan Order ID unik untuk setiap transaksi baru (format: `ORD-YYYYMMDD-XXXXX`)
2. THE System SHALL menyimpan setiap Order dengan salah satu dari tiga status: `pending`, `paid`, atau `failed`
3. WHEN seorang Customer menekan tombol "Bayar Sekarang" pada halaman konfirmasi order, THE Payment_Simulator SHALL mengubah status Order menjadi `paid` dan menampilkan notifikasi sukses
4. WHEN seorang Customer memilih metode Transfer Bank, THE System SHALL menampilkan instruksi transfer (nomor rekening, nama bank, jumlah transfer)
5. IF proses simulasi pembayaran gagal karena error sistem, THEN THE Payment_Simulator SHALL mengubah status Order menjadi `failed` dan menampilkan pesan error

---

### Persyaratan 6: Riwayat Order

**User Story:** Sebagai Customer yang sudah login, saya ingin melihat riwayat transaksi saya, agar saya dapat memantau status pesanan saya.

#### Kriteria Penerimaan

1. THE System SHALL menampilkan daftar semua Order milik Customer yang sedang login, diurutkan dari yang terbaru
2. WHEN seorang Customer mengklik sebuah Order di halaman riwayat, THE System SHALL menampilkan detail order yang berisi daftar produk, kuantitas, harga, total, dan status pembayaran terkini
3. THE System SHALL menampilkan badge status yang berbeda secara visual untuk setiap status: `pending` (kuning), `paid` (hijau), `failed` (merah), `shipped` (biru)

---

### Persyaratan 7: Admin Dashboard

**User Story:** Sebagai Admin, saya ingin melihat statistik toko secara ringkas, agar saya dapat memantau performa bisnis dengan cepat.

#### Kriteria Penerimaan

1. WHILE seorang Admin login, THE System SHALL menampilkan dashboard yang berisi: total produk aktif, total order, total pendapatan dari order berstatus `paid`
2. THE System SHALL menampilkan data statistik dashboard yang diambil langsung dari database secara real-time

---

### Persyaratan 8: Manajemen Produk (Admin)

**User Story:** Sebagai Admin, saya ingin mengelola data produk (CRUD), agar saya dapat memperbarui katalog toko.

#### Kriteria Penerimaan

1. THE System SHALL menampilkan daftar semua produk di panel admin dengan kolom: nama, harga, stok, kategori, dan aksi (edit/hapus)
2. WHEN seorang Admin mengisi form tambah produk dengan data valid (nama, harga, stok, deskripsi, kategori) dan mengunggah gambar, THE System SHALL menyimpan produk baru ke database dan menyimpan file gambar ke direktori `/assets/images/products/`
3. IF Admin mengunggah file yang bukan gambar (JPG, PNG, WEBP) atau ukurannya melebihi 2MB, THEN THE System SHALL menolak upload dan menampilkan pesan error
4. WHEN seorang Admin menekan tombol edit pada sebuah produk, THE System SHALL menampilkan form yang sudah terisi dengan data produk tersebut
5. WHEN seorang Admin menyimpan perubahan produk, THE System SHALL memperbarui data produk di database
6. WHEN seorang Admin menekan tombol hapus pada sebuah produk, THE System SHALL meminta konfirmasi sebelum menghapus data produk dari database

---

### Persyaratan 9: Manajemen Order (Admin)

**User Story:** Sebagai Admin, saya ingin melihat dan mengelola semua order, agar saya dapat memproses pengiriman dan memantau transaksi.

#### Kriteria Penerimaan

1. THE System SHALL menampilkan daftar semua Order dari semua Customer di panel admin, diurutkan dari yang terbaru
2. WHEN seorang Admin mengklik sebuah Order, THE System SHALL menampilkan detail lengkap order termasuk data Customer, daftar produk, dan status saat ini
3. WHEN seorang Admin mengubah status Order melalui dropdown, THE System SHALL memperbarui status Order di database dan menampilkan notifikasi sukses
4. THE System SHALL membatasi perubahan status Order mengikuti alur: `pending` → `paid` → `shipped`

---

### Persyaratan 10: Keamanan dan Validasi

**User Story:** Sebagai pengembang, saya ingin sistem memiliki lapisan keamanan dasar, agar data pengguna dan integritas sistem terlindungi.

#### Kriteria Penerimaan

1. THE System SHALL menggunakan PDO Prepared Statements untuk semua query database guna mencegah SQL Injection
2. THE System SHALL melakukan sanitasi output menggunakan `htmlspecialchars()` sebelum menampilkan data dari database ke HTML
3. THE Auth_System SHALL menggunakan `password_hash()` dengan algoritma `PASSWORD_BCRYPT` untuk menyimpan password
4. THE System SHALL memvalidasi dan memfilter semua input yang diterima dari pengguna di sisi server sebelum diproses
5. THE System SHALL menggunakan CSRF token pada semua form yang melakukan operasi write (POST/PUT/DELETE)

---

### Persyaratan 11: Desain Responsif dan Interaktivitas

**User Story:** Sebagai pengguna, saya ingin tampilan yang bersih dan responsif, agar saya dapat berbelanja dengan nyaman di perangkat apapun.

#### Kriteria Penerimaan

1. THE System SHALL mengimplementasikan mobile-first responsive design menggunakan Tailwind CSS
2. WHEN lebar layar kurang dari 768px, THE System SHALL mengubah layout grid produk menjadi 1 kolom dan menampilkan hamburger menu di navbar
3. THE System SHALL menampilkan toast notification untuk aksi sukses dan error tanpa reload halaman
4. THE System SHALL menggunakan warna solid (putih, abu-abu, hitam, biru) tanpa gradient untuk semua elemen UI
5. WHEN seorang pengguna melakukan aksi checkout, THE System SHALL menampilkan loading indicator selama proses berlangsung
