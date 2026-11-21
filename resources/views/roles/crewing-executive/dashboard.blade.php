@extends('layouts.dashboard')

@section('title', 'Dashboard Eksekutif - Crewing Executive | PT Andalan')
@section('page-title', 'Dashboard Eksekutif Direksi')
@section('page-subtitle', 'Ringkasan strategis utilisasi SDM maritim, pengawasan anggaran, dan otorisasi akhir penugasan.')

@section('main-content')
<main class="p-5 sm:p-7 space-y-6 max-w-7xl">
    <!-- Executive KPIs -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500">Utilisasi Kru Armada</span>
            <div class="text-3xl font-extrabold text-slate-900 mt-1">90.2%</div>
            <p class="text-[11px] text-emerald-600 font-semibold mt-1">Optimal (Target: &ge;85%)</p>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500">Antrean Persetujuan Final</span>
            <div class="text-3xl font-extrabold text-indigo-900 mt-1">2 Draf</div>
            <p class="text-[11px] text-amber-600 font-semibold mt-1">Sudah disetujui Manager</p>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500">Anggaran Operasional Kru (Nov)</span>
            <div class="text-3xl font-extrabold text-slate-900 mt-1">Rp 1.84 M</div>
            <p class="text-[11px] text-slate-400 mt-1">Efisiensi -3.4% dari pagu</p>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500">Total Armada Aktif</span>
            <div class="text-3xl font-extrabold text-slate-900 mt-1">3 Kapal</div>
            <p class="text-[11px] text-slate-400 mt-1">198 kru aktif berlayar</p>
        </div>
    </div>

    <!-- Final Approval Table -->
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Otorisasi Akhir Penugasan (Executive Sign-Off)</h3>
                <p class="text-xs text-slate-500">Persetujuan untuk penerbitan Perjanjian Kerja Laut (PKL) resmi.</p>
            </div>
            <a href="{{ route('crewing-executive.approval') }}" class="text-xs font-bold text-sky-600 hover:underline">
                Lihat Semua &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-400 font-bold uppercase text-[10px]">
                        <th class="py-3 px-6">NOMOR PKL</th>
                        <th class="py-3 px-4">KAPAL</th>
                        <th class="py-3 px-4">PERWIRA / KRU</th>
                        <th class="py-3 px-4">DURASI KONTRAK</th>
                        <th class="py-3 px-4">VALIDASI MANAGER</th>
                        <th class="py-3 px-6 text-right">TINDAKAN EKSEKUTIF</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    <tr class="hover:bg-slate-50">
                        <td class="py-3.5 px-6 font-bold text-slate-900">PKL-2026-1102</td>
                        <td class="py-3.5 px-4 font-bold text-slate-800">MV Laut Sejahtera</td>
                        <td class="py-3.5 px-4 text-slate-700">Budi Santoso (Able Seaman)</td>
                        <td class="py-3.5 px-4 text-slate-600">6 Bulan (Nov 2026 - Mei 2027)</td>
                        <td class="py-3.5 px-4 text-emerald-700 font-bold">&check; Disetujui Capt. Hendra</td>
                        <td class="py-3.5 px-6 text-right space-x-2">
                            <button onclick="alert('PKL-2026-1102 Ditandatangani Secara Digital!')" class="px-3.5 py-1.5 bg-[#0B1E36] hover:bg-[#162f52] text-white text-xs font-bold rounded-lg shadow-sm">Tanda Tangani PKL</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</main>
@endsection

