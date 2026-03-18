-- ================================================================
-- SMART ECOTOURISM PLATFORM
-- SKEMA DATABASE LENGKAP DENGAN RELASI 1:N, N:1, M:N
-- ================================================================
-- Bahasa: Indonesia
-- Database: smart_ecotourism
-- Encoding: UTF8MB4
-- Versi: 1.0
-- ================================================================

-- ================================================================
-- TABEL 1: pengguna (Basis data pengguna)
-- ================================================================
-- RELASI KELUAR:
--   1:N ke tur_virtual (melalui pivot user_tur_virtual)
--   1:N ke event_wisata (sebagai penyelenggara)
--   1:N ke aktivitas_konservasi (sebagai penyelenggara)
--   1:N ke peserta_event
--   1:N ke relawan
--   1:N ke konten_edukasi (dikirim/divalidasi)
--   1:N ke laporan_lingkungan
-- ================================================================

CREATE TABLE pengguna (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  nama VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  peran JSON,                          -- JSON array: ["wisatawan", "admin", "pemangkuKepentingan"]
  password VARCHAR(255) NOT NULL,
  telepon VARCHAR(20),
  alamat TEXT,
  avatar VARCHAR(255),
  google_id VARCHAR(255),
  email_terverifikasi_pada TIMESTAMP NULL,
  ingat_token VARCHAR(100),
  dibuat_pada TIMESTAMP,
  diperbarui_pada TIMESTAMP
);

-- ================================================================
-- TABEL 2: destinasi (Destinasi wisata utama)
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
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  nama VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  deskripsi LONGTEXT NOT NULL,
  deskripsi_lengkap LONGTEXT,
  lokasi VARCHAR(255),
  lintang DECIMAL(10, 8) NOT NULL,    -- Koordinat lintang
  bujur DECIMAL(11, 8) NOT NULL,      -- Koordinat bujur
  gambar_utama VARCHAR(255),
  galeri JSON,                        -- JSON array untuk multiple images
  status VARCHAR(50) DEFAULT 'aktif', -- aktif/tidak_aktif
  jumlah_tampilan INT DEFAULT 0,
  dibuat_pada TIMESTAMP,
  diperbarui_pada TIMESTAMP
);

-- ================================================================
-- TABEL 3: aset
-- RELASI: N:1 dengan destinasi (Banyak aset -> Satu destinasi)
-- ================================================================
-- Deskripsi: File digital untuk destinasi
-- - model_3d (Model 3D untuk tur virtual)
-- - panorama_360 (Gambar panorama 360 derajat)
-- - texture (Tekstur untuk 3D model)
-- - audio (Panduan audio)

CREATE TABLE aset (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  destinasi_id BIGINT NOT NULL,       -- FK ke destinasi (N:1)
  nama VARCHAR(255) NOT NULL,
  tipe VARCHAR(100) NOT NULL,         -- model_3d, panorama_360, texture, audio
  path_file VARCHAR(255) NOT NULL,
  tipe_file VARCHAR(100),             -- MIME type: image/png, model/gltf+json, dll
  ukuran_file INT,                    -- Ukuran dalam bytes
  deskripsi LONGTEXT,
  metadata JSON,
  dibuat_pada TIMESTAMP,
  diperbarui_pada TIMESTAMP,
  FOREIGN KEY (destinasi_id) REFERENCES destinasi(id) ON DELETE CASCADE,
  KEY idx_tipe (tipe),
  KEY idx_destinasi (destinasi_id)
);

-- ================================================================
-- TABEL 4: tur_virtual
-- RELASI:
--   N:1 dengan destinasi (Banyak tur -> Satu destinasi)
--   1:N dengan hotspot_tur
--   M:N dengan pengguna (via user_tur_virtual pivot table)
-- ================================================================

