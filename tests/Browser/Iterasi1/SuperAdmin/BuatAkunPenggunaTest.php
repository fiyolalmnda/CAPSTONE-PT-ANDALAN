<?php

namespace Tests\Browser\Iterasi1\SuperAdmin;

use App\Models\Role;
use Laravel\Dusk\Browser;
use Tests\Browser\Concerns\InteractsWithAndalanDusk;
use Tests\DuskTestCase;

class BuatAkunPenggunaTest extends DuskTestCase
{
    use InteractsWithAndalanDusk;

    /**
     * Membuat akun pengguna baru pada role Super Admin.
     */
    public function test_buat_akun_pengguna_super_admin(): void
    {
        $superAdmin = $this->resolveRoleUser('super-admin');
        $staffRole = Role::where('slug', 'staff-crewing')->firstOrFail();

        $this->browse(function (Browser $browser) use ($superAdmin, $staffRole) {
            $browser->loginAs($superAdmin)
                ->visit('/super-admin/manajemen-pengguna')
                ->waitFor('@btn-buat-akun')
                ->click('@btn-buat-akun')
                ->waitFor('@akun-name')
                ->type('@akun-name', 'Dusk Akun Baru')
                ->select('@akun-role', (string) $staffRole->role_id)
                ->type('@akun-username', 'dusk.baru')
                ->type('@akun-password', 'Stf#9876')
                ->click('@btn-simpan-akun')
                ->waitUntilMissing('@btn-simpan-akun', 10)
                ->waitForText('Akun baru berhasil disimpan ke database!', 10)
                ->assertSee($this->duskNewAccountEmail);
        });

        $this->assertDatabaseHas('users', [
            'email' => $this->duskNewAccountEmail,
            'name' => 'Dusk Akun Baru',
            'status' => 'Aktif',
        ]);
    }
}
