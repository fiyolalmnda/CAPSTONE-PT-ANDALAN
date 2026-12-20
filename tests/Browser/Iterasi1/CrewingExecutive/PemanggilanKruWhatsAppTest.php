<?php

namespace Tests\Browser\Iterasi1\CrewingExecutive;

use App\Models\CallingKru;
use App\Models\RiwayatMutasi;
use Laravel\Dusk\Browser;
use Tests\Browser\Concerns\InteractsWithAndalanDusk;
use Tests\DuskTestCase;

class PemanggilanKruWhatsAppTest extends DuskTestCase
{
    use InteractsWithAndalanDusk;

    /**
     * Pemanggilan kru hingga membuka tautan API WhatsApp (wa.me / api.whatsapp.com).
     */
    public function test_pemanggilan_kru_sampai_api_whatsapp(): void
    {
        $kru = $this->ensureDuskKruRecord();
        $kapal = $this->ensureDuskKapalRecord();
        $exec = $this->resolveRoleUser('crewing-executive');

        $mutasi = RiwayatMutasi::create([
            'no_spm' => '999/SPM-AML/CREW/XI/2026',
            'kru_id' => $kru->kru_id,
            'kapal_id' => $kapal->kapal_id,
            'posisi_id' => $kru->posisi_id,
            'tanggal_input' => now(),
            'tanggal_mutasi' => '2026-12-20',
            'diterbitkan_oleh' => $exec->id,
            'posisi_penandatangan' => 'Crewing Executive',
            'status_onoff_mutasi' => 'On Signing',
        ]);

        CallingKru::create([
            'mutasi_id' => $mutasi->mutasi_id,
            'kru_id' => $kru->kru_id,
            'status_calling' => 'Belum Dihubungi',
            'urgensi' => 'normal',
            'pesan_template' => 'konfirmasi',
            'no_wa' => '6281234567891',
            'dipanggil_oleh' => $exec->id,
        ]);

        $this->browse(function (Browser $browser) use ($exec) {
            $browser->loginAs($exec)
                ->visit('/crewing-executive/calling-kru')
                ->waitFor('@calling-search')
                ->type('@calling-search', $this->duskKruName)
                ->waitForText($this->duskKruName, 10);

            $originalWindow = $browser->driver->getWindowHandle();
            $initialCount = count($browser->driver->getWindowHandles());

            $browser->click('@btn-hubungi-wa');

            $browser->waitUsing(10, 200, function () use ($browser, $initialCount) {
                return count($browser->driver->getWindowHandles()) > $initialCount;
            }, 'Tab WhatsApp API tidak terbuka setelah klik Hubungi WA.');

            $handles = $browser->driver->getWindowHandles();
            $waWindow = end($handles);
            $browser->driver->switchTo()->window($waWindow);

            $waUrl = '';
            $browser->waitUsing(10, 200, function () use ($browser, &$waUrl) {
                $waUrl = (string) $browser->driver->getCurrentURL();

                return str_contains($waUrl, 'wa.me') || str_contains($waUrl, 'whatsapp.com');
            }, 'URL tab tidak mengarah ke API WhatsApp.');

            $this->assertTrue(
                str_contains($waUrl, 'wa.me') || str_contains($waUrl, 'whatsapp.com'),
                "URL WhatsApp tidak sesuai: {$waUrl}"
            );
            $this->assertStringContainsString('6281234567891', $waUrl);

            $browser->driver->close();
            $browser->driver->switchTo()->window($originalWindow);

            $browser->waitForText('Menunggu Respon', 10)
                ->assertSee('Menunggu Respon');
        });
    }
}