CREATE TABLE tur_virtual (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  destinasi_id BIGINT NOT NULL,       -- FK ke destinasi (N:1)
  nama VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  deskripsi LONGTEXT NOT NULL,
  gambar_utama VARCHAR(255),
  durasi INT DEFAULT 0,               -- Durasi dalam menit
  tingkat_kesulitan VARCHAR(50) DEFAULT 'mudah', -- mudah/sedang/sulit
  status VARCHAR(50) DEFAULT 'aktif',
  jumlah_penyelesai INT DEFAULT 0,    -- Tracking untuk analytics
  dibuat_pada TIMESTAMP,
  diperbarui_pada TIMESTAMP,
  FOREIGN KEY (destinasi_id) REFERENCES destinasi(id) ON DELETE CASCADE,
  KEY idx_destinasi (destinasi_id),
  KEY idx_slug (slug)
);

-- ================================================================
-- TABEL 5: hotspot_tur (Hotspot interaktif dalam tur virtual)
-- RELASI: N:1 dengan tur_virtual (Banyak hotspot -> Satu tur)
-- ================================================================
-- Hotspot adalah titik interaktif dalam tur virtual 3D
-- Setiap hotspot memiliki panorama gambar 360 derajat

CREATE TABLE hotspot_tur (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  tur_virtual_id BIGINT NOT NULL,     -- FK ke tur_virtual (N:1)
  nama VARCHAR(255) NOT NULL,
  nomor_urutan INT DEFAULT 0,         -- Urutan hotspot dalam tur
  deskripsi LONGTEXT NOT NULL,
  gambar_panorama VARCHAR(255) NOT NULL, -- Path gambar panorama 360
  posisi_x DECIMAL(10, 2),            -- Koordinat 3D
  posisi_y DECIMAL(10, 2),
  posisi_z DECIMAL(10, 2),
  hotspot JSON,                       -- JSON array untuk interactive points
  panduan_audio LONGTEXT,             -- URL atau path panduan audio
  dibuat_pada TIMESTAMP,
  diperbarui_pada TIMESTAMP,
  FOREIGN KEY (tur_virtual_id) REFERENCES tur_virtual(id) ON DELETE CASCADE,
  KEY idx_tur (tur_virtual_id),
  KEY idx_urutan (nomor_urutan)
);

-- ================================================================
-- TABEL PIVOT 6: user_tur_virtual
-- RELASI: M:N antara pengguna dan tur_virtual
-- ================================================================
-- Deskripsi: Melacak progress pengguna dalam menyelesaikan tur virtual
-- 
-- Contoh:
--   User 1 menyelesaikan Tur A (70%), Tur B (100%), Tur C (30%)
--   Tur A diselesaikan oleh User 1, 2, 3, 4, 5
--
-- Ini adalah relasi MANY-TO-MANY (M:N)

CREATE TABLE user_tur_virtual (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  pengguna_id BIGINT NOT NULL,        -- FK ke pengguna
  tur_virtual_id BIGINT NOT NULL,     -- FK ke tur_virtual
  persentase_selesai INT DEFAULT 0,   -- 0-100
  posisi_terakhir JSON,               -- Menyimpan posisi terakhir user
  jam_digunakan INT DEFAULT 0,        -- Total jam untuk tur ini
  dibuat_pada TIMESTAMP,
  diperbarui_pada TIMESTAMP,
  UNIQUE KEY unique_user_tur (pengguna_id, tur_virtual_id),
  FOREIGN KEY (pengguna_id) REFERENCES pengguna(id) ON DELETE CASCADE,
  FOREIGN KEY (tur_virtual_id) REFERENCES tur_virtual(id) ON DELETE CASCADE,
  KEY idx_pengguna (pengguna_id)
);

-- ================================================================
-- TABEL 7: konten_edukasi
-- RELASI:
--   N:1 dengan destinasi
--   N:1 dengan pengguna (dikirim_oleh)
--   N:1 dengan pengguna (divalidasi_oleh)
-- ================================================================
-- Konten edukatif dengan workflow validasi
-- Tipe: artikel, video, jurnal, infografis

