<?php

namespace Tests\Feature\Iterasi2\SuperAdmin;

use App\Models\Role;
use App\Models\User;
use Tests\Feature\Concerns\InteractsWithAndalanFeature;
use Tests\TestCase;

class SinkronisasiAkunKruKeDataKruTest extends TestCase
{
    use InteractsWithAndalanFeature;

    /**
     * Feedback UAT 20 Des: Akun Kru Kapal yang dibuat oleh Super Admin otomatis membuat entri dasar Data Kru
     * sehingga langsung terlihat oleh Staff Crewing.
     */
    public function test_pembuatan_akun_kru_di_super_admin_otomatis_masuk_ke_data_kru_staff(): void
    {
        $roles = Role::pluck('role_id', 'slug');
        $this->actAsRole('super-admin');

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Staff Feedback',
            'role_id' => $roles['staff-crewing'],
            'username' => 'staff.fb2',
            'temp_password' => 'Pass#2026',
        ])->assertStatus(201);

        $bejoRes = $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Bejo Santoso',
            'role_id' => $roles['kru-kapal'],
            'username' => 'bejo.santoso',
            'temp_password' => 'Bejo#2026',
        ])->assertStatus(201);

        $autoKruId = $bejoRes->json('user.kruId');
        $this->assertNotEmpty($autoKruId);
        $this->assertDatabaseHas('kru', [
            'kru_id' => $autoKruId,
            'nama_lengkap' => 'Bejo Santoso',
        ]);

        $staff = User::where('email', 'staff.fb2@staff.andalan.co.id')->firstOrFail();
        $this->actingAs($staff)
            ->get('/staff-crewing/kru')
            ->assertOk()
            ->assertSee('Bejo Santoso')
            ->assertSee($autoKruId);
    }
}
