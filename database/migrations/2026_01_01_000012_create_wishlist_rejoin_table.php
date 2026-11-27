<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wishlist_rejoin', function (Blueprint $table) {
            $table->increments('rejoin_id');
            $table->string('kru_id', 20)->nullable();
            $table->string('nama_lengkap', 150);
            $table->string('no_ijazah', 100)->nullable();
            $table->string('posisi_terakhir', 100)->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('kapal_terakhir', 100)->nullable();
            $table->date('tgl_daftar');
            $table->enum('status_rejoin', ['Menunggu', 'Dipertimbangkan', 'Diterima', 'Ditolak'])->default('Menunggu');
            $table->text('catatan')->nullable();

            $table->index('kru_id', 'idx_rejoin_kru');
            $table->foreign('kru_id', 'fk_rejoin_kru')->references('kru_id')->on('kru')->nullOnDelete();
            $table->comment('Daftar kru yang ingin bergabung kembali');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishlist_rejoin');
    }
};
