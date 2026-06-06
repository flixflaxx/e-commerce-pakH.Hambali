<?php
$product = $product ?? [];
$old     = $old ?? [];
$errors  = $errors ?? [];
$val     = fn($k) => $old[$k] ?? $product[$k] ?? '';
?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Kolom Kiri -->
    <div class="lg:col-span-2 space-y-6">
        
        <!-- Informasi Dasar -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <h3 class="text-base font-bold text-gray-900 mb-5 flex items-center gap-2">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Informasi Dasar
            </h3>
            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Produk <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="<?= e($val('name')) ?>" placeholder="Contoh: Seragam SD Putih Lengan Panjang"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:bg-white focus:border-blue-400 transition">
                    <?php if (!empty($errors['name'])): ?><p class="text-red-500 text-xs mt-1"><?= e($errors['name'][0]) ?></p><?php endif; ?>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Deskripsi</label>
                    <textarea name="description" rows="4" placeholder="Jelaskan detail produk, bahan, ukuran, dan keunggulan..."
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:bg-white focus:border-blue-400 transition resize-none"><?= e($val('description')) ?></textarea>
                </div>
            </div>
        </div>

        <!-- Harga & Inventaris -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <h3 class="text-base font-bold text-gray-900 mb-5 flex items-center gap-2">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 6v1m0 4v1m-3-5h6"/></svg>
                Harga & Inventaris
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <!-- Harga -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Harga (Rp) <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-medium">Rp</span>
                        <input type="number" name="price" value="<?= e($val('price')) ?>" min="0" placeholder="0"
                            class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:bg-white focus:border-blue-400 transition">
                    </div>
                    <?php if (!empty($errors['price'])): ?><p class="text-red-500 text-xs mt-1"><?= e($errors['price'][0]) ?></p><?php endif; ?>
                </div>

                <!-- Stok -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Stok <span class="text-red-500">*</span></label>
                    <input type="number" name="stock" value="<?= e($val('stock')) ?>" min="0" placeholder="0"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:bg-white focus:border-blue-400 transition">
                    <?php if (!empty($errors['stock'])): ?><p class="text-red-500 text-xs mt-1"><?= e($errors['stock'][0]) ?></p><?php endif; ?>
                </div>

                <!-- Berat -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Berat <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="number" name="weight" value="<?= e($val('weight') ?: 500) ?>" min="1" placeholder="500"
                            class="w-full pr-14 px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:bg-white focus:border-blue-400 transition">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm bg-gray-100 px-2 py-0.5 rounded-md">gram</span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Kolom Kanan -->
    <div class="space-y-6">
        
        <!-- Visibilitas & Status -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <h3 class="text-base font-bold text-gray-900 mb-5 flex items-center gap-2">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                Visibilitas Produk
            </h3>
            <label class="flex items-center justify-between cursor-pointer group p-3 bg-gray-50 rounded-xl border border-gray-100">
                <div>
                    <p class="text-sm font-bold text-gray-800">Status Aktif</p>
                    <p class="text-xs text-gray-500 mt-0.5">Tampilkan di toko</p>
                </div>
                <div class="relative">
                    <input type="checkbox" name="is_active" id="is_active" value="1"
                        class="sr-only peer"
                        <?= ($val('is_active') !== '' ? $val('is_active') : 1) ? 'checked' : '' ?>>
                    <div class="w-11 h-6 bg-gray-300 peer-checked:bg-blue-600 rounded-full transition"></div>
                    <div class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow transition peer-checked:translate-x-5"></div>
                </div>
            </label>
        </div>

        <!-- Organisasi & Varian -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <h3 class="text-base font-bold text-gray-900 mb-5 flex items-center gap-2">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                Organisasi Produk
            </h3>
            
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kategori Utama <span class="text-red-500">*</span></label>
                <input type="text" name="category" id="category-input" value="<?= e($val('category')) ?>"
                    placeholder="Contoh: Seragam SD, Batik..."
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:bg-white focus:border-blue-400 transition"
                    oninput="checkSizeCategory(this.value)">
                <?php if (!empty($errors['category'])): ?><p class="text-red-500 text-xs mt-1"><?= e($errors['category'][0]) ?></p><?php endif; ?>
            </div>

            <?php
            $sizeKeywords = ['baju','celana','seragam','kemeja','rok','kaos','jaket','jas','blazer','pakaian','bawahan','atasan'];
            $currentCat   = strtolower($val('category'));
            $hasSizes     = array_filter($sizeKeywords, fn($k) => str_contains($currentCat, $k));
            $savedSizes   = [];
            if (!empty($product['sizes'])) {
                $decoded = json_decode($product['sizes'], true);
                $savedSizes = is_array($decoded) ? $decoded : [];
            }
            if (!empty($old['sizes']) && is_array($old['sizes'])) {
                $savedSizes = $old['sizes'];
            }
            ?>
            <div id="size-section" style="<?= $hasSizes ? '' : 'display:none' ?>" class="pt-4 border-t border-gray-100">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Varian Ukuran</label>
                <div class="flex flex-wrap gap-2">
                    <?php foreach (['S','M','L','XL','XXL'] as $sz): ?>
                    <label class="cursor-pointer">
                        <input type="checkbox" name="sizes[]" value="<?= $sz ?>" class="sr-only peer"
                            <?= in_array($sz, $savedSizes) ? 'checked' : '' ?>>
                        <div class="px-3.5 py-1.5 rounded-lg border-2 text-sm font-bold transition select-none
                            peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-700
                            border-gray-200 text-gray-500 hover:border-gray-400 bg-white shadow-sm">
                            <?= $sz ?>
                        </div>
                    </label>
                    <?php endforeach; ?>
                </div>
                <p class="text-[11px] text-gray-400 mt-2 leading-tight">Berikan centang jika produk memiliki varian ukuran ini.</p>
            </div>
        </div>

        <!-- Media Gambar -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <h3 class="text-base font-bold text-gray-900 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Media Produk
            </h3>
            
            <?php if (!empty($product['image'])): ?>
                <div class="mb-4 relative group rounded-xl overflow-hidden border border-gray-200 shadow-sm">
                    <img id="img-preview" src="<?= BASE_URL ?>/assets/images/products/<?= e($product['image']) ?>" class="w-full h-48 object-cover">
                </div>
            <?php else: ?>
                <img id="img-preview" class="hidden w-full h-48 object-cover rounded-xl border border-blue-200 shadow-sm mb-4">
            <?php endif; ?>

            <div id="drop-zone"
                 class="border-2 border-dashed border-gray-300 bg-gray-50 rounded-xl p-6 text-center hover:border-blue-500 hover:bg-blue-50 transition cursor-pointer"
                 onclick="document.getElementById('image-input').click()"
                 ondragover="event.preventDefault(); this.classList.add('border-blue-500','bg-blue-50')"
                 ondragleave="this.classList.remove('border-blue-500','bg-blue-50')"
                 ondrop="handleDrop(event)">
                <svg class="w-8 h-8 text-blue-500 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                </svg>
                <p class="text-sm text-gray-700 font-bold mb-1">Upload Gambar Baru</p>
                <p class="text-xs text-gray-500 font-medium">Klik atau drag & drop file ke sini</p>
                <p class="text-[11px] text-gray-400 mt-2">Format: JPG, PNG, WEBP (Max 2MB)</p>
            </div>
            <input type="file" id="image-input" name="image" accept="image/jpeg,image/png,image/webp" class="hidden" onchange="previewImage(this)">
            <p id="file-name" class="text-xs text-gray-600 font-semibold mt-3 text-center hidden"></p>
        </div>

    </div>
