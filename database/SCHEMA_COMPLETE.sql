-- ================================================================
-- SMART ECOTOURISM PLATFORM
-- SKEMA DATABASE LENGKAP DENGAN RELASI 1:N, N:1, M:N
-- ================================================================
-- Bahasa: Indonesia
-- Database: smart_ecotourism
-- Encoding: UTF8MB4
-- Versi: 1.0
-- Tanggal: Desember 2025
-- ================================================================

-- Drop existing database (opsional)
-- DROP DATABASE IF EXISTS smart_ecotourism;

-- Create database
CREATE DATABASE IF NOT EXISTS smart_ecotourism
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE smart_ecotourism;

-- Set session variables
SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;
SET sql_mode = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

-- Disable foreign key checks during creation
SET FOREIGN_KEY_CHECKS = 0;

-- ================================================================
-- TABLE 1: pengguna
-- HUB SENTRAL - Basis data pengguna dengan RBAC
-- ================================================================
-- RELASI KELUAR:
--   1:N ke tur_virtual (melalui pivot user_tur_virtual) - M:N
--   1:N ke event_wisata (sebagai pemangku_kepentingan)
--   1:N ke aktivitas_konservasi (sebagai pemangku_kepentingan)
--   1:N ke peserta_event (melalui pivot peserta_event)
--   1:N ke relawan (melalui pivot relawan)
--   1:N ke konten_edukasi (sebagai dikirim_oleh_id dan divalidasi_oleh_id)
--   1:N ke laporan_lingkungan (sebagai pemangku_kepentingan)
-- ================================================================

CREATE TABLE pengguna (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  peran JSON,
  email_terverifikasi_pada TIMESTAMP NULL DEFAULT NULL,
  password VARCHAR(255) NOT NULL,
  ingat_token VARCHAR(100) NULL DEFAULT NULL,
  telepon VARCHAR(20) NULL DEFAULT NULL,
  alamat TEXT NULL DEFAULT NULL,
  avatar VARCHAR(255) NULL DEFAULT NULL,
  google_id VARCHAR(255) NULL DEFAULT NULL,
  dibuat_pada TIMESTAMP NULL DEFAULT NULL,
  diperbarui_pada TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY email (email),
  UNIQUE KEY google_id (google_id),
  KEY idx_dibuat_pada (dibuat_pada),
  KEY idx_peran (peran(100))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- TABLE 2: destinasi
-- HUB SENTRAL - Destinasi wisata utama
-- ================================================================
-- RELASI KELUAR (1:N):
--   1 destinasi memiliki banyak aset
--   1 destinasi memiliki banyak tur_virtual
--   1 destinasi memiliki banyak event_wisata
--   1 destinasi memiliki banyak aktivitas_konservasi
--   1 destinasi memiliki banyak konten_edukasi
--   1 destinasi memiliki banyak laporan_lingkungan
-- ================================================================

CREATE TABLE destinasi (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL,
  deskripsi LONGTEXT NOT NULL,
  deskripsi_lengkap LONGTEXT NULL DEFAULT NULL,
  lokasi VARCHAR(255) NULL DEFAULT NULL,
  lintang DECIMAL(10, 8) NOT NULL,
  bujur DECIMAL(11, 8) NOT NULL,
  gambar_utama VARCHAR(255) NULL DEFAULT NULL,
  galeri JSON NULL DEFAULT NULL,
  status VARCHAR(50) NOT NULL DEFAULT 'aktif',
  jumlah_tampilan INT UNSIGNED NOT NULL DEFAULT 0,
  dibuat_pada TIMESTAMP NULL DEFAULT NULL,
  diperbarui_pada TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY slug (slug),
  KEY idx_status (status),
  KEY idx_lokasi (lokasi),
  KEY idx_dibuat_pada (dibuat_pada),
  KEY idx_koordinat (lintang, bujur)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- TABLE 3: aset
-- RELASI N:1: Banyak aset -> Satu destinasi
-- File digital untuk destinasi (3D models, panorama 360, texture, audio)
-- ================================================================

CREATE TABLE aset (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  destinasi_id BIGINT UNSIGNED NOT NULL,
  nama VARCHAR(255) NOT NULL,
  tipe VARCHAR(100) NOT NULL,
  path_file VARCHAR(255) NOT NULL,
  tipe_file VARCHAR(100) NULL DEFAULT NULL,
  ukuran_file INT UNSIGNED NULL DEFAULT NULL,
  deskripsi LONGTEXT NULL DEFAULT NULL,
  metadata JSON NULL DEFAULT NULL,
  dibuat_pada TIMESTAMP NULL DEFAULT NULL,
  diperbarui_pada TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (id),
  KEY destinasi_id (destinasi_id),
  KEY idx_tipe (tipe),
  CONSTRAINT fk_aset_destinasi_id FOREIGN KEY (destinasi_id) 
    REFERENCES destinasi (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- TABLE 4: tur_virtual
-- RELASI N:1: Banyak tur -> Satu destinasi
--         1:N: Satu tur -> Banyak hotspot
--        M:N: Banyak pengguna -> Banyak tur (via user_tur_virtual)
-- Tur virtual 3D interaktif untuk setiap destinasi
-- ================================================================

CREATE TABLE tur_virtual (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  destinasi_id BIGINT UNSIGNED NOT NULL,
  nama VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL,
  deskripsi LONGTEXT NOT NULL,
  gambar_utama VARCHAR(255) NULL DEFAULT NULL,
  durasi INT UNSIGNED DEFAULT 0,
  tingkat_kesulitan VARCHAR(50) NOT NULL DEFAULT 'mudah',
  status VARCHAR(50) NOT NULL DEFAULT 'aktif',
  jumlah_penyelesai INT UNSIGNED NOT NULL DEFAULT 0,
  dibuat_pada TIMESTAMP NULL DEFAULT NULL,
  diperbarui_pada TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY slug (slug),
  KEY destinasi_id (destinasi_id),
  KEY idx_status (status),
  CONSTRAINT fk_tur_virtual_destinasi_id FOREIGN KEY (destinasi_id) 
    REFERENCES destinasi (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- TABLE 5: hotspot_tur
-- RELASI N:1: Banyak hotspot -> Satu tur_virtual
-- Hotspot interaktif (interactive points) dalam tur virtual 3D
-- ================================================================

CREATE TABLE hotspot_tur (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  tur_virtual_id BIGINT UNSIGNED NOT NULL,
  nama VARCHAR(255) NOT NULL,
  nomor_urutan INT UNSIGNED NOT NULL DEFAULT 0,
  deskripsi LONGTEXT NOT NULL,
  gambar_panorama VARCHAR(255) NOT NULL,
  posisi_x DECIMAL(10, 2) NULL DEFAULT NULL,
  posisi_y DECIMAL(10, 2) NULL DEFAULT NULL,
  posisi_z DECIMAL(10, 2) NULL DEFAULT NULL,
  hotspot JSON NULL DEFAULT NULL,
  panduan_audio LONGTEXT NULL DEFAULT NULL,
  dibuat_pada TIMESTAMP NULL DEFAULT NULL,
  diperbarui_pada TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (id),
  KEY tur_virtual_id (tur_virtual_id),
  KEY idx_urutan (nomor_urutan),
  CONSTRAINT fk_hotspot_tur_tur_virtual_id FOREIGN KEY (tur_virtual_id) 
    REFERENCES tur_virtual (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- TABLE 6: user_tur_virtual
-- RELASI M:N (PIVOT TABLE): Pengguna <-> Tur Virtual
-- Melacak progress pengguna dalam menyelesaikan tur virtual
-- ================================================================
-- CONTOH DATA:
-- User 1 menyelesaikan Tur A (70%), Tur B (100%), Tur C (30%)
-- Tur A diselesaikan oleh User 1, 2, 3, 4
-- ================================================================

CREATE TABLE user_tur_virtual (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  pengguna_id BIGINT UNSIGNED NOT NULL,
  tur_virtual_id BIGINT UNSIGNED NOT NULL,
  persentase_selesai INT UNSIGNED NOT NULL DEFAULT 0,
  posisi_terakhir JSON NULL DEFAULT NULL,
  jam_digunakan INT UNSIGNED NOT NULL DEFAULT 0,
  dibuat_pada TIMESTAMP NULL DEFAULT NULL,
  diperbarui_pada TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY unique_user_tur (pengguna_id, tur_virtual_id),
  KEY pengguna_id (pengguna_id),
  KEY tur_virtual_id (tur_virtual_id),
  CONSTRAINT fk_user_tur_virtual_pengguna_id FOREIGN KEY (pengguna_id) 
    REFERENCES pengguna (id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_user_tur_virtual_tur_virtual_id FOREIGN KEY (tur_virtual_id) 
    REFERENCES tur_virtual (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- TABLE 7: konten_edukasi
-- RELASI N:1: Banyak konten -> Satu destinasi (opsional)
--         N:1: Banyak konten -> Satu pengguna (dikirim_oleh)
--         N:1: Banyak konten -> Satu pengguna (divalidasi_oleh)
-- Konten edukatif dengan workflow validasi
-- ================================================================

CREATE TABLE konten_edukasi (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  destinasi_id BIGINT UNSIGNED NULL DEFAULT NULL,
  judul VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL,
  tipe VARCHAR(100) NULL DEFAULT NULL,
  konten LONGTEXT NULL DEFAULT NULL,
  url_video VARCHAR(500) NULL DEFAULT NULL,
  url_jurnal VARCHAR(500) NULL DEFAULT NULL,
  gambar_utama VARCHAR(255) NULL DEFAULT NULL,
  media JSON NULL DEFAULT NULL,
  status VARCHAR(50) NOT NULL DEFAULT 'draft',
  jumlah_tampilan INT UNSIGNED NOT NULL DEFAULT 0,
  dikirim_oleh_id BIGINT UNSIGNED NULL DEFAULT NULL,
  divalidasi_oleh_id BIGINT UNSIGNED NULL DEFAULT NULL,
  status_validasi VARCHAR(50) NOT NULL DEFAULT 'menunggu',
  catatan_validasi LONGTEXT NULL DEFAULT NULL,
  divalidasi_pada TIMESTAMP NULL DEFAULT NULL,
  dibuat_pada TIMESTAMP NULL DEFAULT NULL,
  diperbarui_pada TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY slug (slug),
  KEY destinasi_id (destinasi_id),
  KEY dikirim_oleh_id (dikirim_oleh_id),
  KEY divalidasi_oleh_id (divalidasi_oleh_id),
  KEY idx_status (status),
  KEY idx_status_validasi (status_validasi),
  CONSTRAINT fk_konten_edukasi_destinasi_id FOREIGN KEY (destinasi_id) 
    REFERENCES destinasi (id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_konten_edukasi_dikirim_oleh_id FOREIGN KEY (dikirim_oleh_id) 
    REFERENCES pengguna (id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_konten_edukasi_divalidasi_oleh_id FOREIGN KEY (divalidasi_oleh_id) 
    REFERENCES pengguna (id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- TABLE 8: event_wisata
-- RELASI N:1: Banyak event -> Satu destinasi
--         N:1: Banyak event -> Satu pengguna (pemangku_kepentingan)
--         1:N: Satu event -> Banyak peserta_event
--        M:N: Banyak pengguna -> Banyak event (via peserta_event)
-- Event wisata yang diselenggarakan oleh stakeholder
-- ================================================================

CREATE TABLE event_wisata (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  destinasi_id BIGINT UNSIGNED NOT NULL,
  pemangku_kepentingan_id BIGINT UNSIGNED NOT NULL,
  judul VARCHAR(255) NOT NULL,
  deskripsi LONGTEXT NOT NULL,
  tanggal_mulai DATETIME NOT NULL,
  tanggal_selesai DATETIME NOT NULL,
  lokasi VARCHAR(255) NULL DEFAULT NULL,
  status VARCHAR(100) NOT NULL DEFAULT 'perencanaan',
  peserta_diharapkan INT UNSIGNED NULL DEFAULT NULL,
  peserta_sebenarnya INT UNSIGNED NOT NULL DEFAULT 0,
  hasil_akhir LONGTEXT NULL DEFAULT NULL,
  dibuat_pada TIMESTAMP NULL DEFAULT NULL,
  diperbarui_pada TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (id),
  KEY destinasi_id (destinasi_id),
  KEY pemangku_kepentingan_id (pemangku_kepentingan_id),
  KEY idx_status (status),
  KEY idx_tanggal (tanggal_mulai, tanggal_selesai),
  CONSTRAINT fk_event_wisata_destinasi_id FOREIGN KEY (destinasi_id) 
    REFERENCES destinasi (id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_event_wisata_pemangku_kepentingan_id FOREIGN KEY (pemangku_kepentingan_id) 
    REFERENCES pengguna (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- TABLE 9: peserta_event
-- RELASI M:N (PIVOT TABLE): Pengguna <-> Event Wisata
-- Melacak peserta yang mengikuti event wisata
-- ================================================================
-- CONTOH DATA:
-- User 1 mengikuti Event A, B, C
-- Event A diikuti oleh User 1, 2, 3, 4
-- ================================================================

CREATE TABLE peserta_event (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  pengguna_id BIGINT UNSIGNED NOT NULL,
  event_wisata_id BIGINT UNSIGNED NOT NULL,
  status VARCHAR(100) NOT NULL DEFAULT 'menunggu',
  terdaftar_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  verifikasi_kehadiran TIMESTAMP NULL DEFAULT NULL,
  dibuat_pada TIMESTAMP NULL DEFAULT NULL,
  diperbarui_pada TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY unique_peserta (pengguna_id, event_wisata_id),
  KEY pengguna_id (pengguna_id),
  KEY event_wisata_id (event_wisata_id),
  KEY idx_status (status),
  CONSTRAINT fk_peserta_event_pengguna_id FOREIGN KEY (pengguna_id) 
    REFERENCES pengguna (id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_peserta_event_event_wisata_id FOREIGN KEY (event_wisata_id) 
    REFERENCES event_wisata (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- TABLE 10: aktivitas_konservasi
-- RELASI N:1: Banyak aktivitas -> Satu destinasi
--         N:1: Banyak aktivitas -> Satu pengguna (pemangku_kepentingan)
--         1:N: Satu aktivitas -> Banyak relawan
--        M:N: Banyak pengguna -> Banyak aktivitas (via relawan)
-- Program konservasi lingkungan dengan relawan
-- ================================================================

CREATE TABLE aktivitas_konservasi (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  destinasi_id BIGINT UNSIGNED NOT NULL,
  pemangku_kepentingan_id BIGINT UNSIGNED NOT NULL,
  judul VARCHAR(255) NOT NULL,
  deskripsi LONGTEXT NOT NULL,
  kategori VARCHAR(100) NOT NULL DEFAULT 'lainnya',
  status VARCHAR(100) NOT NULL DEFAULT 'direncanakan',
  tanggal_mulai DATETIME NOT NULL,
  tanggal_selesai DATETIME NULL DEFAULT NULL,
  jumlah_relawan INT UNSIGNED NOT NULL DEFAULT 0,
  hasil_akhir LONGTEXT NULL DEFAULT NULL,
  gambar VARCHAR(255) NULL DEFAULT NULL,
  dibuat_pada TIMESTAMP NULL DEFAULT NULL,
  diperbarui_pada TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (id),
  KEY destinasi_id (destinasi_id),
  KEY pemangku_kepentingan_id (pemangku_kepentingan_id),
  KEY idx_kategori (kategori),
  KEY idx_status (status),
  CONSTRAINT fk_aktivitas_konservasi_destinasi_id FOREIGN KEY (destinasi_id) 
    REFERENCES destinasi (id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_aktivitas_konservasi_pemangku_kepentingan_id FOREIGN KEY (pemangku_kepentingan_id) 
    REFERENCES pengguna (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- TABLE 11: relawan
-- RELASI M:N (PIVOT TABLE): Pengguna <-> Aktivitas Konservasi
-- Melacak relawan dalam aktivitas konservasi
-- ================================================================
-- CONTOH DATA:
-- User 1 menjadi relawan di Aktivitas A, B
-- Aktivitas A memiliki relawan User 1, 2, 3, 4
-- ================================================================

CREATE TABLE relawan (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  pengguna_id BIGINT UNSIGNED NOT NULL,
  aktivitas_konservasi_id BIGINT UNSIGNED NOT NULL,
  status VARCHAR(100) NOT NULL DEFAULT 'menunggu',
  motivasi LONGTEXT NULL DEFAULT NULL,
  jam_dikontribusikan INT UNSIGNED NOT NULL DEFAULT 0,
  catatan_dampak LONGTEXT NULL DEFAULT NULL,
  dibuat_pada TIMESTAMP NULL DEFAULT NULL,
  diperbarui_pada TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY unique_relawan (pengguna_id, aktivitas_konservasi_id),
  KEY pengguna_id (pengguna_id),
  KEY aktivitas_konservasi_id (aktivitas_konservasi_id),
  KEY idx_status (status),
  CONSTRAINT fk_relawan_pengguna_id FOREIGN KEY (pengguna_id) 
    REFERENCES pengguna (id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_relawan_aktivitas_konservasi_id FOREIGN KEY (aktivitas_konservasi_id) 
    REFERENCES aktivitas_konservasi (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- TABLE 12: laporan_lingkungan
-- RELASI N:1: Banyak laporan -> Satu destinasi
--         N:1: Banyak laporan -> Satu pengguna (pemangku_kepentingan)
-- Laporan monitoring lingkungan
-- ================================================================

CREATE TABLE laporan_lingkungan (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  destinasi_id BIGINT UNSIGNED NOT NULL,
  pemangku_kepentingan_id BIGINT UNSIGNED NOT NULL,
  tipe_laporan VARCHAR(100) NOT NULL DEFAULT 'lainnya',
  deskripsi LONGTEXT NOT NULL,
  dampak LONGTEXT NULL DEFAULT NULL,
  tingkat_keparahan VARCHAR(100) NOT NULL DEFAULT 'sedang',
  status VARCHAR(100) NOT NULL DEFAULT 'dilaporkan',
  gambar VARCHAR(255) NULL DEFAULT NULL,
  dilaporkan_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  diselesaikan_pada DATETIME NULL DEFAULT NULL,
  tindakan_dilakukan LONGTEXT NULL DEFAULT NULL,
  dibuat_pada TIMESTAMP NULL DEFAULT NULL,
  diperbarui_pada TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (id),
  KEY destinasi_id (destinasi_id),
  KEY pemangku_kepentingan_id (pemangku_kepentingan_id),
  KEY idx_status (status),
  KEY idx_tingkat_keparahan (tingkat_keparahan),
  CONSTRAINT fk_laporan_lingkungan_destinasi_id FOREIGN KEY (destinasi_id) 
    REFERENCES destinasi (id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_laporan_lingkungan_pemangku_kepentingan_id FOREIGN KEY (pemangku_kepentingan_id) 
    REFERENCES pengguna (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- LARAVEL FRAMEWORK TABLES (Opsional)
-- ================================================================

-- ================================================================
-- TABLE: password_reset_tokens
-- ================================================================

CREATE TABLE password_reset_tokens (
  email VARCHAR(255) NOT NULL,
  token VARCHAR(255) NOT NULL,
  dibuat_pada TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (email),
  KEY token (token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- TABLE: sessions
-- ================================================================

CREATE TABLE sessions (
  id VARCHAR(255) NOT NULL,
  pengguna_id BIGINT UNSIGNED NULL DEFAULT NULL,
  ip_address VARCHAR(45) NULL DEFAULT NULL,
  user_agent LONGTEXT NULL DEFAULT NULL,
  payload LONGTEXT NOT NULL,
  last_activity INT NOT NULL,
  PRIMARY KEY (id),
  KEY pengguna_id (pengguna_id),
  KEY last_activity (last_activity)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- TABLE: personal_access_tokens
-- ================================================================

CREATE TABLE personal_access_tokens (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  tokenable_type VARCHAR(255) NOT NULL,
  tokenable_id BIGINT UNSIGNED NOT NULL,
  name VARCHAR(255) NOT NULL,
  token VARCHAR(64) NOT NULL,
  abilities LONGTEXT NULL DEFAULT NULL,
  last_used_at TIMESTAMP NULL DEFAULT NULL,
  expires_at TIMESTAMP NULL DEFAULT NULL,
  dibuat_pada TIMESTAMP NULL DEFAULT NULL,
  diperbarui_pada TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY token (token),
  KEY tokenable_type_tokenable_id (tokenable_type, tokenable_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- TABLE: cache
-- ================================================================

CREATE TABLE cache (
  `key` VARCHAR(255) NOT NULL,
  value LONGTEXT NOT NULL,
  expiration INT NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- TABLE: cache_locks
-- ================================================================

CREATE TABLE cache_locks (
  `key` VARCHAR(255) NOT NULL,
  owner VARCHAR(255) NOT NULL,
  expiration INT NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- TABLE: jobs
-- ================================================================

CREATE TABLE jobs (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  queue VARCHAR(255) NOT NULL,
  payload LONGTEXT NOT NULL,
  exceptions LONGTEXT NULL DEFAULT NULL,
  failed_at TIMESTAMP NULL DEFAULT NULL,
  dibuat_pada TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (id),
  KEY queue (queue)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- TABLE: job_batches
-- ================================================================

CREATE TABLE job_batches (
  id VARCHAR(255) NOT NULL,
  name VARCHAR(255) NOT NULL,
  total_jobs INT NOT NULL,
  pending_jobs INT NOT NULL,
  failed_jobs INT NOT NULL,
  failed_job_ids LONGTEXT NOT NULL,
  options MEDIUMTEXT NULL DEFAULT NULL,
  cancelled_at TIMESTAMP NULL DEFAULT NULL,
  created_at INT NOT NULL,
  finished_at INT NULL DEFAULT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- DATABASE VIEWS (Opsional)
-- ================================================================

-- View 1: Statistik Destinasi
CREATE OR REPLACE VIEW vw_destinasi_stats AS
SELECT 
  d.id,
  d.nama,
  d.lokasi,
  COUNT(DISTINCT a.id) as total_aset,
  COUNT(DISTINCT vt.id) as total_tur,
  COUNT(DISTINCT ew.id) as total_event,
  COUNT(DISTINCT ak.id) as total_aktivitas,
  COUNT(DISTINCT ke.id) as total_konten,
  COUNT(DISTINCT lr.id) as total_laporan,
  d.jumlah_tampilan,
  d.dibuat_pada
FROM destinasi d
LEFT JOIN aset a ON d.id = a.destinasi_id
LEFT JOIN tur_virtual vt ON d.id = vt.destinasi_id
LEFT JOIN event_wisata ew ON d.id = ew.destinasi_id
LEFT JOIN aktivitas_konservasi ak ON d.id = ak.destinasi_id
LEFT JOIN konten_edukasi ke ON d.id = ke.destinasi_id
LEFT JOIN laporan_lingkungan lr ON d.id = lr.destinasi_id
GROUP BY d.id;

-- View 2: Statistik Pengguna
CREATE OR REPLACE VIEW vw_pengguna_stats AS
SELECT 
  p.id,
  p.nama,
  p.email,
  p.peran,
  COUNT(DISTINCT utv.tur_virtual_id) as tur_diselesaikan,
  COUNT(DISTINCT pe.event_wisata_id) as event_diikuti,
  COUNT(DISTINCT r.aktivitas_konservasi_id) as aktivitas_volunteer,
  COALESCE(SUM(r.jam_dikontribusikan), 0) as total_jam_volunteer,
  COUNT(DISTINCT ke_dikirim.id) as konten_dikirim,
  COUNT(DISTINCT ke_validasi.id) as konten_divalidasi,
  p.dibuat_pada
FROM pengguna p
LEFT JOIN user_tur_virtual utv ON p.id = utv.pengguna_id
LEFT JOIN peserta_event pe ON p.id = pe.pengguna_id
LEFT JOIN relawan r ON p.id = r.pengguna_id
LEFT JOIN konten_edukasi ke_dikirim ON p.id = ke_dikirim.dikirim_oleh_id
LEFT JOIN konten_edukasi ke_validasi ON p.id = ke_validasi.divalidasi_oleh_id
GROUP BY p.id;

-- View 3: Statistik Tur Virtual
CREATE OR REPLACE VIEW vw_tur_virtual_stats AS
SELECT 
  vt.id,
  vt.nama,
  d.nama as destinasi,
  COUNT(DISTINCT ht.id) as total_hotspot,
  COUNT(DISTINCT utv.pengguna_id) as total_pengguna_selesai,
  ROUND(AVG(utv.persentase_selesai), 2) as rata_persentase_selesai,
  ROUND(AVG(utv.jam_digunakan), 2) as rata_jam_digunakan,
  vt.jumlah_penyelesai,
  vt.durasi,
  vt.tingkat_kesulitan,
  vt.status,
  vt.dibuat_pada
FROM tur_virtual vt
JOIN destinasi d ON vt.destinasi_id = d.id
LEFT JOIN hotspot_tur ht ON vt.id = ht.tur_virtual_id
LEFT JOIN user_tur_virtual utv ON vt.id = utv.tur_virtual_id
GROUP BY vt.id;

-- View 4: Statistik Event Wisata
CREATE OR REPLACE VIEW vw_event_wisata_stats AS
SELECT 
  ew.id,
  ew.judul,
  d.nama as destinasi,
  p.nama as penyelenggara,
  COUNT(DISTINCT pe.pengguna_id) as total_peserta,
  ew.peserta_diharapkan,
  ew.peserta_sebenarnya,
  ew.status,
  ew.tanggal_mulai,
  ew.tanggal_selesai,
  DATEDIFF(ew.tanggal_selesai, ew.tanggal_mulai) as durasi_hari,
  ew.dibuat_pada
FROM event_wisata ew
JOIN destinasi d ON ew.destinasi_id = d.id
JOIN pengguna p ON ew.pemangku_kepentingan_id = p.id
LEFT JOIN peserta_event pe ON ew.id = pe.event_wisata_id
GROUP BY ew.id;

-- View 5: Statistik Aktivitas Konservasi
CREATE OR REPLACE VIEW vw_aktivitas_konservasi_stats AS
SELECT 
  ak.id,
  ak.judul,
  d.nama as destinasi,
  p.nama as penyelenggara,
  ak.kategori,
  COUNT(DISTINCT r.pengguna_id) as total_relawan,
  ak.jumlah_relawan,
  COALESCE(SUM(r.jam_dikontribusikan), 0) as total_jam_kontribusi,
  ak.status,
  ak.tanggal_mulai,
  ak.tanggal_selesai,
  DATEDIFF(ak.tanggal_selesai, ak.tanggal_mulai) as durasi_hari,
  ak.dibuat_pada
FROM aktivitas_konservasi ak
JOIN destinasi d ON ak.destinasi_id = d.id
JOIN pengguna p ON ak.pemangku_kepentingan_id = p.id
LEFT JOIN relawan r ON ak.id = r.aktivitas_konservasi_id
GROUP BY ak.id;

-- ================================================================
-- ENABLE FOREIGN KEY CHECKS
-- ================================================================

SET FOREIGN_KEY_CHECKS = 1;

-- ================================================================
-- SUMMARY RELASI DATABASE
-- ================================================================

-- RELASI 1:N (SATU KE BANYAK) - 9 RELASI:
-- 1. destinasi --1:N--> aset
-- 2. destinasi --1:N--> tur_virtual
-- 3. destinasi --1:N--> event_wisata
-- 4. destinasi --1:N--> aktivitas_konservasi
-- 5. destinasi --1:N--> konten_edukasi
-- 6. destinasi --1:N--> laporan_lingkungan
-- 7. tur_virtual --1:N--> hotspot_tur
-- 8. event_wisata --1:N--> peserta_event
-- 9. aktivitas_konservasi --1:N--> relawan

-- RELASI N:1 (BANYAK KE SATU) - 15 RELASI:
-- 1. aset --N:1--> destinasi
-- 2. tur_virtual --N:1--> destinasi
-- 3. hotspot_tur --N:1--> tur_virtual
-- 4. konten_edukasi --N:1--> destinasi
-- 5. konten_edukasi --N:1--> pengguna (dikirim_oleh_id)
-- 6. konten_edukasi --N:1--> pengguna (divalidasi_oleh_id)
-- 7. event_wisata --N:1--> destinasi
-- 8. event_wisata --N:1--> pengguna (pemangku_kepentingan)
-- 9. peserta_event --N:1--> pengguna
-- 10. peserta_event --N:1--> event_wisata
-- 11. aktivitas_konservasi --N:1--> destinasi
-- 12. aktivitas_konservasi --N:1--> pengguna (pemangku_kepentingan)
-- 13. relawan --N:1--> pengguna
-- 14. relawan --N:1--> aktivitas_konservasi
-- 15. laporan_lingkungan --N:1--> destinasi
-- 16. laporan_lingkungan --N:1--> pengguna (pemangku_kepentingan)

-- RELASI M:N (BANYAK KE BANYAK VIA PIVOT) - 3 RELASI:
-- 1. pengguna --M:N--> tur_virtual (via user_tur_virtual)
--    CONTOH: User 1 menyelesaikan Tur A (70%), Tur B (100%), Tur C (30%)
--            Tur A diselesaikan oleh User 1, 2, 3, 4
--
-- 2. pengguna --M:N--> event_wisata (via peserta_event)
--    CONTOH: User 1 mengikuti Event A, B, C
--            Event A diikuti oleh User 1, 2, 3, 4
--
-- 3. pengguna --M:N--> aktivitas_konservasi (via relawan)
--    CONTOH: User 1 menjadi relawan di Aktivitas A, B
--            Aktivitas A memiliki relawan User 1, 2, 3, 4

-- ================================================================
-- TOTAL TABEL: 20 (12 core + 5 laravel framework + 3 views)
-- ================================================================