CREATE TABLE konten_edukasi (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  destinasi_id BIGINT,                -- FK ke destinasi (N:1) - Opsional
  judul VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  tipe VARCHAR(100),                  -- artikel, video, jurnal, infografis
  konten LONGTEXT,
  url_video VARCHAR(500),             -- Link YouTube/Vimeo
  url_jurnal VARCHAR(500),
  gambar_utama VARCHAR(255),
  media JSON,                         -- Array file media tambahan
  status VARCHAR(50) DEFAULT 'draft', -- draft/published
  jumlah_tampilan INT DEFAULT 0,
  dikirim_oleh_id BIGINT,             -- FK ke pengguna (N:1)
  divalidasi_oleh_id BIGINT,          -- FK ke pengguna (N:1)
  status_validasi VARCHAR(50) DEFAULT 'menunggu', -- menunggu/disetujui/ditolak
  catatan_validasi LONGTEXT,
  divalidasi_pada TIMESTAMP NULL,
  dibuat_pada TIMESTAMP,
  diperbarui_pada TIMESTAMP,
  FOREIGN KEY (destinasi_id) REFERENCES destinasi(id) ON DELETE SET NULL,
  FOREIGN KEY (dikirim_oleh_id) REFERENCES pengguna(id) ON DELETE SET NULL,
  FOREIGN KEY (divalidasi_oleh_id) REFERENCES pengguna(id) ON DELETE SET NULL,
  KEY idx_slug (slug),
  KEY idx_status (status)
);

-- ================================================================
-- TABEL 8: event_wisata
-- RELASI:
--   N:1 dengan destinasi
--   N:1 dengan pengguna (sebagai penyelenggara/stakeholder)
--   1:N dengan peserta_event
--   M:N dengan pengguna (via peserta_event pivot)
-- ================================================================
-- Event wisata yang diselenggarakan oleh stakeholder

CREATE TABLE event_wisata (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  destinasi_id BIGINT NOT NULL,       -- FK ke destinasi (N:1)
  pemangku_kepentingan_id BIGINT NOT NULL, -- FK ke pengguna (N:1) - Penyelenggara
  judul VARCHAR(255) NOT NULL,
  deskripsi LONGTEXT NOT NULL,
  tanggal_mulai DATETIME NOT NULL,
  tanggal_selesai DATETIME NOT NULL,
  lokasi VARCHAR(255),
  status VARCHAR(100) DEFAULT 'perencanaan', -- perencanaan, berlangsung, selesai, dibatalkan
  peserta_diharapkan INT,
  peserta_sebenarnya INT DEFAULT 0,
  hasil_akhir LONGTEXT,
  dibuat_pada TIMESTAMP,
  diperbarui_pada TIMESTAMP,
  FOREIGN KEY (destinasi_id) REFERENCES destinasi(id) ON DELETE CASCADE,
  FOREIGN KEY (pemangku_kepentingan_id) REFERENCES pengguna(id) ON DELETE CASCADE,
  KEY idx_destinasi (destinasi_id),
  KEY idx_status (status)
);

-- ================================================================
-- TABEL PIVOT 9: peserta_event
-- RELASI: M:N antara pengguna dan event_wisata
-- ================================================================
-- Deskripsi: Melacak peserta yang mengikuti event wisata
--
-- Contoh:
--   User 1 mengikuti Event A, B, C
--   Event A diikuti oleh User 1, 2, 3, 4
--
-- Ini adalah relasi MANY-TO-MANY (M:N)

CREATE TABLE peserta_event (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  pengguna_id BIGINT NOT NULL,        -- FK ke pengguna
  event_wisata_id BIGINT NOT NULL,    -- FK ke event_wisata
  status VARCHAR(100) DEFAULT 'menunggu', -- menunggu, terdaftar, hadir, dibatalkan
  terdaftar_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  verifikasi_kehadiran TIMESTAMP NULL,
  dibuat_pada TIMESTAMP,
  diperbarui_pada TIMESTAMP,
  UNIQUE KEY unique_peserta (pengguna_id, event_wisata_id),
  FOREIGN KEY (pengguna_id) REFERENCES pengguna(id) ON DELETE CASCADE,
  FOREIGN KEY (event_wisata_id) REFERENCES event_wisata(id) ON DELETE CASCADE,
  KEY idx_pengguna (pengguna_id),
  KEY idx_event (event_wisata_id)
);

