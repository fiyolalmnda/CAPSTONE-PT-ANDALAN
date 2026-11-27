<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedTinyInteger('role_id')->nullable()->after('id')->comment('FK ke tabel roles');
            $table->string('username', 60)->nullable()->after('role_id')->comment('Username unik per pengguna');
            $table->enum('status', ['Aktif', 'Non-Aktif', 'Suspended'])->default('Aktif')->after('remember_token');
            $table->dateTime('last_login')->nullable()->after('status')->comment('Waktu login terakhir');

            $table->unique('username', 'uq_username');
            $table->index('role_id', 'idx_users_role');
            $table->foreign('role_id', 'fk_users_role')->references('role_id')->on('roles');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign('fk_users_role');
            $table->dropIndex('idx_users_role');
            $table->dropUnique('uq_username');
            $table->dropColumn(['role_id', 'username', 'status', 'last_login']);
        });
    }
};
