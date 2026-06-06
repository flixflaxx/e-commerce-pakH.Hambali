<?php
$pageTitle = 'Checkout - ' . APP_NAME;
$errors = \App\core\Session::getFlash('errors') ?? [];
$old    = \App\core\Session::getFlash('old') ?? [];
$selectedMethod = $old['payment_method'] ?? 'cod';
ob_start();
?>

<!-- Steps -->
<div class="flex items-center justify-center gap-2 mb-8 text-sm">
    <div class="flex items-center gap-2">
        <div class="w-7 h-7 rounded-full bg-green-500 text-white flex items-center justify-center text-xs font-bold">✓</div>
        <span class="hidden sm:inline text-green-600 font-medium">Keranjang</span>
    </div>
    <div class="w-8 h-px bg-gray-300"></div>
    <div class="flex items-center gap-2">
        <div class="w-7 h-7 rounded-full bg-blue-600 text-white flex items-center justify-center text-xs font-bold">2</div>
        <span class="hidden sm:inline text-blue-600 font-semibold">Pengiriman & Pembayaran</span>
    </div>
    <div class="w-8 h-px bg-gray-300"></div>
    <div class="flex items-center gap-2 text-gray-400">
        <div class="w-7 h-7 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center text-xs font-bold">3</div>
        <span class="hidden sm:inline">Konfirmasi</span>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-5 gap-6 items-start">

    <!-- Form -->
    <div class="lg:col-span-3 fade-up animate-in">
        <form method="POST" action="<?= BASE_URL ?>/orders" id="checkout-form" class="flex flex-col gap-5">
            <?= \App\core\Csrf::field() ?>
            <input type="hidden" name="destination_city_id" id="destination_city_id" value="<?= e($old['destination_city_id'] ?? '') ?>">
            <input type="hidden" name="destination_city" id="destination_city_name" value="<?= e($old['destination_city'] ?? '') ?>">
            <input type="hidden" name="shipping_cost" id="shipping_cost" value="<?= e($old['shipping_cost'] ?? '0') ?>">
            <input type="hidden" name="shipping_service" id="shipping_service" value="<?= e($old['shipping_service'] ?? '') ?>">

            <!-- Shipping data -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="font-bold text-gray-900 text-base mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Data Pengiriman
                </h2>
                <div class="flex flex-col gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Penerima</label>
                        <input type="text" name="recipient_name"
                            value="<?= e($old['recipient_name'] ?? \App\core\Auth::user()['name'] ?? '') ?>"
                            placeholder="Nama lengkap penerima"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:border-blue-400 transition bg-gray-50 focus:bg-white">
                        <?php if (!empty($errors['recipient_name'])): ?><p class="text-red-500 text-xs mt-1"><?= e($errors['recipient_name'][0]) ?></p><?php endif; ?>
                    </div>

                    <!-- Provinsi & Kota -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Provinsi</label>
                            <select id="province-select" onchange="loadCities(this.value)"
                                class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:border-blue-400 transition bg-gray-50 focus:bg-white">
                                <option value="">Memuat provinsi...</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kota / Kabupaten</label>
                            <select id="city-select" onchange="onCityChange(this)"
                                class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:border-blue-400 transition bg-gray-50 focus:bg-white">
                                <option value="">-- Pilih Provinsi Dahulu --</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Alamat Lengkap</label>
                        <textarea name="address" rows="3" placeholder="Jl. Contoh No. 1, RT/RW, Kelurahan, Kecamatan"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:border-blue-400 transition bg-gray-50 focus:bg-white resize-none"><?= e($old['address'] ?? '') ?></textarea>
                        <?php if (!empty($errors['address'])): ?><p class="text-red-500 text-xs mt-1"><?= e($errors['address'][0]) ?></p><?php endif; ?>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nomor HP / WhatsApp</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-medium">+62</span>
                            <input type="text" name="phone" value="<?= e($old['phone'] ?? '') ?>" placeholder="8xx xxxx xxxx"
                                class="w-full pl-12 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:border-blue-400 transition bg-gray-50 focus:bg-white">
                        </div>
                        <?php if (!empty($errors['phone'])): ?><p class="text-red-500 text-xs mt-1"><?= e($errors['phone'][0]) ?></p><?php endif; ?>
                    </div>

                    <!-- Ongkir -->
                    <div id="ongkir-section" class="hidden">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Layanan Pengiriman (JNE)</label>
                        <div id="ongkir-loading" class="hidden text-xs text-gray-400 flex items-center gap-2 py-2">
                            <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/></svg>
                            Menghitung ongkos kirim...
                        </div>
                        <div id="ongkir-options" class="flex flex-col gap-2"></div>
                    </div>
                </div>
            </div>

            <!-- Payment -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="font-bold text-gray-900 text-base mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                    Metode Pembayaran
                </h2>

                <div class="grid grid-cols-2 gap-3 mb-4" id="payment-methods-container">
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="cod" class="sr-only payment-radio"
                            <?= $selectedMethod === 'cod' ? 'checked' : '' ?>
                            onchange="selectPayment('cod')">
                        <div id="opt-cod" class="payment-card rounded-xl border-2 p-4 flex flex-col items-center gap-2 transition <?= $selectedMethod === 'cod' ? 'border-blue-500 bg-blue-50' : 'border-gray-200 bg-white hover:border-gray-300' ?>">
                            <div class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center">
                                <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                            <span class="text-xs font-bold text-gray-800">Bayar di Tempat</span>
                            <span class="text-xs text-gray-400 text-center leading-tight">COD — bayar tunai saat barang tiba</span>
                        </div>
                    </label>
                    
                    <!-- Dynamic methods will be injected here -->
                </div>

                <?php if (!empty($errors['payment_method'])): ?><p class="text-red-500 text-xs mb-3"><?= e($errors['payment_method'][0]) ?></p><?php endif; ?>

                <div id="info-cod" class="<?= $selectedMethod === 'cod' ? '' : 'hidden' ?> bg-orange-50 border border-orange-100 rounded-xl p-3.5 text-xs text-orange-800">
                    <p class="font-bold mb-1.5">Informasi COD</p>
                    <ul class="space-y-1 text-orange-700 list-disc list-inside">
                        <li>Bayar tunai saat barang diterima kurir</li>
                        <li>Siapkan uang pas sesuai total (termasuk ongkir)</li>
                        <li>Admin akan memproses & mengirim pesanan</li>
                    </ul>
                </div>

                <div id="info-transfer" class="<?= $selectedMethod !== 'cod' ? '' : 'hidden' ?> bg-blue-50 border border-blue-100 rounded-xl p-3.5 text-xs text-blue-800">
                    <p class="font-bold mb-1.5">Pembayaran Duitku</p>
                    <ul class="space-y-1 text-blue-700 list-disc list-inside">
                        <li>Virtual Account / QRIS akan ditampilkan setelah pesanan dibuat</li>
                        <li>Nominal pembayaran sudah termasuk biaya admin (jika ada)</li>
                        <li>Pembayaran otomatis terkonfirmasi</li>
                    </ul>
                </div>
            </div>

            <button type="submit" id="submit-btn"
                class="ripple w-full bg-blue-600 text-white py-3.5 rounded-xl hover:bg-blue-700 font-semibold transition shadow-sm shadow-blue-200 flex items-center justify-center gap-2">
                <span id="btn-text">Buat Pesanan</span>
                <svg id="spinner" class="hidden w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                </svg>
            </button>
        </form>
    </div>

    <!-- Summary -->
    <div class="lg:col-span-2 fade-up animate-in" style="animation-delay:100ms">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sticky top-20">
            <h3 class="font-bold text-gray-900 mb-4">Ringkasan Pesanan</h3>
            <div class="flex flex-col gap-2.5 max-h-52 overflow-y-auto pr-1">
                <?php foreach ($cart['items'] as $item): ?>
                <div class="flex justify-between items-center text-sm">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="shrink-0 w-5 h-5 bg-blue-100 text-blue-700 rounded-full text-xs flex items-center justify-center font-bold"><?= $item['quantity'] ?></span>
                        <span class="text-gray-700 truncate"><?= e($item['name']) ?></span>
                    </div>
                    <span class="font-medium text-gray-900 shrink-0 ml-2"><?= formatRupiah($item['price'] * $item['quantity']) ?></span>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="border-t border-dashed border-gray-200 mt-4 pt-4 space-y-2">
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Subtotal</span><span><?= formatRupiah($cart['total']) ?></span>
                </div>
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Ongkos Kirim</span>
                    <span id="summary-ongkir" class="text-gray-400 text-xs">Pilih kota dulu</span>
                </div>
                <div class="border-t border-gray-100 pt-2 flex justify-between font-bold text-base">
                    <span>Total</span>
                    <span id="summary-total" class="text-blue-600"><?= formatRupiah($cart['total']) ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const BASE_URL_JS = document.querySelector('meta[name="base-url"]').content;
