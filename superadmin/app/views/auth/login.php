<div class="bg-c2 w-full max-w-md rounded-3xl shadow-[0_30px_60px_-15px_rgba(62,14,70,0.3)] border border-white/5 overflow-hidden relative">
    <div class="absolute top-0 left-0 w-full h-1.5 bg-c1"></div>
    <div class="absolute -top-20 -right-20 w-40 h-40 bg-white/5 rounded-full blur-2xl pointer-events-none"></div>

    <div class="p-10">
        <div class="flex flex-col items-center mb-10 text-center">
            <div class="w-16 h-16 bg-white/5 border border-white/10 rounded-2xl flex items-center justify-center mb-4">
                <i class="bi bi-shield-lock-fill text-c1 text-3xl"></i>
            </div>
            <h1 class="text-2xl font-bold tracking-widest text-white uppercase">VOTERA</h1>
            <p class="text-c1/60 text-xs font-medium tracking-wider mt-1 uppercase">Portal Admin</p>
        </div>

        <?php if (isset($_GET['pesan'])): ?>
            <div class="mb-5 rounded-xl border border-red-300/20 bg-red-400/10 px-4 py-3 text-sm font-medium text-red-100">
                Login gagal atau sesi berakhir. Silakan masuk kembali.
            </div>
        <?php endif; ?>

        <form action="<?= BASE_URL . "/auth/doLogin" ?>" method="POST" class="space-y-5">
            <div>
                <label for="username" class="block text-c1/80 text-xs font-semibold uppercase tracking-wider mb-2">Username / ID</label>
                <div class="relative">
                    <i class="bi bi-person absolute left-4 top-1/2 -translate-y-1/2 text-white/40 text-lg"></i>
                    <input type="text" id="username" name="username" class="w-full bg-black/20 border border-white/10 text-white rounded-xl py-3 pl-12 pr-4 focus:outline-none focus:border-c1 focus:ring-1 focus:ring-c1 transition-all" placeholder="Masukkan ID Admin" required autocomplete="off">
                </div>
            </div>

            <div>
                <label for="password" class="block text-c1/80 text-xs font-semibold uppercase tracking-wider mb-2">Password</label>
                <div class="relative">
                    <i class="bi bi-key absolute left-4 top-1/2 -translate-y-1/2 text-white/40 text-lg"></i>
                    <input type="password" id="password" name="password" class="w-full bg-black/20 border border-white/10 text-white rounded-xl py-3 pl-12 pr-4 focus:outline-none focus:border-c1 focus:ring-1 focus:ring-c1 transition-all" placeholder="Kata Sandi" required>
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full bg-c1 text-c2 font-bold text-sm py-4 rounded-xl hover:bg-white transition-colors duration-200 uppercase tracking-wider shadow-md flex justify-center items-center gap-2">
                    Otorisasi Akses <i class="bi bi-box-arrow-in-right text-lg"></i>
                </button>
            </div>
        </form>
    </div>
</div>
