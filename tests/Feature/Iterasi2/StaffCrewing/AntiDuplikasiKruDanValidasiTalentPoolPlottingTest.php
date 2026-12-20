<?php

namespace Tests\Feature\Iterasi2\StaffCrewing;

use App\Models\Kru;
use App\Models\Role;
use App\Models\User;
use Tests\Feature\Concerns\InteractsWithAndalanFeature;
use Tests\TestCase;

class AntiDuplikasiKruDanValidasiTalentPoolPlottingTest extends TestCase
{
    use InteractsWithAndalanFeature;

    /**
     * Feedback UAT 20 Des:
     * 1. Melengkapi data kru hasil sinkronisasi akun memakai ID yang sama & menolak simpan ulang ganda (anti-duplikasi ID).
     * 2. Pengajuan plotting wajib memilih kru valid dari talent pool (tolak kosong, spasi, nama acak, & duplikat).
     */
    public function test_anti_duplikasi_id_kru_dan_validasi_ketat_talent_pool_plotting(): void
    {
        $roles = Role::pluck('role_id', 'slug');
        $this->actAsRole('super-admin');

        $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Staff Validasi FB',
            'role_id' => $roles['staff-crewing'],
            'username' => 'staff.valfb',
            'temp_password' => 'Pass#2026',
        ])->assertStatus(201);

        $bejoRes = $this->postJson('/super-admin/manajemen-pengguna', [
            'name' => 'Bejo Santoso',
            'role_id' => $roles['kru-kapal'],
            'username' => 'bejo.fb2',
            'temp_password' => 'Bejo#2026',
        ])->assertStatus(201);

        $autoKruId = $bejoRes->json('user.kruId');
        $staff = User::where('email', 'staff.valfb@staff.andalan.co.id')->firstOrFail();
        $this->actingAs($staff);

        // Melengkapi data Bejo memperbarui entri baseline yang sama (tanpa ID ganda)
        $completeRes = $this->postJson('/staff-crewing/kru', [
            'nama_lengkap' => 'Bejo Santoso',
            'posisi' => 'Chief Officer',
            'kontak' => '081277770001',
            'domisili' => 'Semarang',
            'sertif_nomor' => 'SRT-BEJO-01',
            'sertif_exp' => now()->addYear()->toDateString(),
            'mcu_nomor' => 'MCU-BEJO-01',
            'mcu_exp' => now()->addYear()->toDateString(),
            'seaman_book_nomor' => 'SB-BEJO-01',
            'seaman_book_exp' => now()->addYear()->toDateString(),
        ])->assertStatus(201);

        $this->assertSame($autoKruId, $completeRes->json('crew.id'));
        $this->assertSame(1, Kru::where('nama_lengkap', 'Bejo Santoso')->count());

        // Simpan ulang data yang sama (double submit) wajib ditolak 422
        $this->postJson('/staff-crewing/kru', [
            'nama_lengkap' => 'Bejo Santoso',
            'posisi' => 'Chief Officer',
            'kontak' => '081277770001',
            'domisili' => 'Semarang',
            'sertif_nomor' => 'SRT-BEJO-01',
            'sertif_exp' => now()->addYear()->toDateString(),
            'mcu_nomor' => 'MCU-BEJO-01',
            'mcu_exp' => now()->addYear()->toDateString(),
            'seaman_book_nomor' => 'SB-BEJO-01',
            'seaman_book_exp' => now()->addYear()->toDateString(),
        ])->assertStatus(422);
        $this->assertSame(1, Kru::where('nama_lengkap', 'Bejo Santoso')->count());

        // Validasi ketat talent pool pada Plotting Roster
        $this->postJson('/staff-crewing/kapal', [
            'nama_kapal' => 'SV Andalan Uji',
            'kategori_kapal' => 'Offshore Supply Vessel',
            'total_kru' => 24,
            'lokasi_kapal' => 'Pelabuhan Tanjung Priok',
            'status' => 'Sedang Berlayar',
        ])->assertStatus(201);

        // Formasi kosong -> 422
        $this->postJson('/staff-crewing/roster', [
            'kapal' => 'SV Andalan Uji',
            'pelabuhan' => 'Pelabuhan Tanjung Priok',
            'tanggal' => now()->addDays(5)->toDateString(),
            'as_draft' => false,
            'crews' => [],
        ])->assertStatus(422);

        // Spasi saja -> 422
        $this->postJson('/staff-crewing/roster', [
            'kapal' => 'SV Andalan Uji',
            'pelabuhan' => 'Pelabuhan Tanjung Priok',
            'tanggal' => now()->addDays(5)->toDateString(),
            'as_draft' => false,
            'crews' => [['nama' => '   ', 'posisi' => 'Chief Officer']],
        ])->assertStatus(422);

        // Nama acak di luar talent pool -> 422
        $this->postJson('/staff-crewing/roster', [
            'kapal' => 'SV Andalan Uji',
            'pelabuhan' => 'Pelabuhan Tanjung Priok',
            'tanggal' => now()->addDays(5)->toDateString(),
            'as_draft' => false,
            'crews' => [['nama' => 'Nama Ngawur Non Pool', 'posisi' => 'Able Seaman']],
        ])->assertStatus(422);

        // Kru duplikat dalam 1 plotting -> 422
        $this->postJson('/staff-crewing/roster', [
            'kapal' => 'SV Andalan Uji',
            'pelabuhan' => 'Pelabuhan Tanjung Priok',
            'tanggal' => now()->addDays(5)->toDateString(),
            'as_draft' => false,
            'crews' => [
                ['kru_id' => $autoKruId, 'nama' => 'Bejo Santoso', 'posisi' => 'Chief Officer'],
                ['kru_id' => $autoKruId, 'nama' => 'Bejo Santoso', 'posisi' => 'Chief Officer'],
            ],
        ])->assertStatus(422);

        // Kru valid dari talent pool -> berhasil (Menunggu Review)
        $validRes = $this->postJson('/staff-crewing/roster', [
            'kapal' => 'SV Andalan Uji',
            'pelabuhan' => 'Pelabuhan Tanjung Priok',
            'tanggal' => now()->addDays(5)->toDateString(),
            'as_draft' => false,
            'crews' => [
                ['kru_id' => $autoKruId, 'nama' => 'Bejo Santoso', 'posisi' => 'Chief Officer'],
            ],
        ])->assertStatus(201);

        $this->assertDatabaseHas('crew_change', [
            'cc_id' => $validRes->json('roster.id'),
            'status_crew_change' => 'Menunggu Review',
        ]);
    }
}
