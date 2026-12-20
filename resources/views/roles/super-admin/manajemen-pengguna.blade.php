@extends('layouts.dashboard')

@section('title', 'Manajemen Pengguna - Super Admin | PT Andalan')
@section('page-title', 'Manajemen Pengguna')
@section('page-subtitle', 'Buat akun untuk seluruh peran, atur domain email khusus per peran, password sementara, serta aktivasi atau penghapusan akun.')

@section('main-content')
    <main class="p-5 sm:p-7 space-y-6 w-full" x-data='{
        users: @json($initialUsers, JSON_HEX_APOS),
        roles: @json($assignableRoles, JSON_HEX_APOS),
        search: "",
        filterRole: "semua",
        filterStatus: "semua",
        showCreateModal: false,
        saving: false,
        createdCredentials: null,
        toastMessage: "",
        showToast: false,
        csrfToken: document.querySelector("meta[name=csrf-token]")?.content || "",

        form: {
            name: "",
            role_id: "",
            username: "",
            temp_password: ""
        },

        notify(msg) {
            this.toastMessage = msg;
            this.showToast = true;
            setTimeout(() => this.showToast = false, 3500);
        },

        get selectedRoleObj() {
            return this.roles.find(r => String(r.role_id) === String(this.form.role_id)) || null;
        },

        get activeDomain() {
            return this.selectedRoleObj ? this.selectedRoleObj.domain : "@andalan.co.id";
        },

        get previewEmail() {
            const clean = (this.form.username || "").trim().toLowerCase().replace(/[^a-z0-9._-]/g, "");
            return (clean || "nama.pengguna") + this.activeDomain;
        },

        roleCount(roleName) {
            return this.users.filter(u => u.role === roleName).length;
        },

        get activeCount() {
            return this.users.filter(u => u.status === "Aktif").length;
        },

        get inactiveCount() {
            return this.users.filter(u => u.status !== "Aktif").length;
        },

        get filteredUsers() {
            return this.users.filter(u => {
                const q = this.search.trim().toLowerCase();
                const matchSearch = !q ||
                    u.name.toLowerCase().includes(q) ||
                    u.email.toLowerCase().includes(q) ||
                    u.role.toLowerCase().includes(q);
                const matchRole = this.filterRole === "semua" || u.role === this.filterRole;
                const matchStatus = this.filterStatus === "semua" || u.status === this.filterStatus;
                return matchSearch && matchRole && matchStatus;
            });
        },

        resetFilters() {
            this.search = "";
            this.filterRole = "semua";
            this.filterStatus = "semua";
        },

        generatePassword() {
            const slug = this.selectedRoleObj ? this.selectedRoleObj.slug : "";
            const prefixMap = {
                "staff-crewing": "Stf",
                "crewing-manager": "Mgr",
                "crewing-executive": "Exc",
                "head-support": "Sup",
                "kru-kapal": "Kru"
            };
            const prefix = prefixMap[slug] || "And";
            const rand = Math.floor(1000 + Math.random() * 9000);
            this.form.temp_password = prefix + "#" + rand;
        },

        openCreateModal() {
            this.form = { name: "", role_id: "", username: "", temp_password: "" };
            this.showCreateModal = true;
        },

        async createUser() {
            this.saving = true;
            try {
                const res = await fetch("{{ route("super-admin.users.store") }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": this.csrfToken
                    },
                    body: JSON.stringify(this.form)
                });
                const data = await res.json();
                if (!res.ok) {
                    const firstErr = data.errors ? Object.values(data.errors)[0][0] : (data.message || "Gagal membuat akun.");
                    this.notify(firstErr);
                    return;
                }
                this.users.unshift(data.user);
                this.createdCredentials = { name: data.user.name, email: data.user.email, password: data.user.tempPassword };
                this.showCreateModal = false;
                this.notify(data.message);
            } catch (e) {
                this.notify("Terjadi kesalahan jaringan saat menyimpan akun.");
            } finally {
                this.saving = false;
            }
        },

        async toggleStatus(user) {
            if (user.roleSlug === "super-admin") return;
            try {
                const res = await fetch(`/super-admin/manajemen-pengguna/${user.id}/toggle`, {
                    method: "PATCH",
                    headers: {
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": this.csrfToken
                    }
                });
                const data = await res.json();
                if (!res.ok) {
                    this.notify(data.message || "Gagal mengubah status akun.");
                    return;
                }
                user.status = data.status;
                this.notify(data.message);
            } catch (e) {
                this.notify("Gagal memperbarui status akun.");
            }
        },

        async deleteUser(user) {
            if (user.roleSlug === "super-admin") return;
            if (!confirm(`Yakin ingin menghapus akun ${user.name} (${user.email})?`)) return;
            try {
                const res = await fetch(`/super-admin/manajemen-pengguna/${user.id}`, {
                    method: "DELETE",
                    headers: {
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": this.csrfToken
                    }
                });
                const data = await res.json();
                if (!res.ok) {
                    this.notify(data.message || "Gagal menghapus akun.");
                    return;
                }
                this.users = this.users.filter(u => u.id !== user.id);
                this.notify(data.message);
            } catch (e) {
                this.notify("Gagal menghapus akun.");
            }
        }
    }'>

        <!-- Toast Notification -->
        <div x-cloak x-show="showToast" x-transition
            class="fixed top-20 right-6 z-50 bg-[#0B1E36] text-white px-5 py-3 rounded-xl shadow-xl border border-sky-400 flex items-center gap-3 text-xs font-semibold">
            <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            <span x-text="toastMessage"></span>
        </div>

        <!-- Newly Created Credential Banner -->
        <div x-cloak x-show="createdCredentials"
            class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 flex flex-wrap items-center justify-between gap-3 text-xs text-emerald-900">
            <div>
                <div class="font-bold">Akun baru berhasil disimpan ke database!</div>
                <div class="mt-0.5">
                    Nama: <strong x-text="createdCredentials?.name"></strong> &bull;
                    Email: <code class="font-bold bg-white px-1.5 py-0.5 rounded border border-emerald-200" x-text="createdCredentials?.email"></code> &bull;
                    Password Sementara: <code class="font-bold bg-white px-1.5 py-0.5 rounded border border-emerald-200" x-text="createdCredentials?.password"></code>
                </div>
            </div>
            <button type="button" @click="createdCredentials = null" class="text-emerald-700 hover:text-emerald-900 font-bold cursor-pointer">Tutup &times;</button>
        </div>

        <!-- KPI Summary Cards: Total Akun & Per Role -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">TOTAL AKUN</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1" x-text="users.length"></div>
                <div class="text-[11px] font-semibold text-slate-500 mt-1" x-text="activeCount + ' Aktif • ' + inactiveCount + ' Non-Aktif'"></div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-600">STAFF CREWING</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1" x-text="roleCount('Staff Crewing')"></div>
                <div class="text-[11px] font-semibold text-slate-500 mt-1">@staff.andalan.co.id</div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-600">CREWING MANAGER</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1" x-text="roleCount('Crewing Manager')"></div>
                <div class="text-[11px] font-semibold text-slate-500 mt-1">@manager.andalan.co.id</div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-600">CREWING EXECUTIVE</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1" x-text="roleCount('Crewing Executive')"></div>
                <div class="text-[11px] font-semibold text-slate-500 mt-1">@executive.andalan.co.id</div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-600">HEAD OF SUPPORT</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1" x-text="roleCount('Head of Support Service')"></div>
                <div class="text-[11px] font-semibold text-slate-500 mt-1">@support.andalan.co.id</div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-md">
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
                <button type="button" dusk="btn-buat-akun" @click="openCreateModal()"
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
                    <option value="Non-Aktif">Non-Aktif</option>
                </select>

                <button type="button" @click="resetFilters()"
                    class="px-3 py-2 text-xs text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-xl font-semibold transition cursor-pointer">
                    Reset
                </button>
            </div>

            <!-- Curved Table Container -->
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
                                    <th class="py-3 px-4">Login Terakhir</th>
                                    <th class="py-3 px-4">Status</th>
                                    <th class="py-3 px-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium text-slate-700" data-paginate="15">
                                <template x-for="(u, idx) in filteredUsers" :key="u.id">
                                    <tr class="hover:bg-slate-50/80 transition-colors">
                                        <td class="py-3.5 px-4 text-center text-slate-400 font-bold" x-text="idx + 1"></td>
                                        <td class="py-3.5 px-4">
                                            <div class="font-bold text-slate-900" x-text="u.name"></div>
                                            <div class="text-[11px] text-slate-500" x-text="'Dibuat ' + u.createdAt"></div>
                                        </td>
                                        <td class="py-3.5 px-4 font-mono text-[11px] text-slate-700" x-text="u.email"></td>
                                        <td class="py-3.5 px-4 font-semibold text-slate-700 whitespace-nowrap" x-text="u.role"></td>
                                        <td class="py-3.5 px-4 text-slate-500 whitespace-nowrap text-[11px]" x-text="u.lastLogin"></td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            <span class="font-bold"
                                                :class="u.status === 'Aktif' ? 'text-emerald-600' : 'text-rose-600'"
                                                x-text="u.status"></span>
                                        </td>
                                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                            <template x-if="u.roleSlug === 'super-admin'">
                                                <span class="inline-block px-2.5 py-1 rounded-lg bg-slate-100 text-slate-500 border border-slate-200 text-[11px] font-semibold">
                                                    Akun Utama
                                                </span>
                                            </template>
                                            <template x-if="u.roleSlug !== 'super-admin'">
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

                <form @submit.prevent="createUser()" class="space-y-4">
                    <div class="space-y-3.5 text-xs">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Nama Lengkap</label>
                            <input type="text" dusk="akun-name" x-model="form.name" required placeholder="Contoh: Budi Santoso"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0B1E36]/20 focus:border-[#0B1E36]">
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Peran (Role)</label>
                            <select dusk="akun-role" x-model="form.role_id" required
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-slate-800 font-semibold focus:outline-none focus:ring-2 focus:ring-[#0B1E36]/20 focus:border-[#0B1E36]">
                                <option value="" disabled>-- Pilih Peran (Role) --</option>
                                <template x-for="r in roles" :key="r.role_id">
                                    <option :value="r.role_id" x-text="r.role_name + ' (' + r.domain + ')'"></option>
                                </template>
                            </select>
                            <p x-show="selectedRoleObj && selectedRoleObj.slug === 'kru-kapal'"
                                class="mt-1.5 text-[11px] text-sky-700 bg-sky-50 border border-sky-200 rounded-lg px-2.5 py-1.5">
                                Akun Kru Kapal otomatis terhubung/didaftarkan ke menu <strong>Data Kru</strong> (Staff Crewing) agar biodata &amp; dokumennya langsung dapat dilengkapi tanpa duplikasi ID.
                            </p>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Username Email</label>
                            <div class="flex items-center rounded-xl border border-slate-200 overflow-hidden focus-within:ring-2 focus-within:ring-[#0B1E36]/20 focus-within:border-[#0B1E36]">
                                <input type="text" dusk="akun-username" x-model="form.username" required placeholder="budi.santoso"
                                    class="flex-1 px-3.5 py-2.5 text-slate-800 focus:outline-none min-w-0">
                                <span class="px-3 py-2.5 bg-slate-100 text-slate-700 font-mono font-bold border-l border-slate-200 shrink-0"
                                    x-text="activeDomain"></span>
                            </div>
                            <p class="text-[11px] text-slate-500 mt-1">Email login: <strong class="text-slate-800" x-text="previewEmail"></strong></p>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Password Sementara</label>
                            <div class="flex items-center gap-2">
                                <input type="text" dusk="akun-password" x-model="form.temp_password" required minlength="8"
                                    pattern="(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{8,}"
                                    title="Minimal 8 karakter dengan huruf kapital, angka, dan karakter khusus"
                                    placeholder="Min. 8 karakter (kapital, angka, simbol)"
                                    class="flex-1 px-3.5 py-2.5 rounded-xl border border-slate-200 font-mono text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0B1E36]/20 focus:border-[#0B1E36]">
                                <button type="button" @click="generatePassword()"
                                    class="px-3 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold border border-slate-200 cursor-pointer shrink-0">
                                    Acak
                                </button>
                            </div>
                            <p class="text-[11px] text-slate-500 mt-1">Minimal 8 karakter, wajib memuat huruf kapital, angka, dan karakter khusus.</p>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                        <button type="button" @click="showCreateModal = false"
                            class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" dusk="btn-simpan-akun" :disabled="saving"
                            class="px-4 py-2 rounded-xl bg-[#0B1E36] hover:bg-[#162f52] text-white text-xs font-semibold cursor-pointer disabled:opacity-50">
                            <span x-text="saving ? 'Menyimpan...' : 'Simpan & Buat Akun'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
@endsection
