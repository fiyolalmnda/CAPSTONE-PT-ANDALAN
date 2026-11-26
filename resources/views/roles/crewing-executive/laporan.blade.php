@extends('layouts.dashboard')

@section('title', 'Laporan Executive & Kinerja Kru - Crewing Executive | PT Andalan')
@section('page-title', 'Laporan Executive & Kinerja Kru')
@section('page-subtitle', 'Laporan strategis utilisasi armada, rasio biaya operasional kru, kepatuhan audit ISM/MLC, dan performa penugasan.')

@section('main-content')
    <main class="p-5 sm:p-7 space-y-6 w-full" x-data="{
        periode: 'q4-2026',
        armada: 'semua',
        toast: { show: false, message: '' },
        triggerExport(format) {
            this.toast.message = 'Mengunduh Laporan Executive format ' + format + '...';
            this.toast.show = true;
            setTimeout(() => this.toast.show = false, 4000);
        }
    }">

        <!-- Toast Notification (Mengambang rapi di kanan atas, auto-hide) -->
        <div x-cloak x-show="toast.show" x-transition.opacity.duration.300ms
            class="fixed top-20 right-6 z-50 bg-[#0B1E36] text-white px-5 py-3.5 rounded-xl shadow-2xl border border-sky-400 flex items-center gap-3"
            style="display: none;">
            <div class="w-7 h-7 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-bold text-white">Sukses Mengekspor</p>
                <p class="text-[11px] text-slate-300" x-text="toast.message"></p>
            </div>
            <button @click="toast.show = false"
                class="text-slate-400 hover:text-white ml-2 text-sm leading-none">&times;</button>
        </div>

        <!-- Control & Action Row (Di Bawah Header) -->
        <div
            class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Filter Parameter & Ekspor Dokumen Executive</h2>
                <p class="text-xs text-slate-500">Pilih rentang periode audit dan format laporan resmi manajemen.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <!-- Filter Periode -->
                <div
                    class="flex items-center gap-1.5 bg-slate-50 border border-slate-200 rounded-lg px-2.5 py-1.5 shadow-sm">
                    <span class="text-[11px] font-semibold text-slate-500">Periode:</span>
                    <select x-model="periode"
                        class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer">
                        <option value="q4-2026" selected>Kuartal IV (Oktober - Desember 2026)</option>
                        <option value="q3-2026">Kuartal III (Juli - September 2026)</option>
                        <option value="ytd-2026">Tahun Berjalan (YTD 2026)</option>
                        <option value="nov-2026">Bulan Berjalan (November 2026)</option>
                    </select>
                </div>

                <!-- Filter Armada -->
                <div
                    class="flex items-center gap-1.5 bg-slate-50 border border-slate-200 rounded-lg px-2.5 py-1.5 shadow-sm">
                    <span class="text-[11px] font-semibold text-slate-500">Armada:</span>
                    <select x-model="armada"
                        class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer">
                        <option value="semua" selected>Seluruh Armada (3 Kapal)</option>
                        <option value="baruna">MV Baruna Jaya</option>
                        <option value="samudra">MV Samudra Raya</option>
                        <option value="laut">MV Laut Sejahtera</option>
                    </select>
                </div>

                <!-- Export Buttons -->
                <button @click="triggerExport('PDF')"
                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold shadow-sm transition">
                    <svg class="w-3.5 h-3.5 text-rose-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M6 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V7.414A2 2 0 0015.414 6L12 2.586A2 2 0 0010.586 2H6zm5 6a1 1 0 10-2 0v3.586l-1.293-1.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 11.586V8z"
                            clip-rule="evenodd" />
                    </svg>
                    <span>Unduh PDF</span>
                </button>

                <button @click="triggerExport('Excel')"
                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold shadow-sm transition">
                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z"
                            clip-rule="evenodd" />
                    </svg>
                    <span>Unduh Excel</span>
                </button>

                <button onclick="window.print()"
                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-[#0B1E36] hover:bg-[#162f52] text-white text-xs font-bold rounded-lg shadow-sm transition">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Cetak Laporan</span>
                </button>
            </div>
        </div>

        <!-- 4 Executive Strategic KPI Summary Cards (Konsisten dengan Roster) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <span class="text-xs text-slate-700 font-bold uppercase tracking-wider block">Utilisasi SDM Maritim</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5">94.8%</div>
                <span class="text-[11px] text-emerald-600 font-medium block mt-1">+2.3% di atas target Direksi</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <span class="text-xs text-emerald-700 font-bold uppercase tracking-wider block">Kepatuhan Audit ISM/MLC</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-emerald-800 mt-1.5">99.2%</div>
                <span class="text-[11px] text-emerald-600 font-medium block mt-1">Zero Deficiency (Flag State Lolos)</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <span class="text-xs text-slate-700 font-bold uppercase tracking-wider block">Realisasi Biaya Kru</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5">Rp 1.84 M</div>
                <span class="text-[11px] text-slate-500 font-medium block mt-1">Efisiensi 3.4% dari pagu Rp 1.90 M</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <span class="text-xs text-emerald-700 font-bold uppercase tracking-wider block">Retensi Perwira Kapal</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-emerald-800 mt-1.5">92.4%</div>
                <span class="text-[11px] text-emerald-600 font-medium block mt-1">Sangat Baik (Rata-rata industri: 85%)</span>
            </div>
        </div>

        <!-- Charts & Analytics Section -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Chart 1: Quarterly Crew Utilization & Movement (2 cols) -->
            <div class="bg-white p-6 rounded-xl border border-slate-200/80 shadow-sm lg:col-span-2">
                <div
                    class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-slate-100 gap-2 mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Tren Utilisasi & Rotasi Kru Kapal (Tahun 2026)</h3>
                        <p class="text-xs text-slate-500">Pergerakan kru onboard/offboard dan tingkat utilisasi per kuartal
                        </p>
                    </div>
                    <div class="flex items-center gap-3 text-xs font-semibold">
                        <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-[#0B1E36]"></span>
                            Onboard</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-sky-400"></span>
                            Offboard</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-emerald-500"></span>
                            Utilisasi (%)</span>
                    </div>
                </div>

                <div class="h-64 relative">
                    <canvas id="executiveTrendChart"></canvas>
                </div>
            </div>

            <!-- Chart 2: Cost Breakdown Distribution (1 col) -->
            <div class="bg-white p-6 rounded-xl border border-slate-200/80 shadow-sm">
                <div class="pb-3 border-b border-slate-100 mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Distribusi Anggaran Kru</h3>
                    <p class="text-xs text-slate-500">Proporsi alokasi pengeluaran operasional per kuartal</p>
                </div>

                <div class="h-44 relative flex items-center justify-center">
                    <canvas id="executiveCostChart"></canvas>
                </div>

                <div class="mt-4 space-y-2 text-xs">
                    <div class="flex items-center justify-between p-2 rounded-lg bg-slate-50">
                        <span class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-[#0B1E36]"></span>
                            Gaji & Tunjangan Pokok</span>
                        <strong class="text-slate-900">68% &bull; Rp 1.25 M</strong>
                    </div>
                    <div class="flex items-center justify-between p-2 rounded-lg bg-slate-50">
                        <span class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-sky-500"></span>
                            Tunjangan Offshore & Lembur</span>
                        <strong class="text-slate-900">14% &bull; Rp 257 Jt</strong>
                    </div>
                    <div class="flex items-center justify-between p-2 rounded-lg bg-slate-50">
                        <span class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                            Logistik Tiket & Transit Hotel</span>
                        <strong class="text-slate-900">11% &bull; Rp 202 Jt</strong>
                    </div>
                    <div class="flex items-center justify-between p-2 rounded-lg bg-slate-50">
                        <span class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                            MCU, Sertifikasi & Asuransi</span>
                        <strong class="text-slate-900">7% &bull; Rp 128 Jt</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Fleet Crewing Summary Table Card -->
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Rekapitulasi Kinerja & Utilisasi per Kapal Armada</h3>
                    <p class="text-xs text-slate-500">Data operasional manning kapal, realisasi biaya, dan kepatuhan audit
                        ISM Code.</p>
                </div>
                <span
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 text-xs font-bold self-start sm:self-auto">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> 3 Armada Beroperasi Penuh
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border-collapse">
                    <thead>
                        <tr class="bg-[#0B1E36] border-b border-slate-900 text-white font-bold uppercase text-[10px]">
                            <th class="py-3 px-6">ARMADA KAPAL</th>
                            <th class="py-3 px-4">TIPE & IMO</th>
                            <th class="py-3 px-4">SAFE MANNING</th>
                            <th class="py-3 px-4">KRU AKTIF</th>
                            <th class="py-3 px-4">UTILISASI</th>
                            <th class="py-3 px-4">BIAYA BULANAN</th>
                            <th class="py-3 px-4">AUDIT ISM/MLC</th>
                            <th class="py-3 px-6 text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="py-4 px-6 font-bold text-slate-900">
                                MV Baruna Jaya
                                <span class="block text-[11px] text-slate-400 font-normal">Base Pelabuhan Kalimantan</span>
                            </td>
                            <td class="py-4 px-4 text-slate-600">
                                Offshore Supply Vessel
                                <span class="block text-[10px] text-slate-400">IMO 9821345</span>
                            </td>
                            <td class="py-4 px-4 font-bold text-slate-700">80 Kru</td>
                            <td class="py-4 px-4 font-bold text-emerald-700">66 Kru</td>
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-16 bg-slate-200 h-2 rounded-full overflow-hidden">
                                        <div class="bg-[#0B1E36] h-full" style="width: 82.5%"></div>
                                    </div>
                                    <span class="font-bold text-slate-800">82.5%</span>
                                </div>
                            </td>
                            <td class="py-4 px-4 font-bold text-slate-900">Rp 610.000.000</td>
                            <td class="py-4 px-4">
                                <span
                                    class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                    100% Lolos
                                </span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <button @click="triggerExport('PDF Ringkasan MV Baruna Jaya')"
                                    class="px-3 py-1.5 text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-lg transition shadow-sm">
                                    Unduh Rekap
                                </button>
                            </td>
                        </tr>

                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="py-4 px-6 font-bold text-slate-900">
                                MV Samudra Raya
                                <span class="block text-[11px] text-slate-400 font-normal">Route Pelabuhan Banyuwangi -
                                    Pelabuhan Kalimantan</span>
                            </td>
                            <td class="py-4 px-4 text-slate-600">
                                Container Vessel
                                <span class="block text-[10px] text-slate-400">IMO 9874561</span>
                            </td>
                            <td class="py-4 px-4 font-bold text-slate-700">70 Kru</td>
                            <td class="py-4 px-4 font-bold text-emerald-700">62 Kru</td>
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-16 bg-slate-200 h-2 rounded-full overflow-hidden">
                                        <div class="bg-sky-600 h-full" style="width: 88.5%"></div>
                                    </div>
                                    <span class="font-bold text-slate-800">88.5%</span>
                                </div>
                            </td>
                            <td class="py-4 px-4 font-bold text-slate-900">Rp 580.000.000</td>
                            <td class="py-4 px-4">
                                <span
                                    class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                    100% Lolos
                                </span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <button @click="triggerExport('PDF Ringkasan MV Samudra Raya')"
                                    class="px-3 py-1.5 text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-lg transition shadow-sm">
                                    Unduh Rekap
                                </button>
                            </td>
                        </tr>

                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="py-4 px-6 font-bold text-slate-900">
                                MV Laut Sejahtera
                                <span class="block text-[11px] text-slate-400 font-normal">Route Pelabuhan Banyuwangi -
                                    Pelabuhan Tanjung Priok</span>
                            </td>
                            <td class="py-4 px-4 text-slate-600">
                                Bulk Carrier
                                <span class="block text-[10px] text-slate-400">IMO 9845123</span>
                            </td>
                            <td class="py-4 px-4 font-bold text-slate-700">70 Kru</td>
                            <td class="py-4 px-4 font-bold text-emerald-700">70 Kru</td>
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-16 bg-slate-200 h-2 rounded-full overflow-hidden">
                                        <div class="bg-emerald-600 h-full" style="width: 100%"></div>
                                    </div>
                                    <span class="font-bold text-emerald-700">100% Penuh</span>
                                </div>
                            </td>
                            <td class="py-4 px-4 font-bold text-slate-900">Rp 650.000.000</td>
                            <td class="py-4 px-4">
                                <span
                                    class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                    100% Lolos
                                </span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <button @click="triggerExport('PDF Ringkasan MV Laut Sejahtera')"
                                    class="px-3 py-1.5 text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-lg transition shadow-sm">
                                    Unduh Rekap
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Executive Strategic Notes & Directives -->
        <div class="bg-[#0B1E36] text-white p-6 rounded-2xl shadow-xl space-y-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center p-2 border border-white/10">
                    <svg class="w-5 h-5 text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-white tracking-wide">Arahan Strategis Direksi (Executive Directives Q1
                        2027)</h3>
                    <p class="text-xs text-sky-200/80">Pedoman manajerial bagi Crewing Manager dan Staff Operasional</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2 text-xs">
                <div class="bg-white/5 p-4 rounded-xl border border-white/10">
                    <span class="text-[11px] font-bold text-sky-400 uppercase tracking-wider block mb-1">1. Efisiensi Rotasi
                        Port</span>
                    <p class="text-slate-300 leading-relaxed">Prioritaskan pelaksanaan crew change di pelabuhan singgah
                        utama (Pelabuhan Tanjung Priok, Pelabuhan Kalimantan, &amp; Pelabuhan Banyuwangi) untuk menghemat
                        biaya tiket pesawat dan akomodasi transit hingga 12%.</p>
                </div>
                <div class="bg-white/5 p-4 rounded-xl border border-white/10">
                    <span class="text-[11px] font-bold text-sky-400 uppercase tracking-wider block mb-1">2. Regenerasi
                        Perwira Mesin</span>
                    <p class="text-slate-300 leading-relaxed">Pertahankan program beasiswa sertifikasi ATT-II untuk 2nd
                        Engineer berprestasi demi menjaga tingkat retensi perwira kapal di atas 90%.</p>
                </div>
                <div class="bg-white/5 p-4 rounded-xl border border-white/10">
                    <span class="text-[11px] font-bold text-sky-400 uppercase tracking-wider block mb-1">3. Kepatuhan Zero
                        Deficiency</span>
                    <p class="text-slate-300 leading-relaxed">Pertahankan standar audit ISM Code dan pastikan seluruh
                        sertifikat STCW kru diperbarui minimal 45 hari sebelum masa berlaku berakhir.</p>
                </div>
            </div>
        </div>
    </main>

    <!-- Chart.js Script for Executive Analytics -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. Executive Trend Chart
            const trendCtx = document.getElementById('executiveTrendChart');
            if (trendCtx) {
                new Chart(trendCtx.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: ['Q1 2026', 'Q2 2026', 'Q3 2026', 'Q4 2026 (Est.)'],
                        datasets: [
                            {
                                label: 'Onboard (Kru Masuk)',
                                data: [42, 48, 51, 46],
                                backgroundColor: '#0B1E36',
                                borderRadius: 6,
                            },
                            {
                                label: 'Offboard (Kru Turun)',
                                data: [40, 45, 49, 44],
                                backgroundColor: '#38bdf8',
                                borderRadius: 6,
                            },
                            {
                                type: 'line',
                                label: 'Tingkat Utilisasi (%)',
                                data: [89.2, 91.5, 93.8, 94.8],
                                borderColor: '#10b981',
                                backgroundColor: '#10b981',
                                borderWidth: 3,
                                pointRadius: 4,
                                yAxisID: 'y1'
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: '#f1f5f9' },
                                ticks: { font: { size: 10 } }
                            },
                            y1: {
                                position: 'right',
                                min: 80,
                                max: 100,
                                grid: { display: false },
                                ticks: {
                                    font: { size: 10 },
                                    callback: function (val) { return val + '%'; }
                                }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { font: { size: 11, weight: 'bold' } }
                            }
                        }
                    }
                });
            }

            // 2. Cost Distribution Donut Chart
            const costCtx = document.getElementById('executiveCostChart');
            if (costCtx) {
                new Chart(costCtx.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: ['Gaji & Tunjangan Pokok', 'Tunjangan Offshore', 'Tiket & Transit', 'MCU & Sertifikasi'],
                        datasets: [{
                            data: [68, 14, 11, 7],
                            backgroundColor: ['#0B1E36', '#0284c7', '#f59e0b', '#10b981'],
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '68%',
                        plugins: {
                            legend: { display: false }
                        }
                    }
                });
            }
        });
    </script>
@endsection