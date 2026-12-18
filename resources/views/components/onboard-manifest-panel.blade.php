@props([
    'manifest',
    'selectedKapal' => 'semua',
    'title' => 'Monitoring Kru Onboard per Kapal',
    'id' => null,
])

@php
    $panelId = $id ?: 'onboard-manifest-' . uniqid();
    $payload = [
        'manifest' => $manifest,
        'selectedKapal' => $selectedKapal ?: 'semua',
    ];
@endphp

@once
    <script>
        window.onboardManifestPanel = function (dataId) {
            const el = document.getElementById(dataId);
            const parsed = el ? JSON.parse(el.textContent || '{}') : {};
            const manifest = parsed.manifest || { vessels: [], rows: [], summary: {}, isHistorical: false, periodLabel: null };
            const initialKapal = parsed.selectedKapal && parsed.selectedKapal !== 'semua' ? parsed.selectedKapal : 'semua';

            return {
                vessels: manifest.vessels || [],
                rows: manifest.rows || [],
                isHistorical: Boolean(manifest.isHistorical),
                periodLabel: manifest.periodLabel || null,
                kapalFilter: initialKapal,
                statusFilter: 'semua',
                searchQuery: '',
                selectVessel(nama) {
                    this.kapalFilter = this.kapalFilter === nama ? 'semua' : nama;
                },
                get activeVessel() {
                    if (this.kapalFilter === 'semua') {
                        return this.vessels.length === 1 ? this.vessels[0] : null;
                    }
                    return this.vessels.find(v => v.nama === this.kapalFilter) || null;
                },
                get filteredRows() {
                    const q = this.searchQuery.trim().toLowerCase();
                    return this.rows.filter(r => {
                        const matchKapal = this.kapalFilter === 'semua' || r.kapal === this.kapalFilter;
                        const matchStatus = this.statusFilter === 'semua' || r.statusKey === this.statusFilter;
                        const matchQuery = !q ||
                            r.nama.toLowerCase().includes(q) ||
                            r.posisi.toLowerCase().includes(q) ||
                            r.kapal.toLowerCase().includes(q) ||
                            r.nahkoda.toLowerCase().includes(q) ||
                            r.noBukuPelaut.toLowerCase().includes(q) ||
                            r.tglOnboard.toLowerCase().includes(q) ||
                            r.tglOffboard.toLowerCase().includes(q);
                        return matchKapal && matchStatus && matchQuery;
                    });
                },
                get countOverstay() {
                    return this.filteredRows.filter(r => r.statusKey === 'overstay').length;
                },
                get countSoon() {
                    return this.filteredRows.filter(r => r.statusKey === 'soon').length;
                },
                statusBadgeClass(key) {
                    if (key === 'overstay') return 'bg-rose-50 text-rose-700 border-rose-200';
                    if (key === 'soon') return 'bg-amber-50 text-amber-700 border-amber-200';
                    if (key === 'done') return 'bg-slate-100 text-slate-600 border-slate-200';
                    return 'bg-emerald-50 text-emerald-700 border-emerald-200';
                },
                statusDotClass(key) {
                    if (key === 'overstay') return 'bg-rose-500';
                    if (key === 'soon') return 'bg-amber-500';
                    if (key === 'done') return 'bg-slate-400';
                    return 'bg-emerald-500';
                },
            };
        };
    </script>
@endonce

<script type="application/json" id="{{ $panelId }}">@json($payload)</script>

