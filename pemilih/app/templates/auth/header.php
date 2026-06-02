<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Votera - Login Pemilih</title>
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
<body class="bg-[#f3e8ff] min-h-screen flex items-center justify-center font-sans antialiased p-4 bg-[linear-gradient(135deg,_#fdfbf7_0%,_#f3e8ff_100%)]">

    <div class="w-full max-w-4xl min-h-[550px] rounded-3xl shadow-[0_25px_60px_-15px_rgba(62,14,70,0.2)] overflow-hidden flex flex-col md:flex-row border border-white/40">
        
        <div class="w-full md:w-1/2 bg-c2 p-12 flex flex-col justify-between relative overflow-hidden">
            <div class="absolute -top-10 -left-10 w-32 h-32 border border-c1/10 rounded-full pointer-events-none"></div>
            <div class="absolute -bottom-16 -right-16 w-48 h-48 bg-purple-950/40 rounded-full blur-2xl pointer-events-none"></div>

            <div class="flex items-center gap-3 relative z-10">
                <i class="bi bi-fingerprint text-c1 text-4xl"></i>
                <span class="text-2xl font-bold tracking-widest text-c1 uppercase">Votera</span>
            </div>

            <div class="my-12 md:my-0 relative z-10">
                <h2 class="text-3xl font-bold text-white leading-tight mb-4">
                    Satu Suaramu, <br>
                    <span class="text-c1">Masa Depan</span> OSIS.
                </h2>
                <p class="text-c1/70 font-light text-sm leading-relaxed">
                    Masuk ke bilik digital Votera. Suara yang kamu berikan bersifat rahasia, jujur, langsung, dan dihitung secara otomatis oleh sistem pusat.
                </p>
            </div>

            <div class="text-c1/30 text-[10px] font-light tracking-wider relative z-10 hidden md:block">
                &copy; 2026 Votera Digital Election.
            </div>
        </div>