<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? APP_NAME) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="<?= e(\App\core\Csrf::generate()) ?>">
    <meta name="base-url" content="<?= BASE_URL ?>">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        * { font-family: 'Inter', sans-serif; }

        .fade-up { opacity: 0; transform: translateY(24px); transition: opacity .5s ease, transform .5s ease; }
        .fade-up.animate-in { opacity: 1; transform: translateY(0); }

        .ripple { position: relative; overflow: hidden; }
        .ripple-effect {
            position: absolute; border-radius: 50%;
            background: rgba(255,255,255,0.35);
            transform: scale(0); animation: ripple .6s linear;
            pointer-events: none;
        }
        @keyframes ripple { to { transform: scale(4); opacity: 0; } }

        .nav-link { position: relative; }
        .nav-link::after {
            content: ''; position: absolute; bottom: -2px; left: 0;
            width: 0; height: 2px; background: #2563eb;
            transition: width .25s ease;
        }
        .nav-link:hover::after, .nav-link.active::after { width: 100%; }

        input:focus, textarea:focus, select:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(37,99,235,.15);
        }

        .card-hover { transition: transform .2s ease, box-shadow .2s ease; }
        .card-hover:hover { transform: translateY(-3px); box-shadow: 0 12px 28px rgba(0,0,0,.08); }

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex flex-col">

<!-- Global Preloader -->
<div id="global-preloader" class="fixed inset-0 bg-white z-[9999] flex flex-col items-center justify-center transition-opacity duration-500">
    <div class="relative w-20 h-20 mb-6">
        <div class="absolute inset-0 bg-blue-200 rounded-full animate-ping opacity-75"></div>
        <div class="relative w-full h-full bg-blue-600 rounded-full flex items-center justify-center shadow-lg shadow-blue-300 animate-bounce">
            <svg class="w-9 h-9 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
            </svg>
        </div>
    </div>
    <p class="text-xs font-black text-gray-400 tracking-widest animate-pulse uppercase">Memuat Toko</p>
</div>

<!-- Navbar -->
<script>
    window.isLoggedIn = <?= \App\core\Auth::check() ? 'true' : 'false' ?>;
