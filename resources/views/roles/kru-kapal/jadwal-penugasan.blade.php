@extends('layouts.dashboard')

@section('title', 'Jadwal Penugasan - Kru Kapal | PT Andalan')
@section('page-title', 'Jadwal Penugasan & Rotasi Pelayaran')
@section('page-subtitle', 'Riwayat dinas kapal (Sea Service Record) dan agenda rotasi mendatang.')

@section('main-content')
<main class="p-5 sm:p-7 space-y-6 max-w-7xl">
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs p-6">
        <h3 class="text-sm font-bold text-slate-900 mb-4">Riwayat Penugasan Kapal Anda</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-400 font-bold uppercase text-[10px]">
                        <th class="py-3 px-4">NAMA KAPAL</th>
                        <th class="py-3 px-4">JABATAN</th>
                        <th class="py-3 px-4">TANGGAL SIGN-ON</th>
                        <th class="py-3 px-4">TANGGAL SIGN-OFF</th>
                        <th class="py-3 px-4">STATUS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    <tr class="bg-emerald-50/40">
                        <td class="py-3 px-4 font-bold text-slate-900">MV Baruna Jaya</td>
                        <td class="py-3 px-4">Chief Officer</td>
                        <td class="py-3 px-4 font-bold text-slate-900">12 Jul 2026</td>
                        <td class="py-3 px-4 text-slate-500">28 Des 2026 (Est.)</td>
                        <td class="py-3 px-4 text-emerald-700 font-bold">Sedang Berjalan</td>
                    </tr>
                    <tr>
                        <td class="py-3 px-4 font-bold text-slate-900">MV Samudra Raya</td>
                        <td class="py-3 px-4">2nd Officer</td>
                        <td class="py-3 px-4">10 Jan 2026</td>
                        <td class="py-3 px-4">15 Jun 2026</td>
                        <td class="py-3 px-4 text-slate-500">Selesai Kontrak</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</main>
@endsection

