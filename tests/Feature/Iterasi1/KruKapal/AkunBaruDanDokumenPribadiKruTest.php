<?php

namespace Tests\Feature\Iterasi1\KruKapal;

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\Feature\Concerns\InteractsWithAndalanFeature;
use Tests\TestCase;

class AkunBaruDanDokumenPribadiKruTest extends TestCase
{
    use InteractsWithAndalanFeature;

    /**
     * Brand new Kru Kapal account starts with ZERO personal schedule, ZERO documents, and own profile only.
     */
    public function test_newly_created_kru_kapal_account_has_empty_personal_data(): void
    {
        $kruRole = Role::where('slug', 'kru-kapal')->firstOrFail();
        $this->actAsRole('super-admin');

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Raka Pratama',
            'role_id' => $kruRole->role_id,
            'username' => 'raka.pratama',
            'temp_password' => 'KruBaru#2026',
        ])->assertStatus(201);

        $this->post('/logout');
        $this->post('/login', [
            'email' => 'raka.pratama@kru.andalan.co.id',
            'password' => 'KruBaru#2026',
        ])->assertRedirect(route('kru-kapal.dashboard'));

        $this->get('/kru-kapal/dashboard')
            ->assertStatus(200)
            ->assertSee('Halo, Raka Pratama')
            ->assertSee('Belum Ada Penugasan')
            ->assertDontSee('Ahmad Fauzan');

        $this->get('/kru-kapal/profil-pelaut')
            ->assertStatus(200)
            ->assertSee('Raka Pratama')
            ->assertSee('raka.pratama@kru.andalan.co.id')
            ->assertDontSee('Ahmad Fauzan');

        // Self-service password reset
        $this->post('/logout');
        $this->post('/forgot-password', [
            'forgot_email' => 'raka.pratama@kru.andalan.co.id',
            'new_password' => 'PasswordBaru#99',
            'new_password_confirmation' => 'PasswordBaru#99',
        ])->assertRedirect(route('login'))->assertSessionHas('success');

        $user = User::where('email', 'raka.pratama@kru.andalan.co.id')->firstOrFail();
        $this->assertTrue(Hash::check('PasswordBaru#99', $user->password));

        // Kru Kapal can upload one of the 3 allowed document types (Sertifikat, MCU, Buku Pelaut)
        $this->actingAs($user);
        $docRes = $this->postJson('/kru-kapal/dokumen-saya', [
            'jenis' => 'Sertifikat',
            'nomor' => 'SRT-2026-001',
            'expired' => '2028-12-31',
            'instansi' => 'BP3IP Jakarta',
        ])->assertStatus(201);

        $docId = $docRes->json('doc.id');
        $this->assertDatabaseHas('dokumen_kru', [
            'dokumen_id' => $docId,
            'jenis_dokumen' => 'Sertifikat',
            'nomor_dokumen' => 'SRT-2026-001',
        ]);

        $this->putJson("/kru-kapal/dokumen-saya/{$docId}", [
            'jenis' => 'MCU',
            'nomor' => 'MCU-2026-001',
            'expired' => '2028-06-30',
            'instansi' => 'RS Pelabuhan',
        ])->assertStatus(200);

        $this->deleteJson("/kru-kapal/dokumen-saya/{$docId}")->assertStatus(200);
        $this->assertDatabaseMissing('dokumen_kru', ['dokumen_id' => $docId]);
    }
}
