@extends('layouts.dashboard')

@section('title', 'Dokumen & Sertifikat Saya - Kru Kapal | PT Andalan')
@section('page-title', 'Dokumen & Sertifikat Pelaut')
@section('page-subtitle', 'Daftar sertifikat keahlian (CoC), keterampilan (CoP), dan dokumen perjalanan resmi Anda.')

@section('main-content')
<main class="p-5 sm:p-7 space-y-6 max-w-7xl">
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-bold text-slate-900">Sertifikat Resmi yang Terdaftar</h3>
            <button onclick="alert('Buka Form Upload Dokumen Baru')" class="px-3 py-1.5 bg-[#0B1E36] hover:bg-[#162f52] text-white rounded-lg text-xs font-semibold">+ Upload Dokumen Baru</button>
        </div>
        <div class="space-y-3">
            <div class="p-3.5 border rounded-xl flex items-center justify-between text-xs">
                <div>
                    <h4 class="font-bold text-slate-900">Certificate of Competency (CoC) Class II Deck</h4>
                    <p class="text-slate-500 text-[11px]">No: COC-DK2-2024-912 &bull; Berlaku s/d: 18 Okt 2029</p>
                </div>
                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold text-[11px]">Valid</span>
            </div>
            <div class="p-3.5 border rounded-xl flex items-center justify-between text-xs">
                <div>
                    <h4 class="font-bold text-slate-900">Medical Check Up (MCU) Fit for Duty</h4>
                    <p class="text-slate-500 text-[11px]">Dikeluarkan oleh: Balai Kesehatan Kerja Pelayaran &bull; Berlaku s/d: 14 Jan 2027</p>
                </div>
                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold text-[11px]">Valid</span>
            </div>
            <div class="p-3.5 border rounded-xl flex items-center justify-between text-xs">
                <div>
                    <h4 class="font-bold text-slate-900">Buku Pelaut (Seaman Book)</h4>
                    <p class="text-slate-500 text-[11px]">No: SB-IDN-991204 &bull; Berlaku s/d: 20 Agu 2028</p>
                </div>
                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold text-[11px]">Valid</span>
            </div>
        </div>
    </div>
</main>
@endsection

