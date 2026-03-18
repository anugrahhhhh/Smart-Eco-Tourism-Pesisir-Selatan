-- Smart Ecotourism Platform - Complete Class Diagram SQL Schema
-- Compatible with DrawSQL and other SQL visualization tools

CREATE TABLE users (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  roles JSON,
  email_verified_at TIMESTAMP NULL,
  password VARCHAR(255) NOT NULL,
  remember_token VARCHAR(100),
  phone VARCHAR(20),
  address TEXT,
  avatar VARCHAR(255),
  google_id VARCHAR(255),
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  KEY idx_email (email),
  KEY idx_google_id (google_id)
);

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
  status VARCHAR(50) NOT NULL DEFAULT 'active',
  view_count INT UNSIGNED DEFAULT 0,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  KEY idx_slug (slug),
  KEY idx_status (status),
  KEY idx_location (location)
);

CREATE TABLE assets (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  destination_id BIGINT NOT NULL,
  name VARCHAR(255) NOT NULL,
  type VARCHAR(100) NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  file_type VARCHAR(100),
  file_size INT UNSIGNED,
  description LONGTEXT,
  metadata JSON,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE,
  KEY idx_destination (destination_id),
  KEY idx_type (type)
);

CREATE TABLE virtual_tours (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  destination_id BIGINT NOT NULL,
  name VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  description LONGTEXT NOT NULL,
  thumbnail VARCHAR(255),
  duration INT UNSIGNED DEFAULT 0,
  difficulty VARCHAR(50) NOT NULL DEFAULT 'easy',
  status VARCHAR(50) NOT NULL DEFAULT 'active',
  completion_count INT UNSIGNED DEFAULT 0,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE,
  KEY idx_destination (destination_id),
  KEY idx_status (status),
  KEY idx_difficulty (difficulty)
);

CREATE TABLE tour_spots (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  virtual_tour_id BIGINT NOT NULL,
  name VARCHAR(255) NOT NULL,
  `order` INT UNSIGNED DEFAULT 0,
  description LONGTEXT NOT NULL,
  panorama_image VARCHAR(255) NOT NULL,
  position_x DECIMAL(10, 2),
  position_y DECIMAL(10, 2),
  position_z DECIMAL(10, 2),
  hotspots JSON,
  audio_guide LONGTEXT,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  FOREIGN KEY (virtual_tour_id) REFERENCES virtual_tours(id) ON DELETE CASCADE,
  KEY idx_virtual_tour (virtual_tour_id)
);

