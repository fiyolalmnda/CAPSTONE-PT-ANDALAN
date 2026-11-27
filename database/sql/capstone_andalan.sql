-- ============================================================
-- PT ANDALAN CREW MANAGEMENT SYSTEM — SQL SCHEMA REFERENCE
-- Database: capstone_andalan
-- ============================================================

CREATE DATABASE IF NOT EXISTS capstone_andalan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE capstone_andalan;

-- 1. ROLES
CREATE TABLE IF NOT EXISTS roles (
    role_id     TINYINT UNSIGNED    NOT NULL AUTO_INCREMENT,
    role_name   VARCHAR(50)         NOT NULL UNIQUE COMMENT 'Staff Crewing | Crewing Manager | Crewing Executive | Kru Kapal | Head of Support Service | Super Admin',
    slug        VARCHAR(50)         NOT NULL UNIQUE COMMENT 'staff-crewing | crewing-manager | crewing-executive | kru-kapal | head-support | super-admin',
    deskripsi   VARCHAR(255)        NULL,
    PRIMARY KEY (role_id)
) ENGINE=InnoDB COMMENT='Master referensi role pengguna';

INSERT IGNORE INTO roles (role_name, slug, deskripsi) VALUES
    ('Super Admin',              'super-admin',       'Kelola akun pengguna & log aktivitas sistem'),
    ('Staff Crewing',            'staff-crewing',     'Input & kelola data kru, kapal, dokumen, dan roster'),
    ('Crewing Manager',          'crewing-manager',   'Review & approve plotting penugasan dari Staff Crewing'),
    ('Crewing Executive',        'crewing-executive', 'Terbitkan surat mutasi & panggil kru via WhatsApp'),
    ('Kru Kapal',                'kru-kapal',         'Lihat jadwal, dokumen pribadi, dan profil pelaut'),
    ('Head of Support Service',  'head-support',      'Monitoring penugasan, MCU, dan kondisi kru onboard');

-- 2. USERS (Jalankan SETELAH php artisan migrate bawaan Laravel)
-- ALTER TABLE users
--     ADD COLUMN role_id      TINYINT UNSIGNED                        NULL        COMMENT 'FK ke tabel roles'         AFTER id,
--     ADD COLUMN username     VARCHAR(60)                             NULL        COMMENT 'Username unik per pengguna' AFTER role_id,
--     ADD COLUMN status       ENUM('Aktif','Non-Aktif','Suspended')   NOT NULL    DEFAULT 'Aktif'                     AFTER remember_token,
--     ADD COLUMN last_login   DATETIME                                NULL        COMMENT 'Waktu login terakhir'      AFTER status,
--     ADD UNIQUE  KEY uq_username (username),
--     ADD KEY     idx_users_role (role_id),
--     ADD CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles (role_id);

-- 3. POSISI (13 Posisi Pelaut Resmi)
CREATE TABLE IF NOT EXISTS posisi (
    posisi_id       SMALLINT UNSIGNED   NOT NULL AUTO_INCREMENT,
    kode_posisi     VARCHAR(20)         NOT NULL UNIQUE,
    nama_posisi     VARCHAR(100)        NOT NULL,
    departemen      ENUM('Deck','Engine','Catering','General') NOT NULL DEFAULT 'Deck',
    PRIMARY KEY (posisi_id)
) ENGINE=InnoDB COMMENT='Master posisi pelaut di kapal';

INSERT IGNORE INTO posisi (kode_posisi, nama_posisi, departemen) VALUES
    ('MAS',  'Nahkoda',         'Deck'),
    ('CO',   'Chief Officer',   'Deck'),
    ('2O',   'Second Officer',  'Deck'),
    ('CE',   'Chief Engineer',  'Engine'),
    ('2E',   'Second Engineer', 'Engine'),
    ('3E',   'Third Engineer',  'Engine'),
    ('BSN',  'Bosun',           'Deck'),
    ('AB',   'Able Seaman',     'Deck'),
    ('OLR',  'Oiler',           'Engine'),
    ('CHF',  'Chef',            'Catering'),
    ('MSM',  'Mess Man',        'Catering'),
    ('CDT',  'Cadet Deck',      'Deck'),
    ('CDTE', 'Cadet Engine',    'Engine');

