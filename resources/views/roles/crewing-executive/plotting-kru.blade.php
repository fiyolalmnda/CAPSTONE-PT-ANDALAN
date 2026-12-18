@extends('layouts.dashboard')

@section('title', 'Informasi Plotting Kru - Crewing Executive | PT Andalan')
@section('page-title', 'Informasi Plotting Kru Kapal')
@section('page-subtitle', 'Daftar plotting penugasan dan pergantian kru yang telah disetujui Crewing Manager dan siap dibuatkan Surat Perintah Mutasi (SPM).')

@section('main-content')
    <main class="p-5 sm:p-7 space-y-6 w-full" x-data="{
            searchQuery: '',
            selectedKapal: 'semua',
            selectedStatus: 'semua',
            selectedBulan: 'semua',
            showDetailModal: false,
            selectedPlot: null,
            toastMessage: '',
            showToast: false,

            notify(msg) {
                this.toastMessage = msg;
                this.showToast = true;
                setTimeout(() => this.showToast = false, 4000);
            },

            openDetail(item) {
                this.selectedPlot = item;
                this.showDetailModal = true;
            },

            resetFilter() {
                this.searchQuery = '';
                this.selectedKapal = 'semua';
                this.selectedStatus = 'semua';
                this.selectedBulan = 'semua';
                this.notify('Filter berhasil direset.');
            },

            plottings: {{ \Illuminate\Support\Js::from($initialPlottings) }},

            get filteredPlottings() {
                return this.plottings.filter(p => {
                    const matchSearch = this.searchQuery === '' ||
                        p.id.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                        p.kapal.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                        p.kruExchange.some(k => k.onName.toLowerCase().includes(this.searchQuery.toLowerCase()) || k.offName.toLowerCase().includes(this.searchQuery.toLowerCase()) || k.posisi.toLowerCase().includes(this.searchQuery.toLowerCase()));

                    const matchKapal = this.selectedKapal === 'semua' || p.kapal === this.selectedKapal;
                    const matchBulan = this.selectedBulan === 'semua' || p.bulan === this.selectedBulan;
                    const matchStatus = this.selectedStatus === 'semua' || 
                        (this.selectedStatus === 'siap' && p.statusOtorisasi === 'Siap Terbit SPM') ||
                        (this.selectedStatus === 'terbit' && p.statusOtorisasi === 'Surat Mutasi Terbit');

                    return matchSearch && matchKapal && matchBulan && matchStatus;
                });
            }
        }">

        <!-- Notification Toast -->
        <div x-cloak x-show="showToast" x-transition
            class="fixed top-20 right-6 z-50 bg-[#0B1E36] text-white px-5 py-3 rounded-xl shadow-xl border border-sky-400 flex items-center gap-3 text-xs font-semibold">
            <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            <span x-text="toastMessage"></span>
        </div>

        <!-- KPI Summary Cards (Konsisten dengan Roster) -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5">
            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md">
                <span class="text-xs text-slate-700 font-bold uppercase tracking-wider block">Total Plotting
                    Disetujui</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5" x-text="plottings.length">
                    {{ count($initialPlottings) }}</div>
                <span class="text-[11px] text-slate-500 font-medium block mt-1">Telah mendapatkan approval Manager</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md">
                <span class="text-xs text-amber-700 font-bold uppercase tracking-wider block">Siap Terbit Surat
                    Mutasi</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-amber-900 mt-1.5"
                    x-text="plottings.filter(p => p.statusOtorisasi === 'Siap Terbit SPM').length">
                    {{ collect($initialPlottings)->where('statusOtorisasi', 'Siap Terbit SPM')->count() }}</div>
                <span class="text-[11px] text-amber-600 font-medium block mt-1">Menunggu penerbitan SPM oleh
                    Executive</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md">
                <span class="text-xs text-emerald-700 font-bold uppercase tracking-wider block">Surat Mutasi Terbit</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-emerald-800 mt-1.5"
                    x-text="plottings.filter(p => p.statusOtorisasi === 'Surat Mutasi Terbit').length">
                    {{ collect($initialPlottings)->where('statusOtorisasi', 'Surat Mutasi Terbit')->count() }}</div>
                <span class="text-[11px] text-emerald-600 font-medium block mt-1">SPM resmi telah diterbitkan</span>
            </div>
        </div>

        <!-- Table of Plotting Submissions from Staff Crewing (STANDALONE CARD KONSISTEN) -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-md overflow-hidden">
            <div
                class="p-5 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Daftar Plotting Siap Surat Mutasi</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Hanya menampilkan plotting yang sudah disetujui oleh Crewing
                        Manager untuk diterbitkan Surat Perintah Mutasi (SPM).</p>
                </div>
            </div>

            <!-- Toolbar Pencarian & Filter Terpadu (Konsisten dengan Roster & Data Kru) -->
            <div
                class="p-4 sm:p-5 bg-slate-50/70 border-b border-slate-200/80 flex flex-col lg:flex-row gap-3 items-stretch lg:items-center justify-between">
                <!-- Search Input on Left -->
                <div class="relative flex-1 max-w-md">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" x-model="searchQuery" placeholder="Cari ID plotting, kapal, atau nama kru..."
                        class="w-full pl-10 pr-4 py-2.5 text-xs bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] shadow-sm font-medium text-slate-800 placeholder-slate-400">
                </div>

                <!-- All Filters strictly on the right of search -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <!-- Filter Kapal -->
                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3.5 py-2 shadow-sm">
                        <span class="text-xs font-semibold text-slate-500 whitespace-nowrap">Kapal:</span>
                        <select x-model="selectedKapal"
                            class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer pr-1">
                            <option value="semua">Semua Kapal</option>
                            @foreach ($kapalNames as $kn)
                                <option value="{{ $kn }}">{{ $kn }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filter Status Otorisasi -->
                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3.5 py-2 shadow-sm">
                        <span class="text-xs font-semibold text-slate-500 whitespace-nowrap">Status:</span>
                        <select x-model="selectedStatus"
                            class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer pr-1">
                            <option value="semua">Semua Status</option>
                            <option value="siap">Siap Terbit SPM</option>
                            <option value="terbit">Surat Mutasi Terbit</option>
                        </select>
                    </div>

                    <!-- Filter Bulan -->
                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3.5 py-2 shadow-sm">
                        <span class="text-xs font-semibold text-slate-500 whitespace-nowrap">Bulan:</span>
                        <select x-model="selectedBulan"
                            class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer pr-1">
                            <option value="semua">Semua Periode</option>
                            @foreach ($periodeOptions as $opt)
                                <option value="{{ $opt['value'] }}">{{ $opt['label'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Reset Filter -->
                    <button @click="resetFilter()"
                        class="px-3.5 py-2 text-xs text-rose-600 hover:text-rose-700 bg-white hover:bg-rose-50 border border-slate-200 hover:border-rose-200 rounded-xl font-bold shadow-sm transition cursor-pointer"
                        title="Reset semua filter pencarian">
                        Reset
                    </button>
                </div>
            </div>

            <!-- Standalone Table Container (Curved rounded-2xl dengan subtle backdrop frame) -->
            <div class="p-4 sm:p-6 bg-slate-50/40">
                <div class="overflow-hidden border border-slate-200 rounded-2xl shadow-xs bg-white">
                    <div class="overflow-x-auto">
                        <table class="w-full text-[11px] text-left border-collapse">
                            <thead>
                                <!-- Darkened Table Header -->
                                <tr
                                    class="bg-[#0B1E36] border-b border-slate-900 text-white font-bold uppercase text-[9px] tracking-wider">
                                    <th class="py-3 px-5">ID &amp; TANGGAL USULAN</th>
                                    <th class="py-3 px-4">KAPAL &amp; PELABUHAN</th>
                                    <th class="py-3 px-4">PERGANTIAN KRU (TURUN &rarr; NAIK)</th>
                                    <th class="py-3 px-4">REVIEW MANAGER</th>
                                    <th class="py-3 px-4">STATUS EXECUTIVE</th>
                                    <th class="py-3 px-5 text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium text-slate-700" data-paginate="15">
                                <template x-for="plot in filteredPlottings" :key="plot.id">
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <!-- ID & Tanggal -->
                                        <td class="py-3.5 px-5">
                                            <div class="font-bold text-[#0B1E36]" x-text="plot.id"></div>
                                            <div class="text-[11px] text-slate-400 mt-0.5"
                                                x-text="'Estimasi: ' + plot.tanggalEst"></div>
                                            <div class="text-[10px] text-slate-400" x-text="plot.diajukanOleh"></div>
                                        </td>

                                        <!-- Kapal & Pelabuhan -->
                                        <td class="py-3.5 px-4">
                                            <div class="font-bold text-slate-900" x-text="plot.kapal"></div>
                                            <div class="text-[11px] text-slate-500 mt-0.5" x-text="plot.pelabuhan"></div>
                                        </td>

                                        <!-- Daftar Pergantian Kru -->
                                        <td class="py-3.5 px-4 min-w-[300px]">
                                            <div class="space-y-1.5 py-0.5">
                                                <template x-for="(kru, idx) in plot.kruExchange" :key="idx">
                                                    <div class="flex flex-wrap items-center gap-1.5 text-[11px]">
                                                        <span class="text-slate-600 font-medium"
                                                            x-text="kru.offName + ' (' + kru.posisi + ')'"></span>
                                                        <span class="text-slate-400 font-bold">&rarr;</span>
                                                        <span class="font-bold text-slate-900"
                                                            x-text="kru.onName + ' (' + kru.posisi + ')'"></span>
                                                    </div>
                                                </template>
                                            </div>
                                        </td>

                                        <!-- Review Manager -->
                                        <td class="py-3.5 px-4">
                                            <span class="font-semibold text-slate-700"
                                                x-text="plot.statusReviewManager"></span>
                                        </td>

                                        <!-- Status Executive -->
                                        <td class="py-3.5 px-4">
                                            <span class="font-semibold text-slate-800" x-text="plot.statusOtorisasi"></span>
                                            <div class="text-[10px] text-slate-500 font-medium mt-0.5"
                                                x-text="'Urgensi: ' + plot.urgensi"></div>
                                        </td>

                                        <!-- Tindakan -->
                                        <td class="py-3.5 px-5 text-center whitespace-nowrap">
                                            <div class="flex items-center justify-center gap-2">
                                                <button @click="openDetail(plot)"
                                                    class="px-2.5 py-1 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-100 font-semibold text-[11px] transition"
                                                    title="Lihat Detail Plotting">
                                                    Detail
                                                </button>

                                                <a x-show="plot.statusOtorisasi === 'Siap Terbit SPM'"
                                                    :href="'{{ route('crewing-executive.surat-mutasi') }}?ref=' + plot.id"
                                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#0B1E36] hover:bg-[#081728] text-white font-semibold text-[11px] shadow-sm transition"
                                                    title="Buat Surat Mutasi Resmi">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                    </svg>
                                                    <span>Buat Mutasi</span>
                                                </a>

                                                <a x-show="plot.statusOtorisasi === 'Surat Mutasi Terbit'"
                                                    href="{{ route('crewing-executive.riwayat-mutasi') }}"
                                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-700 font-semibold text-[11px] transition"
                                                    title="Lihat Arsip Surat Mutasi">
                                                    <span>Lihat Arsip SPM</span>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Detail Plotting Kru -->
        <template x-teleport="body">
            <div x-cloak x-show="showDetailModal"
                class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5 w-screen h-screen min-h-screen"
                style="display: none;">
                <div class="bg-white w-full max-w-3xl rounded-2xl shadow-2xl border border-slate-200 overflow-hidden my-auto"
                    @click.outside="showDetailModal = false">
                    <!-- Modal Header -->
                    <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between shrink-0">
                        <div>
                            <div class="flex items-center gap-2">
                                <h4 class="text-base font-bold text-slate-900"
                                    x-text="'Detail Usulan Plotting: ' + (selectedPlot ? selectedPlot.id : '')"></h4>
                                <span
                                    class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200"
                                    x-text="selectedPlot ? selectedPlot.kapal : ''"></span>
                            </div>
                            <p class="text-xs text-slate-500 mt-1">Verifikasi dokumen dan kesiapan pergantian kru sebelum
                                otorisasi surat perintah mutasi.</p>
                        </div>
                        <button @click="showDetailModal = false"
                            class="text-slate-400 hover:text-slate-700 text-xl font-bold p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer leading-none">&times;</button>
                    </div>

                    <!-- Modal Body -->
                    <div class="p-6 space-y-5 text-xs text-slate-700 max-h-[75vh] overflow-y-auto" x-if="selectedPlot">
                        <!-- Info Summary Grid -->
                        <div
                            class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-3.5 bg-slate-50 rounded-xl border border-slate-200">
                            <div>
                                <span class="text-slate-400 block text-[10px]">Kapal & Lokasi Handover:</span>
                                <strong class="text-slate-900" x-text="selectedPlot.kapal"></strong>
                                <div class="text-[11px] text-slate-500" x-text="selectedPlot.pelabuhan"></div>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Jadwal Estimasi:</span>
                                <strong class="text-slate-900" x-text="selectedPlot.tanggalEst"></strong>
                                <div class="text-[11px] text-amber-600 font-semibold"
                                    x-text="'Urgensi: ' + selectedPlot.urgensi"></div>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Pengusul & Verifikator:</span>
                                <strong class="text-slate-900" x-text="selectedPlot.diajukanOleh"></strong>
                                <div class="text-[11px] text-emerald-600 font-semibold"
                                    x-text="selectedPlot.statusReviewManager"></div>
                            </div>
                        </div>

                        <!-- Crew Exchange Details -->
                        <div>
                            <h5 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-2">Rincian Pertukaran
                                Kru (Offboard &amp; Onboard)</h5>
                            <div class="space-y-3">
                                <template x-for="(kru, idx) in selectedPlot.kruExchange" :key="idx">
                                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 space-y-2.5">
                                        <div class="text-xs font-bold text-[#0B1E36]" x-text="'No. ' + (idx + 1)"></div>
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <!-- Onboard Crew -->
                                            <div class="p-3 rounded-lg bg-white border border-slate-200">
                                                <div class="text-[10px] font-bold text-slate-500 uppercase tracking-wide">
                                                    Kru Naik (Onboard)</div>
                                                <div class="text-xs font-bold text-slate-900 mt-1" x-text="kru.onName">
                                                </div>
                                                <div class="text-[11px] text-slate-700 font-medium mt-0.5"
                                                    x-text="'Posisi: ' + kru.posisi"></div>
                                                <div class="text-[11px] text-slate-600 mt-0.5"
                                                    x-text="'Dokumen: ' + kru.onDocStatus + ' (' + kru.onMcu + ')'"></div>
                                            </div>
                                            <!-- Offboard Crew -->
                                            <div class="p-3 rounded-lg bg-white border border-slate-200">
                                                <div class="text-[10px] font-bold text-slate-500 uppercase tracking-wide">
                                                    Kru Turun (Offboard)</div>
                                                <div class="text-xs font-bold text-slate-900 mt-1" x-text="kru.offName">
                                                </div>
                                                <div class="text-[11px] text-slate-700 font-medium mt-0.5"
                                                    x-text="'Posisi: ' + kru.posisi"></div>
                                                <div class="text-[11px] text-slate-600 mt-0.5"
                                                    x-text="'Alasan: ' + kru.offStatus"></div>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- Notes History -->
                        <div class="space-y-2">
                            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                                <div class="font-bold text-slate-800 text-[11px]">Catatan Staff Crewing:</div>
                                <p class="text-[11px] text-slate-600 mt-0.5" x-text="selectedPlot.catatanStaff"></p>
                            </div>
                            <div class="p-3 bg-blue-50/60 rounded-xl border border-blue-200">
                                <div class="font-bold text-blue-900 text-[11px]">Catatan Crewing Manager:</div>
                                <p class="text-[11px] text-blue-800 mt-0.5" x-text="selectedPlot.catatanManager"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="px-6 py-4 bg-white border-t border-slate-100 flex items-center justify-between shrink-0">
                        <button @click="showDetailModal = false"
                            class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition cursor-pointer">
                            Tutup
                        </button>
                        <div class="flex items-center gap-2">
                            <a :href="'{{ route('crewing-executive.surat-mutasi') }}?ref=' + (selectedPlot ? selectedPlot.id : '')"
                                class="px-5 py-2 text-xs font-bold rounded-xl bg-[#0B1E36] hover:bg-[#162f52] text-white shadow-sm transition flex items-center gap-2 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <span>Lanjut Terbitkan Surat Mutasi</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </main>
@endsection