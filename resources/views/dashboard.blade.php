@extends('layouts.crewing')

@section('title', 'Dashboard Penjadwalan - Staff Crewing | PT Andalan')

@section('main-content')
<!-- Top App Bar -->
<header class="bg-white border-b border-slate-100 px-6 sm:px-8 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 sticky top-0 z-20">
    <div class="flex items-center gap-3">
        <div class="w-2.5 h-8 bg-sky-500 rounded-full hidden sm:block"></div>
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
                Dashboard Penjadwalan
            </h1>
            <p class="text-xs text-slate-500 font-medium">
                Ringkasan operasional kru dan antrean penempatan &bull; <span id="currentTimestamp">3 Nov 2026, 11:15 WIB</span>
            </p>
        </div>
    </div>

    <!-- Header Controls: View Filter, Month/Year Filter, Notification, User Profile -->
    <div class="flex items-center gap-3 sm:gap-4 flex-wrap sm:flex-nowrap">
        <!-- View Type Switcher -->
        <div class="relative">
            <select id="dashboardViewSelect" onchange="updateDashboardView(this.value)" class="text-xs font-semibold bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-700 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-[#0B1E36] cursor-pointer">
                <option value="operasional">Dashboard Operasional</option>
                <option value="kepatuhan">Dashboard Kepatuhan Dokumen</option>
                <option value="efisiensi">Dashboard Efisiensi Armada</option>
            </select>
        </div>

        <!-- Month & Year Filter -->
        <div class="flex items-center gap-1.5 bg-slate-50 border border-slate-200 rounded-lg px-2 py-1">
            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <select id="monthFilter" onchange="applyFilters()" class="text-xs font-semibold bg-transparent text-slate-700 focus:outline-none cursor-pointer">
                <option value="11" selected>Nov</option>
                <option value="10">Okt</option>
                <option value="9">Sep</option>
                <option value="8">Agu</option>
            </select>
            <span class="text-slate-300 text-xs">/</span>
            <select id="yearFilter" onchange="applyFilters()" class="text-xs font-semibold bg-transparent text-slate-700 focus:outline-none cursor-pointer">
                <option value="2026" selected>2026</option>
                <option value="2025">2025</option>
            </select>
        </div>

        <!-- Notification Bell -->
        <button class="relative w-9 h-9 rounded-full border border-slate-200 flex items-center justify-center text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors focus:outline-none" aria-label="Notifications">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>
            <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-rose-500 rounded-full ring-2 ring-white"></span>
        </button>

        <!-- User Profile Widget -->
        <div class="flex items-center gap-2.5 pl-2 border-l border-slate-200">
            <div class="w-8 h-8 rounded-full bg-[#0B1E36] text-white flex items-center justify-center font-bold text-xs tracking-wider shadow-xs">
                AS
            </div>
            <div class="hidden sm:block text-left">
                <span class="block text-xs font-bold text-slate-900 leading-tight">Andi Saputra</span>
                <span class="block text-[11px] font-medium text-slate-500 leading-tight">Staff Crewing</span>
            </div>
        </div>
    </div>
</header>

