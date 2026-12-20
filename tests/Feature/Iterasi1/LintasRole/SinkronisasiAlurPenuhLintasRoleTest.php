<?php

namespace Tests\Feature\Iterasi1\LintasRole;

use App\Models\CallingKru;
use App\Models\LogAktivitas;
use App\Models\RiwayatMutasi;
use App\Models\Role;
use App\Models\User;
use Tests\Feature\Concerns\InteractsWithAndalanFeature;
use Tests\TestCase;

class SinkronisasiAlurPenuhLintasRoleTest extends TestCase
{
    use InteractsWithAndalanFeature;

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
}
