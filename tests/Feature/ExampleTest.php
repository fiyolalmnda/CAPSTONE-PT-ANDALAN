<?php

namespace Tests\Feature;

use App\Models\CallingKru;
use App\Models\CrewChange;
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
use Database\Seeders\DemoDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    protected function actAsRole(string $slug): User
    {
        $role = Role::where('slug', $slug)->firstOrFail();
        $user = User::where('role_id', $role->role_id)->where('status', 'Aktif')->first();
        if (!$user) {
            $domain = match ($slug) {
                'super-admin' => 'admin',
                'staff-crewing' => 'staff',
                'crewing-manager' => 'manager',
                'crewing-executive' => 'executive',
                'head-support' => 'support',
                default => 'kru',
            };
            $username = 'helper.' . str_replace('-', '', $slug);
            $user = User::create([
                'role_id' => $role->role_id,
                'username' => $username,
                'name' => 'Helper ' . $role->role_name,
                'email' => "{$username}@{$domain}.andalan.co.id",
                'password' => Hash::make('Helper#2026'),
                'status' => 'Aktif',
            ]);
        }
        $this->actingAs($user);

        return $user;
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
        $this->get('/')->assertRedirect(route('login'));
        $this->get('/login')->assertStatus(200)->assertSee('Selamat datang kembali');
        $this->get('/register')->assertStatus(404);
        $this->get('/staff-crewing/dashboard')->assertRedirect(route('login'));
        $this->get('/dashboard')->assertRedirect(route('login'));

        // Staff Crewing
        $this->actAsRole('staff-crewing');
        $this->get('/staff-crewing/dashboard')->assertStatus(200)->assertSee('Dashboard Staff Crewing');
        $this->get('/staff-crewing/kru')->assertStatus(200)->assertSee('Data Kru Kapal');
        $this->get('/staff-crewing/kapal')->assertStatus(200)->assertSee('Data Armada Kapal');
        $this->get('/staff-crewing/dokumen')->assertStatus(200)->assertSee('Dokumen');
        $this->get('/staff-crewing/roster')->assertStatus(200)->assertSee('Plotting Roster');

        // Crewing Manager (termasuk akses take over Plotting Roster)
        $this->actAsRole('crewing-manager');
        $this->get('/crewing-manager/dashboard')->assertStatus(200)->assertSee('Dashboard Crewing Manager');
        $this->get('/crewing-manager/review-plotting')->assertStatus(200)->assertSee('Review Plotting Roster');
        $this->get('/crewing-manager/riwayat-review')->assertStatus(200)->assertSee('Riwayat Review Manager');
        $this->get('/staff-crewing/roster')->assertStatus(200)->assertSee('Plotting Roster');

        // Kru Kapal
        $this->actAsRole('kru-kapal');
        $this->get('/kru-kapal/dashboard')->assertStatus(200)->assertSee('Dashboard Kru Kapal');
        $this->get('/kru-kapal/jadwal-penugasan')->assertStatus(200)->assertSee('Jadwal Penugasan');
        $this->get('/kru-kapal/dokumen-saya')->assertStatus(200)->assertSee('Dokumen');
        $this->get('/kru-kapal/profil-pelaut')->assertStatus(200)->assertSee('Profil');

        // Crewing Executive (Surat Mutasi must start empty except auto Nomor Surat)
        $this->actAsRole('crewing-executive');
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
        $this->actAsRole('super-admin');
        $this->get('/super-admin/dashboard')->assertStatus(200)->assertSee('Dashboard Super Admin');
        $this->get('/super-admin/manajemen-pengguna')->assertStatus(200)->assertSee('Manajemen Pengguna');
        $this->get('/super-admin/log-aktivitas')->assertStatus(200)->assertSee('Log Aktivitas');

        // Head of Support Service
        $this->actAsRole('head-support');
        $this->get('/head-support/dashboard')->assertStatus(200)->assertSee('Dashboard Head of Support Service');
        $this->get('/head-support/monitoring-mcu')->assertStatus(200)->assertSee('Monitoring Penugasan Kru');
    }

    /**
     * Brand new Kru Kapal account starts with ZERO personal schedule, ZERO documents, and own profile only.
     */
    public function test_newly_created_kru_kapal_account_has_empty_personal_data(): void
    {
        $kruRole = Role::where('slug', 'kru-kapal')->firstOrFail();
        $this->actAsRole('super-admin');

        $res = $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Raka Pratama',
            'role_id' => $kruRole->role_id,
            'username' => 'raka.pratama',
            'temp_password' => 'KruBaru#2026',
        ])->assertStatus(201);

        $this->post('/logout');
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
        $this->actAsRole('super-admin');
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
        $this->actAsRole('crewing-manager');
        $this->get('/crewing-manager/dashboard')->assertStatus(200)->assertSee('MV Andalan Baru');
        $this->actAsRole('crewing-executive');
        $this->get('/crewing-executive/surat-mutasi')->assertStatus(200)->assertSee('MV Andalan Baru');
        $this->actAsRole('head-support');
        $this->get('/head-support/dashboard')->assertStatus(200)->assertSee('MV Andalan Baru');
        $this->actAsRole('super-admin');
        $this->get('/super-admin/dashboard')->assertStatus(200)->assertSee('MV Andalan Baru');
        $this->actingAs($staffUser);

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
        $this->actAsRole('head-support');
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

    /**
     * Plotting roster respects exact crew count (no hardcoded 60 kru), enforces vessel capacity,
     * shows only 3 unique ports, uses chosen Nahkoda (no automatic Captain),
     * and links Kru <-> User cleanly even with extra spaces in name.
     */
    public function test_roster_capacity_ports_nahkoda_and_double_space_kru_linking(): void
    {
        $roles = Role::pluck('role_id', 'slug');
        $this->actAsRole('super-admin');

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

        // 6. Manager approves $ccId1 first, then Executive publishes 1 unified SPM + individual Calling for Fiyola & Farid
        $this->actAsRole('super-admin');
        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Manager Uji',
            'role_id' => $roles['crewing-manager'],
            'username' => 'mgr.uji',
            'temp_password' => 'Pass#1234',
        ])->assertStatus(201);
        $mgr = User::where('email', 'mgr.uji@manager.andalan.co.id')->firstOrFail();

        $this->actingAs($mgr);
        $this->postJson("/crewing-manager/review-plotting/{$ccId1}/approve", [
            'catatan' => 'Disetujui untuk penerbitan SPM.',
        ])->assertOk();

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
        $this->actAsRole('super-admin');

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
        $this->actAsRole('super-admin');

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

    /**
     * A plotting requested for revision by Crewing Manager can be edited & saved first then resubmitted via
     * "Ajukan Lagi", OR edited & immediately resubmitted via "Simpan & Ajukan Lagi", and then approved by Manager.
     */
    public function test_revised_plotting_can_be_saved_and_resubmitted_to_manager(): void
    {
        $roles = Role::pluck('role_id', 'slug');
        $this->actAsRole('super-admin');

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Staff Revisi',
            'role_id' => $roles['staff-crewing'],
            'username' => 'staff.revisi',
            'temp_password' => 'Rev#2026',
        ])->assertStatus(201);

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Manager Revisi',
            'role_id' => $roles['crewing-manager'],
            'username' => 'manager.revisi',
            'temp_password' => 'Rev#2026',
        ])->assertStatus(201);

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Executive Revisi',
            'role_id' => $roles['crewing-executive'],
            'username' => 'exec.revisi',
            'temp_password' => 'Rev#2026',
        ])->assertStatus(201);

        $staff = User::where('email', 'staff.revisi@staff.andalan.co.id')->firstOrFail();
        $manager = User::where('email', 'manager.revisi@manager.andalan.co.id')->firstOrFail();
        $executive = User::where('email', 'exec.revisi@executive.andalan.co.id')->firstOrFail();

        $this->actingAs($staff);
        $this->postJson('/staff-crewing/kapal', [
            'nama_kapal' => 'MV Revisi Jaya',
            'kategori_kapal' => 'Container Vessel',
            'total_kru' => 10,
            'lokasi_kapal' => 'Pelabuhan Tanjung Priok',
            'status' => 'Sedang Berlayar',
        ])->assertStatus(201);

        $this->postJson('/staff-crewing/kru', [
            'nama_lengkap' => 'Rudi Pelaut',
            'posisi' => 'Chief Officer',
            'kontak' => '081211112222',
            'domisili' => 'Jakarta',
            'sertif_nomor' => 'SRT-REV-01',
            'sertif_exp' => now()->addYear()->toDateString(),
            'mcu_nomor' => 'MCU-REV-01',
            'mcu_exp' => now()->addYear()->toDateString(),
            'seaman_book_nomor' => 'SB-REV-01',
            'seaman_book_exp' => now()->addYear()->toDateString(),
        ])->assertStatus(201);

        $this->postJson('/staff-crewing/kru', [
            'nama_lengkap' => 'Dika Pelaut',
            'posisi' => 'Able Seaman',
            'kontak' => '081233334444',
            'domisili' => 'Surabaya',
            'sertif_nomor' => 'SRT-REV-02',
            'sertif_exp' => now()->addYear()->toDateString(),
            'mcu_nomor' => 'MCU-REV-02',
            'mcu_exp' => now()->addYear()->toDateString(),
            'seaman_book_nomor' => 'SB-REV-02',
            'seaman_book_exp' => now()->addYear()->toDateString(),
        ])->assertStatus(201);

        // Create & submit 2 plottings (plotA has 2 crews for batch PDF verification)
        $plotA = $this->postJson('/staff-crewing/roster', [
            'kapal' => 'MV Revisi Jaya',
            'pelabuhan' => 'Pelabuhan Tanjung Priok',
            'tanggal' => now()->addDays(5)->toDateString(),
            'as_draft' => false,
            'crews' => [
                ['nama' => 'Rudi Pelaut', 'posisi' => 'Chief Officer'],
                ['nama' => 'Dika Pelaut', 'posisi' => 'Able Seaman'],
            ],
        ])->assertStatus(201)->json('roster.id');

        $plotB = $this->postJson('/staff-crewing/roster', [
            'kapal' => 'MV Revisi Jaya',
            'pelabuhan' => 'Pelabuhan Banyuwangi',
            'tanggal' => now()->addDays(7)->toDateString(),
            'as_draft' => false,
            'crews' => [['nama' => 'Rudi Pelaut', 'posisi' => 'Chief Officer']],
        ])->assertStatus(201)->json('roster.id');

        // Executive MUST NOT see unapproved (Menunggu Review) plottings
        $this->actingAs($executive);
        $this->get('/crewing-executive/plotting-kru')
            ->assertOk()
            ->assertDontSee($plotA)
            ->assertDontSee($plotB);

        // Manager requests revision on both
        $this->actingAs($manager);
        $this->postJson("/crewing-manager/review-plotting/{$plotA}/revise", [
            'catatan' => 'Ganti pelabuhan ke Pelabuhan Kalimantan.',
        ])->assertOk()->assertJsonPath('plot.status', 'Perlu Revisi');

        $this->postJson("/crewing-manager/review-plotting/{$plotB}/revise", [
            'catatan' => 'Perbarui tanggal rencana onboard.',
        ])->assertOk()->assertJsonPath('plot.status', 'Perlu Revisi');

        // Staff roster UI includes Ajukan Lagi & Simpan & Ajukan Lagi controls and Manager revision notes
        $this->actingAs($staff);
        $this->get('/staff-crewing/roster')
            ->assertOk()
            ->assertSee('Ajukan Lagi', false)
            ->assertSee('Simpan & Ajukan Lagi', false)
            ->assertSee('Catatan Revisi dari Crewing Manager');

        // Path A: Staff edits plotting A with as_draft=true ("Simpan Revisi") -> stays Perlu Revisi, then clicks "Ajukan Lagi"
        $this->putJson("/staff-crewing/roster/{$plotA}", [
            'kapal' => 'MV Revisi Jaya',
            'pelabuhan' => 'Pelabuhan Kalimantan',
            'tanggal' => now()->addDays(5)->toDateString(),
            'catatan' => 'Pelabuhan sudah diganti ke Kalimantan.',
            'as_draft' => true,
            'edit_mode' => 'tambah',
            'crews' => [],
        ])->assertOk()
            ->assertJsonPath('roster.status', 'Perlu Revisi')
            ->assertJsonPath('roster.pelabuhan', 'Pelabuhan Kalimantan');

        $this->assertDatabaseHas('crew_change', [
            'cc_id' => $plotA,
            'pelabuhan' => 'Pelabuhan Kalimantan',
            'status_crew_change' => 'Perlu Revisi',
        ]);

        // Staff clicks "Ajukan Lagi" (PATCH /publish) -> goes back to Manager, NOT Executive!
        $this->patchJson("/staff-crewing/roster/{$plotA}/publish")
            ->assertOk()
            ->assertJsonPath('roster.status', 'Review Manager');

        $this->assertDatabaseHas('crew_change', [
            'cc_id' => $plotA,
            'status_crew_change' => 'Menunggu Review',
        ]);
        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $manager->id,
            'judul' => 'Pengajuan Ulang Plotting Hasil Revisi',
        ]);
        $this->assertTrue(LogAktivitas::where('aksi', 'RESUBMIT_CC')->where('referensi_id', $plotA)->exists());

        // Path B: Staff edits plotting B with as_draft=false ("Simpan & Ajukan Lagi") -> immediately Menunggu Review
        $newDate = now()->addDays(10)->toDateString();
        $this->putJson("/staff-crewing/roster/{$plotB}", [
            'kapal' => 'MV Revisi Jaya',
            'pelabuhan' => 'Pelabuhan Banyuwangi',
            'tanggal' => $newDate,
            'catatan' => 'Tanggal onboard sudah diperbarui.',
            'as_draft' => false,
            'edit_mode' => 'tambah',
            'crews' => [],
        ])->assertOk()
            ->assertJsonPath('roster.status', 'Review Manager');

        $this->assertDatabaseHas('crew_change', [
            'cc_id' => $plotB,
            'status_crew_change' => 'Menunggu Review',
        ]);
        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $manager->id,
            'judul' => 'Pembaruan Plotting Perlu Review',
        ]);

        // After Staff revises & resubmits, Executive STILL MUST NOT see plotA or plotB and CANNOT issue SPM yet!
        $this->actingAs($executive);
        $this->get('/crewing-executive/plotting-kru')
            ->assertOk()
            ->assertDontSee($plotA)
            ->assertDontSee($plotB);

        $this->postJson('/crewing-executive/surat-mutasi', [
            'ref_plotting' => $plotA,
            'nama_kapal' => 'MV Revisi Jaya',
            'pelabuhan' => 'Pelabuhan Kalimantan',
            'no_surat' => '010/SPM-AML/CREW/XI/2026',
            'tgl_efektif' => now()->addDays(5)->toDateString(),
            'posisi_penandatangan' => 'Crewing Executive',
            'kru_list' => [
                ['namaOn' => 'Rudi Pelaut', 'posisiOn' => 'Chief Officer'],
                ['namaOn' => 'Dika Pelaut', 'posisiOn' => 'Able Seaman'],
            ],
        ])->assertStatus(422);

        // Crewing Manager approves both resubmitted plottings -> NOW Executive receives them!
        $this->actingAs($manager);
        $this->postJson("/crewing-manager/review-plotting/{$plotA}/approve", ['catatan' => 'Revisi A oke.'])->assertOk();
        $this->postJson("/crewing-manager/review-plotting/{$plotB}/approve", ['catatan' => 'Revisi B oke.'])->assertOk();

        // Guard: already approved plotting cannot be republished by Staff
        $this->actingAs($staff);
        $this->patchJson("/staff-crewing/roster/{$plotA}/publish")->assertStatus(422);

        // Executive now sees plotA & issues 1 unified multi-crew SPM (2 crews in 1 PDF, 2 separate WA callings)
        $this->actingAs($executive);
        $this->get('/crewing-executive/plotting-kru')
            ->assertOk()
            ->assertSee($plotA)
            ->assertSee($plotB);

        $spmNo = '010/SPM-AML/CREW/XI/2026';
        $spmRes = $this->postJson('/crewing-executive/surat-mutasi', [
            'ref_plotting' => $plotA,
            'nama_kapal' => 'MV Revisi Jaya',
            'pelabuhan' => 'Pelabuhan Kalimantan',
            'no_surat' => $spmNo,
            'tgl_surat' => now()->toDateString(),
            'tgl_efektif' => now()->addDays(5)->toDateString(),
            'jenis_mutasi' => 'Penugasan Baru (Onboard)',
            'penandatangan' => 'Executive Revisi',
            'posisi_penandatangan' => 'Crewing Executive',
            'kru_list' => [
                ['namaOn' => 'Rudi Pelaut', 'posisiOn' => 'Chief Officer'],
                ['namaOn' => 'Dika Pelaut', 'posisiOn' => 'Able Seaman'],
            ],
        ])->assertStatus(201)
            ->assertJsonPath('no_surat', $spmNo)
            ->assertJsonPath('count', 2);

        // Both crew rows share the EXACT SAME no_spm (1 document), while CallingKru creates 2 individual WA records
        $this->assertEquals(2, RiwayatMutasi::where('no_spm', $spmNo)->count());
        $this->assertEquals(1, RiwayatMutasi::where('cc_id', $plotA)->distinct('no_spm')->count('no_spm'));
        $this->assertEquals(2, CallingKru::whereIn('mutasi_id', RiwayatMutasi::where('no_spm', $spmNo)->pluck('mutasi_id'))->count());

        // Riwayat Mutasi displays both crews under 1 unified SPM document
        $this->get('/crewing-executive/riwayat-mutasi')
            ->assertOk()
            ->assertViewHas('initialSpm', function ($spmList) use ($spmNo) {
                $doc = $spmList->firstWhere('noSurat', $spmNo);

                return $doc !== null
                    && $doc['crewCount'] === 2
                    && collect($doc['crews'])->pluck('kruOn')->contains('Rudi Pelaut')
                    && collect($doc['crews'])->pluck('kruOn')->contains('Dika Pelaut');
            });

        // Single-file PDF download returns genuine binary PDF (%PDF-) containing all crews in 1 file
        $pdfRes = $this->get('/crewing-executive/riwayat-mutasi/pdf?no_spm=' . urlencode($spmNo))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $pdfRes->getContent());
    }

    /**
     * Active crew placements past rencana_offboard automatically sync to Overstay
     * and appear in Head of Support Service dashboard KPI, charts, and detail table.
     */
    public function test_head_support_dashboard_detects_overstay_crew_past_rencana_offboard(): void
    {
        $roles = Role::pluck('role_id', 'slug');
        $this->actAsRole('super-admin');

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Staff Overstay',
            'role_id' => $roles['staff-crewing'],
            'username' => 'staff.overstay',
            'temp_password' => 'Ovr#2026',
        ])->assertStatus(201);

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Exec Overstay',
            'role_id' => $roles['crewing-executive'],
            'username' => 'exec.overstay',
            'temp_password' => 'Ovr#2026',
        ])->assertStatus(201);

        $staff = User::where('email', 'staff.overstay@staff.andalan.co.id')->firstOrFail();
        $exec = User::where('email', 'exec.overstay@executive.andalan.co.id')->firstOrFail();

        $this->actingAs($staff);
        $this->postJson('/staff-crewing/kapal', [
            'nama_kapal' => 'MV Overstay Test',
            'kategori_kapal' => 'Tugboat',
            'total_kru' => 5,
            'lokasi_kapal' => 'Pelabuhan Tanjung Priok',
            'status' => 'Sedang Berlayar',
        ])->assertStatus(201);

        $this->postJson('/staff-crewing/kru', [
            'nama_lengkap' => 'Herman Overstay',
            'posisi' => 'Nahkoda',
            'kontak' => '081255556666',
            'domisili' => 'Jakarta',
            'sertif_nomor' => 'SRT-OV-01',
            'sertif_exp' => now()->addYear()->toDateString(),
            'mcu_nomor' => 'MCU-OV-01',
            'mcu_exp' => now()->addYear()->toDateString(),
            'seaman_book_nomor' => 'SB-OV-01',
            'seaman_book_exp' => now()->addYear()->toDateString(),
        ])->assertStatus(201);

        // Simulate SPM issued with effective date 8 months ago (rencana_offboard = 2 months ago -> Overstay!)
        $this->actingAs($exec);
        $this->postJson('/crewing-executive/surat-mutasi', [
            'nama_kapal' => 'MV Overstay Test',
            'pelabuhan' => 'Pelabuhan Tanjung Priok',
            'no_surat' => '088/SPM-AML/CREW/IV/2026',
            'tgl_efektif' => now()->subMonths(8)->toDateString(),
            'posisi_penandatangan' => 'Crewing Executive',
            'kru_list' => [
                ['namaOn' => 'Herman Overstay', 'posisiOn' => 'Nahkoda'],
            ],
        ])->assertStatus(201);

        $kru = Kru::where('nama_lengkap', 'Herman Overstay')->firstOrFail();
        $this->assertDatabaseHas('penempatan', [
            'kru_id' => $kru->kru_id,
            'status_penempatan' => 'Overstay',
        ]);
        $this->assertDatabaseHas('kru', [
            'kru_id' => $kru->kru_id,
            'status_kru' => 'Overstay',
        ]);

        // Even if an older record was stored as 'Onboard' while past rencana_offboard, dashboard auto-syncs & displays it
        Penempatan::where('kru_id', $kru->kru_id)->update(['status_penempatan' => 'Onboard']);
        $kru->update(['status_kru' => 'Onboard']);

        $this->actAsRole('head-support');
        $this->get('/head-support/dashboard')
            ->assertOk()
            ->assertViewHas('kruOverstayCount', 1)
            ->assertViewHas('overstayList', fn($list) => $list->contains('nama', 'Herman Overstay'))
            ->assertViewHas('statusPenempatan', fn($sp) => $sp['overstay']['count'] === 1 && $sp['tepatWaktu']['count'] === 0);

        $this->assertDatabaseHas('penempatan', [
            'kru_id' => $kru->kru_id,
            'status_penempatan' => 'Overstay',
        ]);
        $this->assertDatabaseHas('kru', [
            'kru_id' => $kru->kru_id,
            'status_kru' => 'Overstay',
        ]);
    }

    /**
     * Staff Crewing can edit and delete Data Kapal with safe capacity and FK guards,
     * and all role tables expose 1-15 pagination with synced document statuses.
     */
    public function test_staff_can_edit_and_delete_kapal_and_all_role_tables_have_pagination(): void
    {
        $roles = Role::pluck('role_id', 'slug');
        $this->actAsRole('super-admin');

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Staff Kapal',
            'role_id' => $roles['staff-crewing'],
            'username' => 'staff.kapal',
            'temp_password' => 'Pass#1234',
        ])->assertStatus(201);
        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Exec Kapal',
            'role_id' => $roles['crewing-executive'],
            'username' => 'exec.kapal',
            'temp_password' => 'Pass#1234',
        ])->assertStatus(201);
        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Kru Kapal Uji',
            'role_id' => $roles['kru-kapal'],
            'username' => 'kru.kapaluji',
            'temp_password' => 'Pass#1234',
        ])->assertStatus(201);

        $staff = User::where('email', 'staff.kapal@staff.andalan.co.id')->firstOrFail();
        $exec = User::where('email', 'exec.kapal@executive.andalan.co.id')->firstOrFail();
        $kruUser = User::where('email', 'kru.kapaluji@kru.andalan.co.id')->firstOrFail();

        $this->actingAs($staff);

        // Create unused vessel & active vessel
        $unusedId = $this->postJson('/staff-crewing/kapal', [
            'nama_kapal' => 'MV Sementara',
            'kategori_kapal' => 'Container Vessel',
            'total_kru' => 15,
            'lokasi_kapal' => 'Pelabuhan Tanjung Priok',
            'status' => 'Sedang Berlayar',
        ])->assertStatus(201)->json('vessel.id');

        // Edit unused vessel
        $this->putJson("/staff-crewing/kapal/{$unusedId}", [
            'nama_kapal' => 'AHTS Andalan Updated',
            'kategori_kapal' => 'AHTS',
            'total_kru' => 22,
            'lokasi_kapal' => 'Pelabuhan Kalimantan',
            'status' => 'Tidak Berlayar',
        ])->assertOk()
            ->assertJsonPath('vessel.nama_kapal', 'AHTS Andalan Updated')
            ->assertJsonPath('vessel.kategori_kapal', 'AHTS')
            ->assertJsonPath('vessel.total_kru', 22)
            ->assertJsonPath('vessel.status', 'Tidak Berlayar');

        $this->assertDatabaseHas('kapal', [
            'kapal_id' => $unusedId,
            'nama_kapal' => 'AHTS Andalan Updated',
            'jenis_kapal' => 'AHTS',
            'kapasitas_kru' => 22,
            'lokasi_kapal' => 'Pelabuhan Kalimantan',
            'status_kapal' => 'Sandar',
        ]);

        $this->assertDatabaseHas('log_aktivitas', ['aksi' => 'UPDATE_KAPAL', 'referensi_id' => $unusedId]);

        // Delete unused vessel succeeds
        $this->deleteJson("/staff-crewing/kapal/{$unusedId}")->assertOk();
        $this->assertDatabaseMissing('kapal', ['kapal_id' => $unusedId]);
        $this->assertDatabaseHas('log_aktivitas', ['aksi' => 'DELETE_KAPAL', 'referensi_id' => $unusedId]);

        // Create active vessel with 2 onboard crews
        $busyId = $this->postJson('/staff-crewing/kapal', [
            'nama_kapal' => 'MV Sibuk',
            'kategori_kapal' => 'Tugboat',
            'total_kru' => 4,
            'lokasi_kapal' => 'Pelabuhan Banyuwangi',
            'status' => 'Sedang Berlayar',
        ])->assertStatus(201)->json('vessel.id');

        $this->postJson('/staff-crewing/kru', [
            'nama_lengkap' => 'Kru Kapal Uji',
            'posisi' => 'Nahkoda',
            'kontak' => '081211112222',
            'domisili' => 'Surabaya',
            'sertif_nomor' => 'SRT-KP-01',
            'sertif_exp' => now()->addYear()->toDateString(),
            'mcu_nomor' => 'MCU-KP-01',
            'mcu_exp' => now()->subDays(5)->toDateString(),
            'seaman_book_nomor' => 'SB-KP-01',
            'seaman_book_exp' => now()->addYear()->toDateString(),
        ])->assertStatus(201);

        $this->postJson('/staff-crewing/kru', [
            'nama_lengkap' => 'Budi Kedua',
            'posisi' => 'Chef',
            'kontak' => '081233334444',
            'domisili' => 'Jakarta',
            'sertif_nomor' => 'SRT-KP-02',
            'sertif_exp' => now()->addYear()->toDateString(),
            'mcu_nomor' => 'MCU-KP-02',
            'mcu_exp' => now()->addYear()->toDateString(),
            'seaman_book_nomor' => 'SB-KP-02',
            'seaman_book_exp' => now()->addYear()->toDateString(),
        ])->assertStatus(201);

        // Board both crews via SPM
        $this->actingAs($exec);
        $this->postJson('/crewing-executive/surat-mutasi', [
            'nama_kapal' => 'MV Sibuk',
            'pelabuhan' => 'Pelabuhan Banyuwangi',
            'no_surat' => '077/SPM-AML/CREW/XII/2026',
            'tgl_efektif' => now()->toDateString(),
            'posisi_penandatangan' => 'Crewing Executive',
            'kru_list' => [
                ['namaOn' => 'Kru Kapal Uji', 'posisiOn' => 'Nahkoda'],
                ['namaOn' => 'Budi Kedua', 'posisiOn' => 'Chef'],
            ],
        ])->assertStatus(201);

        // Reducing capacity below 2 active onboard crews is rejected (422)
        $this->actingAs($staff);
        $this->putJson("/staff-crewing/kapal/{$busyId}", [
            'nama_kapal' => 'MV Sibuk',
            'kategori_kapal' => 'Tugboat',
            'total_kru' => 1,
            'lokasi_kapal' => 'Pelabuhan Banyuwangi',
            'status' => 'Sedang Berlayar',
        ])->assertStatus(422);

        // Deleting vessel with related placement/mutasi is rejected (422)
        $this->deleteJson("/staff-crewing/kapal/{$busyId}")->assertStatus(422);
        $this->assertDatabaseHas('kapal', ['kapal_id' => $busyId]);

        // Stale document status auto-syncs across Head Support monitoring
        DokumenKru::where('nomor_dokumen', 'MCU-KP-01')->update(['status_validasi' => 'Mendekati Expire']);
        $this->actAsRole('head-support');
        $this->get('/head-support/monitoring-mcu')->assertOk();
        $this->assertDatabaseHas('dokumen_kru', [
            'nomor_dokumen' => 'MCU-KP-01',
            'status_validasi' => 'Kedaluwarsa',
        ]);

        // Verify 1-15 pagination attribute is active across all role data tables
        $paginatedRoutes = [
            '/staff-crewing/kru' => 'staff-crewing',
            '/staff-crewing/roster' => 'staff-crewing',
            '/crewing-manager/dashboard' => 'crewing-manager',
            '/crewing-manager/review-plotting' => 'crewing-manager',
            '/crewing-manager/riwayat-review' => 'crewing-manager',
            '/crewing-executive/dashboard' => 'crewing-executive',
            '/crewing-executive/plotting-kru' => 'crewing-executive',
            '/crewing-executive/calling-kru' => 'crewing-executive',
            '/crewing-executive/riwayat-mutasi' => 'crewing-executive',
            '/head-support/dashboard' => 'head-support',
            '/head-support/monitoring-mcu' => 'head-support',
            '/super-admin/manajemen-pengguna' => 'super-admin',
            '/super-admin/log-aktivitas' => 'super-admin',
        ];
        foreach ($paginatedRoutes as $uri => $roleSlug) {
            $this->actAsRole($roleSlug);
            $this->get($uri)->assertOk()->assertSee('data-paginate="15"', false);
        }

        $this->actingAs($staff);
        $this->get('/staff-crewing/kru')->assertDontSee('pelaut terdaftar');

        $this->actingAs($kruUser);
        $this->get('/kru-kapal/jadwal-penugasan')->assertOk()->assertSee('data-paginate="15"', false);
        $this->get('/kru-kapal/dokumen-saya')->assertOk()->assertSee('data-paginate="15"', false);
    }

    /**
     * DemoDataSeeder is idempotent with data spanning Jul-Dec 2026, Staff dashboard hides Status Kru filter,
     * dashboard cards have no hover lift pop-up classes, and period filters auto-expand on new months.
     */
    public function test_dynamic_period_filters_dashboard_hover_and_idempotent_demo_seeder(): void
    {
        $this->seed(DemoDataSeeder::class);
        $kruCount = Kru::count();
        $ccCount = CrewChange::count();
        $mutCount = RiwayatMutasi::count();
        $penCount = Penempatan::count();

        // Re-seeding must not create duplicate records
        $this->seed(DemoDataSeeder::class);
        $this->assertSame($kruCount, Kru::count());
        $this->assertSame($ccCount, CrewChange::count());
        $this->assertSame($mutCount, RiwayatMutasi::count());
        $this->assertSame($penCount, Penempatan::count());
        $this->assertGreaterThanOrEqual(37, $kruCount);

        // Staff dashboard no longer shows Status Kru filter
        $this->actAsRole('staff-crewing');
        $staffDash = $this->get('/staff-crewing/dashboard')->assertOk();
        $staffDash->assertDontSee('filterStatusKru');
        $staffDash->assertDontSee('Status Kru:');

        // All role pages have no card hover lift/shadow pop-up classes
        $allRolePages = [
            '/staff-crewing/dashboard' => 'staff-crewing',
            '/staff-crewing/kru' => 'staff-crewing',
            '/staff-crewing/kapal' => 'staff-crewing',
            '/staff-crewing/dokumen' => 'staff-crewing',
            '/staff-crewing/roster' => 'staff-crewing',
            '/crewing-manager/dashboard' => 'crewing-manager',
            '/crewing-manager/review-plotting' => 'crewing-manager',
            '/crewing-manager/riwayat-review' => 'crewing-manager',
            '/crewing-executive/dashboard' => 'crewing-executive',
            '/crewing-executive/plotting-kru' => 'crewing-executive',
            '/crewing-executive/surat-mutasi' => 'crewing-executive',
            '/crewing-executive/calling-kru' => 'crewing-executive',
            '/crewing-executive/riwayat-mutasi' => 'crewing-executive',
            '/head-support/dashboard' => 'head-support',
            '/head-support/monitoring-mcu' => 'head-support',
            '/super-admin/dashboard' => 'super-admin',
            '/super-admin/manajemen-pengguna' => 'super-admin',
            '/super-admin/log-aktivitas' => 'super-admin',
            '/kru-kapal/dashboard' => 'kru-kapal',
            '/kru-kapal/jadwal-penugasan' => 'kru-kapal',
            '/kru-kapal/dokumen-saya' => 'kru-kapal',
            '/kru-kapal/profil-pelaut' => 'kru-kapal',
        ];
        foreach ($allRolePages as $uri => $roleSlug) {
            $this->actAsRole($roleSlug);
            $this->get($uri)
                ->assertOk()
                ->assertDontSee('hover:-translate-y', false)
                ->assertDontSee('hover:shadow-lg', false)
                ->assertDontSee('hover:shadow-md', false);
        }

        // Data Kapal shows 3 summary cards (Total Kapal, Sedang Berlayar, Tidak Berlayar) instead of header pills, keeping Filter Status
        $this->actAsRole('staff-crewing');
        $this->get('/staff-crewing/kapal')
            ->assertOk()
            ->assertSee('Total Kapal')
            ->assertSee('Sedang Berlayar')
            ->assertSee('Tidak Berlayar')
            ->assertSee('Filter Status:')
            ->assertDontSee('Kapal Sedang Berlayar');

        // Dynamic period options include Jul-Dec 2026 and auto-add Januari 2027 when entering new month
        try {
            $this->travelTo(now()->setDate(2026, 12, 17));
            $opts = FormatTanggal::periodeBulanOptions(CrewChange::pluck('tanggal_rencana'), false);
            $values = array_column($opts, 'value');
            $this->assertSame(['2026-12', '2026-11', '2026-10', '2026-09', '2026-08', '2026-07'], $values);

            foreach ([
                '/staff-crewing/dashboard' => 'staff-crewing',
                '/staff-crewing/roster' => 'staff-crewing',
                '/crewing-manager/dashboard' => 'crewing-manager',
                '/crewing-manager/riwayat-review' => 'crewing-manager',
                '/crewing-executive/plotting-kru' => 'crewing-executive',
                '/crewing-executive/riwayat-mutasi' => 'crewing-executive',
            ] as $uri => $roleSlug) {
                $this->actAsRole($roleSlug);
                $this->get($uri)
                    ->assertOk()
                    ->assertSee('value="2026-07"', false)
                    ->assertSee('Juli 2026')
                    ->assertSee('Agustus 2026')
                    ->assertSee('Desember 2026');
            }

            // Enter January 2027 -> Januari 2027 automatically appears
            $this->travelTo(now()->setDate(2027, 1, 5));
            $this->actAsRole('staff-crewing');
            $this->get('/staff-crewing/dashboard')
                ->assertOk()
                ->assertSee('value="2027-01"', false)
                ->assertSee('Januari 2027');
            $this->actAsRole('crewing-manager');
            $this->get('/crewing-manager/dashboard')
                ->assertOk()
                ->assertSee('value="2027-01"', false)
                ->assertSee('Januari 2027');
        } finally {
            $this->travelBack();
        }
    }

    /**
     * Dashboard KPI badges display daily addition counts (not hardcoded percentages),
     * and dashboard filters affect KPI cards, charts, and matrices across all operational roles.
     */
    public function test_dashboard_filters_update_kpi_cards_charts_and_daily_badges(): void
    {
        try {
            $this->travelTo(now()->setDate(2026, 12, 17)->setTime(14, 0));
            $this->seed(DemoDataSeeder::class);

            // Staff Crewing: unfiltered shows 37 demo crews & +2 hari ini (no hardcoded +4%)
            $this->actAsRole('staff-crewing');
            $staffAll = $this->get('/staff-crewing/dashboard')
                ->assertOk()
                ->assertDontSee('+4%')
                ->assertSee('+2 hari ini')
                ->assertViewHas('totalKru', 37)
                ->assertViewHas('kruAddedToday', 2);

            // Staff Crewing: filter Periode Agustus 2026 -> totalKru = 6 added in Aug 2026, kruAddedToday = 0, onboard/offboard reflect Aug 2026
            $staffAug = $this->get('/staff-crewing/dashboard?periode=2026-08')
                ->assertOk()
                ->assertSee('Kru Ditambahkan')
                ->assertSee('Periode Agustus 2026')
                ->assertSee('+0 hari ini')
                ->assertViewHas('totalKru', 6)
                ->assertViewHas('kruAddedToday', 0);

            $augOnboard = $staffAug->viewData('kruOnboard');
            $augOffboard = $staffAug->viewData('kruOffboard');
            $this->assertGreaterThan(0, $augOnboard);
            $this->assertGreaterThan(0, $augOffboard);
            $this->assertSame($augOnboard + $augOffboard, $staffAug->viewData('donutTotal'));
            $this->assertNotSame($staffAll->viewData('docChartCounts'), $staffAug->viewData('docChartCounts'));

            // Staff Crewing: filter Kapal narrows totalKru below 37
            $staffVessel = $this->get('/staff-crewing/dashboard?kapal=' . urlencode('MV Andalan Nusantara'))
                ->assertOk();
            $this->assertLessThan(37, $staffVessel->viewData('totalKru'));
            $this->assertGreaterThan(0, $staffVessel->viewData('totalKru'));

            // Crewing Manager: no hardcoded % badges, filter updates KPIs & matrix
            $this->actAsRole('crewing-manager');
            $mgrAll = $this->get('/crewing-manager/dashboard')
                ->assertOk()
                ->assertDontSee('+20%')
                ->assertDontSee('+17%')
                ->assertDontSee('-11%')
                ->assertSee('hari ini');

            $mgrAug = $this->get('/crewing-manager/dashboard?periode=2026-08&kapal=' . urlencode('SV Andalan Logistik'))
                ->assertOk()
                ->assertViewHas('kebutuhanKru', 1)
                ->assertViewHas('belumDitentukan', 1);
            $this->assertCount(1, $mgrAug->viewData('kapalMatrix'));
            $this->assertGreaterThan($mgrAug->viewData('kebutuhanKru'), $mgrAll->viewData('kebutuhanKru'));

            // Crewing Executive: filter updates KPIs & realisasi chart
            $this->actAsRole('crewing-executive');
            $execAll = $this->get('/crewing-executive/dashboard')->assertOk();
            $execFiltered = $this->get('/crewing-executive/dashboard?kapal=' . urlencode('MV Andalan Nusantara'))->assertOk();
            $this->assertCount(1, $execFiltered->viewData('kapalRealisasi'));
            $this->assertLessThan($execAll->viewData('totalCalling'), $execFiltered->viewData('totalCalling'));

            // Head of Support: filter updates KPIs & rankings
            $this->actAsRole('head-support');
            $hsAll = $this->get('/head-support/dashboard')->assertOk();
            $hsFiltered = $this->get('/head-support/dashboard?kapal=' . urlencode('MV Andalan Nusantara'))->assertOk();
            $this->assertCount(1, $hsFiltered->viewData('peringkatKapal'));
            $this->assertLessThan($hsAll->viewData('totalKruAktif'), $hsFiltered->viewData('totalKruAktif'));
        } finally {
            $this->travelBack();
        }
    }

    /**
     * UAT refinements: RBAC enforcement, Crewing Manager take-over plotting, 3-month standard contracts,
     * 30-day document expiry threshold, cross-role onboard manifest (with Nahkoda & onboard/offboard dates),
     * and real protected PDF/image document upload & download.
     */
    public function test_rbac_three_month_contract_onboard_manifest_and_real_document_upload(): void
    {
        Storage::fake('public');

        // 1. Guest blocked from protected routes & /dashboard
        $this->get('/staff-crewing/dashboard')->assertRedirect(route('login'));
        $this->get('/crewing-manager/dashboard')->assertRedirect(route('login'));
        $this->get('/super-admin/manajemen-pengguna')->assertRedirect(route('login'));
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->getJson('/notifikasi')->assertStatus(401);

        $staff = $this->actAsRole('staff-crewing');
        $this->get('/dashboard')->assertRedirect(route('staff-crewing.dashboard'));
        $this->get('/super-admin/manajemen-pengguna')->assertStatus(403);
        $this->get('/crewing-executive/dashboard')->assertStatus(403);
        $this->postJson('/super-admin/manajemen-pengguna', ['name' => 'Nope'])->assertStatus(403);

        // Inactive user is logged out and rejected
        $roles = Role::pluck('role_id', 'slug');
        $inactive = User::create([
            'role_id' => $roles['staff-crewing'],
            'username' => 'staff.nonaktif',
            'name' => 'Staff Nonaktif',
            'email' => 'staff.nonaktif@staff.andalan.co.id',
            'password' => Hash::make('Pass#2026'),
            'status' => 'Non-Aktif',
        ]);
        $this->actingAs($inactive)->get('/staff-crewing/dashboard')->assertRedirect(route('login'));
        $this->assertGuest();

        // 2. Staff uploads real PDF/JPG files and verifies 30-day expiry threshold
        $this->actingAs($staff);
        $kruUser = User::create([
            'role_id' => $roles['kru-kapal'],
            'username' => 'kapt.uji',
            'name' => 'Capt. Arya Samudra',
            'email' => 'kapt.uji@kru.andalan.co.id',
            'password' => Hash::make('Pass#2026'),
            'status' => 'Aktif',
        ]);
        $otherKruUser = User::create([
            'role_id' => $roles['kru-kapal'],
            'username' => 'kru.lain',
            'name' => 'Kru Lain',
            'email' => 'kru.lain@kru.andalan.co.id',
            'password' => Hash::make('Pass#2026'),
            'status' => 'Aktif',
        ]);

        $this->postJson('/staff-crewing/kapal', [
            'nama_kapal' => 'MV Baruna Manifest',
            'kategori_kapal' => 'Container Vessel',
            'total_kru' => 12,
            'lokasi_kapal' => 'Pelabuhan Tanjung Priok',
            'status' => 'Sedang Berlayar',
        ])->assertStatus(201);

        $expSoon = now()->addDays(25)->toDateString(); // <= 30 hari -> Mendekati Expire
        $expSafe = now()->addDays(45)->toDateString(); // > 30 hari -> Valid

        $kruRes = $this->post('/staff-crewing/kru', [
            'nama_lengkap' => 'Capt. Arya Samudra',
            'posisi' => 'Nahkoda',
            'kontak' => '081277778888',
            'domisili' => 'Jakarta',
            'email' => 'kapt.uji@kru.andalan.co.id',
            'sertif_nomor' => 'SRT-REAL-01',
            'sertif_exp' => $expSoon,
            'sertif_file' => UploadedFile::fake()->create('sertifikat_arya.pdf', 120, 'application/pdf'),
            'mcu_nomor' => 'MCU-REAL-01',
            'mcu_exp' => $expSafe,
            'mcu_file' => UploadedFile::fake()->create('mcu_arya.png', 50, 'image/png'),
            'seaman_book_nomor' => 'SB-REAL-01',
            'seaman_book_exp' => now()->addYear()->toDateString(),
            'seaman_book_file' => UploadedFile::fake()->create('sb_arya.pdf', 90, 'application/pdf'),
        ], ['Accept' => 'application/json'])->assertStatus(201);

        $crewPayload = $kruRes->json('crew');
        $this->assertTrue($crewPayload['sertif_has_file']);
        $this->assertSame('Segera Berakhir', $crewPayload['sertif_status']);
        $this->assertSame('warning', $crewPayload['sertif_status_key']);
        $this->assertSame('Fit to Sea Duty', $crewPayload['mcu_status']); // 45 days is Valid under 30-day rule
        $this->assertSame('valid', $crewPayload['mcu_status_key']);

        $sertifDoc = DokumenKru::where('nomor_dokumen', 'SRT-REAL-01')->firstOrFail();
        $mcuDoc = DokumenKru::where('nomor_dokumen', 'MCU-REAL-01')->firstOrFail();
        $this->assertSame('Mendekati Expire', $sertifDoc->status_validasi);
        $this->assertSame('Valid', $mcuDoc->status_validasi);
        Storage::disk('public')->assertExists($sertifDoc->file_path);
        Storage::disk('public')->assertExists($mcuDoc->file_path);

        // Staff, owner Kru can view/download; another Kru is blocked (403)
        $this->get(route('dokumen.file', $sertifDoc->dokumen_id))->assertOk();
        $this->get(route('dokumen.file', $sertifDoc->dokumen_id) . '?download=1')->assertOk()->assertDownload();
        $this->actingAs($kruUser)->get(route('dokumen.file', $sertifDoc->dokumen_id))->assertOk();
        $this->actingAs($otherKruUser)->get(route('dokumen.file', $sertifDoc->dokumen_id))->assertStatus(403);

        // 3. Crewing Manager can take over Plotting Roster and stays attributed as dibuat_oleh
        $manager = $this->actAsRole('crewing-manager');
        $this->get('/staff-crewing/roster')
            ->assertOk()
            ->assertSee('Review Plotting'); // Manager sidebar preserved
        $this->get('/staff-crewing/kru')->assertStatus(403); // Still blocked from Staff-only Data Kru

        $tglEfektif = now()->addDays(2)->startOfDay();
        $rosterRes = $this->postJson('/staff-crewing/roster', [
            'kapal' => 'MV Baruna Manifest',
            'pelabuhan' => 'Pelabuhan Tanjung Priok',
            'tanggal' => $tglEfektif->toDateString(),
            'catatan' => 'Take over plotting oleh Crewing Manager.',
            'as_draft' => false,
            'crews' => [
                ['nama' => 'Capt. Arya Samudra', 'posisi' => 'Nahkoda'],
            ],
        ])->assertStatus(201);

        $ccId = $rosterRes->json('roster.id');
        $this->assertSame('3 Bulan', $rosterRes->json('roster.durasi'));
        $this->assertDatabaseHas('crew_change', [
            'cc_id' => $ccId,
            'dibuat_oleh' => $manager->id,
        ]);

        $this->postJson("/crewing-manager/review-plotting/{$ccId}/approve", [
            'catatan' => 'Disetujui untuk diterbitkan SPM.',
        ])->assertOk();

        // 4. Issuing SPM creates a 3-month Penempatan (durasi_kontrak_bulan = 3)
        $this->actAsRole('crewing-executive');
        $this->postJson('/crewing-executive/surat-mutasi', [
            'ref_plotting' => $ccId,
            'nama_kapal' => 'MV Baruna Manifest',
            'pelabuhan' => 'Pelabuhan Tanjung Priok',
            'no_surat' => '099/SPM-AML/CREW/XII/2026',
            'tgl_efektif' => $tglEfektif->toDateString(),
            'posisi_penandatangan' => 'Crewing Executive',
            'kru_list' => [
                ['namaOn' => 'Capt. Arya Samudra', 'posisiOn' => 'Nahkoda'],
            ],
        ])->assertStatus(201);

        $expectedOff = $tglEfektif->copy()->addMonths(3);
        $pen = Penempatan::whereHas('kru', fn($q) => $q->where('nama_lengkap', 'Capt. Arya Samudra'))->firstOrFail();
        $this->assertSame(3, (int) $pen->durasi_kontrak_bulan);
        $this->assertSame($expectedOff->toDateString(), $pen->rencana_offboard->toDateString());

        // 5. Cross-role onboard manifest panel & Data Kapal show Nahkoda, tglOnboard, tglOffboard
        $tglOnStr = FormatTanggal::tanggal($tglEfektif);
        $tglOffStr = FormatTanggal::tanggal($expectedOff);

        foreach ([
            '/staff-crewing/dashboard' => 'staff-crewing',
            '/crewing-manager/dashboard' => 'crewing-manager',
            '/crewing-executive/dashboard' => 'crewing-executive',
            '/head-support/dashboard' => 'head-support',
        ] as $uri => $roleSlug) {
            $this->actAsRole($roleSlug);
            $this->get($uri)
                ->assertOk()
                ->assertSee('Monitoring Kru Onboard per Kapal')
                ->assertSee('MV Baruna Manifest')
                ->assertSee('Capt. Arya Samudra')
                ->assertSee($tglOnStr)
                ->assertSee($tglOffStr);
        }

        $this->actAsRole('staff-crewing');
        $this->get('/staff-crewing/kapal')
            ->assertOk()
            ->assertSee('TANGGAL ONBOARD')
            ->assertSee($tglOnStr)
            ->assertSee($tglOffStr);

        // Legacy static monitoring-armada view must remain deleted
        $this->assertFileDoesNotExist(resource_path('views/roles/crewing-manager/monitoring-armada.blade.php'));

        // Proxied Cloudflare HTTPS requests always force https links and built assets (never localhost:5173)
        if (file_exists(public_path('build/manifest.json'))) {
            $this->withServerVariables([
                'HTTP_HOST' => 'demo-baruna.trycloudflare.com',
                'HTTP_X_FORWARDED_HOST' => 'demo-baruna.trycloudflare.com',
                'HTTP_X_FORWARDED_PROTO' => 'https',
            ])
                ->get('/login')
                ->assertOk()
                ->assertSee('https://demo-baruna.trycloudflare.com/build/', false)
                ->assertDontSee('5173', false);
        }
    }

    public function test_dokumen_kru_supports_remote_supabase_disk_and_serves_uploaded_file(): void
    {
        Storage::fake('supabase');
        config()->set('filesystems.dokumen_disk', 'supabase');
        config()->set('filesystems.vercel_max_upload_kb', 4096);

        $this->assertSame('4 MB', DokumenKru::maxUploadLabel());

        $this->actAsRole('staff-crewing');
        $response = $this->postJson('/staff-crewing/dokumen', [
            'kru' => 'Budi Santoso',
            'posisi' => 'Nahkoda',
            'jenis' => 'Sertifikat',
            'nomor' => 'SERTIF-SUPA-001',
            'expired' => now()->addYear()->toDateString(),
            'status' => 'Valid',
            'file' => UploadedFile::fake()->create('sertifikat_budi.pdf', 150, 'application/pdf'),
        ]);

        $response->assertCreated()->assertJsonPath('ok', true);

        $doc = DokumenKru::where('nomor_dokumen', 'SERTIF-SUPA-001')->firstOrFail();
        $this->assertTrue($doc->fileExistsInStorage());
        $this->assertTrue($doc->hasPhysicalFile());
        Storage::disk('supabase')->assertExists($doc->file_path);

        $this->get('/dokumen/' . $doc->dokumen_id . '/file?download=1')
            ->assertOk();

        $doc->deletePhysicalFile();
        Storage::disk('supabase')->assertMissing($doc->file_path);
    }

    public function test_vercel_setup_route_requires_valid_token(): void
    {
        config()->set('app.vercel_setup_token', null);
        $this->get('/_vercel-migrate')->assertNotFound();

        config()->set('app.vercel_setup_token', 'vercel-setup-secret-123');
        $this->get('/_vercel-migrate')->assertNotFound();
        $this->get('/_vercel-migrate?token=wrong-token')->assertNotFound();

        $this->getJson('/_vercel-migrate?token=vercel-setup-secret-123')
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'seeded' => false,
                'users_count' => 1,
            ]);
    }

    public function test_post_too_large_exception_renders_informative_json_message(): void
    {
        $request = \Illuminate\Http\Request::create(
            '/staff-crewing/kru',
            'POST',
            server: ['HTTP_ACCEPT' => 'application/json']
        );

        $response = $this->app->make(\Illuminate\Contracts\Debug\ExceptionHandler::class)
            ->render($request, new \Illuminate\Http\Exceptions\PostTooLargeException());

        $this->assertSame(413, $response->getStatusCode());
        $payload = json_decode((string) $response->getContent(), true);
        $this->assertFalse($payload['ok'] ?? true);
        $this->assertStringContainsString('melebihi batas maksimal server', $payload['message'] ?? '');
    }

    /**
     * UAT 19-20 Dec 2026 fixes:
     * 1. Super Admin Kru Kapal creation auto-creates linked Data Kru & prevents duplicate Kru IDs.
     * 2. Plotting strictly enforces valid talent-pool crews (rejects empty/random/duplicate rows).
     * 3. Crewing Manager take-over auto-approves straight to Crewing Executive (no Manager-to-Manager loop).
     * 4. Ketersediaan & Kebutuhan Kru visible on Staff Crewing & Crewing Executive dashboards.
     * 5. Manager Review Plotting table displays Nama Kru & Jabatan upfront and Tanggal/Pengusul in Detail.
     * 6. Logout positioned at top-right (near profile) + mobile drawer close controls.
     */
    public function test_uat_dec20_feedback_fixes_validation_dedup_availability_review_and_layout(): void
    {
        $roles = Role::pluck('role_id', 'slug');
        $this->actAsRole('super-admin');

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Staff UAT20',
            'role_id' => $roles['staff-crewing'],
            'username' => 'staff.uat20',
            'temp_password' => 'Uat#2026',
        ])->assertStatus(201);

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Manager UAT20',
            'role_id' => $roles['crewing-manager'],
            'username' => 'mgr.uat20',
            'temp_password' => 'Uat#2026',
        ])->assertStatus(201);

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Exec UAT20',
            'role_id' => $roles['crewing-executive'],
            'username' => 'exec.uat20',
            'temp_password' => 'Uat#2026',
        ])->assertStatus(201);

        // 1. Super Admin creates Kru Kapal account "Bejo" -> auto-creates linked baseline Data Kru
        $bejoUserRes = $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Bejo Santoso',
            'role_id' => $roles['kru-kapal'],
            'username' => 'bejo.santoso',
            'temp_password' => 'Bejo#2026',
        ])->assertStatus(201);

        $autoKruId = $bejoUserRes->json('user.kruId');
        $this->assertNotEmpty($autoKruId);
        $this->assertDatabaseHas('kru', [
            'kru_id' => $autoKruId,
            'nama_lengkap' => 'Bejo Santoso',
        ]);

        $staff = User::where('email', 'staff.uat20@staff.andalan.co.id')->firstOrFail();
        $manager = User::where('email', 'mgr.uat20@manager.andalan.co.id')->firstOrFail();
        $executive = User::where('email', 'exec.uat20@executive.andalan.co.id')->firstOrFail();

        // Staff Crewing immediately sees Bejo in Data Kru!
        $this->actingAs($staff);
        $this->get('/staff-crewing/kru')->assertOk()->assertSee('Bejo Santoso')->assertSee($autoKruId);

        // Completing Bejo via POST /staff-crewing/kru completes the baseline record IN-PLACE (same ID, NO duplicate!)
        $completeRes = $this->postJson('/staff-crewing/kru', [
            'nama_lengkap' => 'Bejo Santoso',
            'posisi' => 'Chief Officer',
            'kontak' => '081277770001',
            'domisili' => 'Semarang',
            'sertif_nomor' => 'SRT-BEJO-01',
            'sertif_exp' => now()->addYear()->toDateString(),
            'mcu_nomor' => 'MCU-BEJO-01',
            'mcu_exp' => now()->addYear()->toDateString(),
            'seaman_book_nomor' => 'SB-BEJO-01',
            'seaman_book_exp' => now()->addYear()->toDateString(),
        ])->assertStatus(201);

        $this->assertSame($autoKruId, $completeRes->json('crew.id'));
        $this->assertSame(1, Kru::where('nama_lengkap', 'Bejo Santoso')->count());

        // 2. Submitting Bejo a second time (double submit / glitch retry) MUST be rejected with 422!
        $this->postJson('/staff-crewing/kru', [
            'nama_lengkap' => 'Bejo Santoso',
            'posisi' => 'Chief Officer',
            'kontak' => '081277770001',
            'domisili' => 'Semarang',
            'sertif_nomor' => 'SRT-BEJO-01',
            'sertif_exp' => now()->addYear()->toDateString(),
            'mcu_nomor' => 'MCU-BEJO-01',
            'mcu_exp' => now()->addYear()->toDateString(),
            'seaman_book_nomor' => 'SB-BEJO-01',
            'seaman_book_exp' => now()->addYear()->toDateString(),
        ])->assertStatus(422);
        $this->assertSame(1, Kru::where('nama_lengkap', 'Bejo Santoso')->count());

        // 3. Strict talent pool validation on Plotting Roster
        $this->postJson('/staff-crewing/kapal', [
            'nama_kapal' => 'SV Andalan Uji',
            'kategori_kapal' => 'Offshore Supply Vessel',
            'total_kru' => 24,
            'lokasi_kapal' => 'Pelabuhan Tanjung Priok',
            'status' => 'Sedang Berlayar',
        ])->assertStatus(201);

        // Empty crews -> 422
        $this->postJson('/staff-crewing/roster', [
            'kapal' => 'SV Andalan Uji',
            'pelabuhan' => 'Pelabuhan Tanjung Priok',
            'tanggal' => now()->addDays(5)->toDateString(),
            'as_draft' => false,
            'crews' => [],
        ])->assertStatus(422);

        // Whitespace-only crew name -> 422
        $this->postJson('/staff-crewing/roster', [
            'kapal' => 'SV Andalan Uji',
            'pelabuhan' => 'Pelabuhan Tanjung Priok',
            'tanggal' => now()->addDays(5)->toDateString(),
            'as_draft' => false,
            'crews' => [['nama' => '   ', 'posisi' => 'Chief Officer']],
        ])->assertStatus(422);

        // Random non-pool name -> 422
        $this->postJson('/staff-crewing/roster', [
            'kapal' => 'SV Andalan Uji',
            'pelabuhan' => 'Pelabuhan Tanjung Priok',
            'tanggal' => now()->addDays(5)->toDateString(),
            'as_draft' => false,
            'crews' => [['nama' => 'Nama Ngawur Non Pool', 'posisi' => 'Able Seaman']],
        ])->assertStatus(422);

        // Duplicate crew in same plotting -> 422
        $this->postJson('/staff-crewing/roster', [
            'kapal' => 'SV Andalan Uji',
            'pelabuhan' => 'Pelabuhan Tanjung Priok',
            'tanggal' => now()->addDays(5)->toDateString(),
            'as_draft' => false,
            'crews' => [
                ['kru_id' => $autoKruId, 'nama' => 'Bejo Santoso', 'posisi' => 'Chief Officer'],
                ['kru_id' => $autoKruId, 'nama' => 'Bejo Santoso', 'posisi' => 'Chief Officer'],
            ],
        ])->assertStatus(422);

        // Valid pool crew by Staff -> Menunggu Review (201)
        $staffPlot = $this->postJson('/staff-crewing/roster', [
            'kapal' => 'SV Andalan Uji',
            'pelabuhan' => 'Pelabuhan Tanjung Priok',
            'tanggal' => now()->addDays(5)->toDateString(),
            'as_draft' => false,
            'crews' => [
                ['kru_id' => $autoKruId, 'nama' => 'Bejo Santoso', 'posisi' => 'Chief Officer'],
            ],
        ])->assertStatus(201);
        $this->assertDatabaseHas('crew_change', [
            'cc_id' => $staffPlot->json('roster.id'),
            'status_crew_change' => 'Menunggu Review',
        ]);

        // 4. Crewing Manager take-over submits straight to Disetujui Manager -> notifies Executive (no Manager-to-Manager loop!)
        $this->actingAs($manager);
        $mgrPlot = $this->postJson('/staff-crewing/roster', [
            'kapal' => 'SV Andalan Uji',
            'pelabuhan' => 'Pelabuhan Kalimantan',
            'tanggal' => now()->addDays(8)->toDateString(),
            'as_draft' => false,
            'crews' => [
                ['kru_id' => $autoKruId, 'nama' => 'Bejo Santoso', 'posisi' => 'Chief Officer'],
            ],
        ])->assertStatus(201);

        $mgrCcId = $mgrPlot->json('roster.id');
        $this->assertDatabaseHas('crew_change', [
            'cc_id' => $mgrCcId,
            'dibuat_oleh' => $manager->id,
            'direview_oleh' => $manager->id,
            'status_crew_change' => 'Disetujui Manager',
        ]);
        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $executive->id,
            'judul' => 'Plotting Disetujui, Siap Terbit SPM',
        ]);

        // 5. Manager Review Plotting table shows Nama Kru & Jabatan upfront and moves Tanggal/Pengusul into Detail
        $this->get('/crewing-manager/review-plotting')
            ->assertOk()
            ->assertSee('NAMA KRU &amp; JABATAN', false)
            ->assertDontSee('TANGGAL &amp; PENGUSUL', false)
            ->assertSee('Tanggal Pengajuan:')
            ->assertSee('Bejo Santoso')
            ->assertSee('Chief Officer');

        // 6. Ketersediaan & Kebutuhan Kru panel visible on Staff Crewing & Crewing Executive dashboards
        $this->actingAs($staff);
        $this->get('/staff-crewing/dashboard')
            ->assertOk()
            ->assertSee('Ketersediaan dan Kebutuhan Kru')
            ->assertSee('Ketersediaan Kru di Talent Pool per Posisi')
            ->assertDontSee('dusk="btn-logout-header"', false)
            ->assertDontSee('Akhiri sesi akun ini')
            ->assertDontSee('PT Andalan &bull; Crewing System', false)
            ->assertSee('dusk="btn-logout-dropdown"', false)
            ->assertSee('id="mobileCloseBtn"', false);

        $this->actingAs($executive);
        $this->get('/crewing-executive/dashboard')
            ->assertOk()
            ->assertSee('Ketersediaan dan Kebutuhan Kru')
            ->assertSee('Ketersediaan Kru di Talent Pool per Posisi')
            ->assertSee('dusk="btn-logout-dropdown"', false);
    }
}
