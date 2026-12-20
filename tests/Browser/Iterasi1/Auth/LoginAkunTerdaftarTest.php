<?php

namespace Tests\Browser\Iterasi1\Auth;

use Laravel\Dusk\Browser;
use Tests\Browser\Concerns\InteractsWithAndalanDusk;
use Tests\DuskTestCase;

class LoginAkunTerdaftarTest extends DuskTestCase
{
    use InteractsWithAndalanDusk;

    /**
     * 1. Login menggunakan akun salah satu role yang sudah terdaftar di database.
     */
    public function test_login_menggunakan_akun_terdaftar(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                ->waitFor('#email')
                ->type('#email', 'superadmin@admin.andalan.co.id')
                ->type('#password', 'Admin#2026')
                ->click('@login-submit')
                ->waitForLocation('/super-admin/dashboard', 10)
                ->waitForText('Dashboard Super Admin', 10)
                ->assertSee('Dashboard Super Admin');
        });
    }
}