</script>
<nav class="bg-white/90 backdrop-blur border-b border-gray-100 sticky top-0 z-40 shadow-sm">
    <div class="max-w-6xl mx-auto px-4">
        <div class="flex items-center justify-between h-16">

            <!-- Logo -->
            <a href="<?= BASE_URL ?>/" class="flex items-center gap-2.5 group">
                <div class="w-9 h-9 bg-blue-600 rounded-xl flex items-center justify-center shadow-sm group-hover:bg-blue-700 transition">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
                <div class="hidden sm:block">
                    <p class="text-sm font-bold text-gray-900 leading-tight">Toko Seragam</p>
                    <p class="text-xs text-gray-500 leading-tight">Pak H. Hambali</p>
                </div>
            </a>

            <!-- Desktop nav -->
            <div class="hidden md:flex items-center gap-1">
                <a href="<?= BASE_URL ?>/products" class="nav-link px-3 py-2 text-sm text-gray-600 hover:text-gray-900 rounded-lg hover:bg-gray-50 transition">Produk</a>

                <?php if (\App\core\Auth::check()):
                    $authUser = \App\core\Auth::user();
                    $firstName = explode(' ', $authUser['name'])[0];
                ?>
                    <a href="<?= BASE_URL ?>/cart" class="relative px-3 py-2 text-sm text-gray-600 hover:text-gray-900 rounded-lg hover:bg-gray-50 transition flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        Keranjang
                        <span id="cart-badge" class="<?= empty($_SESSION['cart']['items']) ? 'hidden' : '' ?> absolute -top-0.5 right-0 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center font-bold leading-none">
                            <?= count($_SESSION['cart']['items'] ?? []) ?>
                        </span>
                    </a>
                    <a href="<?= BASE_URL ?>/orders/history" class="nav-link px-3 py-2 text-sm text-gray-600 hover:text-gray-900 rounded-lg hover:bg-gray-50 transition">Pesanan</a>

                    <?php if (\App\core\Auth::isAdmin()): ?>
                        <a href="<?= BASE_URL ?>/admin/dashboard" class="px-3 py-2 text-sm text-purple-600 hover:text-purple-800 hover:bg-purple-50 rounded-lg transition flex items-center gap-1 font-medium">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                            </svg>
                            Admin
                        </a>
                    <?php endif; ?>

                    <!-- User pill -->
                    <div class="relative ml-1" id="user-menu-wrapper">
                        <button onclick="toggleUserMenu()" class="flex items-center gap-2 pl-2 pr-3 py-1.5 bg-gray-100 hover:bg-gray-200 rounded-full text-sm transition">
                            <div class="w-7 h-7 rounded-full bg-gradient-to-br from-blue-500 to-blue-700 text-white flex items-center justify-center font-bold text-xs shadow-sm">
                                <?= strtoupper(substr($authUser['name'], 0, 1)) ?>
                            </div>
                            <span class="text-gray-700 font-medium max-w-[80px] truncate">Hi, <?= e($firstName) ?></span>
                            <?php if ($authUser['role'] === 'admin'): ?>
                                <span class="bg-purple-100 text-purple-700 text-xs px-1.5 py-0.5 rounded-full font-semibold">Admin</span>
                            <?php endif; ?>
                            <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div id="user-dropdown" class="hidden absolute right-0 mt-2 w-48 bg-white border border-gray-100 rounded-2xl shadow-xl py-1.5 z-50 animate-in">
                            <div class="px-4 py-2.5 border-b border-gray-100">
                                <p class="text-xs text-gray-400">Login sebagai</p>
                                <p class="text-sm font-semibold text-gray-800 truncate"><?= e($authUser['name']) ?></p>
                                <p class="text-xs text-gray-400 truncate"><?= e($authUser['email']) ?></p>
                            </div>
                            <a href="<?= BASE_URL ?>/orders/history" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                Pesanan Saya
                            </a>
                            <form method="POST" action="<?= BASE_URL ?>/logout">
                                <?= \App\core\Csrf::field() ?>
                                <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>

                <?php else: ?>
                    <a href="<?= BASE_URL ?>/login" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-900 transition">Masuk</a>
                    <a href="<?= BASE_URL ?>/register" class="ripple px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 text-sm font-semibold transition shadow-sm shadow-blue-200">Daftar</a>
                <?php endif; ?>
            </div>

            <!-- Hamburger -->
            <button id="hamburger" class="md:hidden p-2 text-gray-600 hover:bg-gray-100 rounded-xl transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        <!-- Mobile menu -->
        <div id="mobile-menu" class="hidden md:hidden pb-4 border-t border-gray-100 pt-3 flex flex-col gap-1">
            <?php if (\App\core\Auth::check()):
                $authUser = \App\core\Auth::user();
                $firstName = explode(' ', $authUser['name'])[0];
            ?>
                <div class="flex items-center gap-3 px-3 py-3 mb-1 bg-blue-50 rounded-xl">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-blue-700 text-white flex items-center justify-center font-bold">
                        <?= strtoupper(substr($authUser['name'], 0, 1)) ?>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-800">Hi, <?= e($firstName) ?>!</p>
                        <p class="text-xs text-gray-500"><?= e($authUser['email']) ?></p>
                    </div>
                    <?php if ($authUser['role'] === 'admin'): ?>
                        <span class="ml-auto bg-purple-100 text-purple-700 text-xs px-2 py-0.5 rounded-full font-semibold">Admin</span>
                    <?php endif; ?>
                </div>
                <a href="<?= BASE_URL ?>/products" class="px-3 py-2.5 text-gray-700 hover:bg-gray-100 rounded-xl text-sm">Produk</a>
                <a href="<?= BASE_URL ?>/cart" class="px-3 py-2.5 text-gray-700 hover:bg-gray-100 rounded-xl text-sm flex justify-between items-center">
                    Keranjang
                    <?php $cartCount = count($_SESSION['cart']['items'] ?? []); if ($cartCount > 0): ?>
                        <span class="bg-red-500 text-white text-xs rounded-full px-2 py-0.5 font-bold"><?= $cartCount ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?= BASE_URL ?>/orders/history" class="px-3 py-2.5 text-gray-700 hover:bg-gray-100 rounded-xl text-sm">Pesanan Saya</a>
                <?php if (\App\core\Auth::isAdmin()): ?>
                    <a href="<?= BASE_URL ?>/admin/dashboard" class="px-3 py-2.5 text-purple-600 hover:bg-purple-50 rounded-xl text-sm font-medium">Panel Admin</a>
                <?php endif; ?>
                <form method="POST" action="<?= BASE_URL ?>/logout" class="mt-1">
                    <?= \App\core\Csrf::field() ?>
                    <button type="submit" class="w-full text-left px-3 py-2.5 text-red-600 hover:bg-red-50 rounded-xl text-sm">Logout</button>
                </form>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/products" class="px-3 py-2.5 text-gray-700 hover:bg-gray-100 rounded-xl text-sm">Produk</a>
                <a href="<?= BASE_URL ?>/login" class="px-3 py-2.5 text-gray-700 hover:bg-gray-100 rounded-xl text-sm">Masuk</a>
                <a href="<?= BASE_URL ?>/register" class="px-3 py-2.5 bg-blue-600 text-white rounded-xl text-sm font-semibold text-center">Daftar</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Toast -->
<div id="toast-container" class="fixed top-20 right-4 z-50 flex flex-col gap-2 pointer-events-none"></div>

<main class="flex-1 max-w-6xl mx-auto w-full px-4 py-8">
    <?php $flash = \App\core\Session::getFlash('success'); if ($flash): ?>
        <div class="mb-5 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl flex items-center gap-2 text-sm fade-up animate-in">
            <svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <?= e($flash) ?>
        </div>
    <?php endif; ?>
    <?php $flash = \App\core\Session::getFlash('error'); if ($flash): ?>
        <div class="mb-5 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl flex items-center gap-2 text-sm fade-up animate-in">
            <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            <?= e($flash) ?>
        </div>
    <?php endif; ?>
    <?= $content ?? '' ?>
</main>



<script src="<?= BASE_URL ?>/assets/js/toast.js"></script>
<script src="<?= BASE_URL ?>/assets/js/cart.js"></script>
<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
<script>
    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            window.location.reload();
        }
    });

    document.getElementById('hamburger').addEventListener('click', () => {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    });
    function toggleUserMenu() {
        document.getElementById('user-dropdown').classList.toggle('hidden');
    }
    document.addEventListener('click', function(e) {
        const w = document.getElementById('user-menu-wrapper');
        if (w && !w.contains(e.target)) document.getElementById('user-dropdown')?.classList.add('hidden');
    });

    // Hide Global Preloader
    window.addEventListener('load', function() {
        const preloader = document.getElementById('global-preloader');
        if (preloader) {
            setTimeout(() => {
                preloader.classList.add('opacity-0');
                setTimeout(() => preloader.remove(), 500);
            }, 800); // Jeda 0.8 detik sebelum mulai menghilang
        }
    });
</script>
</body>
</html>
