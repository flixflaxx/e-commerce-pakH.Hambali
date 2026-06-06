<?php
$pageTitle = APP_NAME . ' - Produk';
ob_start();
?>

<!-- Header Katalog -->
<div id="katalog" class="mb-6 fade-up">
    <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900">Katalog Produk</h1>
    <p class="text-sm text-gray-500 mt-1 mb-6">Pilih seragam sesuai jenjang pendidikanmu</p>
    
    <!-- Search & filter -->
<div class="flex flex-col sm:flex-row gap-3 mb-6 fade-up">
    <div class="relative flex-1">
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <input type="text" id="search" placeholder="Cari produk seragam..."
            class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl bg-white text-sm focus:border-blue-400 transition shadow-sm">
    </div>
    <select id="category-filter" class="border border-gray-200 rounded-xl px-4 py-2.5 bg-white text-sm focus:border-blue-400 transition shadow-sm text-gray-700">
        <option value="">Semua Kategori</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?= e($cat) ?>"><?= e($cat) ?></option>
        <?php endforeach; ?>
    </select>
</div>

<!-- Product grid -->
<div id="product-grid" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
    <?php foreach ($products as $i => $p): ?>
    <div class="product-card card-hover bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm fade-up"
         style="animation-delay: <?= $i * 60 ?>ms"
         data-name="<?= e(strtolower($p['name'])) ?>"
         data-category="<?= e($p['category']) ?>">

        <a href="<?= BASE_URL ?>/products/<?= $p['id'] ?>" class="block relative overflow-hidden">
            <?php if ($p['image']): ?>
                <img src="<?= BASE_URL ?>/assets/images/products/<?= e($p['image']) ?>"
                     alt="<?= e($p['name']) ?>"
                     class="w-full h-44 object-cover transition duration-300 hover:scale-105">
            <?php else: ?>
                <div class="w-full h-44 bg-gradient-to-br from-blue-50 to-slate-100 flex flex-col items-center justify-center text-gray-300">
                    <svg class="w-10 h-10 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span class="text-xs">No Image</span>
                </div>
            <?php endif; ?>
            <?php if ($p['stock'] <= 5 && $p['stock'] > 0): ?>
                <span class="absolute top-2 left-2 bg-orange-500 text-white text-xs px-2 py-0.5 rounded-full font-semibold">Sisa <?= $p['stock'] ?></span>
            <?php elseif ($p['stock'] == 0): ?>
                <span class="absolute top-2 left-2 bg-gray-500 text-white text-xs px-2 py-0.5 rounded-full font-semibold">Habis</span>
            <?php endif; ?>
        </a>

        <div class="p-3.5">
            <span class="text-xs text-blue-500 font-medium uppercase tracking-wide"><?= e($p['category']) ?></span>
            <a href="<?= BASE_URL ?>/products/<?= $p['id'] ?>">
                <h3 class="font-semibold text-gray-900 text-sm mt-0.5 leading-snug hover:text-blue-600 transition line-clamp-2"><?= e($p['name']) ?></h3>
            </a>
            <p class="text-blue-600 font-bold mt-1.5 text-sm"><?= formatRupiah((float)$p['price']) ?></p>
            <div class="mt-3">
                <?php if ($p['stock'] > 0): ?>
                    <button onclick="addToCart(<?= $p['id'] ?>, this)"
                        class="ripple w-full bg-blue-600 text-white py-2 rounded-xl hover:bg-blue-700 text-xs font-semibold transition shadow-sm shadow-blue-100 flex items-center justify-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah
                    </button>
                <?php else: ?>
                    <button disabled class="w-full bg-gray-100 text-gray-400 py-2 rounded-xl text-xs font-semibold cursor-not-allowed">
                        Stok Habis
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div id="no-results" class="hidden text-center py-16 text-gray-400">
    <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
    </svg>
    <p class="font-medium">Produk tidak ditemukan</p>
    <p class="text-sm mt-1">Coba kata kunci lain</p>
</div>

<script>
const searchInput = document.getElementById('search');
const categoryFilter = document.getElementById('category-filter');

function filterProducts() {
    const q = searchInput.value.toLowerCase();
    const cat = categoryFilter.value.toLowerCase();
    const cards = document.querySelectorAll('.product-card');
    let visible = 0;
    cards.forEach(card => {
        const match = (!q || card.dataset.name.includes(q)) && (!cat || card.dataset.category.toLowerCase() === cat);
        card.style.display = match ? '' : 'none';
        if (match) visible++;
    });
    document.getElementById('no-results').classList.toggle('hidden', visible > 0);
}

searchInput.addEventListener('input', filterProducts);
categoryFilter.addEventListener('change', filterProducts);

// Override addToCart is no longer needed here, handled cleanly by cart.js
</script>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
