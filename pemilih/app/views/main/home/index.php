<?php
if (!function_exists('e')) {
    function e($value) {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

$sessionActive = $data['active_session'] ?? null;
$totalVotes = $data['total_votes'] ?? 0;
$pemilihStatus = $_SESSION['pemilih']['sudah_memilih'] ?? 0;
?>

<main id="voting-content" class="flex-1 p-6 md:p-12 flex flex-col justify-center max-w-5xl mx-auto w-full relative">
    <?php if ($sessionActive): ?>
        <!-- Header Sesi Aktif -->
        <div class="bg-c2 rounded-2xl p-6 md:p-8 shadow-[0_20px_40px_-10px_rgba(62,14,70,0.15)] mb-8 flex flex-col sm:flex-row items-center justify-between gap-6 border border-white/5 relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-purple-950/40 rounded-full blur-2xl pointer-events-none"></div>

            <div class="relative z-10 text-center sm:text-left">
                <h2 class="text-white text-xl md:text-2xl font-bold flex items-center justify-center sm:justify-start gap-3 tracking-wide">
                    <span class="relative flex h-3.5 w-3.5">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-3.5 w-3.5 bg-emerald-500"></span>
                    </span>
                    Pemilihan Berlangsung
                </h2>
                <p class="text-c1/70 mt-1.5 font-light text-xs md:text-sm">
                    <i class="bi bi-alarm mr-1 text-c1/90"></i> Batas waktu: <span id="ends-at"><?= e(date('d M Y, H:i', strtotime($sessionActive['ends_at']))) ?></span> WIB
                </p>
            </div>
            
            <div class="relative z-10 bg-black/20 border border-white/10 text-c1 px-5 py-3 rounded-xl font-semibold text-base flex items-center gap-3 shadow-inner">
                <i class="bi bi-bar-chart-fill text-lg"></i> 
                <span id="total-votes"><?= e($totalVotes) ?></span> Suara Masuk
            </div>
        </div>

        <!-- Kartu Utama -->
        <div class="bg-c2 p-10 md:p-14 rounded-3xl shadow-[0_30px_60px_-15px_rgba(62,14,70,0.25)] w-full text-center border border-white/5 relative overflow-hidden">
            <?php if ($pemilihStatus == 0): ?>
                <div class="inline-block p-5 bg-white/5 rounded-2xl mb-6 border border-white/10"><i class="bi bi-envelope-paper-heart text-c1 text-5xl"></i></div>
                <h2 class="text-3xl font-bold mb-4 text-white tracking-wide">Tentukan Pilihanmu</h2>
                <p class="text-c1/70 text-base mb-10 max-w-2xl mx-auto font-light leading-relaxed">
                    Status akun kamu mendeteksi bahwa kamu <span class="text-white font-medium">belum memberikan suara</span> pada sesi <strong><?= e($sessionActive['title']) ?></strong>.
                </p>
                <a href="<?= BASE_URL ?>/suara" class="inline-flex bg-c1 text-c2 font-bold text-sm px-10 py-4 rounded-xl hover:bg-white transition-colors duration-200 justify-center items-center gap-3 w-full sm:w-auto uppercase tracking-wider shadow-md">
                    Masuk Bilik Suara <i class="bi bi-box-arrow-in-right text-lg leading-none"></i>
                </a>
            <?php else: ?>
                <div class="inline-block p-5 bg-emerald-500/10 rounded-2xl mb-6 border border-emerald-500/20 text-emerald-400"><i class="bi bi-check-circle-fill text-5xl"></i></div>
                <h2 class="text-3xl font-bold mb-4 text-white tracking-wide">Terima Kasih!</h2>
                <p class="text-c1/70 text-base mb-10 max-w-2xl mx-auto font-light leading-relaxed">
                    Kamu <span class="text-emerald-400 font-semibold">telah berhasil memberikan hak suaramu</span>.
                </p>
            <?php endif; ?>
        </div>

    <?php else: ?>
        <!-- Tampilan Sesi Tidak Aktif -->
        <div class="w-full flex items-center justify-center">
            <div class="bg-c2 p-10 md:p-14 rounded-3xl shadow-[0_30px_60px_-15px_rgba(62,14,70,0.25)] max-w-2xl w-full text-center border border-white/5 relative overflow-hidden">
                <div class="inline-block p-5 bg-white/5 rounded-2xl mb-6 border border-white/10"><i class="bi bi-clock-history text-c1 text-5xl"></i></div>
                <h2 class="text-3xl font-bold mb-4 text-white tracking-wide">Belum Ada Voting</h2>
                <p class="text-c1/70 text-base mb-10 leading-relaxed font-light max-w-md mx-auto">Masa pemilihan belum dimulai atau sudah berakhir.</p>
                <a href="<?= BASE_URL ?>/kandidat" class="inline-flex items-center justify-center gap-2 bg-transparent border border-c1/40 text-c1 font-medium px-8 py-3.5 rounded-xl hover:bg-c1 hover:text-c2 transition-all duration-200 cursor-pointer text-sm uppercase tracking-wider">
                    <i class="bi bi-search text-xs"></i> Eksplorasi Kandidat
                </a>
            </div>
        </div>
    <?php endif; ?>
</main>

<script>
    const source = new EventSource("<?= BASE_URL; ?>/home/stream");

    source.onmessage = function(event) {
        const data = JSON.parse(event.data);
        // 1. Update angka suara
        const totalVotesEl = document.getElementById('total-votes');
        const endsAtEl = document.getElementById('ends-at');
        console.log(data.ends_at)
        if (totalVotesEl) {
            totalVotesEl.innerText = data.total_votes;
        }

        if(endsAtEl){
            endsAtEl.innerText = data.ends_at
        }

        // 2. Jika status sesi berubah, reload halaman agar PHP memproses 
        // kondisi if ($sessionActive) yang baru
        if (data.status_changed) {
            window.location.reload();
        }
    };

    source.onerror = function() {
        console.error("Koneksi terputus, mencoba reconnect...");
        source.close();
        setTimeout(() => { location.reload(); }, 3000); // Auto-reconnect dengan reload
    };
</script>