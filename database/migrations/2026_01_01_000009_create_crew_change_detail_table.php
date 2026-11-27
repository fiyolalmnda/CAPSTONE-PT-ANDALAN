<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crew_change_detail', function (Blueprint $table) {
            $table->increments('detail_id');
            $table->string('cc_id', 20);
            $table->unsignedSmallInteger('posisi_id');
            $table->enum('tipe_perubahan', ['Pergantian', 'Onboard Baru', 'Penarikan'])->default('Pergantian');
            $table->string('kru_naik_id', 20)->nullable()->comment('kru_id Kru Pengganti');
            $table->string('kru_turun_id', 20)->nullable()->comment('kru_id Kru Keluar');
            $table->enum('alasan', ['Cuti', 'Selesai Kontrak', 'Sakit'])->nullable()->comment('Alasan offboard: Cuti, Selesai Kontrak, Sakit');
            $table->text('dokumen_check')->nullable()->comment('Daftar dokumen yang sudah diverifikasi');
            $table->text('catatan')->nullable();

            $table->index('cc_id', 'idx_ccd_cc');
            $table->index('kru_naik_id', 'idx_ccd_naik');
            $table->index('kru_turun_id', 'idx_ccd_turun');

            $table->foreign('cc_id', 'fk_ccd_cc')->references('cc_id')->on('crew_change')->cascadeOnDelete();
            $table->foreign('posisi_id', 'fk_ccd_posisi')->references('posisi_id')->on('posisi');
            $table->foreign('kru_naik_id', 'fk_ccd_kru_naik')->references('kru_id')->on('kru')->nullOnDelete();
            $table->foreign('kru_turun_id', 'fk_ccd_kru_turun')->references('kru_id')->on('kru')->nullOnDelete();
            $table->comment('Detail posisi per crew change: siapa naik & siapa turun');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crew_change_detail');
    }
};
