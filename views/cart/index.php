<?php
$pageTitle = 'Keranjang Belanja - ' . APP_NAME;
ob_start();
?>

<?php if (empty($cart['items'])): ?>
<!-- Empty state -->
<div class="min-h-[60vh] flex flex-col items-center justify-center text-center px-4">
    <div class="w-32 h-32 bg-blue-50 rounded-full flex items-center justify-center mb-6">
        <svg class="w-16 h-16 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
        </svg>
    </div>
    <h2 class="text-2xl font-bold text-gray-800 mb-2">Keranjang Masih Kosong</h2>
    <p class="text-gray-500 mb-8 max-w-sm">Belum ada produk yang ditambahkan. Yuk, mulai belanja dan temukan produk favoritmu!</p>
    <a href="<?= BASE_URL ?>/" class="inline-flex items-center gap-2 bg-blue-600 text-white px-8 py-3 rounded-xl hover:bg-blue-700 font-medium transition shadow-sm shadow-blue-200">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
        </svg>
        Mulai Belanja
    </a>
</div>

<?php else: ?>

<!-- Page header -->
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Keranjang Belanja</h1>
    <p class="text-gray-500 text-sm mt-1"><?= count($cart['items']) ?> produk dipilih</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

    <!-- Left: Cart items -->
    <div class="lg:col-span-2 flex flex-col gap-3" id="cart-body">
        <?php foreach ($cart['items'] as $itemKey => $item): ?>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex gap-4 items-center transition hover:shadow-md"
             id="row-<?= e($itemKey) ?>"
             data-price="<?= $item['price'] ?>">

            <!-- Image -->
            <div class="shrink-0">
                <?php if ($item['image']): ?>
                    <img src="<?= BASE_URL ?>/assets/images/products/<?= e($item['image']) ?>"
                         alt="<?= e($item['name']) ?>"
                         class="w-20 h-20 object-cover rounded-xl border border-gray-100">
                <?php else: ?>
                    <div class="w-20 h-20 bg-gradient-to-br from-gray-100 to-gray-200 rounded-xl flex items-center justify-center">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Info -->
            <div class="flex-1 min-w-0">
                <h3 class="font-semibold text-gray-900 truncate"><?= e($item['name']) ?></h3>
                <?php if (!empty($item['size'])): ?>
                    <span class="inline-block mt-1 bg-blue-50 text-blue-700 text-xs font-bold px-2 py-0.5 rounded-full">Ukuran: <?= e($item['size']) ?></span>
                <?php endif; ?>
                <p class="text-blue-600 font-bold mt-1"><?= formatRupiah($item['price']) ?></p>
            </div>

            <!-- Qty control -->
            <div class="flex items-center gap-2 shrink-0">
                <button onclick="updateQty('<?= e($itemKey) ?>', <?= $item['quantity'] - 1 ?>)"
                    class="w-8 h-8 rounded-lg border border-gray-200 hover:border-red-300 hover:bg-red-50 hover:text-red-600 flex items-center justify-center text-gray-600 font-bold transition text-lg leading-none">
                    −
                </button>
                <span id="qty-<?= e($itemKey) ?>" class="w-8 text-center font-bold text-gray-800"><?= $item['quantity'] ?></span>
                <button onclick="updateQty('<?= e($itemKey) ?>', <?= $item['quantity'] + 1 ?>)"
                    class="w-8 h-8 rounded-lg border border-gray-200 hover:border-blue-300 hover:bg-blue-50 hover:text-blue-600 flex items-center justify-center text-gray-600 font-bold transition text-lg leading-none">
                    +
                </button>
            </div>

            <!-- Subtotal -->
            <div class="text-right shrink-0 min-w-[90px]">
                <p class="text-xs text-gray-400 mb-0.5">Subtotal</p>
                <p id="sub-<?= e($itemKey) ?>" class="font-bold text-gray-900"><?= formatRupiah($item['price'] * $item['quantity']) ?></p>
            </div>

            <!-- Remove -->
            <button onclick="removeItem('<?= e($itemKey) ?>')"
                class="shrink-0 w-8 h-8 rounded-lg hover:bg-red-50 flex items-center justify-center text-gray-300 hover:text-red-500 transition" title="Hapus">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </button>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Right: Summary -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sticky top-20">
            <h3 class="font-bold text-gray-900 text-lg mb-4">Ringkasan Pesanan</h3>

            <div class="flex flex-col gap-3 text-sm">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal (<span id="summary-count"><?= count($cart['items']) ?></span> produk)</span>
                    <span id="summary-subtotal" class="font-medium text-gray-800"><?= formatRupiah($cart['total']) ?></span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Ongkos Kirim</span>
                    <span class="text-green-600 font-medium">Gratis</span>
                </div>
            </div>

            <div class="border-t border-dashed border-gray-200 my-4"></div>

            <div class="flex justify-between items-center mb-5">
                <span class="font-bold text-gray-900">Total Pembayaran</span>
                <span id="cart-total" class="text-xl font-bold text-blue-600"><?= formatRupiah($cart['total']) ?></span>
            </div>

            <a href="<?= BASE_URL ?>/checkout"
                class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center py-3.5 rounded-xl font-semibold transition shadow-sm shadow-blue-200 flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Checkout Sekarang
            </a>

            <a href="<?= BASE_URL ?>/" class="block w-full text-center text-sm text-gray-500 hover:text-blue-600 mt-3 transition">
                ← Lanjut Belanja
            </a>

            <!-- Trust badges -->
            <div class="mt-5 pt-4 border-t border-gray-100 grid grid-cols-3 gap-2 text-center">
                <div class="flex flex-col items-center gap-1">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    <span class="text-xs text-gray-500">Aman</span>
                </div>
                <div class="flex flex-col items-center gap-1">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <span class="text-xs text-gray-500">Gratis Kirim</span>
                </div>
                <div class="flex flex-col items-center gap-1">
                    <svg class="w-5 h-5 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                    </svg>
                    <span class="text-xs text-gray-500">Terpercaya</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updateQty(itemKey, qty) {
    fetch(getBaseUrl() + '/cart/update', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `item_key=${encodeURIComponent(itemKey)}&quantity=${qty}&_csrf=${encodeURIComponent(getCsrf())}`
    })
    .then(r => r.json())
    .then(data => {
        if (!data.success) return;
        if (qty <= 0) {
            const row = document.getElementById('row-' + itemKey);
            row?.classList.add('opacity-0', 'scale-95');
            setTimeout(() => {
                row?.remove();
                if (document.querySelectorAll('#cart-body > div').length === 0) location.reload();
            }, 200);
        } else {
            const row = document.getElementById('row-' + itemKey);
            const price = parseFloat(row?.dataset.price || 0);
            document.getElementById('qty-' + itemKey).textContent = qty;
            document.getElementById('sub-' + itemKey).textContent = formatRupiah(price * qty);
            const btns = row.querySelectorAll('button');
            btns[0].setAttribute('onclick', `updateQty('${itemKey}', ${qty - 1})`);
            btns[1].setAttribute('onclick', `updateQty('${itemKey}', ${qty + 1})`);
        }
        refreshSummary(data.total, data.count);
    })
    .catch(() => showToast('Terjadi kesalahan.', 'error'));
}

