<?php

namespace Tests\Feature\Iterasi1\SuperAdmin;

use App\Models\Kapal;
use App\Models\Kru;
use App\Models\Penempatan;
use App\Models\Posisi;
use App\Models\Role;
use App\Models\User;
use Tests\Feature\Concerns\InteractsWithAndalanFeature;
use Tests\TestCase;

class DataMasterDanSuperAdminTest extends TestCase
{
    use InteractsWithAndalanFeature;

    /**
     * Master reference data only: 6 roles, exact 13 posisi, 1 Super Admin, 0 operational dummy rows.
     */
    public function test_fresh_database_contains_only_master_reference_and_super_admin(): void
    {
        $this->assertEquals(6, Role::count());
        $this->assertEquals(13, Posisi::count());
        $this->assertEquals(1, User::count());
        $this->assertEquals(0, Kapal::count());
        $this->assertEquals(0, Kru::count());
        $this->assertEquals(0, Penempatan::count());

        $expectedPosisi = [
            'Nahkoda',
            'Chief Officer',
            'Second Officer',
            'Chief Engineer',
            'Second Engineer',
            'Third Engineer',
            'Bosun',
            'Able Seaman',
            'Oiler',
            'Chef',
            'Mess Man',
            'Cadet Deck',
            'Cadet Engine',
        ];
        $this->assertEquals($expectedPosisi, Posisi::orderBy('posisi_id')->pluck('nama_posisi')->all());
        $this->assertDatabaseHas('users', [
            'email' => 'superadmin@admin.andalan.co.id',
            'status' => 'Aktif',
        ]);
    }
}
