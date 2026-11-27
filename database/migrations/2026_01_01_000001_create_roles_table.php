<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->tinyIncrements('role_id');
            $table->string('role_name', 50)->unique()->comment('Staff Crewing | Crewing Manager | Crewing Executive | Kru Kapal | Head of Support Service | Super Admin');
            $table->string('slug', 50)->unique()->comment('staff-crewing | crewing-manager | crewing-executive | kru-kapal | head-support | super-admin');
            $table->string('deskripsi', 255)->nullable();
            $table->comment('Master referensi role pengguna');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
