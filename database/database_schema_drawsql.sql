-- Smart Ecotourism Platform - Database Schema for DrawSQL
-- 12 Core Tables with Complete Relationships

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
  created_at TIMESTAMP,
  updated_at TIMESTAMP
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
  status VARCHAR(50) DEFAULT 'active',
  view_count INT DEFAULT 0,
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);

CREATE TABLE assets (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  destination_id BIGINT NOT NULL,
  name VARCHAR(255) NOT NULL,
  type VARCHAR(100) NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  file_type VARCHAR(100),
  file_size INT,
  description LONGTEXT,
  metadata JSON,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY (destination_id) REFERENCES destinations(id)
);

CREATE TABLE virtual_tours (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  destination_id BIGINT NOT NULL,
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
  FOREIGN KEY (destination_id) REFERENCES destinations(id)
);

CREATE TABLE tour_spots (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  virtual_tour_id BIGINT NOT NULL,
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
  FOREIGN KEY (virtual_tour_id) REFERENCES virtual_tours(id)
);

CREATE TABLE user_virtual_tour (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  user_id BIGINT NOT NULL,
  virtual_tour_id BIGINT NOT NULL,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  UNIQUE KEY unique_user_tour (user_id, virtual_tour_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (virtual_tour_id) REFERENCES virtual_tours(id)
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
  status VARCHAR(50) DEFAULT 'draft',
  view_count INT DEFAULT 0,
  submitted_by_id BIGINT,
  validated_by_id BIGINT,
  validation_status VARCHAR(50) DEFAULT 'pending',
  validation_notes LONGTEXT,
  validated_at TIMESTAMP NULL,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY (destination_id) REFERENCES destinations(id),
  FOREIGN KEY (submitted_by_id) REFERENCES users(id),
  FOREIGN KEY (validated_by_id) REFERENCES users(id)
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
  status VARCHAR(100) DEFAULT 'planning',
  expected_participants INT,
  actual_participants INT DEFAULT 0,
  outcomes LONGTEXT,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY (destination_id) REFERENCES destinations(id),
  FOREIGN KEY (stakeholder_id) REFERENCES users(id)
);

CREATE TABLE event_participants (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  user_id BIGINT NOT NULL,
  tourism_event_id BIGINT NOT NULL,
  status VARCHAR(100) DEFAULT 'pending',
  registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  UNIQUE KEY unique_participant (user_id, tourism_event_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (tourism_event_id) REFERENCES tourism_events(id)
);

CREATE TABLE conservation_activities (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  destination_id BIGINT NOT NULL,
  stakeholder_id BIGINT NOT NULL,
  title VARCHAR(255) NOT NULL,
  description LONGTEXT NOT NULL,
  category VARCHAR(100) DEFAULT 'other',
  status VARCHAR(100) DEFAULT 'planned',
  start_date DATETIME NOT NULL,
  end_date DATETIME NULL,
  volunteers_count INT DEFAULT 0,
  results LONGTEXT,
  image VARCHAR(255),
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY (destination_id) REFERENCES destinations(id),
  FOREIGN KEY (stakeholder_id) REFERENCES users(id)
);

CREATE TABLE volunteers (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  user_id BIGINT NOT NULL,
  conservation_activity_id BIGINT NOT NULL,
  status VARCHAR(100) DEFAULT 'pending',
  motivation LONGTEXT,
  hours_contributed INT DEFAULT 0,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  UNIQUE KEY unique_volunteer (user_id, conservation_activity_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (conservation_activity_id) REFERENCES conservation_activities(id)
);

CREATE TABLE environmental_reports (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  destination_id BIGINT NOT NULL,
  stakeholder_id BIGINT NOT NULL,
  report_type VARCHAR(100) DEFAULT 'other',
  description LONGTEXT NOT NULL,
  impact LONGTEXT,
  severity VARCHAR(100) DEFAULT 'medium',
  status VARCHAR(100) DEFAULT 'reported',
  image VARCHAR(255),
  reported_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  resolved_at DATETIME NULL,
  action_taken LONGTEXT,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY (destination_id) REFERENCES destinations(id),
  FOREIGN KEY (stakeholder_id) REFERENCES users(id)
);
