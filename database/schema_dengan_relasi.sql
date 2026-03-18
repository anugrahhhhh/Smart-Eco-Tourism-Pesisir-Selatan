-- ================================================================
-- SMART ECOTOURISM PLATFORM - DATABASE SCHEMA
-- Dengan Penjelasan Relasi: 1:N, M:N, N:1
-- ================================================================

-- ================================================================
-- TABLE: users (Basis data pengguna)
-- ================================================================
CREATE TABLE users (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  roles JSON,                          -- ['tourist', 'admin', 'stakeholder']
  email_verified_at TIMESTAMP NULL,
  password VARCHAR(255) NOT NULL,
  remember_token VARCHAR(100),
  phone VARCHAR(20),
  address TEXT,
  avatar VARCHAR(255),
  google_id VARCHAR(255),
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);

-- ================================================================
-- TABLE: destinations (Destinasi wisata utama)
-- RELASI: 1:N dengan assets, virtual_tours, educational_contents,
--         tourism_events, conservation_activities, environmental_reports
-- ================================================================
CREATE TABLE destinations (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  description LONGTEXT NOT NULL,
  full_description LONGTEXT,
  location VARCHAR(255),
  latitude DECIMAL(10, 8) NOT NULL,
  longitude DECIMAL(11, 8) NOT NULL,
  thumbnail VARCHAR(255),
  gallery JSON,
  status VARCHAR(50) DEFAULT 'active',
  view_count INT DEFAULT 0,
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);

-- ================================================================
-- TABLE: assets (File digital untuk destinasi)
-- RELASI N:1: Banyak asset -> Satu destination
--           (Inverse dari 1:N destinations->assets)
-- ================================================================
CREATE TABLE assets (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  destination_id BIGINT NOT NULL,      -- FK ke destinations (N:1)
  name VARCHAR(255) NOT NULL,
  type VARCHAR(100) NOT NULL,          -- model_3d, panorama_360, texture, audio
  file_path VARCHAR(255) NOT NULL,
  file_type VARCHAR(100),
  file_size INT,
  description LONGTEXT,
  metadata JSON,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE
);

-- ================================================================
-- TABLE: virtual_tours (Tur virtual 3D)
-- RELASI 1:N dengan destinations
--        1:N dengan tour_spots
--        M:N dengan users (via user_virtual_tour)
-- ================================================================
CREATE TABLE virtual_tours (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  destination_id BIGINT NOT NULL,      -- FK ke destinations (N:1)
  name VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  description LONGTEXT NOT NULL,
  thumbnail VARCHAR(255),
  duration INT DEFAULT 0,
  difficulty VARCHAR(50) DEFAULT 'easy',
  status VARCHAR(50) DEFAULT 'active',
  completion_count INT DEFAULT 0,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE
);

-- ================================================================
-- TABLE: tour_spots (Hotspot dalam tur virtual)
-- RELASI N:1: Banyak tour_spots -> Satu virtual_tour
-- ================================================================
CREATE TABLE tour_spots (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  virtual_tour_id BIGINT NOT NULL,     -- FK ke virtual_tours (N:1)
  name VARCHAR(255) NOT NULL,
  order_number INT DEFAULT 0,
  description LONGTEXT NOT NULL,
  panorama_image VARCHAR(255) NOT NULL,
  position_x DECIMAL(10, 2),
  position_y DECIMAL(10, 2),
  position_z DECIMAL(10, 2),
  hotspots JSON,
  audio_guide LONGTEXT,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY (virtual_tour_id) REFERENCES virtual_tours(id) ON DELETE CASCADE
);

