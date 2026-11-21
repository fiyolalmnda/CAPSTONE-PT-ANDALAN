<!DOCTYPE html>
<html lang="id" class="scroll-smooth h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PT Andalan - Sistem Manajemen Kru Kapal')</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/pt-andalan-logo.png') }}">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Chart.js for Interactive Charts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Alpine.js for Dynamic Modals & Alerts -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }

        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }

        /* Custom slim scrollbar for sidebar */
        .custom-sidebar-scroll::-webkit-scrollbar {
            width: 4px;
        }
        .custom-sidebar-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-sidebar-scroll::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.12);
            border-radius: 4px;
        }
        .custom-sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.25);
        }

        /* Sidebar Base Resizable Styling */
        #sidebar {
            position: relative;
            min-width: 72px;
            max-width: 480px;
        }

        /* Right border resizer handle (Tarik untuk melebarkan / menciutkan) */
        #sidebarResizer {
            position: absolute;
            top: 0;
            right: -3px;
            width: 6px;
            height: 100%;
            cursor: col-resize;
            z-index: 50;
            transition: background-color 0.15s ease;
        }
        #sidebarResizer:hover, #sidebarResizer.is-dragging {
            background-color: #0284c7; /* cyan/sky highlight */
        }

        /* Collapsed (Kecil / Menciut) Sidebar Styles */
        #sidebar.is-collapsed {
            width: 72px !important;
        }
        #sidebar.is-collapsed .sidebar-text-content {
            display: none !important;
        }
        #sidebar.is-collapsed .sidebar-nav-item {
            justify-content: center !important;
            padding-left: 0.5rem !important;
            padding-right: 0.5rem !important;
        }
        #sidebar.is-collapsed .sidebar-tooltip {
            display: block !important;
        }

        /* Completely Hidden Sidebar Styles on Desktop */
        #sidebar.is-hidden {
            display: none !important;
        }
    </style>
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased h-screen overflow-hidden flex flex-col selection:bg-cyan-500 selection:text-white">
    <div class="h-screen w-full flex flex-col lg:flex-row overflow-hidden antialiased">
        <!-- Mobile Header Bar -->
        <div class="lg:hidden bg-[#071626] text-white px-4 py-3 flex items-center justify-between border-b border-white/10 shrink-0 z-50">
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

        @php
            // Identify current role from route or request
            $currentRole = 'staff-crewing';
            if (request()->is('crewing-manager*')) $currentRole = 'crewing-manager';
            elseif (request()->is('kru-kapal*')) $currentRole = 'kru-kapal';
            elseif (request()->is('crewing-executive*')) $currentRole = 'crewing-executive';
            elseif (request()->is('super-admin*')) $currentRole = 'super-admin';
            elseif (request()->is('head-support*')) $currentRole = 'head-support';

            // User Info based on active role
            $roleUsers = [
                'staff-crewing' => ['name' => 'Andi Saputra', 'role' => 'Staff Crewing', 'initials' => 'AS', 'bg' => 'bg-[#0B1E36]'],
                'crewing-manager' => ['name' => 'Capt. Hendra Gunawan', 'role' => 'Crewing Manager', 'initials' => 'HG', 'bg' => 'bg-indigo-900'],
                'kru-kapal' => ['name' => 'Ahmad Fauzan', 'role' => 'Chief Officer (Kru)', 'initials' => 'AF', 'bg' => 'bg-sky-700'],
                'crewing-executive' => ['name' => 'Ir. Budi Hartono', 'role' => 'Crewing Executive', 'initials' => 'BH', 'bg' => 'bg-slate-900'],
                'super-admin' => ['name' => 'Siti Rahmawati', 'role' => 'Super Admin', 'initials' => 'SR', 'bg' => 'bg-emerald-900'],
                'head-support' => ['name' => 'Dr. Wahyu Hidayat', 'role' => 'Head of Support Service', 'initials' => 'WH', 'bg' => 'bg-teal-900'],
            ];
            $userProfile = $roleUsers[$currentRole] ?? $roleUsers['staff-crewing'];
        @endphp

        <!-- Sidebar Navigation (Resizable: Tarik untuk Melebarkan / Menciutkan, Sticky locked in viewport) -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-[#071626] text-slate-300 flex flex-col justify-between -translate-x-full lg:translate-x-0 lg:static lg:h-screen lg:shrink-0 border-r border-white/5 transition-[width,margin] duration-200">
            <!-- Draggable border to resize wider / narrower -->
            <div id="sidebarResizer" class="hidden lg:block" title="Tarik ke kanan/kiri untuk melebarkan atau menciutkan sidebar (Klik ganda untuk reset)"></div>

            <!-- Sidebar Top Content -->
            <div class="flex flex-col h-full overflow-hidden">
                <!-- Sidebar Header / Logo -->
                <div class="p-4 sm:p-5 pb-4 border-b border-white/5 flex items-center justify-between shrink-0">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 group overflow-hidden">
                        <div class="w-10 h-10 rounded-xl bg-[#081f38] p-2 flex items-center justify-center border border-white/10 shadow-sm group-hover:scale-105 transition-transform duration-200 shrink-0">
                            <img src="{{ asset('images/ship-icon-transparent.png') }}" alt="Logo" class="w-full h-full object-contain filter drop-shadow">
                        </div>
                        <div class="sidebar-text-content overflow-hidden">
                            <span class="font-extrabold text-white tracking-wider text-sm uppercase block leading-tight truncate">PT ANDALAN</span>
                            <span class="text-[11px] font-semibold text-sky-400 block leading-tight mt-0.5 truncate">{{ $userProfile['role'] }}</span>
                        </div>
                    </a>

                    <!-- Sidebar Toggle/Collapse Button inside Sidebar -->
                    <button id="sidebarCollapseBtn" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/10 transition-colors hidden lg:block shrink-0" title="Buka / Tutup Sidebar">
                        <svg id="collapseIcon" class="w-4 h-4 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
                        </svg>
                    </button>
                </div>

                <!-- Menu Utama Label -->
                <div class="px-5 pt-4 pb-1 sidebar-text-content shrink-0">
                    <span class="block text-[10px] font-extrabold uppercase tracking-widest text-slate-400">
                        MENU UTAMA
                    </span>
                </div>

                <!-- Scrollable Role Menus Container (Scrolls independently if needed) -->
                <div class="flex-1 overflow-y-auto px-3.5 py-2 space-y-1 custom-sidebar-scroll">
                    <nav class="space-y-1">
                        @if($currentRole === 'staff-crewing')
                            <!-- 1. Staff Crewing Menus -->
                            <a href="{{ route('staff-crewing.dashboard') }}" class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('staff-crewing.dashboard') || request()->routeIs('dashboard') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" title="Dashboard">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('staff-crewing.dashboard') || request()->routeIs('dashboard') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5" /><rect x="14" y="3" width="7" height="7" rx="1.5" /><rect x="14" y="14" width="7" height="7" rx="1.5" /><rect x="3" y="14" width="7" height="7" rx="1.5" /></svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Dashboard</span>
                                <span class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Dashboard</span>
                            </a>
                            <a href="{{ route('staff-crewing.kru') }}" class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('staff-crewing.kru') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" title="Data kru">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('staff-crewing.kru') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Data kru</span>
                                <span class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Data kru</span>
                            </a>
                            <a href="{{ route('staff-crewing.kapal') }}" class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('staff-crewing.kapal') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" title="Data kapal">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('staff-crewing.kapal') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.5l1.5-4.5h15l1.5 4.5M4.5 13.5v3a2 2 0 002 2h11a2 2 0 002-2v-3M9 9V5a1 1 0 011-1h4a1 1 0 011 1v4M3 19c2 0 3-1 4.5-1s2.5 1 4.5 1 3-1 4.5-1 2.5 1 4.5 1" /></svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Data kapal</span>
                                <span class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Data kapal</span>
                            </a>
                            <a href="{{ route('staff-crewing.dokumen') }}" class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('staff-crewing.dokumen') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" title="Dokumen kru">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('staff-crewing.dokumen') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Dokumen kru</span>
                                <span class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Dokumen kru</span>
                            </a>
                            <a href="{{ route('staff-crewing.roster') }}" class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('staff-crewing.roster') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" title="Plotting roster">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('staff-crewing.roster') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Plotting roster</span>
                                <span class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Plotting roster</span>
                            </a>
                            <a href="{{ route('staff-crewing.laporan') }}" class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('staff-crewing.laporan') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" title="Laporan">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('staff-crewing.laporan') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" /></svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Laporan</span>
                                <span class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Laporan</span>
                            </a>

                        @elseif($currentRole === 'crewing-manager')
                            <!-- 2. Crewing Manager Menus -->
                            <a href="{{ route('crewing-manager.dashboard') }}" class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('crewing-manager.dashboard') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" title="Dashboard">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('crewing-manager.dashboard') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5" /><rect x="14" y="3" width="7" height="7" rx="1.5" /><rect x="14" y="14" width="7" height="7" rx="1.5" /><rect x="3" y="14" width="7" height="7" rx="1.5" /></svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Dashboard</span>
                                <span class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Dashboard</span>
                            </a>
                            <a href="{{ route('crewing-manager.review-plotting') }}" class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('crewing-manager.review-plotting') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" title="Review plotting">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('crewing-manager.review-plotting') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Review plotting</span>
                                <span class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Review plotting</span>
                            </a>
                            <a href="{{ route('crewing-manager.validasi-dokumen') }}" class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('crewing-manager.validasi-dokumen') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" title="Validasi dokumen">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('crewing-manager.validasi-dokumen') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Validasi dokumen</span>
                                <span class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Validasi dokumen</span>
                            </a>
                            <a href="{{ route('crewing-manager.riwayat-review') }}" class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('crewing-manager.riwayat-review') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" title="Riwayat review">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('crewing-manager.riwayat-review') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Riwayat review</span>
                                <span class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Riwayat review</span>
                            </a>

                        @elseif($currentRole === 'kru-kapal')
                            <!-- 3. Kru Kapal Menus -->
                            <a href="{{ route('kru-kapal.dashboard') }}" class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('kru-kapal.dashboard') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" title="Dashboard Saya">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('kru-kapal.dashboard') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5" /><rect x="14" y="3" width="7" height="7" rx="1.5" /><rect x="14" y="14" width="7" height="7" rx="1.5" /><rect x="3" y="14" width="7" height="7" rx="1.5" /></svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Dashboard Saya</span>
                                <span class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Dashboard Saya</span>
                            </a>
                            <a href="{{ route('kru-kapal.jadwal') }}" class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('kru-kapal.jadwal') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" title="Jadwal & Penugasan">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('kru-kapal.jadwal') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Jadwal & Penugasan</span>
                                <span class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Jadwal & Penugasan</span>
                            </a>
                            <a href="{{ route('kru-kapal.dokumen') }}" class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('kru-kapal.dokumen') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" title="Dokumen & Sertifikat">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('kru-kapal.dokumen') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Dokumen & Sertifikat</span>
                                <span class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Dokumen & Sertifikat</span>
                            </a>
                            <a href="{{ route('kru-kapal.profil') }}" class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('kru-kapal.profil') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" title="Profil Pelaut">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('kru-kapal.profil') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Profil Pelaut</span>
                                <span class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Profil Pelaut</span>
                            </a>

                        @elseif($currentRole === 'crewing-executive')
                            <!-- 4. Crewing Executive Menus -->
                            <a href="{{ route('crewing-executive.dashboard') }}" class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('crewing-executive.dashboard') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" title="Dashboard Eksekutif">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('crewing-executive.dashboard') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5" /><rect x="14" y="3" width="7" height="7" rx="1.5" /><rect x="14" y="14" width="7" height="7" rx="1.5" /><rect x="3" y="14" width="7" height="7" rx="1.5" /></svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Dashboard Eksekutif</span>
                                <span class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Dashboard Eksekutif</span>
                            </a>
                            <a href="{{ route('crewing-executive.approval') }}" class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('crewing-executive.approval') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" title="Persetujuan Final">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('crewing-executive.approval') ? 'text-emerald-400' : 'text-slate-400 group-hover:text-emerald-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Persetujuan Final</span>
                                <span class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Persetujuan Final</span>
                            </a>
                            <a href="{{ route('crewing-executive.analitik') }}" class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('crewing-executive.analitik') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" title="Analitik Strategis">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('crewing-executive.analitik') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Analitik Strategis</span>
                                <span class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Analitik Strategis</span>
                            </a>
                            <a href="{{ route('crewing-executive.laporan') }}" class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('crewing-executive.laporan') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" title="Laporan Eksekutif">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('crewing-executive.laporan') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Laporan Eksekutif</span>
                                <span class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Laporan Eksekutif</span>
                            </a>

                        @elseif($currentRole === 'super-admin')
                            <!-- 5. Super Admin Menus -->
                            <a href="{{ route('super-admin.dashboard') }}" class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('super-admin.dashboard') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" title="Dashboard Sistem">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('super-admin.dashboard') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5" /><rect x="14" y="3" width="7" height="7" rx="1.5" /><rect x="14" y="14" width="7" height="7" rx="1.5" /><rect x="3" y="14" width="7" height="7" rx="1.5" /></svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Dashboard Sistem</span>
                                <span class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Dashboard Sistem</span>
                            </a>
                            <a href="{{ route('super-admin.users') }}" class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('super-admin.users') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" title="Manajemen Pengguna">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('super-admin.users') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Manajemen Pengguna</span>
                                <span class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Manajemen Pengguna</span>
                            </a>
                            <a href="{{ route('super-admin.roles') }}" class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('super-admin.roles') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" title="Hak Akses & Role">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('super-admin.roles') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" /></svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Hak Akses & Role</span>
                                <span class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Hak Akses & Role</span>
                            </a>
                            <a href="{{ route('super-admin.audit') }}" class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('super-admin.audit') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" title="Log Audit Aktivitas">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('super-admin.audit') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Log Audit Aktivitas</span>
                                <span class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Log Audit Aktivitas</span>
                            </a>

                        @elseif($currentRole === 'head-support')
                            <!-- 6. Head of Support Service Menus -->
                            <a href="{{ route('head-support.dashboard') }}" class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('head-support.dashboard') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" title="Dashboard Support">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('head-support.dashboard') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5" /><rect x="14" y="3" width="7" height="7" rx="1.5" /><rect x="14" y="14" width="7" height="7" rx="1.5" /><rect x="3" y="14" width="7" height="7" rx="1.5" /></svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Dashboard Support</span>
                                <span class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Dashboard Support</span>
                            </a>
                            <a href="{{ route('head-support.medis') }}" class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('head-support.medis') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" title="Monitoring MCU & Medis">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('head-support.medis') ? 'text-rose-400' : 'text-slate-400 group-hover:text-rose-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Monitoring MCU & Medis</span>
                                <span class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Monitoring MCU & Medis</span>
                            </a>
                            <a href="{{ route('head-support.logistik') }}" class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('head-support.logistik') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" title="Logistik & Tiket Kru">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('head-support.logistik') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" /></svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Logistik & Tiket Kru</span>
                                <span class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Logistik & Tiket Kru</span>
                            </a>
                            <a href="{{ route('head-support.akomodasi') }}" class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('head-support.akomodasi') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}" title="Akomodasi & Transit">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('head-support.akomodasi') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Akomodasi & Transit</span>
                                <span class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Akomodasi & Transit</span>
                            </a>
                        @endif
                    </nav>
                </div>
            </div>

            <!-- Sidebar Footer / Only Clean Logout (Matching Original Staff Mockup) -->
            <div class="p-4 border-t border-white/5 shrink-0">
                <a href="{{ route('home') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-400 hover:text-rose-400 hover:bg-white/5 font-semibold text-xs transition-colors duration-150 group" title="Keluar">
                    <div class="shrink-0 flex items-center justify-center w-5 h-5">
                        <svg class="w-4 h-4 text-slate-500 group-hover:text-rose-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </div>
                    <span class="sidebar-text-content whitespace-nowrap">Keluar</span>
                    <span class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Keluar</span>
                </a>
            </div>
        </aside>

        <!-- Overlay for mobile drawer -->
        <div id="mobileOverlay" class="fixed inset-0 bg-black/50 z-30 hidden lg:hidden"></div>

        <!-- Main Page Container (Scrolls independently, keeps sidebar locked) -->
        <div id="mainContentArea" class="flex-1 flex flex-col h-screen overflow-y-auto min-w-0 bg-[#F8FAFC]">
            <!-- Top Header (No Blue Line, No Hamburger) -->
            <header class="bg-white border-b border-slate-100 px-6 sm:px-8 py-3.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sticky top-0 z-20 shrink-0">
                <div>
                    <h1 class="text-base sm:text-xl font-bold text-slate-900 tracking-tight leading-tight">
                        @yield('page-title', 'Dashboard')
                    </h1>
                    <p class="text-[11px] text-slate-500 font-medium mt-0.5">
                        @yield('page-subtitle', 'Sistem Manajemen Maritim PT Andalan')
                    </p>
                </div>

                <!-- Right Header: Notification + Profile -->
                <div class="flex items-center gap-3 sm:gap-4">
                    <!-- Notification Bell -->
                    <button class="relative w-9 h-9 rounded-full border border-slate-200 flex items-center justify-center text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors focus:outline-none" aria-label="Notifications">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-rose-500 rounded-full ring-2 ring-white"></span>
                    </button>

                    <!-- Active User Card -->
                    <div class="flex items-center gap-2.5 pl-2 sm:pl-3 border-l border-slate-200">
                        <div class="w-9 h-9 rounded-full {{ $userProfile['bg'] }} text-white flex items-center justify-center font-bold text-xs tracking-wider shadow-2xs">
                            {{ $userProfile['initials'] }}
                        </div>
                        <div class="text-left">
                            <span class="block text-xs font-bold text-slate-900 leading-tight">{{ $userProfile['name'] }}</span>
                            <span class="block text-[11px] font-medium text-slate-500 leading-tight">{{ $userProfile['role'] }}</span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Body -->
            <div class="flex-1 pb-10">
                @yield('main-content')
            </div>
        </div>
    </div>

    <!-- Drag-to-Resize & Collapse Control Script -->
    <script>
        (function() {
            const sidebar = document.getElementById('sidebar');
            const resizer = document.getElementById('sidebarResizer');
            const mobileBtn = document.getElementById('mobileMenuBtn');
            const overlay = document.getElementById('mobileOverlay');
            const sidebarCollapseBtn = document.getElementById('sidebarCollapseBtn');
            const collapseIcon = document.getElementById('collapseIcon');

            let isResizing = false;

            // Load saved preferences
            const savedWidth = localStorage.getItem('andalan_sidebar_width');
            const savedCollapsed = localStorage.getItem('andalan_sidebar_collapsed');

            function updateCollapseState(isCollapsed) {
                if (isCollapsed) {
                    sidebar.classList.add('is-collapsed');
                    sidebar.style.width = '72px';
                    if (collapseIcon) collapseIcon.style.transform = 'rotate(180deg)';
                } else {
                    sidebar.classList.remove('is-collapsed');
                    sidebar.style.width = savedWidth || '16rem';
                    if (collapseIcon) collapseIcon.style.transform = 'rotate(0deg)';
                }
            }

            if (window.innerWidth >= 1024) {
                if (savedCollapsed === '1') {
                    updateCollapseState(true);
                } else if (savedWidth) {
                    sidebar.style.width = savedWidth;
                }
            }

            // Draggable Resizing (Tarik sisi kanan untuk melebarkan atau menciutkan)
            if (resizer) {
                resizer.addEventListener('mousedown', function(e) {
                    isResizing = true;
                    resizer.classList.add('is-dragging');
                    document.body.classList.add('select-none');
                    document.body.style.cursor = 'col-resize';
                    sidebar.style.transition = 'none'; // instant 60fps response while dragging
                    e.preventDefault();
                });

                document.addEventListener('mousemove', function(e) {
                    if (!isResizing) return;

                    let newWidth = e.clientX;

                    // Menciutkan (collapse to icon mode) bila ditarik < 140px
                    if (newWidth < 140) {
                        sidebar.classList.add('is-collapsed');
                        sidebar.style.width = '72px';
                        if (collapseIcon) collapseIcon.style.transform = 'rotate(180deg)';
                    } else {
                        sidebar.classList.remove('is-collapsed');
                        if (collapseIcon) collapseIcon.style.transform = 'rotate(0deg)';
                        // Batas lebar maksimal 460px
                        if (newWidth > 460) newWidth = 460;
                        sidebar.style.width = newWidth + 'px';
                    }
                });

                document.addEventListener('mouseup', function() {
                    if (isResizing) {
                        isResizing = false;
                        resizer.classList.remove('is-dragging');
                        document.body.classList.remove('select-none');
                        document.body.style.cursor = '';
                        sidebar.style.transition = 'width 0.2s ease, margin 0.2s ease';

                        const isCol = sidebar.classList.contains('is-collapsed');
                        localStorage.setItem('andalan_sidebar_collapsed', isCol ? '1' : '0');
                        localStorage.setItem('andalan_sidebar_width', sidebar.style.width);
                    }
                });

                // Double click resizer border to reset to default width (16rem / 256px)
                resizer.addEventListener('dblclick', function() {
                    updateCollapseState(false);
                    localStorage.setItem('andalan_sidebar_width', '16rem');
                    localStorage.setItem('andalan_sidebar_collapsed', '0');
                });
            }

            // Sidebar Toggle Button inside Sidebar
            if (sidebarCollapseBtn) {
                sidebarCollapseBtn.addEventListener('click', function() {
                    const willCollapse = !sidebar.classList.contains('is-collapsed');
                    updateCollapseState(willCollapse);
                    localStorage.setItem('andalan_sidebar_collapsed', willCollapse ? '1' : '0');
                    if (!willCollapse) {
                        localStorage.setItem('andalan_sidebar_width', sidebar.style.width);
                    }
                });
            }

            // Mobile drawer logic
            if (mobileBtn && overlay) {
                mobileBtn.addEventListener('click', function() {
                    sidebar.classList.toggle('-translate-x-full');
                    overlay.classList.toggle('hidden');
                });
                overlay.addEventListener('click', function() {
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.add('hidden');
                });
            }

            // Handle window resize gracefully
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 1024) {
                    sidebar.classList.remove('-translate-x-full');
                    overlay.classList.add('hidden');
                }
            });
        })();
    </script>
</body>
</html>
