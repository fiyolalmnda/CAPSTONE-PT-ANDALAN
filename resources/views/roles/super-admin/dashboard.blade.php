@extends('layouts.dashboard')

@section('title', 'Dashboard Super Admin | PT Andalan')
@section('page-title', 'Dashboard Super Admin')
@section('page-subtitle', 'Kelola pengguna dan data master sistem manajemen kru PT Andalan.')

@section('main-content')
    @include('partials.andalan-user-store')

    <main class="p-5 sm:p-7 space-y-6 w-full" x-data="{
        users: [],
        logs: [],
        activeMasterModal: null,

        masterItems: [
            { key: 'kapal', title: 'Data Kapal', count: '4 Kapal', desc: 'MV Baruna Jaya, MV Samudra Raya, MV Laut Sejahtera, MV Nusantara Bahari.' },
            { key: 'kru', title: 'Data Kru', count: '128 Orang', desc: 'Daftar lengkap pelaut aktif, cadangan, dan riwayat penugasan armada.' },
            { key: 'posisi', title: 'Data Posisi', count: '12 Jabatan', desc: 'Nahkoda, Chief Officer, Mualim II, Masinis II, Masinis III, Oiler, Juru Mudi, Koki.' },
            { key: 'dokumen', title: 'Data Dokumen', count: '3 Kategori', desc: 'Sertifikat Keahlian & Keterampilan, Medical Check Up (MCU), dan Buku Pelaut.' },
            { key: 'mutasi', title: 'Data Mutasi', count: '42 Surat', desc: 'Arsip surat mutasi resmi penempatan dan pergantian kru antar kapal.' },
            { key: 'penugasan', title: 'Data Penugasan', count: '18 Jadwal', desc: 'Jadwal onboard, offboard, dan rencana rotasi kru aktif bulan berjalan.' }
        ],

        init() {
            this.users = window.ANDALAN_STORE.getUsers();
            this.logs = window.ANDALAN_STORE.getLogs();
        }
    }">

        <!-- 4 Top KPI Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            <!-- Total Pengguna -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-100">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500">Total Pengguna</p>
                    <p class="text-2xl font-extrabold text-slate-900 leading-tight mt-0.5" x-text="users.length"></p>
                    <p class="text-[11px] text-slate-500 font-medium">akun</p>
                </div>
            </div>

            <!-- Total Kapal -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 border border-emerald-100">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 17l1.5 2.5h15L21 17M4 17l2-7h12l2 7M9 10V5a1 1 0 011-1h4a1 1 0 011 1v5" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500">Total Kapal</p>
                    <p class="text-2xl font-extrabold text-slate-900 leading-tight mt-0.5">4</p>
                    <p class="text-[11px] text-slate-500 font-medium">kapal</p>
                </div>
            </div>

            <!-- Total Kru -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0 border border-purple-100">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500">Total Kru</p>
                    <p class="text-2xl font-extrabold text-slate-900 leading-tight mt-0.5">128</p>
                    <p class="text-[11px] text-slate-500 font-medium">orang</p>
                </div>
            </div>

            <!-- Total Data Master -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 border border-amber-100">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500">Total Data Master</p>
                    <p class="text-2xl font-extrabold text-slate-900 leading-tight mt-0.5">6</p>
                    <p class="text-[11px] text-slate-500 font-medium">kategori</p>
                </div>
            </div>
        </div>

        <!-- Middle Grid: Manajemen Pengguna (View-Only) & Manajemen Data Master -->
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-5">
            <!-- Left: Manajemen Pengguna -->
            <div class="xl:col-span-7 bg-white rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg transition-all duration-200 overflow-hidden flex flex-col">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center border border-blue-100">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <h3 class="text-sm font-bold text-slate-900">Manajemen Pengguna</h3>
                    </div>
                    <a href="{{ route('super-admin.users') }}"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#0B1E36] hover:bg-[#162f52] text-white text-xs font-semibold transition shadow-sm shrink-0">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <!-- Curved Table Container -->
                <div class="p-4 sm:p-5 bg-slate-50/40 flex-1">
                    <div class="overflow-hidden border border-slate-200 rounded-2xl shadow-xs bg-white">
                        <div class="overflow-x-auto">
                            <table class="w-full text-xs text-left border-collapse">
                                <thead>
                                    <tr class="bg-[#0B1E36] border-b border-slate-900 text-white font-bold uppercase text-[10px] tracking-wider">
                                        <th class="py-3 px-4 w-10 text-center">No</th>
                                        <th class="py-3 px-4">Nama Pengguna</th>
                                        <th class="py-3 px-4">Peran (Role)</th>
                                        <th class="py-3 px-4 text-right">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                                    <template x-for="(u, idx) in users.slice(0, 5)" :key="u.id">
                                        <tr class="hover:bg-slate-50/80 transition-colors">
                                            <td class="py-3 px-4 text-center text-slate-400 font-bold" x-text="idx + 1"></td>
                                            <td class="py-3 px-4">
                                                <div class="font-bold text-slate-900" x-text="u.name"></div>
                                                <div class="text-[11px] text-slate-500" x-text="u.email"></div>
                                            </td>
                                            <td class="py-3 px-4 font-semibold text-slate-700 whitespace-nowrap" x-text="u.role"></td>
                                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                                <span class="font-bold"
                                                    :class="u.status === 'Aktif' ? 'text-emerald-600' : 'text-rose-600'"
                                                    x-text="u.status"></span>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Manajemen Data Master -->
            <div class="xl:col-span-5 bg-white rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg transition-all duration-200 overflow-hidden flex flex-col">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center border border-sky-100">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">Manajemen Data Master</h3>
                </div>

                <div class="p-5 grid grid-cols-2 sm:grid-cols-3 gap-3.5 flex-1">
                    <template x-for="item in masterItems" :key="item.key">
                        <button type="button" @click="activeMasterModal = item"
                            class="p-4 rounded-xl bg-slate-50/80 hover:bg-sky-50/70 border border-slate-200/80 hover:border-sky-300 transition-all text-center flex flex-col items-center justify-center gap-2 cursor-pointer group">
                            <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 group-hover:border-sky-200 flex items-center justify-center text-[#0B1E36] group-hover:text-sky-600 shadow-sm">
                                <svg x-show="item.key === 'kapal'" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 17l1.5 2.5h15L21 17M4 17l2-7h12l2 7M9 10V5a1 1 0 011-1h4a1 1 0 011 1v5" />
                                </svg>
                                <svg x-show="item.key === 'kru'" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <svg x-show="item.key === 'posisi'" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <svg x-show="item.key === 'dokumen'" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <svg x-show="item.key === 'mutasi'" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                </svg>
                                <svg x-show="item.key === 'penugasan'" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                            </div>
                            <span class="text-xs font-bold text-slate-800" x-text="item.title"></span>
                            <span class="text-[11px] font-semibold text-slate-500" x-text="item.count"></span>
                        </button>
                    </template>
                </div>
            </div>
        </div>

        <!-- Bottom Section: Log Aktivitas Terbaru (Full Width) -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg transition-all duration-200 overflow-hidden flex flex-col">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-slate-100 text-[#0B1E36] flex items-center justify-center border border-slate-200">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">Log Aktivitas Terbaru</h3>
                </div>
                <a href="{{ route('super-admin.logs') }}"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#0B1E36] hover:bg-[#162f52] text-white text-xs font-semibold transition shadow-sm shrink-0">
                    Lihat Semua &rarr;
                </a>
            </div>

            <!-- Curved Table Container -->
            <div class="p-4 sm:p-5 bg-slate-50/40">
                <div class="overflow-hidden border border-slate-200 rounded-2xl shadow-xs bg-white">
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs text-left border-collapse">
                            <thead>
                                <tr class="bg-[#0B1E36] border-b border-slate-900 text-white font-bold uppercase text-[10px] tracking-wider">
                                    <th class="py-3 px-4 w-10 text-center">No</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Waktu</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Pengguna</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Peran (Role)</th>
                                    <th class="py-3 px-4">Aktivitas</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                                <template x-for="(log, idx) in logs.slice(0, 5)" :key="log.id">
                                    <tr class="hover:bg-slate-50/80 transition-colors">
                                        <td class="py-3 px-4 text-center text-slate-400 font-bold" x-text="idx + 1"></td>
                                        <td class="py-3 px-4 text-slate-600 whitespace-nowrap" x-text="log.timestamp"></td>
                                        <td class="py-3 px-4 whitespace-nowrap">
                                            <div class="font-bold text-slate-900" x-text="log.userName"></div>
                                            <div class="text-[11px] text-slate-500" x-text="log.email"></div>
                                        </td>
                                        <td class="py-3 px-4 font-semibold text-slate-700 whitespace-nowrap" x-text="log.role"></td>
                                        <td class="py-3 px-4 text-slate-700" x-text="log.activity"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Master Data Modal -->
        <div x-cloak x-show="activeMasterModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
            <div @click.away="activeMasterModal = null" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4">
                <div class="flex items-center justify-between">
                    <h4 class="text-base font-bold text-slate-900" x-text="activeMasterModal ? activeMasterModal.title : ''"></h4>
                    <button type="button" @click="activeMasterModal = null" class="text-slate-400 hover:text-slate-700 cursor-pointer">&times;</button>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-1.5">
                    <div class="text-xs font-bold text-[#0B1E36]" x-text="activeMasterModal ? 'Total Tersimpan: ' + activeMasterModal.count : ''"></div>
                    <p class="text-xs text-slate-600 leading-relaxed" x-text="activeMasterModal ? activeMasterModal.desc : ''"></p>
                </div>
                <div class="flex justify-end">
                    <button type="button" @click="activeMasterModal = null"
                        class="px-4 py-2 rounded-xl bg-[#0B1E36] text-white text-xs font-semibold hover:bg-[#162f52] cursor-pointer">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </main>
@endsection
