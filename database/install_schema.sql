-- ================================================================================================
-- SMART ECOTOURISM PLATFORM - COMPLETE DATABASE SCHEMA
-- Production-Ready Installation Script
-- Database: smart_ecotourism
-- Version: 1.0
-- Created: December 2025
-- ================================================================================================

-- Drop existing database (use with caution)
-- DROP DATABASE IF EXISTS smart_ecotourism;

-- Create database
CREATE DATABASE IF NOT EXISTS smart_ecotourism
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

-- Use the database
USE smart_ecotourism;

-- Set session variables
SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;
SET sql_mode = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

-- Disable foreign key checks during creation
SET FOREIGN_KEY_CHECKS = 0;

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 1: users
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    roles JSON,
    email_verified_at TIMESTAMP NULL DEFAULT NULL,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100) NULL DEFAULT NULL,
    phone VARCHAR(20) NULL DEFAULT NULL,
    address TEXT NULL DEFAULT NULL,
    avatar VARCHAR(255) NULL DEFAULT NULL,
    google_id VARCHAR(255) NULL DEFAULT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY email (email),
    KEY idx_google_id (google_id),
    KEY idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 2: destinations
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS destinations (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL,
    description LONGTEXT NOT NULL,
    full_description LONGTEXT NULL DEFAULT NULL,
    location VARCHAR(255) NULL DEFAULT NULL,
    latitude DECIMAL(10, 8) NOT NULL,
    longitude DECIMAL(11, 8) NOT NULL,
    thumbnail VARCHAR(255) NULL DEFAULT NULL,
    gallery JSON NULL DEFAULT NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'active',
    view_count INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY slug (slug),
    KEY idx_status (status),
    KEY idx_location (location),
    KEY idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 3: assets
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS assets (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    destination_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    type VARCHAR(100) NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    file_type VARCHAR(100) NULL DEFAULT NULL,
    file_size INT UNSIGNED NULL DEFAULT NULL,
    description LONGTEXT NULL DEFAULT NULL,
    metadata JSON NULL DEFAULT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (id),
    KEY destination_id (destination_id),
    KEY idx_type (type),
    CONSTRAINT fk_assets_destination_id FOREIGN KEY (destination_id) REFERENCES destinations (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 4: virtual_tours
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS virtual_tours (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    destination_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL,
    description LONGTEXT NOT NULL,
    thumbnail VARCHAR(255) NULL DEFAULT NULL,
    duration INT UNSIGNED NOT NULL DEFAULT 0,
    difficulty VARCHAR(50) NOT NULL DEFAULT 'easy',
    status VARCHAR(50) NOT NULL DEFAULT 'active',
    completion_count INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY slug (slug),
    KEY destination_id (destination_id),
    KEY idx_status (status),
    KEY idx_difficulty (difficulty),
    CONSTRAINT fk_virtual_tours_destination_id FOREIGN KEY (destination_id) REFERENCES destinations (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 5: tour_spots
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS tour_spots (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    virtual_tour_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    `order` INT UNSIGNED NOT NULL DEFAULT 0,
    description LONGTEXT NOT NULL,
    panorama_image VARCHAR(255) NOT NULL,
    position_x DECIMAL(10, 2) NULL DEFAULT NULL,
    position_y DECIMAL(10, 2) NULL DEFAULT NULL,
    position_z DECIMAL(10, 2) NULL DEFAULT NULL,
    hotspots JSON NULL DEFAULT NULL,
    audio_guide LONGTEXT NULL DEFAULT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (id),
    KEY virtual_tour_id (virtual_tour_id),
    KEY idx_order (`order`),
    CONSTRAINT fk_tour_spots_virtual_tour_id FOREIGN KEY (virtual_tour_id) REFERENCES virtual_tours (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 6: user_virtual_tour
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS user_virtual_tour (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    virtual_tour_id BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY unique_user_tour (user_id, virtual_tour_id),
    KEY virtual_tour_id (virtual_tour_id),
    CONSTRAINT fk_user_virtual_tour_user_id FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_user_virtual_tour_virtual_tour_id FOREIGN KEY (virtual_tour_id) REFERENCES virtual_tours (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 7: educational_contents
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS educational_contents (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    destination_id BIGINT UNSIGNED NULL DEFAULT NULL,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL,
    type VARCHAR(100) NULL DEFAULT NULL,
    content LONGTEXT NULL DEFAULT NULL,
    video_url VARCHAR(500) NULL DEFAULT NULL,
    journal_url VARCHAR(500) NULL DEFAULT NULL,
    thumbnail VARCHAR(255) NULL DEFAULT NULL,
    media JSON NULL DEFAULT NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'draft',
    view_count INT UNSIGNED NOT NULL DEFAULT 0,
    submitted_by_id BIGINT UNSIGNED NULL DEFAULT NULL,
    validated_by_id BIGINT UNSIGNED NULL DEFAULT NULL,
    validation_status VARCHAR(50) NOT NULL DEFAULT 'pending',
    validation_notes LONGTEXT NULL DEFAULT NULL,
    validated_at TIMESTAMP NULL DEFAULT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY slug (slug),
    KEY destination_id (destination_id),
    KEY submitted_by_id (submitted_by_id),
    KEY validated_by_id (validated_by_id),
    KEY idx_status (status),
    KEY idx_validation_status (validation_status),
    CONSTRAINT fk_educational_destination_id FOREIGN KEY (destination_id) REFERENCES destinations (id) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_educational_submitted_by_id FOREIGN KEY (submitted_by_id) REFERENCES users (id) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_educational_validated_by_id FOREIGN KEY (validated_by_id) REFERENCES users (id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 8: tourism_events
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS tourism_events (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    destination_id BIGINT UNSIGNED NOT NULL,
    stakeholder_id BIGINT UNSIGNED NOT NULL,
    title VARCHAR(255) NOT NULL,
    description LONGTEXT NOT NULL,
    start_date DATETIME NOT NULL,
    end_date DATETIME NOT NULL,
    location VARCHAR(255) NULL DEFAULT NULL,
    status VARCHAR(100) NOT NULL DEFAULT 'planning',
    expected_participants INT UNSIGNED NULL DEFAULT NULL,
    actual_participants INT UNSIGNED NOT NULL DEFAULT 0,
    outcomes LONGTEXT NULL DEFAULT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (id),
    KEY destination_id (destination_id),
    KEY stakeholder_id (stakeholder_id),
    KEY idx_status (status),
    KEY idx_dates (start_date, end_date),
    CONSTRAINT fk_tourism_events_destination_id FOREIGN KEY (destination_id) REFERENCES destinations (id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_tourism_events_stakeholder_id FOREIGN KEY (stakeholder_id) REFERENCES users (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 9: event_participants
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS event_participants (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    tourism_event_id BIGINT UNSIGNED NOT NULL,
    status VARCHAR(100) NOT NULL DEFAULT 'pending',
    registered_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY unique_participant (user_id, tourism_event_id),
    KEY tourism_event_id (tourism_event_id),
    KEY idx_status (status),
    CONSTRAINT fk_event_participants_user_id FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_event_participants_tourism_event_id FOREIGN KEY (tourism_event_id) REFERENCES tourism_events (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 10: conservation_activities
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS conservation_activities (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    destination_id BIGINT UNSIGNED NOT NULL,
    stakeholder_id BIGINT UNSIGNED NOT NULL,
    title VARCHAR(255) NOT NULL,
    description LONGTEXT NOT NULL,
    category VARCHAR(100) NOT NULL DEFAULT 'other',
    status VARCHAR(100) NOT NULL DEFAULT 'planned',
    start_date DATETIME NOT NULL,
    end_date DATETIME NULL DEFAULT NULL,
    volunteers_count INT UNSIGNED NOT NULL DEFAULT 0,
    results LONGTEXT NULL DEFAULT NULL,
    image VARCHAR(255) NULL DEFAULT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (id),
    KEY destination_id (destination_id),
    KEY stakeholder_id (stakeholder_id),
    KEY idx_status (status),
    KEY idx_category (category),
    KEY idx_dates (start_date, end_date),
    CONSTRAINT fk_conservation_activities_destination_id FOREIGN KEY (destination_id) REFERENCES destinations (id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_conservation_activities_stakeholder_id FOREIGN KEY (stakeholder_id) REFERENCES users (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 11: volunteers
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS volunteers (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    conservation_activity_id BIGINT UNSIGNED NOT NULL,
    status VARCHAR(100) NOT NULL DEFAULT 'pending',
    motivation LONGTEXT NULL DEFAULT NULL,
    hours_contributed INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY unique_volunteer (user_id, conservation_activity_id),
    KEY conservation_activity_id (conservation_activity_id),
    KEY idx_status (status),
    CONSTRAINT fk_volunteers_user_id FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_volunteers_conservation_activity_id FOREIGN KEY (conservation_activity_id) REFERENCES conservation_activities (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 12: environmental_reports
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS environmental_reports (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    destination_id BIGINT UNSIGNED NOT NULL,
    stakeholder_id BIGINT UNSIGNED NOT NULL,
    report_type VARCHAR(100) NOT NULL DEFAULT 'other',
    description LONGTEXT NOT NULL,
    impact LONGTEXT NULL DEFAULT NULL,
    severity VARCHAR(100) NOT NULL DEFAULT 'medium',
    status VARCHAR(100) NOT NULL DEFAULT 'reported',
    image VARCHAR(255) NULL DEFAULT NULL,
    reported_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    resolved_at DATETIME NULL DEFAULT NULL,
    action_taken LONGTEXT NULL DEFAULT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (id),
    KEY destination_id (destination_id),
    KEY stakeholder_id (stakeholder_id),
    KEY idx_status (status),
    KEY idx_severity (severity),
    KEY idx_report_type (report_type),
    KEY idx_reported_at (reported_at),
    CONSTRAINT fk_environmental_reports_destination_id FOREIGN KEY (destination_id) REFERENCES destinations (id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_environmental_reports_stakeholder_id FOREIGN KEY (stakeholder_id) REFERENCES users (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 13: password_reset_tokens
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS password_reset_tokens (
    email VARCHAR(255) NOT NULL PRIMARY KEY,
    token VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    KEY idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 14: sessions
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS sessions (
    id VARCHAR(255) NOT NULL PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL DEFAULT NULL,
    ip_address VARCHAR(45) NULL DEFAULT NULL,
    user_agent LONGTEXT NULL DEFAULT NULL,
    payload LONGTEXT NOT NULL,
    last_activity INT NOT NULL,
    KEY user_id (user_id),
    KEY idx_last_activity (last_activity),
    CONSTRAINT fk_sessions_user_id FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 15: personal_access_tokens
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS personal_access_tokens (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    tokenable_type VARCHAR(255) NOT NULL,
    tokenable_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    token VARCHAR(64) NOT NULL,
    abilities LONGTEXT NULL DEFAULT NULL,
    last_used_at TIMESTAMP NULL DEFAULT NULL,
    expires_at TIMESTAMP NULL DEFAULT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY token (token),
    KEY idx_tokenable (tokenable_type, tokenable_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 16: cache
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS cache (
    cache_key VARCHAR(255) NOT NULL PRIMARY KEY,
    value LONGTEXT NOT NULL,
    expiration INT NOT NULL,
    KEY idx_expiration (expiration)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 17: jobs
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS jobs (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    queue VARCHAR(255) NOT NULL,
    payload LONGTEXT NOT NULL,
    attempts TINYINT UNSIGNED NOT NULL,
    reserved_at INT UNSIGNED NULL DEFAULT NULL,
    available_at INT UNSIGNED NOT NULL,
    created_at INT UNSIGNED NOT NULL,
    PRIMARY KEY (id),
    KEY idx_queue (queue),
    KEY idx_reserved_at (reserved_at),
    KEY idx_available_at (available_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 18: job_batches
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS job_batches (
    id VARCHAR(255) NOT NULL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    total_jobs INT NOT NULL,
    pending_jobs INT NOT NULL,
    failed_jobs INT NOT NULL,
    failed_job_ids LONGTEXT NOT NULL,
    options LONGTEXT NULL DEFAULT NULL,
    cancelled_at TIMESTAMP NULL DEFAULT NULL,
    created_at INT NOT NULL,
    finished_at INT NULL DEFAULT NULL,
    KEY idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- VIEWS
-- ════════════════════════════════════════════════════════════════════════════════════════════════

-- View: Destination Statistics
DROP VIEW IF EXISTS v_destination_stats;
CREATE VIEW v_destination_stats AS
SELECT 
    d.id,
    d.name,
    d.location,
    d.status,
    COUNT(DISTINCT a.id) as total_assets,
    COUNT(DISTINCT vt.id) as total_virtual_tours,
    COUNT(DISTINCT te.id) as total_events,
    COUNT(DISTINCT ca.id) as total_activities,
    COUNT(DISTINCT ec.id) as total_contents,
    COUNT(DISTINCT er.id) as total_reports,
    d.view_count,
    d.created_at,
    d.updated_at
FROM destinations d
LEFT JOIN assets a ON d.id = a.destination_id
LEFT JOIN virtual_tours vt ON d.id = vt.destination_id
LEFT JOIN tourism_events te ON d.id = te.destination_id
LEFT JOIN conservation_activities ca ON d.id = ca.destination_id
LEFT JOIN educational_contents ec ON d.id = ec.destination_id
LEFT JOIN environmental_reports er ON d.id = er.destination_id
GROUP BY d.id, d.name, d.location, d.status, d.view_count, d.created_at, d.updated_at;

-- View: User Activity Summary
DROP VIEW IF EXISTS v_user_activity;
CREATE VIEW v_user_activity AS
SELECT 
    u.id,
    u.name,
    u.email,
    u.roles,
    COUNT(DISTINCT uvt.virtual_tour_id) as tours_completed,
    COUNT(DISTINCT ep.tourism_event_id) as events_joined,
    COUNT(DISTINCT v.conservation_activity_id) as activities_volunteered,
    COUNT(DISTINCT CASE WHEN ec.submitted_by_id = u.id THEN ec.id END) as contents_submitted,
    COUNT(DISTINCT CASE WHEN ec.validated_by_id = u.id THEN ec.id END) as contents_validated,
    u.created_at
FROM users u
LEFT JOIN user_virtual_tour uvt ON u.id = uvt.user_id
LEFT JOIN event_participants ep ON u.id = ep.user_id
LEFT JOIN volunteers v ON u.id = v.user_id
LEFT JOIN educational_contents ec ON u.id = ec.submitted_by_id
GROUP BY u.id, u.name, u.email, u.roles, u.created_at;

-- View: Virtual Tour Details with Stats
DROP VIEW IF EXISTS v_virtual_tour_stats;
CREATE VIEW v_virtual_tour_stats AS
SELECT 
    vt.id,
    vt.destination_id,
    d.name as destination_name,
    vt.name,
    vt.slug,
    vt.difficulty,
    vt.status,
    vt.duration,
    COUNT(DISTINCT ts.id) as total_spots,
    COUNT(DISTINCT uvt.user_id) as completed_by_users,
    vt.completion_count,
    vt.created_at
FROM virtual_tours vt
LEFT JOIN destinations d ON vt.destination_id = d.id
LEFT JOIN tour_spots ts ON vt.id = ts.virtual_tour_id
LEFT JOIN user_virtual_tour uvt ON vt.id = uvt.virtual_tour_id
GROUP BY vt.id, vt.destination_id, d.name, vt.name, vt.slug, vt.difficulty, vt.status, vt.duration, vt.completion_count, vt.created_at;

-- View: Event Statistics
DROP VIEW IF EXISTS v_event_stats;
CREATE VIEW v_event_stats AS
SELECT 
    te.id,
    te.destination_id,
    d.name as destination_name,
    te.title,
    te.status,
    te.expected_participants,
    COUNT(ep.id) as actual_registered,
    COUNT(CASE WHEN ep.status = 'confirmed' THEN 1 END) as confirmed_participants,
    te.created_at,
    te.start_date
FROM tourism_events te
LEFT JOIN destinations d ON te.destination_id = d.id
LEFT JOIN event_participants ep ON te.id = ep.tourism_event_id
GROUP BY te.id, te.destination_id, d.name, te.title, te.status, te.expected_participants, te.created_at, te.start_date;

-- View: Conservation Activity Details
DROP VIEW IF EXISTS v_conservation_activity_stats;
CREATE VIEW v_conservation_activity_stats AS
SELECT 
    ca.id,
    ca.destination_id,
    d.name as destination_name,
    ca.title,
    ca.category,
    ca.status,
    COUNT(DISTINCT v.id) as total_volunteers,
    SUM(v.hours_contributed) as total_hours_contributed,
    ca.volunteers_count,
    ca.created_at,
    ca.start_date
FROM conservation_activities ca
LEFT JOIN destinations d ON ca.destination_id = d.id
LEFT JOIN volunteers v ON ca.id = v.conservation_activity_id
GROUP BY ca.id, ca.destination_id, d.name, ca.title, ca.category, ca.status, ca.volunteers_count, ca.created_at, ca.start_date;

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- DATABASE INSTALLATION COMPLETE
-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- 
-- Total Tables: 18
--   - Core Application: 12 (users, destinations, assets, virtual_tours, tour_spots, user_virtual_tour,
--                            educational_contents, tourism_events, event_participants, 
--                            conservation_activities, volunteers, environmental_reports)
--   - Laravel Framework: 6 (password_reset_tokens, sessions, personal_access_tokens, cache, jobs, job_batches)
--
-- Total Views: 4
--   - v_destination_stats
--   - v_user_activity
--   - v_virtual_tour_stats
--   - v_event_stats
--   - v_conservation_activity_stats
--
-- Key Features:
--   ✓ Cascading deletes for referential integrity
--   ✓ Optimized indexes for query performance
--   ✓ JSON support for flexible data storage
--   ✓ UTF8MB4 encoding for multi-language support
--   ✓ Timestamp tracking for audit logs
--   ✓ Comprehensive views for reporting
--
-- Ready for production deployment!
-- ════════════════════════════════════════════════════════════════════════════════════════════════
