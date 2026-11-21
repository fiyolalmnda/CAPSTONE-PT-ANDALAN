@extends('layouts.crewing')

@section('title', 'Plotting Roster - Staff Crewing | PT Andalan')

@section('main-content')
<!-- Top App Bar -->
<header class="bg-white border-b border-slate-100 px-6 sm:px-8 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 sticky top-0 z-20">
    <div>
        <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
            Penyusunan & Plotting Roster
        </h1>
        <p class="text-xs text-slate-500 font-medium">
            Rencana rotasi kru kapal, jadwal pergantian kru (crew change), dan persetujuan draf plotting.
        </p>
    </div>

    <div class="flex items-center gap-3">
        <button onclick="alert('Buka Form Tambah Roster Baru')" class="inline-flex items-center gap-2 px-4 py-2 bg-[#0B1E36] hover:bg-[#162f52] text-white text-xs font-semibold rounded-lg shadow-sm transition">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Buat Jadwal Rotasi</span>
        </button>
    </div>
</header>

<main class="p-5 sm:p-7 space-y-6 max-w-7xl">
    <!-- Roster Timeline / Matrix Card -->
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-4 border-b border-slate-100 gap-3">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Jadwal Crew Change (Bulan November 2026)</h3>
                <p class="text-xs text-slate-500">Estimasi pergantian perwira dan anak buah kapal (ABK)</p>
            </div>
            <div class="flex items-center gap-2 text-xs">
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded bg-[#0B1E36]"></span> Sign-On (Masuk)</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded bg-amber-400"></span> Sign-Off (Turun)</span>
            </div>
        </div>

        <div class="overflow-x-auto mt-4">
            <table class="w-full text-xs text-left border-collapse">
                <thead>
                    <tr class="text-[10px] uppercase font-bold text-slate-400 bg-slate-50 border-b border-slate-200">
                        <th class="py-3 px-4">KAPAL</th>
                        <th class="py-3 px-4">KRU SIGN-ON</th>
                        <th class="py-3 px-4">KRU SIGN-OFF (DIGANTIKAN)</th>
                        <th class="py-3 px-4">PELABUHAN PERGANTIAN</th>
                        <th class="py-3 px-4">TANGGAL EST.</th>
                        <th class="py-3 px-4">STATUS TAHAPAN</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    <tr class="hover:bg-slate-50/50">
                        <td class="py-3.5 px-4 font-bold text-slate-900">MV Samudra Raya</td>
                        <td class="py-3.5 px-4 text-emerald-700 font-bold">+ Rizky Maulana (2nd Eng)</td>
                        <td class="py-3.5 px-4 text-amber-700 font-semibold">- Hendra Wijaya (2nd Eng)</td>
                        <td class="py-3.5 px-4 text-slate-600">Pelabuhan Balikpapan</td>
                        <td class="py-3.5 px-4 font-bold text-slate-900">21 Nov 2026</td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-sky-50 text-sky-700 border border-sky-100">
                                Review Manager
                            </span>
                        </td>
                    </tr>

                    <tr class="hover:bg-slate-50/50">
                        <td class="py-3.5 px-4 font-bold text-slate-900">MV Laut Sejahtera</td>
                        <td class="py-3.5 px-4 text-emerald-700 font-bold">+ Budi Santoso (Able Seaman)</td>
                        <td class="py-3.5 px-4 text-amber-700 font-semibold">- Joko Susilo (Able Seaman)</td>
                        <td class="py-3.5 px-4 text-slate-600">Pelabuhan Tanjung Priok</td>
                        <td class="py-3.5 px-4 font-bold text-slate-900">23 Nov 2026</td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-100">
                                Approval Executive
                            </span>
                        </td>
                    </tr>

                    <tr class="hover:bg-slate-50/50">
                        <td class="py-3.5 px-4 font-bold text-slate-900">MV Baruna Jaya</td>
                        <td class="py-3.5 px-4 text-emerald-700 font-bold">+ Dimas Pratama (Deck Cadet)</td>
                        <td class="py-3.5 px-4 text-amber-700 font-semibold">- Ardiansyah (Deck Cadet)</td>
                        <td class="py-3.5 px-4 text-slate-600">Pelabuhan Batam</td>
                        <td class="py-3.5 px-4 font-bold text-slate-900">15 Nov 2026</td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-100">
                                Perlu Revisi Dokumen
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</main>
@endsection

