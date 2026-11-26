@extends('layouts.dashboard')

@section('title', 'Profil Pelaut - Kru Kapal | PT Andalan')
@section('page-title', 'Profil Biodata Pelaut')
@section('page-subtitle', 'Informasi data diri, kontak darurat keluarga (Next of Kin), dan rekening payroll.')

@section('main-content')
    <main class="p-5 sm:p-7 w-full flex justify-center">
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-md p-6 sm:p-8 max-w-3xl w-full">
            <div class="flex items-center gap-4 mb-6 pb-5 border-b border-slate-100">
                <div class="w-16 h-16 rounded-full bg-[#0B1E36] text-white flex items-center justify-center font-bold text-xl shrink-0">
                    AF
                </div>
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Ahmad Fauzan</h3>
                    <p class="text-xs text-slate-500 font-medium">Chief Officer</p>
                    <span class="inline-block mt-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Status: Aktif Bekerja</span>
                </div>
            </div>

            <div class="space-y-5 text-xs">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <label class="block text-slate-400 font-bold mb-1">Tempat, Tanggal Lahir</label>
                        <span class="block font-semibold text-slate-900">Surabaya, 14 Mei 1994</span>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <label class="block text-slate-400 font-bold mb-1">Nomor Telepon</label>
                        <span class="block font-semibold text-slate-900">+62 813-8877-6655</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <label class="block text-slate-400 font-bold mb-1">Kontak Darurat (Next of Kin)</label>
                        <span class="block font-semibold text-slate-900">Nurul Aisyah (Istri)</span>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <label class="block text-slate-400 font-bold mb-1">Telepon Darurat</label>
                        <span class="block font-semibold text-slate-900">+62 812-9988-7766</span>
                    </div>
                </div>

                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                    <label class="block text-slate-400 font-bold mb-1">Alamat Domisili</label>
                    <span class="block font-semibold text-slate-900">Jl. Pelabuhan Perak No. 45, Surabaya, Jawa Timur</span>
                </div>
            </div>
        </div>
    </main>
@endsection
