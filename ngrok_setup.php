<?php
/**
 * Ngrok Setup Helper
 * Buka di browser: http://localhost/ecommerce/ngrok_setup.php
 * HAPUS setelah selesai setup!
 */

$configFile = __DIR__ . '/config/app.php';
$configContent = file_get_contents($configFile);

$message = '';
$ngrokUrl = '';
$error = '';

// Coba auto-detect ngrok URL dari ngrok API (ngrok harus sudah jalan)
function detectNgrokUrl(): string {
    $ch = curl_init('http://127.0.0.1:4040/api/tunnels');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 3);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 2);
    $response = curl_exec($ch);
    curl_close($ch);

    if (!$response) return '';

    $data = json_decode($response, true);
    if (empty($data['tunnels'])) return '';

    foreach ($data['tunnels'] as $tunnel) {
        if (str_starts_with($tunnel['public_url'] ?? '', 'https://')) {
            return $tunnel['public_url'];
        }
    }
    return '';
}

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputUrl = trim($_POST['ngrok_url'] ?? '');
    if (empty($inputUrl)) {
        $error = 'URL ngrok tidak boleh kosong.';
    } elseif (!str_starts_with($inputUrl, 'https://')) {
        $error = 'URL harus diawali https://';
    } else {
        // Hapus trailing slash
        $inputUrl = rtrim($inputUrl, '/');
        $newBaseUrl = $inputUrl . '/ecommerce';

        // Update config/app.php
        $newConfig = preg_replace(
            "/define\('BASE_URL',.*?\);/",
            "define('BASE_URL', '" . $newBaseUrl . "'); // ngrok - ubah kembali ke localhost setelah selesai",
            $configContent
        );

        if (file_put_contents($configFile, $newConfig)) {
            $message = $newBaseUrl;
        } else {
            $error = 'Gagal menulis config/app.php. Pastikan file writable.';
        }
    }
}

// Auto-detect
$autoDetected = detectNgrokUrl();

