<?php
$pageTitle = e($product['name']) . ' - ' . APP_NAME;
ob_start();
?>
<div class="max-w-4xl mx-auto">
    <a href="<?= BASE_URL ?>/" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-blue-600 transition mb-5">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Kembali ke Produk
    </a>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col md:flex-row fade-up animate-in">
        <!-- Image -->
        <div class="md:w-5/12 relative overflow-hidden bg-slate-50">
            <?php if ($product['image']): ?>
                <img src="<?= BASE_URL ?>/assets/images/products/<?= e($product['image']) ?>"
                     alt="<?= e($product['name']) ?>"
                     class="w-full h-72 md:h-full object-cover transition duration-500 hover:scale-105"
                     id="product-img">
            <?php else: ?>
                <div class="w-full h-72 md:h-full bg-gradient-to-br from-blue-50 to-slate-100 flex flex-col items-center justify-center text-gray-300">
                    <svg class="w-16 h-16 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span class="text-sm">Tidak ada gambar</span>
                </div>
            <?php endif; ?>
        </div>

        <!-- Detail -->
        <div class="md:w-7/12 p-6 md:p-8 flex flex-col gap-4">
            <div>
                <span class="inline-block bg-blue-50 text-blue-600 text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wide"><?= e($product['category']) ?></span>
                <h1 class="text-2xl font-extrabold text-gray-900 mt-2 leading-tight"><?= e($product['name']) ?></h1>
            </div>

            <div class="flex items-center gap-3">
                <p class="text-3xl font-extrabold text-blue-600"><?= formatRupiah((float)$product['price']) ?></p>
            </div>

            <?php if ($product['description']): ?>
            <p class="text-gray-600 text-sm leading-relaxed"><?= nl2br(e($product['description'])) ?></p>
            <?php endif; ?>

            <!-- Ukuran -->
            <?php
            $sizes = [];
            if (!empty($product['sizes'])) {
                $decoded = json_decode($product['sizes'], true);
                $sizes = is_array($decoded) ? $decoded : [];
            }
            ?>
            <?php if (!empty($sizes)): ?>
            <div>
                <p class="text-sm font-semibold text-gray-700 mb-2">Pilih Ukuran</p>
                <div class="flex flex-wrap gap-2" id="size-picker">
                    <?php foreach ($sizes as $sz): ?>
                    <button type="button" onclick="selectSize('<?= $sz ?>')"
                        data-size="<?= $sz ?>"
                        class="size-btn px-4 py-2 rounded-xl border-2 border-gray-200 text-sm font-bold text-gray-600 hover:border-blue-400 hover:text-blue-600 transition">
                        <?= $sz ?>
                    </button>
                    <?php endforeach; ?>
                </div>
                <input type="hidden" id="selected-size" name="size" value="">
                <p id="size-error" class="text-red-500 text-xs mt-1 hidden">Pilih ukuran terlebih dahulu</p>
            </div>
            <?php endif; ?>

            <!-- Stock indicator -->
            <div class="flex items-center gap-2">
                <?php if ($product['stock'] > 10): ?>
                    <span class="w-2 h-2 rounded-full bg-green-500 inline-block"></span>
                    <span class="text-sm text-green-700 font-medium">Stok tersedia (<?= $product['stock'] ?> pcs)</span>
                <?php elseif ($product['stock'] > 0): ?>
                    <span class="w-2 h-2 rounded-full bg-orange-400 inline-block"></span>
                    <span class="text-sm text-orange-600 font-medium">Stok terbatas (<?= $product['stock'] ?> pcs)</span>
                <?php else: ?>
                    <span class="w-2 h-2 rounded-full bg-red-400 inline-block"></span>
                    <span class="text-sm text-red-600 font-medium">Stok habis</span>
                <?php endif; ?>
            </div>

            <!-- Qty + Add to cart -->
            <?php if ($product['stock'] > 0): ?>
            <div class="flex items-center gap-3 mt-2">
                <div class="flex items-center border border-gray-200 rounded-xl overflow-hidden">
                    <button onclick="changeQty(-1)" class="w-10 h-10 flex items-center justify-center text-gray-600 hover:bg-gray-100 transition font-bold text-lg">−</button>
                    <span id="qty-display" class="w-10 text-center font-bold text-gray-800">1</span>
                    <button onclick="changeQty(1)" class="w-10 h-10 flex items-center justify-center text-gray-600 hover:bg-gray-100 transition font-bold text-lg">+</button>
                </div>
                <button id="add-btn" onclick="addToCartQty(<?= $product['id'] ?>)"
                    class="ripple flex-1 bg-blue-600 text-white py-2.5 rounded-xl hover:bg-blue-700 font-semibold transition shadow-sm shadow-blue-200 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    Tambah ke Keranjang
                </button>
            </div>
            <?php else: ?>
            <div class="bg-gray-100 text-gray-500 py-3 rounded-xl text-center font-semibold mt-2">Stok Habis</div>
            <?php endif; ?>

            <!-- Info chips -->
            <div class="flex flex-wrap gap-2 pt-2 border-t border-gray-100">
                <span class="flex items-center gap-1 text-xs text-gray-500 bg-gray-50 px-3 py-1.5 rounded-full">
                    <svg class="w-3.5 h-3.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Kualitas Terjamin
                </span>
                <span class="flex items-center gap-1 text-xs text-gray-500 bg-gray-50 px-3 py-1.5 rounded-full">
                    <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    Pengiriman Cepat
                </span>
            </div>
        </div>
    </div>
