<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_kru', function (Blueprint $table) {
            $table->increments('dokumen_id');
            $table->string('kru_id', 20);
            $table->enum('jenis_dokumen', [
                'Sertifikat',
                'MCU',
                'Buku Pelaut',
            ]);
            $table->string('nomor_dokumen', 100);
            $table->date('tanggal_terbit')->nullable();
            $table->date('tanggal_kadaluwarsa')->nullable();
            $table->string('file_path', 255)->nullable()->comment('Path file PDF/scan dokumen');
            $table->enum('status_validasi', ['Valid', 'Mendekati Expire', 'Kedaluwarsa', 'Belum Divalidasi'])->default('Belum Divalidasi');
            $table->string('catatan', 255)->nullable();
            $table->timestamps();

            $table->index('kru_id', 'idx_dok_kru');
            $table->index('jenis_dokumen', 'idx_dok_jenis');
            $table->index('status_validasi', 'idx_dok_status');

            $table->foreign('kru_id', 'fk_dokumen_kru')->references('kru_id')->on('kru')->cascadeOnDelete();
            $table->comment('Dokumen legal pelaut: Sertifikat, MCU, dan Buku Pelaut');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_kru');
    }
};
