<?php ob_start(); ?>

<!-- Hero banner -->
<div class="relative bg-gradient-to-br from-blue-700 to-blue-600 rounded-3xl overflow-hidden mb-16 shadow-xl shadow-blue-200 flex flex-col md:flex-row items-center border border-blue-500">
    <div class="relative z-10 p-8 md:p-12 md:w-1/2">
        <span class="inline-block px-3 py-1 bg-blue-400/30 text-blue-50 rounded-full text-xs font-bold tracking-wider mb-4 border border-blue-400/50 fade-up">TERPERCAYA SEJAK 2020</span>
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-white mb-4 leading-tight fade-up" style="animation-delay: 100ms">Seragam Sekolah<br>Kualitas <span class="text-yellow-300">Terbaik</span></h1>
        <p class="text-blue-100 text-sm md:text-base max-w-md mb-8 leading-relaxed fade-up" style="animation-delay: 200ms">Tampil rapi dan percaya diri di sekolah. Temukan seragam SD, SMP, hingga SMA dengan bahan premium dan harga terjangkau.</p>
        <div class="flex items-center gap-4 fade-up" style="animation-delay: 300ms">
            <a href="<?= BASE_URL ?>/products" class="ripple px-6 py-3 bg-white text-blue-700 font-bold rounded-xl shadow-lg hover:bg-gray-50 transition flex items-center gap-2">
                Belanja Sekarang
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
            </a>
        </div>
    </div>
    <div class="relative z-10 w-full md:w-1/2 h-64 md:h-[450px] fade-up" style="animation-delay: 400ms">
        <img src="<?= BASE_URL ?>/assets/images/hero-illustration.png" alt="Hero Image" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-blue-700 to-transparent md:bg-gradient-to-l"></div>
    </div>
    <!-- Decorative circles -->
    <div class="absolute -left-12 -top-12 w-48 h-48 bg-white/10 rounded-full blur-2xl"></div>
    <div class="absolute right-1/4 bottom-1/4 w-32 h-32 bg-yellow-400/20 rounded-full blur-xl"></div>
</div>

<!-- Features Section -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16">
    <div class="fade-up bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex flex-col items-center text-center card-hover">
        <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-4">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
        </div>
        <h3 class="font-bold text-gray-900 mb-2">Kualitas Premium</h3>
        <p class="text-gray-500 text-sm">Bahan tebal, adem, dan tidak mudah luntur meski dicuci berkali-kali.</p>
    </div>
    <div class="fade-up bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex flex-col items-center text-center card-hover" style="animation-delay: 100ms">
        <div class="w-14 h-14 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center mb-4">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <h3 class="font-bold text-gray-900 mb-2">Harga Terjangkau</h3>
        <p class="text-gray-500 text-sm">Harga pas di kantong untuk semua kelangan pelajar dan orang tua.</p>
    </div>
    <div class="fade-up bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex flex-col items-center text-center card-hover" style="animation-delay: 200ms">
        <div class="w-14 h-14 bg-orange-50 text-orange-600 rounded-2xl flex items-center justify-center mb-4">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
        </div>
        <h3 class="font-bold text-gray-900 mb-2">Pengiriman Cepat</h3>
        <p class="text-gray-500 text-sm">Pesanan langsung diproses dan dikirim di hari yang sama.</p>
    </div>
</div>


<!-- CTA Section -->
<div class="bg-slate-900 rounded-3xl overflow-hidden shadow-xl fade-up relative">
    <div class="absolute right-0 top-0 w-64 h-64 bg-blue-600/20 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
    <div class="absolute left-0 bottom-0 w-48 h-48 bg-purple-600/20 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2"></div>
    
    <div class="relative z-10 px-8 py-14 md:py-20 text-center flex flex-col items-center">
        <h2 class="text-2xl md:text-4xl font-extrabold text-white mb-4">Siap untuk Berbelanja?</h2>
        <p class="text-slate-300 max-w-lg mb-8 text-sm md:text-base">Temukan semua seragam yang kamu butuhkan dengan harga terbaik. Ribuan pelanggan telah membuktikan kualitas produk kami.</p>
        <a href="<?= BASE_URL ?>/products" class="ripple px-8 py-3.5 bg-blue-500 hover:bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-500/30 transition transform hover:-translate-y-1">
            Mulai Belanja Sekarang
        </a>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