</div>

<script>
let qty = 1;
const maxStock = <?= (int)$product['stock'] ?>;
<?php
$sizes = [];
if (!empty($product['sizes'])) {
    $decoded = json_decode($product['sizes'], true);
    $sizes = is_array($decoded) ? $decoded : [];
}
?>
const hasSizes = <?= !empty($sizes) ? 'true' : 'false' ?>;

function changeQty(delta) {
    qty = Math.max(1, Math.min(maxStock, qty + delta));
    document.getElementById('qty-display').textContent = qty;
}

function selectSize(size) {
    document.querySelectorAll('.size-btn').forEach(btn => {
        const active = btn.dataset.size === size;
        btn.className = `size-btn px-4 py-2 rounded-xl border-2 text-sm font-bold transition ${
            active ? 'border-blue-500 bg-blue-50 text-blue-700' : 'border-gray-200 text-gray-600 hover:border-blue-400 hover:text-blue-600'
        }`;
    });
    document.getElementById('selected-size').value = size;
    document.getElementById('size-error')?.classList.add('hidden');
}

function addToCartQty(productId) {
    const csrf = getCsrf();
    if (!csrf) { window.location.href = getBaseUrl() + '/login'; return; }

    // Validasi ukuran
    if (hasSizes) {
        const size = document.getElementById('selected-size')?.value;
        if (!size) {
            document.getElementById('size-error')?.classList.remove('hidden');
            return;
        }
    }

    const btn = document.getElementById('add-btn');
    btn.disabled = true;
    btn.innerHTML = '<svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/></svg> Menambahkan...';

    const selectedSize = hasSizes ? (document.getElementById('selected-size')?.value || '') : '';

    const promises = Array.from({length: qty}, () =>
        fetch(getBaseUrl() + '/cart/add', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `product_id=${productId}&size=${encodeURIComponent(selectedSize)}&_csrf=${encodeURIComponent(csrf)}`
        }).then(r => r.json())
    );

    Promise.all(promises).then(results => {
        const last = results[results.length - 1];
        showToast(last.success ? `${qty} item ditambahkan ke keranjang!` : last.message, last.success ? 'success' : 'error');
        if (last.success) {
            btn.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> Ditambahkan!';
            btn.classList.replace('bg-blue-600', 'bg-green-500');
            const badge = document.getElementById('cart-badge');
            if (badge) { badge.textContent = last.count; badge.classList.remove('hidden'); }
            setTimeout(() => {
                btn.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg> Tambah ke Keranjang';
                btn.classList.replace('bg-green-500', 'bg-blue-600');
                btn.disabled = false;
            }, 2000);
        } else {
            btn.innerHTML = 'Tambah ke Keranjang';
            btn.disabled = false;
        }
    });
}
</script>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
