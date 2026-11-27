<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crew_change', function (Blueprint $table) {
            $table->string('cc_id', 20)->primary()->comment('Format: DRF-YYYY-NNN, contoh: DRF-2026-091');
            $table->string('kapal_id', 20);
            $table->string('pelabuhan', 150);
            $table->date('tanggal_rencana')->comment('Rencana tanggal crew change');
            $table->date('tanggal_pelaksanaan')->nullable()->comment('Aktual pelaksanaan');
            $table->enum('jenis_cc', ['Pergantian Kru', 'Formasi Penuh (Onboard)', 'Tambahan Kru', 'Penarikan Kru'])->default('Pergantian Kru');
            $table->unsignedBigInteger('dibuat_oleh')->comment('user_id Staff Crewing');
            $table->text('catatan_staff')->nullable();
            $table->unsignedBigInteger('direview_oleh')->nullable()->comment('user_id Crewing Manager');
            $table->dateTime('tgl_review')->nullable();
            $table->text('catatan_manager')->nullable();
            $table->enum('status_crew_change', [
                'Draft',
                'Menunggu Review',
                'Perlu Revisi',
                'Disetujui Manager',
                'Diterbitkan SPM',
                'Dibatalkan',
            ])->default('Draft');
            $table->timestamps();

            $table->index('kapal_id', 'idx_cc_kapal');
            $table->index('status_crew_change', 'idx_cc_status');
            $table->index('dibuat_oleh', 'idx_cc_pembuat');

            $table->foreign('kapal_id', 'fk_cc_kapal')->references('kapal_id')->on('kapal');
            $table->foreign('dibuat_oleh', 'fk_cc_pembuat')->references('id')->on('users');
            $table->foreign('direview_oleh', 'fk_cc_reviewer')->references('id')->on('users')->nullOnDelete();
            $table->comment('Header dokumen crew change/plotting kru');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crew_change');
    }
};
