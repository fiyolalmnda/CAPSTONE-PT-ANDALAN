@extends('layouts.crewing')

@section('title', 'Data Kapal - Staff Crewing | PT Andalan')

@section('main-content')
<!-- Top App Bar -->
<header class="bg-white border-b border-slate-100 px-6 sm:px-8 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 sticky top-0 z-20">
    <div>
        <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
            Data Armada Kapal
        </h1>
        <p class="text-xs text-slate-500 font-medium">
            Monitoring kapasitas, penempatan kru aktif, dan status operasional armada PT Andalan.
        </p>
    </div>

    <div class="flex items-center gap-3">
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-100">
            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
            3 Kapal Beroperasi &bull; 1 Docking
        </span>
    </div>
</header>

<main class="p-5 sm:p-7 space-y-6 max-w-7xl">
    <!-- Fleet Grid of Vessels -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Kapal 1: MV Baruna Jaya -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs hover:shadow-lg transition-all p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-start justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center p-2.5 border border-sky-100">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                        </svg>
                    </div>
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Beroperasi
                    </span>
                </div>

                <h3 class="text-lg font-bold text-slate-900">MV Baruna Jaya</h3>
                <p class="text-xs text-slate-500 mb-4">IMO: 9821345 &bull; Jenis: Offshore Supply Vessel</p>

                <!-- Capacity Gauge -->
                <div class="space-y-1.5 bg-slate-50 p-3.5 rounded-xl border border-slate-100 mb-4">
                    <div class="flex items-center justify-between text-xs font-bold">
                        <span class="text-slate-600">Kru Onboard:</span>
                        <span class="text-slate-900">66 / 80 Kru</span>
                    </div>
                    <div class="w-full bg-slate-200 h-2.5 rounded-full overflow-hidden">
                        <div class="bg-[#0B1E36] h-full rounded-full" style="width: 82.5%"></div>
                    </div>
                    <span class="block text-[11px] text-slate-400">Tersedia kuota 14 kru</span>
                </div>

                <!-- Key Officers on Board -->
                <div class="space-y-1.5 text-xs text-slate-600">
                    <div class="flex justify-between"><span class="text-slate-400">Master / Captain:</span> <strong class="text-slate-800">Capt. Bambang S.</strong></div>
                    <div class="flex justify-between"><span class="text-slate-400">Chief Officer:</span> <strong class="text-slate-800">Ahmad Fauzan</strong></div>
                    <div class="flex justify-between"><span class="text-slate-400">Lokasi Terakhir:</span> <strong class="text-slate-800">Perairan Natuna</strong></div>
                </div>
            </div>

            <div class="pt-4 mt-6 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('kru.index') }}" class="text-xs font-bold text-sky-600 hover:text-sky-700 hover:underline">
                    Lihat 66 Kru &rarr;
                </a>
                <span class="text-[11px] text-slate-400">DWT 4,500 T</span>
            </div>
        </div>

        <!-- Kapal 2: MV Samudra Raya -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs hover:shadow-lg transition-all p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-start justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center p-2.5 border border-cyan-100">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                        </svg>
                    </div>
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Beroperasi
                    </span>
                </div>

                <h3 class="text-lg font-bold text-slate-900">MV Samudra Raya</h3>
                <p class="text-xs text-slate-500 mb-4">IMO: 9754120 &bull; Jenis: Offshore Support Vessel</p>

                <!-- Capacity Gauge -->
                <div class="space-y-1.5 bg-slate-50 p-3.5 rounded-xl border border-slate-100 mb-4">
                    <div class="flex items-center justify-between text-xs font-bold">
                        <span class="text-slate-600">Kru Onboard:</span>
                        <span class="text-slate-900">62 / 70 Kru</span>
                    </div>
                    <div class="w-full bg-slate-200 h-2.5 rounded-full overflow-hidden">
                        <div class="bg-sky-500 h-full rounded-full" style="width: 88.5%"></div>
                    </div>
                    <span class="block text-[11px] text-slate-400">Tersedia kuota 8 kru</span>
                </div>

                <!-- Key Officers on Board -->
                <div class="space-y-1.5 text-xs text-slate-600">
                    <div class="flex justify-between"><span class="text-slate-400">Master / Captain:</span> <strong class="text-slate-800">Capt. Haryanto</strong></div>
                    <div class="flex justify-between"><span class="text-slate-400">2nd Engineer:</span> <strong class="text-slate-800">Rizky Maulana</strong></div>
                    <div class="flex justify-between"><span class="text-slate-400">Lokasi Terakhir:</span> <strong class="text-slate-800">Selat Makassar</strong></div>
                </div>
            </div>

            <div class="pt-4 mt-6 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('kru.index') }}" class="text-xs font-bold text-sky-600 hover:text-sky-700 hover:underline">
                    Lihat 62 Kru &rarr;
                </a>
                <span class="text-[11px] text-slate-400">DWT 3,800 T</span>
            </div>
        </div>

        <!-- Kapal 3: MV Laut Sejahtera -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs hover:shadow-lg transition-all p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-start justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center p-2.5 border border-blue-100">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                        </svg>
                    </div>
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-100">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Kapasitas Penuh
                    </span>
                </div>

                <h3 class="text-lg font-bold text-slate-900">MV Laut Sejahtera</h3>
                <p class="text-xs text-slate-500 mb-4">IMO: 9642398 &bull; Jenis: Cargo Vessel</p>

                <!-- Capacity Gauge -->
                <div class="space-y-1.5 bg-slate-50 p-3.5 rounded-xl border border-slate-100 mb-4">
                    <div class="flex items-center justify-between text-xs font-bold">
                        <span class="text-slate-600">Kru Onboard:</span>
                        <span class="text-slate-900">70 / 70 Kru</span>
                    </div>
                    <div class="w-full bg-slate-200 h-2.5 rounded-full overflow-hidden">
                        <div class="bg-amber-500 h-full rounded-full" style="width: 100%"></div>
                    </div>
                    <span class="block text-[11px] text-amber-600 font-semibold">100% Terisi Penuh</span>
                </div>

                <!-- Key Officers on Board -->
                <div class="space-y-1.5 text-xs text-slate-600">
                    <div class="flex justify-between"><span class="text-slate-400">Master / Captain:</span> <strong class="text-slate-800">Capt. Surya D.</strong></div>
                    <div class="flex justify-between"><span class="text-slate-400">Able Seaman:</span> <strong class="text-slate-800">Budi Santoso</strong></div>
                    <div class="flex justify-between"><span class="text-slate-400">Lokasi Terakhir:</span> <strong class="text-slate-800">Pelabuhan Tanjung Priok</strong></div>
                </div>
            </div>

            <div class="pt-4 mt-6 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('kru.index') }}" class="text-xs font-bold text-sky-600 hover:text-sky-700 hover:underline">
                    Lihat 70 Kru &rarr;
                </a>
                <span class="text-[11px] text-slate-400">DWT 5,200 T</span>
            </div>
        </div>
    </div>
</main>
@endsection