-- 4. KAPAL
CREATE TABLE IF NOT EXISTS kapal (
    kapal_id        VARCHAR(20)         NOT NULL,
    nama_kapal      VARCHAR(100)        NOT NULL,
    jenis_kapal     ENUM('MV','AHTS','Tanker','Tug','Supply Vessel','Other') NOT NULL DEFAULT 'MV',
    lokasi_kapal    VARCHAR(150)        NULL,
    kapasitas_kru   TINYINT UNSIGNED    NULL,
    status_kapal    ENUM('Aktif Beroperasi','Sandar','Maintenance','Non-Aktif') NOT NULL DEFAULT 'Aktif Beroperasi',
    created_at      TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (kapal_id)
) ENGINE=InnoDB COMMENT='Master data kapal';

-- 5. KRU
CREATE TABLE IF NOT EXISTS kru (
    kru_id              VARCHAR(20)         NOT NULL,
    user_id             BIGINT UNSIGNED     NULL,
    nik                 VARCHAR(16)         NOT NULL UNIQUE,
    nama_lengkap        VARCHAR(150)        NOT NULL,
    posisi_id           SMALLINT UNSIGNED   NOT NULL,
    jenis_kelamin       ENUM('L','P')       NOT NULL DEFAULT 'L',
    tempat_lahir        VARCHAR(100)        NULL,
    tanggal_lahir       DATE                NULL,
    alamat              TEXT                NULL,
    domisili            VARCHAR(200)        NULL,
    no_hp               VARCHAR(20)         NULL,
    email               VARCHAR(150)        NULL,
    nik_nama            VARCHAR(150)        NULL,
    nik_hubungan        VARCHAR(50)         NULL,
    nik_telp            VARCHAR(20)         NULL,
    nama_bank           VARCHAR(50)         NULL,
    no_rekening         VARCHAR(30)         NULL,
    status_kru          ENUM('Onboard','Offboard','Cuti','Overstay','Non-Aktif','Wishlist Rejoin') NOT NULL DEFAULT 'Offboard',
    tgl_kontrak_mulai   DATE                NULL,
    tgl_kontrak_selesai DATE                NULL,
    kapal_terakhir_id   VARCHAR(20)         NULL,
    catatan             TEXT                NULL,
    created_at          TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (kru_id),
    KEY idx_kru_posisi (posisi_id),
    KEY idx_kru_user (user_id),
    KEY idx_kru_status (status_kru),
    CONSTRAINT fk_kru_posisi     FOREIGN KEY (posisi_id)         REFERENCES posisi (posisi_id),
    CONSTRAINT fk_kru_user       FOREIGN KEY (user_id)           REFERENCES users (id) ON DELETE SET NULL,
    CONSTRAINT fk_kru_kapal_last FOREIGN KEY (kapal_terakhir_id) REFERENCES kapal (kapal_id) ON DELETE SET NULL
) ENGINE=InnoDB COMMENT='Master data kru/pelaut';

-- 6. DOKUMEN KRU (3 Jenis: Sertifikat, MCU, Buku Pelaut)
CREATE TABLE IF NOT EXISTS dokumen_kru (
    dokumen_id          INT UNSIGNED        NOT NULL AUTO_INCREMENT,
    kru_id              VARCHAR(20)         NOT NULL,
    jenis_dokumen       ENUM('Sertifikat','MCU','Buku Pelaut') NOT NULL,
    nomor_dokumen       VARCHAR(100)        NOT NULL,
    tanggal_terbit      DATE                NULL,
    tanggal_kadaluwarsa DATE                NULL,
    file_path           VARCHAR(255)        NULL,
    status_validasi     ENUM('Valid','Mendekati Expire','Kedaluwarsa','Belum Divalidasi') NOT NULL DEFAULT 'Belum Divalidasi',
    catatan             VARCHAR(255)        NULL,
    created_at          TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (dokumen_id),
    KEY idx_dok_kru (kru_id),
    KEY idx_dok_jenis (jenis_dokumen),
    KEY idx_dok_status (status_validasi),
    CONSTRAINT fk_dokumen_kru FOREIGN KEY (kru_id) REFERENCES kru (kru_id) ON DELETE CASCADE
) ENGINE=InnoDB COMMENT='Dokumen legal pelaut: Sertifikat, MCU, dan Buku Pelaut';