const subtotal = <?= (float)$cart['total'] ?>;
const totalQty = <?= array_sum(array_column($cart['items'], 'quantity')) ?>;

// Load provinsi
fetch(BASE_URL_JS + '/api/provinces')
    .then(r => r.json())
    .then(data => {
        const sel = document.getElementById('province-select');
        sel.innerHTML = '<option value="">-- Pilih Provinsi --</option>';
        (data.data || []).forEach(p => {
            const opt = document.createElement('option');
            opt.value = p.province_id;
            opt.textContent = p.province;
            sel.appendChild(opt);
        });
        if (sel.value) {
            loadCities(sel.value);
        }
    }).catch(() => {
        document.getElementById('province-select').innerHTML = '<option value="">Gagal memuat provinsi</option>';
    });

function loadCities(provinceId) {
    const citySelect = document.getElementById('city-select');
    if (!provinceId) {
        citySelect.innerHTML = '<option value="">-- Pilih Provinsi Dahulu --</option>';
        document.getElementById('ongkir-section').classList.add('hidden');
        document.getElementById('destination_city_id').value = '';
        updateSummary(0);
        return;
    }

    citySelect.innerHTML = '<option value="">Memuat kota...</option>';
    document.getElementById('ongkir-section').classList.add('hidden');
    document.getElementById('destination_city_id').value = '';
    updateSummary(0);

    fetch(BASE_URL_JS + '/api/cities/' + provinceId)
        .then(r => r.json())
        .then(data => {
            citySelect.innerHTML = '<option value="">-- Pilih Kota --</option>';
            (data.data || []).forEach(c => {
                const opt = document.createElement('option');
                opt.value = c.city_id;
                opt.dataset.name = c.type + ' ' + c.city_name;
                opt.textContent = c.type + ' ' + c.city_name;
                citySelect.appendChild(opt);
            });
        }).catch(() => {
            citySelect.innerHTML = '<option value="">Gagal memuat kota</option>';
        });
}

