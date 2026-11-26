@extends('layouts.app')

@section('title', 'PT Andalan - Sistem Terintegrasi Manajemen Data Kru Kapal')

@section('content')
    <!-- Navigation Bar -->
    <header class="w-full bg-white border-b border-slate-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div
                    class="w-10 h-10 rounded-xl bg-[#071d35] p-2 flex items-center justify-center shadow-sm group-hover:scale-105 transition-transform duration-200">
                    <img src="{{ asset('images/ship-icon-transparent.png') }}" alt="PT Andalan Logo"
                        class="w-full h-full object-contain filter drop-shadow">
                </div>
                <span class="font-extrabold text-slate-900 tracking-wider text-base sm:text-lg uppercase">PT ANDALAN</span>
            </a>

            <!-- Desktop Navigation Links & Action -->
            <div class="flex items-center gap-6 sm:gap-8">
                <nav class="hidden md:flex items-center gap-8">
                    <a href="#fitur"
                        class="text-sm font-semibold text-slate-700 hover:text-sky-600 transition-colors">Fitur</a>
                    <a href="#tentang-kami"
                        class="text-sm font-semibold text-slate-700 hover:text-sky-600 transition-colors">Tentang Kami</a>
                </nav>

                <a href="{{ route('login') }}"
                    class="inline-flex items-center justify-center px-6 py-2.5 bg-[#0B1E36] hover:bg-[#162f52] text-white text-sm font-semibold rounded-lg shadow-sm hover:shadow transition-all duration-200">
                    Masuk
                </a>
            </div>
        </div>
    </header>

    <main class="flex-grow">
        <!-- Hero Section -->
        <section class="relative w-full min-h-[580px] lg:min-h-[640px] flex items-center bg-[#071626] overflow-hidden">
            <!-- Background Image with Maritime Ocean Blend -->
            <div class="absolute inset-0 z-0">
                <img src="{{ asset('images/hero-maritime-bg.jpg') }}" alt="Maritime Cargo Vessel"
                    class="w-full h-full object-cover object-center lg:object-right opacity-90">
                <!-- Gradient Overlay for Contrast and Readability -->
                <div class="absolute inset-0 bg-gradient-to-r from-[#061423] via-[#07192bd8] to-[#07192b4d]"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-[#061423] via-transparent to-transparent opacity-80">
                </div>
            </div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 w-full">
                <div class="max-w-2xl">
                    <!-- Tag / Subtitle -->
                    <div class="flex items-center gap-3 mb-6">
                        <span class="h-0.5 w-7 bg-cyan-400 rounded-full"></span>
                        <span class="text-xs sm:text-sm font-semibold text-cyan-400 tracking-widest uppercase">PT
                            ANDALAN</span>
                    </div>

                    <!-- Main Headline -->
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-white tracking-tight leading-[1.15] mb-6">
                        Sistem Terintegrasi<br>
                        Manajemen Data Kru<br>
                        Kapal
                    </h1>

                    <!-- Subheadline -->
                    <p class="text-base sm:text-lg text-slate-200 font-normal leading-relaxed mb-10 max-w-xl">
                        Kelola data, dokumen, penjadwalan, dan penempatan kru secara efisien dalam satu platform maritim
                        yang andal.
                    </p>

                    <!-- CTA & Status Badge -->
                    <div class="flex items-center gap-6 sm:gap-8 flex-wrap">
                        <a href="{{ route('login') }}"
                            class="inline-flex items-center justify-center px-8 py-3 bg-white hover:bg-slate-100 text-slate-900 font-bold text-sm sm:text-base rounded-xl shadow-lg shadow-black/20 hover:shadow-xl transition-all duration-200 transform hover:-translate-y-0.5">
                            Masuk
                        </a>

                        <!-- Divider -->
                        <div class="h-10 w-[1px] bg-white/20"></div>

                        <!-- 24/7 Monitoring Stat -->
                        <div class="flex flex-col">
                            <span class="text-xl sm:text-2xl font-extrabold text-white leading-none">24/7</span>
                            <span class="text-xs sm:text-sm text-slate-300 font-normal mt-1">Sistem terpantau</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Tentang Kami Section -->
        <section id="tentang-kami" class="py-20 lg:py-28 bg-[#FAFCFE] border-b border-slate-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Section Header -->
                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-6 mb-16 lg:mb-20">
                    <div>
                        <div class="flex items-center gap-3 mb-3">
                            <span class="h-0.5 w-7 bg-sky-500 rounded-full"></span>
                            <span class="text-xs font-bold text-sky-600 tracking-widest uppercase">TENTANG KAMI</span>
                        </div>
                        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-slate-900 tracking-tight">
                            PT Andalan
                        </h2>
                    </div>

                    <div class="lg:max-w-lg">
                        <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
                            Perusahaan pelayaran yang bergerak dalam penyediaan dan pengoperasian armada kapal, khususnya
                            untuk memenuhi kebutuhan operasional industri <em class="italic text-slate-800">offshore</em>.
                        </p>
                    </div>
                </div>

                <!-- 3 Feature Cards Grid -->
                <div id="fitur" class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
                    <!-- Card 01 -->
                    <div
                        class="bg-white rounded-2xl p-8 border border-slate-200/80 shadow-sm hover:shadow-xl hover:border-sky-300/60 transition-all duration-300 group flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-8">
                                <!-- Icon Box -->
                                <div
                                    class="w-13 h-13 rounded-2xl bg-sky-50 border border-sky-100 flex items-center justify-center text-sky-600 group-hover:bg-sky-500 group-hover:text-white transition-colors duration-200 p-3">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <span
                                    class="text-2xl sm:text-3xl font-extrabold text-slate-200 group-hover:text-sky-200 transition-colors">01</span>
                            </div>

                            <h3 class="text-xl font-bold text-slate-900 tracking-tight mb-3">
                                Penyediaan Armada Offshore
                            </h3>
                            <p class="text-slate-500 text-sm sm:text-base leading-relaxed">
                                Mengoperasikan armada kapal yang tangguh dan andal untuk memenuhi berbagai kebutuhan
                                operasional dan proyek di industri offshore.
                            </p>
                        </div>
                    </div>

                    <!-- Card 02 -->
                    <div
                        class="bg-white rounded-2xl p-8 border border-slate-200/80 shadow-sm hover:shadow-xl hover:border-sky-300/60 transition-all duration-300 group flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-8">
                                <!-- Icon Box -->
                                <div
                                    class="w-13 h-13 rounded-2xl bg-sky-50 border border-sky-100 flex items-center justify-center text-sky-600 group-hover:bg-sky-500 group-hover:text-white transition-colors duration-200 p-3">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                    </svg>
                                </div>
                                <span
                                    class="text-2xl sm:text-3xl font-extrabold text-slate-200 group-hover:text-sky-200 transition-colors">02</span>
                            </div>

                            <h3 class="text-xl font-bold text-slate-900 tracking-tight mb-3">
                                Manajemen Kru Profesional
                            </h3>
                            <p class="text-slate-500 text-sm sm:text-base leading-relaxed">
                                Menempatkan sumber daya pelaut yang kompeten dan terkelola dengan baik guna menjamin
                                kelancaran seluruh aktivitas di atas kapal.
                            </p>
                        </div>
                    </div>

                    <!-- Card 03 -->
                    <div
                        class="bg-white rounded-2xl p-8 border border-slate-200/80 shadow-sm hover:shadow-xl hover:border-sky-300/60 transition-all duration-300 group flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-8">
                                <!-- Icon Box -->
                                <div
                                    class="w-13 h-13 rounded-2xl bg-sky-50 border border-sky-100 flex items-center justify-center text-sky-600 group-hover:bg-sky-500 group-hover:text-white transition-colors duration-200 p-3">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <span
                                    class="text-2xl sm:text-3xl font-extrabold text-slate-200 group-hover:text-sky-200 transition-colors">03</span>
                            </div>

                            <h3 class="text-xl font-bold text-slate-900 tracking-tight mb-3">
                                Kepatuhan & Ketepatan Operasional
                            </h3>
                            <p class="text-slate-500 text-sm sm:text-base leading-relaxed">
                                Memastikan jadwal rotasi (crew change) berjalan tepat waktu dan seluruh kru selalu memenuhi
                                standar sertifikasi kompetensi serta persyaratan medis (MCU) pelayaran.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="w-full bg-[#0B192C] text-slate-300 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-6">
            <!-- Brand / Logo -->
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-[#071626] p-1.5 flex items-center justify-center border border-white/10">
                    <img src="{{ asset('images/ship-icon-transparent.png') }}" alt="PT Andalan Logo"
                        class="w-full h-full object-contain">
                </div>
                <span class="font-extrabold text-white tracking-wider text-sm uppercase">PT ANDALAN</span>
            </div>

            <!-- Copyright -->
            <p class="text-xs sm:text-sm text-slate-400">
                &copy; 2026 PT Andalan. All rights reserved.
            </p>
        </div>
    </footer>
@endsection