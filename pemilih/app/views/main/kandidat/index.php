<?php
if (!function_exists('e')) {
    function e($value) {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

$activeSession = $data['active_session'] ?? null;
$kandidatList = $data['kandidat'] ?? [];
$userLogin = $_SESSION['pemilih'] ?? null;
?>

<main class="flex-1 p-6 md:p-12 max-w-7xl mx-auto w-full relative">
    
    <div class="mb-10 text-center md:text-left flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-gray-100 pb-6">
        <div>
            <h2 class="text-3xl font-bold text-gray-900 tracking-tight flex items-center justify-center md:justify-start gap-3">
                <i class="bi bi-person-vcard text-c2"></i> 
                Profil Calon Pemimpin OSIS
            </h2>
            <p class="text-gray-500 mt-2 text-sm font-light max-w-xl">
                Kenali visi, misi, dan program kerja mereka sebelum menentukan masa depan digital sekolah kita.
            </p>
        </div>
        
        <?php if ($activeSession): ?>
            <div class="bg-c2/5 border border-c2/10 px-4 py-2 rounded-xl text-xs font-medium text-c2 inline-flex items-center gap-2 self-center md:self-end">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                Sesi: <?= e($activeSession['title']) ?>
            </div>
        <?php endif; ?>
    </div>

    <?php if (!empty($kandidatList)): ?>
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">
            
            <?php foreach ($kandidatList as $paslon): ?>
                <div class="bg-c2 rounded-3xl shadow-[0_25px_50px_-12px_rgba(62,14,70,0.15)] border border-white/5 overflow-hidden flex flex-col transform hover:-translate-y-1 transition-transform duration-300">
                    
                    <div class="bg-white/5 p-5 border-b border-white/5 flex justify-between items-center gap-4">
                        <span class="bg-c1 text-c2 font-extrabold text-lg px-4 py-1 rounded-xl shadow-sm min-w-[45px] text-center">
                            <?= e(str_pad($paslon['nomor_urut'], 2, '0', STR_PAD_LEFT)) ?>
                        </span>
                        <span class="text-c1 italic text-xs md:text-sm font-medium tracking-wide text-right truncate">
                            <?= !empty($paslon['slogan']) ? '"' . e($paslon['slogan']) . '"' : '"Aksi Nyata Bersama!"' ?>
                        </span>
                    </div>

                    <div class="p-6 md:p-8 flex-1 flex flex-col gap-6">
                        <div class="flex flex-col sm:flex-row gap-6 items-center sm:items-start text-center sm:text-left">
                            <div class="w-28 h-28 rounded-2xl bg-black/20 border border-white/10 flex flex-col items-center justify-center shrink-0 shadow-inner">
                                <i class="bi bi-people text-c1 text-3xl mb-1"></i>
                                <span class="text-[9px] text-c1/50 uppercase font-bold tracking-widest">Paslon <?= e($paslon['nomor_urut']) ?></span>
                            </div>
                            
                            <div class="overflow-hidden w-full">
                                <h3 class="text-xl font-bold text-white tracking-wide truncate"><?= e($paslon['nama_ketua']) ?></h3>
                                <p class="text-c1 text-xs font-medium tracking-wider uppercase">Calon Ketua OSIS</p>
                                
                                <div class="h-px bg-white/10 my-3 w-12 mx-auto sm:mx-0"></div>
                                
                                <h4 class="text-lg font-semibold text-white/90 truncate"><?= e($paslon['nama_wakil']) ?></h4>
                                <p class="text-c1/60 text-xs font-light tracking-wider uppercase">Calon Wakil Ketua OSIS</p>
                            </div>
                        </div>

                        <div class="bg-black/20 border border-white/5 p-5 rounded-2xl shadow-inner">
                            <h5 class="text-c1 font-semibold text-xs uppercase tracking-wider mb-2 flex items-center gap-2">
                                <i class="bi bi-eye-fill"></i> Visi Utama
                            </h5>
                            <p class="text-white/80 font-light text-sm leading-relaxed">
                                <?= e($paslon['visi'] ?? 'Belum ada rincian visi utama yang dimasukkan.') ?>
                            </p>
                        </div>

                        <div class="flex-1">
                            <h5 class="text-c1 font-semibold text-xs uppercase tracking-wider mb-3 flex items-center gap-2">
                                <i class="bi bi-list-check"></i> Misi Strategis
                            </h5>
                            
                            <ul class="text-white/80 font-light text-sm space-y-3">
                                <?php 
                                if (!empty($paslon['misi'])): 
                                    // Memecah baris misi berdasarkan enter agar dinamis menjadi list item
                                    $misiItems = preg_split('/\r\n|\r|\n/', $paslon['misi']);
                                    foreach ($misiItems as $item):
                                        if (trim($item) === '') continue;
                                ?>
                                    <li class="flex items-start gap-3">
                                        <i class="bi bi-check2-circle text-c1 text-base shrink-0 mt-0.5"></i>
                                        <span><?= e(ltrim(trim($item), '-*• ')) ?></span>
                                    </li>
                                <?php 
                                    endforeach;
                                else: 
                                ?>
                                    <li class="flex items-start gap-3 text-white/40 italic">
                                        <i class="bi bi-info-circle text-base shrink-0"></i>
                                        <span>Rincian misi belum diterbitkan oleh paslon.</span>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    
    <?php else: ?>
        <div class="w-full flex items-center justify-center min-h-[350px]">
            <div class="bg-white rounded-3xl p-10 md:p-14 text-center max-w-xl w-full border border-gray-100 shadow-sm">
                <div class="inline-block p-5 bg-purple-50 rounded-2xl mb-5 text-c2">
                    <i class="bi bi-exclamation-octagon text-4xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Profil Kandidat Belum Tersedia</h3>
                <p class="text-gray-500 font-light text-sm leading-relaxed mb-6">
                    Saat ini tidak ada sesi pemilihan yang sedang aktif atau panitia belum memasukkan data pasangan calon ketua & wakil OSIS ke dalam sistem.
                </p>
                <a href="<?= BASE_URL ?>/home" class="inline-flex bg-c2 text-white font-medium text-xs px-6 py-3 rounded-xl hover:bg-c2/90 transition-colors tracking-wide uppercase">
                    <i class="bi bi-arrow-left mr-2"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    <?php endif; ?>

</main>