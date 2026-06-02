<?php
$active = $data['active'] ?? 'dashboard';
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
    <title>Votera - Panel Admin</title>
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
    </style>
</head>
<body class="bg-c3 min-h-screen flex flex-col xl:flex-row font-sans antialiased selection:bg-c2 selection:text-white bg-[linear-gradient(135deg,_#fdfbf7_0%,_#f3e8ff_100%)]">

    <aside class="bg-c2 w-full xl:w-72 xl:min-h-screen flex flex-col p-6 sticky top-0 z-20 shadow-[10px_0_40px_rgba(62,14,70,0.06)] border-r border-white/5 relative overflow-hidden shrink-0">
        <div class="flex items-center justify-between xl:justify-center mb-8 relative z-10">
            <div class="flex items-center gap-3">
                <i class="bi bi-shield-check text-c1 text-3xl"></i>
                <div class="flex flex-col">
                    <h1 class="text-xl font-bold tracking-widest text-white uppercase leading-none">VOTERA</h1>
                    <span class="text-[10px] text-c1/70 uppercase tracking-widest font-semibold mt-1">Admin Panel</span>
                </div>
            </div>
            <button class="text-c1 text-3xl xl:hidden cursor-pointer p-1">
                <i class="bi bi-list"></i>
            </button>
        </div>

        <nav class="hidden xl:flex flex-col gap-2 relative z-10">
            <a href="<?= BASE_URL . "/dashboard" ?>" class="<?= $navClass('dashboard') ?>">
                <i class="bi bi-speedometer2 <?= $active === 'dashboard' ? 'text-c1' : '' ?>"></i> Dashboard
            </a>
            
            <p class="text-c1/40 text-[10px] uppercase tracking-widest font-bold mt-4 mb-1 px-5">Manajemen Data</p>
            <a href="<?= BASE_URL . "/kandidat" ?>" class="<?= $navClass('kandidat') ?>">
                <i class="bi bi-person-vcard <?= $active === 'kandidat' ? 'text-c1' : '' ?>"></i> Kelola Kandidat
            </a>
            <a href="<?= BASE_URL . "/pemilih" ?>" class="<?= $navClass('pemilih') ?>">
                <i class="bi bi-people <?= $active === 'pemilih' ? 'text-c1' : '' ?>"></i> Kelola Pemilih
            </a>
            <a href="<?= BASE_URL . "/suara" ?>" class="<?= $navClass('suara') ?>">
                <i class="bi bi-bar-chart-steps <?= $active === 'suara' ? 'text-c1' : '' ?>"></i> Data Suara
            </a>
            
            <p class="text-c1/40 text-[10px] uppercase tracking-widest font-bold mt-4 mb-1 px-5">Sistem</p>
            <a href="<?= BASE_URL . "/votingsession" ?>" class="<?= $navClass('voting_session') ?>">
                <i class="bi bi-collection-play <?= $active === 'voting_session' ? 'text-c1' : '' ?>"></i> Kelola Sesi
            </a>
            <a href="<?= BASE_URL . "/laporan" ?>" class="<?= $navClass('laporan') ?>">
                <i class="bi bi-file-earmark-bar-graph <?= $active === 'laporan' ? 'text-c1' : '' ?>"></i> Hasil & Laporan
            </a>
        </nav>

        <div class="hidden xl:block mt-auto pt-6 border-t border-white/10 relative z-10">
            <a href="<?= BASE_URL . "/auth/logout" ?>" class="flex items-center gap-4 text-red-400 hover:text-red-300 hover:bg-red-400/10 p-3.5 rounded-xl font-medium transition-all">
                <i class="bi bi-power text-xl"></i> Keluar Sistem
            </a>
        </div>
    </aside>

    <main class="flex-1 p-6 lg:p-10 xl:p-12 max-w-7xl w-full mx-auto">