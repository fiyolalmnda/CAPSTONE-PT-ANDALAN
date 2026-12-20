<?php

namespace Tests\Feature\Concerns;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

trait InteractsWithAndalanFeature
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    protected function actAsRole(string $slug): User
    {
        $role = Role::where('slug', $slug)->firstOrFail();
        $user = User::where('role_id', $role->role_id)->where('status', 'Aktif')->first();
        if (! $user) {
            $domain = match ($slug) {
                'super-admin' => 'admin',
                'staff-crewing' => 'staff',
                'crewing-manager' => 'manager',
                'crewing-executive' => 'executive',
                'head-support' => 'support',
                default => 'kru',
            };
            $username = 'helper.'.str_replace('-', '', $slug);
            $user = User::create([
                'role_id' => $role->role_id,
                'username' => $username,
                'name' => 'Helper '.$role->role_name,
                'email' => "{$username}@{$domain}.andalan.co.id",
                'password' => Hash::make('Helper#2026'),
                'status' => 'Aktif',
            ]);
        }
        $this->actingAs($user);

        return $user;
    }
}
