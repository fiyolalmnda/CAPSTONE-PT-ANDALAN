<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_aktivitas', function (Blueprint $table) {
            $table->bigIncrements('log_id');
            $table->unsignedBigInteger('user_id');
            $table->string('aksi', 100)->comment('Contoh: CREATE_KRU, APPROVE_CC, PUBLISH_SPM, DELETE_USER');
            $table->string('modul', 50)->comment('Modul: kru, kapal, crew_change, mutasi, user');
            $table->string('referensi_id', 50)->nullable()->comment('ID entitas yang terdampak');
            $table->text('deskripsi')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('user_id', 'idx_log_user');
            $table->index('aksi', 'idx_log_aksi');
            $table->index('modul', 'idx_log_modul');

            $table->foreign('user_id', 'fk_log_user')->references('id')->on('users')->cascadeOnDelete();
            $table->comment('Audit trail seluruh aktivitas sistem (Super Admin)');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_aktivitas');
    }
};
