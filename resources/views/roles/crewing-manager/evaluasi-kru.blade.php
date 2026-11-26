@extends('layouts.dashboard')

@section('title', 'Evaluasi Kinerja Kru - Crewing Manager | PT Andalan')
@section('page-title', 'Evaluasi & Kinerja Kru Pelaut')
@section('page-subtitle', 'Penilaian performa di atas kapal, catatan kepemimpinan, dan riwayat disiplin pelaut.')

@section('main-content')
<main class="p-5 sm:p-7 space-y-6 w-full">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-900">Daftar Rapor Penilaian Kru Onboard</h3>
            <p class="text-xs text-slate-500 mt-0.5">Laporan kinerja bulanan dari Master / Nakhoda kapal.</p>
        </div>

        <div class="p-4 sm:p-6 bg-slate-50/40">
            <div class="overflow-hidden border border-slate-200 rounded-2xl shadow-xs bg-white">
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left border-collapse">
                        <thead>
                            <tr class="bg-[#0B1E36] border-b border-slate-900 text-white font-bold uppercase text-[10px]">
                                <th class="py-3.5 px-5">NAMA KRU</th>
                                <th class="py-3.5 px-4">JABATAN</th>
                                <th class="py-3.5 px-4">KAPAL SAAT INI</th>
                                <th class="py-3.5 px-4">SKOR PERFORMA</th>
                                <th class="py-3.5 px-5">REKOMENDASI PROMOSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3.5 px-5 font-bold text-slate-900">Ahmad Fauzan</td>
                                <td class="py-3.5 px-4 text-slate-600">Chief Officer</td>
                                <td class="py-3.5 px-4 text-slate-700">MV Baruna Jaya</td>
                                <td class="py-3.5 px-4 font-bold text-emerald-600">94 / 100 (Sangat Baik)</td>
                                <td class="py-3.5 px-5 text-emerald-700 font-bold">Direkomendasikan untuk Master</td>
                            </tr>
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3.5 px-5 font-bold text-slate-900">Rizky Maulana</td>
                                <td class="py-3.5 px-4 text-slate-600">2nd Engineer</td>
                                <td class="py-3.5 px-4 text-slate-700">MV Samudra Raya</td>
                                <td class="py-3.5 px-4 font-bold text-emerald-600">90 / 100 (Baik)</td>
                                <td class="py-3.5 px-5 text-slate-600">Sesuai Jalur Karir</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

