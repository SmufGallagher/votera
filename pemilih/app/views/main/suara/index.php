<?php
if (!function_exists('e')) {
    function e($value) {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}
$kandidatList = $data['kandidat'] ?? [];
$session = $data['session'] ?? null;
?>

<main class="flex-1 p-6 md:p-12 max-w-6xl mx-auto w-full relative">
    
    <div class="mb-12 flex flex-col md:flex-row items-center md:items-end justify-between gap-4 text-center md:text-left">
        <div>
            <h2 class="text-3xl font-bold text-gray-900 tracking-tight flex items-center justify-center md:justify-start gap-3">
                <i class="bi bi-box-seam text-c2"></i> 
                Bilik Suara Digital
            </h2>
            <p class="text-gray-500 mt-2 text-sm font-light">
                Sesi: <span class="font-semibold text-gray-700"><?= e($session['title'] ?? 'Pemilihan Umum') ?></span>. Pilihlah dengan bijak. Suara bersifat rahasia, jujur, dan tidak dapat diubah.
            </p>
        </div>
        <div class="bg-amber-50 border border-amber-200 text-amber-700 px-4 py-2 rounded-xl text-xs font-semibold flex items-center gap-2 shadow-sm">
            <i class="bi bi-shield-lock-fill text-sm"></i> Sesi Terenkripsi
        </div>
    </div>

    <?php if (empty($kandidatList)): ?>
        <div class="bg-white rounded-2xl p-12 text-center border border-gray-100 shadow-sm max-w-md mx-auto">
            <i class="bi bi-people text-4xl text-gray-300"></i>
            <p class="text-gray-500 mt-4 text-sm">Belum ada data Pasangan Calon yang terdaftar pada sesi ini.</p>
        </div>
    <?php else: ?>
        <div id="container-kandidat" class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12 max-w-4xl mx-auto">
            <?php foreach ($kandidatList as $kandidat): ?>
                <div class="bg-c2 rounded-3xl shadow-[0_25px_50px_-12px_rgba(62,14,70,0.18)] border border-white/5 overflow-hidden flex flex-col group transition-all duration-300 hover:-translate-y-1">
                    
                    <div class="relative bg-black/10 p-6 flex justify-between items-center border-b border-white/5">
                        <span class="text-5xl font-black text-white/10 tracking-tighter absolute left-4 top-2 select-none">
                            <?= sprintf("%02d", e($kandidat['nomor_urut'])) ?>
                        </span>
                        <span class="bg-c1 text-c2 font-extrabold text-base px-4 py-1 rounded-lg ml-auto shadow-sm">
                            PASLON <?= sprintf("%02d", e($kandidat['nomor_urut'])) ?>
                        </span>
                    </div>

                    <div class="p-8 flex-1 flex flex-col items-center text-center">
                        <div class="w-32 h-32 rounded-2xl bg-black/20 border border-white/10 flex items-center justify-center mb-6 text-c1">
                            <i class="bi bi-person-bounding-box text-4xl"></i>
                        </div>

                        <div class="space-y-1 mb-4">
                            <h3 class="text-xl font-bold text-white tracking-wide"><?= e($kandidat['nama_ketua']) ?></h3>
                            <p class="text-c1/60 text-xs font-light">Calon Ketua OSIS</p>
                        </div>
                        
                        <div class="w-8 h-px bg-white/10 my-2"></div>

                        <div class="space-y-1 mb-6">
                            <h4 class="text-lg font-semibold text-white/90 tracking-wide"><?= e($kandidat['nama_wakil']) ?></h4>
                            <p class="text-c1/60 text-xs font-light">Calon Wakil Ketua OSIS</p>
                        </div>

                        <?php if (!empty($kandidat['slogan'])): ?>
                            <p class="text-xs text-c1/40 italic font-light max-w-xs mb-6 px-4">
                                "<?= e($kandidat['slogan']) ?>"
                            </p>
                        <?php endif; ?>

                        <button type="button" 
                                onclick="konfirmasiCoblos('<?= e($kandidat['id']) ?>', '<?= sprintf('%02d', e($kandidat['nomor_urut'])) ?>', '<?= e($kandidat['nama_ketua']) ?>')"
                                class="mt-auto w-full bg-c1 text-c2 font-bold text-sm py-4 rounded-xl hover:bg-white transition-colors duration-200 uppercase tracking-wider cursor-pointer shadow-sm flex items-center justify-center gap-2">
                            <i class="bi bi-check-lg text-lg"></i> Pilih Paslon <?= sprintf("%02d", e($kandidat['nomor_urut'])) ?>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="text-center mt-12">
        <a href="<?= BASE_URL ?>/home" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-c2 transition-colors font-medium">
            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
        </a>
    </div>
</main>

<div id="modalConfirmCoblos" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 transition-all duration-300 animate-fade-in">
    <div class="bg-white rounded-3xl max-w-md w-full p-8 border border-gray-100 shadow-2xl transform scale-95 transition-transform duration-300 flex flex-col items-center text-center">
        <div class="w-16 h-16 rounded-2xl bg-amber-50 border border-amber-100 text-amber-600 flex items-center justify-center mb-5 shadow-sm">
            <i class="bi bi-exclamation-triangle text-3xl"></i>
        </div>
        
        <h3 class="text-xl font-bold text-gray-900 tracking-tight">Konfirmasi Pilihan Anda</h3>
        <p class="text-gray-500 text-sm font-light mt-2 px-2">
            Apakah Anda yakin ingin memberikan suara Anda kepada <span id="modalPaslonLabel" class="font-bold text-c2"></span>? Pilihan ini bersifat final dan tidak dapat diubah kembali.
        </p>

        <form action="<?= BASE_URL ?>/suara/coblos" method="POST" class="w-full mt-8 flex flex-col sm:flex-row gap-3">
            <input type="hidden" name="kandidat_id" id="inputKandidatId">
            <input type="hidden" name="session_id" value="<?= e($session['id'] ?? '') ?>">
            
            <button type="button" onclick="closeConfirmModal()" class="w-full sm:w-1/2 py-3 rounded-xl border border-gray-200 text-gray-600 text-sm font-semibold hover:bg-gray-50 transition-colors cursor-pointer">
                Batal
            </button>
            <button type="submit" class="w-full sm:w-1/2 bg-c2 text-white py-3 rounded-xl text-sm font-semibold hover:bg-c2/90 transition-colors shadow-md cursor-pointer flex items-center justify-center gap-2">
                <i class="bi bi-box-arrow-in-right"></i> Ya, Coblos!
            </button>
        </form>
    </div>
</div>

<script>
function konfirmasiCoblos(id, nomorUrut, namaKetua) {
    document.getElementById('inputKandidatId').value = id;
    document.getElementById('modalPaslonLabel').textContent = "PASLON " + nomorUrut + " (" + namaKetua + ")";
    
    const modal = document.getElementById('modalConfirmCoblos');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeConfirmModal() {
    const modal = document.getElementById('modalConfirmCoblos');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

const source = new EventSource("<?= BASE_URL; ?>/suara/stream");
let lastKandidatCount = <?= count($kandidatList) ?>;

source.onmessage = function(event) {
    const data = JSON.parse(event.data);
    
    if (!data.is_active) {
        window.location.href = "<?= BASE_URL ?>/home";
        return;
    }

    if (data.has_voted) {
        window.location.href = "<?= BASE_URL ?>/home?pesan=sudah_memilih";
        return;
    }

    if (data.kandidat) {
        renderKandidat(data.kandidat);
        lastKandidatCount = data.kandidat.length;
    }
};

function renderKandidat(kandidatList) {
    const container = document.getElementById('container-kandidat');
    console.log(container)
    if (!container) return;

    container.innerHTML = kandidatList.map(k => `
        <div class="bg-c2 rounded-3xl shadow-[0_25px_50px_-12px_rgba(62,14,70,0.18)] border border-white/5 overflow-hidden flex flex-col transition-all">
            <div class="relative bg-black/10 p-6 flex justify-between items-center border-b border-white/5">
                <span class="text-5xl font-black text-white/10 tracking-tighter absolute left-4 top-2">${String(k.nomor_urut).padStart(2, '0')}</span>
                <span class="bg-c1 text-c2 font-extrabold text-base px-4 py-1 rounded-lg ml-auto">PASLON ${String(k.nomor_urut).padStart(2, '0')}</span>
            </div>
            <div class="p-8 flex-1 flex flex-col items-center text-center">
                <div class="w-32 h-32 rounded-2xl bg-black/20 border border-white/10 flex items-center justify-center mb-6 text-c1">
                    <i class="bi bi-person-bounding-box text-4xl"></i>
                </div>
                <h3 class="text-xl font-bold text-white">${k.nama_ketua}</h3>
                <p class="text-c1/60 text-xs font-light">Calon Ketua OSIS</p>
                <div class="w-8 h-px bg-white/10 my-2"></div>
                <h4 class="text-lg font-semibold text-white/90">${k.nama_wakil}</h4>
                <p class="text-c1/60 text-xs font-light">Calon Wakil Ketua OSIS</p>
                <button type="button" onclick="konfirmasiCoblos('${k.id}', '${String(k.nomor_urut).padStart(2, '0')}', '${k.nama_ketua}')"
                        class="mt-auto w-full bg-c1 text-c2 font-bold text-sm py-4 rounded-xl hover:bg-white transition-colors uppercase">
                    Pilih Paslon ${String(k.nomor_urut).padStart(2, '0')}
                </button>
            </div>
        </div>
    `).join('');
}

window.onclick = function(event) {
    const modal = document.getElementById('modalConfirmCoblos');
    if (event.target === modal) {
        closeConfirmModal();
    }
}
</script>