<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Test public pages.
     */
    public function test_public_pages_render_successfully(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('PT ANDALAN');
        $this->get('/login')->assertStatus(200)->assertSee('Selamat datang kembali');
        $this->get('/register')->assertStatus(404);
    }

    /**
     * Test Role 1: Staff Crewing
     */
    public function test_staff_crewing_pages(): void
    {
        $this->get('/staff-crewing/dashboard')->assertStatus(200)->assertSee('Dashboard Staff Crewing');
        $this->get('/staff-crewing/kru')->assertStatus(200)->assertSee('Data Kru Kapal');
        $this->get('/staff-crewing/kapal')->assertStatus(200)->assertSee('Data Armada Kapal');
        $this->get('/staff-crewing/dokumen')->assertStatus(200)->assertSee('Dokumen');
        $this->get('/staff-crewing/roster')->assertStatus(200)->assertSee('Plotting Roster');
        $this->get('/staff-crewing/laporan')->assertRedirect(route('staff-crewing.dashboard'));
    }

    /**
     * Test Role 2: Crewing Manager
     */
    public function test_crewing_manager_pages(): void
    {
        $this->get('/crewing-manager/dashboard')->assertStatus(200)->assertSee('Dashboard Crewing Manager');
        $this->get('/crewing-manager/review-plotting')->assertStatus(200)->assertSee('Review Plotting Roster');
        $this->get('/crewing-manager/riwayat-review')->assertStatus(200)->assertSee('Riwayat Review Manager');
    }

    /**
     * Test Role 3: Kru Kapal
     */
    public function test_kru_kapal_pages(): void
    {
        $this->get('/kru-kapal/dashboard')->assertStatus(200)->assertSee('Halo, Ahmad Fauzan');
        $this->get('/kru-kapal/jadwal-penugasan')->assertStatus(200)->assertSee('Jadwal Penugasan');
        $this->get('/kru-kapal/dokumen-saya')->assertStatus(200)->assertSee('Dokumen');
        $this->get('/kru-kapal/profil-pelaut')->assertStatus(200)->assertSee('Profil');
    }

    /**
     * Test Role 4: Crewing Executive
     */
    public function test_crewing_executive_pages(): void
    {
        $this->get('/crewing-executive/dashboard')->assertStatus(200)->assertSee('Dashboard Crewing Executive');
        $this->get('/crewing-executive/plotting-kru')->assertStatus(200)->assertSee('Informasi Plotting Kru Kapal');
        $this->get('/crewing-executive/surat-mutasi')->assertStatus(200)->assertSee('Pembuatan Surat Mutasi Kru');
        $this->get('/crewing-executive/calling-kru')->assertStatus(200)->assertSee('Pemanggilan Kru');
        $this->get('/crewing-executive/riwayat-mutasi')->assertStatus(200)->assertSee('Riwayat & Arsip Surat Mutasi');

        // Test legacy redirects for backward-compatibility
        $this->get('/crewing-executive/persetujuan-final')->assertRedirect(route('crewing-executive.surat-mutasi'));
        $this->get('/crewing-executive/analitik-strategis')->assertRedirect(route('crewing-executive.calling-kru'));
        $this->get('/crewing-executive/laporan')->assertRedirect(route('crewing-executive.riwayat-mutasi'));
    }

    /**
     * Test Role 5: Super Admin
     */
    public function test_super_admin_pages(): void
    {
        $this->get('/super-admin/dashboard')->assertStatus(200)->assertSee('Dashboard Super Admin');
        $this->get('/super-admin/manajemen-pengguna')->assertStatus(200)->assertSee('Manajemen Pengguna');
        $this->get('/super-admin/log-aktivitas')->assertStatus(200)->assertSee('Log Aktivitas');
        $this->get('/super-admin/audit-log')->assertRedirect(route('super-admin.logs'));
    }

    /**
     * Test Role 6: Head of Support Service
     */
    public function test_head_of_support_pages(): void
    {
        $this->get('/head-support/dashboard')->assertStatus(200)->assertSee('Dashboard Head of Support Service');
        $this->get('/head-support/monitoring-mcu')->assertStatus(200)->assertSee('Monitoring Penugasan Kru');
    }
}
