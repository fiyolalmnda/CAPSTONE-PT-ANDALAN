<?php

namespace Tests\Browser\Iterasi1\StaffCrewing;

use App\Models\Kapal;
use Laravel\Dusk\Browser;
use Tests\Browser\Concerns\InteractsWithAndalanDusk;
use Tests\DuskTestCase;

class BuatPlottingRosterTest extends DuskTestCase
{
    use InteractsWithAndalanDusk;

    /**
     * Membuat plotting roster baru pada role Staff Crewing.
     */
    public function test_buat_plotting_roster_staff_crewing(): void
    {
        $this->ensureDuskKruRecord();
        $this->ensureDuskKapalRecord();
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
                ->type('@roster-search-kru', $this->duskKruName)
                ->pause(300)
                ->click('@btn-roster-add-kru')
                ->type('@roster-catatan', 'Plotting uji otomatis Laravel Dusk')
                ->click('@btn-ajukan-roster')
                ->waitUntilMissing('@btn-ajukan-roster', 10)
                ->waitForText($this->duskKapalName, 10)
                ->assertSee($this->duskKapalName);
        });

        $kapal = Kapal::where('nama_kapal', $this->duskKapalName)->firstOrFail();
        $this->assertDatabaseHas('crew_change', [
            'kapal_id' => $kapal->kapal_id,
            'pelabuhan' => 'Pelabuhan Tanjung Priok',
            'status_crew_change' => 'Menunggu Review',
        ]);
    }
}
