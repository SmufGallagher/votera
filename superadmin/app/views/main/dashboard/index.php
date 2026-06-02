<div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h2 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Ringkasan Sistem</h2>
        <p class="text-gray-500 mt-1 text-sm font-light">Pantau status pemilihan dan pergerakan data secara real-time.</p>
    </div>
    
    <div class="flex items-center gap-3 bg-white p-2 rounded-xl shadow-sm border border-gray-100">
        <span class="text-xs font-semibold text-gray-500 px-2">Status Pemilihan:</span>
        <div id="status-container" class="flex items-center gap-2 px-4 py-1.5 rounded-lg text-xs font-bold <?= $data['status_sistem'] === 'AKTIF' ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-600' ?>">
            <span id="status-indicator" class="relative flex h-2 w-2">
                <?php if($data['status_sistem'] === 'AKTIF') : ?>
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                <?php else : ?>
                    <span class="h-2 w-2 rounded-full bg-gray-400"></span>
                <?php endif; ?>
            </span>
            <span id="status-sistem"><?= $data['status_sistem']; ?></span>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    
    <!-- Total Pemilih -->
    <div class="bg-white p-6 rounded-3xl shadow-[0_10px_30px_rgba(0,0,0,0.03)] border border-gray-100 flex flex-col relative overflow-hidden group">
        <div class="absolute top-0 right-0 w-24 h-24 bg-c1/10 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
        <div class="flex items-center justify-between mb-4 relative z-10">
            <h3 class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Total Pemilih</h3>
            <i class="bi bi-people-fill text-c2 text-xl"></i>
        </div>
        <p id="total-pemilih" class="text-4xl font-bold text-gray-900 relative z-10"><?= number_format($data['total_pemilih']); ?></p>
        <p class="text-xs text-gray-400 mt-2 relative z-10">Siswa & Guru Terdaftar</p>
    </div>

    <!-- Sudah Memilih -->
    <div class="bg-c2 p-6 rounded-3xl shadow-[0_15px_30px_-5px_rgba(62,14,70,0.2)] border border-white/5 flex flex-col relative overflow-hidden">
        <div class="absolute -right-6 -bottom-6 w-32 h-32 bg-white/5 rounded-full blur-xl pointer-events-none"></div>
        <div class="flex items-center justify-between mb-4 relative z-10">
            <h3 class="text-c1 text-xs font-semibold uppercase tracking-wider">Sudah Memilih</h3>
            <i class="bi bi-envelope-check-fill text-c1 text-xl"></i>
        </div>
        <p id="sudah-memilih" class="text-4xl font-bold text-white relative z-10"><?= number_format($data['sudah_memilih']); ?></p>
        <div class="mt-2 w-full bg-black/30 rounded-full h-1.5 relative z-10">
            <div id="progress-bar" class="bg-c1 h-1.5 rounded-full" style="width: <?= $data['persentase']; ?>%"></div>
        </div>
        <p id="persentase" class="text-[10px] text-c1/60 mt-2 text-right relative z-10">Partisipasi <?= $data['persentase']; ?>%</p>
    </div>

    <!-- Belum Memilih -->
    <div class="bg-white p-6 rounded-3xl shadow-[0_10px_30px_rgba(0,0,0,0.03)] border border-gray-100 flex flex-col relative overflow-hidden">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Belum Memilih</h3>
            <i class="bi bi-hourglass-split text-amber-500 text-xl"></i>
        </div>
        <p id="belum-memilih" class="text-4xl font-bold text-gray-900"><?= number_format($data['belum_memilih']); ?></p>
        <p class="text-xs text-gray-400 mt-2">Menunggu partisipasi</p>
    </div>

    <!-- Total Kandidat -->
    <div class="bg-white p-6 rounded-3xl shadow-[0_10px_30px_rgba(0,0,0,0.03)] border border-gray-100 flex flex-col relative overflow-hidden">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Kandidat</h3>
            <i class="bi bi-person-badge text-blue-500 text-xl"></i>
        </div>
        <p id="total-kandidat" class="text-4xl font-bold text-gray-900"><?= $data['total_kandidat']; ?> <span class="text-lg text-gray-400 font-medium">Paslon</span></p>
        <p class="text-xs text-gray-400 mt-2">Terverifikasi sistem</p>
    </div>
</div>

<!-- Aksi Cepat -->
<div class="bg-white rounded-3xl shadow-[0_10px_30px_rgba(0,0,0,0.03)] border border-gray-100 p-8">
    <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
        <i class="bi bi-lightning-charge text-c2"></i> Aksi Cepat
    </h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <a href="<?= BASE_URL ?>/kandidat" class="flex items-center gap-4 p-4 rounded-2xl border border-gray-100 hover:border-c1/50 hover:bg-purple-50/30 transition-colors group cursor-pointer">
            <div class="w-12 h-12 bg-purple-100 text-c2 rounded-xl flex items-center justify-center group-hover:scale-105 transition-transform">
                <i class="bi bi-plus-lg text-xl"></i>
            </div>
            <div>
                <h4 class="font-semibold text-gray-900 text-sm">Tambah Kandidat</h4>
                <p class="text-xs text-gray-500 mt-0.5">Daftarkan paslon baru</p>
            </div>
        </a>
        <form action="<?= BASE_URL ?>/votingsession/closeActiveSession" method="POST" class="w-full" onsubmit="return confirm('Apakah Anda yakin ingin menghentikan sesi pemilihan yang sedang aktif saat ini?');">
            <button type="submit" class="flex items-center gap-4 p-4 rounded-2xl border border-red-100 hover:border-red-300 hover:bg-red-50 transition-colors group cursor-pointer text-left w-full h-full">
                <div class="w-12 h-12 bg-red-100 text-red-600 rounded-xl flex items-center justify-center group-hover:scale-105 transition-transform">
                    <i class="bi bi-stop-circle text-xl"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-red-700 text-sm">Tutup Pemilihan</h4>
                    <p class="text-xs text-red-500/70 mt-0.5">Hentikan sesi voting aktif</p>
                </div>
            </button>
        </form>
    </div>
</div>

<script>
    const source = new EventSource("<?= BASE_URL; ?>/dashboard/stream");

    source.onmessage = function(event) {
        const data = JSON.parse(event.data);

        // Update elemen sesuai ID di dashboard
        document.getElementById('total-pemilih').innerText = data.total_pemilih;
        document.getElementById('sudah-memilih').innerText = data.sudah_memilih;
        document.getElementById('belum-memilih').innerText = data.belum_memilih;
        document.getElementById('persentase').innerText = data.persentase + '%';
        document.getElementById('status-sistem').innerText = data.status_sistem;
        
        // Opsional: Jika ada style khusus berdasarkan status
        const statusEl = document.getElementById('status-sistem');
        statusEl.className = data.status_sistem === 'AKTIF' ? 'text-green-500' : 'text-red-500';
    };
</script>