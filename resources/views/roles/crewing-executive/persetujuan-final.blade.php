@extends('layouts.dashboard')

@section('title', 'Persetujuan Final - Crewing Executive | PT Andalan')
@section('page-title', 'Otorisasi & Pengesahan Dokumen Kerja')
@section('page-subtitle', 'Penerbitan surat penugasan resmi direksi dan pengesahan kontrak kerja laut.')

@section('main-content')
<main class="p-5 sm:p-7 space-y-6 max-w-7xl">
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs p-6">
        <h3 class="text-sm font-bold text-slate-900 mb-4">Pengesahan Kontrak Laut Resmi</h3>
        <p class="text-xs text-slate-500 mb-6">Klik otorisasi untuk membubuhkan tanda tangan elektronik direksi.</p>

        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <span class="text-xs font-bold text-slate-900">PKL-2026-1102 &bull; MV Laut Sejahtera</span>
                <p class="text-xs text-slate-600 mt-1">Kru: Budi Santoso &bull; Jabatan: Able Seaman</p>
            </div>
            <button onclick="alert('Kontrak Laut Berhasil Disahkan!')" class="px-4 py-2 bg-[#0B1E36] hover:bg-[#162f52] text-white text-xs font-bold rounded-lg shadow-sm">
                Sahkan Kontrak
            </button>
        </div>
    </div>
</main>
@endsection

