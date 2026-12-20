<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesRoleActor;
use App\Models\CrewChangeDetail;
use App\Models\DokumenKru;
use App\Models\Kapal;
use App\Models\Kru;
use App\Models\LogAktivitas;
use App\Models\Notifikasi;
use App\Models\Penempatan;
use App\Models\Posisi;
use App\Models\RiwayatMutasi;
use App\Models\Role;
use App\Models\User;
use App\Support\FormatTanggal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class SuperAdminController extends Controller
{
    use ResolvesRoleActor;

    public function dashboard(): View
    {
        $users = User::with('role')->latest('created_at')->take(5)->get()->map(fn(User $u) => [
            'id' => $u->id,
            'name' => $u->name,
            'email' => $u->email,
            'role' => $u->role?->role_name ?? '-',
            'status' => $u->status,
            'createdAt' => FormatTanggal::tanggal($u->created_at),
        ]);

        $logs = LogAktivitas::with('user.role')->latest('created_at')->take(5)->get()->map(fn(LogAktivitas $l) => [
            'id' => $l->log_id,
            'timestamp' => FormatTanggal::tanggalWaktu($l->created_at),
            'userName' => $l->user?->name ?? 'Sistem',
            'email' => $l->user?->email ?? '-',
            'role' => $l->user?->role?->role_name ?? '-',
            'activity' => $l->deskripsi ?: $l->aksi,
        ]);

        $kapalNames = Kapal::orderBy('nama_kapal')->pluck('nama_kapal')->implode(', ');
        $posisiNames = Posisi::orderBy('posisi_id')->pluck('nama_posisi')->implode(', ');

        $masterItems = [
            ['key' => 'kapal', 'title' => 'Data Kapal', 'count' => Kapal::count() . ' Kapal', 'desc' => $kapalNames ?: 'Belum ada data kapal terdaftar di database.'],
            ['key' => 'kru', 'title' => 'Data Kru', 'count' => Kru::count() . ' Orang', 'desc' => 'Daftar lengkap pelaut aktif, cadangan, dan riwayat penugasan armada.'],
            ['key' => 'posisi', 'title' => 'Data Posisi', 'count' => Posisi::count() . ' Posisi', 'desc' => $posisiNames ? ($posisiNames . '.') : 'Belum ada data posisi terdaftar.'],
            ['key' => 'dokumen', 'title' => 'Data Dokumen', 'count' => DokumenKru::count() . ' Dokumen', 'desc' => 'Dokumen legal pelaut: Sertifikat, Medical Check Up (MCU), dan Buku Pelaut.'],
            ['key' => 'mutasi', 'title' => 'Data Mutasi', 'count' => RiwayatMutasi::count() . ' Surat', 'desc' => 'Arsip Surat Perintah Mutasi (SPM) resmi penempatan dan pergantian kru.'],
            ['key' => 'penugasan', 'title' => 'Data Penugasan', 'count' => Penempatan::count() . ' Jadwal', 'desc' => 'Jadwal onboard, offboard, dan riwayat penempatan kru armada.'],
        ];

        return view('roles.super-admin.dashboard', [
            'totalUsers' => User::count(),
            'totalKapal' => Kapal::count(),
            'totalKru' => Kru::count(),
            'totalMaster' => count($masterItems),
            'recentUsers' => $users,
            'recentLogs' => $logs,
            'masterItems' => $masterItems,
        ]);
    }

    public function users(): View
    {
        $users = User::with('role')->latest('created_at')->get()->map(fn(User $u) => [
            'id' => $u->id,
            'name' => $u->name,
            'username' => $u->username,
            'email' => $u->email,
            'role' => $u->role?->role_name ?? '-',
            'roleSlug' => $u->role?->slug ?? '',
            'status' => $u->status,
            'lastLogin' => $u->last_login ? FormatTanggal::tanggalWaktu($u->last_login) : 'Belum pernah login',
            'createdAt' => FormatTanggal::tanggal($u->created_at),
        ]);

        $assignableRoles = Role::where('slug', '!=', 'super-admin')->get()->map(fn(Role $r) => [
            'role_id' => $r->role_id,
            'role_name' => $r->role_name,
            'slug' => $r->slug,
            'domain' => $r->domainSuffix(),
        ]);

        return view('roles.super-admin.manajemen-pengguna', [
            'initialUsers' => $users,
            'assignableRoles' => $assignableRoles,
        ]);
    }

    public function storeUser(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'role_id' => ['required', 'integer', 'exists:roles,role_id'],
            'username' => ['required', 'string', 'max:60', 'regex:/^[a-zA-Z0-9._-]+$/'],
            'temp_password' => ['required', 'string', 'min:8', 'regex:/^(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{8,}$/'],
        ], [
            'temp_password.min' => 'Password minimal harus terdiri dari 8 karakter.',
            'temp_password.regex' => 'Password harus minimal 8 karakter dan mengandung huruf kapital, angka, serta karakter khusus.',
        ]);

        $role = Role::findOrFail($validated['role_id']);
        if ($role->slug === 'super-admin') {
            return response()->json(['ok' => false, 'message' => 'Akun Super Admin hanya boleh 1 akun utama.'], 422);
        }

        $cleanUsername = strtolower(trim($validated['username']));
        $fullEmail = $cleanUsername . $role->domainSuffix();

        if (User::whereRaw('LOWER(email) = ?', [$fullEmail])->exists()) {
            return response()->json(['ok' => false, 'message' => "Email {$fullEmail} sudah terdaftar."], 422);
        }

        if (User::whereRaw('LOWER(username) = ?', [$cleanUsername])->exists()) {
            return response()->json(['ok' => false, 'message' => "Username {$cleanUsername} sudah digunakan."], 422);
        }

        $linkedKruId = null;
        $autoCreatedKru = false;

        $user = DB::transaction(function () use ($role, $cleanUsername, $validated, $fullEmail, &$linkedKruId, &$autoCreatedKru) {
            $user = User::create([
                'role_id' => $role->role_id,
                'username' => $cleanUsername,
                'name' => Kru::cleanDisplayName($validated['name']),
                'email' => $fullEmail,
                'password' => Hash::make($validated['temp_password']),
                'status' => 'Aktif',
            ]);

            if ($role->slug === 'kru-kapal') {
                $linkedKru = Kru::findUnlinkedForUser($user, ['penempatanAktif.kapal', 'penempatanAktif.posisi']);

                if ($linkedKru) {
                    $linkedKru->update(['user_id' => $user->id, 'email' => $fullEmail]);
                    $linkedKruId = $linkedKru->kru_id;
                    if ($linkedKru->penempatanAktif) {
                        $aktif = $linkedKru->penempatanAktif;
                        Notifikasi::sendToUser(
                            $user->id,
                            'Penugasan Onboard Aktif',
                            'Anda terdaftar bertugas Onboard di kapal ' . ($aktif->kapal?->nama_kapal ?? '-') . ' sebagai ' . ($aktif->posisi?->nama_posisi ?? '-') . ' mulai ' . FormatTanggal::tanggal($aktif->tanggal_onboard) . '.',
                            'onboard',
                            '/kru-kapal/jadwal-penugasan'
                        );
                    } else {
                        $pendingDetail = CrewChangeDetail::with(['crewChange.kapal', 'posisi'])
                            ->where('kru_naik_id', $linkedKru->kru_id)
                            ->whereHas('crewChange', fn($q) => $q->whereIn('status_crew_change', ['Menunggu Review', 'Disetujui Manager']))
                            ->latest('detail_id')
                            ->first();

                        if ($pendingDetail && $pendingDetail->crewChange) {
                            $cc = $pendingDetail->crewChange;
                            $kapalNama = $cc->kapal?->nama_kapal ?? '-';
                            $posisiNama = $pendingDetail->posisi?->nama_posisi ?? '-';
                            $tglStr = FormatTanggal::tanggal($cc->tanggal_rencana);
                            Notifikasi::sendToUser(
                                $user->id,
                                $cc->status_crew_change === 'Disetujui Manager' ? 'Penugasan Plotting Disetujui' : 'Anda Masuk Rencana Plotting',
                                "Anda terjadwal pada plotting {$cc->cc_id} di kapal {$kapalNama} sebagai {$posisiNama} pada {$tglStr} (Status: {$cc->status_crew_change}).",
                                'plotting',
                                '/kru-kapal/jadwal-penugasan'
                            );
                        }
                    }
                } else {
                    // Otomatis buat data dasar di master Data Kru agar langsung terlihat oleh Staff Crewing untuk dilengkapi
                    $defaultPosisi = Posisi::where('kode_posisi', 'AB')->first() ?? Posisi::first();
                    if ($defaultPosisi) {
                        $newKru = Kru::create([
                            'kru_id' => Kru::generateNextKruId(),
                            'user_id' => $user->id,
                            'nik' => Kru::generateUniqueNik(),
                            'nama_lengkap' => $user->name,
                            'posisi_id' => $defaultPosisi->posisi_id,
                            'jenis_kelamin' => 'L',
                            'email' => $fullEmail,
                            'status_kru' => 'Offboard',
                        ]);
                        $linkedKruId = $newKru->kru_id;
                        $autoCreatedKru = true;
                    }
                }
            }

            return $user;
        });

        $actor = $this->resolveActor('super-admin');
        $this->logActivity(
            $actor,
            'CREATE_USER',
            'user',
            (string) $user->id,
            "Membuat akun baru {$user->name} ({$role->role_name}) dengan email {$user->email}" . ($linkedKruId ? " [Terhubung Data Kru: {$linkedKruId}]" : '')
        );

        $successMessage = "Akun {$user->name} berhasil dibuat dan siap digunakan untuk login.";
        if ($role->slug === 'kru-kapal' && $linkedKruId) {
            $successMessage = $autoCreatedKru
                ? "Akun {$user->name} berhasil dibuat dan otomatis didaftarkan ke Data Kru ({$linkedKruId}). Staff Crewing dapat melengkapi jabatan & dokumennya."
                : "Akun {$user->name} berhasil dibuat dan otomatis terhubung dengan Data Kru ({$linkedKruId}).";
        }

        return response()->json([
            'ok' => true,
            'message' => $successMessage,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'email' => $user->email,
                'role' => $role->role_name,
                'roleSlug' => $role->slug,
                'status' => $user->status,
                'lastLogin' => 'Belum pernah login',
                'createdAt' => FormatTanggal::tanggal($user->created_at),
                'tempPassword' => $validated['temp_password'],
                'kruId' => $linkedKruId,
            ],
        ], 201);
    }

    public function toggleUserStatus(User $user): JsonResponse
    {
        $user->load('role');
        if ($user->role?->slug === 'super-admin') {
            return response()->json(['ok' => false, 'message' => 'Akun Super Admin utama tidak dapat dinonaktifkan.'], 403);
        }

        $nextStatus = $user->status === 'Aktif' ? 'Non-Aktif' : 'Aktif';
        $user->update(['status' => $nextStatus]);

        $actor = $this->resolveActor('super-admin');
        $actionLabel = $nextStatus === 'Non-Aktif' ? 'Menonaktifkan' : 'Mengaktifkan';
        $this->logActivity(
            $actor,
            'TOGGLE_USER_STATUS',
            'user',
            (string) $user->id,
            "{$actionLabel} akun {$user->name} ({$user->role?->role_name})"
        );

        return response()->json([
            'ok' => true,
            'status' => $nextStatus,
            'message' => "Akun {$user->name} sekarang {$nextStatus}.",
        ]);
    }

    public function destroyUser(User $user): JsonResponse
    {
        $user->load('role');
        if ($user->role?->slug === 'super-admin') {
            return response()->json(['ok' => false, 'message' => 'Akun Super Admin utama tidak dapat dihapus.'], 403);
        }

        $name = $user->name;
        $roleName = $user->role?->role_name ?? '-';
        $id = (string) $user->id;

        $actor = $this->resolveActor('super-admin');
        $user->delete();

        $this->logActivity(
            $actor,
            'DELETE_USER',
            'user',
            $id,
            "Menghapus akun {$name} ({$roleName})"
        );

        return response()->json([
            'ok' => true,
            'message' => "Akun {$name} berhasil dihapus.",
        ]);
    }

    public function logs(): View
    {
        $today = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();

        $logs = LogAktivitas::with('user.role')
            ->latest('created_at')
            ->limit(250)
            ->get()
            ->map(function (LogAktivitas $l) use ($today, $yesterday) {
                $dateStr = $l->created_at?->toDateString();
                $dateGroup = $dateStr === $today ? 'Hari Ini' : ($dateStr === $yesterday ? 'Kemarin' : 'Sebelumnya');

                return [
                    'id' => $l->log_id,
                    'timestamp' => FormatTanggal::tanggalWaktu($l->created_at),
                    'dateGroup' => $dateGroup,
                    'userName' => $l->user?->name ?? 'Sistem',
                    'email' => $l->user?->email ?? '-',
                    'role' => $l->user?->role?->role_name ?? '-',
                    'aksi' => $l->aksi,
                    'modul' => $l->modul,
                    'activity' => $l->deskripsi ?: $l->aksi,
                ];
            });

        return view('roles.super-admin.log-aktivitas', [
            'initialLogs' => $logs,
            'roleCount' => Role::count(),
        ]);
    }
}
