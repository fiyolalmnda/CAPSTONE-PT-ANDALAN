@extends('layouts.dashboard')

@section('title', 'Dashboard Crewing Manager | PT Andalan')
@section('page-title', 'Dashboard Crewing Manager')
@section('page-subtitle', 'Ringkasan kebutuhan, ketersediaan kru, hasil plotting, dan rencana crew change.')

@section('main-content')
    <main class="p-5 sm:p-7 space-y-6 w-full" x-data='{
        toastMessage: "",
        showToast: false,

        notify(msg) {
            this.toastMessage = msg;
            this.showToast = true;
            setTimeout(() => this.showToast = false, 3000);
        },

        plottingList: @json($plottingList, JSON_HEX_APOS),

        crewChangeList: @json($crewChangeList, JSON_HEX_APOS),

        get filteredPlotting() {
            return this.plottingList;
        },

        get filteredCrewChange() {
            return this.crewChangeList;
        }
    }'>

        <!-- Toast Notification -->
        <div x-cloak x-show="showToast" x-transition
            class="fixed top-20 right-6 z-50 bg-[#0B1E36] text-white px-5 py-3 rounded-xl shadow-xl border border-sky-400 flex items-center gap-3 text-xs font-semibold">
            <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            <span x-text="toastMessage"></span>
        </div>

        <!-- Top Filter Bar (Memengaruhi Seluruh Card, Grafik & Tabel) -->
        <form method="GET" action="{{ route('crewing-manager.dashboard') }}" class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span class="text-xs font-bold text-slate-800 flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-[#0B1E36]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    Filter Analitik:
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <!-- Filter Periode -->
                <div class="flex items-center gap-1.5 bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-200 text-xs">
                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                        <line x1="16" y1="2" x2="16" y2="6" />
                        <line x1="8" y1="2" x2="8" y2="6" />
                        <line x1="3" y1="10" x2="21" y2="10" />
                    </svg>
                    <span class="text-slate-500 font-medium">Periode:</span>
                    <select name="periode" onchange="this.form.submit()" class="bg-transparent font-semibold text-slate-800 outline-none cursor-pointer">
                        <option value="semua" @selected($selectedPeriode === 'semua')>Semua Periode</option>
                        @foreach ($periodeOptions as $opt)
                            <option value="{{ $opt['value'] }}" @selected($selectedPeriode === $opt['value'])>{{ $opt['label'] }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Kapal -->
                <div class="flex items-center gap-1.5 bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-200 text-xs">
                    <span class="text-slate-500 font-medium">Kapal:</span>
                    <select name="kapal" onchange="this.form.submit()" class="bg-transparent font-semibold text-slate-800 outline-none cursor-pointer">
                        <option value="semua" @selected($selectedKapal === 'semua')>Semua Kapal</option>
                        @foreach ($kapalNames as $kn)
                            <option value="{{ $kn }}" @selected($selectedKapal === $kn)>{{ $kn }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Posisi -->
                <div class="flex items-center gap-1.5 bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-200 text-xs">
                    <span class="text-slate-500 font-medium">Posisi:</span>
                    <select name="posisi" onchange="this.form.submit()" class="bg-transparent font-semibold text-slate-800 outline-none cursor-pointer">
                        <option value="semua" @selected($selectedPosisi === 'semua')>Semua Posisi</option>
                        @foreach ($posisiNames as $pn)
                            <option value="{{ $pn }}" @selected($selectedPosisi === $pn)>{{ $pn }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Reset Filter -->
                <a href="{{ route('crewing-manager.dashboard') }}"
                    class="px-3 py-1.5 text-xs text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-xl font-semibold transition">
                    Reset
                </a>
            </div>
        </form>

        <!-- 4 KPI Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            <!-- Card 1: Kebutuhan Kru -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md flex flex-col justify-between">
                <div class="flex items-start justify-between">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-100">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <span title="Penambahan kebutuhan kru hari ini" class="inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full border {{ $kebutuhanToday > 0 ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                        +{{ $kebutuhanToday }} hari ini
                    </span>
                </div>
                <div class="mt-3">
                    <span class="text-xs font-semibold text-slate-700 block">Kebutuhan Kru</span>
                    <div class="text-2xl font-black text-slate-900 mt-0.5">
                        {{ $kebutuhanKru }} <span class="text-xs font-normal text-slate-900">kebutuhan</span>
                    </div>
                </div>
            </div>

            <!-- Card 2: Kru Tersedia -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md flex flex-col justify-between">
                <div class="flex items-start justify-between">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 border border-emerald-100">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span title="Penambahan kru tersedia hari ini" class="inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full border {{ $kruTersediaToday > 0 ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                        +{{ $kruTersediaToday }} hari ini
                    </span>
                </div>
                <div class="mt-3">
                    <span class="text-xs font-semibold text-slate-700 block">Kru Tersedia</span>
                    <div class="text-2xl font-black text-slate-900 mt-0.5">
                        {{ $kruTersedia }} <span class="text-xs font-normal text-slate-900">orang</span>
                    </div>
                </div>
            </div>

            <!-- Card 3: Pengganti Belum Ditentukan -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md flex flex-col justify-between">
                <div class="flex items-start justify-between">
                    <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0 border border-purple-100">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <span title="Penambahan rencana belum ditentukan hari ini" class="inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full border {{ $belumDitentukanToday > 0 ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                        +{{ $belumDitentukanToday }} hari ini
                    </span>
                </div>
                <div class="mt-3">
                    <span class="text-xs font-semibold text-slate-700 block">Pengganti Belum Ditentukan</span>
                    <div class="text-2xl font-black text-slate-900 mt-0.5">
                        {{ $belumDitentukan }} <span class="text-xs font-normal text-slate-900">rencana</span>
                    </div>
                </div>
            </div>

            <!-- Card 4: Crew Change Mendatang -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md flex flex-col justify-between">
                <div class="flex items-start justify-between">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 border border-amber-100">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                            <line x1="16" y1="2" x2="16" y2="6" />
                            <line x1="8" y1="2" x2="8" y2="6" />
                            <line x1="3" y1="10" x2="21" y2="10" />
                        </svg>
                    </div>
                    <span title="Penambahan jadwal crew change hari ini" class="inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full border {{ $crewChangeToday > 0 ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                        +{{ $crewChangeToday }} hari ini
                    </span>
                </div>
                <div class="mt-3">
                    <span class="text-xs font-semibold text-slate-700 block">Crew Change Mendatang</span>
                    <div class="text-2xl font-black text-slate-900 mt-0.5">
                        {{ $crewChangeMendatang }} <span class="text-xs font-normal text-slate-900">jadwal</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Middle Row: Kebutuhan Kru Berdasarkan Posisi & Matrix Ketersediaan per Kapal -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

            <!-- Left (5 cols): Kebutuhan Kru Berdasarkan Posisi (Bar Chart) -->
            <div class="lg:col-span-5 bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md flex flex-col">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 shrink-0">
                    <h3 class="text-xs font-bold text-slate-900 flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        Kebutuhan Kru Berdasarkan Posisi
                    </h3>
                    <span class="text-[10px] text-slate-400 font-semibold">Total: {{ $kebutuhanKru }} Kebutuhan</span>
                </div>

                <div class="flex-1 flex flex-col justify-center py-4">
                    @if ($posisiChartItems->isEmpty())
                        <div class="h-60 flex items-center justify-center text-xs text-slate-400 font-medium">
                            Belum ada data kebutuhan posisi pada pengajuan plotting.
                        </div>
                    @else
                        <div class="flex items-end justify-between gap-3 h-60 px-3 border-b border-slate-200">
                            @foreach ($posisiChartItems as $item)
                                @php $barPx = max(24, (int) round(($item['count'] / $maxPosisiNeed) * 196)); @endphp
                                <div class="flex-1 flex flex-col items-center justify-end">
                                    <span class="text-[11px] font-bold text-slate-800 mb-1.5 leading-none">{{ $item['count'] }}</span>
                                    <div class="w-8 sm:w-10 bg-blue-600 hover:bg-blue-700 rounded-t-lg transition-all shadow-xs" style="height: {{ $barPx }}px;"></div>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex items-center justify-between text-center pt-2.5 px-3 text-[10px] font-semibold text-slate-700">
                            @foreach ($posisiChartItems as $item)
                                <div class="flex-1 truncate px-1" title="{{ $item['label'] }}">{{ $item['label'] }}</div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400 shrink-0">
                    <span>Top 5 posisi dengan kebutuhan aktif</span>
                    <a href="{{ route('crewing-manager.review-plotting') }}" class="font-semibold text-sky-700 hover:underline">Review Plotting &rarr;</a>
                </div>
            </div>

            <!-- Right (7 cols): Ketersediaan dan Kebutuhan Kru per Kapal -->
            <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/90 shadow-md overflow-hidden flex flex-col">
                <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2 shrink-0">
                    <h3 class="text-xs font-bold text-slate-900 flex items-center gap-2">
                        <svg class="w-4 h-4 text-cyan-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.5l1.5-4.5h15l1.5 4.5M4.5 13.5v3a2 2 0 002 2h11a2 2 0 002-2v-3M9 9V5a1 1 0 011-1h4a1 1 0 011 1v4" />
                        </svg>
                        Ketersediaan dan Kebutuhan Kru per Kapal
                    </h3>
                    <div class="flex items-center gap-3 text-[11px] font-semibold text-slate-600">
                        <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-xs bg-blue-500"></span> Onboard</span>
                        <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-xs bg-purple-400"></span> Kebutuhan</span>
                        <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-xs bg-emerald-500"></span> Selisih</span>
                    </div>
                </div>

                <div class="p-4 sm:p-5 flex-1">
                    <div class="overflow-x-auto max-h-[290px] overflow-y-auto rounded-xl border border-slate-200 shadow-xs">
                        <table class="w-full text-[11px] text-center border-collapse">
                            <thead class="sticky top-0 z-10">
                                <tr class="bg-[#0B1E36] text-white font-bold uppercase text-[9px] tracking-wider border-b border-slate-800">
                                    <th rowspan="2" class="py-2.5 px-3 text-left border-r border-slate-800">KAPAL</th>
                                    <th colspan="{{ $matrixPosisiList->count() }}" class="py-2 px-2 border-r border-slate-800">POSISI (ONBOARD / KEBUTUHAN)</th>
                                    <th colspan="3" class="py-2 px-2">TOTAL</th>
                                </tr>
                                <tr class="bg-[#0B1E36] text-slate-200 font-semibold text-[9px] border-b border-slate-900">
                                    @foreach ($matrixPosisiList as $pos)
                                        <th class="py-2 px-2 {{ $loop->last ? 'border-r border-slate-800' : '' }}">{{ $pos->nama_posisi }}</th>
                                    @endforeach
                                    <th class="py-2 px-2">Onboard</th>
                                    <th class="py-2 px-2">Kebutuhan</th>
                                    <th class="py-2 px-2">Selisih</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium text-slate-700" data-paginate="15">
                                @forelse ($kapalMatrix as $row)
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <td class="py-2.5 px-3 text-left font-bold text-slate-900 whitespace-nowrap border-r border-slate-100">{{ $row['kapal'] }}</td>
                                        @foreach ($row['cells'] as $cell)
                                            <td class="py-2.5 px-2 {{ $loop->last ? 'border-r border-slate-100' : '' }}">{{ $cell['onboard'] }} / {{ $cell['need'] }}</td>
                                        @endforeach
                                        <td class="py-2.5 px-2 font-bold text-blue-700 bg-blue-50/40">{{ $row['totalTersedia'] }}</td>
                                        <td class="py-2.5 px-2 font-bold text-purple-700 bg-purple-50/40">{{ $row['totalKebutuhan'] }}</td>
                                        <td class="py-2.5 px-2 font-bold {{ $row['selisih'] >= 0 ? 'text-emerald-700 bg-emerald-50/40' : 'text-rose-700 bg-rose-50/40' }}">
                                            {{ $row['selisih'] > 0 ? '+' . $row['selisih'] : $row['selisih'] }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ $matrixPosisiList->count() + 4 }}" class="py-6 text-center text-slate-400 font-medium">
                                            Belum ada data kapal terdaftar di database.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Monitoring Kru Onboard per Kapal (Manifest Lintas Role) -->
        <x-onboard-manifest-panel :manifest="$onboardManifest" :selected-kapal="$selectedKapal" />

        <!-- Bottom Row: 2 Tables -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- Table 1: Pengajuan Plotting dari Staff Crewing -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-md overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
                        <h3 class="text-xs font-bold text-slate-900 flex items-center gap-2">
                            <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Pengajuan Plotting dari Staff Crewing
                        </h3>
                        <a href="{{ route('crewing-manager.review-plotting') }}"
                            class="px-2.5 py-1 text-[11px] font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-lg transition shadow-sm shrink-0">
                            Lihat Semua
                        </a>
                    </div>

                    <div class="p-4 sm:p-5">
                        <div class="overflow-x-auto rounded-xl border border-slate-200 overflow-hidden shadow-xs">
                            <table class="w-full text-[11px] text-left border-collapse">
                                <thead>
                                    <tr class="bg-[#0B1E36] border-b border-slate-900 text-white font-bold uppercase text-[9px] tracking-wider">
                                        <th class="py-2.5 px-3 w-8">NO</th>
                                        <th class="py-2.5 px-3">NAMA KRU (PENGGANTI)</th>
                                        <th class="py-2.5 px-3">POSISI</th>
                                        <th class="py-2.5 px-3">KAPAL TUJUAN</th>
                                        <th class="py-2.5 px-3">TANGGAL RENCANA ONBOARD</th>
                                        <th class="py-2.5 px-3 text-right">STATUS</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 font-medium text-slate-700" data-paginate="15">
                                    <template x-for="item in filteredPlotting" :key="item.no">
                                        <tr class="hover:bg-slate-50/80 transition">
                                            <td class="py-2.5 px-3 text-slate-400" x-text="item.no"></td>
                                            <td class="py-2.5 px-3 font-bold text-slate-900 whitespace-nowrap" x-text="item.nama"></td>
                                            <td class="py-2.5 px-3 text-slate-600 whitespace-nowrap" x-text="item.posisi"></td>
                                            <td class="py-2.5 px-3 text-slate-700 whitespace-nowrap" x-text="item.kapalLabel"></td>
                                            <td class="py-2.5 px-3 text-slate-600 whitespace-nowrap" x-text="item.tanggal"></td>
                                            <td class="py-2.5 px-3 text-right font-semibold text-slate-700 whitespace-nowrap" x-text="item.status"></td>
                                        </tr>
                                    </template>
                                    <tr x-show="filteredPlotting.length === 0">
                                        <td colspan="6" class="py-6 text-center text-slate-400 font-medium">Tidak ada data pengajuan plotting</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table 2: Jadwal Crew Change Mendatang -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-md overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
                        <h3 class="text-xs font-bold text-slate-900 flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                                <line x1="16" y1="2" x2="16" y2="6" />
                                <line x1="8" y1="2" x2="8" y2="6" />
                                <line x1="3" y1="10" x2="21" y2="10" />
                            </svg>
                            Jadwal Crew Change Mendatang
                        </h3>
                        <a href="{{ route('crewing-manager.review-plotting') }}"
                            class="px-2.5 py-1 text-[11px] font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-lg transition shadow-sm shrink-0">
                            Lihat Semua
                        </a>
                    </div>

                    <div class="p-4 sm:p-5">
                        <div class="overflow-x-auto rounded-xl border border-slate-200 overflow-hidden shadow-xs">
                            <table class="w-full text-[11px] text-left border-collapse">
                                <thead>
                                    <tr class="bg-[#0B1E36] border-b border-slate-900 text-white font-bold uppercase text-[9px] tracking-wider">
                                        <th class="py-2.5 px-3 w-8">NO</th>
                                        <th class="py-2.5 px-3">TANGGAL RENCANA</th>
                                        <th class="py-2.5 px-3">KAPAL</th>
                                        <th class="py-2.5 px-3">POSISI</th>
                                        <th class="py-2.5 px-3">KRU KELUAR</th>
                                        <th class="py-2.5 px-3">KRU PENGGANTI</th>
                                        <th class="py-2.5 px-3 text-right">STATUS</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 font-medium text-slate-700" data-paginate="15">
                                    <template x-for="item in filteredCrewChange" :key="item.no">
                                        <tr class="hover:bg-slate-50/80 transition">
                                            <td class="py-2.5 px-3 text-slate-400" x-text="item.no"></td>
                                            <td class="py-2.5 px-3 font-semibold text-slate-800 whitespace-nowrap" x-text="item.tanggal"></td>
                                            <td class="py-2.5 px-3 text-slate-900 whitespace-nowrap" x-text="item.kapalLabel"></td>
                                            <td class="py-2.5 px-3 text-slate-600 whitespace-nowrap" x-text="item.posisi"></td>
                                            <td class="py-2.5 px-3 text-slate-700 whitespace-nowrap" x-text="item.kruKeluar"></td>
                                            <td class="py-2.5 px-3 font-bold text-slate-900 whitespace-nowrap" x-text="item.kruPengganti"></td>
                                            <td class="py-2.5 px-3 text-right font-semibold text-slate-700 whitespace-nowrap" x-text="item.status"></td>
                                        </tr>
                                    </template>
                                    <tr x-show="filteredCrewChange.length === 0">
                                        <td colspan="7" class="py-6 text-center text-slate-400 font-medium">Tidak ada jadwal crew change</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>
@endsection
