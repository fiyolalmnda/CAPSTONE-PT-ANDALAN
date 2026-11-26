<script>
window.ANDALAN_ROLE_CONFIG = {
    'Super Admin': {
        domain: '@admin.andalan.co.id',
        route: '/super-admin/dashboard',
        badge: 'bg-indigo-50 text-indigo-700 border-indigo-200'
    },
    'Staff Crewing': {
        domain: '@staff.andalan.co.id',
        route: '/staff-crewing/dashboard',
        badge: 'bg-purple-50 text-purple-700 border-purple-200'
    },
    'Crewing Manager': {
        domain: '@manager.andalan.co.id',
        route: '/crewing-manager/dashboard',
        badge: 'bg-sky-50 text-sky-700 border-sky-200'
    },
    'Crewing Executive': {
        domain: '@executive.andalan.co.id',
        route: '/crewing-executive/dashboard',
        badge: 'bg-emerald-50 text-emerald-700 border-emerald-200'
    },
    'Head of Support Service': {
        domain: '@support.andalan.co.id',
        route: '/head-support/dashboard',
        badge: 'bg-amber-50 text-amber-700 border-amber-200'
    },
    'Kru Kapal': {
        domain: '@kru.andalan.co.id',
        route: '/kru-kapal/dashboard',
        badge: 'bg-blue-50 text-blue-700 border-blue-200'
    }
};