function removeItem(itemKey) {
    fetch(getBaseUrl() + '/cart/remove', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `item_key=${encodeURIComponent(itemKey)}&_csrf=${encodeURIComponent(getCsrf())}`
    })
    .then(r => r.json())
    .then(data => {
        if (!data.success) return;
        const row = document.getElementById('row-' + itemKey);
        row?.classList.add('opacity-0', 'scale-95');
        setTimeout(() => {
            row?.remove();
            refreshSummary(data.total, data.count);
            if (document.querySelectorAll('#cart-body > div').length === 0) location.reload();
        }, 200);
    })
    .catch(() => showToast('Terjadi kesalahan.', 'error'));
}

function refreshSummary(total, count) {
    const fmt = 'Rp ' + Number(total).toLocaleString('id-ID');
    document.getElementById('cart-total').textContent = fmt;
    document.getElementById('summary-subtotal').textContent = fmt;
    document.getElementById('summary-count').textContent = count;
    const badge = document.getElementById('cart-badge');
    if (badge) {
        badge.textContent = count;
        count === 0 ? badge.classList.add('hidden') : badge.classList.remove('hidden');
    }
}

function formatRupiah(amount) {
    return 'Rp ' + Number(amount).toLocaleString('id-ID');
}
</script>

<style>
#cart-body > div { transition: opacity 0.2s, transform 0.2s; }
</style>

<?php endif; ?>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
