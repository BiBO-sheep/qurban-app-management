<!DOCTYPE html>
<html class="dark" lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Qurban Majestik</title>
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;600&family=JetBrains+Mono:wght@500&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .icon-fill { font-variation-settings: 'FILL' 1; }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #3d4a41; border-radius: 20px; }
    </style>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: { primary: "#59de9b", secondary: "#e9c349", tertiary: "#d1bcff", surface: "#131313", "surface-container-high": "#2a2a2a", "outline-variant": "#3d4a41" }
                }
            }
        };
    </script>
</head>

<body class="bg-surface text-gray-200 min-h-screen relative overflow-x-hidden selection:bg-primary/30" x-data="{ mobileMenuOpen: false }">

    <div class="fixed inset-0 z-0 pointer-events-none opacity-40 mix-blend-screen">
        <div class="absolute top-[-20%] left-[-10%] w-[60vw] h-[60vw] bg-[#a37bff] rounded-full blur-[150px]"></div>
        <div class="absolute bottom-[-20%] right-[-10%] w-[60vw] h-[60vw] bg-[#00a86b] rounded-full blur-[150px]"></div>
    </div>

    <div x-show="mobileMenuOpen"
         @click="mobileMenuOpen = false"
         class="fixed inset-0 bg-black/50 z-40 lg:hidden"
         x-transition.opacity
         style="display: none;"></div>

    <nav :class="mobileMenuOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
         class="flex flex-col fixed left-0 top-0 h-full py-8 px-4 bg-surface/80 lg:bg-surface/15 backdrop-blur-xl border-r border-outline-variant/20 w-64 z-50 transition-transform duration-300 ease-in-out">

        <div class="mb-12 px-4 flex flex-col gap-2 relative">
            <h1 class="text-3xl font-bold text-primary tracking-tight font-['Syne']">Qurban Majestik</h1>

            <button @click="mobileMenuOpen = false" class="lg:hidden absolute -right-2 top-0 text-gray-400 hover:text-white">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <ul class="flex flex-col gap-2">
            <li>
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg font-bold transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-primary/20 text-primary shadow-[0_0_15px_rgba(89,222,155,0.3)]' : 'text-gray-400 hover:text-primary hover:bg-[#2a2a2a]/50' }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('dashboard') ? 'icon-fill' : '' }}">dashboard</span> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('panitia') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg font-bold transition-all duration-200 {{ request()->routeIs('panitia') ? 'bg-primary/20 text-primary shadow-[0_0_15px_rgba(89,222,155,0.3)]' : 'text-gray-400 hover:text-primary hover:bg-[#2a2a2a]/50' }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('panitia') ? 'icon-fill' : '' }}">group</span> Panitia
                </a>
            </li>
            <li>
                <a href="{{ route('hewan') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg font-bold transition-all duration-200 {{ request()->routeIs('hewan') ? 'bg-primary/20 text-primary shadow-[0_0_15px_rgba(89,222,155,0.3)]' : 'text-gray-400 hover:text-primary hover:bg-[#2a2a2a]/50' }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('hewan') ? 'icon-fill' : '' }}">pets</span> Hewan
                </a>
            </li>
            <li>
                <a href="{{ route('mudhohi') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg font-bold transition-all duration-200 {{ request()->routeIs('mudhohi') ? 'bg-primary/20 text-primary shadow-[0_0_15px_rgba(89,222,155,0.3)]' : 'text-gray-400 hover:text-primary hover:bg-[#2a2a2a]/50' }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('mudhohi') ? 'icon-fill' : '' }}">person</span> Mudhohi
                </a>
            </li>
            <li>
                <a href="{{ route('mustahiq') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg font-bold transition-all duration-200 {{ request()->routeIs('mustahiq') ? 'bg-primary/20 text-primary shadow-[0_0_15px_rgba(89,222,155,0.3)]' : 'text-gray-400 hover:text-primary hover:bg-[#2a2a2a]/50' }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('mustahiq') ? 'icon-fill' : '' }}">diversity_3</span> Mustahiq
                </a>
            </li>
            <li>
                <a href="{{ route('rab') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg font-bold transition-all duration-200 {{ request()->routeIs('rab') ? 'bg-primary/20 text-primary shadow-[0_0_15px_rgba(89,222,155,0.3)]' : 'text-gray-400 hover:text-primary hover:bg-[#2a2a2a]/50' }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('rab') ? 'icon-fill' : '' }}">payments</span> RAB
                </a>
            </li>
        </ul>

        <div class="mt-auto">
            <a href="{{ route('settings') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg border-t border-outline-variant/20 pt-4 mt-4 font-bold transition-all duration-200 {{ request()->routeIs('settings') ? 'text-primary bg-[#2a2a2a]/40' : 'text-gray-400 hover:text-primary hover:bg-[#2a2a2a]/50' }}">
                <span class="material-symbols-outlined {{ request()->routeIs('settings') ? 'icon-fill' : '' }}">settings</span> Settings
            </a>
        </div>
    </nav>

    <div class="lg:ml-64 flex flex-col min-h-screen relative z-10 w-full lg:w-[calc(100%-16rem)]">

        <header class="flex items-center justify-between w-full px-4 lg:px-8 sticky top-0 z-30 bg-surface/10 backdrop-blur-md border-b border-secondary/20 shadow-md h-20">

            <div class="flex items-center gap-4">
                <button @click="mobileMenuOpen = true" class="lg:hidden text-gray-300 hover:text-primary transition-colors p-2 rounded-full hover:bg-[#2a2a2a]/80">
                    <span class="material-symbols-outlined">menu</span>
                </button>
                <h2 class="text-xl font-bold text-primary hidden sm:block">Qurban Dashboard</h2>
            </div>

            <div class="flex items-center gap-2 lg:gap-4">
                <div class="hidden md:flex items-center bg-[#1c1b1b]/50 border border-outline-variant/30 rounded-full px-4 py-2 focus-within:border-primary transition-all">
                    <span class="material-symbols-outlined text-gray-400 text-sm mr-2">search</span>
                    <input class="bg-transparent border-none outline-none text-white placeholder:text-gray-500 w-40 lg:w-48 focus:ring-0 p-0 text-sm" placeholder="Search..." type="text">
                </div>

                <button class="text-gray-400 hover:text-white rounded-full p-2 relative">
                    <span class="material-symbols-outlined">notifications</span>
                    <span class="absolute top-1 right-1 w-2 h-2 bg-red-400 rounded-full shadow-[0_0_5px_rgba(255,180,171,0.8)]"></span>
                </button>

                <div class="flex items-center gap-3 ml-2 pl-4 border-l border-outline-variant/30 relative" x-data="{ openProfile: false }">
                    <span class="text-secondary font-bold text-xs lg:text-sm hidden sm:block">
                        {{ \App\Models\QurbanPeriod::where('is_active', true)->value('tahun_hijriah') ?? 'Tahun Belum Aktif' }}
                    </span>

                    <button @click="openProfile = !openProfile" class="w-10 h-10 rounded-full bg-[#393939] border border-primary/50 flex items-center justify-center text-primary font-bold shadow-[0_0_10px_rgba(89,222,155,0.2)] hover:brightness-110 transition-all">
                        {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                    </button>

                    <div x-show="openProfile" @click.outside="openProfile = false" style="display: none;"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="absolute right-0 top-12 mt-2 w-48 bg-[#2a2a2a] border border-outline-variant/50 rounded-lg shadow-xl py-2 z-50">

                        <div class="px-4 py-2 border-b border-outline-variant/30 mb-2">
                            <p class="text-sm text-white font-bold truncate">{{ Auth::user()->name ?? 'Panitia' }}</p>
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-[#131313]/50 hover:text-red-300 transition-colors flex items-center gap-2">
                                <span class="material-symbols-outlined text-sm">logout</span> Keluar Portal
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        {{ $slot }}

    </div>
</body>
</html>
