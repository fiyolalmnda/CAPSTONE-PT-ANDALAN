<?php

namespace Tests\Feature\Iterasi1\KruKapal;

use App\Models\Kru;
use App\Models\Role;
use App\Models\User;
use Tests\Feature\Concerns\InteractsWithAndalanFeature;
use Tests\TestCase;

class EditProfilDanSinkronisasiKontakKruTest extends TestCase
{
    use InteractsWithAndalanFeature;

    /**
     * Kru Kapal can edit all profile fields EXCEPT email; changes to domisili and no_hp
     * immediately sync to Staff Crewing (Data Kru), Crewing Executive (Calling Kru), and notify Staff.
     */
    public function test_kru_can_edit_profile_except_email_and_syncs_across_roles(): void
    {
        $roles = Role::pluck('role_id', 'slug');
        $this->actAsRole('super-admin');

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Staff Sync',
            'role_id' => $roles['staff-crewing'],
            'username' => 'staff.sync',
            'temp_password' => 'Pass#1234',
        ])->assertStatus(201);

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Exec Sync',
            'role_id' => $roles['crewing-executive'],
            'username' => 'exec.sync',
            'temp_password' => 'Pass#1234',
        ])->assertStatus(201);

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Fiyola Nur Alamanda',
            'role_id' => $roles['kru-kapal'],
            'username' => 'fiyola.prof',
            'temp_password' => 'Pass#1234',
        ])->assertStatus(201);

        $staff = User::where('email', 'staff.sync@staff.andalan.co.id')->firstOrFail();
        $exec = User::where('email', 'exec.sync@executive.andalan.co.id')->firstOrFail();
        $fiyola = User::where('email', 'fiyola.prof@kru.andalan.co.id')->firstOrFail();

        // Staff adds vessel & Kru Fiyola
        $this->actingAs($staff);
        $this->postJson('/staff-crewing/kapal', [
            'nama_kapal' => 'MV Sync',
            'kategori_kapal' => 'Tugboat',
            'total_kru' => 10,
            'lokasi_kapal' => 'Pelabuhan Banyuwangi',
            'status' => 'Sedang Berlayar',
        ])->assertStatus(201);

        $this->postJson('/staff-crewing/kru', [
            'nama_lengkap' => 'Fiyola Nur Alamanda',
            'posisi' => 'Chef',
            'kontak' => '085700001111',
            'domisili' => 'Bandung',
            'sertif_nomor' => 'SRT-PR-01',
            'sertif_exp' => now()->addYear()->toDateString(),
            'mcu_nomor' => 'MCU-PR-01',
            'mcu_exp' => now()->addYear()->toDateString(),
            'seaman_book_nomor' => 'SB-PR-01',
            'seaman_book_exp' => now()->addYear()->toDateString(),
        ])->assertStatus(201);

        // Executive issues SPM -> creates CallingKru with initial phone
        $this->actingAs($exec);
        $this->postJson('/crewing-executive/surat-mutasi', [
            'nama_kapal' => 'MV Sync',
            'pelabuhan' => 'Pelabuhan Banyuwangi',
            'no_surat' => '055/SPM-AML/CREW/XI/2026',
            'tgl_efektif' => now()->addDays(4)->toDateString(),
            'posisi_penandatangan' => 'Crewing Executive',
            'kru_list' => [
                ['namaOn' => 'Fiyola Nur Alamanda', 'posisiOn' => 'Chef'],
            ],
        ])->assertStatus(201);

        // Fiyola views profile page with new emergency contact labels
        $this->actingAs($fiyola);
        $this->get('/kru-kapal/profil-pelaut')
            ->assertOk()
            ->assertSee('Orang yang Bisa Dihubungi Ketika Darurat')
            ->assertSee('No. Telepon Darurat')
            ->assertDontSee('Kontak Darurat (Next of Kin)');

        // Fiyola edits profile (including trying to inject a different email -> email MUST NOT change!)
        $this->putJson('/kru-kapal/profil-pelaut', [
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2002-05-14',
            'no_hp' => '081299998888',
            'nik_nama' => 'Siti Aminah',
            'nik_hubungan' => 'Ibu',
            'nik_telp' => '081377776666',
            'nama_bank' => 'BCA',
            'no_rekening' => '1234567890',
            'domisili' => 'Surabaya',
            'email' => 'hacker@example.com',
        ])->assertOk()
            ->assertJsonPath('profile.email', 'fiyola.prof@kru.andalan.co.id')
            ->assertJsonPath('profile.no_hp', '081299998888')
            ->assertJsonPath('profile.domisili', 'Surabaya');

        // Verify database values & immutable email
        $this->assertDatabaseHas('kru', [
            'user_id' => $fiyola->id,
            'email' => 'fiyola.prof@kru.andalan.co.id',
            'tempat_lahir' => 'Bandung',
            'no_hp' => '081299998888',
            'nik_nama' => 'Siti Aminah',
            'nik_hubungan' => 'Ibu',
            'nik_telp' => '081377776666',
            'nama_bank' => 'BCA',
            'no_rekening' => '1234567890',
            'domisili' => 'Surabaya',
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $fiyola->id,
            'email' => 'fiyola.prof@kru.andalan.co.id',
        ]);

        // Verify Calling Kru WA number synced automatically
        $kru = Kru::where('user_id', $fiyola->id)->firstOrFail();
        $this->assertDatabaseHas('calling_kru', [
            'kru_id' => $kru->kru_id,
            'no_wa' => '6281299998888',
        ]);

        // Verify Staff Crewing (Data Kru) sees updated domisili & no_hp + receives notification
        $this->actingAs($staff);
        $this->get('/staff-crewing/kru')
            ->assertOk()
            ->assertSee('Surabaya')
            ->assertSee('081299998888');
        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $staff->id,
            'judul' => 'Profil Kru Diperbarui',
        ]);

        // Verify Crewing Executive (Calling Kru) sees updated phone number
        $this->actingAs($exec);
        $this->get('/crewing-executive/calling-kru')
            ->assertOk()
            ->assertSee('6281299998888');
    }
}
