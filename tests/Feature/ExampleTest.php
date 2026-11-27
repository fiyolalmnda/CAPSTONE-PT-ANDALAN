<?php

namespace Tests\Feature;

use App\Models\CallingKru;
use App\Models\Kapal;
use App\Models\Kru;
use App\Models\LogAktivitas;
use App\Models\Notifikasi;
use App\Models\Penempatan;
use App\Models\Posisi;
use App\Models\RiwayatMutasi;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /**
     * Master reference data only: 6 roles, exact 13 posisi, 1 Super Admin, 0 operational dummy rows.
     */
    public function test_fresh_database_contains_only_master_reference_and_super_admin(): void
    {
        $this->assertEquals(6, Role::count());
        $this->assertEquals(13, Posisi::count());
        $this->assertEquals(1, User::count());
        $this->assertEquals(0, Kapal::count());
        $this->assertEquals(0, Kru::count());
        $this->assertEquals(0, Penempatan::count());

        $expectedPosisi = [
            'Nahkoda',
            'Chief Officer',
            'Second Officer',
            'Chief Engineer',
            'Second Engineer',
            'Third Engineer',
            'Bosun',
            'Able Seaman',
            'Oiler',
            'Chef',
            'Mess Man',
            'Cadet Deck',
            'Cadet Engine',
        ];
        $this->assertEquals($expectedPosisi, Posisi::orderBy('posisi_id')->pluck('nama_posisi')->all());
        $this->assertDatabaseHas('users', [
            'email' => 'superadmin@admin.andalan.co.id',
            'status' => 'Aktif',
        ]);
    }

    /**
     * All pages render cleanly even when operational tables are completely empty.
     */
    public function test_all_pages_render_cleanly_on_empty_operational_database(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('PT ANDALAN');
        $this->get('/login')->assertStatus(200)->assertSee('Selamat datang kembali');
        $this->get('/register')->assertStatus(404);

        // Staff Crewing
        $this->get('/staff-crewing/dashboard')->assertStatus(200)->assertSee('Dashboard Staff Crewing');
        $this->get('/staff-crewing/kru')->assertStatus(200)->assertSee('Data Kru Kapal');
        $this->get('/staff-crewing/kapal')->assertStatus(200)->assertSee('Data Armada Kapal');
        $this->get('/staff-crewing/dokumen')->assertStatus(200)->assertSee('Dokumen');
        $this->get('/staff-crewing/roster')->assertStatus(200)->assertSee('Plotting Roster');

        // Crewing Manager
        $this->get('/crewing-manager/dashboard')->assertStatus(200)->assertSee('Dashboard Crewing Manager');
        $this->get('/crewing-manager/review-plotting')->assertStatus(200)->assertSee('Review Plotting Roster');
        $this->get('/crewing-manager/riwayat-review')->assertStatus(200)->assertSee('Riwayat Review Manager');

        // Kru Kapal
        $this->get('/kru-kapal/dashboard')->assertStatus(200)->assertSee('Dashboard Kru Kapal');
        $this->get('/kru-kapal/jadwal-penugasan')->assertStatus(200)->assertSee('Jadwal Penugasan');
        $this->get('/kru-kapal/dokumen-saya')->assertStatus(200)->assertSee('Dokumen');
        $this->get('/kru-kapal/profil-pelaut')->assertStatus(200)->assertSee('Profil');

        // Crewing Executive (Surat Mutasi must start empty except auto Nomor Surat)
        $this->get('/crewing-executive/dashboard')->assertStatus(200)->assertSee('Dashboard Crewing Executive');
        $this->get('/crewing-executive/plotting-kru')->assertStatus(200)->assertSee('Informasi Plotting Kru Kapal');
        $this->get('/crewing-executive/surat-mutasi')
            ->assertStatus(200)
            ->assertSee('Pembuatan Surat Mutasi Kru')
            ->assertSee('001/SPM-AML/CREW/')
            ->assertDontSee('Ir. Budi Hartono');
        $this->get('/crewing-executive/calling-kru')->assertStatus(200)->assertSee('Pemanggilan Kru');
        $this->get('/crewing-executive/riwayat-mutasi')->assertStatus(200)->assertSee('Riwayat & Arsip Surat Mutasi');

        // Super Admin
        $this->get('/super-admin/dashboard')->assertStatus(200)->assertSee('Dashboard Super Admin');
        $this->get('/super-admin/manajemen-pengguna')->assertStatus(200)->assertSee('Manajemen Pengguna');
        $this->get('/super-admin/log-aktivitas')->assertStatus(200)->assertSee('Log Aktivitas');

        // Head of Support Service
        $this->get('/head-support/dashboard')->assertStatus(200)->assertSee('Dashboard Head of Support Service');
        $this->get('/head-support/monitoring-mcu')->assertStatus(200)->assertSee('Monitoring Penugasan Kru');
    }

    /**
     * Brand new Kru Kapal account starts with ZERO personal schedule, ZERO documents, and own profile only.
     */
    public function test_newly_created_kru_kapal_account_has_empty_personal_data(): void
    {
        $kruRole = Role::where('slug', 'kru-kapal')->firstOrFail();

        $res = $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Raka Pratama',
            'role_id' => $kruRole->role_id,
            'username' => 'raka.pratama',
            'temp_password' => 'KruBaru#2026',
        ])->assertStatus(201);

        $this->post('/login', [
            'email' => 'raka.pratama@kru.andalan.co.id',
            'password' => 'KruBaru#2026',
        ])->assertRedirect(route('kru-kapal.dashboard'));

        $this->get('/kru-kapal/dashboard')
            ->assertStatus(200)
            ->assertSee('Halo, Raka Pratama')
            ->assertSee('Belum Ada Penugasan')
            ->assertDontSee('Ahmad Fauzan');

        $this->get('/kru-kapal/profil-pelaut')
            ->assertStatus(200)
            ->assertSee('Raka Pratama')
            ->assertSee('raka.pratama@kru.andalan.co.id')
            ->assertDontSee('Ahmad Fauzan');

        // Self-service password reset
        $this->post('/logout');
        $this->post('/forgot-password', [
            'forgot_email' => 'raka.pratama@kru.andalan.co.id',
            'new_password' => 'PasswordBaru#99',
            'new_password_confirmation' => 'PasswordBaru#99',
        ])->assertRedirect(route('login'))->assertSessionHas('success');

        $user = User::where('email', 'raka.pratama@kru.andalan.co.id')->firstOrFail();
        $this->assertTrue(Hash::check('PasswordBaru#99', $user->password));

        // Kru Kapal can upload one of the 3 allowed document types (Sertifikat, MCU, Buku Pelaut)
        $this->actingAs($user);
        $docRes = $this->postJson('/kru-kapal/dokumen-saya', [
            'jenis' => 'Sertifikat',
            'nomor' => 'SRT-2026-001',
            'expired' => '2028-12-31',
            'instansi' => 'BP3IP Jakarta',
        ])->assertStatus(201);

        $docId = $docRes->json('doc.id');
        $this->assertDatabaseHas('dokumen_kru', [
            'dokumen_id' => $docId,
            'jenis_dokumen' => 'Sertifikat',
            'nomor_dokumen' => 'SRT-2026-001',
        ]);

        $this->putJson("/kru-kapal/dokumen-saya/{$docId}", [
            'jenis' => 'MCU',
            'nomor' => 'MCU-2026-001',
            'expired' => '2028-06-30',
            'instansi' => 'RS Pelabuhan',
        ])->assertStatus(200);

        $this->deleteJson("/kru-kapal/dokumen-saya/{$docId}")->assertStatus(200);
        $this->assertDatabaseMissing('dokumen_kru', ['dokumen_id' => $docId]);
    }

    /**
     * Full cross-role sync from zero data:
     * Super Admin creates accounts -> Staff adds Kapal & Kru & Roster ->
     * New Kapal appears in Roster & all other roles -> Manager approves ->
     * Executive issues SPM & calls WA -> Head of Support & Kru Kapal see live onboard placement.
     */
    public function test_full_cross_role_synchronization_from_zero_data(): void
    {
        // 1. Super Admin creates Staff, Manager, Executive, Head Support, and Kru accounts
        $roles = Role::pluck('role_id', 'slug');
        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Siti Staff',
            'role_id' => $roles['staff-crewing'],
            'username' => 'siti.staff',
            'temp_password' => 'Pass#1234',
        ])->assertStatus(201);

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Budi Manager',
            'role_id' => $roles['crewing-manager'],
            'username' => 'budi.manager',
            'temp_password' => 'Pass#1234',
        ])->assertStatus(201);

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Citra Executive',
            'role_id' => $roles['crewing-executive'],
            'username' => 'citra.exec',
            'temp_password' => 'Pass#1234',
        ])->assertStatus(201);

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Hendra Pelaut',
            'role_id' => $roles['kru-kapal'],
            'username' => 'hendra.pelaut',
            'temp_password' => 'Pass#1234',
        ])->assertStatus(201);

        // 2. Staff Crewing adds a brand-new Kapal
        $staffUser = User::where('email', 'siti.staff@staff.andalan.co.id')->firstOrFail();
        $this->actingAs($staffUser);

        $this->postJson('/staff-crewing/kapal', [
            'nama_kapal' => 'MV Andalan Baru',
            'kategori_kapal' => 'Container Vessel',
            'total_kru' => 20,
            'lokasi_kapal' => 'Pelabuhan Tanjung Priok',
            'status' => 'Sedang Berlayar',
        ])->assertStatus(201);

        // Immediately visible in Plotting Roster, Manager, Executive, Head Support, and Super Admin!
        $this->get('/staff-crewing/roster')->assertStatus(200)->assertSee('MV Andalan Baru');
        $this->get('/staff-crewing/dashboard')->assertStatus(200)->assertSee('MV Andalan Baru');
        $this->get('/crewing-manager/dashboard')->assertStatus(200)->assertSee('MV Andalan Baru');
        $this->get('/crewing-executive/surat-mutasi')->assertStatus(200)->assertSee('MV Andalan Baru');
        $this->get('/head-support/dashboard')->assertStatus(200)->assertSee('MV Andalan Baru');
        $this->get('/super-admin/dashboard')->assertStatus(200)->assertSee('MV Andalan Baru');

        // 3. Staff Crewing adds a brand-new Kru (auto-linked to hendra.pelaut@kru.andalan.co.id by name!)
        $this->postJson('/staff-crewing/kru', [
            'nama_lengkap' => 'Hendra Pelaut',
            'posisi' => 'Chief Officer',
            'kontak' => '081234567890',
            'domisili' => 'Surabaya',
            'sertif_nomor' => 'SRT-8801',
            'sertif_exp' => '2028-10-10',
            'mcu_nomor' => 'MCU-8801',
            'mcu_exp' => '2028-08-10',
            'seaman_book_nomor' => 'SB-8801',
            'seaman_book_exp' => '2029-01-10',
        ])->assertStatus(201);

        $this->assertDatabaseHas('dokumen_kru', ['jenis_dokumen' => 'Sertifikat', 'nomor_dokumen' => 'SRT-8801']);
        $this->assertDatabaseHas('dokumen_kru', ['jenis_dokumen' => 'MCU', 'nomor_dokumen' => 'MCU-8801']);
        $this->assertDatabaseHas('dokumen_kru', ['jenis_dokumen' => 'Buku Pelaut', 'nomor_dokumen' => 'SB-8801']);

        // 4. Staff Crewing creates a Plotting Roster for the newly added Kapal & Kru
        $rosterRes = $this->postJson('/staff-crewing/roster', [
            'kapal' => 'MV Andalan Baru',
            'pelabuhan' => 'Pelabuhan Tanjung Priok',
            'tanggal' => '2026-12-15',
            'catatan' => 'Formasi perdana.',
            'as_draft' => false,
            'crews' => [
                ['nama' => 'Hendra Pelaut', 'posisi' => 'Chief Officer'],
            ],
        ])->assertStatus(201);

        $ccId = $rosterRes->json('roster.id');

        // 5. Crewing Manager approves the plotting
        $mgrUser = User::where('email', 'budi.manager@manager.andalan.co.id')->firstOrFail();
        $this->actingAs($mgrUser);
        $this->postJson("/crewing-manager/review-plotting/{$ccId}/approve", [
            'catatan' => 'Dokumen lengkap, disetujui.',
        ])->assertStatus(200);

        // 6. Crewing Executive publishes SPM -> automatically creates riwayat_mutasi, calling_kru, and penempatan
        $execUser = User::where('email', 'citra.exec@executive.andalan.co.id')->firstOrFail();
        $this->actingAs($execUser);
        $this->postJson('/crewing-executive/surat-mutasi', [
            'ref_plotting' => $ccId,
            'nama_kapal' => 'MV Andalan Baru',
            'pelabuhan' => 'Pelabuhan Tanjung Priok',
            'no_surat' => '001/SPM-AML/CREW/XII/2026',
            'tgl_efektif' => '2026-12-15',
            'posisi_penandatangan' => 'Crewing Executive',
            'catatan' => 'Siap onboard.',
            'kru_list' => [
                ['namaOn' => 'Hendra Pelaut', 'posisiOn' => 'Chief Officer'],
            ],
        ])->assertStatus(201);

        $mutasi = RiwayatMutasi::where('no_spm', '001/SPM-AML/CREW/XII/2026')->firstOrFail();
        $calling = CallingKru::where('mutasi_id', $mutasi->mutasi_id)->firstOrFail();

        $this->patchJson("/crewing-executive/calling-kru/{$calling->calling_id}", [
            'status_calling' => 'Terkonfirmasi Siap',
        ])->assertStatus(200);

        // 7. Head of Support immediately sees Hendra Pelaut onboard on MV Andalan Baru
        $this->get('/head-support/monitoring-mcu')
            ->assertStatus(200)
            ->assertSee('Hendra Pelaut')
            ->assertSee('MV Andalan Baru');

        // 8. Kru Kapal (Hendra Pelaut) immediately sees his own onboard schedule & documents
        $kruUser = User::where('email', 'hendra.pelaut@kru.andalan.co.id')->firstOrFail();
        $this->actingAs($kruUser);
        $this->get('/kru-kapal/dashboard')
            ->assertStatus(200)
            ->assertSee('Halo, Hendra Pelaut')
            ->assertSee('MV Andalan Baru')
            ->assertSee('Chief Officer');
        $this->get('/kru-kapal/jadwal-penugasan')->assertStatus(200)->assertSee('MV Andalan Baru');
        $this->get('/kru-kapal/dokumen-saya')->assertStatus(200)->assertSee('SRT-8801');

        // 9. Super Admin activity logs recorded every action
        $this->assertTrue(LogAktivitas::where('aksi', 'CREATE_KAPAL')->exists());
        $this->assertTrue(LogAktivitas::where('aksi', 'CREATE_KRU')->exists());
        $this->assertTrue(LogAktivitas::where('aksi', 'CREATE_CC')->where('referensi_id', $ccId)->exists());
        $this->assertTrue(LogAktivitas::where('aksi', 'APPROVE_CC')->where('referensi_id', $ccId)->exists());
        $this->assertTrue(LogAktivitas::where('aksi', 'PUBLISH_SPM')->exists());
        $this->assertTrue(LogAktivitas::where('aksi', 'CALL_KRU')->exists());
    }

    /**
     * Full cross-role web notification workflow across all 6 roles, including Kru "Fiyola" onboard alerts.
     */
    public function test_cross_role_web_notifications_for_all_roles_including_fiyola_onboard(): void
    {
        $roles = Role::pluck('role_id', 'slug');
        $superAdmin = User::where('email', 'superadmin@admin.andalan.co.id')->firstOrFail();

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

    /**
     * Plotting roster respects exact crew count (no hardcoded 60 kru), enforces vessel capacity,
     * shows only 3 unique ports, uses chosen Nahkoda (no automatic Captain),
     * and links Kru <-> User cleanly even with extra spaces in name.
     */
    public function test_roster_capacity_ports_nahkoda_and_double_space_kru_linking(): void
    {
        $roles = Role::pluck('role_id', 'slug');

        // Create Kru Kapal account with accidental double space in name
        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Fiyola   Nur Alamanda',
            'role_id' => $roles['kru-kapal'],
            'username' => 'fiyola.spasi',
            'temp_password' => 'Pass#1234',
        ])->assertStatus(201);

        $fiyolaUser = User::where('email', 'fiyola.spasi@kru.andalan.co.id')->firstOrFail();
        $this->assertEquals('Fiyola Nur Alamanda', $fiyolaUser->name);

        // Simulate legacy double-space user record already in DB (e.g. created before fix)
        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Farid Munadhil',
            'role_id' => $roles['kru-kapal'],
            'username' => 'farid.spasi',
            'temp_password' => 'Pass#1234',
        ])->assertStatus(201);
        $faridUser = User::where('email', 'farid.spasi@kru.andalan.co.id')->firstOrFail();
        \Illuminate\Support\Facades\DB::table('users')->where('id', $faridUser->id)->update(['name' => 'Farid   Munadhil']);

        // Create Staff, Manager, Executive
        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Staff Uji',
            'role_id' => $roles['staff-crewing'],
            'username' => 'staff.uji',
            'temp_password' => 'Pass#1234',
        ])->assertStatus(201);
        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Exec Uji',
            'role_id' => $roles['crewing-executive'],
            'username' => 'exec.uji',
            'temp_password' => 'Pass#1234',
        ])->assertStatus(201);

        $staff = User::where('email', 'staff.uji@staff.andalan.co.id')->firstOrFail();
        $exec = User::where('email', 'exec.uji@executive.andalan.co.id')->firstOrFail();

        // 1. Staff adds a vessel with small capacity (2 crews) at Pelabuhan Banyuwangi
        $this->actingAs($staff);
        $this->postJson('/staff-crewing/kapal', [
            'nama_kapal' => 'MV Kecil',
            'kategori_kapal' => 'Tugboat',
            'total_kru' => 2,
            'lokasi_kapal' => 'Pelabuhan Banyuwangi',
            'status' => 'Tidak Berlayar',
        ])->assertStatus(201);

        // Roster page must NOT contain hardcoded 60 Kru, Capt. Surya Darmawan, or duplicate port options
        $rosterHtml = $this->get('/staff-crewing/roster')
            ->assertOk()
            ->assertDontSee('60 Kru')
            ->assertDontSee('Capt. Surya Darmawan')
            ->getContent();

        $this->assertEquals(1, substr_count($rosterHtml, '<option value="Pelabuhan Tanjung Priok">'));
        $this->assertEquals(1, substr_count($rosterHtml, '<option value="Pelabuhan Kalimantan">'));
        $this->assertEquals(1, substr_count($rosterHtml, '<option value="Pelabuhan Banyuwangi">'));

        // 2. Staff adds 3 crews (Fiyola=Chef, Farid=Mess Man, Agus=Nahkoda)
        foreach ([
            ['nama' => 'Fiyola Nur Alamanda', 'posisi' => 'Chef', 'code' => '01'],
            ['nama' => 'Farid Munadhil', 'posisi' => 'Mess Man', 'code' => '02'],
            ['nama' => 'Agus Nahkoda', 'posisi' => 'Nahkoda', 'code' => '03'],
        ] as $row) {
            $this->postJson('/staff-crewing/kru', [
                'nama_lengkap' => $row['nama'],
                'posisi' => $row['posisi'],
                'kontak' => '0812345600' . $row['code'],
                'domisili' => 'Jakarta',
                'sertif_nomor' => 'SRT-CAP-' . $row['code'],
                'sertif_exp' => now()->addYear()->toDateString(),
                'mcu_nomor' => 'MCU-CAP-' . $row['code'],
                'mcu_exp' => now()->addYear()->toDateString(),
                'seaman_book_nomor' => 'SB-CAP-' . $row['code'],
                'seaman_book_exp' => now()->addYear()->toDateString(),
            ])->assertStatus(201);
        }

        // Verify Farid (legacy double-spaced user) STILL auto-linked!
        $this->assertDatabaseHas('kru', [
            'nama_lengkap' => 'Farid Munadhil',
            'user_id' => $faridUser->id,
        ]);

        // 3. Attempting to plot 3 crews into a 2-capacity vessel MUST be rejected (422)
        $this->postJson('/staff-crewing/roster', [
            'kapal' => 'MV Kecil',
            'pelabuhan' => 'Pelabuhan Banyuwangi',
            'tanggal' => now()->addDays(2)->toDateString(),
            'as_draft' => false,
            'crews' => [
                ['nama' => 'Fiyola Nur Alamanda', 'posisi' => 'Chef'],
                ['nama' => 'Farid Munadhil', 'posisi' => 'Mess Man'],
                ['nama' => 'Agus Nahkoda', 'posisi' => 'Nahkoda'],
            ],
        ])->assertStatus(422);

        // 4. Plotting 2 crews WITHOUT Nahkoda succeeds with exact 2 crews and nahkoda = null (NO fake captain!)
        $r1 = $this->postJson('/staff-crewing/roster', [
            'kapal' => 'MV Kecil',
            'pelabuhan' => 'Pelabuhan Banyuwangi',
            'tanggal' => now()->addDays(2)->toDateString(),
            'as_draft' => false,
            'crews' => [
                ['nama' => 'Fiyola Nur Alamanda', 'posisi' => 'Chef'],
                ['nama' => 'Farid Munadhil', 'posisi' => 'Mess Man'],
            ],
        ])->assertStatus(201);

        $this->assertCount(2, $r1->json('roster.crews'));
        $this->assertNull($r1->json('roster.nahkoda'));
        $ccId1 = $r1->json('roster.id');

        // Attempting to add 1 more crew via updateRoster (2 + 1 = 3 > capacity 2) MUST be rejected (422)
        $this->putJson("/staff-crewing/roster/{$ccId1}", [
            'kapal' => 'MV Kecil',
            'pelabuhan' => 'Pelabuhan Banyuwangi',
            'tanggal' => now()->addDays(2)->toDateString(),
            'edit_mode' => 'tambah',
            'crews' => [
                ['nama' => 'Agus Nahkoda', 'posisi' => 'Nahkoda'],
            ],
        ])->assertStatus(422);

        // 5. Plotting WITH chosen Nahkoda returns exact chosen Nahkoda name
        $r2 = $this->postJson('/staff-crewing/roster', [
            'kapal' => 'MV Kecil',
            'pelabuhan' => 'Pelabuhan Banyuwangi',
            'tanggal' => now()->addDays(3)->toDateString(),
            'as_draft' => false,
            'crews' => [
                ['nama' => 'Agus Nahkoda', 'posisi' => 'Nahkoda'],
                ['nama' => 'Fiyola Nur Alamanda', 'posisi' => 'Chef'],
            ],
        ])->assertStatus(201);
        $this->assertEquals('Agus Nahkoda', $r2->json('roster.nahkoda'));

        // Data Kapal reflects chosen Nahkoda from plotting
        $this->get('/staff-crewing/kapal')->assertOk()->assertSee('Agus Nahkoda');

        // 6. Executive publishes SPM + Calling for Fiyola & Farid -> BOTH see schedule & notifications!
        $this->actingAs($exec);
        $this->postJson('/crewing-executive/surat-mutasi', [
            'ref_plotting' => $ccId1,
            'nama_kapal' => 'MV Kecil',
            'pelabuhan' => 'Pelabuhan Banyuwangi',
            'no_surat' => '099/SPM-AML/CREW/XI/2026',
            'tgl_efektif' => now()->addDays(2)->toDateString(),
            'posisi_penandatangan' => 'Crewing Executive',
            'kru_list' => [
                ['namaOn' => 'Fiyola Nur Alamanda', 'posisiOn' => 'Chef'],
                ['namaOn' => 'Farid Munadhil', 'posisiOn' => 'Mess Man'],
            ],
        ])->assertStatus(201);

        $this->actingAs($fiyolaUser);
        $this->get('/kru-kapal/jadwal-penugasan')->assertOk()->assertSee('MV Kecil')->assertSee('Pelabuhan Banyuwangi');
        $this->assertDatabaseHas('notifikasi', ['user_id' => $fiyolaUser->id, 'judul' => 'Anda Dijadwalkan Onboard!']);

        $this->actingAs($faridUser);
        $this->get('/kru-kapal/jadwal-penugasan')->assertOk()->assertSee('MV Kecil')->assertSee('Pelabuhan Banyuwangi');
        $this->assertDatabaseHas('notifikasi', ['user_id' => $faridUser->id, 'judul' => 'Anda Dijadwalkan Onboard!']);
    }

    /**
     * Kru Kapal can edit all profile fields EXCEPT email; changes to domisili and no_hp
     * immediately sync to Staff Crewing (Data Kru), Crewing Executive (Calling Kru), and notify Staff.
     */
    public function test_kru_can_edit_profile_except_email_and_syncs_across_roles(): void
    {
        $roles = Role::pluck('role_id', 'slug');

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Staff Sync',
            'role_id' => $roles['staff-crewing'],
            'username' => 'staff.sync',
            'temp_password' => 'Pass#1234',
        ])->assertStatus(201);

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Exec Sync',
            'role_id' => $roles['crewing-executive'],
            'username' => 'exec.sync',
            'temp_password' => 'Pass#1234',
        ])->assertStatus(201);

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Fiyola Nur Alamanda',
            'role_id' => $roles['kru-kapal'],
            'username' => 'fiyola.prof',
            'temp_password' => 'Pass#1234',
        ])->assertStatus(201);

        $staff = User::where('email', 'staff.sync@staff.andalan.co.id')->firstOrFail();
        $exec = User::where('email', 'exec.sync@executive.andalan.co.id')->firstOrFail();
        $fiyola = User::where('email', 'fiyola.prof@kru.andalan.co.id')->firstOrFail();

        // Staff adds vessel & Kru Fiyola
        $this->actingAs($staff);
        $this->postJson('/staff-crewing/kapal', [
            'nama_kapal' => 'MV Sync',
            'kategori_kapal' => 'Tugboat',
            'total_kru' => 10,
            'lokasi_kapal' => 'Pelabuhan Banyuwangi',
            'status' => 'Sedang Berlayar',
        ])->assertStatus(201);

        $this->postJson('/staff-crewing/kru', [
            'nama_lengkap' => 'Fiyola Nur Alamanda',
            'posisi' => 'Chef',
            'kontak' => '085700001111',
            'domisili' => 'Bandung',
            'sertif_nomor' => 'SRT-PR-01',
            'sertif_exp' => now()->addYear()->toDateString(),
            'mcu_nomor' => 'MCU-PR-01',
            'mcu_exp' => now()->addYear()->toDateString(),
            'seaman_book_nomor' => 'SB-PR-01',
            'seaman_book_exp' => now()->addYear()->toDateString(),
        ])->assertStatus(201);

        // Executive issues SPM -> creates CallingKru with initial phone
        $this->actingAs($exec);
        $this->postJson('/crewing-executive/surat-mutasi', [
            'nama_kapal' => 'MV Sync',
            'pelabuhan' => 'Pelabuhan Banyuwangi',
            'no_surat' => '055/SPM-AML/CREW/XI/2026',
            'tgl_efektif' => now()->addDays(4)->toDateString(),
            'posisi_penandatangan' => 'Crewing Executive',
            'kru_list' => [
                ['namaOn' => 'Fiyola Nur Alamanda', 'posisiOn' => 'Chef'],
            ],
        ])->assertStatus(201);

        // Fiyola views profile page with new emergency contact labels
        $this->actingAs($fiyola);
        $this->get('/kru-kapal/profil-pelaut')
            ->assertOk()
            ->assertSee('Orang yang Bisa Dihubungi Ketika Darurat')
            ->assertSee('No. Telepon Darurat')
            ->assertDontSee('Kontak Darurat (Next of Kin)');

        // Fiyola edits profile (including trying to inject a different email -> email MUST NOT change!)
        $this->putJson('/kru-kapal/profil-pelaut', [
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2002-05-14',
            'no_hp' => '081299998888',
            'nik_nama' => 'Siti Aminah',
            'nik_hubungan' => 'Ibu',
            'nik_telp' => '081377776666',
            'nama_bank' => 'BCA',
            'no_rekening' => '1234567890',
            'domisili' => 'Surabaya',
            'email' => 'hacker@example.com',
        ])->assertOk()
            ->assertJsonPath('profile.email', 'fiyola.prof@kru.andalan.co.id')
            ->assertJsonPath('profile.no_hp', '081299998888')
            ->assertJsonPath('profile.domisili', 'Surabaya');

        // Verify database values & immutable email
        $this->assertDatabaseHas('kru', [
            'user_id' => $fiyola->id,
            'email' => 'fiyola.prof@kru.andalan.co.id',
            'tempat_lahir' => 'Bandung',
            'no_hp' => '081299998888',
            'nik_nama' => 'Siti Aminah',
            'nik_hubungan' => 'Ibu',
            'nik_telp' => '081377776666',
            'nama_bank' => 'BCA',
            'no_rekening' => '1234567890',
            'domisili' => 'Surabaya',
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $fiyola->id,
            'email' => 'fiyola.prof@kru.andalan.co.id',
        ]);

        // Verify Calling Kru WA number synced automatically
        $kru = Kru::where('user_id', $fiyola->id)->firstOrFail();
        $this->assertDatabaseHas('calling_kru', [
            'kru_id' => $kru->kru_id,
            'no_wa' => '6281299998888',
        ]);

        // Verify Staff Crewing (Data Kru) sees updated domisili & no_hp + receives notification
        $this->actingAs($staff);
        $this->get('/staff-crewing/kru')
            ->assertOk()
            ->assertSee('Surabaya')
            ->assertSee('081299998888');
        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $staff->id,
            'judul' => 'Profil Kru Diperbarui',
        ]);

        // Verify Crewing Executive (Calling Kru) sees updated phone number
        $this->actingAs($exec);
        $this->get('/crewing-executive/calling-kru')
            ->assertOk()
            ->assertSee('6281299998888');
    }

    /**
     * All phone fields strictly accept digits only; profile hides sync helper notes and uses relationship dropdown;
     * new accounts & password resets require >=8 chars with uppercase, number, and symbol;
     * existing accounts with legacy 6-character passwords can still log in.
     */
    public function test_numeric_phone_validation_profile_dropdown_and_strong_password_rules(): void
    {
        $roles = Role::pluck('role_id', 'slug');

        // 1. Weak passwords MUST be rejected when creating new accounts
        foreach (['abc123', 'abcdefgh', 'Abcdefg1', 'abcdef1#', 'ABCDEF12'] as $weak) {
            $this->postJson('/super-admin/manajemen-pengguna', [
                'name' => 'Test Weak',
                'role_id' => $roles['kru-kapal'],
                'username' => 'weak.user',
                'temp_password' => $weak,
            ])->assertStatus(422);
        }

        // Strong 8-char password (uppercase + number + symbol) MUST succeed
        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Kru Kuat',
            'role_id' => $roles['kru-kapal'],
            'username' => 'kru.kuat',
            'temp_password' => 'Kru#4829',
        ])->assertStatus(201);

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Staff Validasi',
            'role_id' => $roles['staff-crewing'],
            'username' => 'staff.val',
            'temp_password' => 'Stf#4829',
        ])->assertStatus(201);

        $kruUser = User::where('email', 'kru.kuat@kru.andalan.co.id')->firstOrFail();
        $staffUser = User::where('email', 'staff.val@staff.andalan.co.id')->firstOrFail();

        // 2. Legacy existing account with 6-character password can STILL log in cleanly
        $legacyUser = User::create([
            'role_id' => $roles['kru-kapal'],
            'username' => 'legacy.enam',
            'name' => 'Akun Lama',
            'email' => 'legacy.enam@kru.andalan.co.id',
            'password' => Hash::make('abc123'),
            'status' => 'Aktif',
        ]);

        $this->post('/login', [
            'email' => $legacyUser->email,
            'password' => 'abc123',
        ])->assertRedirect(route('kru-kapal.dashboard'));
        $this->post('/logout');

        // 3. Forgot password enforces 8+ chars with uppercase, number, and symbol
        $this->post('/forgot-password', [
            'forgot_email' => $legacyUser->email,
            'new_password' => 'abc12345',
            'new_password_confirmation' => 'abc12345',
        ])->assertSessionHasErrors('new_password');

        $this->post('/forgot-password', [
            'forgot_email' => $legacyUser->email,
            'new_password' => 'Baru#2026',
            'new_password_confirmation' => 'Baru#2026',
        ])->assertRedirect(route('login'))->assertSessionHas('success');

        // 4. Profile UI: helper sync notes removed, relationship dropdown present
        $this->actingAs($kruUser);
        $this->get('/kru-kapal/profil-pelaut')
            ->assertOk()
            ->assertDontSee('Perubahan nomor telepon otomatis tersinkron ke Data Kru')
            ->assertDontSee('Perubahan domisili otomatis tersinkron ke Data Kru')
            ->assertSee('<option value="Ayah">Ayah</option>', false)
            ->assertSee('<option value="Ibu">Ibu</option>', false)
            ->assertSee('<option value="Lainnya">Lainnya</option>', false);

        // 5. Phone inputs reject letters in Kru profile and Staff Crewing Data Kru
        $this->putJson('/kru-kapal/profil-pelaut', [
            'no_hp' => '0812abc7890',
        ])->assertStatus(422);

        $this->putJson('/kru-kapal/profil-pelaut', [
            'nik_telp' => '0812xyz',
        ])->assertStatus(422);

        $this->actingAs($staffUser);
        $this->postJson('/staff-crewing/kru', [
            'nama_lengkap' => 'Kru Kuat',
            'posisi' => 'Chef',
            'kontak' => '0812huruf99',
            'domisili' => 'Bandung',
            'sertif_nomor' => 'SRT-N-01',
            'sertif_exp' => now()->addYear()->toDateString(),
            'mcu_nomor' => 'MCU-N-01',
            'mcu_exp' => now()->addYear()->toDateString(),
            'seaman_book_nomor' => 'SB-N-01',
            'seaman_book_exp' => now()->addYear()->toDateString(),
        ])->assertStatus(422);

        $createRes = $this->postJson('/staff-crewing/kru', [
            'nama_lengkap' => 'Kru Kuat',
            'posisi' => 'Chef',
            'kontak' => '081234567890',
            'domisili' => 'Bandung',
            'sertif_nomor' => 'SRT-N-01',
            'sertif_exp' => now()->addYear()->toDateString(),
            'mcu_nomor' => 'MCU-N-01',
            'mcu_exp' => now()->addYear()->toDateString(),
            'seaman_book_nomor' => 'SB-N-01',
            'seaman_book_exp' => now()->addYear()->toDateString(),
        ])->assertStatus(201);

        $kruId = $createRes->json('crew.id');
        $this->putJson("/staff-crewing/kru/{$kruId}", [
            'nama_lengkap' => 'Kru Kuat',
            'posisi' => 'Chef',
            'kontak' => '0812-abc',
            'domisili' => 'Bandung',
        ])->assertStatus(422);
    }
}
