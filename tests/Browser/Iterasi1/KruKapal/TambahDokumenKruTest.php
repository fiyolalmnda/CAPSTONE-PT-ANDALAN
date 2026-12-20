<?php

namespace Tests\Browser\Iterasi1\KruKapal;

use Laravel\Dusk\Browser;
use Tests\Browser\Concerns\InteractsWithAndalanDusk;
use Tests\DuskTestCase;

class TambahDokumenKruTest extends DuskTestCase
{
    use InteractsWithAndalanDusk;

    /**
     * Menambah dokumen baru pada role Kru Kapal.
     */
    public function test_tambah_dokumen_kru_kapal(): void
    {
        $this->ensureDuskKruRecord();
        $kruUser = $this->ensureDuskKruUser();
        $sampleFile = public_path('images/pt-andalan-logo.png');

        $this->browse(function (Browser $browser) use ($kruUser, $sampleFile) {
            $browser->loginAs($kruUser)
                ->visit('/kru-kapal/dokumen-saya')
                ->waitFor('@btn-tambah-dokumen')
                ->click('@btn-tambah-dokumen')
                ->waitFor('@doc-jenis')
                ->select('@doc-jenis', 'Sertifikat')
                ->type('@doc-nama', 'Sertifikat BST Dusk')
                ->type('@doc-nomor', 'SRT-DUSK-999')
                ->tap(fn (Browser $b) => $this->setDateInput($b, 'doc-expired', '2028-11-27'))
                ->type('@doc-instansi', 'BP3IP Jakarta')
                ->attach('@doc-file', $sampleFile)
                ->click('@btn-simpan-dokumen')
                ->waitUntilMissing('@btn-simpan-dokumen', 10)
                ->waitForText('SRT-DUSK-999', 10)
                ->assertSee('SRT-DUSK-999');
        });

        $this->assertDatabaseHas('dokumen_kru', [
            'jenis_dokumen' => 'Sertifikat',
            'nomor_dokumen' => 'SRT-DUSK-999',
        ]);
    }
}
