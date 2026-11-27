<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kru', function (Blueprint $table) {
            $table->string('kru_id', 20)->primary()->comment('ID unik kru, contoh: BRL1024');
            $table->unsignedBigInteger('user_id')->nullable()->comment('NULL jika kru belum punya akun sistem');
            $table->string('nik', 16)->unique()->comment('NIK KTP 16 digit');
            $table->string('nama_lengkap', 150);
            $table->unsignedSmallInteger('posisi_id')->comment('Jabatan/posisi default kru');
            $table->enum('jenis_kelamin', ['L', 'P'])->default('L');
            $table->string('tempat_lahir', 100)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->text('alamat')->nullable();
            $table->string('domisili', 200)->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('nik_nama', 150)->nullable()->comment('Nama kontak darurat (Next of Kin)');
            $table->string('nik_hubungan', 50)->nullable()->comment('Hubungan: Istri, Suami, Ayah, dll.');
            $table->string('nik_telp', 20)->nullable();
            $table->string('nama_bank', 50)->nullable();
            $table->string('no_rekening', 30)->nullable();
            $table->enum('status_kru', ['Onboard', 'Offboard', 'Cuti', 'Overstay', 'Non-Aktif', 'Wishlist Rejoin'])->default('Offboard');
            $table->date('tgl_kontrak_mulai')->nullable();
            $table->date('tgl_kontrak_selesai')->nullable();
            $table->string('kapal_terakhir_id', 20)->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index('posisi_id', 'idx_kru_posisi');
            $table->index('user_id', 'idx_kru_user');
            $table->index('status_kru', 'idx_kru_status');

            $table->foreign('posisi_id', 'fk_kru_posisi')->references('posisi_id')->on('posisi');
            $table->foreign('user_id', 'fk_kru_user')->references('id')->on('users')->nullOnDelete();
            $table->foreign('kapal_terakhir_id', 'fk_kru_kapal_last')->references('kapal_id')->on('kapal')->nullOnDelete();
            $table->comment('Master data kru/pelaut (dari sheet MASTER DATA CREW CCF)');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kru');
    }
};
