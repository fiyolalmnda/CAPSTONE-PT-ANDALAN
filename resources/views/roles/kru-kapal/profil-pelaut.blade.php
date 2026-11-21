@extends('layouts.dashboard')

@section('title', 'Profil Pelaut - Kru Kapal | PT Andalan')
@section('page-title', 'Profil Biodata Pelaut')
@section('page-subtitle', 'Informasi data diri, kontak darurat keluarga (Next of Kin), dan rekening payroll.')

@section('main-content')
<main class="p-5 sm:p-7 space-y-6 max-w-7xl">
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs p-6 max-w-2xl">
        <div class="flex items-center gap-4 mb-6">
            <div class="w-16 h-16 rounded-full bg-[#0B1E36] text-white flex items-center justify-center font-bold text-xl">
                AF
            </div>
            <div>
                <h3 class="text-lg font-bold text-slate-900">Ahmad Fauzan</h3>
                <p class="text-xs text-slate-500">Chief Officer &bull; ID Kru: BRL-1024</p>
                <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700">Status: Aktif Bekerja</span>
            </div>
        </div>

        <div class="space-y-4 text-xs">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-slate-400 font-bold mb-1">Tempat, Tanggal Lahir</label>
                    <span class="block font-semibold text-slate-900">Surabaya, 14 Mei 1994</span>
                </div>
                <div>
                    <label class="block text-slate-400 font-bold mb-1">Nomor Telepon</label>
                    <span class="block font-semibold text-slate-900">+62 813-8877-6655</span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-slate-400 font-bold mb-1">Kontak Darurat (Next of Kin)</label>
                    <span class="block font-semibold text-slate-900">Nurul Aisyah (Istri)</span>
                </div>
                <div>
                    <label class="block text-slate-400 font-bold mb-1">Telepon Darurat</label>
                    <span class="block font-semibold text-slate-900">+62 812-9988-7766</span>
                </div>
            </div>

            <div>
                <label class="block text-slate-400 font-bold mb-1">Alamat Domisili</label>
                <span class="block font-semibold text-slate-900">Jl. Pelabuhan Perak No. 45, Surabaya, Jawa Timur</span>
            </div>
        </div>
    </div>
</main>
@endsection

