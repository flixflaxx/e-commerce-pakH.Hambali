<?php
/**
 * Jalankan SEKALI: http://localhost/ecommerce/migrate.php
 * Hapus file ini setelah selesai.
 */
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';

$pdo = getDB();
$results = [];

function run(PDO $pdo, string $label, string $sql): void {
    global $results;
    try { $pdo->exec($sql); $results[] = ['ok', $label]; }
    catch (PDOException $e) { $results[] = ['skip', $label . ' — ' . $e->getMessage()]; }
}

// Payment method
run($pdo, "Update gateway → transfer", "UPDATE orders SET payment_method = 'transfer' WHERE payment_method = 'gateway'");
run($pdo, 'Ubah ENUM payment_method', "ALTER TABLE orders MODIFY COLUMN payment_method ENUM('cod','transfer') NOT NULL DEFAULT 'cod'");

// va_bank
$cols = $pdo->query("SHOW COLUMNS FROM orders LIKE 'va_bank'")->fetchAll();
if (!empty($cols)) run($pdo, 'Hapus kolom va_bank', "ALTER TABLE orders DROP COLUMN va_bank");
else $results[] = ['skip', 'Kolom va_bank tidak ada'];

// Status done
run($pdo, "Tambah status 'done'", "ALTER TABLE orders MODIFY COLUMN status ENUM('pending','paid','failed','shipped','done') NOT NULL DEFAULT 'pending'");

// Kolom sizes di products
$cols2 = $pdo->query("SHOW COLUMNS FROM products LIKE 'sizes'")->fetchAll();
if (empty($cols2)) run($pdo, 'Tambah kolom sizes di products', "ALTER TABLE products ADD COLUMN sizes TEXT NULL AFTER stock");
else $results[] = ['skip', 'Kolom sizes sudah ada'];

// Kolom size di order_items
$cols3 = $pdo->query("SHOW COLUMNS FROM order_items LIKE 'size'")->fetchAll();
if (empty($cols3)) run($pdo, 'Tambah kolom size di order_items', "ALTER TABLE order_items ADD COLUMN size VARCHAR(10) NULL AFTER quantity");
else $results[] = ['skip', 'Kolom size di order_items sudah ada'];

?><!DOCTYPE html>
<html><head><title>Migration</title>
<style>body{font-family:monospace;padding:30px;background:#0f172a;color:#e2e8f0}
h2{color:#60a5fa}.ok{color:#4ade80;margin:5px 0}.skip{color:#64748b;margin:5px 0}
.warn{margin-top:20px;padding:12px;background:#1e293b;border-radius:8px;color:#fbbf24}</style>
</head><body>
<h2>🔧 Database Migration</h2>
<?php foreach ($results as [$s, $m]): ?>
<div class="<?= $s ?>"><?= $s === 'ok' ? '✅' : '⏭️' ?> <?= htmlspecialchars($m) ?></div>
<?php endforeach; ?>
<div class="warn">⚠️ Selesai! Hapus file <strong>migrate.php</strong> sekarang.</div>
</body></html>
