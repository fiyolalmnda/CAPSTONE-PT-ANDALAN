<?php

namespace Tests\Browser\Iterasi2\SuperAdmin;

use App\Models\Role;
use Laravel\Dusk\Browser;
use Tests\Browser\Concerns\InteractsWithAndalanDusk;
use Tests\DuskTestCase;

class SinkronisasiAkunKruKeDataKruTest extends DuskTestCase
{
    use InteractsWithAndalanDusk;

    public function test_sinkronisasi_akun_kru_super_admin_ke_data_kru_staff(): void
    {
        $superAdmin = $this->resolveRoleUser('super-admin');
        $staff = $this->resolveRoleUser('staff-crewing');
        $kruRole = Role::where('slug', 'kru-kapal')->firstOrFail();

        $this->browse(function (Browser $browser) use ($superAdmin, $staff, $kruRole) {
            $browser->loginAs($superAdmin)
                ->visit('/super-admin/manajemen-pengguna')
                ->waitFor('@btn-buat-akun')
                ->click('@btn-buat-akun')
                ->waitFor('@akun-name')
                ->type('@akun-name', $this->duskKruName)
                ->select('@akun-role', (string) $kruRole->role_id)
                ->type('@akun-username', 'dusk.pelaut')
                ->type('@akun-password', 'Kru#9876')
                ->click('@btn-simpan-akun')
                ->waitUntilMissing('@btn-simpan-akun', 10)
                ->waitForText('Akun baru berhasil disimpan ke database!', 10)
                ->loginAs($staff)
                ->visit('/staff-crewing/kru')
                ->waitForText($this->duskKruName, 10)
                ->assertSee($this->duskKruName);
        });

        $this->assertDatabaseHas('kru', [
            'nama_lengkap' => $this->duskKruName,
            'email' => $this->duskKruEmail,
        ]);
    }
}
