@extends('layouts.dashboard')

@section('title', 'Dashboard Support Service - PT Andalan')
@section('page-title', 'Dashboard Head of Support Service')
@section('page-subtitle', 'Koordinasi logistik kru, tiket transportasi darat/udara, dan verifikasi medis MCU.')

@section('main-content')
<main class="p-5 sm:p-7 space-y-6 max-w-7xl">
    <!-- Support KPIs -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500">Antrean Jadwal MCU</span>
            <div class="text-3xl font-extrabold text-teal-900 mt-1">12 Pelaut</div>
            <p class="text-[11px] text-amber-600 font-semibold mt-1">Klinik Balai Kesehatan Pelayaran</p>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500">Tiket Pesawat Diterbitkan</span>
            <div class="text-3xl font-extrabold text-slate-900 mt-1">18 Tiket</div>
            <p class="text-[11px] text-emerald-600 font-semibold mt-1">Crew change minggu ini</p>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500">Akomodasi Transit (Mess)</span>
            <div class="text-3xl font-extrabold text-slate-900 mt-1">24 Kamar</div>
            <p class="text-[11px] text-slate-400 mt-1">Balikpapan & Jakarta</p>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500">Realisasi Anggaran Support</span>
            <div class="text-3xl font-extrabold text-slate-900 mt-1">Rp 309 Jt</div>
            <p class="text-[11px] text-slate-400 mt-1">Sesuai anggaran kuartal 4</p>
        </div>
    </div>

    <!-- Active Tasks Table -->
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Tugas Logistik & Tiket Crew Change Mendatang</h3>
                <p class="text-xs text-slate-500">Daftar penjemputan dan tiket pesawat pelaut menuju pelabuhan sign-on.</p>
            </div>
            <a href="{{ route('head-support.logistik') }}" class="text-xs font-bold text-sky-600 hover:underline">
                Kelola Tiket &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-400 font-bold uppercase text-[10px]">
                        <th class="py-3 px-6">NAMA PELAUT</th>
                        <th class="py-3 px-4">KAPAL TUJUAN</th>
                        <th class="py-3 px-4">RUTE TRANSPORTASI</th>
                        <th class="py-3 px-4">TANGGAL BERANGKAT</th>
                        <th class="py-3 px-6 text-right">STATUS LOGISTIK</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    <tr>
                        <td class="py-3.5 px-6 font-bold text-slate-900">Rizky Maulana (2nd Eng)</td>
                        <td class="py-3.5 px-4 font-bold text-slate-800">MV Samudra Raya</td>
                        <td class="py-3.5 px-4 text-slate-600">Surabaya (SUB) &rarr; Balikpapan (BPN)</td>
                        <td class="py-3.5 px-4 text-slate-900 font-bold">20 Nov 2026</td>
                        <td class="py-3.5 px-6 text-right"><span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold text-[11px]">E-Ticket Issued</span></td>
                    </tr>
                    <tr>
                        <td class="py-3.5 px-6 font-bold text-slate-900">Budi Santoso (Able Seaman)</td>
                        <td class="py-3.5 px-4 font-bold text-slate-800">MV Laut Sejahtera</td>
                        <td class="py-3.5 px-4 text-slate-600">Semarang (SRG) &rarr; Jakarta (HLP)</td>
                        <td class="py-3.5 px-4 text-slate-900 font-bold">22 Nov 2026</td>
                        <td class="py-3.5 px-6 text-right"><span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 font-bold text-[11px]">Booking Process</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</main>
@endsection

