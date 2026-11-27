<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penempatan', function (Blueprint $table) {
            $table->increments('penempatan_id');
            $table->string('kru_id', 20);
            $table->string('kapal_id', 20);
            $table->unsignedSmallInteger('posisi_id');
            $table->date('tanggal_onboard');
            $table->date('rencana_offboard')->nullable();
            $table->date('tanggal_offboard')->nullable()->comment('Aktual offboard; NULL = masih onboard');
            $table->unsignedTinyInteger('durasi_kontrak_bulan')->nullable();
            $table->enum('status_penempatan', ['Onboard', 'Selesai', 'Overstay', 'Dibatalkan'])->default('Onboard');
            $table->string('pelabuhan_sandar', 150)->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index('kru_id', 'idx_pen_kru');
            $table->index('kapal_id', 'idx_pen_kapal');
            $table->index('status_penempatan', 'idx_pen_status');

            $table->foreign('kru_id', 'fk_pen_kru')->references('kru_id')->on('kru');
            $table->foreign('kapal_id', 'fk_pen_kapal')->references('kapal_id')->on('kapal');
            $table->foreign('posisi_id', 'fk_pen_posisi')->references('posisi_id')->on('posisi');
            $table->comment('Riwayat & status penempatan kru per kapal (roster)');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penempatan');
    }
};