-- ================================================================
-- TABEL 10: aktivitas_konservasi
-- RELASI:
--   N:1 dengan destinasi
--   N:1 dengan pengguna (sebagai penyelenggara)
--   1:N dengan relawan
--   M:N dengan pengguna (via relawan pivot)
-- ================================================================
-- Program konservasi lingkungan dengan relawan

CREATE TABLE aktivitas_konservasi (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  destinasi_id BIGINT NOT NULL,       -- FK ke destinasi (N:1)
  pemangku_kepentingan_id BIGINT NOT NULL, -- FK ke pengguna (N:1) - Penyelenggara
  judul VARCHAR(255) NOT NULL,
  deskripsi LONGTEXT NOT NULL,
  kategori VARCHAR(100) DEFAULT 'lainnya', -- reboisasi, pembersihan, penelitian, dll
  status VARCHAR(100) DEFAULT 'direncanakan', -- direncanakan, berlangsung, selesai
  tanggal_mulai DATETIME NOT NULL,
  tanggal_selesai DATETIME NULL,
  jumlah_relawan INT DEFAULT 0,       -- Tracking untuk analytics
  hasil_akhir LONGTEXT,
  gambar VARCHAR(255),
  dibuat_pada TIMESTAMP,
  diperbarui_pada TIMESTAMP,
  FOREIGN KEY (destinasi_id) REFERENCES destinasi(id) ON DELETE CASCADE,
  FOREIGN KEY (pemangku_kepentingan_id) REFERENCES pengguna(id) ON DELETE CASCADE,
  KEY idx_destinasi (destinasi_id),
  KEY idx_kategori (kategori)
);

-- ================================================================
-- TABEL PIVOT 11: relawan
-- RELASI: M:N antara pengguna dan aktivitas_konservasi
-- ================================================================
-- Deskripsi: Melacak relawan dalam aktivitas konservasi
--
-- Contoh:
--   User 1 menjadi relawan di Aktivitas A, B
--   Aktivitas A memiliki relawan User 1, 2, 3, 4
--
-- Ini adalah relasi MANY-TO-MANY (M:N)

CREATE TABLE relawan (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  pengguna_id BIGINT NOT NULL,        -- FK ke pengguna
  aktivitas_konservasi_id BIGINT NOT NULL, -- FK ke aktivitas_konservasi
  status VARCHAR(100) DEFAULT 'menunggu', -- menunggu, disetujui, aktif, selesai
  motivasi LONGTEXT,
  jam_dikontribusikan INT DEFAULT 0,  -- Jumlah jam yang dikontribusikan
  catatan_dampak LONGTEXT,
  dibuat_pada TIMESTAMP,
  diperbarui_pada TIMESTAMP,
  UNIQUE KEY unique_relawan (pengguna_id, aktivitas_konservasi_id),
  FOREIGN KEY (pengguna_id) REFERENCES pengguna(id) ON DELETE CASCADE,
  FOREIGN KEY (aktivitas_konservasi_id) REFERENCES aktivitas_konservasi(id) ON DELETE CASCADE,
  KEY idx_pengguna (pengguna_id),
  KEY idx_aktivitas (aktivitas_konservasi_id)
);

-- ================================================================
-- TABEL 12: laporan_lingkungan
-- RELASI:
--   N:1 dengan destinasi
--   N:1 dengan pengguna (sebagai pelapor)
-- ================================================================
-- Laporan monitoring lingkungan

CREATE TABLE laporan_lingkungan (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  destinasi_id BIGINT NOT NULL,       -- FK ke destinasi (N:1)
  pemangku_kepentingan_id BIGINT NOT NULL, -- FK ke pengguna (N:1) - Pelapor
  tipe_laporan VARCHAR(100) DEFAULT 'lainnya', -- polusi, masalah_satwa_liar, kehilangan_habitat, dll
  deskripsi LONGTEXT NOT NULL,
  dampak LONGTEXT,
  tingkat_keparahan VARCHAR(100) DEFAULT 'sedang', -- rendah, sedang, tinggi, kritis
  status VARCHAR(100) DEFAULT 'dilaporkan', -- dilaporkan, diselidiki, tindakan_diambil, diselesaikan
  gambar VARCHAR(255),
  dilaporkan_pada DATETIME DEFAULT CURRENT_TIMESTAMP,
  diselesaikan_pada DATETIME NULL,
  tindakan_dilakukan LONGTEXT,
  dibuat_pada TIMESTAMP,
  diperbarui_pada TIMESTAMP,
  FOREIGN KEY (destinasi_id) REFERENCES destinasi(id) ON DELETE CASCADE,
  FOREIGN KEY (pemangku_kepentingan_id) REFERENCES pengguna(id) ON DELETE CASCADE,
  KEY idx_destinasi (destinasi_id),
  KEY idx_status (status),
  KEY idx_tingkat (tingkat_keparahan)
);

