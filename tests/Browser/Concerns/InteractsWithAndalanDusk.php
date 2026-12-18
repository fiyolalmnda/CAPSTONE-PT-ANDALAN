<?php

namespace Tests\Browser\Concerns;

use App\Models\CallingKru;
use App\Models\CrewChange;
use App\Models\DokumenKru;
use App\Models\Kapal;
use App\Models\Kru;
use App\Models\LogAktivitas;
use App\Models\Notifikasi;
use App\Models\Penempatan;
use App\Models\Posisi;
use App\Models\RiwayatMutasi;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Laravel\Dusk\Browser;

trait InteractsWithAndalanDusk
{
    protected string $duskKruName = 'Dusk Pelaut Uji';

    protected string $duskKruEmail = 'dusk.pelaut@kru.andalan.co.id';

    protected string $duskKapalName = 'MV Dusk Nusantara';

    protected string $duskNewAccountEmail = 'dusk.baru@staff.andalan.co.id';

    protected function setUp(): void
    {
        parent::setUp();
        $this->cleanupDuskArtifacts();
    }

    protected function tearDown(): void
    {
        $this->cleanupDuskArtifacts();
        parent::tearDown();
    }

    protected function cleanupDuskArtifacts(): void
    {
        $duskKruIds = Kru::where('nama_lengkap', $this->duskKruName)->pluck('kru_id');
        $duskKapalIds = Kapal::where('nama_kapal', $this->duskKapalName)->pluck('kapal_id');

        if ($duskKruIds->isNotEmpty()) {
            CallingKru::whereIn('kru_id', $duskKruIds)->delete();
            RiwayatMutasi::whereIn('kru_id', $duskKruIds)->delete();
            Penempatan::whereIn('kru_id', $duskKruIds)->delete();
            DokumenKru::whereIn('kru_id', $duskKruIds)->get()->each->deletePhysicalFile();
            DokumenKru::whereIn('kru_id', $duskKruIds)->delete();
        }

        if ($duskKapalIds->isNotEmpty()) {
            $ccIds = CrewChange::whereIn('kapal_id', $duskKapalIds)->pluck('cc_id');
            if ($ccIds->isNotEmpty()) {
                RiwayatMutasi::whereIn('cc_id', $ccIds)->delete();
                CrewChange::whereIn('cc_id', $ccIds)->delete();
            }
            Penempatan::whereIn('kapal_id', $duskKapalIds)->delete();
        }

        if ($duskKruIds->isNotEmpty()) {
            Kru::whereIn('kru_id', $duskKruIds)->delete();
        }

        if ($duskKapalIds->isNotEmpty()) {
            Kapal::whereIn('kapal_id', $duskKapalIds)->delete();
        }

        $duskUserIds = User::whereIn('email', [
            $this->duskKruEmail,
            $this->duskNewAccountEmail,
        ])->pluck('id');

        if ($duskUserIds->isNotEmpty()) {
            Notifikasi::whereIn('user_id', $duskUserIds)->delete();
            LogAktivitas::whereIn('user_id', $duskUserIds)->delete();
            User::whereIn('id', $duskUserIds)->delete();
        }
    }

    protected function resolveRoleUser(string $roleSlug): User
    {
        $role = Role::where('slug', $roleSlug)->firstOrFail();
        $existing = User::where('role_id', $role->role_id)
            ->where('status', 'Aktif')
            ->first();

        if ($existing) {
            return $existing;
        }

        return User::create([
            'role_id' => $role->role_id,
            'username' => 'dusk.' . str_replace('-', '_', $roleSlug),
            'name' => 'Dusk ' . $role->role_name,
            'email' => 'dusk.' . str_replace('-', '_', $roleSlug) . $role->domainSuffix(),
            'password' => Hash::make('Dusk#2026'),
            'status' => 'Aktif',
        ]);
    }

    protected function ensureDuskKruUser(): User
    {
        $kruRole = Role::where('slug', 'kru-kapal')->firstOrFail();

        $user = User::firstOrCreate(
            ['email' => $this->duskKruEmail],
            [
                'role_id' => $kruRole->role_id,
                'username' => 'dusk.pelaut',
                'name' => $this->duskKruName,
                'password' => Hash::make('Kru#2026'),
                'status' => 'Aktif',
            ]
        );

        $kru = Kru::where('nama_lengkap', $this->duskKruName)->first();
        if ($kru && $kru->user_id !== $user->id) {
            $kru->update([
                'user_id' => $user->id,
                'email' => $user->email,
            ]);
        }

        return $user;
    }

    protected function ensureDuskKruRecord(): Kru
    {
        $kru = Kru::where('nama_lengkap', $this->duskKruName)->first();
        if ($kru) {
            return $kru;
        }

        $posisi = Posisi::where('kode_posisi', 'MAS')->first() ?? Posisi::firstOrFail();
        $nextNumber = 1040 + Kru::count();
        while (Kru::where('kru_id', 'BRL' . $nextNumber)->exists()) {
            $nextNumber++;
        }

        return Kru::create([
            'kru_id' => 'BRL' . $nextNumber,
            'nik' => '3578' . str_pad((string) random_int(100000000000, 999999999999), 12, '0', STR_PAD_LEFT),
            'nama_lengkap' => $this->duskKruName,
            'posisi_id' => $posisi->posisi_id,
            'jenis_kelamin' => 'L',
            'domisili' => 'Surabaya',
            'alamat' => 'Surabaya',
            'no_hp' => '081234567891',
            'status_kru' => 'Offboard',
        ]);
    }

    protected function ensureDuskKapalRecord(): Kapal
    {
        $kapal = Kapal::where('nama_kapal', $this->duskKapalName)->first();
        if ($kapal) {
            return $kapal;
        }

        $seq = Kapal::count() + 1;
        while (Kapal::where('kapal_id', 'AML-' . str_pad((string) $seq, 3, '0', STR_PAD_LEFT))->exists()) {
            $seq++;
        }

        return Kapal::create([
            'kapal_id' => 'AML-' . str_pad((string) $seq, 3, '0', STR_PAD_LEFT),
            'nama_kapal' => $this->duskKapalName,
            'jenis_kapal' => 'MV',
            'lokasi_kapal' => 'Pelabuhan Tanjung Priok',
            'kapasitas_kru' => 20,
            'status_kapal' => 'Aktif Beroperasi',
        ]);
    }

    protected function setDateInput(Browser $browser, string $duskName, string $isoDate): void
    {
        $browser->script("
            const el = document.querySelector('[dusk=\"{$duskName}\"]');
            if (el) {
                el.value = '{$isoDate}';
                el.dispatchEvent(new Event('input', { bubbles: true }));
                el.dispatchEvent(new Event('change', { bubbles: true }));
            }
        ");
    }
}
