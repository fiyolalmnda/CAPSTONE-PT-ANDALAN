<?php

namespace Tests\Browser\Iterasi2\LintasRole;

use Laravel\Dusk\Browser;
use Tests\Browser\Concerns\InteractsWithAndalanDusk;
use Tests\DuskTestCase;

class PanelKetersediaanMonitoringDanLogoutTest extends DuskTestCase
{
    use InteractsWithAndalanDusk;

    public function test_panel_monitoring_ketersediaan_kru_dan_logout_dari_profil_pojok_kanan_atas(): void
    {
        $staff = $this->resolveRoleUser('staff-crewing');
        $executive = $this->resolveRoleUser('crewing-executive');

        $this->browse(function (Browser $browser) use ($staff, $executive) {
            $browser->loginAs($executive)
                ->visit('/crewing-executive/dashboard')
                ->waitForText('Dashboard Crewing Executive', 10)
                ->assertSee('Monitoring Kru Onboard per Kapal')
                ->assertSee('Ketersediaan dan Kebutuhan Kru')
                ->loginAs($staff)
                ->visit('/staff-crewing/dashboard')
                ->waitForText('Dashboard Staff Crewing', 10)
                ->assertSee('Monitoring Kru Onboard per Kapal')
                ->assertSee('Ketersediaan dan Kebutuhan Kru')
                ->assertDontSee('PT Andalan • Crewing System')
                ->assertDontSee('Akhiri sesi akun ini')
                ->click('button[aria-haspopup="true"]')
                ->waitFor('@btn-logout-dropdown', 10)
                ->click('@btn-logout-dropdown')
                ->waitForLocation('/login', 10)
                ->assertPathIs('/login');
        });
    }
}
