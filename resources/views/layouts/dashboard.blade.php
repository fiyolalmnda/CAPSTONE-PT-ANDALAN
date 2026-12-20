<!DOCTYPE html>
<html lang="id" class="scroll-smooth h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PT Andalan - Sistem Manajemen Kru Kapal')</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/pt-andalan-logo.png') }}">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Chart.js for Interactive Charts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Alpine.js for Dynamic Modals & Alerts -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] {
            display: none !important;
        }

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

        #sidebarResizer:hover,
        #sidebarResizer.is-dragging {
            background-color: #0284c7;
            /* cyan/sky highlight */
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

        /* Global Table Pagination (1–15 per page) */
        tbody[data-paginate]>tr.tbl-pg-hidden {
            display: none !important;
        }

        .tbl-pg-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.5rem;
            padding: 0.75rem 1.25rem;
            background-color: rgba(248, 250, 252, 0.75);
            border-top: 1px solid #f1f5f9;
            font-size: 11px;
            line-height: 1rem;
        }

        .tbl-pg-bar-boxed {
            border: 1px solid #e2e8f0;
            border-top: 1px solid #f1f5f9;
            border-bottom-left-radius: 0.75rem;
            border-bottom-right-radius: 0.75rem;
            padding: 0.625rem 1rem;
        }

        .tbl-pg-attached {
            border-bottom-left-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
            border-bottom-width: 0 !important;
        }

        .tbl-pg-info {
            color: #64748b;
            font-weight: 500;
        }

        .tbl-pg-controls {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }

        .tbl-pg-btn {
            min-width: 1.75rem;
            height: 1.75rem;
            padding: 0 0.5rem;
            border-radius: 0.5rem;
            border: 1px solid #e2e8f0;
            background-color: #ffffff;
            color: #334155;
            font-size: 11px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        .tbl-pg-btn:hover:not(:disabled):not(.is-active) {
            background-color: #f1f5f9;
        }

        .tbl-pg-btn.is-active {
            background-color: #0B1E36;
            border-color: #0B1E36;
            color: #ffffff;
        }

        .tbl-pg-btn:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        .tbl-pg-ellipsis {
            min-width: 1.5rem;
            height: 1.75rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            font-weight: 700;
            user-select: none;
        }
    </style>
</head>

<body class="bg-[#F8FAFC] text-slate-800 antialiased h-full overflow-hidden selection:bg-cyan-500 selection:text-white">
    <div class="h-full w-full flex flex-col lg:flex-row overflow-hidden antialiased">
        <!-- Mobile Header Bar -->
        <div
            class="lg:hidden bg-[#071626] text-white px-4 py-2.5 flex items-center justify-between border-b border-white/10 shrink-0 z-30">
            <div class="flex items-center gap-2.5 min-w-0">
                <button id="mobileMenuBtn" type="button"
                    class="p-1.5 -ml-1 rounded-lg text-slate-200 hover:text-white hover:bg-white/10 focus:outline-none cursor-pointer shrink-0"
                    aria-label="Buka Menu Navigasi">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <div
                    class="w-7 h-7 rounded-lg bg-[#081f38] p-1 flex items-center justify-center border border-white/10 shrink-0">
                    <img src="{{ asset('images/ship-icon-transparent.png') }}" alt="Logo"
                        class="w-full h-full object-contain">
                </div>
                <span class="font-extrabold text-white tracking-wider text-xs uppercase truncate">PT ANDALAN</span>
            </div>
        </div>

        @php
            // Identify current role from authenticated user (keeps Crewing Manager sidebar when taking over Plotting Roster)
            $activeAuthUser = auth()->user();
            if ($activeAuthUser && $activeAuthUser->role) {
                $currentRole = $activeAuthUser->role->slug;
            } else {
                $currentRole = 'staff-crewing';
                if (request()->is('crewing-manager*'))
                    $currentRole = 'crewing-manager';
                elseif (request()->is('kru-kapal*'))
                    $currentRole = 'kru-kapal';
                elseif (request()->is('crewing-executive*'))
                    $currentRole = 'crewing-executive';
                elseif (request()->is('super-admin*'))
                    $currentRole = 'super-admin';
                elseif (request()->is('head-support*'))
                    $currentRole = 'head-support';
            }

            // User Info based on active role
            $roleUsers = [
                'staff-crewing' => [
                    'name' => 'Staff Crewing',
                    'role' => 'Staff Crewing',
                    'initials' => 'SC',
                    'bg' => 'bg-[#0B1E36]',
                    'email' => 'staff@staff.andalan.co.id',
                    'nip' => '-',
                    'dept' => 'Divisi Operasional & Penempatan Kru',
                    'status' => 'Aktif',
                    'phone' => '-',
                    'join' => '-'
                ],
                'crewing-manager' => [
                    'name' => 'Crewing Manager',
                    'role' => 'Crewing Manager',
                    'initials' => 'CM',
                    'bg' => 'bg-indigo-900',
                    'email' => 'manager@manager.andalan.co.id',
                    'nip' => '-',
                    'dept' => 'Manajemen Armada & Verifikasi Pelaut',
                    'status' => 'Aktif',
                    'phone' => '-',
                    'join' => '-'
                ],
                'kru-kapal' => [
                    'name' => 'Kru Kapal',
                    'role' => 'Kru Kapal',
                    'initials' => 'KK',
                    'bg' => 'bg-sky-700',
                    'email' => '-',
                    'nip' => '-',
                    'dept' => 'Kru Kapal Armada PT Andalan',
                    'status' => 'Aktif',
                    'phone' => '-',
                    'join' => '-'
                ],
                'crewing-executive' => [
                    'name' => 'Crewing Executive',
                    'role' => 'Crewing Executive',
                    'initials' => 'CE',
                    'bg' => 'bg-slate-900',
                    'email' => 'executive@executive.andalan.co.id',
                    'nip' => '-',
                    'dept' => 'Otorisasi Mutasi & Pemanggilan Kru',
                    'status' => 'Aktif',
                    'phone' => '-',
                    'join' => '-'
                ],
                'super-admin' => [
                    'name' => 'Super Admin',
                    'role' => 'Super Admin',
                    'initials' => 'SA',
                    'bg' => 'bg-emerald-900',
                    'email' => 'superadmin@admin.andalan.co.id',
                    'nip' => 'ADL-SYS-001',
                    'dept' => 'Teknologi Informasi & Administrasi Sistem',
                    'status' => 'Aktif',
                    'phone' => '-',
                    'join' => '-'
                ],
                'head-support' => [
                    'name' => 'Head of Support Service',
                    'role' => 'Head of Support Service',
                    'initials' => 'HS',
                    'bg' => 'bg-teal-900',
                    'email' => 'support@support.andalan.co.id',
                    'nip' => '-',
                    'dept' => 'Layanan Pendukung & Monitoring Kru',
                    'status' => 'Aktif',
                    'phone' => '-',
                    'join' => '-'
                ],
            ];
            $userProfile = $roleUsers[$currentRole] ?? $roleUsers['staff-crewing'];

            if ($activeAuthUser && $activeAuthUser->role && $activeAuthUser->role->slug === $currentRole) {
                $parts = preg_split('/\s+/', trim($activeAuthUser->name));
                $computedInitials = strtoupper(substr($parts[0] ?? 'U', 0, 1) . substr($parts[1] ?? ($parts[0] ?? 'S'), 0, 1));
                $userProfile['name'] = $activeAuthUser->name;
                $userProfile['email'] = $activeAuthUser->email;
                $userProfile['role'] = $activeAuthUser->role->role_name;
                $userProfile['initials'] = $computedInitials;
                $userProfile['status'] = $activeAuthUser->status ?? 'Aktif';
                $userProfile['phone'] = $activeAuthUser->kru?->no_hp ?: '-';
                $userProfile['join'] = $activeAuthUser->created_at ? \App\Support\FormatTanggal::tanggal($activeAuthUser->created_at) : '-';
            }
            $initialNotifItems = [];
            $initialUnreadCount = 0;
            if ($activeAuthUser) {
                $initialNotifItems = \App\Models\Notifikasi::where('user_id', $activeAuthUser->id)
                    ->orderByDesc('created_at')
                    ->orderByDesc('notifikasi_id')
                    ->limit(30)
                    ->get()
                    ->map(fn($n) => $n->toUiArray())
                    ->values()
                    ->all();
                $initialUnreadCount = \App\Models\Notifikasi::where('user_id', $activeAuthUser->id)
                    ->where('is_read', false)
                    ->count();
            }
        @endphp

        <!-- Sidebar Navigation (Resizable: Tarik untuk Melebarkan / Menciutkan, Fleksibel Penuh Viewport) -->
        <aside id="sidebar"
            class="fixed inset-y-0 left-0 z-50 w-64 max-w-[82vw] bg-[#071626] text-slate-300 flex flex-col justify-between -translate-x-full lg:translate-x-0 lg:static lg:z-auto lg:h-full lg:min-h-screen lg:shrink-0 border-r border-white/5 transition-transform lg:transition-[width,margin] duration-200">
            <!-- Draggable border to resize wider / narrower -->
            <div id="sidebarResizer" class="hidden lg:block"
                title="Tarik ke kanan/kiri untuk melebarkan atau menciutkan sidebar (Klik ganda untuk reset)"></div>

            <!-- Sidebar Top Content -->
            <div class="flex flex-col flex-1 min-h-0 overflow-hidden">
                <!-- Sidebar Header / Logo -->
                <div class="p-4 sm:p-5 pb-4 border-b border-white/5 flex items-center justify-between shrink-0">
                    <a href="{{ route($currentRole . '.dashboard') }}"
                        class="flex items-center gap-3 group overflow-hidden">
                        <div
                            class="w-10 h-10 rounded-xl bg-[#081f38] p-2 flex items-center justify-center border border-white/10 shadow-sm group-hover:scale-105 transition-transform duration-200 shrink-0">
                            <img src="{{ asset('images/ship-icon-transparent.png') }}" alt="Logo"
                                class="w-full h-full object-contain filter drop-shadow">
                        </div>
                        <div class="sidebar-text-content overflow-hidden">
                            <span
                                class="font-extrabold text-white tracking-wider text-sm uppercase block leading-tight truncate">PT
                                ANDALAN</span>
                            <span
                                class="text-[11px] font-semibold text-sky-400 block leading-tight mt-0.5 truncate">{{ $userProfile['role'] }}</span>
                        </div>
                    </a>

                    <!-- Mobile Drawer Close Button -->
                    <button id="mobileCloseBtn" type="button"
                        class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/10 transition-colors lg:hidden shrink-0 cursor-pointer"
                        aria-label="Tutup Menu">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>

                    <!-- Sidebar Toggle/Collapse Button inside Sidebar -->
                    <button id="sidebarCollapseBtn"
                        class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/10 transition-colors hidden lg:block shrink-0"
                        title="Buka / Tutup Sidebar">
                        <svg id="collapseIcon" class="w-4 h-4 transition-transform duration-300" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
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
                            <a href="{{ route('staff-crewing.dashboard') }}"
                                class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('staff-crewing.dashboard') || request()->routeIs('dashboard') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}"
                                title="Dashboard">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('staff-crewing.dashboard') || request()->routeIs('dashboard') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="3" width="7" height="7" rx="1.5" />
                                        <rect x="14" y="3" width="7" height="7" rx="1.5" />
                                        <rect x="14" y="14" width="7" height="7" rx="1.5" />
                                        <rect x="3" y="14" width="7" height="7" rx="1.5" />
                                    </svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Dashboard</span>
                                <span
                                    class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Dashboard</span>
                            </a>
                            <a href="{{ route('staff-crewing.kru') }}"
                                class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('staff-crewing.kru') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}"
                                title="Data Kru">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('staff-crewing.kru') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Data Kru</span>
                                <span
                                    class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Data
                                    Kru</span>
                            </a>
                            <a href="{{ route('staff-crewing.kapal') }}"
                                class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('staff-crewing.kapal') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}"
                                title="Data Kapal">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('staff-crewing.kapal') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 13.5l1.5-4.5h15l1.5 4.5M4.5 13.5v3a2 2 0 002 2h11a2 2 0 002-2v-3M9 9V5a1 1 0 011-1h4a1 1 0 011 1v4M3 19c2 0 3-1 4.5-1s2.5 1 4.5 1 3-1 4.5-1 2.5 1 4.5 1" />
                                    </svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Data Kapal</span>
                                <span
                                    class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Data
                                    Kapal</span>
                            </a>
                            <a href="{{ route('staff-crewing.roster') }}"
                                class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('staff-crewing.roster') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}"
                                title="Plotting Roster">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('staff-crewing.roster') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Plotting Roster</span>
                                <span
                                    class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Plotting
                                    Roster</span>
                            </a>

                        @elseif($currentRole === 'crewing-manager')
                            <!-- 2. Crewing Manager Menus -->
                            <a href="{{ route('crewing-manager.dashboard') }}"
                                class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('crewing-manager.dashboard') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}"
                                title="Dashboard">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('crewing-manager.dashboard') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="3" width="7" height="7" rx="1.5" />
                                        <rect x="14" y="3" width="7" height="7" rx="1.5" />
                                        <rect x="14" y="14" width="7" height="7" rx="1.5" />
                                        <rect x="3" y="14" width="7" height="7" rx="1.5" />
                                    </svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Dashboard</span>
                                <span
                                    class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Dashboard</span>
                            </a>
                            <a href="{{ route('staff-crewing.roster') }}"
                                class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('staff-crewing.roster', 'roster.index') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}"
                                title="Plotting Roster">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('staff-crewing.roster', 'roster.index') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Plotting Roster</span>
                                <span
                                    class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Plotting
                                    Roster</span>
                            </a>
                            <a href="{{ route('crewing-manager.review-plotting') }}"
                                class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('crewing-manager.review-plotting') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}"
                                title="Review Plotting">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('crewing-manager.review-plotting') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Review Plotting</span>
                                <span
                                    class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Review
                                    Plotting</span>
                            </a>
                            <a href="{{ route('crewing-manager.riwayat-review') }}"
                                class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('crewing-manager.riwayat-review') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}"
                                title="Riwayat Review">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('crewing-manager.riwayat-review') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Riwayat Review</span>
                                <span
                                    class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Riwayat
                                    Review</span>
                            </a>

                        @elseif($currentRole === 'kru-kapal')
                            <!-- 3. Kru Kapal Menus -->
                            <a href="{{ route('kru-kapal.dashboard') }}"
                                class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('kru-kapal.dashboard') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}"
                                title="Dashboard">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('kru-kapal.dashboard') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="3" width="7" height="7" rx="1.5" />
                                        <rect x="14" y="3" width="7" height="7" rx="1.5" />
                                        <rect x="14" y="14" width="7" height="7" rx="1.5" />
                                        <rect x="3" y="14" width="7" height="7" rx="1.5" />
                                    </svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Dashboard</span>
                                <span
                                    class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Dashboard</span>
                            </a>
                            <a href="{{ route('kru-kapal.jadwal') }}"
                                class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('kru-kapal.jadwal') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}"
                                title="Jadwal & Penugasan">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('kru-kapal.jadwal') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Jadwal & Penugasan</span>
                                <span
                                    class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Jadwal
                                    & Penugasan</span>
                            </a>
                            <a href="{{ route('kru-kapal.dokumen') }}"
                                class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('kru-kapal.dokumen') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}"
                                title="Dokumen">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('kru-kapal.dokumen') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Dokumen</span>
                                <span
                                    class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Dokumen</span>
                            </a>
                            <a href="{{ route('kru-kapal.profil') }}"
                                class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('kru-kapal.profil') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}"
                                title="Profil">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('kru-kapal.profil') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Profil</span>
                                <span
                                    class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Profil</span>
                            </a>

                        @elseif($currentRole === 'crewing-executive')
                            <!-- 4. Crewing Executive Menus -->
                            <!-- Menu 1: Dashboard -->
                            <a href="{{ route('crewing-executive.dashboard') }}"
                                class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('crewing-executive.dashboard') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}"
                                title="Dashboard">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('crewing-executive.dashboard') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="3" width="7" height="7" rx="1.5" />
                                        <rect x="14" y="3" width="7" height="7" rx="1.5" />
                                        <rect x="14" y="14" width="7" height="7" rx="1.5" />
                                        <rect x="3" y="14" width="7" height="7" rx="1.5" />
                                    </svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Dashboard</span>
                                <span
                                    class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Dashboard</span>
                            </a>

                            <!-- Menu 2: Informasi Plotting Kru -->
                            <a href="{{ route('crewing-executive.plotting-kru') }}"
                                class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('crewing-executive.plotting-kru') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}"
                                title="Informasi Plotting Kru">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('crewing-executive.plotting-kru') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                    </svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Informasi Plotting Kru</span>
                                <span
                                    class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Informasi
                                    Plotting Kru</span>
                            </a>

                            <!-- Menu 3: Pembuatan Surat Mutasi -->
                            <a href="{{ route('crewing-executive.surat-mutasi') }}"
                                class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('crewing-executive.surat-mutasi') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}"
                                title="Pembuatan Surat Mutasi">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('crewing-executive.surat-mutasi') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Pembuatan Surat Mutasi</span>
                                <span
                                    class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Pembuatan
                                    Surat Mutasi</span>
                            </a>

                            <!-- Menu 4: Pemanggilan Kru -->
                            <a href="{{ route('crewing-executive.calling-kru') }}"
                                class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('crewing-executive.calling-kru') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}"
                                title="Pemanggilan Kru">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('crewing-executive.calling-kru') ? 'text-emerald-400' : 'text-slate-400 group-hover:text-emerald-400' }}"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Pemanggilan Kru</span>
                                <span
                                    class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Pemanggilan
                                    Kru</span>
                            </a>

                            <!-- Menu 5: Riwayat Mutasi -->
                            <a href="{{ route('crewing-executive.riwayat-mutasi') }}"
                                class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('crewing-executive.riwayat-mutasi') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}"
                                title="Riwayat Mutasi">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('crewing-executive.riwayat-mutasi') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Riwayat Mutasi</span>
                                <span
                                    class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Riwayat
                                    Mutasi</span>
                            </a>

                        @elseif($currentRole === 'super-admin')
                            <!-- 5. Super Admin Menus -->
                            <a href="{{ route('super-admin.dashboard') }}"
                                class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('super-admin.dashboard') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}"
                                title="Dashboard">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('super-admin.dashboard') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="3" width="7" height="7" rx="1.5" />
                                        <rect x="14" y="3" width="7" height="7" rx="1.5" />
                                        <rect x="14" y="14" width="7" height="7" rx="1.5" />
                                        <rect x="3" y="14" width="7" height="7" rx="1.5" />
                                    </svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Dashboard</span>
                                <span
                                    class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Dashboard</span>
                            </a>
                            <a href="{{ route('super-admin.users') }}"
                                class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('super-admin.users') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}"
                                title="Manajemen Pengguna">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('super-admin.users') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Manajemen Pengguna</span>
                                <span
                                    class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Manajemen
                                    Pengguna</span>
                            </a>
                            <a href="{{ route('super-admin.logs') }}"
                                class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('super-admin.logs') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}"
                                title="Log Aktivitas">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('super-admin.logs') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Log Aktivitas</span>
                                <span
                                    class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Log
                                    Aktivitas</span>
                            </a>

                        @elseif($currentRole === 'head-support')
                            <!-- 6. Head of Support Service Menus -->
                            <a href="{{ route('head-support.dashboard') }}"
                                class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('head-support.dashboard') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}"
                                title="Dashboard">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('head-support.dashboard') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="3" width="7" height="7" rx="1.5" />
                                        <rect x="14" y="3" width="7" height="7" rx="1.5" />
                                        <rect x="14" y="14" width="7" height="7" rx="1.5" />
                                        <rect x="3" y="14" width="7" height="7" rx="1.5" />
                                    </svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Dashboard</span>
                                <span
                                    class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Dashboard</span>
                            </a>
                            <a href="{{ route('head-support.medis') }}"
                                class="sidebar-nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl font-medium text-xs transition-all duration-200 relative group {{ request()->routeIs('head-support.medis') ? 'bg-[#0E2744] text-white shadow-sm border border-white/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-white/5' }}"
                                title="Monitoring Kru">
                                <div class="shrink-0 flex items-center justify-center w-5 h-5">
                                    <svg class="w-4 h-4 {{ request()->routeIs('head-support.medis') ? 'text-cyan-400' : 'text-slate-400 group-hover:text-cyan-400' }}"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <span class="sidebar-text-content whitespace-nowrap">Monitoring Kru</span>
                                <span
                                    class="sidebar-tooltip fixed left-20 ml-3 px-3 py-1.5 bg-[#081F38] text-white text-xs font-semibold rounded-lg shadow-xl border border-white/10 whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 hidden">Monitoring
                                    Kru</span>
                            </a>
                        @endif
                    </nav>
                </div>
            </div>

        </aside>

        <!-- Overlay for mobile drawer -->
        <div id="mobileOverlay" class="fixed inset-0 bg-slate-900/60 backdrop-blur-[1px] z-40 hidden lg:hidden"></div>

        <!-- Main Page Container (Scrolls independently, keeps sidebar locked) -->
        <div id="mainContentArea" class="flex-1 flex flex-col h-full overflow-y-auto overflow-x-hidden min-w-0 bg-[#F8FAFC]">
            <!-- Top Header (Compact on Mobile, Profile & Logout di Pojok Kanan Atas) -->
            <header
                class="bg-white border-b border-slate-100 px-4 sm:px-8 py-2.5 sm:py-3.5 flex items-center justify-between gap-2.5 sticky top-0 z-20 shrink-0">
                <div class="min-w-0 flex-1">
                    <h1 class="text-sm sm:text-xl font-bold text-slate-900 tracking-tight leading-tight truncate">
                        @yield('page-title', 'Dashboard')
                    </h1>
                    <p class="hidden sm:block text-[11px] text-slate-500 font-medium mt-0.5 truncate">
                        @yield('page-subtitle', 'Sistem Manajemen Maritim PT Andalan')
                    </p>
                </div>

                <!-- Right Header: Notification + Profile Dropdown + Keluar -->
                <div class="flex items-center gap-2 sm:gap-3 shrink-0" x-data="{ 
                    profileDropdown: false,
                    showProfileModal: false,
                    showPasswordModal: false,
                    passwordForm: { old: '', new: '', confirm: '' },
                    passwordToast: false,
                    notifOpen: false,
                    notifItems: {{ \Illuminate\Support\Js::from($initialNotifItems) }},
                    unreadCount: {{ (int) $initialUnreadCount }},
                    isAuthenticated: {{ $activeAuthUser ? 'true' : 'false' }},
                    csrfToken: document.querySelector('meta[name=csrf-token]')?.content || '',
                    init() {
                        if (this.isAuthenticated) {
                            setInterval(() => this.fetchNotifications(), 15000);
                        }
                    },
                    async fetchNotifications() {
                        if (!this.isAuthenticated) return;
                        try {
                            const res = await fetch('{{ route('notifikasi.index') }}', { headers: { 'Accept': 'application/json' } });
                            if (!res.ok) return;
                            const data = await res.json();
                            if (data.ok) {
                                this.notifItems = data.items || [];
                                this.unreadCount = data.unreadCount || 0;
                            }
                        } catch (e) {}
                    },
                    async openNotification(item) {
                        if (!item.is_read) {
                            item.is_read = true;
                            this.unreadCount = Math.max(0, this.unreadCount - 1);
                            try {
                                await fetch('/notifikasi/' + item.id + '/read', {
                                    method: 'PATCH',
                                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrfToken }
                                });
                            } catch (e) {}
                        }
                        this.notifOpen = false;
                        if (item.tautan) {
                            window.location.href = item.tautan;
                        }
                    },
                    async markAllRead() {
                        if (this.unreadCount === 0) return;
                        this.notifItems = this.notifItems.map(n => ({ ...n, is_read: true }));
                        this.unreadCount = 0;
                        try {
                            await fetch('{{ route('notifikasi.read-all') }}', {
                                method: 'PATCH',
                                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrfToken }
                            });
                        } catch (e) {}
                    },
                    async deleteNotification(id) {
                        const target = this.notifItems.find(n => n.id === id);
                        this.notifItems = this.notifItems.filter(n => n.id !== id);
                        if (target && !target.is_read) {
                            this.unreadCount = Math.max(0, this.unreadCount - 1);
                        }
                        try {
                            await fetch('/notifikasi/' + id, {
                                method: 'DELETE',
                                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrfToken }
                            });
                        } catch (e) {}
                    },
                    notifDotClass(kategori) {
                        if (kategori === 'onboard') return 'bg-emerald-500';
                        if (kategori === 'plotting') return 'bg-sky-500';
                        if (kategori === 'mutasi') return 'bg-indigo-500';
                        if (kategori === 'calling') return 'bg-amber-500';
                        if (kategori === 'dokumen') return 'bg-rose-500';
                        return 'bg-slate-500';
                    },
                    savePassword() {
                        if (!this.passwordForm.old || !this.passwordForm.new || !this.passwordForm.confirm) {
                            alert('Mohon lengkapi seluruh kolom kata sandi.');
                            return;
                        }
                        if (this.passwordForm.new !== this.passwordForm.confirm) {
                            alert('Konfirmasi kata sandi baru tidak cocok.');
                            return;
                        }
                        if (!/^(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{8,}$/.test(this.passwordForm.new)) {
                            alert('Kata sandi baru minimal 8 karakter dan wajib mengandung huruf kapital, angka, serta karakter khusus.');
                            return;
                        }
                        this.showPasswordModal = false;
                        this.passwordForm = { old: '', new: '', confirm: '' };
                        this.passwordToast = true;
                        setTimeout(() => { this.passwordToast = false; }, 3500);
                    }
                }">
                    <!-- Toast Notification for Password Change -->
                    <div x-cloak x-show="passwordToast" x-transition
                        class="fixed top-20 right-6 z-50 bg-[#0B1E36] text-white px-5 py-3.5 rounded-xl shadow-2xl border border-sky-400 flex items-center gap-3"
                        style="display: none;">
                        <div
                            class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <span class="text-xs font-semibold">Kata sandi akun berhasil diperbarui secara aman.</span>
                    </div>

                    <!-- Interactive Notification Bell Dropdown -->
                    <div class="relative" @click.outside="notifOpen = false">
                        <button type="button" @click="notifOpen = !notifOpen; if (notifOpen) fetchNotifications();"
                            class="relative w-9 h-9 rounded-full border border-slate-200 flex items-center justify-center text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors focus:outline-none cursor-pointer"
                            :class="notifOpen ? 'bg-slate-100 text-slate-900 border-slate-300' : ''"
                            aria-label="Notifikasi">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            <span x-cloak x-show="unreadCount > 0" x-text="unreadCount > 9 ? '9+' : unreadCount"
                                class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 bg-rose-500 text-white text-[10px] font-bold rounded-full ring-2 ring-white flex items-center justify-center leading-none"></span>
                        </button>

                        <!-- Dropdown Panel -->
                        <div x-cloak x-show="notifOpen" x-transition.origin.top.right.duration.150ms
                            class="absolute right-0 mt-2.5 w-[calc(100vw-1.5rem)] max-w-80 sm:w-96 sm:max-w-none bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden z-50"
                            style="display: none;">
                            <div class="px-4 py-3 bg-[#0B1E36] text-white flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold tracking-wide">Notifikasi</span>
                                    <span x-show="unreadCount > 0" x-text="unreadCount + ' baru'"
                                        class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-sky-500/20 text-sky-300 border border-sky-400/30"></span>
                                </div>
                                <button type="button" x-show="unreadCount > 0" @click="markAllRead()"
                                    class="text-[11px] font-semibold text-sky-300 hover:text-white transition cursor-pointer">
                                    Tandai semua dibaca
                                </button>
                            </div>

                            <div class="max-h-96 overflow-y-auto divide-y divide-slate-100">
                                <template x-for="item in notifItems" :key="item.id">
                                    <div class="px-4 py-3 transition flex items-start gap-3 group"
                                        :class="item.is_read ? 'bg-white hover:bg-slate-50' : 'bg-sky-50/50 hover:bg-sky-50'">
                                        <span class="w-2.5 h-2.5 rounded-full mt-1.5 shrink-0"
                                            :class="notifDotClass(item.kategori)"></span>
                                        <div class="flex-1 min-w-0 cursor-pointer" @click="openNotification(item)">
                                            <div class="flex items-start justify-between gap-2">
                                                <p class="text-xs font-bold text-slate-900 leading-snug"
                                                    x-text="item.judul"></p>
                                                <span x-show="!item.is_read"
                                                    class="w-2 h-2 rounded-full bg-sky-500 shrink-0 mt-1"></span>
                                            </div>
                                            <p class="text-[11px] text-slate-600 mt-0.5 leading-relaxed"
                                                x-text="item.pesan"></p>
                                            <span class="text-[10px] text-slate-400 font-medium block mt-1"
                                                x-text="item.waktu"></span>
                                        </div>
                                        <button type="button" @click.stop="deleteNotification(item.id)"
                                            class="text-slate-300 hover:text-rose-500 p-1 rounded-md opacity-0 group-hover:opacity-100 transition cursor-pointer shrink-0"
                                            title="Hapus notifikasi">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>
                                </template>

                                <div x-show="notifItems.length === 0" class="py-10 px-6 text-center">
                                    <div
                                        class="w-10 h-10 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2.5">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                        </svg>
                                    </div>
                                    <p class="text-xs font-bold text-slate-700">Belum ada notifikasi</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">Notifikasi penugasan, plotting, dan
                                        pembaruan sistem akan muncul di sini.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Active User Profile Dropdown Component -->
                    <div class="relative pl-2 sm:pl-3 border-l border-slate-200"
                        @click.outside="profileDropdown = false">
                        <!-- Profile Trigger Button -->
                        <button type="button" @click="profileDropdown = !profileDropdown"
                            class="flex items-center gap-2.5 p-1 rounded-xl hover:bg-slate-100/80 transition-colors cursor-pointer text-left focus:outline-none"
                            :class="profileDropdown ? 'bg-slate-100' : ''" aria-haspopup="true"
                            :aria-expanded="profileDropdown">
                            <div
                                class="w-9 h-9 rounded-full {{ $userProfile['bg'] }} text-white flex items-center justify-center font-bold text-xs tracking-wider shadow-sm shrink-0 ring-2 ring-white">
                                {{ $userProfile['initials'] }}
                            </div>
                            <div class="hidden sm:block text-left">
                                <span
                                    class="block text-xs font-bold text-slate-900 leading-tight">{{ $userProfile['name'] }}</span>
                                <span
                                    class="block text-[11px] font-medium text-slate-500 leading-tight">{{ $userProfile['role'] }}</span>
                            </div>
                            <svg class="w-4 h-4 text-slate-400 transition-transform duration-200 ml-0.5"
                                :class="profileDropdown ? 'rotate-180 text-slate-700' : ''" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- Floating Dropdown Menu -->
                        <div x-cloak x-show="profileDropdown" x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                            x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                            class="absolute right-0 mt-2.5 w-[calc(100vw-1.5rem)] max-w-72 sm:w-80 sm:max-w-none bg-white rounded-2xl shadow-2xl border border-slate-100 overflow-hidden z-50 divide-y divide-slate-100 text-slate-700"
                            style="display: none;">
                            <!-- Dropdown Header: User Identity Info -->
                            <div class="p-4 bg-gradient-to-br from-slate-50 via-white to-sky-50/50">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-11 h-11 rounded-xl {{ $userProfile['bg'] }} text-white flex items-center justify-center font-bold text-sm tracking-wider shadow-sm shrink-0 border border-white">
                                        {{ $userProfile['initials'] }}
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <h4 class="text-xs font-bold text-slate-900 truncate">{{ $userProfile['name'] }}
                                        </h4>
                                        <p class="text-[11px] font-medium text-slate-500 truncate mt-0.5">
                                            {{ $userProfile['email'] }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Menu Items -->
                            <div class="p-1.5 space-y-0.5 text-xs">
                                <!-- Option 1: Detail Profil / Biodata -->
                                <button type="button" @click="profileDropdown = false; showProfileModal = true"
                                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-slate-50 transition text-left cursor-pointer group">
                                    <div
                                        class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center shrink-0 group-hover:bg-[#0B1E36] group-hover:text-white transition-colors">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="font-bold text-slate-800 block leading-tight">Profil & Informasi
                                            Akun</span>

                                    </div>
                                </button>

                                <!-- Option 2: Ganti Kata Sandi -->
                                <button type="button" @click="profileDropdown = false; showPasswordModal = true"
                                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-slate-50 transition text-left cursor-pointer group">
                                    <div
                                        class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 group-hover:bg-[#0B1E36] group-hover:text-white transition-colors">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="font-bold text-slate-800 block leading-tight">Keamanan & Kata
                                            Sandi</span>

                                    </div>
                                </button>

                                @if($currentRole === 'kru-kapal')
                                    <!-- Khusus Kru Kapal: Akses Cepat Buku Pelaut & Sertifikat -->
                                    <a href="{{ route('kru-kapal.dokumen') }}"
                                        class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-slate-50 transition text-left cursor-pointer group">
                                        <div
                                            class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 group-hover:bg-[#0B1E36] group-hover:text-white transition-colors">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <span class="font-bold text-slate-800 block leading-tight">Buku Pelaut &
                                                Sertifikat Saya</span>

                                        </div>
                                    </a>
                                @endif
                            </div>

                            <!-- Logout Action inside Profile Dropdown (Pojok Kanan Atas) -->
                            <div class="p-2 text-xs">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" dusk="btn-logout-dropdown"
                                        class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl bg-rose-700 hover:bg-rose-800 text-white transition text-left cursor-pointer shadow-xs">
                                        <div
                                            class="w-8 h-8 rounded-lg bg-rose-900/50 text-white flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                            </svg>
                                        </div>
                                        <span class="font-bold text-white leading-tight">Keluar</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- MODAL 1: INFORMASI PROFIL & BIODATA LENGKAP -->
                    <template x-teleport="body">
                        <div x-cloak x-show="showProfileModal"
                            class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5"
                            style="display: none;">
                            <div @click.away="showProfileModal = false"
                                class="bg-white rounded-2xl max-w-xl w-full shadow-2xl border border-slate-100 overflow-hidden flex flex-col my-auto transition-all">
                                <!-- Modal Header -->
                                <div
                                    class="px-6 sm:px-8 py-5 border-b border-slate-100 flex items-center justify-between shrink-0">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 rounded-xl {{ $userProfile['bg'] }} text-white flex items-center justify-center font-bold text-sm tracking-wider shadow-sm shrink-0">
                                            {{ $userProfile['initials'] }}
                                        </div>
                                        <div>
                                            <h3 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight">
                                                {{ $userProfile['name'] }}</h3>
                                            <p class="text-xs text-slate-500 mt-0.5">{{ $userProfile['role'] }} &bull;
                                                {{ $userProfile['nip'] }}</p>
                                        </div>
                                    </div>
                                    <button @click="showProfileModal = false"
                                        class="text-slate-400 hover:text-slate-700 text-xl font-bold p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer leading-none">&times;</button>
                                </div>

                                <!-- Modal Body -->
                                <div class="p-7 sm:p-8 space-y-4 text-xs sm:text-sm text-slate-700">
                                    <div class="flex justify-between py-2 border-b border-slate-100">
                                        <span class="text-slate-500 font-medium">Nomor Induk Pegawai (NIP):</span>
                                        <strong class="font-bold text-slate-900">{{ $userProfile['nip'] }}</strong>
                                    </div>
                                    <div class="flex justify-between py-2 border-b border-slate-100">
                                        <span class="text-slate-500 font-medium">Departemen / Divisi:</span>
                                        <strong class="font-bold text-slate-900">{{ $userProfile['dept'] }}</strong>
                                    </div>
                                    <div class="flex justify-between py-2 border-b border-slate-100">
                                        <span class="text-slate-500 font-medium">Role Akses Sistem:</span>
                                        <span
                                            class="font-bold px-2.5 py-1 rounded-md text-xs bg-sky-50 text-sky-800 border border-sky-100">{{ $userProfile['role'] }}</span>
                                    </div>
                                    <div class="flex justify-between py-2 border-b border-slate-100">
                                        <span class="text-slate-500 font-medium">Status Kepegawaian:</span>
                                        <span
                                            class="font-bold px-2.5 py-1 rounded-md text-xs bg-emerald-50 text-emerald-800 border border-emerald-100">{{ $userProfile['status'] }}</span>
                                    </div>
                                    <div class="flex justify-between py-2 border-b border-slate-100">
                                        <span class="text-slate-500 font-medium">Email Kedinasan:</span>
                                        <strong class="font-bold text-slate-900">{{ $userProfile['email'] }}</strong>
                                    </div>
                                    <div class="flex justify-between py-2 border-b border-slate-100">
                                        <span class="text-slate-500 font-medium">Nomor WhatsApp / Kontak:</span>
                                        <strong class="font-bold text-slate-900">{{ $userProfile['phone'] }}</strong>
                                    </div>
                                    <div class="flex justify-between py-2 border-b border-slate-100">
                                        <span class="text-slate-500 font-medium">Tanggal Mulai Tugas:</span>
                                        <strong class="font-bold text-slate-900">{{ $userProfile['join'] }}</strong>
                                    </div>
                                </div>

                                <!-- Modal Footer -->
                                <div
                                    class="px-6 sm:px-8 py-4 bg-white border-t border-slate-100 flex justify-end shrink-0">
                                    <button @click="showProfileModal = false"
                                        class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition cursor-pointer">
                                        Tutup
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>

                    <!-- MODAL 2: GANTI KATA SANDI -->
                    <template x-teleport="body">
                        <div x-cloak x-show="showPasswordModal"
                            class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5"
                            style="display: none;">
                            <div @click.away="showPasswordModal = false"
                                class="bg-white rounded-2xl max-w-lg w-full shadow-2xl border border-slate-100 overflow-hidden flex flex-col my-auto transition-all">
                                <!-- Modal Header -->
                                <div
                                    class="px-6 sm:px-8 py-5 border-b border-slate-100 flex items-center justify-between shrink-0">
                                    <div>
                                        <h3 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight">
                                            Perbarui Kata Sandi Akun</h3>
                                        <p class="text-xs text-slate-500 mt-0.5">{{ $userProfile['name'] }}
                                            ({{ $userProfile['role'] }})</p>
                                    </div>
                                    <button @click="showPasswordModal = false"
                                        class="text-slate-400 hover:text-slate-700 text-xl font-bold p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer leading-none">&times;</button>
                                </div>

                                <!-- Modal Form Body -->
                                <form @submit.prevent="savePassword()"
                                    class="p-7 sm:p-8 space-y-4.5 text-xs sm:text-sm text-slate-700">
                                    <div>
                                        <label class="block font-semibold text-slate-700 mb-1.5">Kata Sandi Saat Ini
                                            <span class="text-rose-500">*</span></label>
                                        <input type="password" x-model="passwordForm.old"
                                            placeholder="Masukkan kata sandi lama Anda"
                                            class="w-full text-xs sm:text-sm p-3 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] transition shadow-sm"
                                            required>
                                    </div>

                                    <div>
                                        <label class="block font-semibold text-slate-700 mb-1.5">Kata Sandi Baru <span
                                                class="text-rose-500">*</span></label>
                                        <input type="password" x-model="passwordForm.new"
                                            placeholder="Minimal 8 karakter (kombinasi huruf & angka)"
                                            class="w-full text-xs sm:text-sm p-3 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] transition shadow-sm"
                                            required>
                                    </div>

                                    <div>
                                        <label class="block font-semibold text-slate-700 mb-1.5">Konfirmasi Kata Sandi
                                            Baru <span class="text-rose-500">*</span></label>
                                        <input type="password" x-model="passwordForm.confirm"
                                            placeholder="Ulangi kata sandi baru"
                                            class="w-full text-xs sm:text-sm p-3 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] transition shadow-sm"
                                            required>
                                    </div>

                                    <!-- Security Notice -->
                                    <div
                                        class="p-3.5 bg-sky-50 rounded-xl border border-sky-100 text-xs text-sky-800 flex items-start gap-2.5">
                                        <svg class="w-4 h-4 text-sky-600 shrink-0 mt-0.5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>Perubahan kata sandi akan dicatat pada sistem log keamanan PT
                                            Andalan.</span>
                                    </div>

                                    <!-- Modal Footer -->
                                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2.5">
                                        <button type="button" @click="showPasswordModal = false"
                                            class="px-4 py-2.5 text-xs sm:text-sm font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition cursor-pointer">
                                            Batal
                                        </button>
                                        <button type="submit"
                                            class="inline-flex items-center gap-2 px-5 py-2.5 text-xs sm:text-sm font-bold text-white bg-[#0B1E36] hover:bg-[#162f52] rounded-xl transition shadow-sm cursor-pointer">
                                            Simpan Perubahan
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </template>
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
        (function () {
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
                resizer.addEventListener('mousedown', function (e) {
                    isResizing = true;
                    resizer.classList.add('is-dragging');
                    document.body.classList.add('select-none');
                    document.body.style.cursor = 'col-resize';
                    sidebar.style.transition = 'none'; // instant 60fps response while dragging
                    e.preventDefault();
                });

                document.addEventListener('mousemove', function (e) {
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

                document.addEventListener('mouseup', function () {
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
                resizer.addEventListener('dblclick', function () {
                    updateCollapseState(false);
                    localStorage.setItem('andalan_sidebar_width', '16rem');
                    localStorage.setItem('andalan_sidebar_collapsed', '0');
                });
            }

            // Sidebar Toggle Button inside Sidebar
            if (sidebarCollapseBtn) {
                sidebarCollapseBtn.addEventListener('click', function () {
                    const willCollapse = !sidebar.classList.contains('is-collapsed');
                    updateCollapseState(willCollapse);
                    localStorage.setItem('andalan_sidebar_collapsed', willCollapse ? '1' : '0');
                    if (!willCollapse) {
                        localStorage.setItem('andalan_sidebar_width', sidebar.style.width);
                    }
                });
            }

            // Mobile drawer logic
            const mobileCloseBtn = document.getElementById('mobileCloseBtn');

            function openMobileDrawer() {
                sidebar.classList.remove('is-collapsed');
                sidebar.style.width = '';
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            }

            function closeMobileDrawer() {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            }

            if (mobileBtn && overlay) {
                mobileBtn.addEventListener('click', function () {
                    if (sidebar.classList.contains('-translate-x-full')) {
                        openMobileDrawer();
                    } else {
                        closeMobileDrawer();
                    }
                });
                overlay.addEventListener('click', closeMobileDrawer);
                if (mobileCloseBtn) {
                    mobileCloseBtn.addEventListener('click', closeMobileDrawer);
                }
                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape' && window.innerWidth < 1024 && !sidebar.classList.contains('-translate-x-full')) {
                        closeMobileDrawer();
                    }
                });
            }

            // Handle window resize gracefully
            window.addEventListener('resize', function () {
                if (window.innerWidth >= 1024) {
                    sidebar.classList.remove('-translate-x-full');
                    overlay.classList.add('hidden');
                    if (localStorage.getItem('andalan_sidebar_collapsed') === '1') {
                        updateCollapseState(true);
                    } else if (localStorage.getItem('andalan_sidebar_width')) {
                        sidebar.classList.remove('is-collapsed');
                        sidebar.style.width = localStorage.getItem('andalan_sidebar_width');
                    }
                } else {
                    sidebar.classList.remove('is-collapsed');
                    sidebar.style.width = '';
                    closeMobileDrawer();
                }
            });
        })();

        // Reusable client-side table pagination (1–15 rows per page)
        (function () {
            function buildPageItems(current, total) {
                if (total <= 7) {
                    const items = [];
                    for (let i = 1; i <= total; i++) items.push(i);
                    return items;
                }
                const items = [1];
                if (current > 3) items.push('...');
                const start = Math.max(2, current - 1);
                const end = Math.min(total - 1, current + 1);
                for (let i = start; i <= end; i++) items.push(i);
                if (current < total - 2) items.push('...');
                items.push(total);
                return items;
            }

            function bindTablePagination(tbody) {
                if (!tbody || tbody._tblPgBound) return;
                const table = tbody.closest('table');
                if (!table || !table.parentElement) return;
                tbody._tblPgBound = true;

                const perPage = Math.max(1, parseInt(tbody.getAttribute('data-paginate') || '15', 10) || 15);
                const hideSingle = tbody.hasAttribute('data-paginate-hide-single');
                const parent = table.parentElement;
                const isScrollWrap = parent.classList.contains('overflow-x-auto') || parent.classList.contains('overflow-y-auto');
                const isBoxed = isScrollWrap && parent.classList.contains('border');

                const bar = document.createElement('div');
                bar.className = isBoxed ? 'tbl-pg-bar tbl-pg-bar-boxed' : 'tbl-pg-bar';
                bar.style.display = 'none';

                const info = document.createElement('span');
                info.className = 'tbl-pg-info';

                const controls = document.createElement('div');
                controls.className = 'tbl-pg-controls';

                bar.appendChild(info);
                bar.appendChild(controls);

                if (isScrollWrap) {
                    parent.insertAdjacentElement('afterend', bar);
                } else {
                    table.insertAdjacentElement('afterend', bar);
                }

                let page = 1;
                let lastCount = null;
                let rafId = null;

                function getVisibleDataRows() {
                    const rows = [];
                    const children = tbody.children;
                    for (let i = 0; i < children.length; i++) {
                        const el = children[i];
                        if (el.tagName !== 'TR') continue;
                        if (el.hidden || el.style.display === 'none') continue;
                        if (el.cells.length === 1 && el.cells[0].colSpan > 1) continue;
                        rows.push(el);
                    }
                    return rows;
                }

                function goToPage(nextPage) {
                    page = nextPage;
                    render(false);
                    const rect = table.getBoundingClientRect();
                    if (rect.top < 80) {
                        const anchor = table.closest('.rounded-2xl, .rounded-xl') || table;
                        anchor.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    }
                }

                function render(fromMutation) {
                    rafId = null;
                    const rows = getVisibleDataRows();
                    const total = rows.length;

                    if (fromMutation && lastCount !== null && total !== lastCount) {
                        page = 1;
                    }
                    lastCount = total;

                    const totalPages = Math.max(1, Math.ceil(total / perPage));
                    if (page > totalPages) page = totalPages;
                    if (page < 1) page = 1;

                    const startIdx = (page - 1) * perPage;
                    const endIdx = startIdx + perPage;

                    // Ensure non-data / Alpine-hidden rows never stay stuck with tbl-pg-hidden
                    const allChildren = tbody.children;
                    for (let i = 0; i < allChildren.length; i++) {
                        const el = allChildren[i];
                        if (el.tagName === 'TR' && el.classList.contains('tbl-pg-hidden')) {
                            if (el.hidden || el.style.display === 'none' || (el.cells.length === 1 && el.cells[0].colSpan > 1)) {
                                el.classList.remove('tbl-pg-hidden');
                            }
                        }
                    }

                    for (let i = 0; i < total; i++) {
                        const shouldHide = i < startIdx || i >= endIdx;
                        rows[i].classList.toggle('tbl-pg-hidden', shouldHide);
                    }

                    const showBar = total > 0 && !(hideSingle && totalPages <= 1);
                    bar.style.display = showBar ? 'flex' : 'none';
                    if (isBoxed) {
                        parent.classList.toggle('tbl-pg-attached', showBar);
                    }
                    if (!showBar) return;

                    const from = startIdx + 1;
                    const to = Math.min(endIdx, total);
                    info.textContent = from + '\u2013' + to + ' dari ' + total;

                    controls.innerHTML = '';
                    if (totalPages <= 1) return;

                    const prevBtn = document.createElement('button');
                    prevBtn.type = 'button';
                    prevBtn.className = 'tbl-pg-btn';
                    prevBtn.setAttribute('aria-label', 'Halaman sebelumnya');
                    prevBtn.textContent = '\u2039';
                    prevBtn.disabled = page === 1;
                    prevBtn.addEventListener('click', function () {
                        if (page > 1) goToPage(page - 1);
                    });
                    controls.appendChild(prevBtn);

                    const items = buildPageItems(page, totalPages);
                    for (let i = 0; i < items.length; i++) {
                        const item = items[i];
                        if (item === '...') {
                            const dots = document.createElement('span');
                            dots.className = 'tbl-pg-ellipsis';
                            dots.textContent = '\u2026';
                            controls.appendChild(dots);
                        } else {
                            const btn = document.createElement('button');
                            btn.type = 'button';
                            btn.className = item === page ? 'tbl-pg-btn is-active' : 'tbl-pg-btn';
                            btn.textContent = String(item);
                            btn.setAttribute('aria-label', 'Halaman ' + item);
                            if (item === page) btn.setAttribute('aria-current', 'page');
                            btn.addEventListener('click', (function (targetPage) {
                                return function () {
                                    if (targetPage !== page) goToPage(targetPage);
                                };
                            })(item));
                            controls.appendChild(btn);
                        }
                    }

                    const nextBtn = document.createElement('button');
                    nextBtn.type = 'button';
                    nextBtn.className = 'tbl-pg-btn';
                    nextBtn.setAttribute('aria-label', 'Halaman berikutnya');
                    nextBtn.textContent = '\u203A';
                    nextBtn.disabled = page === totalPages;
                    nextBtn.addEventListener('click', function () {
                        if (page < totalPages) goToPage(page + 1);
                    });
                    controls.appendChild(nextBtn);
                }

                function scheduleRender(fromMutation) {
                    if (rafId !== null) return;
                    rafId = window.requestAnimationFrame(function () {
                        render(fromMutation);
                    });
                }

                const observer = new MutationObserver(function (mutations) {
                    for (let i = 0; i < mutations.length; i++) {
                        const m = mutations[i];
                        if (m.type === 'childList' && m.target === tbody) {
                            scheduleRender(true);
                            return;
                        }
                        if (m.type === 'attributes' && m.target.tagName === 'TR' && m.target.parentElement === tbody) {
                            scheduleRender(true);
                            return;
                        }
                    }
                });
                observer.observe(tbody, {
                    childList: true,
                    subtree: true,
                    attributes: true,
                    attributeFilter: ['style', 'hidden']
                });

                render(false);
            }

            function scanPaginatedTables(root) {
                if (!root || !root.querySelectorAll) return;
                const bodies = root.querySelectorAll('tbody[data-paginate]');
                for (let i = 0; i < bodies.length; i++) {
                    bindTablePagination(bodies[i]);
                }
            }

            function init() {
                scanPaginatedTables(document);
                const bodyObserver = new MutationObserver(function (mutations) {
                    for (let i = 0; i < mutations.length; i++) {
                        const added = mutations[i].addedNodes;
                        for (let j = 0; j < added.length; j++) {
                            const node = added[j];
                            if (node.nodeType === 1) {
                                if (node.matches && node.matches('tbody[data-paginate]')) {
                                    bindTablePagination(node);
                                } else {
                                    scanPaginatedTables(node);
                                }
                            }
                        }
                    }
                });
                if (document.body) {
                    bodyObserver.observe(document.body, { childList: true, subtree: false });
                }
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', init);
            } else {
                init();
            }
            document.addEventListener('alpine:initialized', function () {
                scanPaginatedTables(document);
            });
        })();
    </script>
</body>

</html>