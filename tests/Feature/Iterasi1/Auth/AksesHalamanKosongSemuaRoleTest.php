<?php

namespace Tests\Feature\Iterasi1\Auth;

use Tests\Feature\Concerns\InteractsWithAndalanFeature;
use Tests\TestCase;

class AksesHalamanKosongSemuaRoleTest extends TestCase
{
    use InteractsWithAndalanFeature;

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
}