</div>

<script>
const SIZE_KEYWORDS = ['baju','celana','seragam','kemeja','rok','kaos','jaket','jas','blazer','pakaian','bawahan','atasan'];

function checkSizeCategory(val) {
    const lower = val.toLowerCase();
    const show = SIZE_KEYWORDS.some(k => lower.includes(k));
    document.getElementById('size-section').style.display = show ? '' : 'none';
}

function previewImage(input) {
    if (!input.files || !input.files[0]) return;
    const file = input.files[0];
    const reader = new FileReader();
    reader.onload = e => {
        const preview = document.getElementById('img-preview');
        const placeholder = document.getElementById('img-placeholder');
        preview.src = e.target.result;
        preview.classList.remove('hidden');
        if (placeholder) placeholder.classList.add('hidden');
        const fileNameEl = document.getElementById('file-name');
        if(fileNameEl) {
            fileNameEl.textContent = 'Terpilih: ' + file.name;
            fileNameEl.classList.remove('hidden');
        }
    };
    reader.readAsDataURL(file);
}

function handleDrop(e) {
    e.preventDefault();
    document.getElementById('drop-zone').classList.remove('border-blue-500','bg-blue-50');
    const file = e.dataTransfer.files[0];
    if (!file) return;
    const input = document.getElementById('image-input');
    const dt = new DataTransfer();
    dt.items.add(file);
    input.files = dt.files;
    previewImage(input);
}
</script>