window.ANDALAN_STORE = {
    USERS_KEY: 'pt_andalan_users_v1',
    LOGS_KEY: 'pt_andalan_activity_logs_v1',

    defaultUsers() {
        return [
            { id: 1, name: 'Siti Rahmawati', email: 'superadmin@admin.andalan.co.id', role: 'Super Admin', tempPassword: 'Admin#2026', status: 'Aktif', createdAt: '10 November 2026' },
            { id: 2, name: 'Capt. Hendra Gunawan', email: 'hendra.gunawan@manager.andalan.co.id', role: 'Crewing Manager', tempPassword: 'Mgr#2026', status: 'Aktif', createdAt: '11 November 2026' },
            { id: 3, name: 'Andi Saputra', email: 'andi.saputra@staff.andalan.co.id', role: 'Staff Crewing', tempPassword: 'Staff#2026', status: 'Aktif', createdAt: '12 November 2026' },
            { id: 4, name: 'Ir. Budi Hartono', email: 'budi.hartono@executive.andalan.co.id', role: 'Crewing Executive', tempPassword: 'Exec#2026', status: 'Aktif', createdAt: '12 November 2026' },
            { id: 5, name: 'Rina Amelia', email: 'rina.amelia@support.andalan.co.id', role: 'Head of Support Service', tempPassword: 'Supp#2026', status: 'Aktif', createdAt: '13 November 2026' },
            { id: 6, name: 'Ahmad Fauzan', email: 'ahmad.fauzan@kru.andalan.co.id', role: 'Kru Kapal', tempPassword: 'Kru#2026', status: 'Aktif', createdAt: '14 November 2026' },
            { id: 7, name: 'Dewi Kartika', email: 'dewi.kartika@staff.andalan.co.id', role: 'Staff Crewing', tempPassword: 'Staff#881', status: 'Aktif', createdAt: '14 November 2026' },
            { id: 8, name: 'Fajar Nugroho', email: 'fajar.nugroho@staff.andalan.co.id', role: 'Staff Crewing', tempPassword: 'Staff#442', status: 'Aktif', createdAt: '15 November 2026' },
            { id: 9, name: 'Bagus Prakoso', email: 'bagus.prakoso@manager.andalan.co.id', role: 'Crewing Manager', tempPassword: 'Mgr#904', status: 'Aktif', createdAt: '15 November 2026' },
            { id: 10, name: 'Agus Wijaya', email: 'agus.wijaya@kru.andalan.co.id', role: 'Kru Kapal', tempPassword: 'Kru#102', status: 'Aktif', createdAt: '16 November 2026' },
            { id: 11, name: 'Dedi Kurniawan', email: 'dedi.kurniawan@kru.andalan.co.id', role: 'Kru Kapal', tempPassword: 'Kru#103', status: 'Aktif', createdAt: '17 November 2026' },
            { id: 12, name: 'Yanto Suroso', email: 'yanto.suroso@kru.andalan.co.id', role: 'Kru Kapal', tempPassword: 'Kru#104', status: 'Aktif', createdAt: '18 November 2026' },
            { id: 13, name: 'Rudi Hartono', email: 'rudi.hartono@kru.andalan.co.id', role: 'Kru Kapal', tempPassword: 'Kru#105', status: 'Aktif', createdAt: '19 November 2026' },
            { id: 14, name: 'Eko Prasetyo', email: 'eko.prasetyo@kru.andalan.co.id', role: 'Kru Kapal', tempPassword: 'Kru#106', status: 'Aktif', createdAt: '20 November 2026' },
            { id: 15, name: 'Rizky Hidayat', email: 'rizky.hidayat@kru.andalan.co.id', role: 'Kru Kapal', tempPassword: 'Kru#107', status: 'Aktif', createdAt: '21 November 2026' },
            { id: 16, name: 'Hendra Wijaya', email: 'hendra.wijaya@kru.andalan.co.id', role: 'Kru Kapal', tempPassword: 'Kru#108', status: 'Nonaktif', createdAt: '22 November 2026' },
            { id: 17, name: 'Slamet Riyadi', email: 'slamet.riyadi@kru.andalan.co.id', role: 'Kru Kapal', tempPassword: 'Kru#109', status: 'Aktif', createdAt: '23 November 2026' },
            { id: 18, name: 'Nazwa Yunia', email: 'nazwa.yunia@kru.andalan.co.id', role: 'Kru Kapal', tempPassword: 'Kru#110', status: 'Aktif', createdAt: '24 November 2026' }
        ];
    },

    defaultLogs() {
        return [
            { id: 1, timestamp: '26 November 2026, 10:24 WIB', dateGroup: 'Hari Ini', userName: 'Andi Saputra', email: 'andi.saputra@staff.andalan.co.id', role: 'Staff Crewing', activity: 'Menambahkan draf plotting penempatan kru pada MV Baruna Jaya' },
            { id: 2, timestamp: '26 November 2026, 09:47 WIB', dateGroup: 'Hari Ini', userName: 'Capt. Hendra Gunawan', email: 'hendra.gunawan@manager.andalan.co.id', role: 'Crewing Manager', activity: 'Menyetujui pengajuan draf plotting kru DRF-2026-091' },
            { id: 3, timestamp: '26 November 2026, 09:15 WIB', dateGroup: 'Hari Ini', userName: 'Ir. Budi Hartono', email: 'budi.hartono@executive.andalan.co.id', role: 'Crewing Executive', activity: 'Menerbitkan Surat Mutasi resmi nomor SM-2026-042 untuk Chief Officer' },
            { id: 4, timestamp: '26 November 2026, 08:30 WIB', dateGroup: 'Hari Ini', userName: 'Rina Amelia', email: 'rina.amelia@support.andalan.co.id', role: 'Head of Support Service', activity: 'Memperbarui status monitoring penugasan dan jadwal offboard kru MV Samudra Raya' },
            { id: 5, timestamp: '25 November 2026, 16:30 WIB', dateGroup: 'Kemarin', userName: 'Ahmad Fauzan', email: 'ahmad.fauzan@kru.andalan.co.id', role: 'Kru Kapal', activity: 'Mengunggah pembaruan dokumen sertifikat BST dan MCU pelaut' },
            { id: 6, timestamp: '25 November 2026, 14:12 WIB', dateGroup: 'Kemarin', userName: 'Siti Rahmawati', email: 'superadmin@admin.andalan.co.id', role: 'Super Admin', activity: 'Menambahkan akun pengguna baru untuk peran Kru Kapal' },
            { id: 7, timestamp: '25 November 2026, 11:05 WIB', dateGroup: 'Kemarin', userName: 'Dewi Kartika', email: 'dewi.kartika@staff.andalan.co.id', role: 'Staff Crewing', activity: 'Mengubah data masa berlaku dokumen sertifikat kru' },
            { id: 8, timestamp: '24 November 2026, 15:40 WIB', dateGroup: 'Sebelumnya', userName: 'Capt. Hendra Gunawan', email: 'hendra.gunawan@manager.andalan.co.id', role: 'Crewing Manager', activity: 'Meminta revisi draf plotting DRF-2026-089 dengan catatan kelengkapan BST' }
        ];
    },

    getUsers() {
        try {
            const raw = localStorage.getItem(this.USERS_KEY);
            if (!raw) {
                const seeded = this.defaultUsers();
                localStorage.setItem(this.USERS_KEY, JSON.stringify(seeded));
                return seeded;
            }
            const parsed = JSON.parse(raw);
            let changed = false;
            parsed.forEach(u => {
                if (u.role === 'Super Admin' && u.email !== 'superadmin@admin.andalan.co.id') {
                    u.email = 'superadmin@admin.andalan.co.id';
                    changed = true;
                }
            });
            if (changed) localStorage.setItem(this.USERS_KEY, JSON.stringify(parsed));
            return parsed;
        } catch (e) {
            return this.defaultUsers();
        }
    },

    saveUsers(users) {
        try {
            localStorage.setItem(this.USERS_KEY, JSON.stringify(users));
        } catch (e) {}
    },

    getLogs() {
        try {
            const raw = localStorage.getItem(this.LOGS_KEY);
            if (!raw) {
                const seeded = this.defaultLogs();
                localStorage.setItem(this.LOGS_KEY, JSON.stringify(seeded));
                return seeded;
            }
            return JSON.parse(raw);
        } catch (e) {
            return this.defaultLogs();
        }
    },

    saveLogs(logs) {
        try {
            localStorage.setItem(this.LOGS_KEY, JSON.stringify(logs));
        } catch (e) {}
    },

    formatNow() {
        const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        const now = new Date();
        const dd = String(now.getDate()).padStart(2, '0');
        const mm = months[now.getMonth()];
        const yyyy = now.getFullYear();
        const hh = String(now.getHours()).padStart(2, '0');
        const min = String(now.getMinutes()).padStart(2, '0');
        return `${dd} ${mm} ${yyyy}, ${hh}:${min} WIB`;
    },

    addLog(role, userName, email, activity) {
        const logs = this.getLogs();
        const nextId = logs.length ? Math.max(...logs.map(l => l.id)) + 1 : 1;
        logs.unshift({
            id: nextId,
            timestamp: this.formatNow(),
            dateGroup: 'Hari Ini',
            userName: userName,
            email: email,
            role: role,
            activity: activity
        });
        this.saveLogs(logs);
        return logs;
    },

    authenticate(email, password) {
        const users = this.getUsers();
        const normalizedEmail = (email || '').trim().toLowerCase();
        const user = users.find(u => (u.email || '').toLowerCase() === normalizedEmail);
        if (!user) {
            return {
                ok: false,
                message: 'Akun belum terdaftar. Semua akun dibuat oleh Super Admin, silakan hubungi Admin terlebih dahulu.'
            };
        }
        if (user.status !== 'Aktif') {
            return {
                ok: false,
                message: 'Akun Anda sedang dinonaktifkan oleh Super Admin. Silakan hubungi Admin untuk aktivasi kembali.'
            };
        }
        if ((password || '') !== (user.tempPassword || '')) {
            return {
                ok: false,
                message: 'Password salah. Gunakan password sementara yang diberikan oleh Super Admin.'
            };
        }
        const cfg = window.ANDALAN_ROLE_CONFIG[user.role] || { route: '/dashboard' };
        this.addLog(user.role, user.name, user.email, `Berhasil masuk ke sistem (${user.role})`);
        return {
            ok: true,
            user: user,
            redirect: cfg.route
        };
    }
};
</script>
