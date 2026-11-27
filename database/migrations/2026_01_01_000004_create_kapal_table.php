<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kapal', function (Blueprint $table) {
            $table->string('kapal_id', 20)->primary()->comment('Contoh: AML-001, AHTS-001 — sesuai ID_MASTER CCF');
            $table->string('nama_kapal', 100);
            $table->enum('jenis_kapal', ['MV', 'AHTS', 'Tanker', 'Tug', 'Supply Vessel', 'Other'])->default('MV');
            $table->string('lokasi_kapal', 150)->nullable()->comment('Pelabuhan atau koordinat terakhir');
            $table->unsignedTinyInteger('kapasitas_kru')->nullable()->comment('Jumlah kru maksimum');
            $table->enum('status_kapal', ['Aktif Beroperasi', 'Sandar', 'Maintenance', 'Non-Aktif'])->default('Aktif Beroperasi');
            $table->timestamps();
            $table->comment('Master data kapal (dari sheet ID_MASTER CCF)');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kapal');
    }
};
