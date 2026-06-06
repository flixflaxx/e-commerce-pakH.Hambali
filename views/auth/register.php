<?php
$pageTitle = 'Daftar - ' . APP_NAME;
$errors = \App\core\Session::getFlash('errors') ?? [];
$old    = \App\core\Session::getFlash('old') ?? [];
ob_start();
?>
<div class="min-h-[70vh] flex items-center justify-center py-8">
    <div class="w-full max-w-md fade-up animate-in">

        <div class="text-center mb-8">
            <div class="w-14 h-14 bg-green-500 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-green-200">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-extrabold text-gray-900">Buat Akun Baru</h1>
            <p class="text-gray-500 text-sm mt-1">Daftar dan mulai belanja seragam</p>
        </div>

        <form method="POST" action="<?= BASE_URL ?>/register" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-7 flex flex-col gap-4" id="reg-form">
            <?= \App\core\Csrf::field() ?>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Lengkap</label>
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <input type="text" name="name" value="<?= e($old['name'] ?? '') ?>" placeholder="Nama lengkap Anda"
                        class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:border-blue-400 transition bg-gray-50 focus:bg-white">
                </div>
                <?php if (!empty($errors['name'])): ?><p class="text-red-500 text-xs mt-1"><?= e($errors['name'][0]) ?></p><?php endif; ?>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email</label>
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                    </svg>
                    <input type="email" name="email" value="<?= e($old['email'] ?? '') ?>" placeholder="email@contoh.com"
                        class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:border-blue-400 transition bg-gray-50 focus:bg-white">
                </div>
                <?php if (!empty($errors['email'])): ?><p class="text-red-500 text-xs mt-1"><?= e($errors['email'][0]) ?></p><?php endif; ?>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Password</label>
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    <input type="password" name="password" id="pass1" placeholder="Min. 6 karakter"
                        class="w-full pl-10 pr-10 py-2.5 border border-gray-200 rounded-xl text-sm focus:border-blue-400 transition bg-gray-50 focus:bg-white"
                        oninput="checkStrength(this.value)">
                    <button type="button" onclick="togglePass('pass1')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </button>
                </div>
                <div class="mt-1.5 h-1 rounded-full bg-gray-100 overflow-hidden">
                    <div id="strength-bar" class="h-full rounded-full transition-all duration-300 w-0"></div>
                </div>
                <?php if (!empty($errors['password'])): ?><p class="text-red-500 text-xs mt-1"><?= e($errors['password'][0]) ?></p><?php endif; ?>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Konfirmasi Password</label>
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    <input type="password" name="password_confirm" id="pass2" placeholder="Ulangi password"
                        class="w-full pl-10 pr-10 py-2.5 border border-gray-200 rounded-xl text-sm focus:border-blue-400 transition bg-gray-50 focus:bg-white"
                        oninput="checkMatch()">
                    <button type="button" onclick="togglePass('pass2')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </button>
                </div>
                <p id="match-msg" class="text-xs mt-1 hidden"></p>
                <?php if (!empty($errors['password_confirm'])): ?><p class="text-red-500 text-xs mt-1"><?= e($errors['password_confirm'][0]) ?></p><?php endif; ?>
            </div>

            <button type="submit" id="reg-btn"
                class="ripple w-full bg-green-500 text-white py-3 rounded-xl hover:bg-green-600 font-semibold transition shadow-sm shadow-green-200 flex items-center justify-center gap-2 mt-1">
                <span id="reg-text">Buat Akun</span>
                <svg id="reg-spinner" class="hidden w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                </svg>
            </button>
        </form>

        <p class="text-center text-gray-500 text-sm mt-5">
            Sudah punya akun?
            <a href="<?= BASE_URL ?>/login" class="text-blue-600 font-semibold hover:underline">Masuk di sini</a>
        </p>
    </div>
</div>

<script>
function togglePass(id) {
    const el = document.getElementById(id);
    el.type = el.type === 'password' ? 'text' : 'password';
}
function checkStrength(val) {
    const bar = document.getElementById('strength-bar');
    let score = 0;
    if (val.length >= 6) score++;
    if (val.length >= 10) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    const colors = ['', 'bg-red-400', 'bg-orange-400', 'bg-yellow-400', 'bg-green-500'];
    const widths = ['w-0', 'w-1/4', 'w-2/4', 'w-3/4', 'w-full'];
    bar.className = `h-full rounded-full transition-all duration-300 ${widths[score]} ${colors[score]}`;
}
function checkMatch() {
    const p1 = document.getElementById('pass1').value;
    const p2 = document.getElementById('pass2').value;
    const msg = document.getElementById('match-msg');
    if (!p2) { msg.classList.add('hidden'); return; }
    msg.classList.remove('hidden');
    if (p1 === p2) {
        msg.textContent = '✓ Password cocok';
        msg.className = 'text-xs mt-1 text-green-600';
    } else {
        msg.textContent = '✗ Password tidak cocok';
        msg.className = 'text-xs mt-1 text-red-500';
    }
}
document.getElementById('reg-form').addEventListener('submit', function() {
    document.getElementById('reg-btn').disabled = true;
    document.getElementById('reg-text').textContent = 'Memproses...';
    document.getElementById('reg-spinner').classList.remove('hidden');
});
</script>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
