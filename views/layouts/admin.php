<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Admin - ' . APP_NAME) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@9.0.3/dist/style.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@9.0.3/dist/umd/simple-datatables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <meta name="csrf-token" content="<?= e(\App\core\Csrf::generate()) ?>">
    <meta name="base-url" content="<?= BASE_URL ?>">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        * { font-family: 'Inter', sans-serif; }
        .sidebar-link { transition: all .15s ease; }
        .sidebar-link.active { background: rgba(255,255,255,.12); color: #fff; }
        .sidebar-link:not(.active):hover { background: rgba(255,255,255,.07); color: #e2e8f0; }
        .fade-in { animation: fadeIn .3s ease; }
        @keyframes fadeIn { from { opacity:0; transform:translateY(8px); } to { opacity:1; transform:translateY(0); } }
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 3px; }
        
        /* DataTable Tailwind Customization */
        .datatable-wrapper .datatable-container { border-bottom: 1px solid #f1f5f9; }
        .datatable-top, .datatable-bottom { padding: 1rem; }
        .datatable-input, .datatable-selector { 
            border: 1px solid #e2e8f0; border-radius: 0.5rem; 
            padding: 0.375rem 0.75rem; outline: none; transition: box-shadow 0.2s; 
            font-size: 0.875rem;
        }
        .datatable-input:focus, .datatable-selector:focus { 
            box-shadow: 0 0 0 3px rgba(37,99,235,.15); border-color: #93c5fd; 
        }
        .datatable-pagination .datatable-active a, 
        .datatable-pagination .datatable-active a:focus, 
        .datatable-pagination .datatable-active a:hover {
            background-color: #2563eb; color: white; border-radius: 0.375rem;
        }
        .datatable-pagination a { border-radius: 0.375rem; margin: 0 0.125rem; }
    </style>
</head>
<body class="bg-slate-100 min-h-screen flex">

<!-- Global Preloader -->
<div id="global-preloader" class="fixed inset-0 bg-slate-900 z-[9999] flex flex-col items-center justify-center transition-opacity duration-300">
    <div class="w-14 h-14 border-4 border-slate-700 border-t-blue-500 rounded-full animate-spin mb-4 shadow-sm"></div>
    <p class="text-sm font-bold text-slate-400 animate-pulse">Memuat Panel...</p>
</div>

<!-- Sidebar -->
<aside class="w-60 bg-slate-900 text-white flex flex-col min-h-screen fixed left-0 top-0 z-30 shadow-xl">
    <!-- Logo -->
    <div class="px-5 py-5 border-b border-slate-700/50">
        <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-bold text-white leading-tight truncate">Panel Admin</p>
                <p class="text-xs text-slate-400 leading-tight truncate">Pak H. Hambali</p>
            </div>
        </div>
    </div>

    <!-- Nav -->
    <nav class="flex-1 px-3 py-4 flex flex-col gap-0.5 overflow-y-auto">
        <?php
        $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $navItems = [
            ['href' => '/admin/dashboard', 'label' => 'Dashboard', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>'],
            ['href' => '/admin/products', 'label' => 'Produk', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>'],
            ['href' => '/admin/orders',   'label' => 'Pesanan', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>'],
            ['href' => '/admin/users',    'label' => 'Users', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>'],
            ['href' => '/admin/reports', 'label' => 'Laporan', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>'],
        ];
        $basePath = parse_url(BASE_URL, PHP_URL_PATH) ?? '';
        foreach ($navItems as $item):
            $isActive = str_starts_with($currentPath, $basePath . $item['href']);
        ?>
        <a href="<?= BASE_URL . $item['href'] ?>"
            class="sidebar-link <?= $isActive ? 'active' : 'text-slate-400' ?> flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><?= $item['icon'] ?></svg>
            <?= $item['label'] ?>
        </a>
        <?php endforeach; ?>

        <div class="border-t border-slate-700/50 my-2"></div>

        <a href="<?= BASE_URL ?>/" target="_blank"
            class="sidebar-link text-slate-400 flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
            </svg>
            Lihat Toko
        </a>
    </nav>

    <!-- User -->
    <div class="px-3 py-4 border-t border-slate-700/50">
        <div class="flex items-center gap-2.5 mb-3 px-2">
            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center font-bold text-xs text-white shrink-0">
                <?= strtoupper(substr(\App\core\Auth::user()['name'] ?? 'A', 0, 1)) ?>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-semibold text-white truncate"><?= e(\App\core\Auth::user()['name'] ?? '') ?></p>
                <p class="text-xs text-slate-400 truncate"><?= e(\App\core\Auth::user()['email'] ?? '') ?></p>
            </div>
        </div>
        <form method="POST" action="<?= BASE_URL ?>/logout">
            <?= \App\core\Csrf::field() ?>
            <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 text-xs text-slate-400 hover:text-red-400 hover:bg-red-400/10 rounded-xl transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                Logout
            </button>
        </form>
    </div>
</aside>

<!-- Main -->
<div class="flex-1 flex flex-col ml-60">
    <!-- Topbar -->
    <header class="bg-white border-b border-gray-100 px-6 py-4 sticky top-0 z-20 shadow-sm flex items-center justify-between">
        <h1 class="text-lg font-bold text-gray-800"><?= e($pageTitle ?? 'Dashboard') ?></h1>
        <div class="flex items-center gap-3 text-sm text-gray-500">
            <div class="flex items-center gap-1.5" id="realtime-indicator" title="Real-time aktif">
                <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                <span class="text-xs text-gray-400">Live</span>
            </div>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <?= date('d M Y') ?>
        </div>
    </header>

    <div id="toast-container" class="fixed top-20 right-4 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <main class="flex-1 p-6 fade-in">
        <?php $flash = \App\core\Session::getFlash('success'); if ($flash): ?>
            <div class="mb-5 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl flex items-center gap-2 text-sm">
                <svg class="w-4 h-4 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <?= e($flash) ?>
            </div>
        <?php endif; ?>
        <?php $flash = \App\core\Session::getFlash('error'); if ($flash): ?>
            <div class="mb-5 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl flex items-center gap-2 text-sm">
                <svg class="w-4 h-4 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                <?= e($flash) ?>
            </div>
        <?php endif; ?>
        <?= $content ?? '' ?>
    </main>
</div>

<script src="<?= BASE_URL ?>/assets/js/toast.js"></script>
<script src="<?= BASE_URL ?>/assets/js/admin.js"></script>
<script>
    // Hide Global Preloader
    document.addEventListener('DOMContentLoaded', function() {
        const preloader = document.getElementById('global-preloader');
        if (preloader) {
            preloader.classList.add('opacity-0');
            setTimeout(() => preloader.remove(), 200); // Hapus elemen setelah transisi CSS selesai
        }
    });


</script>
</body>
</html>