<!-- Main Scrollable Dashboard Content -->
<main class="p-5 sm:p-7 space-y-6 max-w-7xl">
    <!-- Top Action Banner -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-gradient-to-r from-sky-50/50 via-white to-white p-4 rounded-xl border border-sky-100/60 shadow-sm">
        <div class="flex items-center gap-2.5">
            <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-sky-100 text-sky-700">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </span>
            <p class="text-xs text-slate-600 font-medium">
                Mode Tampilan: <strong class="text-slate-900 font-bold" id="activeModeLabel">Hanya Ringkasan & Monitoring (View Only)</strong>. Semua data tersinkronisasi otomatis.
            </p>
        </div>

        <button onclick="openPlottingModal()" class="inline-flex items-center gap-2 px-4 py-2 bg-[#0B1E36] hover:bg-[#162f52] text-white text-xs font-semibold rounded-lg shadow-sm hover:shadow transition-all duration-200 cursor-pointer self-start sm:self-auto">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Buat draf plotting</span>
        </button>
    </div>

    <!-- 4 Top KPI / Metric Cards (Exact Match to Mockup) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        <!-- KPI 1: Total Kru Terdaftar -->
        <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200-shadow">
            <div class="flex items-center gap-3.5 mb-3">
                <div class="w-10 h-10 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center p-2">
                    <!-- Anchor / Ship Icon -->
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m0 0l-4-4m4 4l4-4m-4-12a3 3 0 100-6 3 3 0 000 6zM4 14h16" />
                    </svg>
                </div>
                <span class="text-xs font-semibold text-slate-500">Total kru terdaftar</span>
            </div>
            <div class="flex items-baseline justify-between">
                <span class="text-3xl font-extrabold text-slate-900 tracking-tight" id="kpiTotal">248</span>
            </div>
            <p class="text-[11px] font-medium text-slate-400 mt-2">
                <span class="text-slate-600 font-semibold" id="kpiOnboardMini">198 onboard</span> &bull; <span id="kpiStandbyMini">50 standby</span>
            </p>
        </div>

        <!-- KPI 2: Kru Aktif / Onboard -->
        <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200-shadow">
            <div class="flex items-center gap-3.5 mb-3">
                <div class="w-10 h-10 rounded-lg bg-cyan-50 text-cyan-600 flex items-center justify-center p-2">
                    <!-- Ship Cargo Icon -->
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                    </svg>
                </div>
                <span class="text-xs font-semibold text-slate-500">Kru aktif / onboard</span>
            </div>
            <div class="flex items-baseline justify-between">
                <span class="text-3xl font-extrabold text-slate-900 tracking-tight" id="kpiActive">198</span>
            </div>
            <p class="text-[11px] font-medium text-slate-400 mt-2">
                Tersebar pada 3 kapal
            </p>
        </div>

        <!-- KPI 3: Kru Standby -->
        <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200-shadow">
            <div class="flex items-center gap-3.5 mb-3">
                <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center p-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <span class="text-xs font-semibold text-slate-500">Kru standby</span>
            </div>
            <div class="flex items-baseline justify-between">
                <span class="text-3xl font-extrabold text-slate-900 tracking-tight" id="kpiStandby">50</span>
            </div>
            <p class="text-[11px] font-medium text-slate-400 mt-2">
                <span class="text-emerald-600 font-semibold">34 siap</span> &bull; 16 perlu tindak lanjut
            </p>
        </div>

        <!-- KPI 4: Draf Tertunda -->
        <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200-shadow">
            <div class="flex items-center gap-3.5 mb-3">
                <div class="w-10 h-10 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center p-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <span class="text-xs font-semibold text-slate-500">Draf tertunda</span>
            </div>
            <div class="flex items-baseline justify-between">
                <span class="text-3xl font-extrabold text-slate-900 tracking-tight" id="kpiDrafts">12</span>
            </div>
            <p class="text-[11px] font-medium text-slate-400 mt-2">
                4 draf &bull; 3 revisi &bull; 3 review &bull; 2 Executive
            </p>
        </div>
    </div>

    <!-- Row 2: Visual Charts & Actionable Follow-ups (2 Columns) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Left Visual Card: Penempatan Kru per Kapal & Pie Chart Breakdown -->
        <div class="bg-white rounded-xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <h2 class="text-base font-bold text-slate-900">
                        Penempatan kru per kapal
                    </h2>
                    <!-- Chart View Toggle -->
                    <div class="flex items-center gap-1 bg-slate-100 p-0.5 rounded-lg text-xs font-semibold">
                        <button onclick="toggleChartType('bar')" id="btnBarChart" class="px-2.5 py-1 rounded-md bg-white text-slate-800 shadow-sm transition">Bar</button>
                        <button onclick="toggleChartType('pie')" id="btnPieChart" class="px-2.5 py-1 rounded-md text-slate-500 hover:text-slate-800 transition">Donut</button>
                    </div>
                </div>
                <p class="text-xs text-slate-500 mb-6">
                    Total 198 onboard &bull; kapasitas armada 220
                </p>

                <!-- 1. Horizontal Bars View -->
                <div id="barChartView" class="space-y-5">
                    <!-- Vessel 1: MV Baruna Jaya -->
                    <div>
                        <div class="flex items-center justify-between text-xs mb-1.5">
                            <span class="font-bold text-slate-800">MV Baruna Jaya</span>
                            <span class="font-bold text-slate-900">66 kru <span class="text-slate-400 font-normal">/ 80</span></span>
                        </div>
                        <div class="w-full bg-slate-100 h-6 rounded-lg overflow-hidden flex">
                            <!-- Exact dark navy bar from mockup -->
                            <div class="bg-[#0B1E36] h-full rounded-lg transition-all duration-500 flex items-center justify-end pr-2" style="width: 82.5%">
                                <span class="text-[10px] text-white font-bold">82.5%</span>
                            </div>
                        </div>
                    </div>

                    <!-- Vessel 2: MV Samudra Raya -->
                    <div>
                        <div class="flex items-center justify-between text-xs mb-1.5">
                            <span class="font-bold text-slate-800">MV Samudra Raya</span>
                            <span class="font-bold text-slate-900">62 kru <span class="text-slate-400 font-normal">/ 70</span></span>
                        </div>
                        <div class="w-full bg-slate-100 h-6 rounded-lg overflow-hidden flex">
                            <!-- Soft blue bar from mockup -->
                            <div class="bg-[#D9EAF8] h-full rounded-lg transition-all duration-500 flex items-center justify-end pr-2" style="width: 88.5%">
                                <span class="text-[10px] text-slate-700 font-bold">88.5%</span>
                            </div>
                        </div>
                    </div>

                    <!-- Vessel 3: MV Laut Sejahtera -->
                    <div>
                        <div class="flex items-center justify-between text-xs mb-1.5">
                            <span class="font-bold text-slate-800">MV Laut Sejahtera</span>
                            <span class="font-bold text-slate-900">70 kru <span class="text-slate-400 font-normal">/ 70</span></span>
                        </div>
                        <div class="w-full bg-slate-100 h-6 rounded-lg overflow-hidden flex">
                            <!-- Soft blue bar from mockup -->
                            <div class="bg-[#D9EAF8] h-full rounded-lg transition-all duration-500 flex items-center justify-end pr-2" style="width: 100%">
                                <span class="text-[10px] text-slate-700 font-bold">100% Penuh</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. Donut / Pie Chart View (Interactive Chart.js) -->
                <div id="pieChartView" class="hidden flex flex-col sm:flex-row items-center justify-center gap-6 py-2">
                    <div class="w-44 h-44 relative">
                        <canvas id="crewDonutChart"></canvas>
                    </div>
                    <div class="space-y-2 text-xs">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-[#0B1E36]"></span>
                            <span class="text-slate-600 font-medium">Onboard: <strong class="text-slate-900">198 kru (79.8%)</strong></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-[#38BDF8]"></span>
                            <span class="text-slate-600 font-medium">Standby Siap: <strong class="text-slate-900">34 kru (13.7%)</strong></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-[#CBD5E1]"></span>
                            <span class="text-slate-600 font-medium">Perlu Tindakan: <strong class="text-slate-900">16 kru (6.5%)</strong></span>
                        </div>
                    </div>
                </div>
            </div>

            <p class="text-[11px] text-slate-400 mt-6 pt-3 border-t border-slate-100">
                Skala 0 - 80 kru &bull; Sumber: penugasan resmi armada maritim
            </p>
        </div>

        <!-- Right Visual Card: Perlu Segera Ditindaklanjuti (Exact Match) -->
        <div class="bg-white rounded-xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-bold text-slate-900">
                        Perlu segera ditindaklanjuti
                    </h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-sky-50 text-sky-700 border border-sky-100">
                        23 dokumen
                    </span>
                </div>

                <!-- Light Cyan Alert Box from Mockup -->
                <div class="bg-[#EFF7FC] border border-[#D3E8F6] rounded-xl p-3.5 mb-5 flex items-start gap-3">
                    <svg class="w-5 h-5 text-sky-600 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <h4 class="text-xs font-bold text-slate-900">
                            18 dokumen akan berakhir &le;30 hari
                        </h4>
                        <p class="text-[11px] text-slate-500 mt-0.5">
                            Prioritaskan pemeriksaan sebelum menyusun jadwal baru
                        </p>
                    </div>
                </div>

                <!-- Table of Critical Items -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="text-white font-bold border-b border-slate-900 pb-2 bg-[#0B1E36]">
                                <th class="pb-2.5 font-bold uppercase tracking-wider text-[10px]">Prioritas</th>
                                <th class="pb-2.5 font-bold uppercase tracking-wider text-[10px]">Kru / dokumen</th>
                                <th class="pb-2.5 font-bold uppercase tracking-wider text-[10px] text-right">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <!-- Critical Item 1 -->
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-3 pr-2 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 font-bold text-rose-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        Kritis &bull; kedaluwarsa
                                    </span>
                                </td>
                                <td class="py-3 px-2">
                                    <span class="block font-bold text-slate-900">Dimas Pratama &bull; MCU</span>
                                    <span class="block text-[11px] text-slate-400">1 Nov 2026</span>
                                </td>
                                <td class="py-3 pl-2 text-right whitespace-nowrap">
                                    <button onclick="alert('Permintaan pembaruan MCU dikirim ke Dimas Pratama')" class="text-xs font-bold text-sky-600 hover:text-sky-700 hover:underline">
                                        Minta pembaruan
                                    </button>
                                </td>
                            </tr>

                            <!-- Critical Item 2 -->
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-3 pr-2 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 font-bold text-amber-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Segera &bull; 12 hari
                                    </span>
                                </td>
                                <td class="py-3 px-2">
                                    <span class="block font-bold text-slate-900">Fajar Nugraha &bull; Buku pelaut</span>
                                    <span class="block text-[11px] text-slate-400">15 Nov 2026</span>
                                </td>
                                <td class="py-3 pl-2 text-right whitespace-nowrap">
                                    <button onclick="alert('Menghubungkan ke kontak Fajar Nugraha...')" class="text-xs font-bold text-sky-600 hover:text-sky-700 hover:underline">
                                        Hubungi kru
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <p class="text-[11px] text-slate-400 pt-3 border-t border-slate-100">
                Pembaruan otomatis tiap 1 jam dari sistem sertifikasi maritim
            </p>
        </div>
    </div>

    <!-- Row 3: Antrean Draf Plotting (Exact Match to Mockup) -->
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
        <!-- Section Header -->
        <div class="p-6 pb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-slate-900 tracking-tight">
                    Antrean draf plotting
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    12 draf belum resmi &bull; tidak terlihat oleh kru kapal
                </p>
            </div>
            <a href="{{ route('roster.index') }}" class="px-3 py-1.5 text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-lg transition shadow-sm self-start sm:self-auto shrink-0">
                Lihat Semua
            </a>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-y border-slate-900 text-[10px] font-bold uppercase tracking-wider text-white bg-[#0B1E36]">
                        <th class="py-3 px-6">ID DRAF</th>
                        <th class="py-3 px-4">KAPAL / KRU</th>
                        <th class="py-3 px-4">PERIODE ONBOARD</th>
                        <th class="py-3 px-4">STATUS</th>
                        <th class="py-3 px-4">PENANGGUNG JAWAB</th>
                        <th class="py-3 px-6 text-right">TINDAKAN</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <!-- Row 1 (Highlighted Light Cyan Background as in Mockup) -->
                    <tr class="bg-[#F0F8FD] hover:bg-[#E6F3FB] transition">
                        <td class="py-3.5 px-6 font-bold text-slate-900 whitespace-nowrap">
                            DRF-2026-091
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="block font-bold text-slate-900">MV Samudra Raya</span>
                            <span class="block text-slate-500">Rizky Maulana</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">
                            21 Nov 2026
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 font-medium text-slate-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                                Menunggu review Manager
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">
                            Andi Saputra
                        </td>
                        <td class="py-3.5 px-6 text-right whitespace-nowrap font-bold text-sky-600 hover:text-sky-700">
                            <a href="{{ route('roster.index') }}">Lihat draf</a>
                        </td>
                    </tr>

                    <!-- Row 2 -->
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3.5 px-6 font-bold text-slate-900 whitespace-nowrap">
                            DRF-2026-090
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="block font-bold text-slate-900">MV Laut Sejahtera</span>
                            <span class="block text-slate-500">Budi Santoso</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">
                            23 Nov 2026
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 font-medium text-slate-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                Menunggu persetujuan Executive
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">
                            Budi Hartono
                        </td>
                        <td class="py-3.5 px-6 text-right whitespace-nowrap font-bold text-sky-600 hover:text-sky-700">
                            <a href="{{ route('roster.index') }}">Lihat progress</a>
                        </td>
                    </tr>

                    <!-- Row 3 -->
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3.5 px-6 font-bold text-slate-900 whitespace-nowrap">
                            DRF-2026-089
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="block font-bold text-slate-900">MV Baruna Jaya</span>
                            <span class="block text-slate-500">Dimas Pratama</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">
                            15 Nov 2026
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 font-medium text-rose-600">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                Perlu revisi
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">
                            Andi Saputra
                        </td>
                        <td class="py-3.5 px-6 text-right whitespace-nowrap font-bold text-sky-600 hover:text-sky-700">
                            <a href="{{ route('roster.index') }}">Perbaiki draf</a>
                        </td>
                    </tr>

                    <!-- Row 4 -->
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3.5 px-6 font-bold text-slate-900 whitespace-nowrap">
                            DRF-2026-088
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="block font-bold text-slate-900">MV Laut Sejahtera</span>
                            <span class="block text-slate-500">Fajar Nugraha</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">
                            20 Nov 2026
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 font-medium text-slate-500">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                Draf
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">
                            Andi Saputra
                        </td>
                        <td class="py-3.5 px-6 text-right whitespace-nowrap font-bold text-sky-600 hover:text-sky-700">
                            <a href="{{ route('roster.index') }}">Lanjutkan draf</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bottom Footer Status -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between text-xs text-slate-400 gap-2 pt-2">
        <span>PT Andalan &bull; Data operasional per 3 Nov 2026</span>
        <span>Akses sesuai peran &bull; Jejak aktivitas tersimpan</span>
    </div>
</main>

<!-- Modal Buat Draf Plotting -->
<div id="plottingModal" class="fixed inset-0 z-50 hidden bg-slate-900/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5">
    <div class="bg-white rounded-2xl max-w-2xl w-full shadow-2xl overflow-hidden border border-slate-100">
        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <div>
                <h3 class="text-base font-bold text-slate-900">Buat Draf Plotting Baru</h3>
                <p class="text-xs text-slate-500">Rencanakan rotasi atau penugasan kru.</p>
            </div>
            <button onclick="closePlottingModal()" class="text-slate-400 hover:text-slate-600 p-1">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <form onsubmit="handleCreateDraft(event)" class="p-6 space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Kapal</label>
                <select class="w-full px-3 py-2 text-xs border border-slate-200 rounded-xl focus:ring-2 focus:ring-[#0B1E36] focus:outline-none">
                    <option>MV Baruna Jaya</option>
                    <option>MV Samudra Raya</option>
                    <option>MV Laut Sejahtera</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Kru</label>
                <input type="text" placeholder="Masukkan nama pelaut" class="w-full px-3 py-2 text-xs border border-slate-200 rounded-xl focus:ring-2 focus:ring-[#0B1E36] focus:outline-none" required>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Onboard Rencana</label>
                <input type="date" value="2026-11-25" class="w-full px-3 py-2 text-xs border border-slate-200 rounded-xl focus:ring-2 focus:ring-[#0B1E36] focus:outline-none" required>
            </div>
            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closePlottingModal()" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Batal</button>
                <button type="submit" class="px-4 py-2 text-xs font-semibold bg-[#0B1E36] hover:bg-[#162f52] text-white rounded-xl shadow">Simpan Draf</button>
            </div>
        </form>
    </div>
</div>

<script>
// Donut Chart Initialization with Chart.js
let crewChart = null;

function initDonutChart() {
    const ctx = document.getElementById('crewDonutChart');
    if (!ctx) return;
    
    if (crewChart) {
        crewChart.destroy();
    }

    crewChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Onboard', 'Standby Siap', 'Perlu Tindakan'],
            datasets: [{
                data: [198, 34, 16],
                backgroundColor: ['#0B1E36', '#38BDF8', '#CBD5E1'],
                borderWidth: 2,
                borderColor: '#ffffff',
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return ` ${context.label}: ${context.raw} kru`;
                        }
                    }
                }
            },
            cutout: '72%'
        }
    });
}

