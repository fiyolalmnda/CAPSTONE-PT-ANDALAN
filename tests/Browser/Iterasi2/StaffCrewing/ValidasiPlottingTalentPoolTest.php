<?php

namespace Tests\Browser\Iterasi2\StaffCrewing;

use Laravel\Dusk\Browser;
use Tests\Browser\Concerns\InteractsWithAndalanDusk;
use Tests\DuskTestCase;

class ValidasiPlottingTalentPoolTest extends DuskTestCase
{
    use InteractsWithAndalanDusk;

    public function test_validasi_plotting_menolak_formasi_kosong_dan_nama_di_luar_talent_pool(): void
    {
        $kapal = $this->ensureDuskKapalRecord();
        $staff = $this->resolveRoleUser('staff-crewing');

        $this->browse(function (Browser $browser) use ($staff) {
            $browser->loginAs($staff)
                ->visit('/staff-crewing/roster')
                ->waitFor('@btn-buat-roster')
                ->click('@btn-buat-roster')
                ->waitFor('@roster-kapal')
                ->select('@roster-kapal', $this->duskKapalName)
                ->select('@roster-pelabuhan', 'Pelabuhan Tanjung Priok')
                ->tap(fn (Browser $b) => $this->setDateInput($b, 'roster-tanggal', '2026-12-20'))
                ->type('@roster-search-kru', 'Nama Ngawur Non Pool')
                ->click('@btn-roster-add-kru')
                ->waitForText('tidak ditemukan di Data Kru (talent pool)', 10)
                ->assertSee('tidak ditemukan di Data Kru (talent pool)')
                ->click('@btn-ajukan-roster')
                ->waitForDialog(5)
                ->assertDialogOpened('Minimal harus ada 1 kru dari Data Kru (talent pool) yang dipilih pada plotting ini.')
                ->acceptDialog()
                ->assertPresent('@btn-ajukan-roster');
        });

        $this->assertDatabaseMissing('crew_change', [
            'kapal_id' => $kapal->kapal_id,
        ]);
    }
}
