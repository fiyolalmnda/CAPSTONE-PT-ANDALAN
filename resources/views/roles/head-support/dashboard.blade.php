@extends('layouts.dashboard')

@section('title', 'Dashboard Head of Support Service | PT Andalan')
@section('page-title', 'Dashboard Head of Support Service')
@section('page-subtitle', 'Ringkasan kinerja operasional tim Crewing dalam pemenuhan kebutuhan dan pengelolaan kru.')

@section('main-content')
    @php
        $spTotal = $statusPenempatan['total'];
        $spTepat = $statusPenempatan['tepatWaktu'];
        $spBatal = $statusPenempatan['dibatalkan'];
        $spOver = $statusPenempatan['overstay'];
    @endphp
    <main class="p-5 sm:p-7 space-y-6 w-full" x-data="{
        toastMessage: '',
        showToast: false,

        notify(msg) {
            this.toastMessage = msg;
            this.showToast = true;
            setTimeout(() => this.showToast = false, 3000);
        },

        overstayList: {{ \Illuminate\Support\Js::from($overstayList) }},

        get filteredOverstay() {
            return this.overstayList;
        }
    }">

        <!-- Toast Notification -->
        <div x-cloak x-show="showToast" x-transition
            class="fixed top-20 right-6 z-50 bg-[#0B1E36] text-white px-5 py-3 rounded-xl shadow-xl border border-sky-400 flex items-center gap-3 text-xs font-semibold">
            <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            <span x-text="toastMessage"></span>
        </div>

        <!-- Top Filter Bar (Memengaruhi Seluruh Card, Grafik & Tabel) -->
        <form method="GET" action="{{ route('head-support.dashboard') }}" class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span class="text-xs font-bold text-slate-800 flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-[#0B1E36]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    Filter Analitik:
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <div class="flex items-center gap-1.5 bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-200 text-xs">
                    <span class="text-slate-500 font-medium">Kapal:</span>
                    <select name="kapal" onchange="this.form.submit()" class="bg-transparent font-semibold text-slate-800 outline-none cursor-pointer">
                        <option value="semua" @selected($selectedKapal === 'semua')>Semua Kapal</option>
                        @foreach ($kapalNames as $kn)
                            <option value="{{ $kn }}" @selected($selectedKapal === $kn)>{{ $kn }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-1.5 bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-200 text-xs">
                    <span class="text-slate-500 font-medium">Posisi:</span>
                    <select name="posisi" onchange="this.form.submit()" class="bg-transparent font-semibold text-slate-800 outline-none cursor-pointer">
                        <option value="semua" @selected($selectedPosisi === 'semua')>Semua Posisi</option>
                        @foreach ($posisiNames as $pn)
                            <option value="{{ $pn }}" @selected($selectedPosisi === $pn)>{{ $pn }}</option>
                        @endforeach
                    </select>
                </div>

                <a href="{{ route('head-support.dashboard') }}"
                    class="px-3 py-1.5 text-xs text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-xl font-semibold transition">
                    Reset
                </a>
            </div>
        </form>

        <!-- 5 KPI Summary Cards (100% Live DB) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md flex flex-col justify-between">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-100">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <div class="mt-3">
                    <span class="text-xs font-semibold text-slate-700 block">Total Kru Aktif</span>
                    <div class="text-2xl font-black text-slate-900 mt-0.5">{{ $totalKruAktif }} <span class="text-xs font-normal text-slate-700">orang</span></div>
                    <span class="text-[10px] text-slate-400 block mt-0.5">Sedang onboard di kapal</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md flex flex-col justify-between">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 border border-emerald-100">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="mt-3">
                    <span class="text-xs font-semibold text-slate-700 block">Tingkat Pemenuhan Kebutuhan</span>
                    <div class="text-2xl font-black text-slate-900 mt-0.5">{{ $tingkatPemenuhan }}%</div>
                    <span class="text-[10px] text-slate-400 block mt-0.5">Berdasarkan plotting database</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md flex flex-col justify-between">
                <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0 border border-purple-100">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="mt-3">
                    <span class="text-xs font-semibold text-slate-700 block">Ketepatan Waktu Penempatan</span>
                    <div class="text-2xl font-black text-slate-900 mt-0.5">{{ $ketepatanWaktu }}%</div>
                    <span class="text-[10px] text-slate-400 block mt-0.5">Onboard &amp; selesai tepat waktu</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md flex flex-col justify-between">
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 border border-amber-100">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                        <line x1="16" y1="2" x2="16" y2="6" />
                        <line x1="8" y1="2" x2="8" y2="6" />
                        <line x1="3" y1="10" x2="21" y2="10" />
                    </svg>
                </div>
                <div class="mt-3">
                    <span class="text-xs font-semibold text-slate-700 block">Rata-rata Waktu Pemanggilan</span>
                    <div class="text-2xl font-black text-slate-900 mt-0.5">{{ $rataWaktuPemanggilan }} <span class="text-xs font-normal text-slate-700">hari</span></div>
                    <span class="text-[10px] text-slate-400 block mt-0.5">Respon pemanggilan kru</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-md flex flex-col justify-between">
                <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0 border border-rose-100">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div class="mt-3">
                    <span class="text-xs font-semibold text-slate-700 block">Kru Overstay</span>
                    <div class="text-2xl font-black text-slate-900 mt-0.5">{{ $kruOverstayCount }} <span class="text-xs font-normal text-slate-700">orang</span></div>
                    <span class="text-[10px] text-slate-400 block mt-0.5">Melewati rencana offboard</span>
                </div>
            </div>
        </div>

        <!-- Row 2: Tren Kebutuhan vs Pemenuhan & Tren Onboard/Offboard -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-6 bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md flex flex-col justify-between">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-xs font-bold text-slate-900">Tren Kebutuhan vs Pemenuhan Kru (6 Bulan Terakhir)</h3>
                    <div class="flex items-center gap-3 text-[11px] font-semibold">
                        <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-xs bg-blue-600"></span> Kebutuhan</span>
                        <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-xs bg-sky-300"></span> Terpenuhi</span>
                    </div>
                </div>
                <div class="pt-5 pb-2">
                    <div class="flex items-end justify-between gap-2 sm:gap-4 h-44 px-3 border-b border-slate-200">
                        @foreach ($trendBulanan as $tb)
                            @php
                                $hKebPx = $tb['kebutuhan'] > 0 ? max(14, (int) round(($tb['kebutuhan'] / $maxTrendKebutuhan) * 130)) : 4;
                                $hTerPx = $tb['terpenuhi'] > 0 ? max(14, (int) round(($tb['terpenuhi'] / $maxTrendKebutuhan) * 130)) : 4;
                            @endphp
                            <div class="flex-1 flex items-end justify-center gap-1.5 h-full">
                                <div class="flex flex-col items-center justify-end">
                                    <span class="text-[9px] font-bold text-blue-700 mb-0.5 leading-none">{{ $tb['kebutuhan'] }}</span>
                                    <div class="w-4 sm:w-5 bg-blue-600 rounded-t-md" style="height: {{ $hKebPx }}px;"></div>
                                </div>
                                <div class="flex flex-col items-center justify-end">
                                    <span class="text-[9px] font-bold text-slate-600 mb-0.5 leading-none">{{ $tb['terpenuhi'] }}</span>
                                    <div class="w-4 sm:w-5 bg-sky-300 rounded-t-md" style="height: {{ $hTerPx }}px;"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="flex items-center justify-between text-center pt-2 px-3 text-[10px] font-semibold text-slate-600">
                        @foreach ($trendBulanan as $tb)
                            <div class="flex-1 truncate">{{ $tb['shortLabel'] }}</div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6 bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md flex flex-col justify-between">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-xs font-bold text-slate-900">Tren Kru Onboard dan Offboard (6 Bulan Terakhir)</h3>
                    <div class="flex items-center gap-3 text-[11px] font-semibold">
                        <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-xs bg-blue-600"></span> Onboard</span>
                        <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-xs bg-sky-300"></span> Offboard</span>
                    </div>
                </div>
                <div class="pt-5 pb-2">
                    <div class="flex items-end justify-between gap-2 sm:gap-4 h-44 px-3 border-b border-slate-200">
                        @foreach ($trendBulanan as $tb)
                            @php
                                $hOnPx = $tb['onboard'] > 0 ? max(14, (int) round(($tb['onboard'] / $maxTrendOnOff) * 130)) : 4;
                                $hOffPx = $tb['offboard'] > 0 ? max(14, (int) round(($tb['offboard'] / $maxTrendOnOff) * 130)) : 4;
                            @endphp
                            <div class="flex-1 flex items-end justify-center gap-1.5 h-full">
                                <div class="flex flex-col items-center justify-end">
                                    <span class="text-[9px] font-bold text-blue-700 mb-0.5 leading-none">{{ $tb['onboard'] }}</span>
                                    <div class="w-4 sm:w-5 bg-blue-600 rounded-t-md" style="height: {{ $hOnPx }}px;"></div>
                                </div>
                                <div class="flex flex-col items-center justify-end">
                                    <span class="text-[9px] font-bold text-slate-600 mb-0.5 leading-none">{{ $tb['offboard'] }}</span>
                                    <div class="w-4 sm:w-5 bg-sky-300 rounded-t-md" style="height: {{ $hOffPx }}px;"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="flex items-center justify-between text-center pt-2 px-3 text-[10px] font-semibold text-slate-600">
                        @foreach ($trendBulanan as $tb)
                            <div class="flex-1 truncate">{{ $tb['shortLabel'] }}</div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Row 3: Peringkat Kapal & Status Penempatan & Overstay -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <!-- Peringkat Kapal -->
            <div class="lg:col-span-4 bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md flex flex-col">
                <div class="border-b border-slate-100 pb-3 shrink-0">
                    <h3 class="text-xs font-bold text-slate-900">Peringkat Kapal Berdasarkan Pemenuhan Kru</h3>
                    <span class="text-[10px] text-slate-400">Onboard dibanding kapasitas kru armada</span>
                </div>
                <div class="space-y-3 py-3 text-xs flex-1 max-h-[320px] overflow-y-auto pr-1.5">
                    @forelse ($peringkatKapal as $pk)
                        <div>
                            <div class="flex justify-between font-semibold text-slate-800 mb-1 gap-2">
                                <span class="truncate" title="{{ $pk['kapal'] }}">{{ $pk['kapal'] }} ({{ $pk['onboard'] }}/{{ $pk['kapasitas'] }})</span>
                                <span class="shrink-0">{{ number_format($pk['pct'], 1, ',', '.') }}%</span>
                            </div>
                            <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full bg-blue-600 rounded-full" style="width: {{ $pk['pct'] }}%;"></div>
                            </div>
                        </div>
                    @empty
                        <div class="py-6 text-center text-slate-400 font-medium">Belum ada data kapal terdaftar.</div>
                    @endforelse
                </div>
            </div>

            <!-- Status Penempatan Kru Donut -->
            <div class="lg:col-span-4 bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md flex flex-col">
                <div class="border-b border-slate-100 pb-3 shrink-0">
                    <h3 class="text-xs font-bold text-slate-900">Status Penempatan Kru</h3>
                    <span class="text-[10px] text-slate-400">Data langsung dari tabel penempatan</span>
                </div>
                <div class="flex-1 flex flex-col items-center justify-center gap-5 py-5">
                    <div class="relative w-40 h-40 shrink-0 flex items-center justify-center">
                        <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                            <path class="text-slate-100" stroke-width="4.2" stroke="currentColor" fill="none"
                                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            @if ($spTotal > 0)
                                <path class="text-blue-600" stroke-width="4.2" stroke-dasharray="{{ $spTepat['pct'] }}, 100" stroke-dashoffset="0" stroke="currentColor" fill="none"
                                    d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                <path class="text-sky-300" stroke-width="4.2" stroke-dasharray="{{ $spBatal['pct'] }}, 100" stroke-dashoffset="{{ -$spTepat['pct'] }}" stroke="currentColor" fill="none"
                                    d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                <path class="text-purple-500" stroke-width="4.2" stroke-dasharray="{{ $spOver['pct'] }}, 100" stroke-dashoffset="{{ -($spTepat['pct'] + $spBatal['pct']) }}" stroke="currentColor" fill="none"
                                    d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            @endif
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center pointer-events-none">
                            <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Total</span>
                            <span class="text-2xl font-black text-slate-900 leading-none my-0.5">{{ $spTotal }}</span>
                            <span class="text-[10px] text-slate-500 font-medium">penempatan</span>
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-2 w-full text-center text-[11px]">
                        <div class="rounded-xl bg-blue-50/60 border border-blue-100 px-2 py-2">
                            <div class="flex items-center justify-center gap-1 font-bold text-slate-800"><span class="w-2 h-2 rounded-xs bg-blue-600 shrink-0"></span><span class="truncate">Tepat</span></div>
                            <div class="font-extrabold text-blue-700 text-xs mt-0.5">{{ $spTepat['count'] }}</div>
                            <div class="text-[10px] text-slate-500">{{ number_format($spTepat['pct'], 1, ',', '.') }}%</div>
                        </div>
                        <div class="rounded-xl bg-sky-50/60 border border-sky-100 px-2 py-2">
                            <div class="flex items-center justify-center gap-1 font-bold text-slate-800"><span class="w-2 h-2 rounded-xs bg-sky-300 shrink-0"></span><span class="truncate">Batal</span></div>
                            <div class="font-extrabold text-sky-700 text-xs mt-0.5">{{ $spBatal['count'] }}</div>
                            <div class="text-[10px] text-slate-500">{{ number_format($spBatal['pct'], 1, ',', '.') }}%</div>
                        </div>
                        <div class="rounded-xl bg-purple-50/60 border border-purple-100 px-2 py-2">
                            <div class="flex items-center justify-center gap-1 font-bold text-slate-800"><span class="w-2 h-2 rounded-xs bg-purple-500 shrink-0"></span><span class="truncate">Overstay</span></div>
                            <div class="font-extrabold text-purple-700 text-xs mt-0.5">{{ $spOver['count'] }}</div>
                            <div class="text-[10px] text-slate-500">{{ number_format($spOver['pct'], 1, ',', '.') }}%</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Jumlah Kru Overstay per Kapal -->
            <div class="lg:col-span-4 bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md flex flex-col">
                <div class="border-b border-slate-100 pb-3 shrink-0">
                    <h3 class="text-xs font-bold text-slate-900">Jumlah Kru Overstay per Kapal</h3>
                    <span class="text-[10px] text-slate-400">Data langsung armada kapal</span>
                </div>
                <div class="space-y-3 py-3 text-xs flex-1 max-h-[320px] overflow-y-auto pr-1.5">
                    @forelse ($overstayPerKapal as $opk)
                        @php $wPct = $opk['count'] > 0 ? max(12, (int) round(($opk['count'] / $maxOverstayKapal) * 100)) : 0; @endphp
                        <div class="flex items-center gap-3">
                            <span class="w-28 truncate font-semibold text-slate-700" title="{{ $opk['kapal'] }}">{{ $opk['kapal'] }}</span>
                            <div class="flex-1 h-4 bg-slate-100 rounded-md overflow-hidden flex items-center">
                                @if ($wPct > 0)
                                    <div class="h-full bg-blue-600 rounded-md" style="width: {{ $wPct }}%;"></div>
                                @endif
                            </div>
                            <span class="font-bold {{ $opk['count'] > 0 ? 'text-slate-900' : 'text-slate-400' }} w-5 text-right">{{ $opk['count'] }}</span>
                        </div>
                    @empty
                        <div class="py-6 text-center text-slate-400 font-medium">Belum ada data kapal.</div>
                    @endforelse
                </div>
                <div class="text-center text-[10px] text-slate-400 pt-2 border-t border-slate-100 shrink-0">Jumlah Kru Overstay</div>
            </div>
        </div>

        <!-- Detail Kru Overstay Table -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-md overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-xs font-bold text-slate-900">Detail Kru Overstay per Kapal</h3>
                <a href="{{ route('head-support.medis') }}" class="px-2.5 py-1 text-[11px] font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-lg transition shadow-sm">
                    Lihat Semua
                </a>
            </div>
            <div class="p-4 sm:p-5">
                <div class="overflow-x-auto rounded-xl border border-slate-200 overflow-hidden shadow-xs">
                    <table class="w-full text-[11px] text-left border-collapse">
                        <thead>
                            <tr class="bg-[#0B1E36] border-b border-slate-900 text-white font-bold uppercase text-[9px] tracking-wider">
                                <th class="py-2.5 px-3 text-center">NO</th>
                                <th class="py-2.5 px-3">KAPAL</th>
                                <th class="py-2.5 px-3">NAMA KRU</th>
                                <th class="py-2.5 px-3">POSISI</th>
                                <th class="py-2.5 px-3 text-right">LAMA OVERSTAY</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium text-slate-700" data-paginate="15">
                            <template x-for="item in filteredOverstay" :key="item.no">
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="py-2.5 px-3 text-center text-slate-400" x-text="item.no"></td>
                                    <td class="py-2.5 px-3 text-slate-700" x-text="item.kapalLabel"></td>
                                    <td class="py-2.5 px-3 font-bold text-slate-900" x-text="item.nama"></td>
                                    <td class="py-2.5 px-3 text-slate-600" x-text="item.posisi"></td>
                                    <td class="py-2.5 px-3 text-right font-bold text-rose-600" x-text="item.lama"></td>
                                </tr>
                            </template>
                            <tr x-show="filteredOverstay.length === 0">
                                <td colspan="5" class="py-6 text-center text-slate-400">Tidak ada data kru overstay.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- Monitoring Kru Onboard per Kapal (Manifest Lintas Role) -->
        <x-onboard-manifest-panel :manifest="$onboardManifest" :selected-kapal="$selectedKapal" />
    </main>
@endsection