CREATE TABLE user_virtual_tour (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  user_id BIGINT NOT NULL,
  virtual_tour_id BIGINT NOT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  UNIQUE KEY unique_user_tour (user_id, virtual_tour_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (virtual_tour_id) REFERENCES virtual_tours(id) ON DELETE CASCADE,
  KEY idx_user (user_id)
);

CREATE TABLE educational_contents (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  destination_id BIGINT,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  type VARCHAR(100),
  content LONGTEXT,
  video_url VARCHAR(500),
  journal_url VARCHAR(500),
  thumbnail VARCHAR(255),
  media JSON,
  status VARCHAR(50) NOT NULL DEFAULT 'draft',
  view_count INT UNSIGNED DEFAULT 0,
  submitted_by_id BIGINT,
  validated_by_id BIGINT,
  validation_status VARCHAR(50) NOT NULL DEFAULT 'pending',
  validation_notes LONGTEXT,
  validated_at TIMESTAMP NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE SET NULL,
  FOREIGN KEY (submitted_by_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (validated_by_id) REFERENCES users(id) ON DELETE SET NULL,
  KEY idx_destination (destination_id),
  KEY idx_status (status),
  KEY idx_validation_status (validation_status)
);

CREATE TABLE tourism_events (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  destination_id BIGINT NOT NULL,
  stakeholder_id BIGINT NOT NULL,
  title VARCHAR(255) NOT NULL,
  description LONGTEXT NOT NULL,
  start_date DATETIME NOT NULL,
  end_date DATETIME NOT NULL,
  location VARCHAR(255),
  status VARCHAR(100) NOT NULL DEFAULT 'planning',
  expected_participants INT UNSIGNED,
  actual_participants INT UNSIGNED DEFAULT 0,
  outcomes LONGTEXT,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE,
  FOREIGN KEY (stakeholder_id) REFERENCES users(id) ON DELETE CASCADE,
  KEY idx_destination (destination_id),
  KEY idx_stakeholder (stakeholder_id),
  KEY idx_status (status)
);

CREATE TABLE event_participants (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  user_id BIGINT NOT NULL,
  tourism_event_id BIGINT NOT NULL,
  status VARCHAR(100) NOT NULL DEFAULT 'pending',
  registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  UNIQUE KEY unique_participant (user_id, tourism_event_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (tourism_event_id) REFERENCES tourism_events(id) ON DELETE CASCADE,
  KEY idx_user (user_id),
  KEY idx_event (tourism_event_id)
);

CREATE TABLE conservation_activities (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  destination_id BIGINT NOT NULL,
  stakeholder_id BIGINT NOT NULL,
  title VARCHAR(255) NOT NULL,
  description LONGTEXT NOT NULL,
  category VARCHAR(100) NOT NULL DEFAULT 'other',
  status VARCHAR(100) NOT NULL DEFAULT 'planned',
  start_date DATETIME NOT NULL,
  end_date DATETIME,
  volunteers_count INT UNSIGNED DEFAULT 0,
  results LONGTEXT,
  image VARCHAR(255),
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE,
  FOREIGN KEY (stakeholder_id) REFERENCES users(id) ON DELETE CASCADE,
  KEY idx_destination (destination_id),
  KEY idx_stakeholder (stakeholder_id),
  KEY idx_status (status),
  KEY idx_category (category)
);

CREATE TABLE volunteers (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  user_id BIGINT NOT NULL,
  conservation_activity_id BIGINT NOT NULL,
  status VARCHAR(100) NOT NULL DEFAULT 'pending',
  motivation LONGTEXT,
  hours_contributed INT UNSIGNED DEFAULT 0,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  UNIQUE KEY unique_volunteer (user_id, conservation_activity_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (conservation_activity_id) REFERENCES conservation_activities(id) ON DELETE CASCADE,
  KEY idx_user (user_id),
  KEY idx_activity (conservation_activity_id)
);

CREATE TABLE environmental_reports (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  destination_id BIGINT NOT NULL,
  stakeholder_id BIGINT NOT NULL,
  report_type VARCHAR(100) NOT NULL DEFAULT 'other',
  description LONGTEXT NOT NULL,
  impact LONGTEXT,
  severity VARCHAR(100) NOT NULL DEFAULT 'medium',
  status VARCHAR(100) NOT NULL DEFAULT 'reported',
  image VARCHAR(255),
  reported_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  resolved_at DATETIME,
  action_taken LONGTEXT,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE,
  FOREIGN KEY (stakeholder_id) REFERENCES users(id) ON DELETE CASCADE,
  KEY idx_destination (destination_id),
  KEY idx_stakeholder (stakeholder_id),
  KEY idx_status (status),
  KEY idx_severity (severity)
);

-- ════════════════════════════════════════════════════════════
-- RELATIONSHIP SUMMARY
-- ════════════════════════════════════════════════════════════
-- 
-- USER (1:N relationships)
--   ├─ 1:N → TourismEvent (stakeholder_id)
--   ├─ 1:N → ConservationActivity (stakeholder_id)
--   ├─ 1:N → EnvironmentalReport (stakeholder_id)
--   ├─ 1:N → EventParticipant (user_id)
--   ├─ 1:N → Volunteer (user_id)
--   ├─ 1:N → EducationalContent (submitted_by_id, validated_by_id)
--   └─ M:N → VirtualTour (via user_virtual_tour)
--
-- DESTINATION (1:N relationships)
--   ├─ 1:N → Asset
--   ├─ 1:N → VirtualTour
--   ├─ 1:N → TourismEvent
--   ├─ 1:N → ConservationActivity
--   ├─ 1:N → EducationalContent
--   └─ 1:N → EnvironmentalReport
--
-- VIRTUAL TOUR (1:N relationships)
--   ├─ 1:N → TourSpot
--   └─ M:N → User (via user_virtual_tour)
--
-- TOURISM EVENT (1:N)
--   └─ 1:N → EventParticipant
--
-- CONSERVATION ACTIVITY (1:N)
--   └─ 1:N → Volunteer
-- ════════════════════════════════════════════════════════════
