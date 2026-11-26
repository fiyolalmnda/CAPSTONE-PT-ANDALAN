@extends('layouts.dashboard')

@section('title', 'Jadwal Penugasan - Kru Kapal | PT Andalan')
@section('page-title', 'Jadwal Penugasan & Rotasi Pelayaran')
@section('page-subtitle', 'Riwayat dinas kapal (Sea Service Record) dan agenda rotasi mendatang.')

@section('main-content')
    <main class="p-5 sm:p-7 space-y-6 w-full" x-data="{
        searchQuery: '',
        filterStatus: 'semua',

        assignments: [
            {
                no: 1,
                kapal: 'MV Baruna Jaya',
                pelabuhan: 'Pelabuhan Kalimantan',
                tglOnboard: '20 Agustus 2026',
                tglOffboard: '19 November 2026 (Estimasi)',
                status: 'Sedang Berjalan'
            },
            {
                no: 2,
                kapal: 'MV Samudra Raya',
                pelabuhan: 'Pelabuhan Tanjung Priok',
                tglOnboard: '10 Januari 2026',
                tglOffboard: '15 Juni 2026',
                status: 'Selesai Kontrak'
            },
            {
                no: 3,
                kapal: 'MV Laut Sejahtera',
                pelabuhan: 'Pelabuhan Banyuwangi',
                tglOnboard: '05 Juli 2025',
                tglOffboard: '20 Desember 2025',
                status: 'Selesai Kontrak'
            }
        ],

        get filteredAssignments() {
            return this.assignments.filter(a => {
                const q = this.searchQuery.toLowerCase();
                const matchSearch = q === '' ||
                    a.kapal.toLowerCase().includes(q) ||
                    a.pelabuhan.toLowerCase().includes(q);
                const matchStatus = this.filterStatus === 'semua' || a.status === this.filterStatus;
                return matchSearch && matchStatus;
            });
        },

        resetFilter() {
            this.searchQuery = '';
            this.filterStatus = 'semua';
        }
    }">

        <!-- Standalone Card -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-md overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">Riwayat Penugasan Kapal Anda</h3>
                <p class="text-xs text-slate-500 mt-0.5">Daftar kapal tempat Anda bertugas beserta jadwal onboard dan offboard.</p>
            </div>

            <!-- Toolbar Pencarian & Filter -->
            <div class="p-4 sm:p-5 bg-slate-50/70 border-b border-slate-200/80 flex flex-col lg:flex-row gap-3 items-stretch lg:items-center justify-between">
                <div class="relative flex-1 max-w-md">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" x-model="searchQuery" placeholder="Cari nama kapal atau pelabuhan..."
                        class="w-full pl-10 pr-4 py-2.5 text-xs bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] shadow-sm font-medium text-slate-800 placeholder-slate-400">
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3.5 py-2 shadow-sm">
                        <span class="text-xs font-semibold text-slate-500 whitespace-nowrap">Status:</span>
                        <select x-model="filterStatus" class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer pr-1">
                            <option value="semua">Semua Status</option>
                            <option value="Sedang Berjalan">Sedang Berjalan</option>
                            <option value="Selesai Kontrak">Selesai Kontrak</option>
                        </select>
                    </div>

                    <button @click="resetFilter()"
                        class="px-3.5 py-2 text-xs text-rose-600 hover:text-rose-700 bg-white hover:bg-rose-50 border border-slate-200 hover:border-rose-200 rounded-xl font-bold shadow-sm transition cursor-pointer">
                        Reset
                    </button>
                </div>
            </div>

            <!-- Curved Table Container -->
            <div class="p-4 sm:p-6 bg-slate-50/40">
                <div class="overflow-hidden border border-slate-200 rounded-2xl shadow-xs bg-white">
                    <div class="overflow-x-auto">
                        <table class="w-full text-[11px] text-left border-collapse">
                            <thead>
                                <tr class="bg-[#0B1E36] border-b border-slate-900 text-white font-bold uppercase text-[9px] tracking-wider">
                                    <th class="py-3 px-4 w-10 text-center">NO</th>
                                    <th class="py-3 px-4">NAMA KAPAL</th>
                                    <th class="py-3 px-4">PELABUHAN</th>
                                    <th class="py-3 px-4">TANGGAL ONBOARD</th>
                                    <th class="py-3 px-4">TANGGAL OFFBOARD</th>
                                    <th class="py-3 px-4 text-right">STATUS</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                                <template x-for="(item, idx) in filteredAssignments" :key="item.no">
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <td class="py-3.5 px-4 text-center text-slate-400 font-bold" x-text="idx + 1"></td>
                                        <td class="py-3.5 px-4 font-bold text-slate-900 whitespace-nowrap" x-text="item.kapal"></td>
                                        <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap" x-text="item.pelabuhan"></td>
                                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap" x-text="item.tglOnboard"></td>
                                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap" x-text="item.tglOffboard"></td>
                                        <td class="py-3.5 px-4 text-right font-semibold whitespace-nowrap"
                                            :class="item.status === 'Sedang Berjalan' ? 'text-emerald-700' : 'text-slate-600'"
                                            x-text="item.status"></td>
                                    </tr>
                                </template>
                                <tr x-show="filteredAssignments.length === 0">
                                    <td colspan="6" class="py-8 text-center text-slate-400 font-medium">Tidak ada jadwal penugasan yang sesuai filter.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
