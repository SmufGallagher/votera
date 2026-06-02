<div class="mb-10 flex flex-col md:flex-row justify-start items-start md:items-center gap-4">
    <div>
        <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Hasil Pemilihan</h2>
        <p class="text-gray-500 mt-1 text-sm font-light">Visualisasi perolehan suara secara real-time.</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex justify-between items-center">
        <div>
            <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Total Suara Sah</p>
            <p id="total-suara" class="text-2xl font-bold text-gray-900 mt-1"><?= number_format($data['total_suara']); ?></p>
        </div>
        <div class="w-12 h-12 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
            <i class="bi bi-check-all"></i>
        </div>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex justify-between items-center">
        <div>
            <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Golput / Belum</p>
            <p id="belum-memilih" class="text-2xl font-bold text-gray-900 mt-1"><?= number_format($data['belum_memilih']); ?></p>
        </div>
        <div class="w-12 h-12 rounded-full bg-gray-50 text-gray-600 flex items-center justify-center text-xl">
            <i class="bi bi-person-dash"></i>
        </div>
    </div>
    <div class="bg-c2 p-5 rounded-2xl border border-white/5 shadow-md flex justify-between items-center">
        <div>
            <p class="text-xs text-c1/70 uppercase tracking-wider font-semibold">Status Pemilihan</p>
            <p class="text-lg font-bold text-white mt-1"><?= $data['status_voting']; ?></p>
        </div>
        <div class="w-12 h-12 rounded-full bg-white/10 text-c1 flex items-center justify-center text-xl border border-white/10">
            <i class="bi bi-flag-fill"></i>
        </div>
    </div>
</div>

<div class="bg-white rounded-3xl shadow-[0_10px_30px_rgba(0,0,0,0.03)] border border-gray-100 p-8">
    <h3 class="text-lg font-bold text-gray-900 mb-8 flex items-center gap-2">
        <i class="bi bi-bar-chart-line-fill text-c2"></i> Distribusi Suara Kandidat
    </h3>

    <div id="container-laporan" class="space-y-8">
        <?php if(!empty($data['kandidat'])) : ?>
            <?php foreach($data['kandidat'] as $kand) : ?>
                <div>
                    <div class="flex justify-between items-end mb-2">
                        <div>
                            <span class="text-xs font-bold bg-c2 text-white px-2 py-0.5 rounded mr-2">
                                <?= str_pad($kand['nomor_urut'], 2, '0', STR_PAD_LEFT); ?>
                            </span>
                            <span class="text-sm font-semibold text-gray-800">
                                <?= htmlspecialchars($kand['nama_ketua']) . ' & ' . htmlspecialchars($kand['nama_wakil']); ?>
                            </span>
                            <span class="text-[11px] text-gray-400 ml-2 font-light">(<?= htmlspecialchars($kand['session_title']); ?>)</span>
                        </div>
                        <div class="text-right">
                            <span class="text-xl font-bold text-c2"><?= number_format($kand['jumlah_suara']); ?></span>
                            <span class="text-xs text-gray-500 font-medium ml-1">Suara (<?= $kand['persentase']; ?>%)</span>
                        </div>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-4 overflow-hidden relative">
                        <div class="bg-c2 h-4 rounded-full relative z-10 transition-all duration-500" style="width: <?= $kand['persentase']; ?>%"></div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else : ?>
            <p class="text-gray-500 text-sm text-center py-4">Belum ada data kandidat paslon terdaftar.</p>
        <?php endif; ?>
    </div>
</div>

<script>
const source = new EventSource("<?= BASE_URL; ?>/laporan/stream");

source.onmessage = function(event) {
    const data = JSON.parse(event.data);
    
    // Update Statistik
    document.getElementById('total-suara').textContent = data.total_suara.toLocaleString();
    document.getElementById('belum-memilih').textContent = data.belum_memilih.toLocaleString();
    
    // Update List Kandidat
    const container = document.getElementById('container-laporan');
    container.innerHTML = data.kandidat.map(k => `
        <div>
            <div class="flex justify-between items-end mb-2">
                <div>
                    <span class="text-xs font-bold bg-c2 text-white px-2 py-0.5 rounded mr-2">${String(k.nomor_urut).padStart(2, '0')}</span>
                    <span class="text-sm font-semibold text-gray-800">${k.nama_ketua} & ${k.nama_wakil}</span>
                    <span class="text-[11px] text-gray-400 ml-2 font-light">(${k.session_title})</span>
                </div>
                <div class="text-right">
                    <span class="text-xl font-bold text-c2">${k.jumlah_suara.toLocaleString()}</span>
                    <span class="text-xs text-gray-500 font-medium ml-1">Suara (${k.persentase}%)</span>
                </div>
            </div>
            <div class="w-full bg-gray-100 rounded-full h-4 overflow-hidden relative">
                <div class="bg-c2 h-4 rounded-full relative z-10 transition-all duration-500" style="width: ${k.persentase}%"></div>
            </div>
        </div>
    `).join('');
};
</script>