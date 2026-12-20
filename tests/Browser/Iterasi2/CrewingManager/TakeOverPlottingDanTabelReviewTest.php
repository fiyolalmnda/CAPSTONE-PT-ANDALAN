<?php

namespace Tests\Browser\Iterasi2\CrewingManager;

use App\Models\Kapal;
use Laravel\Dusk\Browser;
use Tests\Browser\Concerns\InteractsWithAndalanDusk;
use Tests\DuskTestCase;

class TakeOverPlottingDanTabelReviewTest extends DuskTestCase
{
    use InteractsWithAndalanDusk;

    public function test_take_over_crewing_manager_dan_kolom_review_plotting(): void
    {
        $this->ensureDuskKruRecord();
        $kapal = $this->ensureDuskKapalRecord();
        $manager = $this->resolveRoleUser('crewing-manager');

        $this->browse(function (Browser $browser) use ($manager) {
            $browser->loginAs($manager)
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
                ->type('@roster-catatan', 'Take over uji Dusk')
                ->click('@btn-ajukan-roster')
                ->waitUntilMissing('@btn-ajukan-roster', 10)
                ->visit('/crewing-manager/review-plotting')
                ->waitFor('@review-search')
                ->assertSee('NAMA KRU & JABATAN')
                ->type('@review-search', $this->duskKapalName)
                ->waitForText($this->duskKruName, 10)
                ->assertSee($this->duskKruName)
                ->assertSee('Disetujui');
        });

        $this->assertDatabaseHas('crew_change', [
            'kapal_id' => Kapal::where('nama_kapal', $this->duskKapalName)->value('kapal_id'),
            'dibuat_oleh' => $manager->id,
            'status_crew_change' => 'Disetujui Manager',
        ]);
    }
}
