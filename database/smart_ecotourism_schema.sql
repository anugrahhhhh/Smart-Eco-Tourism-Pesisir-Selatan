-- ====================================
-- Smart Ecotourism Platform - Database Schema
-- ====================================

-- ====================================
-- 1. USERS TABLE
-- ====================================
CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    roles JSON,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100) NULL,
    phone VARCHAR(20) NULL,
    address TEXT NULL,
    avatar VARCHAR(255) NULL,
    google_id VARCHAR(255) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_email (email),
    INDEX idx_roles (roles(100))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- 2. DESTINATIONS TABLE
-- ====================================
CREATE TABLE IF NOT EXISTS destinations (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    description LONGTEXT NOT NULL,
    full_description LONGTEXT NULL,
    location VARCHAR(255) NOT NULL,
    latitude DECIMAL(10, 8) NOT NULL,
    longitude DECIMAL(11, 8) NOT NULL,
    thumbnail VARCHAR(255) NULL,
    gallery JSON NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'active' COMMENT 'active, inactive',
    view_count INT DEFAULT 0,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_slug (slug),
    INDEX idx_status (status),
    INDEX idx_location (location)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- 3. ASSETS TABLE
-- ====================================
CREATE TABLE IF NOT EXISTS assets (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    destination_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    type VARCHAR(100) NOT NULL COMMENT 'model_3d, panorama_360, texture, audio',
    file_path VARCHAR(255) NOT NULL,
    file_type VARCHAR(100) NULL,
    file_size INT NULL COMMENT 'File size in bytes',
    description LONGTEXT NULL,
    metadata JSON NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE,
    INDEX idx_destination (destination_id),
    INDEX idx_type (type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- 4. VIRTUAL TOURS TABLE
-- ====================================
CREATE TABLE IF NOT EXISTS virtual_tours (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    destination_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    description LONGTEXT NOT NULL,
    thumbnail VARCHAR(255) NULL,
    duration INT DEFAULT 0 COMMENT 'Duration in minutes',
    difficulty VARCHAR(50) NOT NULL DEFAULT 'easy' COMMENT 'easy, moderate, hard',
    status VARCHAR(50) NOT NULL DEFAULT 'active' COMMENT 'active, inactive',
    completion_count INT DEFAULT 0,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE,
    INDEX idx_destination (destination_id),
    INDEX idx_slug (slug),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- 5. TOUR SPOTS TABLE
-- ====================================
CREATE TABLE IF NOT EXISTS tour_spots (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    virtual_tour_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    order INT DEFAULT 0,
    description LONGTEXT NOT NULL,
    panorama_image VARCHAR(255) NOT NULL,
    position_x DECIMAL(10, 2) NULL COMMENT '3D X coordinate',
    position_y DECIMAL(10, 2) NULL COMMENT '3D Y coordinate',
    position_z DECIMAL(10, 2) NULL COMMENT '3D Z coordinate',
    hotspots JSON NULL,
    audio_guide LONGTEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (virtual_tour_id) REFERENCES virtual_tours(id) ON DELETE CASCADE,
    INDEX idx_tour (virtual_tour_id),
    INDEX idx_order (order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- 6. USER VIRTUAL TOUR TABLE (Many-to-Many)
-- ====================================
CREATE TABLE IF NOT EXISTS user_virtual_tour (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    virtual_tour_id BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (virtual_tour_id) REFERENCES virtual_tours(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_tour (user_id, virtual_tour_id),
    INDEX idx_user (user_id),
    INDEX idx_tour (virtual_tour_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- 7. EDUCATIONAL CONTENTS TABLE
-- ====================================
CREATE TABLE IF NOT EXISTS educational_contents (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    destination_id BIGINT UNSIGNED NULL,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    type VARCHAR(100) NULL COMMENT 'article, video',
    content LONGTEXT NULL,
    video_url VARCHAR(500) NULL,
    journal_url VARCHAR(500) NULL,
    thumbnail VARCHAR(255) NULL,
    media JSON NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'draft' COMMENT 'published, draft',
    view_count INT DEFAULT 0,
    submitted_by_id BIGINT UNSIGNED NULL,
    validated_by_id BIGINT UNSIGNED NULL,
    validation_status VARCHAR(50) NOT NULL DEFAULT 'pending' COMMENT 'pending, approved, rejected',
    validation_notes LONGTEXT NULL,
    validated_at TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE SET NULL,
    FOREIGN KEY (submitted_by_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (validated_by_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_destination (destination_id),
    INDEX idx_slug (slug),
    INDEX idx_status (status),
    INDEX idx_submitted_by (submitted_by_id),
    INDEX idx_validated_by (validated_by_id),
    INDEX idx_validation_status (validation_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- 8. TOURISM EVENTS TABLE
-- ====================================
CREATE TABLE IF NOT EXISTS tourism_events (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    destination_id BIGINT UNSIGNED NOT NULL,
    stakeholder_id BIGINT UNSIGNED NOT NULL,
    title VARCHAR(255) NOT NULL,
    description LONGTEXT NOT NULL,
    start_date DATETIME NOT NULL,
    end_date DATETIME NOT NULL,
    location VARCHAR(255) NULL,
    status VARCHAR(100) NOT NULL DEFAULT 'planning' COMMENT 'planning, ongoing, completed, cancelled',
    expected_participants INT NULL,
    actual_participants INT DEFAULT 0,
    outcomes LONGTEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE,
    FOREIGN KEY (stakeholder_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_destination (destination_id),
    INDEX idx_stakeholder (stakeholder_id),
    INDEX idx_status (status),
    INDEX idx_dates (start_date, end_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- 9. EVENT PARTICIPANTS TABLE
-- ====================================
CREATE TABLE IF NOT EXISTS event_participants (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    tourism_event_id BIGINT UNSIGNED NOT NULL,
    status VARCHAR(100) NOT NULL DEFAULT 'pending' COMMENT 'pending, confirmed, cancelled',
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (tourism_event_id) REFERENCES tourism_events(id) ON DELETE CASCADE,
    UNIQUE KEY unique_participant (user_id, tourism_event_id),
    INDEX idx_user (user_id),
    INDEX idx_event (tourism_event_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- 10. CONSERVATION ACTIVITIES TABLE
-- ====================================
CREATE TABLE IF NOT EXISTS conservation_activities (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    destination_id BIGINT UNSIGNED NOT NULL,
    stakeholder_id BIGINT UNSIGNED NOT NULL,
    title VARCHAR(255) NOT NULL,
    description LONGTEXT NOT NULL,
    category VARCHAR(100) NOT NULL DEFAULT 'other' COMMENT 'wildlife, marine, forest, coastal, other',
    status VARCHAR(100) NOT NULL DEFAULT 'planned' COMMENT 'planned, in_progress, completed',
    start_date DATETIME NOT NULL,
    end_date DATETIME NULL,
    volunteers_count INT DEFAULT 0,
    results LONGTEXT NULL,
    image VARCHAR(255) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE,
    FOREIGN KEY (stakeholder_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_destination (destination_id),
    INDEX idx_stakeholder (stakeholder_id),
    INDEX idx_status (status),
    INDEX idx_category (category),
    INDEX idx_dates (start_date, end_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- 11. VOLUNTEERS TABLE
-- ====================================
CREATE TABLE IF NOT EXISTS volunteers (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    conservation_activity_id BIGINT UNSIGNED NOT NULL,
    status VARCHAR(100) NOT NULL DEFAULT 'pending' COMMENT 'pending, active, completed, cancelled',
    motivation LONGTEXT NULL,
    hours_contributed INT DEFAULT 0,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (conservation_activity_id) REFERENCES conservation_activities(id) ON DELETE CASCADE,
    UNIQUE KEY unique_volunteer (user_id, conservation_activity_id),
    INDEX idx_user (user_id),
    INDEX idx_activity (conservation_activity_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- 12. ENVIRONMENTAL REPORTS TABLE
-- ====================================
CREATE TABLE IF NOT EXISTS environmental_reports (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    destination_id BIGINT UNSIGNED NOT NULL,
    stakeholder_id BIGINT UNSIGNED NOT NULL,
    report_type VARCHAR(100) NOT NULL DEFAULT 'other' COMMENT 'damage, trash, pollution, wildlife, visitor_hotspot, other',
    description LONGTEXT NOT NULL,
    impact LONGTEXT NULL,
    severity VARCHAR(100) NOT NULL DEFAULT 'medium' COMMENT 'low, medium, high, critical',
    status VARCHAR(100) NOT NULL DEFAULT 'reported' COMMENT 'reported, investigating, resolved',
    image VARCHAR(255) NULL,
    reported_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    resolved_at DATETIME NULL,
    action_taken LONGTEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE,
    FOREIGN KEY (stakeholder_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_destination (destination_id),
    INDEX idx_stakeholder (stakeholder_id),
    INDEX idx_status (status),
    INDEX idx_severity (severity),
    INDEX idx_report_type (report_type),
    INDEX idx_reported_at (reported_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- 13. PASSWORD RESET TOKENS TABLE
-- ====================================
CREATE TABLE IF NOT EXISTS password_reset_tokens (
    email VARCHAR(255) PRIMARY KEY,
    token VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL,
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- 14. SESSIONS TABLE
-- ====================================
CREATE TABLE IF NOT EXISTS sessions (
    id VARCHAR(255) PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL,
    ip_address VARCHAR(45) NULL,
    user_agent LONGTEXT NULL,
    payload LONGTEXT NOT NULL,
    last_activity INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_last_activity (last_activity)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- 15. PERSONAL ACCESS TOKENS TABLE (Laravel Sanctum)
-- ====================================
CREATE TABLE IF NOT EXISTS personal_access_tokens (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    tokenable_type VARCHAR(255) NOT NULL,
    tokenable_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    token VARCHAR(64) NOT NULL UNIQUE,
    abilities LONGTEXT NULL,
    last_used_at TIMESTAMP NULL,
    expires_at TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_tokenable (tokenable_type, tokenable_id),
    INDEX idx_token (token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- 16. CACHE TABLE
-- ====================================
CREATE TABLE IF NOT EXISTS cache (
    cache_key VARCHAR(255) PRIMARY KEY,
    value LONGTEXT NOT NULL,
    expiration INT NOT NULL,
    INDEX idx_expiration (expiration)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- 17. JOBS TABLE
-- ====================================
CREATE TABLE IF NOT EXISTS jobs (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    queue VARCHAR(255) NOT NULL,
    payload LONGTEXT NOT NULL,
    attempts TINYINT UNSIGNED NOT NULL,
    reserved_at INT UNSIGNED NULL,
    available_at INT UNSIGNED NOT NULL,
    created_at INT UNSIGNED NOT NULL,
    INDEX idx_queue (queue),
    INDEX idx_reserved_at (reserved_at),
    INDEX idx_available_at (available_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- 18. JOB BATCHES TABLE
-- ====================================
CREATE TABLE IF NOT EXISTS job_batches (
    id VARCHAR(255) PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    total_jobs INT NOT NULL,
    pending_jobs INT NOT NULL,
    failed_jobs INT NOT NULL,
    failed_job_ids LONGTEXT NOT NULL,
    options LONGTEXT NULL,
    cancelled_at TIMESTAMP NULL,
    created_at INT NOT NULL,
    finished_at INT NULL,
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- VIEWS & STATISTICS
-- ====================================

-- View: Destination Statistics
CREATE OR REPLACE VIEW v_destination_stats AS
SELECT 
    d.id,
    d.name,
    d.location,
    COUNT(DISTINCT vt.id) as total_virtual_tours,
    COUNT(DISTINCT te.id) as total_events,
    COUNT(DISTINCT ca.id) as total_activities,
    COUNT(DISTINCT ec.id) as total_contents,
    COUNT(DISTINCT er.id) as total_reports,
    d.view_count,
    d.created_at,
    d.updated_at
FROM destinations d
LEFT JOIN virtual_tours vt ON d.id = vt.destination_id
LEFT JOIN tourism_events te ON d.id = te.destination_id
LEFT JOIN conservation_activities ca ON d.id = ca.destination_id
LEFT JOIN educational_contents ec ON d.id = ec.destination_id
LEFT JOIN environmental_reports er ON d.id = er.destination_id
GROUP BY d.id;

-- View: User Activity Summary
CREATE OR REPLACE VIEW v_user_activity AS
SELECT 
    u.id,
    u.name,
    u.email,
    u.roles,
    COUNT(DISTINCT uvt.virtual_tour_id) as tours_completed,
    COUNT(DISTINCT ep.tourism_event_id) as events_joined,
    COUNT(DISTINCT v.conservation_activity_id) as activities_volunteered,
    COUNT(DISTINCT ec.id) as contents_submitted,
    u.created_at
FROM users u
LEFT JOIN user_virtual_tour uvt ON u.id = uvt.user_id
LEFT JOIN event_participants ep ON u.id = ep.user_id
LEFT JOIN volunteers v ON u.id = v.user_id
LEFT JOIN educational_contents ec ON u.id = ec.submitted_by_id
GROUP BY u.id;

-- ====================================
-- SAMPLE DATA (Optional - for testing)
-- ====================================

-- Insert sample destination
INSERT INTO destinations (name, slug, description, full_description, location, latitude, longitude, thumbnail, status)
VALUES (
    'Raja Ampat Islands',
    'raja-ampat-islands',
    'Explore the pristine waters and marine biodiversity',
    'Raja Ampat is a regency comprising over 1,500 islands and is home to some of the most biodiverse coral reefs.',
    'West Papua, Indonesia',
    -0.9062,
    130.9147,
    'https://example.com/raja-ampat.jpg',
    'active'
) ON DUPLICATE KEY UPDATE updated_at = NOW();

-- ====================================
-- END OF SCHEMA
-- ====================================
