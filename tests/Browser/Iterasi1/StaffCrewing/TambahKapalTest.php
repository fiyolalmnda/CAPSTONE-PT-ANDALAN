<?php

namespace Tests\Browser\Iterasi1\StaffCrewing;

use Laravel\Dusk\Browser;
use Tests\Browser\Concerns\InteractsWithAndalanDusk;
use Tests\DuskTestCase;

class TambahKapalTest extends DuskTestCase
{
    use InteractsWithAndalanDusk;

    /**
     * Menambah data kapal baru pada role Staff Crewing.
     */
    public function test_tambah_kapal_staff_crewing(): void
    {
        $staff = $this->resolveRoleUser('staff-crewing');

        $this->browse(function (Browser $browser) use ($staff) {
            $browser->loginAs($staff)
                ->visit('/staff-crewing/kapal')
                ->waitFor('@btn-tambah-kapal')
                ->click('@btn-tambah-kapal')
                ->waitFor('@kapal-nama')
                ->type('@kapal-nama', $this->duskKapalName)
                ->select('@kapal-kategori', 'Container Vessel')
                ->type('@kapal-kapasitas', '20')
                ->select('@kapal-pelabuhan', 'Pelabuhan Tanjung Priok')
                ->click('@kapal-status-berlayar')
                ->click('@btn-simpan-kapal')
                ->waitUntilMissing('@btn-simpan-kapal', 10)
                ->waitForText($this->duskKapalName, 10)
                ->assertSee($this->duskKapalName);
        });

        $this->assertDatabaseHas('kapal', [
            'nama_kapal' => $this->duskKapalName,
            'lokasi_kapal' => 'Pelabuhan Tanjung Priok',
            'kapasitas_kru' => 20,
        ]);
    }
}
