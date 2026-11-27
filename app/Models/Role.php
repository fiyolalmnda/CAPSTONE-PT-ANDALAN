<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $table = 'roles';

    protected $primaryKey = 'role_id';

    public $timestamps = false;

    protected $fillable = [
        'role_name',
        'slug',
        'deskripsi',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'role_id', 'role_id');
    }

    public function domainSuffix(): string
    {
        return match ($this->slug) {
            'super-admin' => '@admin.andalan.co.id',
            'staff-crewing' => '@staff.andalan.co.id',
            'crewing-manager' => '@manager.andalan.co.id',
            'crewing-executive' => '@executive.andalan.co.id',
            'head-support' => '@support.andalan.co.id',
            'kru-kapal' => '@kru.andalan.co.id',
            default => '@andalan.co.id',
        };
    }

    public function dashboardRoute(): string
    {
        return match ($this->slug) {
            'super-admin' => 'super-admin.dashboard',
            'staff-crewing' => 'staff-crewing.dashboard',
            'crewing-manager' => 'crewing-manager.dashboard',
            'crewing-executive' => 'crewing-executive.dashboard',
            'head-support' => 'head-support.dashboard',
            'kru-kapal' => 'kru-kapal.dashboard',
            default => 'staff-crewing.dashboard',
        };
    }
}
