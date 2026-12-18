<?php

namespace Database\Seeders;

use App\Models\CallingKru;
use App\Models\CrewChange;
use App\Models\CrewChangeDetail;
use App\Models\DokumenKru;
use App\Models\Kapal;
use App\Models\Kru;
use App\Models\Notifikasi;
use App\Models\Penempatan;
use App\Models\Posisi;
use App\Models\RiwayatMutasi;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    /**
     * Seeder data dummy realistis untuk kebutuhan demo / UAT PT Andalan Maritim Logistik.
     * Bersifat idempotent (aman dijalankan ulang tanpa menghapus data eksisting).
     */
    public function run(): void
    {
        $roles = Role::pluck('role_id', 'slug');
        $posisiByKode = Posisi::pluck('posisi_id', 'kode_posisi');

        // ============================================================
        // 0. AKUN TESTER SIAP PAKAI UNTUK SELURUH ROLE (KECUALI SUPER ADMIN)
        //    Super Admin tetap memakai akun utama: superadmin@admin.andalan.co.id / Admin#2026
        // ============================================================
        $testerAccounts = [
            'staff-crewing' => [
                'username' => 'staff',
                'name' => 'Tester Staff Crewing',
                'email' => 'staff@staff.andalan.co.id',
            ],
            'crewing-manager' => [
                'username' => 'manager',
                'name' => 'Tester Crewing Manager',
                'email' => 'manager@manager.andalan.co.id',
            ],
            'crewing-executive' => [
                'username' => 'executive',
                'name' => 'Tester Crewing Executive',
                'email' => 'executive@executive.andalan.co.id',
            ],
            'head-support' => [
                'username' => 'support',
                'name' => 'Tester Head of Support',
                'email' => 'support@support.andalan.co.id',
            ],
            'kru-kapal' => [
                'username' => 'kru',
                'name' => 'Andi Saputra',
                'email' => 'kru@kru.andalan.co.id',
            ],
        ];

        $testerUsers = [];
        foreach ($testerAccounts as $roleSlug => $acc) {
            $testerUsers[$roleSlug] = User::updateOrCreate(
                ['email' => $acc['email']],
                [
                    'role_id' => $roles[$roleSlug],
                    'username' => $acc['username'],
                    'name' => $acc['name'],
                    'password' => Hash::make('Andalan#2026'),
                    'status' => 'Aktif',
                ]
            );
        }

        $staffUser = $testerUsers['staff-crewing'];
        $managerUser = $testerUsers['crewing-manager'];
        $execUser = $testerUsers['crewing-executive'];

        $upsertPenempatan = function (string $kruId, string $kapalId, string $tanggalOnboard, array $attributes): void {
            $existing = Penempatan::where('kru_id', $kruId)
                ->where('kapal_id', $kapalId)
                ->whereDate('tanggal_onboard', $tanggalOnboard)
                ->first();

            if ($existing) {
                $existing->update($attributes);
            } else {
                Penempatan::create(array_merge([
                    'kru_id' => $kruId,
                    'kapal_id' => $kapalId,
                    'tanggal_onboard' => $tanggalOnboard,
                ], $attributes));
            }
        };

        // ============================================================
        // 1. DATA KAPAL DUMMY (5 Armada Berbagai Jenis, Pelabuhan & Status)
        // ============================================================
        $vessels = [
            [
                'kapal_id' => 'AML-101',
                'nama_kapal' => 'MV Andalan Samudra',
                'jenis_kapal' => 'MV',
                'lokasi_kapal' => 'Pelabuhan Tanjung Priok',
                'kapasitas_kru' => 24,
                'status_kapal' => 'Aktif Beroperasi',
            ],
            [
                'kapal_id' => 'AML-102',
                'nama_kapal' => 'MT Andalan Perkasa',
                'jenis_kapal' => 'Tanker',
                'lokasi_kapal' => 'Pelabuhan Kalimantan',
                'kapasitas_kru' => 20,
                'status_kapal' => 'Aktif Beroperasi',
            ],
            [
                'kapal_id' => 'AML-103',
                'nama_kapal' => 'AHTS Andalan Bahari',
                'jenis_kapal' => 'AHTS',
                'lokasi_kapal' => 'Pelabuhan Banyuwangi',
                'kapasitas_kru' => 18,
                'status_kapal' => 'Aktif Beroperasi',
            ],
            [
                'kapal_id' => 'AML-104',
                'nama_kapal' => 'SV Andalan Logistik',
                'jenis_kapal' => 'Supply Vessel',
                'lokasi_kapal' => 'Pelabuhan Tanjung Priok',
                'kapasitas_kru' => 16,
                'status_kapal' => 'Sandar',
            ],
            [
                'kapal_id' => 'AML-105',
                'nama_kapal' => 'TB Andalan Jaya',
                'jenis_kapal' => 'Tug',
                'lokasi_kapal' => 'Pelabuhan Kalimantan',
                'kapasitas_kru' => 12,
                'status_kapal' => 'Maintenance',
            ],
            [
                'kapal_id' => 'AML-106',
                'nama_kapal' => 'MV Andalan Nusantara',
                'jenis_kapal' => 'MV',
                'lokasi_kapal' => 'Pelabuhan Banyuwangi',
                'kapasitas_kru' => 22,
                'status_kapal' => 'Aktif Beroperasi',
            ],
            [
                'kapal_id' => 'AML-107',
                'nama_kapal' => 'MT Andalan Prima',
                'jenis_kapal' => 'Tanker',
                'lokasi_kapal' => 'Pelabuhan Tanjung Priok',
                'kapasitas_kru' => 18,
                'status_kapal' => 'Sandar',
            ],
        ];

        foreach ($vessels as $v) {
            Kapal::updateOrCreate(['kapal_id' => $v['kapal_id']], $v);
        }

        // ============================================================
        // 2. AKUN LOGIN CONTOH UNTUK KRU KAPAL (Overstay, Mendekati Offboard, Onboard)
        // ============================================================
        $demoKruAccounts = [
            'BRL2001' => ['username' => 'bambang.wijaya', 'name' => 'Capt. Bambang Wijaya', 'email' => 'bambang.wijaya@kru.andalan.co.id'],
            'BRL2005' => ['username' => 'dimas.pratama',  'name' => 'Dimas Pratama',        'email' => 'dimas.pratama@kru.andalan.co.id'],
            'BRL2007' => ['username' => 'rizky.saputra',  'name' => 'Rizky Saputra',        'email' => 'rizky.saputra@kru.andalan.co.id'],
        ];

        $kruUserIds = [
            'BRL2019' => $testerUsers['kru-kapal']->id,
        ];
        foreach ($demoKruAccounts as $kruId => $acc) {
            $u = User::updateOrCreate(
                ['email' => $acc['email']],
                [
                    'role_id' => $roles['kru-kapal'],
                    'username' => $acc['username'],
                    'name' => $acc['name'],
                    'password' => Hash::make('KruDemo#2026'),
                    'status' => 'Aktif',
                ]
            );
            $kruUserIds[$kruId] = $u->id;
        }

        // ============================================================
        // 3. DATA KRU (18 Pelaut — 13 Posisi Resmi Lengkap!)
        //    Status: Overstay (4), Onboard Aktif & Mendekati Offboard (8),
        //            Offboard (4), Cuti (1), Wishlist Rejoin (1)
        // ============================================================
        // Tanggal acuan tetap agar seed ulang di hari lain tidak menggeser tanggal & menggandakan baris penempatan.
        // Status dokumen & overstay tetap disinkronkan terhadap tanggal real-time di akhir seeder.
        $today = Carbon::create(2026, 12, 17)->startOfDay();

        $crewsData = [
            // --- A. OVERSTAY (4 Kru di 3 Kapal) ---
            [
                'kru_id' => 'BRL2001', 'nik' => '3172011204780001', 'nama_lengkap' => 'Capt. Bambang Wijaya', 'kode' => 'MAS',
                'jk' => 'L', 'tempat_lahir' => 'Jakarta', 'tgl_lahir' => '1978-04-12', 'domisili' => 'Jakarta Utara',
                'no_hp' => '081210002001', 'email' => 'bambang.wijaya@kru.andalan.co.id',
                'nik_nama' => 'Sri Rahayu', 'nik_hubungan' => 'Istri', 'nik_telp' => '081290002001',
                'nama_bank' => 'Mandiri', 'no_rekening' => '1200098762001',
                'status_kru' => 'Overstay', 'kapal_id' => 'AML-101', 'pelabuhan' => 'Pelabuhan Tanjung Priok',
                'onboard' => $today->copy()->subDays(135), 'rencana_off' => $today->copy()->subDays(45), 'status_pen' => 'Overstay',
                'docs' => [
                    'Sertifikat'  => ['SRT-2001-ANT1', +420, 'Valid', 'ANT-I (Master Mariner) aktif'],
                    'MCU'         => ['MCU-2001-RSPL', -12,  'Kedaluwarsa', 'MCU habis masa berlaku, perlu pemeriksaan ulang segera'],
                    'Buku Pelaut' => ['SB-2001-JKT',   +540, 'Valid', 'Buku Pelaut resmi Ditjen Hubla'],
                ],
            ],
            [
                'kru_id' => 'BRL2002', 'nik' => '3578021506810002', 'nama_lengkap' => 'Hendra Kusuma', 'kode' => 'CE',
                'jk' => 'L', 'tempat_lahir' => 'Surabaya', 'tgl_lahir' => '1981-06-15', 'domisili' => 'Surabaya',
                'no_hp' => '081210002002', 'email' => 'hendra.kusuma@kru.andalan.co.id',
                'nik_nama' => 'Dewi Lestari', 'nik_hubungan' => 'Istri', 'nik_telp' => '081290002002',
                'nama_bank' => 'BCA', 'no_rekening' => '522098762002',
                'status_kru' => 'Overstay', 'kapal_id' => 'AML-102', 'pelabuhan' => 'Pelabuhan Kalimantan',
                'onboard' => $today->copy()->subDays(118), 'rencana_off' => $today->copy()->subDays(28), 'status_pen' => 'Overstay',
                'docs' => [
                    'Sertifikat'  => ['SRT-2002-ATT1', +25,  'Mendekati Expire', 'ATT-I mendekati batas masa berlaku'],
                    'MCU'         => ['MCU-2002-RSPL', +210, 'Valid', 'Fit to Sea Duty'],
                    'Buku Pelaut' => ['SB-2002-SBY',   +600, 'Valid', 'Buku Pelaut aktif'],
                ],
            ],
            [
                'kru_id' => 'BRL2003', 'nik' => '3374032008850003', 'nama_lengkap' => 'Dedi Kurniawan', 'kode' => 'BSN',
                'jk' => 'L', 'tempat_lahir' => 'Semarang', 'tgl_lahir' => '1985-08-20', 'domisili' => 'Semarang',
                'no_hp' => '081210002003', 'email' => 'dedi.kurniawan@kru.andalan.co.id',
                'nik_nama' => 'Rina Marlina', 'nik_hubungan' => 'Istri', 'nik_telp' => '081290002003',
                'nama_bank' => 'BRI', 'no_rekening' => '008901002003',
                'status_kru' => 'Overstay', 'kapal_id' => 'AML-101', 'pelabuhan' => 'Pelabuhan Tanjung Priok',
                'onboard' => $today->copy()->subDays(108), 'rencana_off' => $today->copy()->subDays(18), 'status_pen' => 'Overstay',
                'docs' => [
                    'Sertifikat'  => ['SRT-2003-BST',  +480, 'Valid', 'BST & Rating Deck lengkap'],
                    'MCU'         => ['MCU-2003-RSPL', +190, 'Valid', 'Fit to Sea Duty'],
                    'Buku Pelaut' => ['SB-2003-SMG',   +720, 'Valid', 'Buku Pelaut aktif'],
                ],
            ],
            [
                'kru_id' => 'BRL2004', 'nik' => '3510040509890004', 'nama_lengkap' => 'Wahyu Hidayat', 'kode' => 'OLR',
                'jk' => 'L', 'tempat_lahir' => 'Banyuwangi', 'tgl_lahir' => '1989-09-05', 'domisili' => 'Banyuwangi',
                'no_hp' => '081210002004', 'email' => 'wahyu.hidayat@kru.andalan.co.id',
                'nik_nama' => 'Siti Aminah', 'nik_hubungan' => 'Ibu', 'nik_telp' => '081290002004',
                'nama_bank' => 'BNI', 'no_rekening' => '0398762004',
                'status_kru' => 'Overstay', 'kapal_id' => 'AML-103', 'pelabuhan' => 'Pelabuhan Banyuwangi',
                'onboard' => $today->copy()->subDays(99), 'rencana_off' => $today->copy()->subDays(9), 'status_pen' => 'Overstay',
                'docs' => [
                    'Sertifikat'  => ['SRT-2004-ER',   +390, 'Valid', 'Engine Room Watchkeeping aktif'],
                    'MCU'         => ['MCU-2004-RSBW', +14,  'Mendekati Expire', 'MCU akan berakhir dalam 2 minggu'],
                    'Buku Pelaut' => ['SB-2004-BWI',   +510, 'Valid', 'Buku Pelaut aktif'],
                ],
            ],

            // --- B. ONBOARD AKTIF & MENDEKATI OFFBOARD (8 Kru) ---
            [
                'kru_id' => 'BRL2005', 'nik' => '3273051103880005', 'nama_lengkap' => 'Dimas Pratama', 'kode' => 'CO',
                'jk' => 'L', 'tempat_lahir' => 'Bandung', 'tgl_lahir' => '1988-03-11', 'domisili' => 'Bandung',
                'no_hp' => '081210002005', 'email' => 'dimas.pratama@kru.andalan.co.id',
                'nik_nama' => 'Anisa Putri', 'nik_hubungan' => 'Istri', 'nik_telp' => '081290002005',
                'nama_bank' => 'BCA', 'no_rekening' => '522098762005',
                'status_kru' => 'Onboard', 'kapal_id' => 'AML-101', 'pelabuhan' => 'Pelabuhan Tanjung Priok',
                'onboard' => $today->copy()->subDays(78), 'rencana_off' => $today->copy()->addDays(12), 'status_pen' => 'Onboard',
                'docs' => [
                    'Sertifikat'  => ['SRT-2005-ANT2', +500, 'Valid', 'ANT-II terverifikasi'],
                    'MCU'         => ['MCU-2005-RSPL', +240, 'Valid', 'Fit to Sea Duty'],
                    'Buku Pelaut' => ['SB-2005-BDG',   +650, 'Valid', 'Buku Pelaut aktif'],
                ],
            ],
            [
                'kru_id' => 'BRL2006', 'nik' => '6471062207900006', 'nama_lengkap' => 'Arif Budiman', 'kode' => '2O',
                'jk' => 'L', 'tempat_lahir' => 'Balikpapan', 'tgl_lahir' => '1990-07-22', 'domisili' => 'Balikpapan',
                'no_hp' => '081210002006', 'email' => 'arif.budiman@kru.andalan.co.id',
                'nik_nama' => 'Hasan Budiman', 'nik_hubungan' => 'Ayah', 'nik_telp' => '081290002006',
                'nama_bank' => 'Mandiri', 'no_rekening' => '1490098762006',
                'status_kru' => 'Onboard', 'kapal_id' => 'AML-102', 'pelabuhan' => 'Pelabuhan Kalimantan',
                'onboard' => $today->copy()->subDays(68), 'rencana_off' => $today->copy()->addDays(22), 'status_pen' => 'Onboard',
                'docs' => [
                    'Sertifikat'  => ['SRT-2006-ANT3', +410, 'Valid', 'ANT-III aktif'],
                    'MCU'         => ['MCU-2006-RSBP', +180, 'Valid', 'Fit to Sea Duty'],
                    'Buku Pelaut' => ['SB-2006-BPN',   +24,  'Mendekati Expire', 'Perlu perpanjangan buku pelaut segera'],
                ],
            ],
            [
                'kru_id' => 'BRL2007', 'nik' => '7371071805910007', 'nama_lengkap' => 'Rizky Saputra', 'kode' => '2E',
                'jk' => 'L', 'tempat_lahir' => 'Makassar', 'tgl_lahir' => '1991-05-18', 'domisili' => 'Makassar',
                'no_hp' => '081210002007', 'email' => 'rizky.saputra@kru.andalan.co.id',
                'nik_nama' => 'Nadia Saputra', 'nik_hubungan' => 'Istri', 'nik_telp' => '081290002007',
                'nama_bank' => 'BNI', 'no_rekening' => '0398762007',
                'status_kru' => 'Onboard', 'kapal_id' => 'AML-103', 'pelabuhan' => 'Pelabuhan Banyuwangi',
                'onboard' => $today->copy()->subDays(60), 'rencana_off' => $today->copy()->addDays(30), 'status_pen' => 'Onboard',
                'docs' => [
                    'Sertifikat'  => ['SRT-2007-ATT2', +550, 'Valid', 'ATT-II terverifikasi'],
                    'MCU'         => ['MCU-2007-RSMK', +270, 'Valid', 'Fit to Sea Duty'],
                    'Buku Pelaut' => ['SB-2007-MKS',   +680, 'Valid', 'Buku Pelaut aktif'],
                ],
            ],
            [
                'kru_id' => 'BRL2008', 'nik' => '3175080911920008', 'nama_lengkap' => 'Fajar Nugroho', 'kode' => '3E',
                'jk' => 'L', 'tempat_lahir' => 'Bekasi', 'tgl_lahir' => '1992-11-09', 'domisili' => 'Bekasi',
                'no_hp' => '081210002008', 'email' => 'fajar.nugroho@kru.andalan.co.id',
                'nik_nama' => 'Ratna Sari', 'nik_hubungan' => 'Ibu', 'nik_telp' => '081290002008',
                'nama_bank' => 'BRI', 'no_rekening' => '008901002008',
                'status_kru' => 'Onboard', 'kapal_id' => 'AML-101', 'pelabuhan' => 'Pelabuhan Tanjung Priok',
                'onboard' => $today->copy()->subDays(30), 'rencana_off' => $today->copy()->addDays(60), 'status_pen' => 'Onboard',
                'docs' => [
                    'Sertifikat'  => ['SRT-2008-ATT3', +460, 'Valid', 'ATT-III aktif'],
                    'MCU'         => ['MCU-2008-RSPL', +26,  'Mendekati Expire', 'Jadwalkan MCU ulang dalam 30 hari'],
                    'Buku Pelaut' => ['SB-2008-JKT',   +590, 'Valid', 'Buku Pelaut aktif'],
                ],
            ],
            [
                'kru_id' => 'BRL2009', 'nik' => '6371091402930009', 'nama_lengkap' => 'Agus Setiawan', 'kode' => 'AB',
                'jk' => 'L', 'tempat_lahir' => 'Banjarmasin', 'tgl_lahir' => '1993-02-14', 'domisili' => 'Banjarmasin',
                'no_hp' => '081210002009', 'email' => 'agus.setiawan@kru.andalan.co.id',
                'nik_nama' => 'Yulianti', 'nik_hubungan' => 'Istri', 'nik_telp' => '081290002009',
                'nama_bank' => 'Mandiri', 'no_rekening' => '1490098762009',
                'status_kru' => 'Onboard', 'kapal_id' => 'AML-102', 'pelabuhan' => 'Pelabuhan Kalimantan',
                'onboard' => $today->copy()->subDays(45), 'rencana_off' => $today->copy()->addDays(45), 'status_pen' => 'Onboard',
                'docs' => [
                    'Sertifikat'  => ['SRT-2009-AB',   +520, 'Valid', 'Able Seafarer Deck aktif'],
                    'MCU'         => ['MCU-2009-RSBM', +260, 'Valid', 'Fit to Sea Duty'],
                    'Buku Pelaut' => ['SB-2009-BJM',   +610, 'Valid', 'Buku Pelaut aktif'],
                ],
            ],
            [
                'kru_id' => 'BRL2010', 'nik' => '3573102710870010', 'nama_lengkap' => 'Slamet Riyadi', 'kode' => 'CHF',
                'jk' => 'L', 'tempat_lahir' => 'Malang', 'tgl_lahir' => '1987-10-27', 'domisili' => 'Malang',
                'no_hp' => '081210002010', 'email' => 'slamet.riyadi@kru.andalan.co.id',
                'nik_nama' => 'Endang Susilowati', 'nik_hubungan' => 'Istri', 'nik_telp' => '081290002010',
                'nama_bank' => 'BCA', 'no_rekening' => '522098762010',
                'status_kru' => 'Onboard', 'kapal_id' => 'AML-103', 'pelabuhan' => 'Pelabuhan Banyuwangi',
                'onboard' => $today->copy()->subDays(70), 'rencana_off' => $today->copy()->addDays(20), 'status_pen' => 'Onboard',
                'docs' => [
                    'Sertifikat'  => ['SRT-2010-COOK', -5,   'Kedaluwarsa', 'Sertifikat Ship Cook telah kedaluwarsa'],
                    'MCU'         => ['MCU-2010-RSML', +200, 'Valid', 'Fit to Sea Duty'],
                    'Buku Pelaut' => ['SB-2010-SBY',   +490, 'Valid', 'Buku Pelaut aktif'],
                ],
            ],
            [
                'kru_id' => 'BRL2011', 'nik' => '3172110301960011', 'nama_lengkap' => 'Taufik Ramadhan', 'kode' => 'MSM',
                'jk' => 'L', 'tempat_lahir' => 'Tangerang', 'tgl_lahir' => '1996-01-03', 'domisili' => 'Tangerang',
                'no_hp' => '081210002011', 'email' => 'taufik.ramadhan@kru.andalan.co.id',
                'nik_nama' => 'Nurhasanah', 'nik_hubungan' => 'Ibu', 'nik_telp' => '081290002011',
                'nama_bank' => 'BRI', 'no_rekening' => '008901002011',
                'status_kru' => 'Onboard', 'kapal_id' => 'AML-104', 'pelabuhan' => 'Pelabuhan Tanjung Priok',
                'onboard' => $today->copy()->subDays(55), 'rencana_off' => $today->copy()->addDays(35), 'status_pen' => 'Onboard',
                'docs' => [
                    'Sertifikat'  => ['SRT-2011-BST',  +600, 'Valid', 'BST & Food Handling valid'],
                    'MCU'         => ['MCU-2011-RSPL', +290, 'Valid', 'Fit to Sea Duty'],
                    'Buku Pelaut' => ['SB-2011-JKT',   +700, 'Valid', 'Buku Pelaut aktif'],
                ],
            ],
            [
                'kru_id' => 'BRL2012', 'nik' => '3276121908010012', 'nama_lengkap' => 'Nadia Putri', 'kode' => 'CDT',
                'jk' => 'P', 'tempat_lahir' => 'Depok', 'tgl_lahir' => '2001-08-19', 'domisili' => 'Depok',
                'no_hp' => '081210002012', 'email' => 'nadia.putri@kru.andalan.co.id',
                'nik_nama' => 'Budi Santoso', 'nik_hubungan' => 'Ayah', 'nik_telp' => '081290002012',
                'nama_bank' => 'Mandiri', 'no_rekening' => '1200098762012',
                'status_kru' => 'Onboard', 'kapal_id' => 'AML-101', 'pelabuhan' => 'Pelabuhan Tanjung Priok',
                'onboard' => $today->copy()->subDays(25), 'rencana_off' => $today->copy()->addDays(65), 'status_pen' => 'Onboard',
                'docs' => [
                    'Sertifikat'  => ['SRT-2012-BST',  +700, 'Valid', 'BST Taruna Deck STIP Jakarta'],
                    'MCU'         => ['MCU-2012-RSPL', +310, 'Valid', 'Fit to Sea Duty'],
                    'Buku Pelaut' => ['SB-2012-JKT',   +800, 'Valid', 'Buku Pelaut aktif'],
                ],
            ],

            // --- C. OFFBOARD / CUTI / WISHLIST REJOIN (6 Kru) ---
            [
                'kru_id' => 'BRL2013', 'nik' => '3171130709790013', 'nama_lengkap' => 'Capt. Rudi Hartono', 'kode' => 'MAS',
                'jk' => 'L', 'tempat_lahir' => 'Cirebon', 'tgl_lahir' => '1979-09-07', 'domisili' => 'Cirebon',
                'no_hp' => '081210002013', 'email' => 'rudi.hartono@kru.andalan.co.id',
                'nik_nama' => 'Lina Hartono', 'nik_hubungan' => 'Istri', 'nik_telp' => '081290002013',
                'nama_bank' => 'BCA', 'no_rekening' => '522098762013',
                'status_kru' => 'Offboard', 'kapal_id' => 'AML-104', 'pelabuhan' => 'Pelabuhan Tanjung Priok',
                'onboard' => $today->copy()->subDays(150), 'rencana_off' => $today->copy()->subDays(60), 'tgl_off' => $today->copy()->subDays(60), 'status_pen' => 'Selesai',
                'docs' => [
                    'Sertifikat'  => ['SRT-2013-ANT1', +620, 'Valid', 'ANT-I (Master Mariner) siap onboard'],
                    'MCU'         => ['MCU-2013-RSPL', +280, 'Valid', 'Fit to Sea Duty'],
                    'Buku Pelaut' => ['SB-2013-CRB',   +750, 'Valid', 'Buku Pelaut aktif'],
                ],
            ],
            [
                'kru_id' => 'BRL2014', 'nik' => '3578142504830014', 'nama_lengkap' => 'Eko Prasetyo', 'kode' => 'CE',
                'jk' => 'L', 'tempat_lahir' => 'Sidoarjo', 'tgl_lahir' => '1983-04-25', 'domisili' => 'Sidoarjo',
                'no_hp' => '081210002014', 'email' => 'eko.prasetyo@kru.andalan.co.id',
                'nik_nama' => 'Wati Prasetyo', 'nik_hubungan' => 'Istri', 'nik_telp' => '081290002014',
                'nama_bank' => 'Mandiri', 'no_rekening' => '1490098762014',
                'status_kru' => 'Offboard', 'kapal_id' => 'AML-102', 'pelabuhan' => 'Pelabuhan Kalimantan',
                'onboard' => $today->copy()->subDays(130), 'rencana_off' => $today->copy()->subDays(40), 'tgl_off' => $today->copy()->subDays(40), 'status_pen' => 'Selesai',
                'docs' => [
                    'Sertifikat'  => ['SRT-2014-ATT1', +450, 'Valid', 'ATT-I aktif'],
                    'MCU'         => ['MCU-2014-RSSB', -30,  'Kedaluwarsa', 'MCU kedaluwarsa sejak bulan lalu'],
                    'Buku Pelaut' => ['SB-2014-SBY',   +500, 'Valid', 'Buku Pelaut aktif'],
                ],
            ],
            [
                'kru_id' => 'BRL2015', 'nik' => '3374151212940015', 'nama_lengkap' => 'Yoga Mahendra', 'kode' => 'AB',
                'jk' => 'L', 'tempat_lahir' => 'Tegal', 'tgl_lahir' => '1994-12-12', 'domisili' => 'Tegal',
                'no_hp' => '081210002015', 'email' => 'yoga.mahendra@kru.andalan.co.id',
                'nik_nama' => 'Tini Mahendra', 'nik_hubungan' => 'Ibu', 'nik_telp' => '081290002015',
                'nama_bank' => 'BRI', 'no_rekening' => '008901002015',
                'status_kru' => 'Offboard', 'kapal_id' => null, 'pelabuhan' => null,
                'onboard' => null, 'rencana_off' => null, 'status_pen' => null,
                'docs' => [
                    'Sertifikat'  => ['SRT-2015-AB',   +380, 'Valid', 'Sertifikat AB aktif'],
                    'MCU'         => ['MCU-2015-RSTG', +20,  'Mendekati Expire', 'MCU mendekati masa berakhir'],
                    'Buku Pelaut' => ['SB-2015-TGL',   -10,  'Kedaluwarsa', 'Buku Pelaut kedaluwarsa, wajib perpanjangan'],
                ],
            ],
            [
                'kru_id' => 'BRL2016', 'nik' => '1271160806900016', 'nama_lengkap' => 'Reza Pahlevi', 'kode' => 'OLR',
                'jk' => 'L', 'tempat_lahir' => 'Medan', 'tgl_lahir' => '1990-06-08', 'domisili' => 'Medan',
                'no_hp' => '081210002016', 'email' => 'reza.pahlevi@kru.andalan.co.id',
                'nik_nama' => 'Sari Pahlevi', 'nik_hubungan' => 'Istri', 'nik_telp' => '081290002016',
                'nama_bank' => 'BNI', 'no_rekening' => '0398762016',
                'status_kru' => 'Cuti', 'kapal_id' => 'AML-103', 'pelabuhan' => 'Pelabuhan Banyuwangi',
                'onboard' => $today->copy()->subDays(110), 'rencana_off' => $today->copy()->subDays(20), 'tgl_off' => $today->copy()->subDays(20), 'status_pen' => 'Selesai',
                'docs' => [
                    'Sertifikat'  => ['SRT-2016-ER',   +430, 'Valid', 'Sertifikat Oiler valid'],
                    'MCU'         => ['MCU-2016-RSMD', +18,  'Mendekati Expire', 'MCU segera berakhir saat masa cuti'],
                    'Buku Pelaut' => ['SB-2016-MDN',   +540, 'Valid', 'Buku Pelaut aktif'],
                ],
            ],
            [
                'kru_id' => 'BRL2017', 'nik' => '3471172903020017', 'nama_lengkap' => 'Bagas Prakoso', 'kode' => 'CDTE',
                'jk' => 'L', 'tempat_lahir' => 'Yogyakarta', 'tgl_lahir' => '2002-03-29', 'domisili' => 'Yogyakarta',
                'no_hp' => '081210002017', 'email' => 'bagas.prakoso@kru.andalan.co.id',
                'nik_nama' => 'Heri Prakoso', 'nik_hubungan' => 'Ayah', 'nik_telp' => '081290002017',
                'nama_bank' => 'BCA', 'no_rekening' => '522098762017',
                'status_kru' => 'Offboard', 'kapal_id' => null, 'pelabuhan' => null,
                'onboard' => null, 'rencana_off' => null, 'status_pen' => null,
                'docs' => [
                    // Belum lengkap: tidak punya dokumen MCU
                    'Sertifikat'  => ['SRT-2017-BST', +640, 'Valid', 'BST Taruna Mesin PIP Semarang'],
                    'Buku Pelaut' => ['SB-2017-YGY',  +710, 'Valid', 'Buku Pelaut aktif'],
                ],
            ],
            [
                'kru_id' => 'BRL2018', 'nik' => '3174181607860018', 'nama_lengkap' => 'Surya Permana', 'kode' => 'CO',
                'jk' => 'L', 'tempat_lahir' => 'Jakarta', 'tgl_lahir' => '1986-07-16', 'domisili' => 'Jakarta Selatan',
                'no_hp' => '081210002018', 'email' => 'surya.permana@kru.andalan.co.id',
                'nik_nama' => 'Maya Permana', 'nik_hubungan' => 'Istri', 'nik_telp' => '081290002018',
                'nama_bank' => 'Mandiri', 'no_rekening' => '1200098762018',
                'status_kru' => 'Wishlist Rejoin', 'kapal_id' => 'AML-105', 'pelabuhan' => 'Pelabuhan Kalimantan',
                'onboard' => $today->copy()->subDays(180), 'rencana_off' => $today->copy()->subDays(90), 'tgl_off' => $today->copy()->subDays(90), 'status_pen' => 'Selesai',
                'docs' => [
                    // Belum mengunggah dokumen sama sekali -> memunculkan status "Belum Lengkap"
                ],
            ],
            [
                'kru_id' => 'BRL2019', 'nik' => '3172190505920019', 'nama_lengkap' => 'Andi Saputra', 'kode' => '2O',
                'jk' => 'L', 'tempat_lahir' => 'Jakarta', 'tgl_lahir' => '1992-05-05', 'domisili' => 'Jakarta Utara',
                'no_hp' => '081210002019', 'email' => 'kru@kru.andalan.co.id',
                'nik_nama' => 'Siti Saputra', 'nik_hubungan' => 'Istri', 'nik_telp' => '081290002019',
                'nama_bank' => 'BCA', 'no_rekening' => '522098762019',
                'status_kru' => 'Onboard', 'kapal_id' => 'AML-101', 'pelabuhan' => 'Pelabuhan Tanjung Priok',
                'onboard' => $today->copy()->subDays(45), 'rencana_off' => $today->copy()->addDays(45), 'status_pen' => 'Onboard',
                'docs' => [
                    'Sertifikat'  => ['SRT-2019-ANT3', +520, 'Valid', 'ANT-III terverifikasi'],
                    'MCU'         => ['MCU-2019-RSPL', +25,  'Mendekati Expire', 'MCU mendekati masa berakhir dalam 30 hari'],
                    'Buku Pelaut' => ['SB-2019-JKT',   +680, 'Valid', 'Buku Pelaut aktif'],
                ],
            ],
        ];

        foreach ($crewsData as $c) {
            $posisiId = $posisiByKode[$c['kode']] ?? 1;

            Kru::updateOrCreate(
                ['kru_id' => $c['kru_id']],
                [
                    'user_id' => $kruUserIds[$c['kru_id']] ?? null,
                    'nik' => $c['nik'],
                    'nama_lengkap' => $c['nama_lengkap'],
                    'posisi_id' => $posisiId,
                    'jenis_kelamin' => $c['jk'],
                    'tempat_lahir' => $c['tempat_lahir'],
                    'tanggal_lahir' => $c['tgl_lahir'],
                    'alamat' => $c['domisili'],
                    'domisili' => $c['domisili'],
                    'no_hp' => $c['no_hp'],
                    'email' => $c['email'],
                    'nik_nama' => $c['nik_nama'],
                    'nik_hubungan' => $c['nik_hubungan'],
                    'nik_telp' => $c['nik_telp'],
                    'nama_bank' => $c['nama_bank'],
                    'no_rekening' => $c['no_rekening'],
                    'status_kru' => $c['status_kru'],
                    'tgl_kontrak_mulai' => $c['onboard']?->toDateString(),
                    'tgl_kontrak_selesai' => $c['rencana_off']?->toDateString(),
                    'kapal_terakhir_id' => $c['kapal_id'],
                    'catatan' => 'Data dummy operasional PT Andalan.',
                ]
            );

            // Dokumen Kru (berbagai kondisi: Valid, Mendekati Expire, Kedaluwarsa, Belum Lengkap)
            foreach ($c['docs'] as $jenis => [$nomor, $offsetDays, $statusValidasi, $catatan]) {
                DokumenKru::updateOrCreate(
                    ['kru_id' => $c['kru_id'], 'jenis_dokumen' => $jenis],
                    [
                        'nomor_dokumen' => $nomor,
                        'tanggal_terbit' => $today->copy()->subYear()->toDateString(),
                        'tanggal_kadaluwarsa' => $today->copy()->addDays($offsetDays)->toDateString(),
                        'file_path' => 'dokumen/' . strtolower(str_replace(' ', '_', $jenis)) . '_' . $c['kru_id'] . '.pdf',
                        'status_validasi' => $statusValidasi,
                        'catatan' => $catatan,
                    ]
                );
            }

            // Penempatan (Overstay, Onboard, Selesai)
            if ($c['kapal_id'] && $c['onboard'] && $c['status_pen']) {
                $upsertPenempatan($c['kru_id'], $c['kapal_id'], $c['onboard']->toDateString(), [
                    'posisi_id' => $posisiId,
                    'rencana_offboard' => $c['rencana_off']->toDateString(),
                    'tanggal_offboard' => isset($c['tgl_off']) ? $c['tgl_off']->toDateString() : null,
                    'durasi_kontrak_bulan' => 3,
                    'status_penempatan' => $c['status_pen'],
                    'pelabuhan_sandar' => $c['pelabuhan'],
                    'catatan' => $c['status_pen'] === 'Overstay'
                        ? 'Melewati rencana offboard — menunggu rotasi pengganti.'
                        : 'Penugasan operasional armada PT Andalan.',
                ]);
            }
        }

        // Riwayat penugasan sebelumnya (Selesai) untuk akun tester Kru Kapal (Andi Saputra / BRL2019)
        $upsertPenempatan('BRL2019', 'AML-104', $today->copy()->subDays(170)->toDateString(), [
            'posisi_id' => $posisiByKode['2O'],
            'rencana_offboard' => $today->copy()->subDays(80)->toDateString(),
            'tanggal_offboard' => $today->copy()->subDays(80)->toDateString(),
            'durasi_kontrak_bulan' => 3,
            'status_penempatan' => 'Selesai',
            'pelabuhan_sandar' => 'Pelabuhan Tanjung Priok',
            'catatan' => 'Riwayat kontrak sebelumnya selesai tepat waktu.',
        ]);

        // Tambahan 1 penempatan berstatus Dibatalkan agar donut Status Penempatan terisi lengkap
        $upsertPenempatan('BRL2015', 'AML-105', $today->copy()->subDays(45)->toDateString(), [
            'posisi_id' => $posisiByKode['AB'],
            'rencana_offboard' => $today->copy()->addDays(45)->toDateString(),
            'tanggal_offboard' => null,
            'durasi_kontrak_bulan' => 3,
            'status_penempatan' => 'Dibatalkan',
            'pelabuhan_sandar' => 'Pelabuhan Kalimantan',
            'catatan' => 'Dibatalkan karena Buku Pelaut kru kedaluwarsa saat verifikasi akhir.',
        ]);

        // ============================================================
        // 4. CONTOH PLOTTING ROSTER (Menunggu Review, Perlu Revisi, Disetujui Manager)
        // ============================================================
        // a) Menunggu Review Manager — Pergantian Capt. Bambang (Overstay) -> Capt. Rudi Hartono
        CrewChange::updateOrCreate(
            ['cc_id' => 'DRF-2026-101'],
            [
                'kapal_id' => 'AML-101',
                'pelabuhan' => 'Pelabuhan Tanjung Priok',
                'tanggal_rencana' => $today->copy()->addDays(5)->toDateString(),
                'jenis_cc' => 'Pergantian Kru',
                'dibuat_oleh' => $staffUser->id,
                'catatan_staff' => 'Pengajuan penggantian Nahkoda yang sudah overstay 45 hari di MV Andalan Samudra.',
                'status_crew_change' => 'Menunggu Review',
            ]
        );
        CrewChangeDetail::where('cc_id', 'DRF-2026-101')->delete();
        CrewChangeDetail::create([
            'cc_id' => 'DRF-2026-101',
            'posisi_id' => $posisiByKode['MAS'],
            'tipe_perubahan' => 'Pergantian',
            'kru_naik_id' => 'BRL2013',
            'kru_turun_id' => 'BRL2001',
            'alasan' => 'Selesai Kontrak',
            'dokumen_check' => 'Sertifikat, MCU, Buku Pelaut Valid',
        ]);

        // b) Perlu Revisi — Manager minta ganti karena MCU Eko Prasetyo kedaluwarsa
        CrewChange::updateOrCreate(
            ['cc_id' => 'DRF-2026-102'],
            [
                'kapal_id' => 'AML-102',
                'pelabuhan' => 'Pelabuhan Kalimantan',
                'tanggal_rencana' => $today->copy()->addDays(8)->toDateString(),
                'jenis_cc' => 'Pergantian Kru',
                'dibuat_oleh' => $staffUser->id,
                'catatan_staff' => 'Rencana penggantian Chief Engineer MT Andalan Perkasa.',
                'direview_oleh' => $managerUser->id,
                'tgl_review' => now()->subHours(4),
                'catatan_manager' => 'MCU kandidat pengganti (Eko Prasetyo) sudah kedaluwarsa. Mohon perbarui MCU atau ajukan kandidat lain.',
                'status_crew_change' => 'Perlu Revisi',
            ]
        );
        CrewChangeDetail::where('cc_id', 'DRF-2026-102')->delete();
        CrewChangeDetail::create([
            'cc_id' => 'DRF-2026-102',
            'posisi_id' => $posisiByKode['CE'],
            'tipe_perubahan' => 'Pergantian',
            'kru_naik_id' => 'BRL2014',
            'kru_turun_id' => 'BRL2002',
            'alasan' => 'Selesai Kontrak',
            'dokumen_check' => 'MCU Kedaluwarsa',
        ]);

        // c) Disetujui Manager — Siap dibuatkan SPM oleh Crewing Executive
        CrewChange::updateOrCreate(
            ['cc_id' => 'DRF-2026-103'],
            [
                'kapal_id' => 'AML-104',
                'pelabuhan' => 'Pelabuhan Tanjung Priok',
                'tanggal_rencana' => $today->copy()->addDays(4)->toDateString(),
                'jenis_cc' => 'Formasi Penuh (Onboard)',
                'dibuat_oleh' => $staffUser->id,
                'catatan_staff' => 'Formasi awal keberangkatan SV Andalan Logistik.',
                'direview_oleh' => $managerUser->id,
                'tgl_review' => now()->subHours(2),
                'catatan_manager' => 'Disetujui Crewing Manager. Silakan Crewing Executive terbitkan SPM.',
                'status_crew_change' => 'Disetujui Manager',
            ]
        );
        CrewChangeDetail::where('cc_id', 'DRF-2026-103')->delete();
        CrewChangeDetail::create([
            'cc_id' => 'DRF-2026-103',
            'posisi_id' => $posisiByKode['MAS'],
            'tipe_perubahan' => 'Onboard Baru',
            'kru_naik_id' => 'BRL2013',
            'dokumen_check' => 'Lengkap & Valid',
        ]);
        CrewChangeDetail::create([
            'cc_id' => 'DRF-2026-103',
            'posisi_id' => $posisiByKode['CDTE'],
            'tipe_perubahan' => 'Onboard Baru',
            'kru_naik_id' => 'BRL2017',
            'dokumen_check' => 'Menunggu hasil MCU terbaru',
        ]);

        // ============================================================
        // 5. CONTOH 1 SPM MULTI-KRU (1 PDF Berisi 2 Kru) + WA CALLING PER KRU
        // ============================================================
        $demoSpmNo = '090/SPM-AML/CREW/XII/2026';
        $spmEntries = [
            ['kru_id' => 'BRL2008', 'posisi_id' => $posisiByKode['3E'],  'status_mut' => 'Selesai',    'status_call' => 'Dikonfirmasi'],
            ['kru_id' => 'BRL2012', 'posisi_id' => $posisiByKode['CDT'], 'status_mut' => 'On Signing', 'status_call' => 'Belum Dihubungi'],
        ];

        foreach ($spmEntries as $entry) {
            $mutasi = RiwayatMutasi::updateOrCreate(
                ['no_spm' => $demoSpmNo, 'kru_id' => $entry['kru_id']],
                [
                    'cc_id' => null,
                    'kapal_id' => 'AML-101',
                    'pelabuhan' => 'Pelabuhan Tanjung Priok',
                    'posisi_id' => $entry['posisi_id'],
                    'tanggal_input' => now()->subDays(3),
                    'tanggal_surat' => $today->copy()->subDays(3)->toDateString(),
                    'tanggal_mutasi' => $today->copy()->addDays(2)->toDateString(),
                    'diterbitkan_oleh' => $execUser->id,
                    'penandatangan' => $execUser->name,
                    'posisi_penandatangan' => 'Crewing Executive',
                    'jenis_mutasi' => 'Penugasan Baru (Onboard)',
                    'status_onoff_mutasi' => $entry['status_mut'],
                    'catatan' => 'Penugasan kru gelombang Desember MV Andalan Samudra.',
                ]
            );

            $kruRec = Kru::find($entry['kru_id']);
            CallingKru::updateOrCreate(
                ['mutasi_id' => $mutasi->mutasi_id, 'kru_id' => $entry['kru_id']],
                [
                    'status_calling' => $entry['status_call'],
                    'urgensi' => 'h2',
                    'tgl_terakhir_dihubungi' => $entry['status_call'] === 'Dikonfirmasi' ? now()->subDay() : null,
                    'pesan_template' => 'konfirmasi',
                    'no_wa' => '62' . ltrim((string) ($kruRec?->no_hp ?? '81210002000'), '0'),
                    'dipanggil_oleh' => $execUser->id,
                    'catatan' => "Terbit dari SPM {$demoSpmNo} (MV Andalan Samudra).",
                ]
            );
        }

        // ============================================================
        // 6. NOTIFIKASI CONTOH UNTUK HEAD OF SUPPORT & STAFF CREWING
        // ============================================================
        if (! Notifikasi::where('judul', 'Peringatan MCU Kedaluwarsa (Demo)')->exists()) {
            Notifikasi::sendToRole(
                'head-support',
                'Peringatan MCU Kedaluwarsa (Demo)',
                'Dokumen MCU milik Capt. Bambang Wijaya (MV Andalan Samudra) telah kedaluwarsa dan kru berstatus Overstay.',
                'dokumen',
                '/head-support/monitoring-mcu'
            );
            Notifikasi::sendToRole(
                'staff-crewing',
                'Plotting Perlu Revisi (DRF-2026-102)',
                'Crewing Manager meminta revisi untuk plotting DRF-2026-102 (MT Andalan Perkasa): MCU kandidat pengganti kedaluwarsa.',
                'plotting',
                '/staff-crewing/roster'
            );
        }

        if (! Notifikasi::where('user_id', $testerUsers['kru-kapal']->id)->exists()) {
            Notifikasi::sendToUser(
                $testerUsers['kru-kapal']->id,
                'Jadwal Onboard Aktif (MV Andalan Samudra)',
                'Anda sedang bertugas Onboard di kapal MV Andalan Samudra sebagai Second Officer. Periksa jadwal penugasan dan masa berlaku MCU Anda.',
                'onboard',
                '/kru-kapal/jadwal-penugasan'
            );
        }

        // ============================================================
        // 7. DATA DUMMY HISTORIS & BERAGAM SITUASI (JULI – DESEMBER 2026)
        //    18 kru tambahan (BRL2020–BRL2037) mencakup seluruh 13 posisi resmi,
        //    berbagai status (Overstay, Onboard, Offboard, Cuti, Wishlist Rejoin, Non-Aktif),
        //    kondisi dokumen variatif, plotting, SPM multi-kru, dan calling kru Juli–Desember 2026.
        // ============================================================
        $extraCrews = [
            // Overstay lama (rencana offboard Juli, Agustus, September 2026)
            [
                'kru_id' => 'BRL2020', 'nik' => '3172201001800020', 'nama_lengkap' => 'Capt. Gunawan Wibowo', 'kode' => 'MAS',
                'jk' => 'L', 'tempat_lahir' => 'Palembang', 'tgl_lahir' => '1980-01-10', 'domisili' => 'Palembang',
                'no_hp' => '081210002020', 'email' => 'gunawan.wibowo@kru.andalan.co.id',
                'nik_nama' => 'Kartini Wibowo', 'nik_hubungan' => 'Istri', 'nik_telp' => '081290002020',
                'nama_bank' => 'Mandiri', 'no_rekening' => '1130098762020',
                'status_kru' => 'Overstay', 'kapal_id' => 'AML-106', 'pelabuhan' => 'Pelabuhan Banyuwangi',
                'onboard' => '2026-04-25', 'rencana_off' => '2026-07-25', 'status_pen' => 'Overstay',
                'docs' => [
                    'Sertifikat'  => ['SRT-2020-ANT1', '2026-07-20', 'ANT-I habis masa berlaku sejak Juli 2026'],
                    'MCU'         => ['MCU-2020-RSPL', '2026-08-10', 'MCU kedaluwarsa sejak Agustus 2026'],
                    'Buku Pelaut' => ['SB-2020-PLG',   '2028-04-15', 'Buku Pelaut aktif'],
                ],
            ],
            [
                'kru_id' => 'BRL2021', 'nik' => '3578211405840021', 'nama_lengkap' => 'Irwan Maulana', 'kode' => 'CO',
                'jk' => 'L', 'tempat_lahir' => 'Surabaya', 'tgl_lahir' => '1984-05-14', 'domisili' => 'Gresik',
                'no_hp' => '081210002021', 'email' => 'irwan.maulana@kru.andalan.co.id',
                'nik_nama' => 'Fitria Maulana', 'nik_hubungan' => 'Istri', 'nik_telp' => '081290002021',
                'nama_bank' => 'BCA', 'no_rekening' => '522098762021',
                'status_kru' => 'Overstay', 'kapal_id' => 'AML-102', 'pelabuhan' => 'Pelabuhan Kalimantan',
                'onboard' => '2026-05-20', 'rencana_off' => '2026-08-20', 'status_pen' => 'Overstay',
                'docs' => [
                    'Sertifikat'  => ['SRT-2021-ANT2', '2027-11-30', 'ANT-II valid'],
                    'MCU'         => ['MCU-2021-RSSB', '2026-08-18', 'MCU kedaluwarsa Agustus 2026'],
                    'Buku Pelaut' => ['SB-2021-SBY',   '2028-01-10', 'Buku Pelaut aktif'],
                ],
            ],
            [
                'kru_id' => 'BRL2022', 'nik' => '6472220309820022', 'nama_lengkap' => 'Bambang Sutrisno', 'kode' => '2E',
                'jk' => 'L', 'tempat_lahir' => 'Samarinda', 'tgl_lahir' => '1982-09-03', 'domisili' => 'Samarinda',
                'no_hp' => '081210002022', 'email' => 'bambang.sutrisno@kru.andalan.co.id',
                'nik_nama' => 'Ningsih Sutrisno', 'nik_hubungan' => 'Istri', 'nik_telp' => '081290002022',
                'nama_bank' => 'BRI', 'no_rekening' => '008901002022',
                'status_kru' => 'Overstay', 'kapal_id' => 'AML-103', 'pelabuhan' => 'Pelabuhan Banyuwangi',
                'onboard' => '2026-06-18', 'rencana_off' => '2026-09-18', 'status_pen' => 'Overstay',
                'docs' => [
                    'Sertifikat'  => ['SRT-2022-ATT2', '2026-09-12', 'ATT-II habis September 2026'],
                    'MCU'         => ['MCU-2022-RSSM', '2027-07-01', 'Fit to Sea Duty'],
                    'Buku Pelaut' => ['SB-2022-SMD',   '2028-06-20', 'Buku Pelaut aktif'],
                ],
            ],
            // Onboard mulai Juli – Desember 2026 (beragam posisi & kondisi dokumen)
            [
                'kru_id' => 'BRL2023', 'nik' => '3374231904880023', 'nama_lengkap' => 'Teguh Santoso', 'kode' => 'CE',
                'jk' => 'L', 'tempat_lahir' => 'Semarang', 'tgl_lahir' => '1988-04-19', 'domisili' => 'Semarang',
                'no_hp' => '081210002023', 'email' => 'teguh.santoso@kru.andalan.co.id',
                'nik_nama' => 'Yuni Santoso', 'nik_hubungan' => 'Istri', 'nik_telp' => '081290002023',
                'nama_bank' => 'BNI', 'no_rekening' => '0398762023',
                'status_kru' => 'Onboard', 'kapal_id' => 'AML-106', 'pelabuhan' => 'Pelabuhan Banyuwangi',
                'onboard' => '2026-10-10', 'rencana_off' => '2027-01-10', 'status_pen' => 'Onboard',
                'docs' => [
                    'Sertifikat'  => ['SRT-2023-ATT1', '2028-05-15', 'ATT-I valid'],
                    'MCU'         => ['MCU-2023-RSSM', '2026-12-28', 'MCU segera berakhir akhir Desember 2026'],
                    'Buku Pelaut' => ['SB-2023-SMG',   '2029-02-01', 'Buku Pelaut aktif'],
                ],
            ],
            [
                'kru_id' => 'BRL2024', 'nik' => '3273242207930024', 'nama_lengkap' => 'Rendi Oktavian', 'kode' => '3E',
                'jk' => 'L', 'tempat_lahir' => 'Bandung', 'tgl_lahir' => '1993-07-22', 'domisili' => 'Cimahi',
                'no_hp' => '081210002024', 'email' => 'rendi.oktavian@kru.andalan.co.id',
                'nik_nama' => 'Dina Oktavian', 'nik_hubungan' => 'Istri', 'nik_telp' => '081290002024',
                'nama_bank' => 'Mandiri', 'no_rekening' => '1310098762024',
                'status_kru' => 'Onboard', 'kapal_id' => 'AML-106', 'pelabuhan' => 'Pelabuhan Banyuwangi',
                'onboard' => '2026-10-10', 'rencana_off' => '2027-01-10', 'status_pen' => 'Onboard',
                'docs' => [
                    'Sertifikat'  => ['SRT-2024-ATT3', '2028-08-10', 'ATT-III valid'],
                    'MCU'         => ['MCU-2024-RSBD', '2027-09-12', 'Fit to Sea Duty'],
                    'Buku Pelaut' => ['SB-2024-BDG',   '2028-11-30', 'Buku Pelaut aktif'],
                ],
            ],
            [
                'kru_id' => 'BRL2025', 'nik' => '7371250808890025', 'nama_lengkap' => 'Muhammad Yusuf', 'kode' => 'BSN',
                'jk' => 'L', 'tempat_lahir' => 'Makassar', 'tgl_lahir' => '1989-08-08', 'domisili' => 'Makassar',
                'no_hp' => '081210002025', 'email' => 'muhammad.yusuf@kru.andalan.co.id',
                'nik_nama' => 'Rahmawati', 'nik_hubungan' => 'Istri', 'nik_telp' => '081290002025',
                'nama_bank' => 'BRI', 'no_rekening' => '008901002025',
                'status_kru' => 'Onboard', 'kapal_id' => 'AML-102', 'pelabuhan' => 'Pelabuhan Kalimantan',
                'onboard' => '2026-11-05', 'rencana_off' => '2027-02-05', 'status_pen' => 'Onboard',
                'docs' => [
                    'Sertifikat'  => ['SRT-2025-BST',  '2026-10-14', 'BST kedaluwarsa Oktober 2026'],
                    'MCU'         => ['MCU-2025-RSMK', '2027-08-20', 'Fit to Sea Duty'],
                    'Buku Pelaut' => ['SB-2025-MKS',   '2028-10-05', 'Buku Pelaut aktif'],
                ],
            ],
            [
                'kru_id' => 'BRL2026', 'nik' => '3515261711950026', 'nama_lengkap' => 'Doni Setiadi', 'kode' => 'AB',
                'jk' => 'L', 'tempat_lahir' => 'Sidoarjo', 'tgl_lahir' => '1995-11-17', 'domisili' => 'Sidoarjo',
                'no_hp' => '081210002026', 'email' => 'doni.setiadi@kru.andalan.co.id',
                'nik_nama' => 'Sulastri', 'nik_hubungan' => 'Ibu', 'nik_telp' => '081290002026',
                'nama_bank' => 'BCA', 'no_rekening' => '522098762026',
                'status_kru' => 'Onboard', 'kapal_id' => 'AML-106', 'pelabuhan' => 'Pelabuhan Banyuwangi',
                'onboard' => '2026-11-12', 'rencana_off' => '2027-02-12', 'status_pen' => 'Onboard',
                'docs' => [
                    'Sertifikat'  => ['SRT-2026-AB',   '2028-03-22', 'Able Seafarer Deck aktif'],
                    'MCU'         => ['MCU-2026-RSSB', '2027-06-15', 'Fit to Sea Duty'],
                    'Buku Pelaut' => ['SB-2026-SBY',   '2026-12-24', 'Buku Pelaut mendekati berakhir Desember 2026'],
                ],
            ],
            [
                'kru_id' => 'BRL2027', 'nik' => '3173270203940027', 'nama_lengkap' => 'Ilham Saputro', 'kode' => 'OLR',
                'jk' => 'L', 'tempat_lahir' => 'Jakarta', 'tgl_lahir' => '1994-03-02', 'domisili' => 'Jakarta Barat',
                'no_hp' => '081210002027', 'email' => 'ilham.saputro@kru.andalan.co.id',
                'nik_nama' => 'Murniati', 'nik_hubungan' => 'Ibu', 'nik_telp' => '081290002027',
                'nama_bank' => 'BNI', 'no_rekening' => '0398762027',
                'status_kru' => 'Onboard', 'kapal_id' => 'AML-104', 'pelabuhan' => 'Pelabuhan Tanjung Priok',
                'onboard' => '2026-12-04', 'rencana_off' => '2027-03-04', 'status_pen' => 'Onboard',
                'docs' => [
                    'Sertifikat'  => ['SRT-2027-ER',   '2028-07-19', 'Engine Room Watchkeeping aktif'],
                    'MCU'         => ['MCU-2027-RSPL', '2027-01-12', 'MCU mendekati berakhir Januari 2027'],
                    'Buku Pelaut' => ['SB-2027-JKT',   '2029-01-09', 'Buku Pelaut aktif'],
                ],
            ],
            [
                'kru_id' => 'BRL2028', 'nik' => '3671282606910028', 'nama_lengkap' => 'Heri Susanto', 'kode' => 'CHF',
                'jk' => 'L', 'tempat_lahir' => 'Serang', 'tgl_lahir' => '1991-06-26', 'domisili' => 'Cilegon',
                'no_hp' => '081210002028', 'email' => 'heri.susanto@kru.andalan.co.id',
                'nik_nama' => 'Tuti Susanto', 'nik_hubungan' => 'Istri', 'nik_telp' => '081290002028',
                'nama_bank' => 'Mandiri', 'no_rekening' => '1200098762028',
                'status_kru' => 'Onboard', 'kapal_id' => 'AML-101', 'pelabuhan' => 'Pelabuhan Tanjung Priok',
                'onboard' => '2026-09-24', 'rencana_off' => '2026-12-24', 'status_pen' => 'Onboard',
                'docs' => [
                    'Sertifikat'  => ['SRT-2028-COOK', '2028-09-01', 'Ship Cook Certificate valid'],
                    'MCU'         => ['MCU-2028-RSCL', '2027-10-01', 'Fit to Sea Duty'],
                    'Buku Pelaut' => ['SB-2028-SRG',   '2029-03-18', 'Buku Pelaut aktif'],
                ],
            ],
            [
                'kru_id' => 'BRL2029', 'nik' => '3302291110970029', 'nama_lengkap' => 'Bayu Anggara', 'kode' => 'MSM',
                'jk' => 'L', 'tempat_lahir' => 'Cilacap', 'tgl_lahir' => '1997-10-11', 'domisili' => 'Cilacap',
                'no_hp' => '081210002029', 'email' => 'bayu.anggara@kru.andalan.co.id',
                'nik_nama' => 'Warni', 'nik_hubungan' => 'Ibu', 'nik_telp' => '081290002029',
                'nama_bank' => 'BRI', 'no_rekening' => '008901002029',
                'status_kru' => 'Onboard', 'kapal_id' => 'AML-103', 'pelabuhan' => 'Pelabuhan Banyuwangi',
                'onboard' => '2026-10-06', 'rencana_off' => '2027-01-06', 'status_pen' => 'Onboard',
                'docs' => [
                    'Sertifikat'  => ['SRT-2029-BST',  '2026-12-26', 'BST mendekati berakhir Desember 2026'],
                    'MCU'         => ['MCU-2029-RSCP', '2027-09-25', 'Fit to Sea Duty'],
                    'Buku Pelaut' => ['SB-2029-CLP',   '2028-12-10', 'Buku Pelaut aktif'],
                ],
            ],
            [
                'kru_id' => 'BRL2030', 'nik' => '3275300512000030', 'nama_lengkap' => 'Salsabila Azzahra', 'kode' => 'CDTE',
                'jk' => 'P', 'tempat_lahir' => 'Bekasi', 'tgl_lahir' => '2000-12-05', 'domisili' => 'Bekasi',
                'no_hp' => '081210002030', 'email' => 'salsabila.azzahra@kru.andalan.co.id',
                'nik_nama' => 'Ahmad Fauzi', 'nik_hubungan' => 'Ayah', 'nik_telp' => '081290002030',
                'nama_bank' => 'BCA', 'no_rekening' => '522098762030',
                'status_kru' => 'Onboard', 'kapal_id' => 'AML-102', 'pelabuhan' => 'Pelabuhan Kalimantan',
                'onboard' => '2026-10-16', 'rencana_off' => '2027-01-16', 'status_pen' => 'Onboard',
                'docs' => [
                    'Sertifikat'  => ['SRT-2030-BST',  '2029-05-01', 'BST Taruna Mesin valid'],
                    'MCU'         => ['MCU-2030-RSBK', '2027-11-15', 'Fit to Sea Duty'],
                    'Buku Pelaut' => ['SB-2030-JKT',   '2029-06-20', 'Buku Pelaut aktif'],
                ],
            ],
            [
                'kru_id' => 'BRL2031', 'nik' => '6471311302910031', 'nama_lengkap' => 'Galih Permadi', 'kode' => '2O',
                'jk' => 'L', 'tempat_lahir' => 'Balikpapan', 'tgl_lahir' => '1991-02-13', 'domisili' => 'Balikpapan',
                'no_hp' => '081210002031', 'email' => 'galih.permadi@kru.andalan.co.id',
                'nik_nama' => 'Rika Permadi', 'nik_hubungan' => 'Istri', 'nik_telp' => '081290002031',
                'nama_bank' => 'Mandiri', 'no_rekening' => '1490098762031',
                'status_kru' => 'Onboard', 'kapal_id' => 'AML-106', 'pelabuhan' => 'Pelabuhan Banyuwangi',
                'onboard' => '2026-11-09', 'rencana_off' => '2027-02-09', 'status_pen' => 'Onboard',
                'docs' => [
                    'Sertifikat'  => ['SRT-2031-ANT3', '2028-11-01', 'ANT-III valid'],
                    'MCU'         => ['MCU-2031-RSBP', '2027-11-01', 'Fit to Sea Duty'],
                    'Buku Pelaut' => ['SB-2031-BPN',   '2029-04-12', 'Buku Pelaut aktif'],
                ],
            ],
            [
                'kru_id' => 'BRL2032', 'nik' => '3578322804010032', 'nama_lengkap' => 'Farhan Akbar', 'kode' => 'CDT',
                'jk' => 'L', 'tempat_lahir' => 'Surabaya', 'tgl_lahir' => '2001-04-28', 'domisili' => 'Surabaya',
                'no_hp' => '081210002032', 'email' => 'farhan.akbar@kru.andalan.co.id',
                'nik_nama' => 'Hidayat Akbar', 'nik_hubungan' => 'Ayah', 'nik_telp' => '081290002032',
                'nama_bank' => 'BNI', 'no_rekening' => '0398762032',
                'status_kru' => 'Onboard', 'kapal_id' => 'AML-107', 'pelabuhan' => 'Pelabuhan Tanjung Priok',
                'onboard' => '2026-12-03', 'rencana_off' => '2027-03-03', 'status_pen' => 'Onboard',
                'docs' => [
                    'Sertifikat'  => ['SRT-2032-BST',  '2029-07-01', 'BST Taruna Deck Poltekpel Surabaya'],
                    'MCU'         => ['MCU-2032-RSSB', '2027-12-01', 'Fit to Sea Duty'],
                    'Buku Pelaut' => ['SB-2032-SBY',   '2029-08-15', 'Buku Pelaut aktif'],
                ],
            ],
            // Offboard / Cuti / Wishlist Rejoin / Non-Aktif (selesai kontrak Jul–Des 2026)
            [
                'kru_id' => 'BRL2033', 'nik' => '1371330407850033', 'nama_lengkap' => 'Yogi Pratama', 'kode' => '2E',
                'jk' => 'L', 'tempat_lahir' => 'Padang', 'tgl_lahir' => '1985-07-04', 'domisili' => 'Padang',
                'no_hp' => '081210002033', 'email' => 'yogi.pratama@kru.andalan.co.id',
                'nik_nama' => 'Melati Pratama', 'nik_hubungan' => 'Istri', 'nik_telp' => '081290002033',
                'nama_bank' => 'BRI', 'no_rekening' => '008901002033',
                'status_kru' => 'Offboard', 'kapal_id' => 'AML-102', 'pelabuhan' => 'Pelabuhan Kalimantan',
                'onboard' => '2026-04-18', 'rencana_off' => '2026-07-18', 'tgl_off' => '2026-07-18', 'status_pen' => 'Selesai',
                'docs' => [
                    'Sertifikat'  => ['SRT-2033-ATT2', '2028-04-20', 'ATT-II siap rotasi'],
                    'MCU'         => ['MCU-2033-RSPD', '2027-07-10', 'Fit to Sea Duty'],
                    'Buku Pelaut' => ['SB-2033-PDG',   '2028-09-30', 'Buku Pelaut aktif'],
                ],
            ],
            [
                'kru_id' => 'BRL2034', 'nik' => '3376341509870034', 'nama_lengkap' => 'Ferry Irawan', 'kode' => '3E',
                'jk' => 'L', 'tempat_lahir' => 'Tegal', 'tgl_lahir' => '1987-09-15', 'domisili' => 'Tegal',
                'no_hp' => '081210002034', 'email' => 'ferry.irawan@kru.andalan.co.id',
                'nik_nama' => 'Susi Irawan', 'nik_hubungan' => 'Istri', 'nik_telp' => '081290002034',
                'nama_bank' => 'Mandiri', 'no_rekening' => '1390098762034',
                'status_kru' => 'Cuti', 'kapal_id' => 'AML-104', 'pelabuhan' => 'Pelabuhan Tanjung Priok',
                'onboard' => '2026-05-15', 'rencana_off' => '2026-08-15', 'tgl_off' => '2026-08-15', 'status_pen' => 'Selesai',
                'docs' => [
                    'Sertifikat'  => ['SRT-2034-ATT3', '2028-02-28', 'ATT-III valid'],
                    'MCU'         => ['MCU-2034-RSTG', '2026-09-25', 'MCU kedaluwarsa saat masa cuti September 2026'],
                    'Buku Pelaut' => ['SB-2034-TGL',   '2028-06-15', 'Buku Pelaut aktif'],
                ],
            ],
            [
                'kru_id' => 'BRL2035', 'nik' => '3174352108860035', 'nama_lengkap' => 'Ahmad Rifai', 'kode' => 'BSN',
                'jk' => 'L', 'tempat_lahir' => 'Jakarta', 'tgl_lahir' => '1986-08-21', 'domisili' => 'Jakarta Timur',
                'no_hp' => '081210002035', 'email' => 'ahmad.rifai@kru.andalan.co.id',
                'nik_nama' => 'Halimah', 'nik_hubungan' => 'Istri', 'nik_telp' => '081290002035',
                'nama_bank' => 'BCA', 'no_rekening' => '522098762035',
                'status_kru' => 'Wishlist Rejoin', 'kapal_id' => 'AML-101', 'pelabuhan' => 'Pelabuhan Tanjung Priok',
                'onboard' => '2026-06-10', 'rencana_off' => '2026-09-10', 'tgl_off' => '2026-09-10', 'status_pen' => 'Selesai',
                'docs' => [
                    'Sertifikat'  => ['SRT-2035-BST',  '2028-10-12', 'BST & Rating Deck siap rejoin'],
                    'MCU'         => ['MCU-2035-RSPL', '2027-08-18', 'Fit to Sea Duty'],
                    'Buku Pelaut' => ['SB-2035-JKT',   '2029-01-22', 'Buku Pelaut aktif'],
                ],
            ],
            [
                'kru_id' => 'BRL2036', 'nik' => '3510360905900036', 'nama_lengkap' => 'Nurul Huda', 'kode' => 'CHF',
                'jk' => 'L', 'tempat_lahir' => 'Banyuwangi', 'tgl_lahir' => '1990-05-09', 'domisili' => 'Banyuwangi',
                'no_hp' => '081210002036', 'email' => 'nurul.huda@kru.andalan.co.id',
                'nik_nama' => 'Lailatul', 'nik_hubungan' => 'Istri', 'nik_telp' => '081290002036',
                'nama_bank' => 'BNI', 'no_rekening' => '0398762036',
                'status_kru' => 'Offboard', 'kapal_id' => 'AML-106', 'pelabuhan' => 'Pelabuhan Banyuwangi',
                'onboard' => '2026-07-20', 'rencana_off' => '2026-10-20', 'tgl_off' => '2026-10-20', 'status_pen' => 'Selesai',
                'docs' => [
                    // Belum lengkap: tidak punya Sertifikat
                    'MCU'         => ['MCU-2036-RSBW', '2027-04-15', 'Fit to Sea Duty'],
                    'Buku Pelaut' => ['SB-2036-BWI',   '2028-05-10', 'Buku Pelaut aktif'],
                ],
            ],
            [
                'kru_id' => 'BRL2037', 'nik' => '3171371811770037', 'nama_lengkap' => 'Capt. Darmawan Putra', 'kode' => 'MAS',
                'jk' => 'L', 'tempat_lahir' => 'Jakarta', 'tgl_lahir' => '1977-11-18', 'domisili' => 'Jakarta Selatan',
                'no_hp' => '081210002037', 'email' => 'darmawan.putra@kru.andalan.co.id',
                'nik_nama' => 'Indah Putra', 'nik_hubungan' => 'Istri', 'nik_telp' => '081290002037',
                'nama_bank' => 'Mandiri', 'no_rekening' => '1200098762037',
                'status_kru' => 'Offboard', 'kapal_id' => 'AML-103', 'pelabuhan' => 'Pelabuhan Banyuwangi',
                'onboard' => '2026-09-05', 'rencana_off' => '2026-12-05', 'tgl_off' => '2026-12-05', 'status_pen' => 'Selesai',
                'docs' => [
                    'Sertifikat'  => ['SRT-2037-ANT1', '2028-12-15', 'ANT-I (Master Mariner) valid'],
                    'MCU'         => ['MCU-2037-RSPL', '2027-09-30', 'Fit to Sea Duty'],
                    'Buku Pelaut' => ['SB-2037-JKT',   '2026-11-28', 'Buku Pelaut kedaluwarsa November 2026'],
                ],
            ],
        ];

        foreach ($extraCrews as $c) {
            $posisiId = $posisiByKode[$c['kode']] ?? 1;

            Kru::updateOrCreate(
                ['kru_id' => $c['kru_id']],
                [
                    'user_id' => null,
                    'nik' => $c['nik'],
                    'nama_lengkap' => $c['nama_lengkap'],
                    'posisi_id' => $posisiId,
                    'jenis_kelamin' => $c['jk'],
                    'tempat_lahir' => $c['tempat_lahir'],
                    'tanggal_lahir' => $c['tgl_lahir'],
                    'alamat' => $c['domisili'],
                    'domisili' => $c['domisili'],
                    'no_hp' => $c['no_hp'],
                    'email' => $c['email'],
                    'nik_nama' => $c['nik_nama'],
                    'nik_hubungan' => $c['nik_hubungan'],
                    'nik_telp' => $c['nik_telp'],
                    'nama_bank' => $c['nama_bank'],
                    'no_rekening' => $c['no_rekening'],
                    'status_kru' => $c['status_kru'],
                    'tgl_kontrak_mulai' => $c['onboard'],
                    'tgl_kontrak_selesai' => $c['rencana_off'],
                    'kapal_terakhir_id' => $c['kapal_id'],
                    'catatan' => 'Data dummy operasional historis Juli–Desember 2026.',
                ]
            );

            foreach ($c['docs'] as $jenis => [$nomor, $expDate, $catatan]) {
                DokumenKru::updateOrCreate(
                    ['kru_id' => $c['kru_id'], 'jenis_dokumen' => $jenis],
                    [
                        'nomor_dokumen' => $nomor,
                        'tanggal_terbit' => Carbon::parse($expDate)->subYear()->toDateString(),
                        'tanggal_kadaluwarsa' => $expDate,
                        'file_path' => 'dokumen/' . strtolower(str_replace(' ', '_', $jenis)) . '_' . $c['kru_id'] . '.pdf',
                        'status_validasi' => 'Valid',
                        'catatan' => $catatan,
                    ]
                );
            }

            $upsertPenempatan($c['kru_id'], $c['kapal_id'], $c['onboard'], [
                'posisi_id' => $posisiId,
                'rencana_offboard' => $c['rencana_off'],
                'tanggal_offboard' => $c['tgl_off'] ?? null,
                'durasi_kontrak_bulan' => 3,
                'status_penempatan' => $c['status_pen'],
                'pelabuhan_sandar' => $c['pelabuhan'],
                'catatan' => $c['status_pen'] === 'Overstay'
                    ? 'Melewati rencana offboard — menunggu penjadwalan pengganti.'
                    : ($c['status_pen'] === 'Selesai'
                        ? 'Kontrak selesai tepat waktu pada ' . Carbon::parse($c['tgl_off'])->format('d/m/Y') . '.'
                        : 'Penugasan aktif armada PT Andalan.'),
            ]);
        }

        // Tambahan riwayat penempatan Selesai & Dibatalkan agar setiap bulan Jul–Des 2026 kaya data grafik
        $historicalPlacements = [
            ['BRL2013', 'AML-101', 'MAS', '2026-04-12', '2026-07-12', '2026-07-12', 'Selesai',    'Pelabuhan Tanjung Priok', 'Selesai kontrak periode Juli 2026.'],
            ['BRL2016', 'AML-105', 'OLR', '2026-04-20', '2026-07-20', '2026-07-20', 'Selesai',    'Pelabuhan Kalimantan',    'Selesai kontrak periode Juli 2026.'],
            ['BRL2014', 'AML-106', 'CE',  '2026-05-08', '2026-08-08', '2026-08-08', 'Selesai',    'Pelabuhan Banyuwangi',    'Selesai kontrak periode Agustus 2026.'],
            ['BRL2036', 'AML-104', 'CHF', '2026-08-22', '2026-11-22', null,         'Dibatalkan', 'Pelabuhan Tanjung Priok', 'Dibatalkan karena pergantian jadwal docking kapal.'],
            ['BRL2018', 'AML-102', 'CO',  '2026-06-05', '2026-09-05', '2026-09-05', 'Selesai',    'Pelabuhan Kalimantan',    'Selesai kontrak periode September 2026.'],
            ['BRL2017', 'AML-107', 'CDTE','2026-10-12', '2027-01-12', null,         'Dibatalkan', 'Pelabuhan Tanjung Priok', 'Dibatalkan karena berkas MCU belum lengkap.'],
            ['BRL2033', 'AML-103', '2E',  '2026-08-11', '2026-11-11', '2026-11-11', 'Selesai',    'Pelabuhan Banyuwangi',    'Selesai kontrak periode November 2026.'],
            ['BRL2035', 'AML-104', 'BSN', '2026-09-08', '2026-12-08', '2026-12-08', 'Selesai',    'Pelabuhan Tanjung Priok', 'Selesai kontrak periode Desember 2026.'],
        ];

        foreach ($historicalPlacements as [$kruId, $kapalId, $kode, $on, $rOff, $off, $st, $pel, $cat]) {
            $upsertPenempatan($kruId, $kapalId, $on, [
                'posisi_id' => $posisiByKode[$kode] ?? 1,
                'rencana_offboard' => $rOff,
                'tanggal_offboard' => $off,
                'durasi_kontrak_bulan' => 3,
                'status_penempatan' => $st,
                'pelabuhan_sandar' => $pel,
                'catatan' => $cat,
            ]);
        }

        // Plotting Roster lintas bulan (Juli – Desember 2026) — berbagai status, jenis, dan alasan
        $monthlyPlottings = [
            [
                'cc_id' => 'DRF-2026-071', 'kapal_id' => 'AML-106', 'pelabuhan' => 'Pelabuhan Banyuwangi',
                'tanggal' => '2026-07-10', 'created' => '2026-07-02 09:00:00', 'reviewed' => '2026-07-04 14:20:00',
                'jenis' => 'Formasi Penuh (Onboard)', 'status' => 'Diterbitkan SPM',
                'cat_staff' => 'Formasi engine room gelombang Juli 2026 untuk MV Andalan Nusantara.',
                'cat_mgr' => 'Disetujui. Seluruh dokumen CE dan 3E lengkap.',
                'details' => [
                    ['CE', 'Onboard Baru', 'BRL2023', null, null, 'Sertifikat, MCU, Buku Pelaut Valid'],
                    ['3E', 'Onboard Baru', 'BRL2024', null, null, 'Sertifikat, MCU, Buku Pelaut Valid'],
                ],
            ],
            [
                'cc_id' => 'DRF-2026-072', 'kapal_id' => 'AML-101', 'pelabuhan' => 'Pelabuhan Tanjung Priok',
                'tanggal' => '2026-07-24', 'created' => '2026-07-15 10:15:00', 'reviewed' => '2026-07-17 11:00:00',
                'jenis' => 'Pergantian Kru', 'status' => 'Diterbitkan SPM',
                'cat_staff' => 'Rotasi Second Engineer & Nahkoda akhir Juli 2026.',
                'cat_mgr' => 'Disetujui untuk penerbitan SPM Juli 2026.',
                'details' => [
                    ['MAS', 'Pergantian', 'BRL2001', 'BRL2013', 'Selesai Kontrak', 'Lengkap & Valid'],
                ],
            ],
            [
                'cc_id' => 'DRF-2026-081', 'kapal_id' => 'AML-102', 'pelabuhan' => 'Pelabuhan Kalimantan',
                'tanggal' => '2026-08-05', 'created' => '2026-07-28 08:40:00', 'reviewed' => '2026-08-01 09:30:00',
                'jenis' => 'Pergantian Kru', 'status' => 'Diterbitkan SPM',
                'cat_staff' => 'Pergantian Bosun dan Able Seaman periode Agustus 2026.',
                'cat_mgr' => 'Disetujui Crewing Manager.',
                'details' => [
                    ['BSN', 'Onboard Baru', 'BRL2025', null, null, 'Lengkap & Valid'],
                    ['AB',  'Onboard Baru', 'BRL2026', null, null, 'Lengkap & Valid'],
                ],
            ],
            [
                'cc_id' => 'DRF-2026-082', 'kapal_id' => 'AML-104', 'pelabuhan' => 'Pelabuhan Tanjung Priok',
                'tanggal' => '2026-08-22', 'created' => '2026-08-14 13:10:00', 'reviewed' => '2026-08-16 16:00:00',
                'jenis' => 'Pergantian Kru', 'status' => 'Perlu Revisi',
                'cat_staff' => 'Usulan penggantian 3E yang mengajukan cuti tahunan.',
                'cat_mgr' => 'Kandidat pengganti belum dicantumkan. Harap lengkapi nama kru naik.',
                'details' => [
                    ['3E', 'Pergantian', null, 'BRL2034', 'Cuti', 'Menunggu kandidat pengganti'],
                ],
            ],
            [
                'cc_id' => 'DRF-2026-091', 'kapal_id' => 'AML-101', 'pelabuhan' => 'Pelabuhan Tanjung Priok',
                'tanggal' => '2026-09-14', 'created' => '2026-09-03 09:20:00', 'reviewed' => '2026-09-06 10:45:00',
                'jenis' => 'Tambahan Kru', 'status' => 'Diterbitkan SPM',
                'cat_staff' => 'Penambahan kru Oiler dan Chef untuk operasional September 2026.',
                'cat_mgr' => 'Disetujui. Lanjutkan pembuatan SPM.',
                'details' => [
                    ['OLR', 'Onboard Baru', 'BRL2027', null, null, 'Lengkap & Valid'],
                    ['CHF', 'Onboard Baru', 'BRL2028', null, null, 'Lengkap & Valid'],
                ],
            ],
            [
                'cc_id' => 'DRF-2026-092', 'kapal_id' => 'AML-103', 'pelabuhan' => 'Pelabuhan Banyuwangi',
                'tanggal' => '2026-09-25', 'created' => '2026-09-16 11:00:00', 'reviewed' => '2026-09-18 15:10:00',
                'jenis' => 'Pergantian Kru', 'status' => 'Disetujui Manager',
                'cat_staff' => 'Penggantian Chief Officer pasca selesai kontrak September.',
                'cat_mgr' => 'Disetujui Manager, menunggu eksekusi SPM Executive.',
                'details' => [
                    ['CO', 'Pergantian', 'BRL2005', 'BRL2018', 'Selesai Kontrak', 'Lengkap & Valid'],
                ],
            ],
            [
                'cc_id' => 'DRF-2026-104', 'kapal_id' => 'AML-102', 'pelabuhan' => 'Pelabuhan Kalimantan',
                'tanggal' => '2026-10-16', 'created' => '2026-10-05 08:50:00', 'reviewed' => '2026-10-08 13:40:00',
                'jenis' => 'Tambahan Kru', 'status' => 'Diterbitkan SPM',
                'cat_staff' => 'Penempatan Mess Man dan Cadet Engine periode Oktober 2026.',
                'cat_mgr' => 'Disetujui Crewing Manager.',
                'details' => [
                    ['MSM',  'Onboard Baru', 'BRL2029', null, null, 'Lengkap & Valid'],
                    ['CDTE', 'Onboard Baru', 'BRL2030', null, null, 'Lengkap & Valid'],
                ],
            ],
            [
                'cc_id' => 'DRF-2026-105', 'kapal_id' => 'AML-106', 'pelabuhan' => 'Pelabuhan Banyuwangi',
                'tanggal' => '2026-10-26', 'created' => '2026-10-18 14:00:00', 'reviewed' => '2026-10-20 11:15:00',
                'jenis' => 'Penarikan Kru', 'status' => 'Perlu Revisi',
                'cat_staff' => 'Penarikan Chef karena kondisi kesehatan (sakit).',
                'cat_mgr' => 'Mohon sertakan kandidat pengganti sementara agar dapur kapal tetap beroperasi.',
                'details' => [
                    ['CHF', 'Penarikan', null, 'BRL2036', 'Sakit', 'Sertifikat pengganti sedang dicek'],
                ],
            ],
            [
                'cc_id' => 'DRF-2026-111', 'kapal_id' => 'AML-106', 'pelabuhan' => 'Pelabuhan Banyuwangi',
                'tanggal' => '2026-11-09', 'created' => '2026-11-01 09:30:00', 'reviewed' => '2026-11-03 15:00:00',
                'jenis' => 'Pergantian Kru', 'status' => 'Diterbitkan SPM',
                'cat_staff' => 'Penempatan Second Officer periode November 2026.',
                'cat_mgr' => 'Disetujui. Terbitkan SPM segera.',
                'details' => [
                    ['2O', 'Onboard Baru', 'BRL2031', null, null, 'Lengkap & Valid'],
                ],
            ],
            [
                'cc_id' => 'DRF-2026-112', 'kapal_id' => 'AML-103', 'pelabuhan' => 'Pelabuhan Banyuwangi',
                'tanggal' => '2026-11-24', 'created' => '2026-11-16 10:10:00', 'reviewed' => '2026-11-18 16:30:00',
                'jenis' => 'Pergantian Kru', 'status' => 'Disetujui Manager',
                'cat_staff' => 'Pergantian Second Engineer yang overstay dengan Yogi Pratama.',
                'cat_mgr' => 'Disetujui. Siap diterbitkan SPM oleh Crewing Executive.',
                'details' => [
                    ['2E', 'Pergantian', 'BRL2033', 'BRL2022', 'Selesai Kontrak', 'Lengkap & Valid'],
                ],
            ],
            [
                'cc_id' => 'DRF-2026-121', 'kapal_id' => 'AML-107', 'pelabuhan' => 'Pelabuhan Tanjung Priok',
                'tanggal' => '2026-12-03', 'created' => '2026-11-26 08:45:00', 'reviewed' => '2026-11-29 10:20:00',
                'jenis' => 'Tambahan Kru', 'status' => 'Diterbitkan SPM',
                'cat_staff' => 'Penempatan Cadet Deck dan Bosun rejoin pada MT Andalan Prima.',
                'cat_mgr' => 'Disetujui untuk keberangkatan awal Desember 2026.',
                'details' => [
                    ['CDT', 'Onboard Baru', 'BRL2032', null, null, 'Lengkap & Valid'],
                    ['BSN', 'Onboard Baru', 'BRL2035', null, null, 'Lengkap & Valid'],
                ],
            ],
            [
                'cc_id' => 'DRF-2026-122', 'kapal_id' => 'AML-106', 'pelabuhan' => 'Pelabuhan Banyuwangi',
                'tanggal' => '2026-12-27', 'created' => '2026-12-12 09:00:00', 'reviewed' => null,
                'jenis' => 'Pergantian Kru', 'status' => 'Draft',
                'cat_staff' => 'Draf rotasi akhir tahun untuk Nahkoda MV Andalan Nusantara (overstay sejak Juli).',
                'cat_mgr' => null,
                'details' => [
                    ['MAS', 'Pergantian', 'BRL2037', 'BRL2020', 'Selesai Kontrak', 'Perlu perpanjangan Buku Pelaut pengganti'],
                ],
            ],
        ];

        foreach ($monthlyPlottings as $mp) {
            CrewChange::updateOrCreate(
                ['cc_id' => $mp['cc_id']],
                [
                    'kapal_id' => $mp['kapal_id'],
                    'pelabuhan' => $mp['pelabuhan'],
                    'tanggal_rencana' => $mp['tanggal'],
                    'jenis_cc' => $mp['jenis'],
                    'dibuat_oleh' => $staffUser->id,
                    'catatan_staff' => $mp['cat_staff'],
                    'direview_oleh' => $mp['reviewed'] ? $managerUser->id : null,
                    'tgl_review' => $mp['reviewed'],
                    'catatan_manager' => $mp['cat_mgr'],
                    'status_crew_change' => $mp['status'],
                ]
            );
            DB::table('crew_change')->where('cc_id', $mp['cc_id'])->update([
                'created_at' => $mp['created'],
                'updated_at' => $mp['reviewed'] ?? $mp['created'],
            ]);

            CrewChangeDetail::where('cc_id', $mp['cc_id'])->delete();
            foreach ($mp['details'] as [$kode, $tipe, $naik, $turun, $alasan, $dokCheck]) {
                CrewChangeDetail::create([
                    'cc_id' => $mp['cc_id'],
                    'posisi_id' => $posisiByKode[$kode] ?? 1,
                    'tipe_perubahan' => $tipe,
                    'kru_naik_id' => $naik,
                    'kru_turun_id' => $turun,
                    'alasan' => $alasan,
                    'dokumen_check' => $dokCheck,
                ]);
            }
        }

        // SPM & Calling Kru lintas bulan (Juli – Desember 2026) — mengisi semua 5 status calling & tren avgCallDays
        $monthlySpms = [
            [
                'no_spm' => '014/SPM-AML/CREW/VII/2026', 'cc_id' => 'DRF-2026-071', 'kapal_id' => 'AML-106',
                'pelabuhan' => 'Pelabuhan Banyuwangi', 'tgl_surat' => '2026-07-05', 'tgl_mutasi' => '2026-07-10',
                'jenis' => 'Penugasan Baru (Onboard)', 'catatan' => 'SPM gelombang Juli 2026 MV Andalan Nusantara.',
                'call_created' => '2026-07-05 09:00:00',
                'entries' => [
                    ['BRL2023', 'CE', 'Selesai', 'Dikonfirmasi', '2026-07-06 15:00:00', 'normal'],
                    ['BRL2024', '3E', 'Selesai', 'Dikonfirmasi', '2026-07-07 09:00:00', 'normal'],
                ],
            ],
            [
                'no_spm' => '021/SPM-AML/CREW/VII/2026', 'cc_id' => 'DRF-2026-072', 'kapal_id' => 'AML-101',
                'pelabuhan' => 'Pelabuhan Tanjung Priok', 'tgl_surat' => '2026-07-18', 'tgl_mutasi' => '2026-07-24',
                'jenis' => 'Rotasi Antar Kru', 'catatan' => 'SPM rotasi Nahkoda Juli 2026.',
                'call_created' => '2026-07-18 10:00:00',
                'entries' => [
                    ['BRL2001', 'MAS', 'Selesai', 'Dikonfirmasi', '2026-07-19 10:00:00', 'h3'],
                ],
            ],
            [
                'no_spm' => '032/SPM-AML/CREW/VIII/2026', 'cc_id' => 'DRF-2026-081', 'kapal_id' => 'AML-102',
                'pelabuhan' => 'Pelabuhan Kalimantan', 'tgl_surat' => '2026-08-02', 'tgl_mutasi' => '2026-08-05',
                'jenis' => 'Penugasan Baru (Onboard)', 'catatan' => 'SPM gelombang Agustus 2026 MT Andalan Perkasa.',
                'call_created' => '2026-08-02 08:30:00',
                'entries' => [
                    ['BRL2025', 'BSN', 'Selesai', 'Dikonfirmasi', '2026-08-03 20:30:00', 'h2'],
                    ['BRL2026', 'AB',  'Selesai', 'Tidak Dapat Dihubungi', '2026-08-04 08:30:00', 'h1'],
                ],
            ],
            [
                'no_spm' => '045/SPM-AML/CREW/IX/2026', 'cc_id' => 'DRF-2026-091', 'kapal_id' => 'AML-101',
                'pelabuhan' => 'Pelabuhan Tanjung Priok', 'tgl_surat' => '2026-09-07', 'tgl_mutasi' => '2026-09-14',
                'jenis' => 'Penugasan Baru (Onboard)', 'catatan' => 'SPM tambahan kru September 2026.',
                'call_created' => '2026-09-07 09:00:00',
                'entries' => [
                    ['BRL2027', 'OLR', 'Selesai', 'Dikonfirmasi', '2026-09-08 09:00:00', 'minggu_ini'],
                    ['BRL2028', 'CHF', 'Selesai', 'Dikonfirmasi', '2026-09-09 09:00:00', 'minggu_ini'],
                ],
            ],
            [
                'no_spm' => '058/SPM-AML/CREW/X/2026', 'cc_id' => 'DRF-2026-104', 'kapal_id' => 'AML-102',
                'pelabuhan' => 'Pelabuhan Kalimantan', 'tgl_surat' => '2026-10-09', 'tgl_mutasi' => '2026-10-16',
                'jenis' => 'Penugasan Baru (Onboard)', 'catatan' => 'SPM tambahan kru Oktober 2026.',
                'call_created' => '2026-10-09 10:00:00',
                'entries' => [
                    ['BRL2029', 'MSM',  'Selesai', 'Dikonfirmasi', '2026-10-10 16:00:00', 'normal'],
                    ['BRL2030', 'CDTE', 'Selesai', 'Dibatalkan',   '2026-10-11 10:00:00', 'normal'],
                ],
            ],
            [
                'no_spm' => '072/SPM-AML/CREW/XI/2026', 'cc_id' => 'DRF-2026-111', 'kapal_id' => 'AML-106',
                'pelabuhan' => 'Pelabuhan Banyuwangi', 'tgl_surat' => '2026-11-04', 'tgl_mutasi' => '2026-11-09',
                'jenis' => 'Penugasan Baru (Onboard)', 'catatan' => 'SPM penempatan 2O November 2026.',
                'call_created' => '2026-11-04 08:00:00',
                'entries' => [
                    ['BRL2031', '2O', 'Selesai', 'Dikonfirmasi', '2026-11-05 02:00:00', 'h3'],
                ],
            ],
            [
                'no_spm' => '091/SPM-AML/CREW/XII/2026', 'cc_id' => 'DRF-2026-121', 'kapal_id' => 'AML-107',
                'pelabuhan' => 'Pelabuhan Tanjung Priok', 'tgl_surat' => '2026-11-30', 'tgl_mutasi' => '2026-12-03',
                'jenis' => 'Penugasan Baru (Onboard)', 'catatan' => 'SPM penugasan MT Andalan Prima Desember 2026.',
                'call_created' => '2026-12-01 09:00:00',
                'entries' => [
                    ['BRL2032', 'CDT', 'Selesai',    'Dikonfirmasi',    '2026-12-02 03:00:00', 'h2'],
                    ['BRL2035', 'BSN', 'On Signing', 'Menunggu Respon', '2026-12-02 15:00:00', 'h1'],
                ],
            ],
        ];

        foreach ($monthlySpms as $spm) {
            foreach ($spm['entries'] as [$kruId, $kode, $statusMut, $statusCall, $callAt, $urgensi]) {
                $mutasi = RiwayatMutasi::updateOrCreate(
                    ['no_spm' => $spm['no_spm'], 'kru_id' => $kruId],
                    [
                        'cc_id' => $spm['cc_id'],
                        'kapal_id' => $spm['kapal_id'],
                        'pelabuhan' => $spm['pelabuhan'],
                        'posisi_id' => $posisiByKode[$kode] ?? 1,
                        'tanggal_input' => $spm['tgl_surat'] . ' 10:00:00',
                        'tanggal_surat' => $spm['tgl_surat'],
                        'tanggal_mutasi' => $spm['tgl_mutasi'],
                        'diterbitkan_oleh' => $execUser->id,
                        'penandatangan' => $execUser->name,
                        'posisi_penandatangan' => 'Crewing Executive',
                        'jenis_mutasi' => $spm['jenis'],
                        'status_onoff_mutasi' => $statusMut,
                        'catatan' => $spm['catatan'],
                    ]
                );

                $kruRec = Kru::find($kruId);
                $calling = CallingKru::updateOrCreate(
                    ['mutasi_id' => $mutasi->mutasi_id, 'kru_id' => $kruId],
                    [
                        'status_calling' => $statusCall,
                        'urgensi' => $urgensi,
                        'tgl_terakhir_dihubungi' => $callAt,
                        'pesan_template' => 'konfirmasi',
                        'no_wa' => '62' . ltrim((string) ($kruRec?->no_hp ?? '81210002000'), '0'),
                        'dipanggil_oleh' => $execUser->id,
                        'catatan' => "Terbit dari SPM {$spm['no_spm']}.",
                    ]
                );

                DB::table('calling_kru')->where('calling_id', $calling->calling_id)->update([
                    'created_at' => $spm['call_created'],
                    'updated_at' => $callAt ?? $spm['call_created'],
                ]);
            }
        }

        // Atur tanggal created_at kru demo (BRL2001–BRL2037) agar tersebar realistis dari Juli – Desember 2026
        // (termasuk 2 kru pada 17 Desember 2026 untuk badge penambahan harian), tanpa mengubah kru asli user.
        $demoCrewCreatedAt = [
            // Juli 2026 (6 kru)
            'BRL2005' => '2026-07-01 09:10:00',
            'BRL2006' => '2026-07-04 10:20:00',
            'BRL2010' => '2026-07-07 11:00:00',
            'BRL2020' => '2026-07-12 08:45:00',
            'BRL2023' => '2026-07-18 14:15:00',
            'BRL2024' => '2026-07-25 15:30:00',
            // Agustus 2026 (6 kru)
            'BRL2014' => '2026-08-02 09:00:00',
            'BRL2021' => '2026-08-06 10:15:00',
            'BRL2025' => '2026-08-11 13:20:00',
            'BRL2026' => '2026-08-15 08:50:00',
            'BRL2033' => '2026-08-21 11:40:00',
            'BRL2034' => '2026-08-27 16:05:00',
            // September 2026 (6 kru)
            'BRL2009' => '2026-09-03 09:30:00',
            'BRL2018' => '2026-09-08 10:45:00',
            'BRL2022' => '2026-09-12 14:00:00',
            'BRL2027' => '2026-09-16 09:15:00',
            'BRL2028' => '2026-09-22 11:25:00',
            'BRL2035' => '2026-09-28 15:10:00',
            // Oktober 2026 (6 kru)
            'BRL2007' => '2026-10-02 08:40:00',
            'BRL2011' => '2026-10-07 10:00:00',
            'BRL2013' => '2026-10-12 13:30:00',
            'BRL2015' => '2026-10-17 09:20:00',
            'BRL2029' => '2026-10-22 11:50:00',
            'BRL2030' => '2026-10-27 14:45:00',
            // November 2026 (6 kru)
            'BRL2001' => '2026-11-03 09:05:00',
            'BRL2002' => '2026-11-08 10:30:00',
            'BRL2003' => '2026-11-12 13:15:00',
            'BRL2004' => '2026-11-17 08:55:00',
            'BRL2008' => '2026-11-22 11:10:00',
            'BRL2031' => '2026-11-26 15:40:00',
            // Desember 2026 sebelum 17 Des (5 kru)
            'BRL2012' => '2026-12-03 09:20:00',
            'BRL2016' => '2026-12-06 10:50:00',
            'BRL2017' => '2026-12-10 13:40:00',
            'BRL2019' => '2026-12-12 09:00:00',
            'BRL2036' => '2026-12-15 14:20:00',
            // 17 Desember 2026 (2 kru -> tampil "+2 hari ini")
            'BRL2032' => '2026-12-17 08:30:00',
            'BRL2037' => '2026-12-17 10:15:00',
        ];
        foreach ($demoCrewCreatedAt as $kruId => $ts) {
            DB::table('kru')->where('kru_id', $kruId)->update(['created_at' => $ts]);
        }

        // Sinkronkan status dokumen & overstay agar selalu akurat terhadap tanggal hari ini
        DokumenKru::syncStatuses();
        Penempatan::syncOverstayStatuses();
    }
}
