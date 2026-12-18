<?php

namespace Database\Seeders;

use App\Models\Posisi;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Hanya mengisi data master referensi sistem:
     * 1. 6 Role pengguna
     * 2. 13 Posisi pelaut resmi
     * 3. 1 Akun utama Super Admin (semua akun & data operasional lain dibuat langsung di aplikasi)
     */
    public function run(): void
    {
        // 1. MASTER ROLES
        $rolesData = [
            ['role_name' => 'Super Admin',             'slug' => 'super-admin',       'deskripsi' => 'Kelola akun pengguna & log aktivitas sistem'],
            ['role_name' => 'Staff Crewing',           'slug' => 'staff-crewing',     'deskripsi' => 'Input & kelola data kru, kapal, dokumen, dan roster'],
            ['role_name' => 'Crewing Manager',         'slug' => 'crewing-manager',   'deskripsi' => 'Review & approve plotting penugasan dari Staff Crewing'],
            ['role_name' => 'Crewing Executive',       'slug' => 'crewing-executive', 'deskripsi' => 'Terbitkan surat mutasi & panggil kru via WhatsApp'],
            ['role_name' => 'Kru Kapal',               'slug' => 'kru-kapal',         'deskripsi' => 'Lihat jadwal, dokumen pribadi, dan profil pelaut'],
            ['role_name' => 'Head of Support Service', 'slug' => 'head-support',      'deskripsi' => 'Monitoring penugasan, MCU, dan kondisi kru onboard'],
        ];

        $roles = [];
        foreach ($rolesData as $r) {
            $role = Role::updateOrCreate(['slug' => $r['slug']], $r);
            $roles[$role->slug] = $role;
        }

        // 2. MASTER POSISI (13 Posisi Pelaut Resmi)
        $posisiData = [
            ['kode_posisi' => 'MAS',  'nama_posisi' => 'Nahkoda',         'departemen' => 'Deck'],
            ['kode_posisi' => 'CO',   'nama_posisi' => 'Chief Officer',   'departemen' => 'Deck'],
            ['kode_posisi' => '2O',   'nama_posisi' => 'Second Officer',  'departemen' => 'Deck'],
            ['kode_posisi' => 'CE',   'nama_posisi' => 'Chief Engineer',  'departemen' => 'Engine'],
            ['kode_posisi' => '2E',   'nama_posisi' => 'Second Engineer', 'departemen' => 'Engine'],
            ['kode_posisi' => '3E',   'nama_posisi' => 'Third Engineer',  'departemen' => 'Engine'],
            ['kode_posisi' => 'BSN',  'nama_posisi' => 'Bosun',           'departemen' => 'Deck'],
            ['kode_posisi' => 'AB',   'nama_posisi' => 'Able Seaman',     'departemen' => 'Deck'],
            ['kode_posisi' => 'OLR',  'nama_posisi' => 'Oiler',           'departemen' => 'Engine'],
            ['kode_posisi' => 'CHF',  'nama_posisi' => 'Chef',            'departemen' => 'Catering'],
            ['kode_posisi' => 'MSM',  'nama_posisi' => 'Mess Man',        'departemen' => 'Catering'],
            ['kode_posisi' => 'CDT',  'nama_posisi' => 'Cadet Deck',      'departemen' => 'Deck'],
            ['kode_posisi' => 'CDTE', 'nama_posisi' => 'Cadet Engine',    'departemen' => 'Engine'],
        ];

        foreach ($posisiData as $p) {
            Posisi::updateOrCreate(['kode_posisi' => $p['kode_posisi']], $p);
        }

        // 3. AKUN UTAMA SUPER ADMIN (1 akun tetap)
        User::updateOrCreate(
            ['email' => 'superadmin@admin.andalan.co.id'],
            [
                'role_id' => $roles['super-admin']->role_id,
                'username' => 'superadmin',
                'name' => 'Super Admin',
                'password' => Hash::make('Admin#2026'),
                'status' => 'Aktif',
            ]
        );

        // 4. Data dummy operasional untuk database utama (dilewati saat APP_ENV=testing agar unit test tetap bersih)
        if (! app()->environment('testing')) {
            $this->call(DemoDataSeeder::class);
        }
    }
}
