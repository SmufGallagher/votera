<?php
if (!function_exists('e')) {
    function e($value) {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

$active = $data['active'] ?? 'dashboard';
$pemilih = $_SESSION['pemilih'] ?? ['nama' => 'Pemilih Votera', 'nis' => '00000000'];

$navClass = function ($key) use ($active) {
    if ($active === $key) {
        return "flex items-center gap-4 bg-white/10 text-white px-5 py-3.5 rounded-xl font-semibold border-l-4 border-c1 shadow-[inset_4px_0_15px_rgba(255,255,255,0.05)]";
    }
    return "flex items-center gap-4 text-c1/60 hover:text-white hover:bg-white/5 px-5 py-3.5 rounded-xl font-medium transition-all";
};
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Votera - Panel Pemilih</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style type="text/tailwindcss">
        @theme {
            --color-c1: #e9d5ff;
            --color-c2: #3e0e46;
            --color-c3: #ffffff;
            --font-sans: 'Poppins', sans-serif;
        }
        
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(62, 14, 70, 0.1);
            border-radius: 20px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(62, 14, 70, 0.2);
        }
    </style>
</head>
<body class="bg-c3 min-h-screen md:h-screen md:max-h-screen flex flex-col md:flex-row font-sans antialiased selection:bg-c2 selection:text-white bg-[linear-gradient(135deg,_#fdfbf7_0%,_#f3e8ff_100%)] md:overflow-hidden">

    <aside class="bg-c2 w-full md:w-72 h-auto md:h-full flex flex-col p-6 sticky top-0 md:top-0 z-20 shadow-[10px_0_40px_rgba(62,14,70,0.06)] border-b md:border-b-0 md:border-r border-white/5 relative overflow-y-auto shrink-0 transition-all duration-300">
        <div class="absolute top-0 left-0 w-full h-32 bg-gradient-to-b from-white/5 to-transparent pointer-events-none"></div>

        <div class="flex items-center justify-between md:justify-center mb-0 md:mb-12 relative z-10">
            <div class="flex items-center gap-3">
                <i class="bi bi-fingerprint text-c1 text-4xl"></i>
                <h1 class="text-2xl font-bold tracking-widest text-c1 uppercase">VOTERA</h1>
            </div>
            <button class="text-c1 text-3xl md:hidden cursor-pointer p-1 transition-transform active:scale-95" 
                    onclick="const mNav = document.getElementById('mobile-nav'); mNav.classList.toggle('hidden'); mNav.classList.toggle('flex');">
                <i class="bi bi-list"></i>
            </button>
        </div>

        <nav id="mobile-nav" class="hidden md:flex flex-col gap-2 relative z-10 mt-5 md:mt-0">
            <a href="<?= BASE_URL ?>/home" class="<?= $navClass('dashboard') ?>">
                <i class="bi bi-grid-1x2-fill <?= $active === 'dashboard' ? 'text-c1' : '' ?>"></i> Beranda
            </a>
            <a href="<?= BASE_URL ?>/kandidat" class="<?= $navClass('kandidat') ?>">
                <i class="bi bi-people-fill <?= $active === 'kandidat' ? 'text-c1' : '' ?>"></i> Info Kandidat
            </a>
            <a href="<?= BASE_URL ?>/auth/logout" class="flex md:hidden items-center gap-4 text-red-400 hover:text-red-300 hover:bg-red-400/10 p-3.5 rounded-xl font-medium transition-all mt-4 border border-red-500/10">
                <i class="bi bi-power"></i> Keluar Aplikasi
            </a>
        </nav>

        <div class="hidden md:block mt-auto pt-4 relative z-10">
            <div class="flex items-center gap-4 bg-black/20 p-3.5 rounded-2xl border border-white/5 mb-3 shadow-inner">
                <div class="w-10 h-10 rounded-xl bg-c1/10 flex items-center justify-center border border-c1/20 text-c1 shrink-0">
                    <i class="bi bi-person-fill text-xl"></i>
                </div>
                <div class="overflow-hidden">
                    <p class="text-sm font-semibold tracking-wide text-white truncate"><?= e($pemilih['nama']) ?></p>
                    <p class="text-xs text-c1/50 tracking-wider font-light mt-0.5"><?= e($pemilih['nis']) ?></p>
                </div>
            </div>
            <a href="<?= BASE_URL ?>/auth/logout" class="flex items-center gap-4 text-red-400 hover:text-red-300 hover:bg-red-400/10 p-3.5 rounded-xl font-medium transition-all text-sm group">
                <i class="bi bi-power text-lg transition-transform group-hover:rotate-12"></i> Keluar Aplikasi
            </a>
        </div>
    </aside>

    <div class="flex-1 w-full h-full md:h-full md:overflow-y-auto flex flex-col custom-scrollbar">