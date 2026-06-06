<?php
$pageTitle = 'Edit Produk';
$errors = \App\core\Session::getFlash('errors') ?? [];
$old    = \App\core\Session::getFlash('old') ?? [];
ob_start();
?>

<form method="POST" action="<?= BASE_URL ?>/admin/products/<?= $product['id'] ?>/update" enctype="multipart/form-data" id="product-form">
    <?= \App\core\Csrf::field() ?>
    
    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <a href="<?= BASE_URL ?>/admin/products"
                class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-blue-600 transition mb-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Kembali
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Edit Produk</h1>
            <p class="text-sm text-gray-500 mt-1"><?= e($product['name']) ?></p>
        </div>
        <div class="flex items-center gap-3">
            <a href="<?= BASE_URL ?>/admin/products"
                class="px-5 py-2.5 bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 hover:text-gray-900 rounded-xl text-sm font-semibold transition shadow-sm">
                Batal
            </a>
            <button type="submit" id="submit-btn"
                class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-semibold transition shadow-sm shadow-blue-200 flex items-center gap-2">
                <span id="btn-text" class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan Perubahan
                </span>
                <svg id="spinner" class="hidden w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Form Fields -->
    <?php include __DIR__ . '/form_fields.php'; ?>
</form>
<script>
document.querySelector('form').addEventListener('submit', function() {
    const btn = document.getElementById('submit-btn');
    btn.disabled = true;
    document.getElementById('btn-text').textContent = 'Menyimpan...';
    document.getElementById('spinner').classList.remove('hidden');
});
</script>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../../views/layouts/admin.php';