-- ================================================================
-- TABLE: user_virtual_tour (PIVOT - Relasi M:N)
-- RELASI M:N: Banyak users <-> Banyak virtual_tours
-- 
-- Contoh:
--   User 1 bisa menyelesaikan Virtual Tour A, B, C
--   Virtual Tour A bisa diselesaikan oleh User 1, 2, 3, 4
-- ================================================================
CREATE TABLE user_virtual_tour (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  user_id BIGINT NOT NULL,             -- FK ke users
  virtual_tour_id BIGINT NOT NULL,     -- FK ke virtual_tours
  completion_percentage INT DEFAULT 0,
  last_position JSON,
  hours_spent INT DEFAULT 0,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  UNIQUE KEY unique_user_tour (user_id, virtual_tour_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (virtual_tour_id) REFERENCES virtual_tours(id) ON DELETE CASCADE
);

-- ================================================================
-- TABLE: educational_contents (Konten edukatif)
-- RELASI 1:N dengan destinations
--        N:1 dengan users (submitted_by, validated_by)
-- ================================================================
CREATE TABLE educational_contents (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  destination_id BIGINT,               -- FK ke destinations (N:1)
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  type VARCHAR(100),                   -- article, video, journal, infographic
  content LONGTEXT,
  video_url VARCHAR(500),
  journal_url VARCHAR(500),
  thumbnail VARCHAR(255),
  media JSON,
  status VARCHAR(50) DEFAULT 'draft',
  view_count INT DEFAULT 0,
  submitted_by_id BIGINT,              -- FK ke users (N:1)
  validated_by_id BIGINT,              -- FK ke users (N:1)
  validation_status VARCHAR(50) DEFAULT 'pending',
  validation_notes LONGTEXT,
  validated_at TIMESTAMP NULL,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE SET NULL,
  FOREIGN KEY (submitted_by_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (validated_by_id) REFERENCES users(id) ON DELETE SET NULL
);

-- ================================================================
-- TABLE: tourism_events (Event wisata)
-- RELASI 1:N dengan destinations
--        N:1 dengan users (stakeholder_id)
--        1:N dengan event_participants
--        M:N dengan users (via event_participants)
-- ================================================================
CREATE TABLE tourism_events (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  destination_id BIGINT NOT NULL,      -- FK ke destinations (N:1)
  stakeholder_id BIGINT NOT NULL,      -- FK ke users (N:1) - Pembuat event
  title VARCHAR(255) NOT NULL,
  description LONGTEXT NOT NULL,
  start_date DATETIME NOT NULL,
  end_date DATETIME NOT NULL,
  location VARCHAR(255),
  status VARCHAR(100) DEFAULT 'planning', -- planning, ongoing, completed, cancelled
  expected_participants INT,
  actual_participants INT DEFAULT 0,
  outcomes LONGTEXT,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE,
  FOREIGN KEY (stakeholder_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ================================================================
-- TABLE: event_participants (PIVOT - Relasi M:N)
-- RELASI M:N: Banyak users <-> Banyak tourism_events
--
-- Contoh:
--   User 1 mengikuti Event A, B, C
--   Event A diikuti oleh User 1, 2, 3, 4
-- ================================================================
CREATE TABLE event_participants (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  user_id BIGINT NOT NULL,             -- FK ke users
  tourism_event_id BIGINT NOT NULL,    -- FK ke tourism_events
  status VARCHAR(100) DEFAULT 'pending', -- pending, registered, attended, cancelled
  registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  attendance_verified_at TIMESTAMP NULL,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  UNIQUE KEY unique_participant (user_id, tourism_event_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (tourism_event_id) REFERENCES tourism_events(id) ON DELETE CASCADE
);

-- ================================================================
-- TABLE: conservation_activities (Aktivitas konservasi)
-- RELASI 1:N dengan destinations
--        N:1 dengan users (stakeholder_id)
--        1:N dengan volunteers
--        M:N dengan users (via volunteers)
-- ================================================================
CREATE TABLE conservation_activities (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  destination_id BIGINT NOT NULL,      -- FK ke destinations (N:1)
  stakeholder_id BIGINT NOT NULL,      -- FK ke users (N:1) - Penyelenggara
  title VARCHAR(255) NOT NULL,
  description LONGTEXT NOT NULL,
  category VARCHAR(100) DEFAULT 'other', -- reforestation, cleanup, research, etc
  status VARCHAR(100) DEFAULT 'planned', -- planned, ongoing, completed
  start_date DATETIME NOT NULL,
  end_date DATETIME NULL,
  volunteers_count INT DEFAULT 0,
  results LONGTEXT,
  image VARCHAR(255),
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE,
  FOREIGN KEY (stakeholder_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ================================================================
-- TABLE: volunteers (PIVOT - Relasi M:N)
-- RELASI M:N: Banyak users <-> Banyak conservation_activities
--
-- Contoh:
--   User 1 menjadi relawan di Aktivitas A, B
--   Aktivitas A memiliki relawan User 1, 2, 3, 4
-- ================================================================
CREATE TABLE volunteers (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  user_id BIGINT NOT NULL,             -- FK ke users
  conservation_activity_id BIGINT NOT NULL, -- FK ke conservation_activities
  status VARCHAR(100) DEFAULT 'pending', -- pending, approved, active, completed
  motivation LONGTEXT,
  hours_contributed INT DEFAULT 0,
  impact_notes LONGTEXT,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  UNIQUE KEY unique_volunteer (user_id, conservation_activity_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (conservation_activity_id) REFERENCES conservation_activities(id) ON DELETE CASCADE
);

-- ================================================================
-- TABLE: environmental_reports (Laporan monitoring lingkungan)
-- RELASI N:1 dengan destinations
--        N:1 dengan users (stakeholder_id)
-- ================================================================
CREATE TABLE environmental_reports (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  destination_id BIGINT NOT NULL,      -- FK ke destinations (N:1)
  stakeholder_id BIGINT NOT NULL,      -- FK ke users (N:1) - Pelapor
  report_type VARCHAR(100) DEFAULT 'other', -- pollution, wildlife_issue, habitat_loss, etc
  description LONGTEXT NOT NULL,
  impact LONGTEXT,
  severity VARCHAR(100) DEFAULT 'medium', -- low, medium, high, critical
  status VARCHAR(100) DEFAULT 'reported', -- reported, investigating, action_taken, resolved
  image VARCHAR(255),
  reported_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  resolved_at DATETIME NULL,
  action_taken LONGTEXT,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE,
  FOREIGN KEY (stakeholder_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ================================================================
-- RINGKASAN RELASI DATABASE
-- ================================================================

-- RELASI 1:N (Satu ke Banyak):
-- 1. destinations --1:N--> assets
-- 2. destinations --1:N--> virtual_tours
-- 3. destinations --1:N--> educational_contents
-- 4. destinations --1:N--> tourism_events
-- 5. destinations --1:N--> conservation_activities
-- 6. destinations --1:N--> environmental_reports
-- 7. virtual_tours --1:N--> tour_spots
-- 8. tourism_events --1:N--> event_participants
-- 9. conservation_activities --1:N--> volunteers

-- RELASI N:1 (Banyak ke Satu) - Inverse dari 1:N:
-- 1. assets --N:1--> destinations
-- 2. virtual_tours --N:1--> destinations
-- 3. educational_contents --N:1--> destinations
-- 4. educational_contents --N:1--> users (submitted_by)
-- 5. educational_contents --N:1--> users (validated_by)
-- 6. tourism_events --N:1--> destinations
-- 7. tourism_events --N:1--> users (stakeholder)
-- 8. event_participants --N:1--> users
-- 9. event_participants --N:1--> tourism_events
-- 10. conservation_activities --N:1--> destinations
-- 11. conservation_activities --N:1--> users (stakeholder)
-- 12. volunteers --N:1--> users
-- 13. volunteers --N:1--> conservation_activities
-- 14. environmental_reports --N:1--> destinations
-- 15. environmental_reports --N:1--> users (stakeholder)

-- RELASI M:N (Banyak ke Banyak) via Pivot Table:
-- 1. users --M:N--> virtual_tours (via user_virtual_tour)
--    Penjelasan: Satu user bisa menyelesaikan banyak virtual tours
--                Satu virtual tour bisa diselesaikan banyak users
--
-- 2. users --M:N--> tourism_events (via event_participants)
--    Penjelasan: Satu user bisa mengikuti banyak events
--                Satu event bisa diikuti banyak users
--
-- 3. users --M:N--> conservation_activities (via volunteers)
--    Penjelasan: Satu user bisa menjadi relawan di banyak aktivitas
--                Satu aktivitas bisa memiliki banyak relawan

-- ================================================================
-- CONTOH QUERY DENGAN RELASI
-- ================================================================

-- Contoh 1: Ambil semua asset dari destinasi "Bali" (1:N)
-- SELECT a.* FROM assets a
-- JOIN destinations d ON a.destination_id = d.id
-- WHERE d.name = 'Bali';

-- Contoh 2: Ambil semua virtual tours yang diselesaikan user ID 1 (M:N)
-- SELECT vt.* FROM virtual_tours vt
-- JOIN user_virtual_tour uvt ON vt.id = uvt.virtual_tour_id
-- WHERE uvt.user_id = 1;

-- Contoh 3: Ambil semua peserta event ID 5 (1:N)
-- SELECT u.name, ep.status FROM event_participants ep
-- JOIN users u ON ep.user_id = u.id
-- WHERE ep.tourism_event_id = 5;

-- Contoh 4: Ambil semua relawan di aktivitas konservasi ID 3 (M:N)
-- SELECT u.name, v.hours_contributed FROM volunteers v
-- JOIN users u ON v.user_id = u.id
-- WHERE v.conservation_activity_id = 3;

-- Contoh 5: Ambil destinasi dengan jumlah virtual tours (1:N aggregation)
-- SELECT d.name, COUNT(vt.id) as total_tours
-- FROM destinations d
-- LEFT JOIN virtual_tours vt ON d.id = vt.destination_id
-- GROUP BY d.id;