-- ================================================================
-- RINGKASAN RELASI DATABASE
-- ================================================================
-- Total: 27 relasi (9 relasi 1:N, 15 relasi N:1, 3 relasi M:N via pivot)

-- ================================================================
-- RELASI 1:N (SATU KE BANYAK) - 9 relasi
-- ================================================================
-- 1. destinasi --1:N--> aset
--    Penjelasan: Satu destinasi memiliki banyak aset (3D models, panorama, dll)

-- 2. destinasi --1:N--> tur_virtual
--    Penjelasan: Satu destinasi memiliki banyak tur virtual 3D

-- 3. destinasi --1:N--> event_wisata
--    Penjelasan: Satu destinasi mengadakan banyak event wisata

-- 4. destinasi --1:N--> aktivitas_konservasi
--    Penjelasan: Satu destinasi memiliki banyak aktivitas konservasi

-- 5. destinasi --1:N--> konten_edukasi
--    Penjelasan: Satu destinasi terkait dengan banyak konten edukatif

-- 6. destinasi --1:N--> laporan_lingkungan
--    Penjelasan: Satu destinasi memiliki banyak laporan monitoring lingkungan

-- 7. tur_virtual --1:N--> hotspot_tur
--    Penjelasan: Satu tur virtual berisi banyak hotspot interaktif

-- 8. event_wisata --1:N--> peserta_event
--    Penjelasan: Satu event memiliki banyak peserta

-- 9. aktivitas_konservasi --1:N--> relawan
--    Penjelasan: Satu aktivitas konservasi memiliki banyak relawan

-- ================================================================
-- RELASI N:1 (BANYAK KE SATU) - 15 relasi
-- ================================================================
-- Inverse view dari relasi 1:N

-- 1. aset --N:1--> destinasi
-- 2. tur_virtual --N:1--> destinasi
-- 3. hotspot_tur --N:1--> tur_virtual
-- 4. konten_edukasi --N:1--> destinasi
-- 5. konten_edukasi --N:1--> pengguna (dikirim oleh)
-- 6. konten_edukasi --N:1--> pengguna (divalidasi oleh)
-- 7. event_wisata --N:1--> destinasi
-- 8. event_wisata --N:1--> pengguna (penyelenggara)
-- 9. peserta_event --N:1--> pengguna
-- 10. peserta_event --N:1--> event_wisata
-- 11. aktivitas_konservasi --N:1--> destinasi
-- 12. aktivitas_konservasi --N:1--> pengguna (penyelenggara)
-- 13. relawan --N:1--> pengguna
-- 14. relawan --N:1--> aktivitas_konservasi
-- 15. laporan_lingkungan --N:1--> destinasi
-- 16. laporan_lingkungan --N:1--> pengguna (pelapor)

-- ================================================================
-- RELASI M:N (BANYAK KE BANYAK) - 3 relasi via Pivot Table
-- ================================================================

-- 1. pengguna --M:N--> tur_virtual (via user_tur_virtual)
--    Penjelasan:
--      - 1 pengguna bisa menyelesaikan banyak tur virtual (0%, 50%, 100%, dll)
--      - 1 tur virtual bisa diselesaikan oleh banyak pengguna
--    Contoh:
--      - User "Budi" menyelesaikan Tur Gunung, Tur Pantai, Tur Hutan
--      - Tur Gunung diselesaikan oleh Budi (70%), Ani (100%), Citra (40%)

