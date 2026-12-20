<?php

namespace Tests\Feature\Iterasi2\LintasRole;

use App\Models\Role;
use App\Models\User;
use App\Support\FormatTanggal;
use Tests\Feature\Concerns\InteractsWithAndalanFeature;
use Tests\TestCase;

class PanelMonitoringKetersediaanDanLogoutTest extends TestCase
{
    use InteractsWithAndalanFeature;

    /**
     * Feedback Walkthrough 2 Des + WA Pratinjau 19 Des + UAT 20 Des:
     * 1. Panel Monitoring Kru Onboard per Kapal (termasuk Nahkoda & tanggal onboard/offboard) tampil lintas 4 peran.
     * 2. Panel Ketersediaan & Kebutuhan Kru tampil di dashboard Staff Crewing & Crewing Executive.
     * 3. Tombol Keluar (Logout) berada di menu profil kanan atas tanpa duplikat header/footer & terdapat #mobileCloseBtn.
     */
    public function test_panel_monitoring_onboard_ketersediaan_kru_dan_posisi_logout_profil(): void
    {
        $roles = Role::pluck('role_id', 'slug');
        $this->actAsRole('super-admin');

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Staff Panel',
            'role_id' => $roles['staff-crewing'],
            'username' => 'staff.panel',
            'temp_password' => 'Pass#2026',
        ])->assertStatus(201);

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Manager Panel',
            'role_id' => $roles['crewing-manager'],
            'username' => 'mgr.panel',
            'temp_password' => 'Pass#2026',
        ])->assertStatus(201);

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Exec Panel',
            'role_id' => $roles['crewing-executive'],
            'username' => 'exec.panel',
            'temp_password' => 'Pass#2026',
        ])->assertStatus(201);

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Head Panel',
            'role_id' => $roles['head-support'],
            'username' => 'head.panel',
            'temp_password' => 'Pass#2026',
        ])->assertStatus(201);

        $staff = User::where('email', 'staff.panel@staff.andalan.co.id')->firstOrFail();
        $manager = User::where('email', 'mgr.panel@manager.andalan.co.id')->firstOrFail();
        $executive = User::where('email', 'exec.panel@executive.andalan.co.id')->firstOrFail();
        $headSupport = User::where('email', 'head.panel@support.andalan.co.id')->firstOrFail();

        $this->actingAs($staff);
        $this->postJson('/staff-crewing/kapal', [
            'nama_kapal' => 'MV Monitor Feedback',
            'kategori_kapal' => 'Container Vessel',
            'total_kru' => 12,
            'lokasi_kapal' => 'Pelabuhan Tanjung Priok',
            'status' => 'Sedang Berlayar',
        ])->assertStatus(201);

        $this->postJson('/staff-crewing/kru', [
            'nama_lengkap' => 'Capt. Arya Samudra',
            'posisi' => 'Nahkoda',
            'kontak' => '081277778888',
            'domisili' => 'Jakarta',
            'sertif_nomor' => 'SRT-MON-01',
            'sertif_exp' => now()->addYear()->toDateString(),
            'mcu_nomor' => 'MCU-MON-01',
            'mcu_exp' => now()->addYear()->toDateString(),
            'seaman_book_nomor' => 'SB-MON-01',
            'seaman_book_exp' => now()->addYear()->toDateString(),
        ])->assertStatus(201);

        $tglEfektif = now()->addDays(2)->startOfDay();
        $expectedOff = $tglEfektif->copy()->addMonths(3);

        $this->actingAs($executive);
        $this->postJson('/crewing-executive/surat-mutasi', [
            'nama_kapal' => 'MV Monitor Feedback',
            'pelabuhan' => 'Pelabuhan Tanjung Priok',
            'no_surat' => '099/SPM-AML/CREW/XII/2026',
            'tgl_efektif' => $tglEfektif->toDateString(),
            'posisi_penandatangan' => 'Crewing Executive',
            'kru_list' => [
                ['namaOn' => 'Capt. Arya Samudra', 'posisiOn' => 'Nahkoda'],
            ],
        ])->assertStatus(201);

        $tglOnStr = FormatTanggal::tanggal($tglEfektif);
        $tglOffStr = FormatTanggal::tanggal($expectedOff);

        // 1. Panel Monitoring Kru Onboard per Kapal (nama Nahkoda, tanggal onboard & offboard) tampil di 4 peran operasional
        foreach ([
            [$staff, '/staff-crewing/dashboard'],
            [$manager, '/crewing-manager/dashboard'],
            [$executive, '/crewing-executive/dashboard'],
            [$headSupport, '/head-support/dashboard'],
        ] as [$actor, $uri]) {
            $this->actingAs($actor)
                ->get($uri)
                ->assertOk()
                ->assertSee('Monitoring Kru Onboard per Kapal')
                ->assertSee('MV Monitor Feedback')
                ->assertSee('Capt. Arya Samudra')
                ->assertSee($tglOnStr)
                ->assertSee($tglOffStr);
        }

        // Data Kapal Staff Crewing juga menampilkan tanggal onboard & offboard
        $this->actingAs($staff)
            ->get('/staff-crewing/kapal')
            ->assertOk()
            ->assertSee('TANGGAL ONBOARD')
            ->assertSee($tglOnStr)
            ->assertSee($tglOffStr);

        // 2. Ketersediaan & Kebutuhan Kru tampil di dashboard Staff Crewing & Crewing Executive
        // 3. Logout hanya di dropdown profil pojok kanan atas + tombol tutup drawer mobile ada
        $this->actingAs($staff)
            ->get('/staff-crewing/dashboard')
            ->assertOk()
            ->assertSee('Ketersediaan dan Kebutuhan Kru')
            ->assertSee('Ketersediaan Kru di Talent Pool per Posisi')
            ->assertDontSee('dusk="btn-logout-header"', false)
            ->assertDontSee('Akhiri sesi akun ini')
            ->assertDontSee('PT Andalan &bull; Crewing System', false)
            ->assertSee('dusk="btn-logout-dropdown"', false)
            ->assertSee('id="mobileCloseBtn"', false);

        $this->actingAs($executive)
            ->get('/crewing-executive/dashboard')
            ->assertOk()
            ->assertSee('Ketersediaan dan Kebutuhan Kru')
            ->assertSee('Ketersediaan Kru di Talent Pool per Posisi')
            ->assertSee('dusk="btn-logout-dropdown"', false);
    }
}