-- 7. PENEMPATAN
CREATE TABLE IF NOT EXISTS penempatan (
    penempatan_id        INT UNSIGNED        NOT NULL AUTO_INCREMENT,
    kru_id               VARCHAR(20)         NOT NULL,
    kapal_id             VARCHAR(20)         NOT NULL,
    posisi_id            SMALLINT UNSIGNED   NOT NULL,
    tanggal_onboard      DATE                NOT NULL,
    rencana_offboard     DATE                NULL,
    tanggal_offboard     DATE                NULL,
    durasi_kontrak_bulan TINYINT UNSIGNED    NULL,
    status_penempatan    ENUM('Onboard','Selesai','Overstay','Dibatalkan') NOT NULL DEFAULT 'Onboard',
    pelabuhan_sandar     VARCHAR(150)        NULL,
    catatan              TEXT                NULL,
    created_at           TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at           TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (penempatan_id),
    KEY idx_pen_kru (kru_id),
    KEY idx_pen_kapal (kapal_id),
    KEY idx_pen_status (status_penempatan),
    CONSTRAINT fk_pen_kru    FOREIGN KEY (kru_id)    REFERENCES kru (kru_id),
    CONSTRAINT fk_pen_kapal  FOREIGN KEY (kapal_id)  REFERENCES kapal (kapal_id),
    CONSTRAINT fk_pen_posisi FOREIGN KEY (posisi_id) REFERENCES posisi (posisi_id)
) ENGINE=InnoDB COMMENT='Riwayat & status penempatan kru per kapal (roster)';

-- 8. CREW CHANGE
CREATE TABLE IF NOT EXISTS crew_change (
    cc_id               VARCHAR(20)     NOT NULL,
    kapal_id            VARCHAR(20)     NOT NULL,
    pelabuhan           VARCHAR(150)    NOT NULL,
    tanggal_rencana     DATE            NOT NULL,
    tanggal_pelaksanaan DATE            NULL,
    jenis_cc            ENUM('Pergantian Kru','Formasi Penuh (Onboard)','Tambahan Kru','Penarikan Kru') NOT NULL DEFAULT 'Pergantian Kru',
    dibuat_oleh         BIGINT UNSIGNED NOT NULL,
    catatan_staff       TEXT            NULL,
    direview_oleh       BIGINT UNSIGNED NULL,
    tgl_review          DATETIME        NULL,
    catatan_manager     TEXT            NULL,
    status_crew_change  ENUM('Draft','Menunggu Review','Perlu Revisi','Disetujui Manager','Diterbitkan SPM','Dibatalkan') NOT NULL DEFAULT 'Draft',
    created_at          TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (cc_id),
    KEY idx_cc_kapal (kapal_id),
    KEY idx_cc_status (status_crew_change),
    KEY idx_cc_pembuat (dibuat_oleh),
    CONSTRAINT fk_cc_kapal    FOREIGN KEY (kapal_id)      REFERENCES kapal (kapal_id),
    CONSTRAINT fk_cc_pembuat  FOREIGN KEY (dibuat_oleh)   REFERENCES users (id),
    CONSTRAINT fk_cc_reviewer FOREIGN KEY (direview_oleh) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB COMMENT='Header dokumen crew change/plotting kru';

-- 9. CREW CHANGE DETAIL (Alasan Offboard: Cuti, Selesai Kontrak, Sakit)
CREATE TABLE IF NOT EXISTS crew_change_detail (
    detail_id       INT UNSIGNED        NOT NULL AUTO_INCREMENT,
    cc_id           VARCHAR(20)         NOT NULL,
    posisi_id       SMALLINT UNSIGNED   NOT NULL,
    tipe_perubahan  ENUM('Pergantian','Onboard Baru','Penarikan') NOT NULL DEFAULT 'Pergantian',
    kru_naik_id     VARCHAR(20)         NULL,
    kru_turun_id    VARCHAR(20)         NULL,
    alasan          ENUM('Cuti','Selesai Kontrak','Sakit') NULL,
    dokumen_check   TEXT                NULL,
    catatan         TEXT                NULL,
    PRIMARY KEY (detail_id),
    KEY idx_ccd_cc (cc_id),
    KEY idx_ccd_naik (kru_naik_id),
    KEY idx_ccd_turun (kru_turun_id),
    CONSTRAINT fk_ccd_cc        FOREIGN KEY (cc_id)        REFERENCES crew_change (cc_id) ON DELETE CASCADE,
    CONSTRAINT fk_ccd_posisi    FOREIGN KEY (posisi_id)    REFERENCES posisi (posisi_id),
    CONSTRAINT fk_ccd_kru_naik  FOREIGN KEY (kru_naik_id)  REFERENCES kru (kru_id) ON DELETE SET NULL,
    CONSTRAINT fk_ccd_kru_turun FOREIGN KEY (kru_turun_id) REFERENCES kru (kru_id) ON DELETE SET NULL
) ENGINE=InnoDB COMMENT='Detail posisi per crew change: siapa naik & siapa turun';

-- 10. RIWAYAT MUTASI
CREATE TABLE IF NOT EXISTS riwayat_mutasi (
    mutasi_id            INT UNSIGNED        NOT NULL AUTO_INCREMENT,
    no_spm               VARCHAR(50)         NOT NULL UNIQUE,
    cc_id                VARCHAR(20)         NULL,
    kru_id               VARCHAR(20)         NOT NULL,
    kapal_id             VARCHAR(20)         NOT NULL,
    posisi_id            SMALLINT UNSIGNED   NOT NULL,
    tanggal_input        DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    tanggal_mutasi       DATE                NOT NULL,
    diterbitkan_oleh     BIGINT UNSIGNED     NOT NULL,
    posisi_penandatangan VARCHAR(100)        NULL,
    status_onoff_mutasi  ENUM('On Signing','Off Signing','Selesai','Dibatalkan') NOT NULL DEFAULT 'On Signing',
    catatan              TEXT                NULL,
    created_at           TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at           TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (mutasi_id),
    KEY idx_mut_kru (kru_id),
    KEY idx_mut_kapal (kapal_id),
    KEY idx_mut_cc (cc_id),
    KEY idx_mut_status (status_onoff_mutasi),
    CONSTRAINT fk_mut_cc       FOREIGN KEY (cc_id)            REFERENCES crew_change (cc_id) ON DELETE SET NULL,
    CONSTRAINT fk_mut_kru      FOREIGN KEY (kru_id)           REFERENCES kru (kru_id),
    CONSTRAINT fk_mut_kapal    FOREIGN KEY (kapal_id)         REFERENCES kapal (kapal_id),
    CONSTRAINT fk_mut_posisi   FOREIGN KEY (posisi_id)        REFERENCES posisi (posisi_id),
    CONSTRAINT fk_mut_penerbit FOREIGN KEY (diterbitkan_oleh) REFERENCES users (id)
) ENGINE=InnoDB COMMENT='Surat Perintah Mutasi (SPM) yang diterbitkan Crewing Executive';

-- 11. CALLING KRU
CREATE TABLE IF NOT EXISTS calling_kru (
    calling_id             INT UNSIGNED        NOT NULL AUTO_INCREMENT,
    mutasi_id              INT UNSIGNED        NOT NULL,
    kru_id                 VARCHAR(20)         NOT NULL,
    status_calling         ENUM('Belum Dihubungi','Menunggu Respon','Dikonfirmasi','Tidak Dapat Dihubungi','Dibatalkan') NOT NULL DEFAULT 'Belum Dihubungi',
    urgensi                ENUM('h1','h2','h3','minggu_ini','normal') NOT NULL DEFAULT 'normal',
    tgl_terakhir_dihubungi DATETIME            NULL,
    pesan_template         VARCHAR(50)         NULL,
    pesan_custom           TEXT                NULL,
    no_wa                  VARCHAR(20)         NOT NULL,
    dipanggil_oleh         BIGINT UNSIGNED     NOT NULL,
    catatan                TEXT                NULL,
    created_at             TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at             TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (calling_id),
    KEY idx_call_kru (kru_id),
    KEY idx_call_mutasi (mutasi_id),
    CONSTRAINT fk_call_mutasi FOREIGN KEY (mutasi_id)      REFERENCES riwayat_mutasi (mutasi_id),
    CONSTRAINT fk_call_kru    FOREIGN KEY (kru_id)         REFERENCES kru (kru_id),
    CONSTRAINT fk_call_exec   FOREIGN KEY (dipanggil_oleh) REFERENCES users (id)
) ENGINE=InnoDB COMMENT='Log pemanggilan kru via WhatsApp oleh Crewing Executive';

-- 12. WISHLIST REJOIN
CREATE TABLE IF NOT EXISTS wishlist_rejoin (
    rejoin_id       INT UNSIGNED        NOT NULL AUTO_INCREMENT,
    kru_id          VARCHAR(20)         NULL,
    nama_lengkap    VARCHAR(150)        NOT NULL,
    no_ijazah       VARCHAR(100)        NULL,
    posisi_terakhir VARCHAR(100)        NULL,
    no_hp           VARCHAR(20)         NULL,
    email           VARCHAR(150)        NULL,
    kapal_terakhir  VARCHAR(100)        NULL,
    tgl_daftar      DATE                NOT NULL,
    status_rejoin   ENUM('Menunggu','Dipertimbangkan','Diterima','Ditolak') NOT NULL DEFAULT 'Menunggu',
    catatan         TEXT                NULL,
    PRIMARY KEY (rejoin_id),
    KEY idx_rejoin_kru (kru_id),
    CONSTRAINT fk_rejoin_kru FOREIGN KEY (kru_id) REFERENCES kru (kru_id) ON DELETE SET NULL
) ENGINE=InnoDB COMMENT='Daftar kru yang ingin bergabung kembali';

-- 13. LOG AKTIVITAS
CREATE TABLE IF NOT EXISTS log_aktivitas (
    log_id       BIGINT UNSIGNED     NOT NULL AUTO_INCREMENT,
    user_id      BIGINT UNSIGNED     NOT NULL,
    aksi         VARCHAR(100)        NOT NULL,
    modul        VARCHAR(50)         NOT NULL,
    referensi_id VARCHAR(50)         NULL,
    deskripsi    TEXT                NULL,
    ip_address   VARCHAR(45)         NULL,
    created_at   TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (log_id),
    KEY idx_log_user (user_id),
    KEY idx_log_aksi (aksi),
    KEY idx_log_modul (modul),
    CONSTRAINT fk_log_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB COMMENT='Log aktivitas seluruh pengguna sistem';

-- 14. NOTIFIKASI WEB (Semua Role)
CREATE TABLE IF NOT EXISTS notifikasi (
    notifikasi_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id       BIGINT UNSIGNED NOT NULL,
    judul         VARCHAR(150)    NOT NULL,
    pesan         TEXT            NOT NULL,
    kategori      ENUM('plotting','mutasi','onboard','calling','dokumen','akun','sistem') NOT NULL DEFAULT 'sistem',
    tautan        VARCHAR(255)    NULL,
    is_read       TINYINT(1)      NOT NULL DEFAULT 0,
    read_at       TIMESTAMP       NULL,
    created_at    TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (notifikasi_id),
    KEY idx_notif_user_read (user_id, is_read),
    KEY idx_notif_created (created_at),
    CONSTRAINT fk_notif_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB COMMENT='Notifikasi web untuk seluruh 6 role pengguna';