function toggleChartType(type) {
    const barView = document.getElementById('barChartView');
    const pieView = document.getElementById('pieChartView');
    const btnBar = document.getElementById('btnBarChart');
    const btnPie = document.getElementById('btnPieChart');

    if (type === 'pie') {
        barView.classList.add('hidden');
        pieView.classList.remove('hidden');
        btnPie.className = 'px-2.5 py-1 rounded-md bg-white text-slate-800 shadow-sm transition';
        btnBar.className = 'px-2.5 py-1 rounded-md text-slate-500 hover:text-slate-800 transition';
        initDonutChart();
    } else {
        pieView.classList.add('hidden');
        barView.classList.remove('hidden');
        btnBar.className = 'px-2.5 py-1 rounded-md bg-white text-slate-800 shadow-sm transition';
        btnPie.className = 'px-2.5 py-1 rounded-md text-slate-500 hover:text-slate-800 transition';
    }
}

// Filter Simulation
function applyFilters() {
    const month = document.getElementById('monthFilter').value;
    const year = document.getElementById('yearFilter').value;
    const months = {'11': 'Nov', '10': 'Okt', '9': 'Sep', '8': 'Agu'};

    // Dynamic date label
    document.getElementById('currentTimestamp').innerText = `3 ${months[month]} ${year}, 11:15 WIB`;

    // Dynamic stats depending on month
    if (month === '10') {
        document.getElementById('kpiTotal').innerText = '244';
        document.getElementById('kpiActive').innerText = '192';
        document.getElementById('kpiStandby').innerText = '52';
        document.getElementById('kpiDrafts').innerText = '9';
    } else {
        document.getElementById('kpiTotal').innerText = '248';
        document.getElementById('kpiActive').innerText = '198';
        document.getElementById('kpiStandby').innerText = '50';
        document.getElementById('kpiDrafts').innerText = '12';
    }
}

function updateDashboardView(view) {
    const label = document.getElementById('activeModeLabel');
    if (view === 'operasional') {
        label.innerText = 'Hanya Ringkasan & Monitoring (View Only)';
    } else if (view === 'kepatuhan') {
        label.innerText = 'Monitoring Kepatuhan Dokumen & Sertifikat';
    } else {
        label.innerText = 'Monitoring Utilisasi & Efisiensi Armada';
    }
}

function openPlottingModal() {
    document.getElementById('plottingModal').classList.remove('hidden');
}

function closePlottingModal() {
    document.getElementById('plottingModal').classList.add('hidden');
}

function handleCreateDraft(e) {
    e.preventDefault();
    alert('Draf plotting berhasil disimpan ke dalam antrean draf!');
    closePlottingModal();
}
</script>
@endsection