function onCityChange(sel) {
    const cityId = sel.value;
    const cityName = sel.options[sel.selectedIndex]?.dataset.name || '';
    document.getElementById('destination_city_id').value = cityId;
    document.getElementById('destination_city_name').value = cityName;
    if (!cityId) { document.getElementById('ongkir-section').classList.add('hidden'); updateSummary(0); return; }
    loadOngkir(cityId);
}

function loadOngkir(cityId) {
    const section  = document.getElementById('ongkir-section');
    const loading  = document.getElementById('ongkir-loading');
    const options  = document.getElementById('ongkir-options');
    section.classList.remove('hidden');
    loading.classList.remove('hidden');
    options.innerHTML = '';
    document.getElementById('shipping_cost').value = '0';
    document.getElementById('shipping_service').value = '';
    updateSummary(0);

    const weight = Math.max(500, totalQty * 500);
    fetch(BASE_URL_JS + '/api/shipping-cost', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'city_id=' + cityId + '&weight=' + weight + '&_csrf=' + encodeURIComponent(document.querySelector('meta[name="csrf-token"]').content)
    })
    .then(r => r.json())
    .then(data => {
        loading.classList.add('hidden');
        if (!data.success || !data.data?.length) {
            options.innerHTML = '<p class="text-xs text-red-500 py-2">Ongkir tidak tersedia untuk kota ini.</p>';
            return;
        }
        data.data.forEach((item, i) => {
            const div = document.createElement('label');
            div.className = 'cursor-pointer flex items-center gap-3 p-3 border-2 border-gray-200 rounded-xl hover:border-blue-300 transition';
            div.innerHTML = `
                <input type="radio" name="_ship" class="sr-only" onchange="selectShipping(${item.cost}, '${item.service}', this)">
                <div class="flex-1">
                    <p class="text-sm font-semibold text-gray-800">JNE ${item.service}</p>
                    <p class="text-xs text-gray-500">${item.description} &bull; Estimasi ${item.etd} hari</p>
                </div>
                <span class="font-bold text-blue-600 text-sm">Rp ${Number(item.cost).toLocaleString('id-ID')}</span>
            `;
            options.appendChild(div);
        });
    })
    .catch(() => {
        loading.classList.add('hidden');
        options.innerHTML = '<p class="text-xs text-red-500 py-2">Gagal memuat ongkir.</p>';
    });
}

