<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posisi', function (Blueprint $table) {
            $table->smallIncrements('posisi_id');
            $table->string('kode_posisi', 20)->unique()->comment('Kode posisi pelaut di kapal');
            $table->string('nama_posisi', 100)->comment('Nama posisi pelaut resmi (13 posisi)');
            $table->enum('departemen', ['Deck', 'Engine', 'Catering', 'General'])->default('Deck');
            $table->comment('Master posisi pelaut di kapal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posisi');
    }
};
