<?php

namespace Tests\Feature\Iterasi1\LintasRole;

use App\Models\CallingKru;
use App\Models\RiwayatMutasi;
use App\Models\Role;
use App\Models\User;
use Tests\Feature\Concerns\InteractsWithAndalanFeature;
use Tests\TestCase;

class NotifikasiWebLintasRoleTest extends TestCase
{
    use InteractsWithAndalanFeature;

    /**
     * Full cross-role web notification workflow across all 6 roles, including Kru "Fiyola" onboard alerts.
     */
    public function test_cross_role_web_notifications_for_all_roles_including_fiyola_onboard(): void
    {
        $roles = Role::pluck('role_id', 'slug');
        $superAdmin = User::where('email', 'superadmin@admin.andalan.co.id')->firstOrFail();
        $this->actingAs($superAdmin);

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Siti Staff',
            'role_id' => $roles['staff-crewing'],
            'username' => 'siti.notif',
            'temp_password' => 'Pass#1234',
        ])->assertStatus(201);

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Budi Manager',
            'role_id' => $roles['crewing-manager'],
            'username' => 'budi.notif',
            'temp_password' => 'Pass#1234',
        ])->assertStatus(201);

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Citra Executive',
            'role_id' => $roles['crewing-executive'],
            'username' => 'citra.notif',
            'temp_password' => 'Pass#1234',
        ])->assertStatus(201);

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Dewi Support',
            'role_id' => $roles['head-support'],
            'username' => 'dewi.notif',
            'temp_password' => 'Pass#1234',
        ])->assertStatus(201);

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Fiyola',
            'role_id' => $roles['kru-kapal'],
            'username' => 'fiyola',
            'temp_password' => 'Pass#1234',
        ])->assertStatus(201);

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Raka Baru',
            'role_id' => $roles['kru-kapal'],
            'username' => 'raka.baru',
            'temp_password' => 'Pass#1234',
        ])->assertStatus(201);

        $staff = User::where('email', 'siti.notif@staff.andalan.co.id')->firstOrFail();
        $manager = User::where('email', 'budi.notif@manager.andalan.co.id')->firstOrFail();
        $executive = User::where('email', 'citra.notif@executive.andalan.co.id')->firstOrFail();
        $headSupport = User::where('email', 'dewi.notif@support.andalan.co.id')->firstOrFail();
        $fiyola = User::where('email', 'fiyola@kru.andalan.co.id')->firstOrFail();
        $rakaBaru = User::where('email', 'raka.baru@kru.andalan.co.id')->firstOrFail();

        // Brand-new accounts start with 0 notifications
        $this->actingAs($rakaBaru)->getJson('/notifikasi')->assertOk()->assertJsonPath('unreadCount', 0);
        $this->actingAs($fiyola)->getJson('/notifikasi')->assertOk()->assertJsonPath('unreadCount', 0);

        // 1. Staff Crewing adds Kapal & Kru "Fiyola" (MCU near expiry -> triggers alert to Fiyola & Head Support)
        $this->actingAs($staff);
        $this->postJson('/staff-crewing/kapal', [
            'nama_kapal' => 'MV Andalan Nusantara',
            'kategori_kapal' => 'Container Vessel',
            'total_kru' => 18,
            'lokasi_kapal' => 'Pelabuhan Tanjung Priok',
            'status' => 'Sedang Berlayar',
        ])->assertStatus(201);

        $this->postJson('/staff-crewing/kru', [
            'nama_lengkap' => 'Fiyola',
            'posisi' => 'Chief Officer',
            'kontak' => '081299988877',
            'domisili' => 'Bandung',
            'sertif_nomor' => 'SRT-FIY-01',
            'sertif_exp' => now()->addYears(2)->toDateString(),
            'mcu_nomor' => 'MCU-FIY-01',
            'mcu_exp' => now()->addDays(15)->toDateString(),
            'seaman_book_nomor' => 'SB-FIY-01',
            'seaman_book_exp' => now()->addYears(3)->toDateString(),
        ])->assertStatus(201);

        $this->assertDatabaseHas('notifikasi', ['user_id' => $fiyola->id, 'judul' => 'Profil Pelaut Terdaftar']);
        $this->assertDatabaseHas('notifikasi', ['user_id' => $fiyola->id, 'judul' => 'Peringatan Dokumen MCU']);
        $this->assertDatabaseHas('notifikasi', ['user_id' => $headSupport->id, 'judul' => 'Peringatan MCU Kru']);

        // 2. Staff Crewing submits Plotting Roster for Fiyola -> notifies Crewing Manager & Fiyola
        $rosterRes = $this->postJson('/staff-crewing/roster', [
            'kapal' => 'MV Andalan Nusantara',
            'pelabuhan' => 'Pelabuhan Tanjung Priok',
            'tanggal' => now()->addDays(5)->toDateString(),
            'catatan' => 'Plotting perdana Fiyola.',
            'as_draft' => false,
            'crews' => [
                ['nama' => 'Fiyola', 'posisi' => 'Chief Officer'],
            ],
        ])->assertStatus(201);

        $ccId = $rosterRes->json('roster.id');
        $this->assertDatabaseHas('notifikasi', ['user_id' => $manager->id, 'judul' => 'Plotting Baru Perlu Review']);
        $this->assertDatabaseHas('notifikasi', ['user_id' => $fiyola->id, 'judul' => 'Anda Masuk Rencana Plotting']);

        // 3. Crewing Manager requests revision -> notifies Staff Crewing ONLY (not Executive!)
        $this->actingAs($manager);
        $this->postJson("/crewing-manager/review-plotting/{$ccId}/revise", [
            'catatan' => 'Mohon pastikan jadwal MCU terbaru dilampirkan.',
        ])->assertOk();

        $this->assertDatabaseHas('notifikasi', ['user_id' => $staff->id, 'judul' => 'Plotting Perlu Revisi']);
        $this->assertDatabaseMissing('notifikasi', ['user_id' => $executive->id, 'judul' => 'Plotting Disetujui, Siap Terbit SPM']);

        // 4. Staff Crewing updates revised plotting -> notifies Crewing Manager again
        $this->actingAs($staff);
        $this->putJson("/staff-crewing/roster/{$ccId}", [
            'kapal' => 'MV Andalan Nusantara',
            'pelabuhan' => 'Pelabuhan Tanjung Priok',
            'tanggal' => now()->addDays(5)->toDateString(),
            'catatan' => 'Sudah diperbaiki sesuai catatan Manager.',
            'edit_mode' => 'tambah',
            'crews' => [],
        ])->assertOk();
        $this->assertDatabaseHas('notifikasi', ['user_id' => $manager->id, 'judul' => 'Pembaruan Plotting Perlu Review']);

        // 5. Crewing Manager approves plotting -> notifies Executive, Staff, and Fiyola
        $this->actingAs($manager);
        $this->postJson("/crewing-manager/review-plotting/{$ccId}/approve", [
            'catatan' => 'Siap diproses SPM.',
        ])->assertOk();

        $this->assertDatabaseHas('notifikasi', ['user_id' => $executive->id, 'judul' => 'Plotting Disetujui, Siap Terbit SPM']);
        $this->assertDatabaseHas('notifikasi', ['user_id' => $staff->id, 'judul' => 'Pengajuan Plotting Disetujui']);
        $this->assertDatabaseHas('notifikasi', ['user_id' => $fiyola->id, 'judul' => 'Penugasan Plotting Disetujui']);

        // 6. Crewing Executive publishes SPM -> notifies Fiyola (Onboard!), Head Support, Staff, Manager, Super Admin
        $this->actingAs($executive);
        $this->postJson('/crewing-executive/surat-mutasi', [
            'ref_plotting' => $ccId,
            'nama_kapal' => 'MV Andalan Nusantara',
            'pelabuhan' => 'Pelabuhan Tanjung Priok',
            'no_surat' => '001/SPM-AML/CREW/XI/2026',
            'tgl_efektif' => now()->addDays(5)->toDateString(),
            'posisi_penandatangan' => 'Crewing Executive',
            'catatan' => 'Onboard sesuai jadwal.',
            'kru_list' => [
                ['namaOn' => 'Fiyola', 'posisiOn' => 'Chief Officer'],
            ],
        ])->assertStatus(201);

        $this->assertDatabaseHas('notifikasi', ['user_id' => $fiyola->id, 'judul' => 'Anda Dijadwalkan Onboard!']);
        $this->assertDatabaseHas('notifikasi', ['user_id' => $headSupport->id, 'judul' => 'Penugasan Kru Baru (SPM Terbit)']);
        $this->assertDatabaseHas('notifikasi', ['user_id' => $staff->id, 'judul' => 'Surat Perintah Mutasi Diterbitkan']);
        $this->assertDatabaseHas('notifikasi', ['user_id' => $manager->id, 'judul' => 'SPM Diterbitkan oleh Executive']);
        $this->assertDatabaseHas('notifikasi', ['user_id' => $superAdmin->id, 'judul' => 'Penerbitan Surat Mutasi Baru']);

        // 7. Crewing Executive updates Calling Kru -> notifies Fiyola & Head Support
        $mutasi = RiwayatMutasi::where('no_spm', '001/SPM-AML/CREW/XI/2026')->firstOrFail();
        $calling = CallingKru::where('mutasi_id', $mutasi->mutasi_id)->firstOrFail();

        $this->patchJson("/crewing-executive/calling-kru/{$calling->calling_id}", [
            'status_calling' => 'Terkonfirmasi Siap',
        ])->assertOk();

        $this->assertDatabaseHas('notifikasi', ['user_id' => $fiyola->id, 'judul' => 'Konfirmasi Onboard Tercatat']);
        $this->assertDatabaseHas('notifikasi', ['user_id' => $headSupport->id, 'judul' => 'Kru Terkonfirmasi Siap Onboard']);

        // 8. Fiyola uploads a new MCU document -> notifies Staff Crewing & Head Support
        $this->actingAs($fiyola);
        $this->postJson('/kru-kapal/dokumen-saya', [
            'jenis' => 'MCU',
            'nomor' => 'MCU-FIY-NEW',
            'expired' => now()->addYear()->toDateString(),
            'instansi' => 'RS Pelabuhan Jakarta',
        ])->assertStatus(201);

        $this->assertDatabaseHas('notifikasi', ['user_id' => $staff->id, 'judul' => 'Dokumen Baru Diunggah Kru']);
        $this->assertDatabaseHas('notifikasi', ['user_id' => $headSupport->id, 'judul' => 'Pembaruan Dokumen MCU Kru']);

        // 9. Self-service password reset -> notifies Super Admin
        $this->post('/logout');
        $this->post('/forgot-password', [
            'forgot_email' => 'raka.baru@kru.andalan.co.id',
            'new_password' => 'ResetBaru#2026',
            'new_password_confirmation' => 'ResetBaru#2026',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseHas('notifikasi', ['user_id' => $superAdmin->id, 'judul' => 'Reset Password Mandiri']);

        // 10. Notification API endpoints + isolation check
        $this->actingAs($fiyola);
        $this->get('/kru-kapal/dashboard')->assertOk()->assertSee('Anda Dijadwalkan Onboard!');

        $listRes = $this->getJson('/notifikasi')->assertOk();
        $initialUnread = $listRes->json('unreadCount');
        $this->assertGreaterThanOrEqual(5, $initialUnread);

        $firstNotifId = $listRes->json('items.0.id');

        // Unrelated user cannot read or delete Fiyola's notifications, and still has 0 notifications
        $this->actingAs($rakaBaru)->getJson('/notifikasi')->assertOk()->assertJsonPath('unreadCount', 0);
        $this->actingAs($rakaBaru)->patchJson("/notifikasi/{$firstNotifId}/read")->assertStatus(403);
        $this->actingAs($rakaBaru)->deleteJson("/notifikasi/{$firstNotifId}")->assertStatus(403);

        // Fiyola marks one read, marks all read, and deletes one
        $this->actingAs($fiyola);
        $this->patchJson("/notifikasi/{$firstNotifId}/read")
            ->assertOk()
            ->assertJsonPath('unreadCount', $initialUnread - 1);

        $this->patchJson('/notifikasi/read-all')
            ->assertOk()
            ->assertJsonPath('unreadCount', 0);

        $this->deleteJson("/notifikasi/{$firstNotifId}")->assertOk();
        $this->assertDatabaseMissing('notifikasi', ['notifikasi_id' => $firstNotifId]);
    }
}
