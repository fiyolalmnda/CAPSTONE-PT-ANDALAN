<?php

namespace Tests\Browser\Iterasi1\CrewingManager;

use App\Models\CrewChange;
use Laravel\Dusk\Browser;
use Tests\Browser\Concerns\InteractsWithAndalanDusk;
use Tests\DuskTestCase;

class AccPlottingRosterTest extends DuskTestCase
{
    use InteractsWithAndalanDusk;

    /**
     * ACC plotting roster pada role Crewing Manager dengan catatan "siap onboard".
     */
    public function test_acc_plotting_roster_dengan_catatan_siap_onboard(): void
    {
        $kru = $this->ensureDuskKruRecord();
        $kapal = $this->ensureDuskKapalRecord();
        $staff = $this->resolveRoleUser('staff-crewing');
        $manager = $this->resolveRoleUser('crewing-manager');

        $cc = CrewChange::create([
            'cc_id' => 'DRF-DUSK-777',
            'kapal_id' => $kapal->kapal_id,
            'pelabuhan' => 'Pelabuhan Tanjung Priok',
            'tanggal_rencana' => '2026-12-20',
            'jenis_cc' => 'Formasi Penuh (Onboard)',
            'dibuat_oleh' => $staff->id,
            'status_crew_change' => 'Menunggu Review',
        ]);
        $cc->details()->create([
            'posisi_id' => $kru->posisi_id,
            'tipe_perubahan' => 'Onboard Baru',
            'kru_naik_id' => $kru->kru_id,
        ]);

        $this->browse(function (Browser $browser) use ($manager) {
            $browser->loginAs($manager)
                ->visit('/crewing-manager/review-plotting')
                ->waitFor('@review-search')
                ->type('@review-search', $this->duskKapalName)
                ->waitFor('@btn-setujui-plotting', 10)
                ->click('@btn-setujui-plotting')
                ->waitFor('@approve-notes')
                ->type('@approve-notes', 'siap onboard')
                ->click('@btn-confirm-approve')
                ->waitUntilMissing('@btn-confirm-approve', 10)
                ->waitForText('Draf DRF-DUSK-777 disetujui', 10)
                ->assertSee('Disetujui');
        });

        $this->assertDatabaseHas('crew_change', [
            'cc_id' => $cc->cc_id,
            'status_crew_change' => 'Disetujui Manager',
            'catatan_manager' => 'siap onboard',
        ]);
    }
}
