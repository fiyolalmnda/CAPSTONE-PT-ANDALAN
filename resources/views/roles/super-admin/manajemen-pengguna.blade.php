@extends('layouts.dashboard')

@section('title', 'Manajemen Pengguna - Super Admin | PT Andalan')
@section('page-title', 'Manajemen Akun Pengguna')
@section('page-subtitle', 'Kelola daftar pengguna, status akun, dan penugasan role pada sistem.')

@section('main-content')
<main class="p-5 sm:p-7 space-y-6 max-w-7xl">
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-bold text-slate-900">Seluruh Akun Terdaftar (142 User)</h3>
            <button onclick="alert('Form Tambah Akun Baru')" class="px-3 py-1.5 bg-[#0B1E36] hover:bg-[#162f52] text-white text-xs font-semibold rounded-lg">+ Tambah Pengguna Baru</button>
        </div>
        <p class="text-xs text-slate-500 mb-4">Setiap akun dibatasi hak aksesnya sesuai dengan 6 role operasional maritim.</p>
    </div>
</main>
@endsection