<div x-data="onboardManifestPanel('{{ $panelId }}')" class="bg-white rounded-2xl border border-slate-200/90 shadow-md overflow-hidden">
    <!-- Header -->
    <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <div class="flex items-start gap-2.5">
            <div class="w-8 h-8 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0 border border-sky-100">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.5l1.5-4.5h15l1.5 4.5M4.5 13.5v3a2 2 0 002 2h11a2 2 0 002-2v-3M9 9V5a1 1 0 011-1h4a1 1 0 011 1v4" />
                </svg>
            </div>
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <h3 class="text-sm font-bold text-slate-900">{{ $title }}</h3>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200" x-text="filteredRows.length + ' Kru'"></span>
                    <template x-if="countSoon > 0">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200" x-text="countSoon + ' Mendekati Offboard'"></span>
                    </template>
                    <template x-if="countOverstay > 0">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200" x-text="countOverstay + ' Overstay'"></span>
                    </template>
                </div>
                <p class="text-[11px] text-slate-500 mt-0.5">
                    <span x-show="!isHistorical">Daftar pelaut aktif onboard beserta Nahkoda, tanggal onboard, dan rencana offboard (kontrak standar 3 bulan).</span>
                    <span x-show="isHistorical" x-text="'Daftar pelaut yang onboard pada periode ' + (periodLabel || '') + ' beserta Nahkoda dan jadwal kontrak.'"></span>
                </p>
            </div>
        </div>

        <!-- Inline Quick Filters -->
        <div class="flex flex-wrap items-center gap-2">
            <div class="relative min-w-[190px]">
                <input type="text" x-model="searchQuery" placeholder="Cari kru, posisi, kapal, nahkoda..."
                    class="w-full text-[11px] pl-8 pr-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#0B1E36] text-slate-800 font-medium">
                <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>

            <select x-model="kapalFilter" aria-label="Filter kapal manifest"
                class="text-[11px] font-semibold bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-1.5 text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#0B1E36] cursor-pointer">
                <option value="semua">Semua Kapal</option>
                <template x-for="v in vessels" :key="v.id">
                    <option :value="v.nama" x-text="v.nama + ' (' + v.onboardCount + ')'"></option>
                </template>
            </select>

            <select x-model="statusFilter" aria-label="Filter status manifest"
                class="text-[11px] font-semibold bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-1.5 text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#0B1E36] cursor-pointer">
                <option value="semua">Semua Status</option>
                <option value="active">Onboard Aktif</option>
                <option value="soon">Mendekati Offboard</option>
                <option value="overstay">Overstay</option>
            </select>
        </div>
    </div>

    <!-- Vessel Summary Strip (clickable chips + Nahkoda highlight) -->
    <template x-if="vessels.length > 0">
        <div class="px-4 sm:px-5 py-3 bg-slate-50/80 border-b border-slate-100">
            <div class="flex items-stretch gap-2.5 overflow-x-auto pb-1">
                <template x-for="v in vessels" :key="v.id">
                    <button type="button" @click="selectVessel(v.nama)"
                        class="text-left shrink-0 min-w-[200px] max-w-[240px] rounded-xl px-3 py-2 border transition cursor-pointer"
                        :class="kapalFilter === v.nama ? 'bg-[#0B1E36] text-white border-[#0B1E36] shadow-sm' : 'bg-white text-slate-800 border-slate-200 hover:border-sky-300'">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[11px] font-bold truncate" x-text="v.nama"></span>
                            <span class="text-[10px] font-bold px-1.5 py-0.5 rounded-md shrink-0"
                                :class="kapalFilter === v.nama ? 'bg-white/15 text-cyan-200' : 'bg-sky-50 text-sky-700 border border-sky-100'"
                                x-text="v.totalOnboard + '/' + (v.kapasitas || '-')"></span>
                        </div>
                        <div class="text-[10px] mt-1 truncate"
                            :class="kapalFilter === v.nama ? 'text-slate-200' : 'text-slate-600'">
                            <span class="font-semibold">Nahkoda:</span>
                            <span x-text="v.nahkoda"></span>
                        </div>
                        <div class="flex items-center justify-between gap-2 text-[9px] mt-0.5"
                            :class="kapalFilter === v.nama ? 'text-slate-300' : 'text-slate-400'">
                            <span class="truncate" x-text="v.pelabuhan"></span>
                            <span class="shrink-0 font-semibold" x-text="v.status"></span>
                        </div>
                    </button>
                </template>
            </div>
        </div>
    </template>

    <!-- Single Selected Vessel Banner -->
    <template x-if="activeVessel">
        <div class="px-4 sm:px-5 py-2.5 bg-sky-50/70 border-b border-sky-100 flex flex-wrap items-center justify-between gap-2 text-[11px]">
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-slate-700">
                <span><strong class="text-[#0B1E36]" x-text="activeVessel.nama"></strong> (<span x-text="activeVessel.jenis"></span>)</span>
                <span>Nahkoda: <strong class="text-slate-900" x-text="activeVessel.nahkoda"></strong></span>
                <span>Pelabuhan: <strong class="text-slate-900" x-text="activeVessel.pelabuhan"></strong></span>
                <span>Status: <strong class="text-slate-900" x-text="activeVessel.status"></strong></span>
                <span>Terisi: <strong class="text-sky-700" x-text="activeVessel.totalOnboard + ' / ' + (activeVessel.kapasitas || '-') + ' kru'"></strong></span>
            </div>
            <button type="button" x-show="vessels.length > 1" @click="kapalFilter = 'semua'"
                class="text-[10px] font-bold text-sky-700 hover:text-sky-900 underline cursor-pointer">
                Tampilkan Semua Kapal
            </button>
        </div>
    </template>

    <!-- Manifest Table -->
    <div class="p-4 sm:p-5">
        <div class="overflow-x-auto rounded-xl border border-slate-200 overflow-hidden shadow-xs">
            <table class="w-full text-[11px] text-left border-collapse">
                <thead>
                    <tr class="bg-[#0B1E36] border-b border-slate-900 text-white font-bold uppercase text-[9px] tracking-wider">
                        <th class="py-2.5 px-3 text-center w-10">No</th>
                        <th class="py-2.5 px-3">Kapal &amp; Nahkoda</th>
                        <th class="py-2.5 px-3">Nama Kru &amp; Posisi</th>
                        <th class="py-2.5 px-3 text-center whitespace-nowrap">Tanggal Onboard</th>
                        <th class="py-2.5 px-3 text-center whitespace-nowrap">Rencana Offboard</th>
                        <th class="py-2.5 px-3 text-center whitespace-nowrap">Durasi</th>
                        <th class="py-2.5 px-3 text-right whitespace-nowrap">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700" data-paginate="15">
                    <template x-for="(item, idx) in filteredRows" :key="item.no + '-' + item.nama + '-' + item.kapal">
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-2.5 px-3 text-center text-slate-400 font-semibold" x-text="idx + 1"></td>
                            <td class="py-2.5 px-3">
                                <div class="font-bold text-slate-900 whitespace-nowrap" x-text="item.kapal"></div>
                                <div class="text-[10px] text-slate-500 whitespace-nowrap">Nahkoda: <span class="font-semibold text-slate-700" x-text="item.nahkoda"></span></div>
                            </td>
                            <td class="py-2.5 px-3">
                                <div class="font-bold text-slate-900 whitespace-nowrap" x-text="item.nama"></div>
                                <div class="text-[10px] text-slate-500 whitespace-nowrap" x-text="item.posisi + (item.noBukuPelaut !== '-' ? ' • ' + item.noBukuPelaut : '')"></div>
                            </td>
                            <td class="py-2.5 px-3 text-center font-semibold text-slate-700 whitespace-nowrap" x-text="item.tglOnboard"></td>
                            <td class="py-2.5 px-3 text-center whitespace-nowrap">
                                <div class="font-semibold text-slate-800" x-text="item.tglOffboard"></div>
                                <div class="text-[9px] text-slate-400" x-show="item.statusKey !== 'done'" x-text="item.sisaHari"></div>
                            </td>
                            <td class="py-2.5 px-3 text-center text-slate-600 whitespace-nowrap" x-text="item.durasiKontrak"></td>
                            <td class="py-2.5 px-3 text-right whitespace-nowrap">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold border"
                                    :class="statusBadgeClass(item.statusKey)">
                                    <span class="w-1.5 h-1.5 rounded-full" :class="statusDotClass(item.statusKey)"></span>
                                    <span x-text="item.status"></span>
                                </span>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="filteredRows.length === 0">
                        <td colspan="7" class="py-8 text-center text-slate-400 font-medium">
                            Tidak ada data kru onboard yang sesuai dengan filter saat ini.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

