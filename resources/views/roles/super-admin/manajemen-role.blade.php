@extends('layouts.dashboard')

@section('title', 'Hak Akses Role - Super Admin | PT Andalan')
@section('page-title', 'Konfigurasi Role & Hak Akses (RBAC)')
@section('page-subtitle', 'Matriks otorisasi hak akses untuk 6 aktor utama sistem.')

@section('main-content')
<main class="p-5 sm:p-7 space-y-6 max-w-7xl">
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs p-6">
        <h3 class="text-sm font-bold text-slate-900 mb-4">Matriks Kewenangan 6 Role Aktor</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-400 font-bold uppercase text-[10px]">
                        <th class="py-3 px-4">NAMA ROLE</th>
                        <th class="py-3 px-4">DESKRIPSI TUGAS</th>
                        <th class="py-3 px-4">HAK AKSES UTAMA</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    <tr>
                        <td class="py-3 px-4 font-bold text-slate-900">1. Staff Crewing</td>
                        <td class="py-3 px-4 text-slate-600">Input data kru, dokumen, & draf jadwal roster</td>
                        <td class="py-3 px-4 text-slate-800">Create & Edit Draf Plotting, Verify MCU</td>
                    </tr>
                    <tr>
                        <td class="py-3 px-4 font-bold text-slate-900">2. Crewing Manager</td>
                        <td class="py-3 px-4 text-slate-600">Review teknis, Safe Manning, evaluasi kinerja</td>
                        <td class="py-3 px-4 text-slate-800">Approval Level 1, Safe Manning Compliance</td>
                    </tr>
                    <tr>
                        <td class="py-3 px-4 font-bold text-slate-900">3. Kru Kapal</td>
                        <td class="py-3 px-4 text-slate-600">Melihat jadwal penugasan & cek sertifikat diri</td>
                        <td class="py-3 px-4 text-slate-800">View Only Penugasan Pribadi, Upload Dokumen</td>
                    </tr>
                    <tr>
                        <td class="py-3 px-4 font-bold text-slate-900">4. Crewing Executive</td>
                        <td class="py-3 px-4 text-slate-600">Persetujuan final direksi, otorisasi PKL resmi</td>
                        <td class="py-3 px-4 text-slate-800">Final Sign-Off, Executive Budget Analytics</td>
                    </tr>
                    <tr>
                        <td class="py-3 px-4 font-bold text-slate-900">5. Super Admin</td>
                        <td class="py-3 px-4 text-slate-600">Manajemen akun, konfigurasi server, audit log</td>
                        <td class="py-3 px-4 text-slate-800">Full System Control & User Management</td>
                    </tr>
                    <tr>
                        <td class="py-3 px-4 font-bold text-slate-900">6. Head of Support Service</td>
                        <td class="py-3 px-4 text-slate-600">Dukungan logistik kru, tiket, klinik MCU</td>
                        <td class="py-3 px-4 text-slate-800">Logistics Procurement & Medical Clearance</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</main>
@endsection

