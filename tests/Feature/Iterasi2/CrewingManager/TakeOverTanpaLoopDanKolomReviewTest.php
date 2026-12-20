<?php

namespace Tests\Feature\Iterasi2\CrewingManager;

use App\Models\Role;
use App\Models\User;
use Tests\Feature\Concerns\InteractsWithAndalanFeature;
use Tests\TestCase;

class TakeOverTanpaLoopDanKolomReviewTest extends TestCase
{
    use InteractsWithAndalanFeature;

    /**
     * Feedback Walkthrough 2 Des + UAT 20 Des:
     * 1. Crewing Manager dapat take-over plotting dan hasil pengajuannya langsung berstatus Disetujui Manager ke Executive.
     * 2. Tabel utama Review Plotting menampilkan Nama Kru & Jabatan dan memindahkan Tanggal Pengajuan & Pengusul ke Detail.
     */
    public function test_take_over_manager_langsung_disetujui_dan_kolom_review_plotting_sesuai_feedback(): void
    {
        $roles = Role::pluck('role_id', 'slug');
        $this->actAsRole('super-admin');

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Staff Takeover FB',
            'role_id' => $roles['staff-crewing'],
            'username' => 'staff.tofb',
            'temp_password' => 'Pass#2026',
        ])->assertStatus(201);

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Manager Takeover FB',
            'role_id' => $roles['crewing-manager'],
            'username' => 'mgr.tofb',
            'temp_password' => 'Pass#2026',
        ])->assertStatus(201);

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Exec Takeover FB',
            'role_id' => $roles['crewing-executive'],
            'username' => 'exec.tofb',
            'temp_password' => 'Pass#2026',
        ])->assertStatus(201);

        $staff = User::where('email', 'staff.tofb@staff.andalan.co.id')->firstOrFail();
        $manager = User::where('email', 'mgr.tofb@manager.andalan.co.id')->firstOrFail();
        $executive = User::where('email', 'exec.tofb@executive.andalan.co.id')->firstOrFail();

        $this->actingAs($staff);
        $this->postJson('/staff-crewing/kapal', [
            'nama_kapal' => 'MV Manager Takeover',
            'kategori_kapal' => 'Container Vessel',
            'total_kru' => 15,
            'lokasi_kapal' => 'Pelabuhan Tanjung Priok',
            'status' => 'Sedang Berlayar',
        ])->assertStatus(201);

        $kruRes = $this->postJson('/staff-crewing/kru', [
            'nama_lengkap' => 'Rudi Hartono',
            'posisi' => 'Chief Officer',
            'kontak' => '081288887777',
            'domisili' => 'Jakarta',
            'sertif_nomor' => 'SRT-TO-01',
            'sertif_exp' => now()->addYear()->toDateString(),
            'mcu_nomor' => 'MCU-TO-01',
            'mcu_exp' => now()->addYear()->toDateString(),
            'seaman_book_nomor' => 'SB-TO-01',
            'seaman_book_exp' => now()->addYear()->toDateString(),
        ])->assertStatus(201);

        $kruId = $kruRes->json('crew.id');

        // Manager mengakses menu take-over plotting dengan tetap menjaga sidebar Manager & blokir Data Kru
        $this->actingAs($manager);
        $this->get('/staff-crewing/roster')->assertOk()->assertSee('Review Plotting');
        $this->get('/staff-crewing/kru')->assertStatus(403);

        // Pengajuan take-over oleh Crewing Manager langsung disetujui & diteruskan ke Executive
        $mgrPlot = $this->postJson('/staff-crewing/roster', [
            'kapal' => 'MV Manager Takeover',
            'pelabuhan' => 'Pelabuhan Kalimantan',
            'tanggal' => now()->addDays(7)->toDateString(),
            'catatan' => 'Take over oleh Crewing Manager.',
            'as_draft' => false,
            'crews' => [
                ['kru_id' => $kruId, 'nama' => 'Rudi Hartono', 'posisi' => 'Chief Officer'],
            ],
        ])->assertStatus(201);

        $ccId = $mgrPlot->json('roster.id');
        $this->assertDatabaseHas('crew_change', [
            'cc_id' => $ccId,
            'dibuat_oleh' => $manager->id,
            'direview_oleh' => $manager->id,
            'status_crew_change' => 'Disetujui Manager',
        ]);
        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $executive->id,
            'judul' => 'Plotting Disetujui, Siap Terbit SPM',
        ]);

        // Kolom utama tabel Review Plotting menampilkan Nama Kru & Jabatan; Tanggal Pengajuan ada di Detail
        $this->get('/crewing-manager/review-plotting')
            ->assertOk()
            ->assertSee('NAMA KRU &amp; JABATAN', false)
            ->assertDontSee('TANGGAL &amp; PENGUSUL', false)
            ->assertSee('Tanggal Pengajuan:')
            ->assertSee('Rudi Hartono')
            ->assertSee('Chief Officer');
    }
}
