<?php

namespace Tests\Browser\Iterasi1\CrewingExecutive;

use Laravel\Dusk\Browser;
use Tests\Browser\Concerns\InteractsWithAndalanDusk;
use Tests\DuskTestCase;

class BuatSuratMutasiTest extends DuskTestCase
{
    use InteractsWithAndalanDusk;

    /**
     * Membuat dan menerbitkan Surat Perintah Mutasi (SPM) pada role Crewing Executive.
     */
    public function test_membuat_surat_mutasi_crewing_executive(): void
    {
        $kru = $this->ensureDuskKruRecord();
        $kapal = $this->ensureDuskKapalRecord();
        $exec = $this->resolveRoleUser('crewing-executive');

        $this->browse(function (Browser $browser) use ($exec) {
            $browser->loginAs($exec)
                ->visit('/crewing-executive/surat-mutasi')
                ->waitFor('@spm-kapal')
                ->tap(fn (Browser $b) => $this->setDateInput($b, 'spm-tgl-surat', '2026-11-27'))
                ->select('@spm-kapal', $this->duskKapalName)
                ->select('@spm-jenis', 'Penugasan Baru (Onboard)')
                ->select('@spm-pelabuhan', 'Pelabuhan Tanjung Priok')
                ->tap(fn (Browser $b) => $this->setDateInput($b, 'spm-tgl-efektif', '2026-12-20'))
                ->click('@btn-spm-tambah-kru')
                ->waitFor('[dusk="spm-kru-on-0"]')
                ->select('[dusk="spm-kru-on-0"]', $this->duskKruName)
                ->type('@spm-penandatangan', 'Bima Executive')
                ->type('@spm-posisi-ttd', 'Crewing Executive')
                ->click('@btn-terbitkan-spm')
                ->waitForText('Surat Mutasi Berhasil Diterbitkan!', 10)
                ->assertSee('Surat Mutasi Berhasil Diterbitkan!');
        });

        $this->assertDatabaseHas('riwayat_mutasi', [
            'kru_id' => $kru->kru_id,
            'kapal_id' => $kapal->kapal_id,
        ]);
        $this->assertDatabaseHas('calling_kru', [
            'kru_id' => $kru->kru_id,
        ]);
    }
}
