-- ====================================================================================================
-- SMART ECOTOURISM PLATFORM - CLASS DIAGRAM AS SQL SCHEMA
-- Complete Database Schema with Class Relationships
-- Database: smart_ecotourism
-- Generated: December 2025
-- ====================================================================================================

SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

-- ╔════════════════════════════════════════════════════════════════════════════════════════════╗
-- ║                              1. USER CLASS - RBAC SYSTEM                                   ║
-- ╚════════════════════════════════════════════════════════════════════════════════════════════╝
-- 
-- Class: User
-- Purpose: Core user model with Role-Based Access Control (RBAC)
-- 
-- Attributes:
--   - id: Unique identifier (BIGINT UNSIGNED)
--   - name: User's full name
--   - email: Unique email address for authentication
--   - roles: JSON array containing user roles ["tourist", "admin", "stakeholder"]
--   - password: Hashed password (using Laravel's Bcrypt)
--   - google_id: Google OAuth integration
--   - phone: Contact phone number (optional)
--   - address: User's address (optional)
--   - avatar: Profile picture URL (optional)
--   - email_verified_at: Email verification timestamp
--   - remember_token: "Remember me" token for sessions
--   - created_at: Record creation timestamp
--   - updated_at: Last update timestamp
--
-- Methods (In Eloquent Model):
--   - getRole(): Get primary role
--   - hasRole(role): Check if user has specific role
--   - hasAnyRole(...roles): Check if user has any of given roles
--   - addRole(role): Add a new role
--   - removeRole(role): Remove a role
--   - isAdmin(): Check if user is admin
--   - isTourist(): Check if user is tourist
--   - isStakeholder(): Check if user is stakeholder
--
-- Relationships:
--   - 1:N → TourismEvent (stakeholder_id) - Events organized by stakeholder
--   - 1:N → ConservationActivity (stakeholder_id) - Activities organized by stakeholder
--   - 1:N → EnvironmentalReport (stakeholder_id) - Reports submitted by stakeholder
--   - 1:N → EventParticipant (user_id) - Events joined by tourist
--   - 1:N → Volunteer (user_id) - Volunteer registrations
--   - 1:N → EducationalContent (submitted_by_id) - Content submitted by user
--   - 1:N → EducationalContent (validated_by_id) - Content validated by admin
--   - M:N → VirtualTour (via user_virtual_tour) - Tours completed by user

CREATE TABLE users (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT COMMENT 'User identifier',
    name VARCHAR(255) NOT NULL COMMENT 'Full name of user',
    email VARCHAR(255) NOT NULL UNIQUE COMMENT 'Email address (unique)',
    roles JSON COMMENT 'Role array: [tourist, admin, stakeholder]',
    email_verified_at TIMESTAMP NULL COMMENT 'Email verification timestamp',
    password VARCHAR(255) NOT NULL COMMENT 'Hashed password (Bcrypt)',
    remember_token VARCHAR(100) NULL COMMENT 'Remember me token',
    phone VARCHAR(20) NULL COMMENT 'Contact phone number',
    address TEXT NULL COMMENT 'User address',
    avatar VARCHAR(255) NULL COMMENT 'Profile avatar URL',
    google_id VARCHAR(255) NULL COMMENT 'Google OAuth ID',
    created_at TIMESTAMP NULL COMMENT 'Record creation time',
    updated_at TIMESTAMP NULL COMMENT 'Last update time',
    
    INDEX idx_email (email) COMMENT 'Email lookup index',
    INDEX idx_roles (roles(100)) COMMENT 'JSON roles partial index'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='User accounts with RBAC';


-- ╔════════════════════════════════════════════════════════════════════════════════════════════╗
-- ║                        2. DESTINATION CLASS - MAIN ENTITY                                  ║
-- ╚════════════════════════════════════════════════════════════════════════════════════════════╝
--
-- Class: Destination
-- Purpose: Central hub for all ecotourism destination information
-- 
-- Attributes:
--   - id: Unique destination identifier (BIGINT UNSIGNED)
--   - name: Destination name
--   - slug: URL-friendly slug (unique, auto-generated from name)
--   - description: Short description of destination
--   - full_description: Detailed description (optional)
--   - location: Location name/address (nullable)
--   - latitude: Geographic latitude (DECIMAL 10,8 for precision)
--   - longitude: Geographic longitude (DECIMAL 11,8 for precision)
--   - thumbnail: Destination main image URL
--   - gallery: JSON array of gallery image URLs
--   - status: Current status (active/inactive)
--   - view_count: Analytics - total views
--   - created_at: Record creation timestamp
--   - updated_at: Last update timestamp
--
-- Methods (In Eloquent Model):
--   - assets(): hasMany(Asset::class)
--   - virtualTours(): hasMany(VirtualTour::class)
--   - tourismEvents(): hasMany(TourismEvent::class)
--   - conservationActivities(): hasMany(ConservationActivity::class)
--   - educationalContents(): hasMany(EducationalContent::class)
--   - reports(): hasMany(EnvironmentalReport::class)
--   - incrementViewCount(): void
--
-- Relationships (1:N):
--   - 1:N → Asset (destination_id) - Media files for this destination
--   - 1:N → VirtualTour (destination_id) - 3D tours of this destination
--   - 1:N → TourismEvent (destination_id) - Events hosted at this destination
--   - 1:N → ConservationActivity (destination_id) - Conservation activities here
--   - 1:N → EducationalContent (destination_id) - Educational content about this place
--   - 1:N → EnvironmentalReport (destination_id) - Environmental reports for this area

CREATE TABLE destinations (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT COMMENT 'Destination identifier',
    name VARCHAR(255) NOT NULL COMMENT 'Destination name',
    slug VARCHAR(255) NOT NULL UNIQUE COMMENT 'URL slug (unique, auto-generated)',
    description LONGTEXT NOT NULL COMMENT 'Short description',
    full_description LONGTEXT NULL COMMENT 'Detailed description (optional)',
    location VARCHAR(255) NULL COMMENT 'Location address/name',
    latitude DECIMAL(10, 8) NOT NULL COMMENT 'Geographic latitude',
    longitude DECIMAL(11, 8) NOT NULL COMMENT 'Geographic longitude',
    thumbnail VARCHAR(255) NULL COMMENT 'Main destination image URL',
    gallery JSON NULL COMMENT 'Gallery image URLs array',
    status VARCHAR(50) NOT NULL DEFAULT 'active' COMMENT 'Status: active, inactive',
    view_count INT DEFAULT 0 COMMENT 'Total view count (analytics)',
    created_at TIMESTAMP NULL COMMENT 'Record creation time',
    updated_at TIMESTAMP NULL COMMENT 'Last update time',
    
    INDEX idx_slug (slug) COMMENT 'Slug lookup index',
    INDEX idx_status (status) COMMENT 'Status filter index',
    INDEX idx_location (location) COMMENT 'Location search index'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Ecotourism destinations';


-- ╔════════════════════════════════════════════════════════════════╗
-- ║                3. ASSET CLASS / TABLE                            ║
-- ╚════════════════════════════════════════════════════════════════╝
--
-- Asset (Media & 3D Models)
-- ├─ Attributes: id, destination_id, name, type, file_path, file_type, 
-- │              file_size, description, metadata
-- ├─ Relationships:
-- │  └─ N:1 → Destination (destination_id)

CREATE TABLE assets (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    destination_id BIGINT UNSIGNED NOT NULL,  -- FK to Destination
    name VARCHAR(255) NOT NULL,
    type VARCHAR(100) NOT NULL,               -- model_3d, panorama_360, texture, audio
    file_path VARCHAR(255) NOT NULL,
    file_type VARCHAR(100) NULL,
    file_size INT NULL,
    description LONGTEXT NULL,
    metadata JSON NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE,
    INDEX idx_destination (destination_id),
    INDEX idx_type (type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ╔════════════════════════════════════════════════════════════════╗
-- ║             4. VIRTUAL TOUR CLASS / TABLE                       ║
-- ╚════════════════════════════════════════════════════════════════╝
--
-- VirtualTour (3D Interactive Tour)
-- ├─ Attributes: id, destination_id, name, slug, description, thumbnail,
-- │              duration, difficulty, status, completion_count
-- ├─ Methods: incrementCompletionCount()
-- ├─ Relationships:
-- │  ├─ N:1 → Destination (destination_id)
-- │  ├─ 1:N → TourSpot
-- │  └─ M:N → User (via user_virtual_tour)

CREATE TABLE virtual_tours (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    destination_id BIGINT UNSIGNED NOT NULL, -- FK to Destination
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    description LONGTEXT NOT NULL,
    thumbnail VARCHAR(255) NULL,
    duration INT DEFAULT 0,                   -- minutes
    difficulty VARCHAR(50) NOT NULL DEFAULT 'easy', -- easy, moderate, hard
    status VARCHAR(50) NOT NULL DEFAULT 'active',
    completion_count INT DEFAULT 0,           -- Analytics
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE,
    INDEX idx_destination (destination_id),
    INDEX idx_slug (slug),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ╔════════════════════════════════════════════════════════════════╗
-- ║             5. TOUR SPOT CLASS / TABLE                          ║
-- ╚════════════════════════════════════════════════════════════════╝
--
-- TourSpot (Interactive Hotspot)
-- ├─ Attributes: id, virtual_tour_id, name, order, description,
-- │              panorama_image, position_x, position_y, position_z,
-- │              hotspots, audio_guide
-- ├─ Relationships:
-- │  └─ N:1 → VirtualTour (virtual_tour_id)

CREATE TABLE tour_spots (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    virtual_tour_id BIGINT UNSIGNED NOT NULL, -- FK to VirtualTour
    name VARCHAR(255) NOT NULL,
    order INT DEFAULT 0,
    description LONGTEXT NOT NULL,
    panorama_image VARCHAR(255) NOT NULL,
    position_x DECIMAL(10, 2) NULL,           -- 3D coordinates
    position_y DECIMAL(10, 2) NULL,           -- 3D coordinates
    position_z DECIMAL(10, 2) NULL,           -- 3D coordinates
    hotspots JSON NULL,                       -- Interactive hotspots array
    audio_guide LONGTEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (virtual_tour_id) REFERENCES virtual_tours(id) ON DELETE CASCADE,
    INDEX idx_tour (virtual_tour_id),
    INDEX idx_order (order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ╔════════════════════════════════════════════════════════════════╗
-- ║         6. USER VIRTUAL TOUR PIVOT TABLE (M:N)                  ║
-- ╚════════════════════════════════════════════════════════════════╝
--
-- UserVirtualTourPivot (Many-to-Many)
-- ├─ Attributes: id, user_id, virtual_tour_id, created_at
-- ├─ Relationships:
-- │  ├─ N:1 → User (user_id)
-- │  └─ N:1 → VirtualTour (virtual_tour_id)

CREATE TABLE user_virtual_tour (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,         -- FK to User
    virtual_tour_id BIGINT UNSIGNED NOT NULL, -- FK to VirtualTour
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (virtual_tour_id) REFERENCES virtual_tours(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_tour (user_id, virtual_tour_id),
    INDEX idx_user (user_id),
    INDEX idx_tour (virtual_tour_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ╔════════════════════════════════════════════════════════════════╗
-- ║        7. EDUCATIONAL CONTENT CLASS / TABLE                     ║
-- ╚════════════════════════════════════════════════════════════════╝
--
-- EducationalContent (Learning Resources with Validation)
-- ├─ Attributes: id, destination_id, title, slug, type, content,
-- │              video_url, journal_url, thumbnail, media, status,
-- │              view_count, submitted_by_id, validated_by_id,
-- │              validation_status, validation_notes, validated_at
-- ├─ Methods: incrementViewCount(), submitForValidation(), approve(), reject()
-- ├─ Relationships:
-- │  ├─ N:1 → Destination (destination_id)
-- │  ├─ N:1 → User (submitted_by_id)
-- │  └─ N:1 → User (validated_by_id)

CREATE TABLE educational_contents (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    destination_id BIGINT UNSIGNED NULL,      -- FK to Destination
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    type VARCHAR(100) NULL,                   -- article, video
    content LONGTEXT NULL,
    video_url VARCHAR(500) NULL,
    journal_url VARCHAR(500) NULL,
    thumbnail VARCHAR(255) NULL,
    media JSON NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'draft', -- published, draft
    view_count INT DEFAULT 0,                 -- Analytics
    submitted_by_id BIGINT UNSIGNED NULL,     -- FK to User (submitter)
    validated_by_id BIGINT UNSIGNED NULL,     -- FK to User (validator/admin)
    validation_status VARCHAR(50) NOT NULL DEFAULT 'pending', -- pending, approved, rejected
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


-- ╔════════════════════════════════════════════════════════════════╗
-- ║         8. TOURISM EVENT CLASS / TABLE                          ║
-- ╚════════════════════════════════════════════════════════════════╝
--
-- TourismEvent (Event Management)
-- ├─ Attributes: id, destination_id, stakeholder_id, title, description,
-- │              start_date, end_date, location, status,
-- │              expected_participants, actual_participants, outcomes
-- ├─ Methods: getParticipantCount(), updateParticipantCount()
-- ├─ Relationships:
-- │  ├─ N:1 → Destination (destination_id)
-- │  ├─ N:1 → User (stakeholder_id)
-- │  └─ 1:N → EventParticipant

CREATE TABLE tourism_events (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    destination_id BIGINT UNSIGNED NOT NULL,  -- FK to Destination
    stakeholder_id BIGINT UNSIGNED NOT NULL,  -- FK to User (organizer)
    title VARCHAR(255) NOT NULL,
    description LONGTEXT NOT NULL,
    start_date DATETIME NOT NULL,
    end_date DATETIME NOT NULL,
    location VARCHAR(255) NULL,
    status VARCHAR(100) NOT NULL DEFAULT 'planning', -- planning, ongoing, completed, cancelled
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


-- ╔════════════════════════════════════════════════════════════════╗
-- ║       9. EVENT PARTICIPANT CLASS / TABLE (N:1)                  ║
-- ╚════════════════════════════════════════════════════════════════╝
--
-- EventParticipant (Event Registration)
-- ├─ Attributes: id, user_id, tourism_event_id, status, registered_at
-- ├─ Relationships:
-- │  ├─ N:1 → User (user_id)
-- │  └─ N:1 → TourismEvent (tourism_event_id)

CREATE TABLE event_participants (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,         -- FK to User
    tourism_event_id BIGINT UNSIGNED NOT NULL, -- FK to TourismEvent
    status VARCHAR(100) NOT NULL DEFAULT 'pending', -- pending, confirmed, cancelled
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


-- ╔════════════════════════════════════════════════════════════════╗
-- ║    10. CONSERVATION ACTIVITY CLASS / TABLE                      ║
-- ╚════════════════════════════════════════════════════════════════╝
--
-- ConservationActivity (Environmental Programs)
-- ├─ Attributes: id, destination_id, stakeholder_id, title, description,
-- │              category, status, start_date, end_date,
-- │              volunteers_count, results, image
-- ├─ Methods: getVolunteerCount(), updateVolunteerCount()
-- ├─ Relationships:
-- │  ├─ N:1 → Destination (destination_id)
-- │  ├─ N:1 → User (stakeholder_id)
-- │  └─ 1:N → Volunteer

CREATE TABLE conservation_activities (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    destination_id BIGINT UNSIGNED NOT NULL,  -- FK to Destination
    stakeholder_id BIGINT UNSIGNED NOT NULL,  -- FK to User (organizer)
    title VARCHAR(255) NOT NULL,
    description LONGTEXT NOT NULL,
    category VARCHAR(100) NOT NULL DEFAULT 'other', -- wildlife, marine, forest, coastal, other
    status VARCHAR(100) NOT NULL DEFAULT 'planned', -- planned, in_progress, completed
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


-- ╔════════════════════════════════════════════════════════════════╗
-- ║          11. VOLUNTEER CLASS / TABLE (N:1)                      ║
-- ╚════════════════════════════════════════════════════════════════╝
--
-- Volunteer (Volunteer Participation)
-- ├─ Attributes: id, user_id, conservation_activity_id, status,
-- │              motivation, hours_contributed
-- ├─ Methods: recordHours(), markComplete()
-- ├─ Relationships:
-- │  ├─ N:1 → User (user_id)
-- │  └─ N:1 → ConservationActivity (conservation_activity_id)

CREATE TABLE volunteers (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,         -- FK to User
    conservation_activity_id BIGINT UNSIGNED NOT NULL, -- FK to ConservationActivity
    status VARCHAR(100) NOT NULL DEFAULT 'pending', -- pending, active, completed, cancelled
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


-- ╔════════════════════════════════════════════════════════════════╗
-- ║   12. ENVIRONMENTAL REPORT CLASS / TABLE                        ║
-- ╚════════════════════════════════════════════════════════════════╝
--
-- EnvironmentalReport (Environmental Monitoring)
-- ├─ Attributes: id, destination_id, stakeholder_id, report_type,
-- │              description, impact, severity, status, image,
-- │              reported_at, resolved_at, action_taken
-- ├─ Methods: markAsInvestigating(), markAsResolved()
-- ├─ Relationships:
-- │  ├─ N:1 → Destination (destination_id)
-- │  └─ N:1 → User (stakeholder_id)

CREATE TABLE environmental_reports (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    destination_id BIGINT UNSIGNED NOT NULL,  -- FK to Destination
    stakeholder_id BIGINT UNSIGNED NOT NULL,  -- FK to User (reporter)
    report_type VARCHAR(100) NOT NULL DEFAULT 'other', -- damage, trash, pollution, wildlife, visitor_hotspot, other
    description LONGTEXT NOT NULL,
    impact LONGTEXT NULL,
    severity VARCHAR(100) NOT NULL DEFAULT 'medium', -- low, medium, high, critical
    status VARCHAR(100) NOT NULL DEFAULT 'reported', -- reported, investigating, resolved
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


-- ╔════════════════════════════════════════════════════════════════╗
-- ║                 RELATIONSHIP SUMMARY                            ║
-- ╚════════════════════════════════════════════════════════════════╝
--
-- USER (Center of all relationships)
--  ├─ 1:N → TourismEvent (stakeholder_id)
--  ├─ 1:N → ConservationActivity (stakeholder_id)
--  ├─ 1:N → EnvironmentalReport (stakeholder_id)
--  ├─ 1:N → EventParticipant (user_id)
--  ├─ 1:N → Volunteer (user_id)
--  ├─ 1:N → EducationalContent (submitted_by_id, validated_by_id)
--  └─ M:N → VirtualTour (via user_virtual_tour)
--
-- DESTINATION (Main entity / hub)
--  ├─ 1:N → Asset
--  ├─ 1:N → VirtualTour
--  ├─ 1:N → TourismEvent
--  ├─ 1:N → ConservationActivity
--  ├─ 1:N → EducationalContent
--  └─ 1:N → EnvironmentalReport
--
-- VIRTUAL TOUR
--  ├─ 1:N → TourSpot
--  └─ M:N → User (via user_virtual_tour)
--
-- TOURISM EVENT
--  └─ 1:N → EventParticipant
--
-- CONSERVATION ACTIVITY
--  └─ 1:N → Volunteer
--
-- ====================================
-- END OF CLASS DIAGRAM SQL SCHEMA
-- ====================================
