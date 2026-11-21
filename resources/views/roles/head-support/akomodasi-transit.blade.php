@extends('layouts.dashboard')

@section('title', 'Akomodasi & Transit - Head of Support Service | PT Andalan')
@section('page-title', 'Akomodasi Mess & Hotel Transit Pelaut')
@section('page-subtitle', 'Manajemen penginapan pelaut sebelum naik kapal (sign-on) dan setelah turun (sign-off).')

@section('main-content')
<main class="p-5 sm:p-7 space-y-6 max-w-7xl">
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs p-6">
        <h3 class="text-sm font-bold text-slate-900 mb-4">Fasilitas Akomodasi Transit Pelaut</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
            <div class="p-4 border rounded-xl bg-slate-50">
                <h4 class="font-bold text-slate-900">Mess Pelaut PT Andalan (Balikpapan)</h4>
                <p class="text-slate-500 mt-1">Kapasitas: 16 Kamar &bull; Keterisian: 4 Kru (75% Tersedia)</p>
            </div>
            <div class="p-4 border rounded-xl bg-slate-50">
                <h4 class="font-bold text-slate-900">Hotel Transit Transit Port (Jakarta Utara)</h4>
                <p class="text-slate-500 mt-1">Kapasitas: 12 Voucher &bull; Keterisian: 2 Kru (83% Tersedia)</p>
            </div>
        </div>
    </div>
</main>
@endsection

