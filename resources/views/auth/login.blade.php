@extends('layouts.app')

@section('title', 'Masuk - PT Andalan')

@section('content')
    <div class="min-h-screen w-full flex flex-col lg:flex-row">
        <!-- Left Hero Column (Maritime Background & Quote) -->
        <div
            class="relative lg:w-1/2 min-h-[340px] lg:min-h-screen bg-[#071626] flex flex-col justify-between p-8 sm:p-12 lg:p-16 overflow-hidden">
            <!-- Background Ship Photo with Oceanic Gradient -->
            <div class="absolute inset-0 z-0">
                <img src="{{ asset('images/auth-bg.jpg') }}" alt="Maritime Logistics"
                    class="w-full h-full object-cover object-center opacity-70">
                <div class="absolute inset-0 bg-gradient-to-b from-[#071626]/85 via-[#071a2e]/90 to-[#05111d]/95"></div>
            </div>

            <!-- Top Header / Brand Logo -->
            <div class="relative z-10">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-3 group">
                    <div
                        class="w-10 h-10 rounded-xl bg-[#081f38] p-2 flex items-center justify-center border border-white/10 group-hover:scale-105 transition-transform duration-200 shadow-sm">
                        <img src="{{ asset('images/ship-icon-transparent.png') }}" alt="PT Andalan Logo"
                            class="w-full h-full object-contain filter drop-shadow">
                    </div>
                    <span class="font-extrabold text-white tracking-wider text-base sm:text-lg uppercase">PT ANDALAN</span>
                </a>
            </div>

            <!-- Quote & Subtext -->
            <div class="relative z-10 max-w-lg my-auto py-8">
                <div class="mb-5 text-cyan-400">
                    <svg class="w-10 h-10 fill-current opacity-90" viewBox="0 0 24 24">
                        <path
                            d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                    </svg>
                </div>

                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white tracking-tight leading-[1.2] mb-4">
                    Menghubungkan setiap<br class="hidden sm:block">
                    kru dengan perjalanan<br class="hidden sm:block">
                    yang tepat.
                </h2>

                <p class="text-sm sm:text-base text-cyan-100/80 font-normal leading-relaxed">
                    Satu platform untuk operasional maritim yang lebih tertata.
                </p>
            </div>

            <div class="relative z-10 hidden lg:block text-xs text-slate-400">
                &copy; 2026 PT Andalan. Maritime Management System.
            </div>
        </div>

        <!-- Right Form Column (Login Input Form) -->
        <div class="lg:w-1/2 flex items-center justify-center p-6 sm:p-12 lg:p-16 bg-white min-h-[500px]">
            <div class="w-full max-w-md">
                <div class="mb-8">
                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-slate-900 tracking-tight mb-2">
                        Selamat datang kembali
                    </h1>
                    <p class="text-sm sm:text-base text-slate-500">
                        Masukkan Email dan Password akun yang dibuat oleh Super Admin
                    </p>
                </div>

                <!-- Error Alert -->
                @if (session('error'))
                    <div
                        class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs sm:text-sm font-semibold flex items-start gap-2.5">
                        <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if ($errors->has('email') || $errors->has('password'))
                    <div
                        class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs sm:text-sm font-semibold flex items-start gap-2.5">
                        <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span>{{ $errors->first('email') ?: $errors->first('password') }}</span>
                    </div>
                @endif

                <!-- Success Alert -->
                @if (session('success'))
                    <div
                        class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs sm:text-sm font-semibold flex items-start gap-2.5">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <!-- Login Form (Database Authenticated) -->
                <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
                    @csrf

                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">
                            Email
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            placeholder="nama@staff.andalan.co.id"
                            class="w-full px-4 py-3.5 rounded-xl border border-slate-200 text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0B1E36] focus:border-transparent transition-all text-sm sm:text-base shadow-sm"
                            required>
                    </div>

                    <!-- Password Field -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">
                            Password
                        </label>
                        <div class="relative">
                            <input type="password" id="password" name="password" placeholder="••••••••"
                                class="w-full px-4 py-3.5 pr-11 rounded-xl border border-slate-200 text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0B1E36] focus:border-transparent transition-all text-sm sm:text-base shadow-sm"
                                required>
                            <button type="button" onclick="togglePasswordVisibility('password', this)"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none cursor-pointer"
                                aria-label="Toggle password visibility">
                                <svg class="w-5 h-5 eye-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>

                        <!-- Forgot Password Button (Self-Service) -->
                        <div class="flex justify-end mt-2">
                            <button type="button" onclick="openForgotModal()"
                                class="text-xs sm:text-sm font-semibold text-sky-600 hover:text-sky-700 transition-colors cursor-pointer">
                                Lupa password?
                            </button>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" dusk="login-submit"
                        class="w-full py-3.5 px-4 bg-[#0B1E36] hover:bg-[#162f52] text-white font-bold rounded-xl shadow-lg shadow-slate-900/10 hover:shadow-xl transition-all duration-200 text-sm sm:text-base cursor-pointer mt-4">
                        Masuk
                    </button>
                </form>

                <!-- Kontak Admin WhatsApp Link -->
                <p class="text-center text-xs sm:text-sm text-slate-500 mt-8">
                    Belum punya akun? Hubungi <a
                        href="https://wa.me/6281299887766?text=Halo%20Super%20Admin%2C%20saya%20ingin%20meminta%20pembuatan%20akun%20Sistem%20PT%20Andalan"
                        target="_blank" rel="noopener noreferrer"
                        class="font-bold text-sky-600 hover:text-sky-700 hover:underline transition-colors">Super Admin</a>.
                </p>
            </div>
        </div>
    </div>

    <!-- Modal Lupa Password (Reset Mandiri ke Database) -->
    <div id="forgot-password-modal"
        class="{{ (session('open_forgot_modal') || $errors->has('forgot_email') || $errors->has('new_password') || $errors->has('new_password_confirmation')) ? '' : 'hidden' }} fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Atur Ulang Password</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Masukkan email akun Anda dan buat password baru secara mandiri.
                    </p>
                </div>
                <button type="button" onclick="closeForgotModal()"
                    class="text-slate-400 hover:text-slate-700 text-xl font-bold leading-none cursor-pointer">&times;</button>
            </div>

            @if (session('forgot_error'))
                <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                    {{ session('forgot_error') }}
                </div>
            @elseif ($errors->has('forgot_email') || $errors->has('new_password') || $errors->has('new_password_confirmation'))
                <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                    {{ $errors->first('forgot_email') ?: ($errors->first('new_password') ?: $errors->first('new_password_confirmation')) }}
                </div>
            @endif

            <form action="{{ route('password.reset.self') }}" method="POST" class="space-y-3.5 text-xs sm:text-sm">
                @csrf
                <div>
                    <label for="forgot-email" class="block font-semibold text-slate-700 mb-1.5">Email Akun</label>
                    <input type="email" id="forgot-email" name="forgot_email" value="{{ old('forgot_email') }}"
                        placeholder="nama@staff.andalan.co.id"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0B1E36]"
                        required>
                </div>

                <div>
                    <label for="forgot-new-password" class="block font-semibold text-slate-700 mb-1.5">Password Baru</label>
                    <div class="relative">
                        <input type="password" id="forgot-new-password" name="new_password"
                            placeholder="Min. 8 karakter (kapital, angka, simbol)" minlength="8"
                            pattern="(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{8,}"
                            title="Minimal 8 karakter dengan huruf kapital, angka, dan karakter khusus"
                            class="w-full px-3.5 py-2.5 pr-10 rounded-xl border border-slate-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0B1E36]"
                            required>
                        <button type="button" onclick="togglePasswordVisibility('forgot-new-password', this)"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer"
                            aria-label="Toggle password visibility">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-1">Minimal 8 karakter, wajib memuat huruf kapital, angka, dan
                        karakter khusus.</p>
                </div>

                <div>
                    <label for="forgot-confirm-password" class="block font-semibold text-slate-700 mb-1.5">Konfirmasi
                        Password Baru</label>
                    <div class="relative">
                        <input type="password" id="forgot-confirm-password" name="new_password_confirmation"
                            placeholder="Ulangi password baru" minlength="8"
                            class="w-full px-3.5 py-2.5 pr-10 rounded-xl border border-slate-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0B1E36]"
                            required>
                        <button type="button" onclick="togglePasswordVisibility('forgot-confirm-password', this)"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer"
                            aria-label="Toggle password visibility">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" onclick="closeForgotModal()"
                        class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-4 py-2 rounded-xl bg-[#0B1E36] hover:bg-[#162f52] text-white text-xs font-semibold cursor-pointer">
                        Simpan Password Baru
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openForgotModal() {
            const emailInput = document.getElementById('email').value;
            const forgotEmail = document.getElementById('forgot-email');
            if (!forgotEmail.value && emailInput) {
                forgotEmail.value = emailInput;
            }
            document.getElementById('forgot-password-modal').classList.remove('hidden');
        }

        function closeForgotModal() {
            document.getElementById('forgot-password-modal').classList.add('hidden');
        }

        function togglePasswordVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
                btn.innerHTML = `<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" /></svg>`;
            } else {
                input.type = 'password';
                btn.innerHTML = `<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>`;
            }
        }
    </script>
@endsection