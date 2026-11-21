@extends('layouts.dashboard')

@section('title', 'Log Audit - Super Admin | PT Andalan')
@section('page-title', 'Log Audit & Rekam Aktivitas Sistem')
@section('page-subtitle', 'Jejak audit digital seluruh tindakan perubahan data dan persetujuan operasional.')

@section('main-content')
<main class="p-5 sm:p-7 space-y-6 max-w-7xl">
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs p-6">
        <h3 class="text-sm font-bold text-slate-900 mb-4">Aktivitas Terakhir Sistem (Hari Ini)</h3>
        <div class="space-y-3 text-xs">
            <div class="p-3 bg-slate-50 rounded-lg flex items-center justify-between">
                <div>
                    <strong class="text-slate-900">Persetujuan Draf Plotting DRF-2026-091</strong>
                    <p class="text-slate-500">Dilakukan oleh: Capt. Hendra Gunawan (Crewing Manager)</p>
                </div>
                <span class="text-slate-400">Hari ini, 11:20 WIB</span>
            </div>
            <div class="p-3 bg-slate-50 rounded-lg flex items-center justify-between">
                <div>
                    <strong class="text-slate-900">Pembuatan Draf Baru DRF-2026-091</strong>
                    <p class="text-slate-500">Dilakukan oleh: Andi Saputra (Staff Crewing)</p>
                </div>
                <span class="text-slate-400">Hari ini, 10:45 WIB</span>
            </div>
        </div>
    </div>
</main>
@endsection

