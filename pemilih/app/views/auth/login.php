<div class="w-full md:w-1/2 bg-c3 p-12 flex flex-col justify-center relative z-10 shadow-[-20px_0_40px_rgba(0,0,0,0.08)]">
    
    <div class="mb-8 text-center md:text-left">
        <h3 class="text-xl font-bold text-gray-900 tracking-wide">Verifikasi Siswa</h3>
        <p class="text-gray-500 text-xs mt-1">Masukkan data identitas resmi kamu untuk memvalidasi hak pilih.</p>
    </div>

    <form action="<?= BASE_URL . '/auth/doLogin' ?>" class="space-y-5" method="POST">
        <div>
            <label class="block text-gray-700 text-xs font-semibold uppercase tracking-wider mb-2" for="nis">
                Nomor Induk Siswa (NIS)
            </label>
            <div class="relative">
                <i class="bi bi-person absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-lg"></i>
                <input type="text" name="nis" id="nis" class="w-full bg-gray-50 border border-gray-200 focus:border-c2 focus:bg-white text-gray-900 text-sm rounded-xl pl-12 pr-4 py-3.5 outline-none transition-all duration-200" placeholder="Contoh: 12345" required>
            </div>
        </div>

        <div>
            <label class="block text-gray-700 text-xs font-semibold uppercase tracking-wider mb-2" for="nama">
                Nama Lengkap
            </label>
            <div class="relative">
                <i class="bi bi-card-text absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-lg"></i>
                <input type="text" name="nama" id="nama" class="w-full bg-gray-50 border border-gray-200 focus:border-c2 focus:bg-white text-gray-900 text-sm rounded-xl pl-12 pr-4 py-3.5 outline-none transition-all duration-200" placeholder="Masukkan nama sesuai absen" required>
            </div>
        </div>

        <div class="pt-2">
            <div class="flex items-start gap-3 bg-purple-50 p-3.5 rounded-xl border border-purple-100/70">
                <i class="bi bi-shield-lock text-purple-700 text-base shrink-0 mt-0.5"></i>
                <p class="text-[11px] text-purple-950 font-light leading-relaxed">
                    Hak pilih hanya berlaku satu kali. Pastikan nama dan NIS sudah benar sebelum menekan tombol masuk.
                </p>
            </div>
        </div>

        <button type="submit" class="w-full bg-c2 text-white font-semibold text-sm py-4 rounded-xl hover:bg-purple-950 transition-colors duration-200 flex justify-center items-center gap-2 tracking-wider uppercase cursor-pointer shadow-md mt-2">
            Masuk Bilik Suara <i class="bi bi-box-arrow-in-right text-lg leading-none"></i>
        </button>
    </form>

</div>