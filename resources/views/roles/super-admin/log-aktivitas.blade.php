@extends('layouts.dashboard')

@section('title', 'Log Aktivitas - Super Admin | PT Andalan')
@section('page-title', 'Log Aktivitas')
@section('page-subtitle', 'Rekam aktivitas seluruh peran pengguna beserta waktu dan rincian tindakan di dalam sistem.')

@section('main-content')
    <main class="p-5 sm:p-7 space-y-6 w-full" x-data='{
            logs: @json($initialLogs, JSON_HEX_APOS),
            search: "",
            filterRole: "semua",
            filterDateGroup: "semua",

            get todayCount() {
                return this.logs.filter(l => l.dateGroup === "Hari Ini").length;
            },

            get filteredLogs() {
                return this.logs.filter(l => {
                    const q = this.search.trim().toLowerCase();
                    const matchSearch = !q ||
                        l.userName.toLowerCase().includes(q) ||
                        l.role.toLowerCase().includes(q) ||
                        l.activity.toLowerCase().includes(q) ||
                        l.timestamp.toLowerCase().includes(q);
                    const matchRole = this.filterRole === "semua" || l.role === this.filterRole;
                    const matchDate = this.filterDateGroup === "semua" || l.dateGroup === this.filterDateGroup;
                    return matchSearch && matchRole && matchDate;
                });
            },

            resetFilters() {
                this.search = "";
                this.filterRole = "semua";
                this.filterDateGroup = "semua";
            }
        }'>

        <!-- 3 KPI Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">TOTAL AKTIVITAS</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1" x-text="logs.length"></div>
                <div class="text-[11px] font-semibold text-slate-500 mt-1">Catatan aktivitas seluruh peran</div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-600">AKTIVITAS HARI INI</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1" x-text="todayCount"></div>
                <div class="text-[11px] font-semibold text-slate-500 mt-1">Tercatat pada tanggal berjalan</div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-600">PERAN TERPANTAU</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $roleCount }}</div>
                <div class="text-[11px] font-semibold text-slate-500 mt-1">Semua peran operasional sistem</div>
            </div>
        </div>

        <!-- Activity Log Table Container -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-md overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Riwayat Aktivitas Seluruh Peran</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Menampilkan waktu kejadian, nama pengguna, peran, dan aktivitas
                        yang dilakukan langsung dari database.</p>
                </div>
            </div>

            <!-- Search & Filter Bar -->
            <div class="px-5 py-3.5 bg-slate-50/70 border-b border-slate-100 flex flex-wrap items-center gap-3">
                <div class="relative flex-1 min-w-[220px]">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" x-model="search" placeholder="Cari pengguna, peran, atau aktivitas..."
                        class="w-full pl-9 pr-3.5 py-2 bg-white border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0B1E36]/20 focus:border-[#0B1E36]">
                </div>

                <select x-model="filterRole"
                    class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 outline-none cursor-pointer">
                    <option value="semua">Semua Peran</option>
                    <option value="Staff Crewing">Staff Crewing</option>
                    <option value="Crewing Manager">Crewing Manager</option>
                    <option value="Crewing Executive">Crewing Executive</option>
                    <option value="Head of Support Service">Head of Support Service</option>
                    <option value="Kru Kapal">Kru Kapal</option>
                    <option value="Super Admin">Super Admin</option>
                </select>

                <select x-model="filterDateGroup"
                    class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 outline-none cursor-pointer">
                    <option value="semua">Semua Waktu</option>
                    <option value="Hari Ini">Hari Ini</option>
                    <option value="Kemarin">Kemarin</option>
                    <option value="Sebelumnya">Sebelumnya</option>
                </select>

                <button type="button" @click="resetFilters()"
                    class="px-3 py-2 text-xs text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-xl font-semibold transition cursor-pointer">
                    Reset
                </button>
            </div>

            <!-- Curved Table Container -->
            <div class="p-4 sm:p-6 bg-slate-50/40">
                <div class="overflow-hidden border border-slate-200 rounded-2xl shadow-xs bg-white">
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs text-left border-collapse">
                            <thead>
                                <tr
                                    class="bg-[#0B1E36] border-b border-slate-900 text-white font-bold uppercase text-[10px] tracking-wider">
                                    <th class="py-3 px-4 w-10 text-center">No</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Tanggal &amp; Waktu</th>
                                    <th class="py-3 px-4">Pengguna</th>
                                    <th class="py-3 px-4">Peran (Role)</th>
                                    <th class="py-3 px-4">Aktivitas</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium text-slate-700" data-paginate="15">
                                <template x-for="(log, idx) in filteredLogs" :key="log.id">
                                    <tr class="hover:bg-slate-50/80 transition-colors">
                                        <td class="py-3.5 px-4 text-center text-slate-400 font-bold" x-text="idx + 1"></td>
                                        <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap font-semibold"
                                            x-text="log.timestamp"></td>
                                        <td class="py-3.5 px-4">
                                            <div class="font-bold text-slate-900" x-text="log.userName"></div>
                                            <div class="text-[11px] text-slate-500" x-text="log.email"></div>
                                        </td>
                                        <td class="py-3.5 px-4 font-semibold text-slate-700 whitespace-nowrap"
                                            x-text="log.role"></td>
                                        <td class="py-3.5 px-4 text-slate-700" x-text="log.activity"></td>
                                    </tr>
                                </template>
                                <tr x-show="filteredLogs.length === 0">
                                    <td colspan="5" class="py-8 text-center text-xs text-slate-500">
                                        Tidak ada catatan aktivitas yang sesuai dengan filter.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection