<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->bigIncrements('notifikasi_id');
            $table->unsignedBigInteger('user_id');
            $table->string('judul', 150);
            $table->text('pesan');
            $table->enum('kategori', ['plotting', 'mutasi', 'onboard', 'calling', 'dokumen', 'akun', 'sistem'])->default('sistem');
            $table->string('tautan', 255)->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['user_id', 'is_read'], 'idx_notif_user_read');
            $table->index('created_at', 'idx_notif_created');

            $table->foreign('user_id', 'fk_notif_user')->references('id')->on('users')->cascadeOnDelete();
            $table->comment('Notifikasi web real-time untuk seluruh 6 role pengguna');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
    }
};
