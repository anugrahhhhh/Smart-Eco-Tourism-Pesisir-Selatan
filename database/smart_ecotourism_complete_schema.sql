-- ================================================================================================
-- SMART ECOTOURISM PLATFORM - COMPLETE CLASS DIAGRAM SQL SCHEMA
-- Database: smart_ecotourism
-- Description: Comprehensive database schema representing all classes and relationships
-- Created: December 2025
-- ================================================================================================

SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;
SET sql_mode = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 1: USERS - User Account Management with RBAC
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY COMMENT 'User unique identifier',
    name VARCHAR(255) NOT NULL COMMENT 'User full name',
    email VARCHAR(255) NOT NULL UNIQUE COMMENT 'Email address (unique constraint)',
    roles JSON NULL COMMENT 'JSON array of roles: [tourist, admin, stakeholder]',
    email_verified_at TIMESTAMP NULL COMMENT 'Email verification timestamp',
    password VARCHAR(255) NOT NULL COMMENT 'Hashed password using Bcrypt',
    remember_token VARCHAR(100) NULL COMMENT 'Remember me token',
    phone VARCHAR(20) NULL COMMENT 'Contact phone number (optional)',
    address TEXT NULL COMMENT 'User street address (optional)',
    avatar VARCHAR(255) NULL COMMENT 'Profile avatar image URL (optional)',
    google_id VARCHAR(255) NULL COMMENT 'Google OAuth integration ID (optional)',
    created_at TIMESTAMP NULL COMMENT 'Record creation timestamp',
    updated_at TIMESTAMP NULL COMMENT 'Last record update timestamp',
    
    KEY idx_email (email) COMMENT 'Email lookup for authentication',
    KEY idx_google_id (google_id) COMMENT 'Google OAuth lookup',
    KEY idx_roles (roles(100)) COMMENT 'Partial index for JSON roles'
    
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='User accounts with role-based access control (RBAC)';

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 2: DESTINATIONS - Main Tourism Entity Hub
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS destinations (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY COMMENT 'Destination unique identifier',
    name VARCHAR(255) NOT NULL COMMENT 'Destination name/title',
    slug VARCHAR(255) NOT NULL UNIQUE COMMENT 'URL-friendly slug (auto-generated from name)',
    description LONGTEXT NOT NULL COMMENT 'Short description of destination',
    full_description LONGTEXT NULL COMMENT 'Detailed full description (optional)',
    location VARCHAR(255) NULL COMMENT 'Location address or region name (nullable)',
    latitude DECIMAL(10, 8) NOT NULL COMMENT 'Geographic latitude coordinate',
    longitude DECIMAL(11, 8) NOT NULL COMMENT 'Geographic longitude coordinate',
    thumbnail VARCHAR(255) NULL COMMENT 'Primary destination image URL (optional)',
    gallery JSON NULL COMMENT 'JSON array of gallery image URLs',
    status VARCHAR(50) NOT NULL DEFAULT 'active' COMMENT 'Status: active or inactive',
    view_count INT UNSIGNED DEFAULT 0 COMMENT 'Total number of views (analytics)',
    created_at TIMESTAMP NULL COMMENT 'Record creation timestamp',
    updated_at TIMESTAMP NULL COMMENT 'Last record update timestamp',
    
    UNIQUE KEY unique_slug (slug) COMMENT 'URL slug must be unique',
    KEY idx_status (status) COMMENT 'Filter by destination status',
    KEY idx_location (location) COMMENT 'Search by location',
    KEY idx_created_at (created_at) COMMENT 'Chronological ordering'
    
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Ecotourism destination information';

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 3: ASSETS - Digital Assets (3D Models, Images, Audio)
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS assets (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY COMMENT 'Asset unique identifier',
    destination_id BIGINT UNSIGNED NOT NULL COMMENT 'Foreign key to destinations table',
    name VARCHAR(255) NOT NULL COMMENT 'Asset name/title',
    type VARCHAR(100) NOT NULL COMMENT 'Asset type: model_3d, panorama_360, texture, audio',
    file_path VARCHAR(255) NOT NULL COMMENT 'File path or storage location',
    file_type VARCHAR(100) NULL COMMENT 'MIME type (e.g., model/gltf+json)',
    file_size INT UNSIGNED NULL COMMENT 'File size in bytes',
    description LONGTEXT NULL COMMENT 'Asset description (optional)',
    metadata JSON NULL COMMENT 'Additional metadata in JSON format',
    created_at TIMESTAMP NULL COMMENT 'Record creation timestamp',
    updated_at TIMESTAMP NULL COMMENT 'Last record update timestamp',
    
    CONSTRAINT fk_assets_destination_id FOREIGN KEY (destination_id)
        REFERENCES destinations(id) ON DELETE CASCADE ON UPDATE CASCADE COMMENT 'Cascade delete when destination removed',
    KEY idx_destination (destination_id) COMMENT 'Filter assets by destination',
    KEY idx_type (type) COMMENT 'Filter assets by type',
    KEY idx_created_at (created_at) COMMENT 'Chronological ordering'
    
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Digital assets (3D models, panoramas, audio files)';

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 4: VIRTUAL TOURS - 3D Interactive Tours
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS virtual_tours (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY COMMENT 'Virtual tour unique identifier',
    destination_id BIGINT UNSIGNED NOT NULL COMMENT 'Foreign key to destinations table',
    name VARCHAR(255) NOT NULL COMMENT 'Tour name/title',
    slug VARCHAR(255) NOT NULL UNIQUE COMMENT 'URL slug for the tour',
    description LONGTEXT NOT NULL COMMENT 'Detailed tour description',
    thumbnail VARCHAR(255) NULL COMMENT 'Tour cover image URL (optional)',
    duration INT UNSIGNED DEFAULT 0 COMMENT 'Estimated tour duration in minutes',
    difficulty VARCHAR(50) NOT NULL DEFAULT 'easy' COMMENT 'Difficulty level: easy, moderate, hard',
    status VARCHAR(50) NOT NULL DEFAULT 'active' COMMENT 'Status: active or inactive',
    completion_count INT UNSIGNED DEFAULT 0 COMMENT 'Number of users who completed this tour',
    created_at TIMESTAMP NULL COMMENT 'Record creation timestamp',
    updated_at TIMESTAMP NULL COMMENT 'Last record update timestamp',
    
    CONSTRAINT fk_virtual_tours_destination_id FOREIGN KEY (destination_id)
        REFERENCES destinations(id) ON DELETE CASCADE ON UPDATE CASCADE COMMENT 'Cascade delete when destination removed',
    UNIQUE KEY unique_slug (slug) COMMENT 'Tour slug must be unique',
    KEY idx_destination (destination_id) COMMENT 'Filter tours by destination',
    KEY idx_status (status) COMMENT 'Filter by tour status',
    KEY idx_difficulty (difficulty) COMMENT 'Filter by difficulty level'
    
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='3D immersive virtual tours';

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 5: TOUR SPOTS - Interactive Hotspots in Virtual Tours
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS tour_spots (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY COMMENT 'Tour spot unique identifier',
    virtual_tour_id BIGINT UNSIGNED NOT NULL COMMENT 'Foreign key to virtual_tours table',
    name VARCHAR(255) NOT NULL COMMENT 'Hotspot name/label',
    order INT UNSIGNED DEFAULT 0 COMMENT 'Order/sequence of hotspot in tour',
    description LONGTEXT NOT NULL COMMENT 'Detailed description of hotspot',
    panorama_image VARCHAR(255) NOT NULL COMMENT 'Panoramic 360-degree image URL',
    position_x DECIMAL(10, 2) NULL COMMENT '3D X-axis coordinate (optional)',
    position_y DECIMAL(10, 2) NULL COMMENT '3D Y-axis coordinate (optional)',
    position_z DECIMAL(10, 2) NULL COMMENT '3D Z-axis coordinate (optional)',
    hotspots JSON NULL COMMENT 'JSON array of interactive hotspots and markers',
    audio_guide LONGTEXT NULL COMMENT 'Audio guide content or URL (optional)',
    created_at TIMESTAMP NULL COMMENT 'Record creation timestamp',
    updated_at TIMESTAMP NULL COMMENT 'Last record update timestamp',
    
    CONSTRAINT fk_tour_spots_virtual_tour_id FOREIGN KEY (virtual_tour_id)
        REFERENCES virtual_tours(id) ON DELETE CASCADE ON UPDATE CASCADE COMMENT 'Cascade delete when tour removed',
    KEY idx_virtual_tour (virtual_tour_id) COMMENT 'Filter spots by virtual tour',
    KEY idx_order (order) COMMENT 'Sort spots by order'
    
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Interactive hotspots and waypoints in virtual tours';

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 6: USER VIRTUAL TOUR - Many-to-Many Pivot Table
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS user_virtual_tour (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY COMMENT 'Pivot record identifier',
    user_id BIGINT UNSIGNED NOT NULL COMMENT 'Foreign key to users table',
    virtual_tour_id BIGINT UNSIGNED NOT NULL COMMENT 'Foreign key to virtual_tours table',
    created_at TIMESTAMP NULL COMMENT 'Record creation timestamp',
    updated_at TIMESTAMP NULL COMMENT 'Last record update timestamp',
    
    CONSTRAINT fk_user_virtual_tour_user_id FOREIGN KEY (user_id)
        REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE COMMENT 'Cascade delete when user removed',
    CONSTRAINT fk_user_virtual_tour_virtual_tour_id FOREIGN KEY (virtual_tour_id)
        REFERENCES virtual_tours(id) ON DELETE CASCADE ON UPDATE CASCADE COMMENT 'Cascade delete when tour removed',
    UNIQUE KEY unique_user_tour (user_id, virtual_tour_id) COMMENT 'Prevent duplicate entries',
    KEY idx_user (user_id) COMMENT 'Filter completions by user',
    KEY idx_virtual_tour (virtual_tour_id) COMMENT 'Filter completions by tour'
    
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='User virtual tour completion tracking (Many-to-Many)';

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 7: EDUCATIONAL CONTENTS - Learning Resources with Validation Workflow
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS educational_contents (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY COMMENT 'Content unique identifier',
    destination_id BIGINT UNSIGNED NULL COMMENT 'Foreign key to destinations table (optional)',
    title VARCHAR(255) NOT NULL COMMENT 'Content title',
    slug VARCHAR(255) NOT NULL UNIQUE COMMENT 'URL-friendly slug',
    type VARCHAR(100) NULL COMMENT 'Content type: article, video',
    content LONGTEXT NULL COMMENT 'Main text content (optional)',
    video_url VARCHAR(500) NULL COMMENT 'YouTube or external video URL (optional)',
    journal_url VARCHAR(500) NULL COMMENT 'Research journal or PDF URL (optional)',
    thumbnail VARCHAR(255) NULL COMMENT 'Cover image URL (optional)',
    media JSON NULL COMMENT 'JSON array of additional media URLs',
    status VARCHAR(50) NOT NULL DEFAULT 'draft' COMMENT 'Status: published, draft',
    view_count INT UNSIGNED DEFAULT 0 COMMENT 'Total number of views',
    submitted_by_id BIGINT UNSIGNED NULL COMMENT 'Foreign key to users (content creator)',
    validated_by_id BIGINT UNSIGNED NULL COMMENT 'Foreign key to users (admin validator)',
    validation_status VARCHAR(50) NOT NULL DEFAULT 'pending' COMMENT 'Validation status: pending, approved, rejected',
    validation_notes LONGTEXT NULL COMMENT 'Admin feedback or rejection reason',
    validated_at TIMESTAMP NULL COMMENT 'Timestamp when content was validated',
    created_at TIMESTAMP NULL COMMENT 'Record creation timestamp',
    updated_at TIMESTAMP NULL COMMENT 'Last record update timestamp',
    
    CONSTRAINT fk_educational_destination_id FOREIGN KEY (destination_id)
        REFERENCES destinations(id) ON DELETE SET NULL ON UPDATE CASCADE COMMENT 'Set to NULL when destination deleted',
    CONSTRAINT fk_educational_submitted_by FOREIGN KEY (submitted_by_id)
        REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE COMMENT 'Set to NULL when user deleted',
    CONSTRAINT fk_educational_validated_by FOREIGN KEY (validated_by_id)
        REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE COMMENT 'Set to NULL when user deleted',
    UNIQUE KEY unique_slug (slug) COMMENT 'Slug must be unique',
    KEY idx_destination (destination_id) COMMENT 'Filter by destination',
    KEY idx_status (status) COMMENT 'Filter by publication status',
    KEY idx_validation_status (validation_status) COMMENT 'Filter by validation status',
    KEY idx_submitted_by (submitted_by_id) COMMENT 'Filter by content creator',
    KEY idx_validated_by (validated_by_id) COMMENT 'Filter by validator'
    
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Educational content with validation workflow';

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 8: TOURISM EVENTS - Events Organized by Stakeholders
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS tourism_events (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY COMMENT 'Event unique identifier',
    destination_id BIGINT UNSIGNED NOT NULL COMMENT 'Foreign key to destinations table',
    stakeholder_id BIGINT UNSIGNED NOT NULL COMMENT 'Foreign key to users (organizer/stakeholder)',
    title VARCHAR(255) NOT NULL COMMENT 'Event title',
    description LONGTEXT NOT NULL COMMENT 'Detailed event description',
    start_date DATETIME NOT NULL COMMENT 'Event start date and time',
    end_date DATETIME NOT NULL COMMENT 'Event end date and time',
    location VARCHAR(255) NULL COMMENT 'Event location address (optional)',
    status VARCHAR(100) NOT NULL DEFAULT 'planning' COMMENT 'Status: planning, ongoing, completed, cancelled',
    expected_participants INT UNSIGNED NULL COMMENT 'Expected number of participants',
    actual_participants INT UNSIGNED DEFAULT 0 COMMENT 'Actual number of participants',
    outcomes LONGTEXT NULL COMMENT 'Event outcomes and results (optional)',
    created_at TIMESTAMP NULL COMMENT 'Record creation timestamp',
    updated_at TIMESTAMP NULL COMMENT 'Last record update timestamp',
    
    CONSTRAINT fk_tourism_events_destination FOREIGN KEY (destination_id)
        REFERENCES destinations(id) ON DELETE CASCADE ON UPDATE CASCADE COMMENT 'Cascade delete when destination removed',
    CONSTRAINT fk_tourism_events_stakeholder FOREIGN KEY (stakeholder_id)
        REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE COMMENT 'Cascade delete when user removed',
    KEY idx_destination (destination_id) COMMENT 'Filter events by destination',
    KEY idx_stakeholder (stakeholder_id) COMMENT 'Filter events by organizer',
    KEY idx_status (status) COMMENT 'Filter by event status',
    KEY idx_dates (start_date, end_date) COMMENT 'Filter by date range'
    
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tourism events organized by stakeholders';

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 9: EVENT PARTICIPANTS - Event Registration (Many-to-Many)
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS event_participants (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY COMMENT 'Participant record identifier',
    user_id BIGINT UNSIGNED NOT NULL COMMENT 'Foreign key to users table',
    tourism_event_id BIGINT UNSIGNED NOT NULL COMMENT 'Foreign key to tourism_events table',
    status VARCHAR(100) NOT NULL DEFAULT 'pending' COMMENT 'Status: pending, confirmed, cancelled',
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Registration timestamp',
    created_at TIMESTAMP NULL COMMENT 'Record creation timestamp',
    updated_at TIMESTAMP NULL COMMENT 'Last record update timestamp',
    
    CONSTRAINT fk_event_participants_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE COMMENT 'Cascade delete when user removed',
    CONSTRAINT fk_event_participants_event FOREIGN KEY (tourism_event_id)
        REFERENCES tourism_events(id) ON DELETE CASCADE ON UPDATE CASCADE COMMENT 'Cascade delete when event removed',
    UNIQUE KEY unique_participant (user_id, tourism_event_id) COMMENT 'Prevent duplicate registrations',
    KEY idx_user (user_id) COMMENT 'Filter by user',
    KEY idx_event (tourism_event_id) COMMENT 'Filter by event',
    KEY idx_status (status) COMMENT 'Filter by participation status'
    
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Event participant registrations';

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 10: CONSERVATION ACTIVITIES - Environmental Programs with Volunteers
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS conservation_activities (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY COMMENT 'Activity unique identifier',
    destination_id BIGINT UNSIGNED NOT NULL COMMENT 'Foreign key to destinations table',
    stakeholder_id BIGINT UNSIGNED NOT NULL COMMENT 'Foreign key to users (organizer/stakeholder)',
    title VARCHAR(255) NOT NULL COMMENT 'Activity title',
    description LONGTEXT NOT NULL COMMENT 'Detailed activity description',
    category VARCHAR(100) NOT NULL DEFAULT 'other' COMMENT 'Category: wildlife, marine, forest, coastal, other',
    status VARCHAR(100) NOT NULL DEFAULT 'planned' COMMENT 'Status: planned, in_progress, completed',
    start_date DATETIME NOT NULL COMMENT 'Activity start date and time',
    end_date DATETIME NULL COMMENT 'Activity end date and time (optional)',
    volunteers_count INT UNSIGNED DEFAULT 0 COMMENT 'Number of volunteers involved',
    results LONGTEXT NULL COMMENT 'Activity results and impact (optional)',
    image VARCHAR(255) NULL COMMENT 'Activity image URL (optional)',
    created_at TIMESTAMP NULL COMMENT 'Record creation timestamp',
    updated_at TIMESTAMP NULL COMMENT 'Last record update timestamp',
    
    CONSTRAINT fk_conservation_destination FOREIGN KEY (destination_id)
        REFERENCES destinations(id) ON DELETE CASCADE ON UPDATE CASCADE COMMENT 'Cascade delete when destination removed',
    CONSTRAINT fk_conservation_stakeholder FOREIGN KEY (stakeholder_id)
        REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE COMMENT 'Cascade delete when user removed',
    KEY idx_destination (destination_id) COMMENT 'Filter by destination',
    KEY idx_stakeholder (stakeholder_id) COMMENT 'Filter by organizer',
    KEY idx_status (status) COMMENT 'Filter by activity status',
    KEY idx_category (category) COMMENT 'Filter by activity category',
    KEY idx_dates (start_date, end_date) COMMENT 'Filter by date range'
    
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Conservation and environmental volunteer activities';

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 11: VOLUNTEERS - Volunteer Participation (Many-to-Many)
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS volunteers (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY COMMENT 'Volunteer record identifier',
    user_id BIGINT UNSIGNED NOT NULL COMMENT 'Foreign key to users table',
    conservation_activity_id BIGINT UNSIGNED NOT NULL COMMENT 'Foreign key to conservation_activities table',
    status VARCHAR(100) NOT NULL DEFAULT 'pending' COMMENT 'Status: pending, active, completed, cancelled',
    motivation LONGTEXT NULL COMMENT 'Volunteer motivation or bio (optional)',
    hours_contributed INT UNSIGNED DEFAULT 0 COMMENT 'Hours volunteered in this activity',
    created_at TIMESTAMP NULL COMMENT 'Record creation timestamp',
    updated_at TIMESTAMP NULL COMMENT 'Last record update timestamp',
    
    CONSTRAINT fk_volunteers_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE COMMENT 'Cascade delete when user removed',
    CONSTRAINT fk_volunteers_activity FOREIGN KEY (conservation_activity_id)
        REFERENCES conservation_activities(id) ON DELETE CASCADE ON UPDATE CASCADE COMMENT 'Cascade delete when activity removed',
    UNIQUE KEY unique_volunteer (user_id, conservation_activity_id) COMMENT 'Prevent duplicate registrations',
    KEY idx_user (user_id) COMMENT 'Filter by volunteer',
    KEY idx_activity (conservation_activity_id) COMMENT 'Filter by activity',
    KEY idx_status (status) COMMENT 'Filter by volunteer status'
    
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Volunteer participation in conservation activities';

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 12: ENVIRONMENTAL REPORTS - Environmental Monitoring and Reporting
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS environmental_reports (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY COMMENT 'Report unique identifier',
    destination_id BIGINT UNSIGNED NOT NULL COMMENT 'Foreign key to destinations table',
    stakeholder_id BIGINT UNSIGNED NOT NULL COMMENT 'Foreign key to users (reporter/stakeholder)',
    report_type VARCHAR(100) NOT NULL DEFAULT 'other' COMMENT 'Report type: damage, trash, pollution, wildlife, visitor_hotspot, other',
    description LONGTEXT NOT NULL COMMENT 'Detailed report description',
    impact LONGTEXT NULL COMMENT 'Environmental impact assessment (optional)',
    severity VARCHAR(100) NOT NULL DEFAULT 'medium' COMMENT 'Severity level: low, medium, high, critical',
    status VARCHAR(100) NOT NULL DEFAULT 'reported' COMMENT 'Status: reported, investigating, resolved',
    image VARCHAR(255) NULL COMMENT 'Evidence photo URL (optional)',
    reported_at DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT 'Report submission timestamp',
    resolved_at DATETIME NULL COMMENT 'Resolution timestamp (optional)',
    action_taken LONGTEXT NULL COMMENT 'Action taken to resolve issue (optional)',
    created_at TIMESTAMP NULL COMMENT 'Record creation timestamp',
    updated_at TIMESTAMP NULL COMMENT 'Last record update timestamp',
    
    CONSTRAINT fk_environmental_destination FOREIGN KEY (destination_id)
        REFERENCES destinations(id) ON DELETE CASCADE ON UPDATE CASCADE COMMENT 'Cascade delete when destination removed',
    CONSTRAINT fk_environmental_stakeholder FOREIGN KEY (stakeholder_id)
        REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE COMMENT 'Cascade delete when user removed',
    KEY idx_destination (destination_id) COMMENT 'Filter by destination',
    KEY idx_stakeholder (stakeholder_id) COMMENT 'Filter by reporter',
    KEY idx_status (status) COMMENT 'Filter by report status',
    KEY idx_severity (severity) COMMENT 'Filter by severity level',
    KEY idx_report_type (report_type) COMMENT 'Filter by report type',
    KEY idx_reported_at (reported_at) COMMENT 'Filter by date reported'
    
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Environmental monitoring and incident reports';

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 13: PASSWORD RESET TOKENS - Password Reset Management
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS password_reset_tokens (
    email VARCHAR(255) NOT NULL PRIMARY KEY COMMENT 'Email address for password reset',
    token VARCHAR(255) NOT NULL COMMENT 'Reset token hash',
    created_at TIMESTAMP NULL COMMENT 'Token creation timestamp',
    
    KEY idx_created_at (created_at) COMMENT 'Filter by creation time for cleanup'
    
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Password reset tokens';

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 14: SESSIONS - User Session Management
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS sessions (
    id VARCHAR(255) NOT NULL PRIMARY KEY COMMENT 'Session unique identifier',
    user_id BIGINT UNSIGNED NULL COMMENT 'Foreign key to users table (nullable for guest)',
    ip_address VARCHAR(45) NULL COMMENT 'Client IP address',
    user_agent LONGTEXT NULL COMMENT 'HTTP user agent string',
    payload LONGTEXT NOT NULL COMMENT 'Serialized session data',
    last_activity INT NOT NULL COMMENT 'Unix timestamp of last activity',
    
    CONSTRAINT fk_sessions_user_id FOREIGN KEY (user_id)
        REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE COMMENT 'Cascade delete when user removed',
    KEY idx_user_id (user_id) COMMENT 'Filter sessions by user',
    KEY idx_last_activity (last_activity) COMMENT 'Find expired sessions'
    
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='User session data';

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 15: PERSONAL ACCESS TOKENS - Laravel Sanctum API Tokens
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS personal_access_tokens (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY COMMENT 'Token unique identifier',
    tokenable_type VARCHAR(255) NOT NULL COMMENT 'Model class (e.g., App\\Models\\User)',
    tokenable_id BIGINT UNSIGNED NOT NULL COMMENT 'Model instance ID',
    name VARCHAR(255) NOT NULL COMMENT 'Token name/description',
    token VARCHAR(64) NOT NULL UNIQUE COMMENT 'Hashed token value',
    abilities LONGTEXT NULL COMMENT 'JSON array of token abilities',
    last_used_at TIMESTAMP NULL COMMENT 'Last used timestamp (optional)',
    expires_at TIMESTAMP NULL COMMENT 'Token expiration timestamp (optional)',
    created_at TIMESTAMP NULL COMMENT 'Record creation timestamp',
    updated_at TIMESTAMP NULL COMMENT 'Last record update timestamp',
    
    KEY idx_tokenable (tokenable_type, tokenable_id) COMMENT 'Filter tokens by owner',
    KEY idx_token (token) COMMENT 'Token value lookup'
    
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Personal API access tokens (Laravel Sanctum)';

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 16: CACHE - Application Cache Storage
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS cache (
    cache_key VARCHAR(255) NOT NULL PRIMARY KEY COMMENT 'Cache key',
    value LONGTEXT NOT NULL COMMENT 'Serialized cache value',
    expiration INT NOT NULL COMMENT 'Unix timestamp when cache expires',
    
    KEY idx_expiration (expiration) COMMENT 'Find expired cache entries'
    
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Application cache storage';

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 17: JOBS - Background Job Queue
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS jobs (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY COMMENT 'Job unique identifier',
    queue VARCHAR(255) NOT NULL COMMENT 'Job queue name',
    payload LONGTEXT NOT NULL COMMENT 'Serialized job data',
    attempts TINYINT UNSIGNED NOT NULL COMMENT 'Number of failed attempts',
    reserved_at INT UNSIGNED NULL COMMENT 'Timestamp when job was reserved',
    available_at INT UNSIGNED NOT NULL COMMENT 'Timestamp when job becomes available',
    created_at INT UNSIGNED NOT NULL COMMENT 'Job creation timestamp',
    
    KEY idx_queue (queue) COMMENT 'Filter jobs by queue',
    KEY idx_reserved_at (reserved_at) COMMENT 'Find reserved jobs',
    KEY idx_available_at (available_at) COMMENT 'Find available jobs'
    
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Background job queue';

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- TABLE 18: JOB BATCHES - Batch Job Tracking
-- ════════════════════════════════════════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS job_batches (
    id VARCHAR(255) NOT NULL PRIMARY KEY COMMENT 'Batch unique identifier',
    name VARCHAR(255) NOT NULL COMMENT 'Batch name',
    total_jobs INT NOT NULL COMMENT 'Total number of jobs in batch',
    pending_jobs INT NOT NULL COMMENT 'Number of pending jobs',
    failed_jobs INT NOT NULL COMMENT 'Number of failed jobs',
    failed_job_ids LONGTEXT NOT NULL COMMENT 'JSON array of failed job IDs',
    options LONGTEXT NULL COMMENT 'Batch options in JSON format',
    cancelled_at TIMESTAMP NULL COMMENT 'Batch cancellation timestamp (optional)',
    created_at INT NOT NULL COMMENT 'Batch creation timestamp',
    finished_at INT NULL COMMENT 'Batch completion timestamp (optional)',
    
    KEY idx_created_at (created_at) COMMENT 'Find batches by creation time'
    
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Job batch tracking and management';

-- ════════════════════════════════════════════════════════════════════════════════════════════════
-- END OF DATABASE SCHEMA
-- ════════════════════════════════════════════════════════════════════════════════════════════════
