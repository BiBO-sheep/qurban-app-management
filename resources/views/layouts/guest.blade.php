<!DOCTYPE html>
<html class="dark" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Qurban Majestik - Login Portal</title>

    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;600&family=JetBrains+Mono:wght@500&family=Syne:wght@700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: { primary: "#59de9b", secondary: "#e9c349", tertiary: "#d1bcff", surface: "#131313", "surface-container-highest": "#353534", "surface-container-lowest": "#0e0e0e", "outline-variant": "#3d4a41" },
                    fontFamily: { "display-lg": ["Syne"], "body-lg": ["Hanken Grotesk"], "title-md": ["Hanken Grotesk"], "label-sm": ["JetBrains Mono"] }
                }
            }
        };
    </script>
    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .bg-cyber-gradient { background: radial-gradient(circle at 20% 30%, rgba(89,222,155,0.15) 0%, transparent 40%), radial-gradient(circle at 80% 70%, rgba(233,195,73,0.1) 0%, transparent 40%); }
        .gold-thread { box-shadow: inset 0 1px 0 0 rgba(233,195,73,0.3); }
    </style>
</head>
<body class="bg-surface text-gray-200 min-h-screen w-full flex items-center justify-center relative overflow-hidden bg-cyber-gradient selection:bg-primary/30">

    <div class="absolute top-0 left-0 w-full h-full pointer-events-none z-0 opacity-40">
        <div class="absolute -top-[20%] -left-[10%] w-[600px] h-[600px] bg-primary/20 blur-[150px] rounded-full"></div>
        <div class="absolute -bottom-[20%] -right-[10%] w-[500px] h-[500px] bg-secondary/10 blur-[120px] rounded-full"></div>
    </div>

    <div class="relative z-10 w-full max-w-[480px] px-4 md:px-0">
        <div class="bg-surface/15 backdrop-blur-xl border border-outline-variant/30 rounded-xl p-10 shadow-[0_40px_80px_-20px_rgba(0,0,0,0.8)] gold-thread relative overflow-hidden">

            <div class="absolute top-0 left-0 w-16 h-16 border-t border-l border-primary/40 rounded-tl-xl opacity-50"></div>
            <div class="absolute bottom-0 right-0 w-16 h-16 border-b border-r border-secondary/40 rounded-br-xl opacity-50"></div>

            {{ $slot }}

            <div class="mt-12 pt-6 border-t border-outline-variant/20 text-center">
                <span class="font-label-sm text-xs text-gray-400 tracking-widest">1446 H / 2026 M</span>
            </div>
        </div>
    </div>
</body>
</html>
