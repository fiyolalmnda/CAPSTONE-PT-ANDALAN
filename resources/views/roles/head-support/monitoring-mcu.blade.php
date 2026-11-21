@extends('layouts.dashboard')

@section('title', 'Monitoring MCU & Medis - Head of Support Service | PT Andalan')
@section('page-title', 'Klinik & Pemeriksaan Kesehatan Pelaut (MCU)')
@section('page-subtitle', 'Jadwal tes kesehatan berkala, evaluasi hasil laboratorium, dan surat keterangan Fit for Duty.')

@section('main-content')
<main class="p-5 sm:p-7 space-y-6 max-w-7xl">
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs p-6">
        <h3 class="text-sm font-bold text-slate-900 mb-4">Antrean Pemeriksaan Medis Pelaut</h3>
        <div class="space-y-3 text-xs">
            <div class="p-3.5 border rounded-xl flex items-center justify-between">
                <div>
                    <h4 class="font-bold text-slate-900">Dimas Pratama (Deck Cadet)</h4>
                    <p class="text-slate-500">Klinik: Balai Kesehatan Pelayaran Priok &bull; Jadwal: 5 Nov 2026</p>
                </div>
                <span class="px-2.5 py-0.5 rounded-full bg-rose-50 text-rose-700 font-bold">Urgent (Expired)</span>
            </div>
        </div>
    </div>
</main>
@endsection

