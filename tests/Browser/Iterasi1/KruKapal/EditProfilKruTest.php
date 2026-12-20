<?php

namespace Tests\Browser\Iterasi1\KruKapal;

use Laravel\Dusk\Browser;
use Tests\Browser\Concerns\InteractsWithAndalanDusk;
use Tests\DuskTestCase;

class EditProfilKruTest extends DuskTestCase
{
    use InteractsWithAndalanDusk;

    /**
     * Mengedit profil biodata pada role Kru Kapal (selain email akun).
     */
    public function test_edit_profil_kru_kapal(): void
    {
        $this->ensureDuskKruRecord();
        $kruUser = $this->ensureDuskKruUser();

        $this->browse(function (Browser $browser) use ($kruUser) {
            $browser->loginAs($kruUser)
                ->visit('/kru-kapal/profil-pelaut')
                ->waitFor('@btn-edit-profil')
                ->click('@btn-edit-profil')
                ->waitFor('@profil-tempat-lahir')
                ->clear('@profil-tempat-lahir')->type('@profil-tempat-lahir', 'Bandung')
                ->tap(fn (Browser $b) => $this->setDateInput($b, 'profil-tanggal-lahir', '2001-08-17'))
                ->clear('@profil-no-hp')->type('@profil-no-hp', '081298765432')
                ->clear('@profil-nik-nama')->type('@profil-nik-nama', 'Ibu Dusk')
                ->select('@profil-nik-hubungan', 'Ibu')
                ->clear('@profil-nik-telp')->type('@profil-nik-telp', '081311223344')
                ->clear('@profil-bank')->type('@profil-bank', 'BCA')
                ->clear('@profil-rekening')->type('@profil-rekening', '9988776655')
                ->clear('@profil-domisili')->type('@profil-domisili', 'Jakarta Selatan')
                ->click('@btn-simpan-profil')
                ->waitUntilMissing('@btn-simpan-profil', 10)
                ->waitForText('Profil berhasil diperbarui', 10)
                ->assertSee('Jakarta Selatan')
                ->assertSee('081298765432')
                ->assertSee('Ibu Dusk (Ibu)');
        });

        $this->assertDatabaseHas('kru', [
            'user_id' => $kruUser->id,
            'tempat_lahir' => 'Bandung',
            'no_hp' => '081298765432',
            'nik_nama' => 'Ibu Dusk',
            'nik_hubungan' => 'Ibu',
            'nik_telp' => '081311223344',
            'nama_bank' => 'BCA',
            'no_rekening' => '9988776655',
            'domisili' => 'Jakarta Selatan',
        ]);
    }
}
