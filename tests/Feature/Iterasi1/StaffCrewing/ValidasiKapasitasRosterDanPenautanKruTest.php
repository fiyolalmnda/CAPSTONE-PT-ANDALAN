<?php

namespace Tests\Feature\Iterasi1\StaffCrewing;

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\Feature\Concerns\InteractsWithAndalanFeature;
use Tests\TestCase;

class ValidasiKapasitasRosterDanPenautanKruTest extends TestCase
{
    use InteractsWithAndalanFeature;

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
        DB::table('users')->where('id', $faridUser->id)->update(['name' => 'Farid   Munadhil']);

        // Create Staff, Executive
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
                'kontak' => '0812345600'.$row['code'],
                'domisili' => 'Jakarta',
                'sertif_nomor' => 'SRT-CAP-'.$row['code'],
                'sertif_exp' => now()->addYear()->toDateString(),
                'mcu_nomor' => 'MCU-CAP-'.$row['code'],
                'mcu_exp' => now()->addYear()->toDateString(),
                'seaman_book_nomor' => 'SB-CAP-'.$row['code'],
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
}
