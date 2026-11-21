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
        $this->get('/register')->assertStatus(200)->assertSee('Buat akun baru');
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
        $this->get('/staff-crewing/laporan')->assertStatus(200)->assertSee('Laporan');
    }

    /**
     * Test Role 2: Crewing Manager
     */
    public function test_crewing_manager_pages(): void
    {
        $this->get('/crewing-manager/dashboard')->assertStatus(200)->assertSee('Dashboard Crewing Manager');
        $this->get('/crewing-manager/review-plotting')->assertStatus(200)->assertSee('Review Plotting Roster');
        $this->get('/crewing-manager/validasi-dokumen')->assertStatus(200)->assertSee('Validasi Dokumen Kru');
        $this->get('/crewing-manager/riwayat-review')->assertStatus(200)->assertSee('Riwayat Review Manager');
    }

    /**
     * Test Role 3: Kru Kapal
     */
    public function test_kru_kapal_pages(): void
    {
        $this->get('/kru-kapal/dashboard')->assertStatus(200)->assertSee('Portal Pelaut');
        $this->get('/kru-kapal/jadwal-penugasan')->assertStatus(200)->assertSee('Jadwal Penugasan');
        $this->get('/kru-kapal/dokumen-saya')->assertStatus(200)->assertSee('Dokumen');
        $this->get('/kru-kapal/profil-pelaut')->assertStatus(200)->assertSee('Profil');
    }

    /**
     * Test Role 4: Crewing Executive
     */
    public function test_crewing_executive_pages(): void
    {
        $this->get('/crewing-executive/dashboard')->assertStatus(200)->assertSee('Dashboard Eksekutif');
        $this->get('/crewing-executive/persetujuan-final')->assertStatus(200)->assertSee('Otorisasi');
        $this->get('/crewing-executive/analitik-strategis')->assertStatus(200)->assertSee('Analitik Strategis');
        $this->get('/crewing-executive/laporan')->assertStatus(200)->assertSee('Laporan Eksekutif');
    }

    /**
     * Test Role 5: Super Admin
     */
    public function test_super_admin_pages(): void
    {
        $this->get('/super-admin/dashboard')->assertStatus(200)->assertSee('Dashboard Administrator Sistem');
        $this->get('/super-admin/manajemen-pengguna')->assertStatus(200)->assertSee('Manajemen Akun Pengguna');
        $this->get('/super-admin/manajemen-role')->assertStatus(200)->assertSee('Konfigurasi Role');
        $this->get('/super-admin/audit-log')->assertStatus(200)->assertSee('Log Audit');
    }

    /**
     * Test Role 6: Head of Support Service
     */
    public function test_head_of_support_pages(): void
    {
        $this->get('/head-support/dashboard')->assertStatus(200)->assertSee('Dashboard Head of Support Service');
        $this->get('/head-support/monitoring-mcu')->assertStatus(200)->assertSee('Klinik');
        $this->get('/head-support/logistik-tiket')->assertStatus(200)->assertSee('Pengadaan Tiket');
        $this->get('/head-support/akomodasi-transit')->assertStatus(200)->assertSee('Fasilitas Akomodasi Transit');
    }
}
