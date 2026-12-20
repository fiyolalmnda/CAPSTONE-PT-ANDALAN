<?php

namespace Tests\Feature\Iterasi1\Auth;

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\Feature\Concerns\InteractsWithAndalanFeature;
use Tests\TestCase;

class ValidasiPasswordKuatDanTeleponTest extends TestCase
{
    use InteractsWithAndalanFeature;

    /**
     * All phone fields strictly accept digits only; profile hides sync helper notes and uses relationship dropdown;
     * new accounts & password resets require >=8 chars with uppercase, number, and symbol;
     * existing accounts with legacy 6-character passwords can still log in.
     */
    public function test_numeric_phone_validation_profile_dropdown_and_strong_password_rules(): void
    {
        $roles = Role::pluck('role_id', 'slug');
        $this->actAsRole('super-admin');

        // 1. Weak passwords MUST be rejected when creating new accounts
        foreach (['abc123', 'abcdefgh', 'Abcdefg1', 'abcdef1#', 'ABCDEF12'] as $weak) {
            $this->postJson('/super-admin/manajemen-pengguna', [
                'name' => 'Test Weak',
                'role_id' => $roles['kru-kapal'],
                'username' => 'weak.user',
                'temp_password' => $weak,
            ])->assertStatus(422);
        }

        // Strong 8-char password (uppercase + number + symbol) MUST succeed
        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Kru Kuat',
            'role_id' => $roles['kru-kapal'],
            'username' => 'kru.kuat',
            'temp_password' => 'Kru#4829',
        ])->assertStatus(201);

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Staff Validasi',
            'role_id' => $roles['staff-crewing'],
            'username' => 'staff.val',
            'temp_password' => 'Stf#4829',
        ])->assertStatus(201);

        $kruUser = User::where('email', 'kru.kuat@kru.andalan.co.id')->firstOrFail();
        $staffUser = User::where('email', 'staff.val@staff.andalan.co.id')->firstOrFail();

        // 2. Legacy existing account with 6-character password can STILL log in cleanly
        $legacyUser = User::create([
            'role_id' => $roles['kru-kapal'],
            'username' => 'legacy.enam',
            'name' => 'Akun Lama',
            'email' => 'legacy.enam@kru.andalan.co.id',
            'password' => Hash::make('abc123'),
            'status' => 'Aktif',
        ]);

        $this->post('/login', [
            'email' => $legacyUser->email,
            'password' => 'abc123',
        ])->assertRedirect(route('kru-kapal.dashboard'));
        $this->post('/logout');

        // 3. Forgot password enforces 8+ chars with uppercase, number, and symbol
        $this->post('/forgot-password', [
            'forgot_email' => $legacyUser->email,
            'new_password' => 'abc12345',
            'new_password_confirmation' => 'abc12345',
        ])->assertSessionHasErrors('new_password');

        $this->post('/forgot-password', [
            'forgot_email' => $legacyUser->email,
            'new_password' => 'Baru#2026',
            'new_password_confirmation' => 'Baru#2026',
        ])->assertRedirect(route('login'))->assertSessionHas('success');

        // 4. Profile UI: helper sync notes removed, relationship dropdown present
        $this->actingAs($kruUser);
        $this->get('/kru-kapal/profil-pelaut')
            ->assertOk()
            ->assertDontSee('Perubahan nomor telepon otomatis tersinkron ke Data Kru')
            ->assertDontSee('Perubahan domisili otomatis tersinkron ke Data Kru')
            ->assertSee('<option value="Ayah">Ayah</option>', false)
            ->assertSee('<option value="Ibu">Ibu</option>', false)
            ->assertSee('<option value="Lainnya">Lainnya</option>', false);

        // 5. Phone inputs reject letters in Kru profile and Staff Crewing Data Kru
        $this->putJson('/kru-kapal/profil-pelaut', [
            'no_hp' => '0812abc7890',
        ])->assertStatus(422);

        $this->putJson('/kru-kapal/profil-pelaut', [
            'nik_telp' => '0812xyz',
        ])->assertStatus(422);

        $this->actingAs($staffUser);
        $this->postJson('/staff-crewing/kru', [
            'nama_lengkap' => 'Kru Kuat',
            'posisi' => 'Chef',
            'kontak' => '0812huruf99',
            'domisili' => 'Bandung',
            'sertif_nomor' => 'SRT-N-01',
            'sertif_exp' => now()->addYear()->toDateString(),
            'mcu_nomor' => 'MCU-N-01',
            'mcu_exp' => now()->addYear()->toDateString(),
            'seaman_book_nomor' => 'SB-N-01',
            'seaman_book_exp' => now()->addYear()->toDateString(),
        ])->assertStatus(422);

        $createRes = $this->postJson('/staff-crewing/kru', [
            'nama_lengkap' => 'Kru Kuat',
            'posisi' => 'Chef',
            'kontak' => '081234567890',
            'domisili' => 'Bandung',
            'sertif_nomor' => 'SRT-N-01',
            'sertif_exp' => now()->addYear()->toDateString(),
            'mcu_nomor' => 'MCU-N-01',
            'mcu_exp' => now()->addYear()->toDateString(),
            'seaman_book_nomor' => 'SB-N-01',
            'seaman_book_exp' => now()->addYear()->toDateString(),
        ])->assertStatus(201);

        $kruId = $createRes->json('crew.id');
        $this->putJson("/staff-crewing/kru/{$kruId}", [
            'nama_lengkap' => 'Kru Kuat',
            'posisi' => 'Chef',
            'kontak' => '0812-abc',
            'domisili' => 'Bandung',
        ])->assertStatus(422);
    }
}
