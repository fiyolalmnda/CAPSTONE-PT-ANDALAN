<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calling_kru', function (Blueprint $table) {
            $table->increments('calling_id');
            $table->unsignedInteger('mutasi_id')->comment('SPM yang bersangkutan');
            $table->string('kru_id', 20);
            $table->enum('status_calling', ['Belum Dihubungi', 'Menunggu Respon', 'Dikonfirmasi', 'Tidak Dapat Dihubungi', 'Dibatalkan'])->default('Belum Dihubungi');
            $table->enum('urgensi', ['h1', 'h2', 'h3', 'minggu_ini', 'normal'])->default('normal');
            $table->dateTime('tgl_terakhir_dihubungi')->nullable();
            $table->string('pesan_template', 50)->nullable()->comment('konfirmasi | pengingat | darurat');
            $table->text('pesan_custom')->nullable();
            $table->string('no_wa', 20);
            $table->unsignedBigInteger('dipanggil_oleh')->comment('user_id Crewing Executive');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index('kru_id', 'idx_call_kru');
            $table->index('mutasi_id', 'idx_call_mutasi');

            $table->foreign('mutasi_id', 'fk_call_mutasi')->references('mutasi_id')->on('riwayat_mutasi');
            $table->foreign('kru_id', 'fk_call_kru')->references('kru_id')->on('kru');
            $table->foreign('dipanggil_oleh', 'fk_call_exec')->references('id')->on('users');
            $table->comment('Log pemanggilan kru via WhatsApp oleh Crewing Executive');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calling_kru');
    }
};
