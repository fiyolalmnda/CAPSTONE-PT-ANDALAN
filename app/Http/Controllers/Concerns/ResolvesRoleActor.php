<?php

namespace App\Http\Controllers\Concerns;

use App\Models\LogAktivitas;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

trait ResolvesRoleActor
{
    protected function resolveActor(string $roleSlug, array $allowedSlugs = []): ?User
    {
        $authUser = Auth::user();
        $accepted = array_merge([$roleSlug], $allowedSlugs);
        if ($authUser && in_array($authUser->role?->slug, $accepted, true)) {
            return $authUser;
        }

        $role = Role::where('slug', $roleSlug)->first();
        if (! $role) {
            return User::first();
        }

        return User::where('role_id', $role->role_id)
            ->where('status', 'Aktif')
            ->first()
            ?? User::where('role_id', $role->role_id)->first()
            ?? User::first();
    }

    protected function logActivity(?User $actor, string $aksi, string $modul, ?string $referensiId = null, ?string $deskripsi = null): void
    {
        if (! $actor) {
            return;
        }

        LogAktivitas::record(
            $actor->id,
            $aksi,
            $modul,
            $referensiId,
            $deskripsi,
            request()?->ip()
        );
    }
}
