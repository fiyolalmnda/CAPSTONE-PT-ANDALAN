@extends('layouts.dashboard')

@section('title', 'Kesiapan Armada - Crewing Manager | PT Andalan')
@section('page-title', 'Kesiapan & Kepatuhan Armada (Safe Manning)')
@section('page-subtitle', 'Monitoring pemenuhan standar kualifikasi perwira dan anak buah kapal per armada.')

@section('main-content')
<main class="p-5 sm:p-7 space-y-6 max-w-7xl">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500">MV Baruna Jaya</span>
            <div class="text-2xl font-bold text-slate-900 mt-1">66 / 80 Kru</div>
            <p class="text-xs text-emerald-600 font-semibold mt-1">Safe Manning Terpenuhi (100%)</p>
        </div>
        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500">MV Samudra Raya</span>
            <div class="text-2xl font-bold text-slate-900 mt-1">62 / 70 Kru</div>
            <p class="text-xs text-emerald-600 font-semibold mt-1">Safe Manning Terpenuhi (100%)</p>
        </div>
        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500">MV Laut Sejahtera</span>
            <div class="text-2xl font-bold text-slate-900 mt-1">70 / 70 Kru</div>
            <p class="text-xs text-amber-600 font-semibold mt-1">Kapasitas Penuh (100%)</p>
        </div>
    </div>
</main>
@endsection

