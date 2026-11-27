<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_mutasi', function (Blueprint $table) {
            $table->increments('mutasi_id');
            $table->string('no_spm', 50)->unique()->comment('Contoh: 001/SPM-AML/CREW/XI/2026');
            $table->string('cc_id', 20)->nullable()->comment('Referensi ke crew_change yang di-approve');
            $table->string('kru_id', 20)->comment('Kru yang dimutasi');
            $table->string('kapal_id', 20);
            $table->unsignedSmallInteger('posisi_id');
            $table->dateTime('tanggal_input')->useCurrent();
            $table->date('tanggal_mutasi')->comment('Tanggal efektif mutasi / onboard');
            $table->unsignedBigInteger('diterbitkan_oleh')->comment('user_id Crewing Executive');
            $table->string('posisi_penandatangan', 100)->nullable();
            $table->enum('status_onoff_mutasi', ['On Signing', 'Off Signing', 'Selesai', 'Dibatalkan'])->default('On Signing');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index('kru_id', 'idx_mut_kru');
            $table->index('kapal_id', 'idx_mut_kapal');
            $table->index('cc_id', 'idx_mut_cc');
            $table->index('status_onoff_mutasi', 'idx_mut_status');

            $table->foreign('cc_id', 'fk_mut_cc')->references('cc_id')->on('crew_change')->nullOnDelete();
            $table->foreign('kru_id', 'fk_mut_kru')->references('kru_id')->on('kru');
            $table->foreign('kapal_id', 'fk_mut_kapal')->references('kapal_id')->on('kapal');
            $table->foreign('posisi_id', 'fk_mut_posisi')->references('posisi_id')->on('posisi');
            $table->foreign('diterbitkan_oleh', 'fk_mut_penerbit')->references('id')->on('users');
            $table->comment('Surat Perintah Mutasi (SPM) yang diterbitkan Crewing Executive');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_mutasi');
    }
};
