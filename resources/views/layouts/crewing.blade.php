<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Penjadwalan - Staff Crewing | PT Andalan')</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/pt-andalan-logo.png') }}">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Chart.js for Interactive Charts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
    </style>
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased min-h-screen flex flex-col selection:bg-cyan-500 selection:text-white">
    <div class="min-h-screen flex flex-col lg:flex-row antialiased">
        <!-- Mobile Header Bar -->
        <div class="lg:hidden bg-[#071626] text-white px-4 py-3.5 flex items-center justify-between border-b border-white/10 sticky top-0 z-50">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-[#081f38] p-1.5 flex items-center justify-center border border-white/10">
                    <img src="{{ asset('images/ship-icon-transparent.png') }}" alt="Logo" class="w-full h-full object-contain">
                </div>
                <span class="font-extrabold text-white tracking-wider text-sm uppercase">PT ANDALAN</span>
            </div>
            <button id="mobileMenuBtn" class="p-2 text-slate-300 hover:text-white focus:outline-none" aria-label="Toggle Menu">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <!-- Sidebar Navigation -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-[#071626] text-slate-300 flex flex-col justify-between transition-transform duration-300 -translate-x-full lg:translate-x-0 lg:static lg:h-screen lg:shrink-0 border-r border-white/5">
            <div class="flex flex-col h-full justify-between">
                <div>
                    <!-- Sidebar Header / Logo -->
                    <div class="p-6 pb-6 border-b border-white/5">
                        <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                            <div class="w-10 h-10 rounded-xl bg-[#081f38] p-2 flex items-center justify-center border border-white/10 shadow-sm group-hover:scale-105 transition-transform duration-200">
                                <img src="{{ asset('images/ship-icon-transparent.png') }}" alt="Logo" class="w-full h-full object-contain filter drop-shadow">
                            </div>
                            <span class="font-extrabold text-white tracking-wider text-base uppercase">PT ANDALAN</span>
                        </a>
                    </div>

                    <!-- Sidebar Menus (Exact Mockup Match) -->
                    <div class="px-3.5 py-5">
                        <nav class="space-y-1.5">
                            <!-- 1. Dashboard -->
                            <a href="{{ route('dashboard') }}" class="flex items-center gap-3.5 px-3.5 py-3 rounded-xl font-medium text-sm transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                                <svg class="w-5 h-5 {{ request()->routeIs('dashboard') ? 'text-cyan-400' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="3" width="7" height="7" rx="1.5" />
                                    <rect x="14" y="3" width="7" height="7" rx="1.5" />
                                    <rect x="14" y="14" width="7" height="7" rx="1.5" />
                                    <rect x="3" y="14" width="7" height="7" rx="1.5" />
                                </svg>
                                <span>Dashboard</span>
                            </a>

                            <!-- 2. Data Kru -->
                            <a href="{{ route('kru.index') }}" class="flex items-center gap-3.5 px-3.5 py-3 rounded-xl font-medium text-sm transition-all duration-200 {{ request()->routeIs('kru.index') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                                <svg class="w-5 h-5 {{ request()->routeIs('kru.index') ? 'text-cyan-400' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <span>Data kru</span>
                            </a>

                            <!-- 3. Data Kapal -->
                            <a href="{{ route('kapal.index') }}" class="flex items-center gap-3.5 px-3.5 py-3 rounded-xl font-medium text-sm transition-all duration-200 {{ request()->routeIs('kapal.index') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                                <svg class="w-5 h-5 {{ request()->routeIs('kapal.index') ? 'text-cyan-400' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.5l1.5-4.5h15l1.5 4.5M4.5 13.5v3a2 2 0 002 2h11a2 2 0 002-2v-3M9 9V5a1 1 0 011-1h4a1 1 0 011 1v4M3 19c2 0 3-1 4.5-1s2.5 1 4.5 1 3-1 4.5-1 2.5 1 4.5 1" />
                                </svg>
                                <span>Data kapal</span>
                            </a>

                            <!-- 4. Dokumen Kru -->
                            <a href="{{ route('dokumen.index') }}" class="flex items-center gap-3.5 px-3.5 py-3 rounded-xl font-medium text-sm transition-all duration-200 {{ request()->routeIs('dokumen.index') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                                <svg class="w-5 h-5 {{ request()->routeIs('dokumen.index') ? 'text-cyan-400' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <span>Dokumen kru</span>
                            </a>

                            <!-- 5. Plotting Roster -->
                            <a href="{{ route('roster.index') }}" class="flex items-center gap-3.5 px-3.5 py-3 rounded-xl font-medium text-sm transition-all duration-200 {{ request()->routeIs('roster.index') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                                <svg class="w-5 h-5 {{ request()->routeIs('roster.index') ? 'text-cyan-400' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>Plotting roster</span>
                            </a>

                            <!-- 6. Laporan -->
                            <a href="{{ route('laporan.index') }}" class="flex items-center gap-3.5 px-3.5 py-3 rounded-xl font-medium text-sm transition-all duration-200 {{ request()->routeIs('laporan.index') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                                <svg class="w-5 h-5 {{ request()->routeIs('laporan.index') ? 'text-cyan-400' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" />
                                </svg>
                                <span>Laporan</span>
                            </a>
                        </nav>
                    </div>
                </div>

                <!-- Sidebar Footer / Logout -->
                <div class="p-4 border-t border-white/5">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl text-slate-400 hover:text-rose-400 hover:bg-white/5 font-semibold text-sm transition-colors duration-150 group">
                        <svg class="w-5 h-5 text-slate-500 group-hover:text-rose-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>Keluar</span>
                    </a>
                </div>
            </div>
        </aside>

        <!-- Overlay for mobile drawer -->
        <div id="mobileOverlay" class="fixed inset-0 bg-black/50 z-30 hidden lg:hidden"></div>

        <!-- Main Page Container -->
        <div class="flex-1 flex flex-col min-h-screen overflow-y-auto">
            @yield('main-content')
        </div>
    </div>

    <script>
        // Mobile Drawer Toggle
        const mobileBtn = document.getElementById('mobileMenuBtn');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('mobileOverlay');

        if (mobileBtn && sidebar && overlay) {
            mobileBtn.addEventListener('click', () => {
                sidebar.classList.toggle('-translate-x-full');
                overlay.classList.toggle('hidden');
            });
            overlay.addEventListener('click', () => {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            });
        }
    </script>
</body>
</html>

