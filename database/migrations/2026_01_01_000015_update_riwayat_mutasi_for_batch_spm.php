<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('riwayat_mutasi', function (Blueprint $table) {
            $table->dropUnique(['no_spm']);
            $table->index('no_spm', 'idx_mut_no_spm');

            if (! Schema::hasColumn('riwayat_mutasi', 'pelabuhan')) {
                $table->string('pelabuhan', 150)->nullable()->after('kapal_id');
            }
            if (! Schema::hasColumn('riwayat_mutasi', 'tanggal_surat')) {
                $table->date('tanggal_surat')->nullable()->after('tanggal_input');
            }
            if (! Schema::hasColumn('riwayat_mutasi', 'penandatangan')) {
                $table->string('penandatangan', 120)->nullable()->after('diterbitkan_oleh');
            }
            if (! Schema::hasColumn('riwayat_mutasi', 'jenis_mutasi')) {
                $table->string('jenis_mutasi', 100)->nullable()->after('posisi_penandatangan');
            }
        });

        // Satukan nomor SPM lama yang sempat dipecah dengan akhiran -2, -3 dst menjadi 1 nomor SPM yang sama
        $rows = \Illuminate\Support\Facades\DB::table('riwayat_mutasi')->orderBy('mutasi_id')->get();
        foreach ($rows as $row) {
            if (preg_match('/^(.+\/\d{4})-\d+$/', (string) $row->no_spm, $m)) {
                $baseNo = $m[1];
                $parentExists = \Illuminate\Support\Facades\DB::table('riwayat_mutasi')
                    ->where('no_spm', $baseNo)
                    ->where('kapal_id', $row->kapal_id)
                    ->where('tanggal_mutasi', $row->tanggal_mutasi)
                    ->exists();
                if ($parentExists) {
                    \Illuminate\Support\Facades\DB::table('riwayat_mutasi')
                        ->where('mutasi_id', $row->mutasi_id)
                        ->update(['no_spm' => $baseNo]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::table('riwayat_mutasi', function (Blueprint $table) {
            $table->dropIndex('idx_mut_no_spm');
            $table->unique('no_spm');

            foreach (['pelabuhan', 'tanggal_surat', 'penandatangan', 'jenis_mutasi'] as $col) {
                if (Schema::hasColumn('riwayat_mutasi', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