function selectShipping(cost, service, radio) {
    document.getElementById('shipping_cost').value = cost;
    document.getElementById('shipping_service').value = service;
    updateSummary(cost);
    document.querySelectorAll('#ongkir-options label').forEach(l => {
        l.className = 'cursor-pointer flex items-center gap-3 p-3 border-2 border-gray-200 rounded-xl hover:border-blue-300 transition';
    });
    radio.closest('label').className = 'cursor-pointer flex items-center gap-3 p-3 border-2 border-blue-500 bg-blue-50 rounded-xl transition';
}

function updateSummary(shippingCost) {
    const total = subtotal + shippingCost;
    const ongkirEl = document.getElementById('summary-ongkir');
    if (shippingCost > 0) {
        ongkirEl.textContent = 'Rp ' + Number(shippingCost).toLocaleString('id-ID');
        ongkirEl.className = 'font-medium text-gray-800 text-sm';
    } else {
        ongkirEl.textContent = document.getElementById('destination_city_id').value ? 'Pilih layanan' : 'Pilih kota dulu';
        ongkirEl.className = 'text-gray-400 text-xs';
    }
    document.getElementById('summary-total').textContent = 'Rp ' + Number(total).toLocaleString('id-ID');
    
    // Fetch payment methods from Duitku if total > 0
    if (total > 0) {
        fetchPaymentMethods(total);
    }
}

function fetchPaymentMethods(amount) {
    fetch(BASE_URL_JS + '/api/payment-methods', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'amount=' + amount + '&_csrf=' + encodeURIComponent(document.querySelector('meta[name="csrf-token"]').content)
    })
    .then(r => r.json())
    .then(data => {
        if (data.success && data.data) {
            renderPaymentMethods(data.data);
        }
    }).catch(e => console.error(e));
}

function renderPaymentMethods(methods) {
    const container = document.getElementById('payment-methods-container');
    // Remove existing dynamic methods
    container.querySelectorAll('.dynamic-method').forEach(el => el.remove());
    
    methods.forEach(method => {
        const div = document.createElement('label');
        div.className = 'cursor-pointer dynamic-method';
        const isSelected = document.querySelector('input[name="payment_method"]:checked')?.value === method.paymentMethod;
        
        div.innerHTML = `
            <input type="radio" name="payment_method" value="${method.paymentMethod}" class="sr-only payment-radio" onchange="selectPayment('${method.paymentMethod}')" ${isSelected ? 'checked' : ''}>
            <div id="opt-${method.paymentMethod}" class="payment-card rounded-xl border-2 p-4 flex flex-col items-center justify-center gap-2 transition ${isSelected ? 'border-blue-500 bg-blue-50' : 'border-gray-200 bg-white hover:border-gray-300'} text-center h-full">
                <img src="${method.paymentImage}" alt="${method.paymentName}" class="h-8 object-contain">
                <span class="text-xs font-bold text-gray-800 mt-auto">${method.paymentName}</span>
                <span class="text-[10px] text-gray-400 leading-tight">Biaya: Rp ${Number(method.totalFee).toLocaleString('id-ID')}</span>
            </div>
        `;
        container.appendChild(div);
    });
}

function selectPayment(method) {
    const isCod = method === 'cod';
    
    // Reset all cards
    document.querySelectorAll('.payment-card').forEach(card => {
        card.className = card.className.replace('border-blue-500 bg-blue-50', 'border-gray-200 bg-white hover:border-gray-300');
    });
    
    // Highlight selected card
    const selected = document.getElementById('opt-' + method);
    if (selected) {
        selected.className = selected.className.replace('border-gray-200 bg-white hover:border-gray-300', 'border-blue-500 bg-blue-50');
    }
    
    document.getElementById('info-cod').classList.toggle('hidden', !isCod);
    document.getElementById('info-transfer').classList.toggle('hidden', isCod);
}

// Initial fetch if cart total is ready
if (subtotal > 0) {
    fetchPaymentMethods(subtotal);
}

document.getElementById('checkout-form').addEventListener('submit', function(e) {
    if (!document.getElementById('destination_city_id').value) {
        e.preventDefault(); alert('Pilih kota tujuan pengiriman terlebih dahulu.'); return;
    }
    if (!document.getElementById('shipping_service').value) {
        e.preventDefault(); alert('Pilih layanan pengiriman terlebih dahulu.'); return;
    }
    document.getElementById('submit-btn').disabled = true;
    document.getElementById('btn-text').textContent = 'Memproses...';
    document.getElementById('spinner').classList.remove('hidden');
});
</script>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