-- 2. pengguna --M:N--> event_wisata (via peserta_event)
--    Penjelasan:
--      - 1 pengguna bisa mengikuti banyak event wisata
--      - 1 event wisata bisa diikuti oleh banyak pengguna
--    Contoh:
--      - User "Rina" mengikuti Event Diving, Event Trekking, Event Snorkeling
--      - Event Diving diikuti oleh Rina, Doni, Eka, Fajar (4 peserta)

-- 3. pengguna --M:N--> aktivitas_konservasi (via relawan)
--    Penjelasan:
--      - 1 pengguna bisa menjadi relawan di banyak aktivitas konservasi
--      - 1 aktivitas konservasi bisa memiliki banyak relawan
--    Contoh:
--      - User "Gani" menjadi relawan di Aktivitas Reboisasi (30 jam), Aktivitas Pembersihan Laut (20 jam)
--      - Aktivitas Reboisasi memiliki 15 relawan (Gani, Hani, Ika, Joko, dll)

-- ================================================================
-- CONTOH QUERY DENGAN RELASI
-- ================================================================

-- RELASI 1:N: Ambil semua aset dari destinasi "Bali"
-- SELECT a.* FROM aset a
-- JOIN destinasi d ON a.destinasi_id = d.id
-- WHERE d.nama = 'Bali';

-- RELASI 1:N: Ambil semua hotspot dari tur virtual ID 5
-- SELECT ht.* FROM hotspot_tur ht
-- WHERE ht.tur_virtual_id = 5
-- ORDER BY ht.nomor_urutan;

-- RELASI M:N: Ambil semua tur yang diselesaikan user ID 1
-- SELECT vt.*, uvt.persentase_selesai 
-- FROM tur_virtual vt
-- JOIN user_tur_virtual uvt ON vt.id = uvt.tur_virtual_id
-- WHERE uvt.pengguna_id = 1;

-- RELASI M:N: Ambil semua peserta event ID 5 dengan detail
-- SELECT p.nama, ep.status, ep.terdaftar_pada
-- FROM peserta_event ep
-- JOIN pengguna p ON ep.pengguna_id = p.id
-- WHERE ep.event_wisata_id = 5;

-- RELASI M:N: Ambil semua relawan di aktivitas konservasi ID 3
-- SELECT p.nama, r.jam_dikontribusikan, r.status
-- FROM relawan r
-- JOIN pengguna p ON r.pengguna_id = p.id
-- WHERE r.aktivitas_konservasi_id = 3;

-- RELASI N:1: Ambil konten dengan info pengirim dan validator
-- SELECT ke.judul, p1.nama as pengirim, p2.nama as validator, ke.status_validasi
-- FROM konten_edukasi ke
-- LEFT JOIN pengguna p1 ON ke.dikirim_oleh_id = p1.id
-- LEFT JOIN pengguna p2 ON ke.divalidasi_oleh_id = p2.id;

-- AGREGASI 1:N: Ambil destinasi dengan jumlah tur virtual
-- SELECT d.nama, COUNT(vt.id) as total_tur
-- FROM destinasi d
-- LEFT JOIN tur_virtual vt ON d.id = vt.destinasi_id
-- GROUP BY d.id
-- ORDER BY total_tur DESC;

-- AGREGASI 1:N: Ambil event dengan jumlah peserta
-- SELECT e.judul, d.nama as destinasi, COUNT(ep.id) as total_peserta
-- FROM event_wisata e
-- JOIN destinasi d ON e.destinasi_id = d.id
-- LEFT JOIN peserta_event ep ON e.id = ep.event_wisata_id
-- GROUP BY e.id;

-- AGREGASI M:N: Ambil statistik konten edukatif per status validasi
-- SELECT status_validasi, COUNT(*) as jumlah
-- FROM konten_edukasi
-- GROUP BY status_validasi;

-- AGREGASI M:N: Ambil relawan paling aktif
-- SELECT p.nama, COUNT(r.id) as jumlah_aktivitas, SUM(r.jam_dikontribusikan) as total_jam
-- FROM relawan r
-- JOIN pengguna p ON r.pengguna_id = p.id
-- WHERE r.status = 'selesai'
-- GROUP BY r.pengguna_id
-- ORDER BY total_jam DESC
-- LIMIT 10;
