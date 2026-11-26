@extends('layouts.dashboard')

@section('title', 'Manajemen Pengguna - Super Admin | PT Andalan')
@section('page-title', 'Manajemen Pengguna')
@section('page-subtitle', 'Buat akun untuk seluruh peran, atur domain email khusus per peran, password sementara, serta aktivasi atau penghapusan akun.')

@section('main-content')
    @include('partials.andalan-user-store')

    <main class="p-5 sm:p-7 space-y-6 w-full" x-data="{
        users: [],
        search: '',
        filterRole: 'semua',
        filterStatus: 'semua',
        showCreateModal: false,
        revealedIds: [],
        toastMessage: '',
        showToast: false,

        form: {
            name: '',
            role: 'Staff Crewing',
            username: '',
            tempPassword: ''
        },

        init() {
            this.users = window.ANDALAN_STORE.getUsers();
        },

        notify(msg) {
            this.toastMessage = msg;
            this.showToast = true;
            setTimeout(() => this.showToast = false, 3000);
        },

        get activeDomain() {
            const cfg = window.ANDALAN_ROLE_CONFIG[this.form.role];
            return cfg ? cfg.domain : '@andalan.co.id';
        },

        get previewEmail() {
            const clean = (this.form.username || '').trim().toLowerCase().replace(/[^a-z0-9._-]/g, '');
            return (clean || 'nama.pengguna') + this.activeDomain;
        },

        roleCount(roleName) {
            return this.users.filter(u => u.role === roleName).length;
        },

        get activeCount() {
            return this.users.filter(u => u.status === 'Aktif').length;
        },

        get inactiveCount() {
            return this.users.filter(u => u.status !== 'Aktif').length;
        },

        get filteredUsers() {
            return this.users.filter(u => {
                const q = this.search.trim().toLowerCase();
                const matchSearch = !q ||
                    u.name.toLowerCase().includes(q) ||
                    u.email.toLowerCase().includes(q) ||
                    u.role.toLowerCase().includes(q);
                const matchRole = this.filterRole === 'semua' || u.role === this.filterRole;
                const matchStatus = this.filterStatus === 'semua' || u.status === this.filterStatus;
                return matchSearch && matchRole && matchStatus;
            });
        },

        resetFilters() {
            this.search = '';
            this.filterRole = 'semua';
            this.filterStatus = 'semua';
        },

        generatePassword() {
            const prefixMap = {
                'Staff Crewing': 'Stf',
                'Crewing Manager': 'Mgr',
                'Crewing Executive': 'Exc',
                'Head of Support Service': 'Sup',
                'Kru Kapal': 'Kru'
            };
            const prefix = prefixMap[this.form.role] || 'And';
            const rand = Math.floor(100 + Math.random() * 900);
            this.form.tempPassword = prefix + '#' + rand;
        },

        openCreateModal() {
            this.form = {
                name: '',
                role: 'Staff Crewing',
                username: '',
                tempPassword: ''
            };
            this.generatePassword();
            this.showCreateModal = true;
        },

        createUser() {
            const cleanName = this.form.name.trim();
            const cleanUser = this.form.username.trim().toLowerCase().replace(/[^a-z0-9._-]/g, '');
            const cleanPass = this.form.tempPassword.trim();
            if (!cleanName || !cleanUser || !cleanPass) {
                this.notify('Lengkapi nama lengkap, username email, dan password sementara.');
                return;
            }
            const fullEmail = cleanUser + this.activeDomain;
            if (this.users.some(u => u.email.toLowerCase() === fullEmail.toLowerCase())) {
                this.notify('Email ' + fullEmail + ' sudah terdaftar.');
                return;
            }
            const nextId = this.users.length ? Math.max(...this.users.map(u => u.id)) + 1 : 1;
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            const now = new Date();
            const createdDate = String(now.getDate()).padStart(2, '0') + ' ' + months[now.getMonth()] + ' ' + now.getFullYear();

            const newUser = {
                id: nextId,
                name: cleanName,
                email: fullEmail,
                role: this.form.role,
                tempPassword: cleanPass,
                status: 'Aktif',
                createdAt: createdDate
            };
            this.users.unshift(newUser);
            window.ANDALAN_STORE.saveUsers(this.users);
            window.ANDALAN_STORE.addLog(
                'Super Admin',
                'Siti Rahmawati',
                'superadmin@admin.andalan.co.id',
                'Membuat akun baru ' + cleanName + ' (' + this.form.role + ') dengan email ' + fullEmail
            );
            this.showCreateModal = false;
            this.notify('Akun ' + cleanName + ' berhasil dibuat dan siap digunakan untuk login.');
        },

        toggleStatus(user) {
            if (user.role === 'Super Admin') return;
            user.status = user.status === 'Aktif' ? 'Nonaktif' : 'Aktif';
            window.ANDALAN_STORE.saveUsers(this.users);
            window.ANDALAN_STORE.addLog(
                'Super Admin',
                'Siti Rahmawati',
                'superadmin@admin.andalan.co.id',
                (user.status === 'Nonaktif' ? 'Menonaktifkan' : 'Mengaktifkan') + ' akun ' + user.name + ' (' + user.role + ')'
            );
            this.notify('Akun ' + user.name + ' sekarang ' + user.status + '.');
        },

        deleteUser(user) {
            if (user.role === 'Super Admin') return;
            this.users = this.users.filter(u => u.id !== user.id);
            window.ANDALAN_STORE.saveUsers(this.users);
            window.ANDALAN_STORE.addLog(
                'Super Admin',
                'Siti Rahmawati',
                'superadmin@admin.andalan.co.id',
                'Menghapus akun ' + user.name + ' (' + user.role + ')'
            );
            this.notify('Akun ' + user.name + ' berhasil dihapus.');
        },

        toggleReveal(id) {
            if (this.revealedIds.includes(id)) {
                this.revealedIds = this.revealedIds.filter(i => i !== id);
            } else {
                this.revealedIds.push(id);
            }
        }
    }">

        <!-- Toast Notification -->
        <div x-cloak x-show="showToast" x-transition
            class="fixed top-20 right-6 z-50 bg-[#0B1E36] text-white px-5 py-3 rounded-xl shadow-xl border border-sky-400 flex items-center gap-3 text-xs font-semibold">
            <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            <span x-text="toastMessage"></span>
        </div>

        <!-- KPI Summary Cards: Total Akun & Per Role (Consistent 3-Line Pop-up Style) -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">TOTAL AKUN</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1" x-text="users.length"></div>
                <div class="text-[11px] font-semibold text-slate-500 mt-1" x-text="activeCount + ' Aktif • ' + inactiveCount + ' Nonaktif'"></div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-600">STAFF CREWING</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1" x-text="roleCount('Staff Crewing')"></div>
                <div class="text-[11px] font-semibold text-slate-500 mt-1">@staff.andalan.co.id</div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-600">CREWING MANAGER</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1" x-text="roleCount('Crewing Manager')"></div>
                <div class="text-[11px] font-semibold text-slate-500 mt-1">@manager.andalan.co.id</div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-600">CREWING EXECUTIVE</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1" x-text="roleCount('Crewing Executive')"></div>
                <div class="text-[11px] font-semibold text-slate-500 mt-1">@executive.andalan.co.id</div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-600">HEAD OF SUPPORT</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1" x-text="roleCount('Head of Support Service')"></div>
                <div class="text-[11px] font-semibold text-slate-500 mt-1">@support.andalan.co.id</div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-600">KRU KAPAL</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1" x-text="roleCount('Kru Kapal')"></div>
                <div class="text-[11px] font-semibold text-slate-500 mt-1">@kru.andalan.co.id</div>
            </div>
        </div>

        <!-- Table & Filter Container -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-md overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Daftar Akun Pengguna Sistem</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Hanya akun yang dibuat oleh Super Admin dan berstatus Aktif yang dapat masuk ke sistem.</p>
                </div>
                <button type="button" @click="openCreateModal()"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-[#0B1E36] hover:bg-[#162f52] text-white text-xs font-semibold rounded-xl shadow-sm transition cursor-pointer">
                    + Buat Akun Pengguna
                </button>
            </div>

            <!-- Search & Filter Bar -->
            <div class="px-5 py-3.5 bg-slate-50/70 border-b border-slate-100 flex flex-wrap items-center gap-3">
                <div class="relative flex-1 min-w-[220px]">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" x-model="search" placeholder="Cari nama pengguna, email, atau peran..."
                        class="w-full pl-9 pr-3.5 py-2 bg-white border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0B1E36]/20 focus:border-[#0B1E36]">
                </div>

                <select x-model="filterRole"
                    class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 outline-none cursor-pointer">
                    <option value="semua">Semua Peran</option>
                    <option value="Staff Crewing">Staff Crewing</option>
                    <option value="Crewing Manager">Crewing Manager</option>
                    <option value="Crewing Executive">Crewing Executive</option>
                    <option value="Head of Support Service">Head of Support Service</option>
                    <option value="Kru Kapal">Kru Kapal</option>
                    <option value="Super Admin">Super Admin</option>
                </select>

                <select x-model="filterStatus"
                    class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 outline-none cursor-pointer">
                    <option value="semua">Semua Status</option>
                    <option value="Aktif">Aktif</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>

                <button type="button" @click="resetFilters()"
                    class="px-3 py-2 text-xs text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-xl font-semibold transition cursor-pointer">
                    Reset
                </button>
            </div>

            <!-- Curved Table Container (Nonaktif/Aktif & Hapus only — Tidak bisa diedit) -->
            <div class="p-4 sm:p-6 bg-slate-50/40">
                <div class="overflow-hidden border border-slate-200 rounded-2xl shadow-xs bg-white">
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs text-left border-collapse">
                            <thead>
                                <tr class="bg-[#0B1E36] border-b border-slate-900 text-white font-bold uppercase text-[10px] tracking-wider">
                                    <th class="py-3 px-4 w-10 text-center">No</th>
                                    <th class="py-3 px-4">Nama Pengguna</th>
                                    <th class="py-3 px-4">Email Akun</th>
                                    <th class="py-3 px-4">Peran (Role)</th>
                                    <th class="py-3 px-4">Password Sementara</th>
                                    <th class="py-3 px-4">Status</th>
                                    <th class="py-3 px-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                                <template x-for="(u, idx) in filteredUsers" :key="u.id">
                                    <tr class="hover:bg-slate-50/80 transition-colors">
                                        <td class="py-3.5 px-4 text-center text-slate-400 font-bold" x-text="idx + 1"></td>
                                        <td class="py-3.5 px-4">
                                            <div class="font-bold text-slate-900" x-text="u.name"></div>
                                            <div class="text-[11px] text-slate-500" x-text="'Dibuat ' + u.createdAt"></div>
                                        </td>
                                        <td class="py-3.5 px-4 font-mono text-[11px] text-slate-700" x-text="u.email"></td>
                                        <td class="py-3.5 px-4 font-semibold text-slate-700 whitespace-nowrap" x-text="u.role"></td>
                                        <td class="py-3.5 px-4">
                                            <div class="inline-flex items-center gap-2 bg-slate-100 px-2.5 py-1 rounded-lg border border-slate-200 font-mono text-[11px] text-slate-800">
                                                <span x-text="revealedIds.includes(u.id) ? u.tempPassword : '••••••••'"></span>
                                                <button type="button" @click="toggleReveal(u.id)" class="text-slate-500 hover:text-slate-900 cursor-pointer" title="Tampilkan / Sembunyikan Password">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            <span class="font-bold"
                                                :class="u.status === 'Aktif' ? 'text-emerald-600' : 'text-rose-600'"
                                                x-text="u.status"></span>
                                        </td>
                                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                            <template x-if="u.role === 'Super Admin'">
                                                <span class="inline-block px-2.5 py-1 rounded-lg bg-slate-100 text-slate-500 border border-slate-200 text-[11px] font-semibold">
                                                    Akun Utama
                                                </span>
                                            </template>
                                            <template x-if="u.role !== 'Super Admin'">
                                                <div class="inline-flex items-center justify-center gap-2">
                                                    <button type="button" @click="toggleStatus(u)"
                                                        class="px-2.5 py-1 rounded-lg text-[11px] font-semibold border transition cursor-pointer"
                                                        :class="u.status === 'Aktif' ? 'bg-amber-50 text-amber-700 border-amber-200 hover:bg-amber-100' : 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100'"
                                                        x-text="u.status === 'Aktif' ? 'Nonaktifkan' : 'Aktifkan'">
                                                    </button>
                                                    <button type="button" @click="deleteUser(u)"
                                                        class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-rose-50 text-rose-600 border border-rose-200 hover:bg-rose-100 transition cursor-pointer">
                                                        Hapus
                                                    </button>
                                                </div>
                                            </template>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="filteredUsers.length === 0">
                                    <td colspan="7" class="py-8 text-center text-xs text-slate-500">
                                        Tidak ada akun pengguna yang sesuai dengan filter.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Create Account Modal -->
        <div x-cloak x-show="showCreateModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
            <div @click.away="showCreateModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h4 class="text-base font-bold text-slate-900">Buat Akun Pengguna Baru</h4>
                        <p class="text-[11px] text-slate-500 mt-0.5">Domain email (@) otomatis menyesuaikan peran yang dipilih.</p>
                    </div>
                    <button type="button" @click="showCreateModal = false" class="text-slate-400 hover:text-slate-700 text-lg cursor-pointer">&times;</button>
                </div>

                <div class="space-y-3.5 text-xs">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Nama Lengkap</label>
                        <input type="text" x-model="form.name" placeholder="Contoh: Budi Santoso"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0B1E36]/20 focus:border-[#0B1E36]">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Peran (Role)</label>
                        <select x-model="form.role" @change="generatePassword()"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-slate-800 font-semibold focus:outline-none focus:ring-2 focus:ring-[#0B1E36]/20 focus:border-[#0B1E36]">
                            <option value="Staff Crewing">Staff Crewing (@staff.andalan.co.id)</option>
                            <option value="Crewing Manager">Crewing Manager (@manager.andalan.co.id)</option>
                            <option value="Crewing Executive">Crewing Executive (@executive.andalan.co.id)</option>
                            <option value="Head of Support Service">Head of Support Service (@support.andalan.co.id)</option>
                            <option value="Kru Kapal">Kru Kapal (@kru.andalan.co.id)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Username Email</label>
                        <div class="flex items-center rounded-xl border border-slate-200 overflow-hidden focus-within:ring-2 focus-within:ring-[#0B1E36]/20 focus-within:border-[#0B1E36]">
                            <input type="text" x-model="form.username" placeholder="budi.santoso"
                                class="flex-1 px-3.5 py-2.5 text-slate-800 focus:outline-none min-w-0">
                            <span class="px-3 py-2.5 bg-slate-100 text-slate-700 font-mono font-bold border-l border-slate-200 shrink-0"
                                x-text="activeDomain"></span>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-1">Email login: <strong class="text-slate-800" x-text="previewEmail"></strong></p>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Password Sementara</label>
                        <div class="flex items-center gap-2">
                            <input type="text" x-model="form.tempPassword"
                                class="flex-1 px-3.5 py-2.5 rounded-xl border border-slate-200 font-mono text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0B1E36]/20 focus:border-[#0B1E36]">
                            <button type="button" @click="generatePassword()"
                                class="px-3 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold border border-slate-200 cursor-pointer shrink-0">
                                Acak
                            </button>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="showCreateModal = false"
                        class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold cursor-pointer">
                        Batal
                    </button>
                    <button type="button" @click="createUser()"
                        class="px-4 py-2 rounded-xl bg-[#0B1E36] hover:bg-[#162f52] text-white text-xs font-semibold cursor-pointer">
                        Simpan &amp; Buat Akun
                    </button>
                </div>
            </div>
        </div>
    </main>
@endsection
