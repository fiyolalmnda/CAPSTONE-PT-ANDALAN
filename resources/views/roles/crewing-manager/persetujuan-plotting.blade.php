@extends('layouts.dashboard')

@section('title', 'Persetujuan Plotting - Crewing Manager | PT Andalan')
@section('page-title', 'Persetujuan Plotting Roster')
@section('page-subtitle', 'Otorisasi dan evaluasi draf penugasan kru kapal dari Staff Crewing.')

@section('main-content')
<main class="p-5 sm:p-7 space-y-6 w-full">
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm p-6">
        <h3 class="text-sm font-bold text-slate-900 mb-1">Daftar Draf Menunggu Persetujuan Manager</h3>
        <p class="text-xs text-slate-500 mb-5">Pastikan dokumen kompetensi dan sertifikat pelaut valid sebelum menandatangani persetujuan.</p>

        <div class="space-y-4">
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-extrabold text-indigo-900 bg-indigo-100 px-2.5 py-0.5 rounded-md">DRF-2026-091</span>
                        <span class="text-xs font-bold text-slate-800">MV Samudra Raya &bull; 2nd Engineer</span>
                    </div>
                    <p class="text-xs text-slate-600 mt-1">Calon Kru: <strong class="text-slate-900">Rizky Maulana</strong> (Menggantikan: Hendra Wijaya)</p>
                    <p class="text-[11px] text-slate-400">Rencana Onboard: 21 November 2026 di Pelabuhan Kalimantan</p>
                </div>
                <div class="flex items-center gap-2">
                    <button onclick="alert('Draf DRF-2026-091 Berhasil Disetujui')" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg shadow-sm">Setujui Plotting</button>
                    <button onclick="alert('Catatan revisi dikirim')" class="px-3 py-2 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-semibold rounded-lg">Minta Revisi</button>
                </div>
            </div>

            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-extrabold text-indigo-900 bg-indigo-100 px-2.5 py-0.5 rounded-md">DRF-2026-085</span>
                        <span class="text-xs font-bold text-slate-800">MV Baruna Jaya &bull; Chief Engineer</span>
                    </div>
                    <p class="text-xs text-slate-600 mt-1">Calon Kru: <strong class="text-slate-900">Hendra Wijaya</strong> (Menggantikan: Sugianto)</p>
                    <p class="text-[11px] text-slate-400">Rencana Onboard: 18 November 2026 di Pelabuhan Tanjung Priok</p>
                </div>
                <div class="flex items-center gap-2">
                    <button onclick="alert('Draf DRF-2026-085 Berhasil Disetujui')" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg shadow-sm">Setujui Plotting</button>
                    <button onclick="alert('Catatan revisi dikirim')" class="px-3 py-2 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-semibold rounded-lg">Minta Revisi</button>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

