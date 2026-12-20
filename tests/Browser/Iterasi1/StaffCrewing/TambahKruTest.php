<?php

namespace Tests\Browser\Iterasi1\StaffCrewing;

use Laravel\Dusk\Browser;
use Tests\Browser\Concerns\InteractsWithAndalanDusk;
use Tests\DuskTestCase;

class TambahKruTest extends DuskTestCase
{
    use InteractsWithAndalanDusk;

    /**
     * Menambah data kru baru pada role Staff Crewing.
     */
    public function test_tambah_kru_staff_crewing(): void
    {
        $staff = $this->resolveRoleUser('staff-crewing');
        $sampleFile = public_path('images/pt-andalan-logo.png');

        $this->browse(function (Browser $browser) use ($staff, $sampleFile) {
            $browser->loginAs($staff)
                ->visit('/staff-crewing/kru')
                ->waitFor('@btn-tambah-kru')
                ->click('@btn-tambah-kru')
                ->waitFor('@kru-nama')
                ->type('@kru-nama', $this->duskKruName)
                ->select('@kru-posisi', 'Nahkoda')
                ->type('@kru-kontak', '081234567891')
                ->type('@kru-domisili', 'Surabaya')
                ->type('@kru-sertif-nomor', 'SRT-DUSK-001')
                ->tap(fn (Browser $b) => $this->setDateInput($b, 'kru-sertif-exp', '2028-12-31'))
                ->attach('@kru-sertif-file', $sampleFile)
                ->type('@kru-mcu-nomor', 'MCU-DUSK-001')
                ->tap(fn (Browser $b) => $this->setDateInput($b, 'kru-mcu-exp', '2028-12-31'))
                ->attach('@kru-mcu-file', $sampleFile)
                ->type('@kru-sb-nomor', 'SB-DUSK-001')
                ->tap(fn (Browser $b) => $this->setDateInput($b, 'kru-sb-exp', '2029-12-31'))
                ->attach('@kru-sb-file', $sampleFile)
                ->click('@btn-simpan-kru')
                ->waitUntilMissing('@btn-simpan-kru', 10)
                ->waitForText($this->duskKruName, 10)
                ->assertSee($this->duskKruName);
        });

        $this->assertDatabaseHas('kru', [
            'nama_lengkap' => $this->duskKruName,
            'no_hp' => '081234567891',
            'domisili' => 'Surabaya',
        ]);
    }
}
