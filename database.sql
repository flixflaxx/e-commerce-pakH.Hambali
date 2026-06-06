-- E-Commerce Database Schema
CREATE DATABASE IF NOT EXISTS ecommerce CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ecommerce;

CREATE TABLE users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    role        ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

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

CREATE TABLE orders (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    order_code      VARCHAR(30) NOT NULL UNIQUE,
    user_id         INT NOT NULL,
    recipient_name  VARCHAR(100) NOT NULL,
    address         TEXT NOT NULL,
    phone           VARCHAR(20) NOT NULL,
    payment_method  ENUM('cod', 'transfer') NOT NULL DEFAULT 'cod',
    total_amount    DECIMAL(12, 2) NOT NULL,
    status          ENUM('pending', 'paid', 'failed', 'shipped', 'done') NOT NULL DEFAULT 'pending',
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE order_items (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    order_id     INT NOT NULL,
    product_id   INT NOT NULL,
    product_name VARCHAR(200) NOT NULL,
    price        DECIMAL(12, 2) NOT NULL,
    quantity     INT NOT NULL,
    subtotal     DECIMAL(12, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Seed admin user (password: admin123)
INSERT INTO users (name, email, password, role) VALUES
('Admin', 'admin@toko.com', '$2y$10$DTM7/WWIrnbyu4Ji3PWFM.04NjNEDAKQ9JyclmFeaLavaMQFKt8xq', 'admin');

-- Seed sample products
INSERT INTO products (name, description, price, stock, category, image, is_active) VALUES
('Laptop Gaming ASUS ROG', 'Laptop gaming performa tinggi dengan RTX 4060', 15000000, 10, 'Elektronik', null, 1),
('Mouse Wireless Logitech', 'Mouse wireless ergonomis dengan baterai tahan lama', 350000, 50, 'Aksesoris', null, 1),
('Keyboard Mechanical', 'Keyboard mechanical dengan switch blue, backlit RGB', 750000, 30, 'Aksesoris', null, 1),
('Monitor 27 inch IPS', 'Monitor IPS 27 inch 144Hz untuk gaming dan kerja', 3500000, 15, 'Elektronik', null, 1),
('Headset Gaming', 'Headset gaming surround sound 7.1 dengan mic', 450000, 25, 'Aksesoris', null, 1),
('SSD 1TB NVMe', 'SSD NVMe PCIe 4.0 kecepatan baca 7000MB/s', 1200000, 20, 'Storage', null, 1);

-- ============================================================
-- Jika database sudah ada, jalankan query berikut di phpMyAdmin
-- untuk menambahkan status 'done':
-- ALTER TABLE orders MODIFY COLUMN status ENUM('pending','paid','failed','shipped','done') NOT NULL DEFAULT 'pending';
-- ============================================================

-- Jika database sudah ada, jalankan:
-- ALTER TABLE orders MODIFY COLUMN payment_method ENUM('cod','gateway') NOT NULL;
-- ALTER TABLE orders ADD COLUMN va_bank VARCHAR(20) NULL AFTER payment_method;

-- Tambah kolom sizes untuk produk pakaian/celana
-- ALTER TABLE products ADD COLUMN sizes JSON NULL AFTER stock;
-- Atau jika MySQL < 5.7: ALTER TABLE products ADD COLUMN sizes TEXT NULL AFTER stock;
