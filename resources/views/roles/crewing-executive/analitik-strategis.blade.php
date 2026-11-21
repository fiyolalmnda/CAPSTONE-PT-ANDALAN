@extends('layouts.dashboard')

@section('title', 'Analitik Strategis - Crewing Executive | PT Andalan')
@section('page-title', 'Analitik Strategis & Efisiensi Anggaran')
@section('page-subtitle', 'Visualisasi efisiensi biaya kru, rasio ketersediaan pelaut, dan proyeksi kebutuhan tahunan.')

@section('main-content')
<main class="p-5 sm:p-7 space-y-6 max-w-7xl">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-xl border border-slate-200/80 shadow-2xs">
            <h3 class="text-sm font-bold text-slate-900 mb-2">Utilisasi Kuota Armada</h3>
            <p class="text-xs text-slate-500 mb-4">Perbandingan kapasitas kapal dan keterisian kru saat ini.</p>
            <div class="space-y-3 text-xs">
                <div>
                    <div class="flex justify-between mb-1"><span class="font-bold">MV Baruna Jaya</span><span>82.5%</span></div>
                    <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden"><div class="bg-[#0B1E36] h-full" style="width: 82.5%"></div></div>
                </div>
                <div>
                    <div class="flex justify-between mb-1"><span class="font-bold">MV Samudra Raya</span><span>88.5%</span></div>
                    <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden"><div class="bg-sky-500 h-full" style="width: 88.5%"></div></div>
                </div>
                <div>
                    <div class="flex justify-between mb-1"><span class="font-bold">MV Laut Sejahtera</span><span>100%</span></div>
                    <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden"><div class="bg-amber-500 h-full" style="width: 100%"></div></div>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl border border-slate-200/80 shadow-2xs">
            <h3 class="text-sm font-bold text-slate-900 mb-2">Distribusi Anggaran Operasional</h3>
            <p class="text-xs text-slate-500 mb-4">Alokasi anggaran gaji pokok, tunjangan offshore, dan logistik.</p>
            <div class="space-y-2 text-xs">
                <div class="flex justify-between p-2.5 rounded-lg bg-slate-50">
                    <span class="text-slate-600">Gaji & Tunjangan Kru Onboard</span>
                    <strong class="text-slate-900">72.4% (Rp 1.33 M)</strong>
                </div>
                <div class="flex justify-between p-2.5 rounded-lg bg-slate-50">
                    <span class="text-slate-600">Biaya Logistik & Tiket Pergantian</span>
                    <strong class="text-slate-900">16.8% (Rp 309 Juta)</strong>
                </div>
                <div class="flex justify-between p-2.5 rounded-lg bg-slate-50">
                    <span class="text-slate-600">Sertifikasi & Pelatihan (MCU/BST)</span>
                    <strong class="text-slate-900">10.8% (Rp 198 Juta)</strong>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