// Baca BASE_URL saat ini
preg_match("/define\('BASE_URL',\s*'([^']+)'\)/", $configContent, $matches);
$currentBaseUrl = $matches[1] ?? 'tidak ditemukan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Ngrok Setup</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 min-h-screen flex items-center justify-center p-4">
<div class="w-full max-w-lg">
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-blue-500 px-6 py-5">
            <h1 class="text-xl font-bold text-white">🔗 Ngrok Setup Helper</h1>
            <p class="text-blue-100 text-sm mt-1">Hubungkan localhost ke internet untuk testing Duitku</p>
        </div>

        <div class="p-6 space-y-5">

            <?php if ($message): ?>
            <div class="bg-green-50 border border-green-200 rounded-xl p-4">
                <p class="text-green-800 font-bold text-sm mb-1">✅ Berhasil! BASE_URL diupdate ke:</p>
                <code class="text-green-700 text-xs break-all"><?= htmlspecialchars($message) ?></code>
                <div class="mt-3 bg-yellow-50 border border-yellow-200 rounded-lg p-3 text-xs text-yellow-800">
                    <p class="font-bold mb-1">Langkah selanjutnya:</p>
                    <ol class="list-decimal list-inside space-y-1">
                        <li>Login ke <a href="https://sandbox.duitku.com" target="_blank" class="underline">sandbox.duitku.com</a></li>
                        <li>Masuk ke <strong>Project</strong> → edit project kamu</li>
                        <li>Set <strong>Callback URL</strong> ke: <code class="bg-yellow-100 px-1 rounded"><?= htmlspecialchars($message) ?>/payment/callback</code></li>
                        <li>Set <strong>Return URL</strong> ke: <code class="bg-yellow-100 px-1 rounded"><?= htmlspecialchars($message) ?>/orders/confirm/</code></li>
                        <li>Save, lalu coba checkout!</li>
                    </ol>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($error): ?>
            <div class="bg-red-50 border border-red-200 rounded-xl p-3 text-red-700 text-sm">❌ <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <!-- Current config -->
            <div class="bg-slate-50 rounded-xl p-4">
                <p class="text-xs font-semibold text-gray-500 mb-1">BASE_URL saat ini:</p>
                <code class="text-sm text-gray-800 break-all"><?= htmlspecialchars($currentBaseUrl) ?></code>
            </div>

            <!-- Step 1: Install ngrok -->
            <div class="border border-gray-200 rounded-xl p-4">
                <h2 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                    <span class="w-6 h-6 bg-blue-600 text-white rounded-full text-xs flex items-center justify-center font-bold">1</span>
                    Install & Jalankan Ngrok
                </h2>
                <ol class="text-sm text-gray-600 space-y-2 list-decimal list-inside">
                    <li>Download ngrok di <a href="https://ngrok.com/download" target="_blank" class="text-blue-600 underline">ngrok.com/download</a> (pilih Windows)</li>
                    <li>Extract file zip, taruh <code class="bg-gray-100 px-1 rounded">ngrok.exe</code> di folder mana saja</li>
                    <li>Daftar akun gratis di <a href="https://dashboard.ngrok.com/signup" target="_blank" class="text-blue-600 underline">dashboard.ngrok.com</a></li>
                    <li>Copy authtoken dari dashboard, jalankan: <code class="bg-gray-100 px-1 rounded text-xs">ngrok config add-authtoken TOKEN_KAMU</code></li>
                    <li>Jalankan: <code class="bg-gray-100 px-1 rounded text-xs">ngrok http 80</code></li>
                </ol>
            </div>

            <!-- Step 2: Input URL -->
            <div class="border border-gray-200 rounded-xl p-4">
                <h2 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                    <span class="w-6 h-6 bg-blue-600 text-white rounded-full text-xs flex items-center justify-center font-bold">2</span>
                    Masukkan URL Ngrok
                </h2>

                <?php if ($autoDetected): ?>
                <div class="bg-green-50 border border-green-200 rounded-lg p-3 mb-3 flex items-center justify-between">
                    <div>
                        <p class="text-xs text-green-700 font-semibold">🎉 Ngrok terdeteksi otomatis!</p>
                        <code class="text-sm text-green-800"><?= htmlspecialchars($autoDetected) ?></code>
                    </div>
                    <form method="POST">
                        <input type="hidden" name="ngrok_url" value="<?= htmlspecialchars($autoDetected) ?>">
                        <button type="submit" class="bg-green-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-green-700">
                            Pakai ini
                        </button>
                    </form>
                </div>
                <?php else: ?>
                <p class="text-xs text-gray-500 mb-3">Ngrok belum terdeteksi. Pastikan ngrok sudah jalan, lalu <a href="" class="text-blue-600 underline">refresh halaman ini</a>.</p>
                <?php endif; ?>

                <form method="POST" class="flex gap-2">
                    <input type="url" name="ngrok_url"
                        placeholder="https://abc123.ngrok-free.app"
                        value="<?= htmlspecialchars($autoDetected) ?>"
                        class="flex-1 border border-gray-200 rounded-xl px-3 py-2 text-sm focus:border-blue-400 outline-none">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-xl text-sm font-bold hover:bg-blue-700">
                        Update
                    </button>
                </form>
                <p class="text-xs text-gray-400 mt-2">Contoh: <code>https://abc123.ngrok-free.app</code> (tanpa /ecommerce)</p>
            </div>

            <!-- Reset -->
            <div class="border border-gray-200 rounded-xl p-4">
                <h2 class="font-bold text-gray-800 mb-2 flex items-center gap-2">
                    <span class="w-6 h-6 bg-gray-500 text-white rounded-full text-xs flex items-center justify-center font-bold">↩</span>
                    Reset ke Localhost
                </h2>
                <form method="POST" class="flex gap-2">
                    <input type="hidden" name="ngrok_url" value="http://localhost">
                    <button type="submit" class="border border-gray-300 text-gray-600 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-gray-50">
                        Reset ke http://localhost/ecommerce
                    </button>
                </form>
            </div>

        </div>

        <div class="px-6 pb-5">
            <p class="text-xs text-red-500 font-semibold">⚠️ Hapus file <code>ngrok_setup.php</code> setelah selesai setup!</p>
        </div>
    </div>
</div>
</body>
</html>
