-- ============================================================================
-- Elmwood International School Management System
-- Live School Activities, Camera Capture, Video Sharing & Consent Migration
-- Purely additive schema - preserves all existing modules and records
-- ============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- 1. Activity Categories (Admin-managed)
CREATE TABLE IF NOT EXISTS activity_categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    slug VARCHAR(120) NOT NULL UNIQUE,
    description VARCHAR(255) NULL,
    icon VARCHAR(60) NOT NULL DEFAULT 'fa-camera-retro',
    color_hex VARCHAR(16) NOT NULL DEFAULT '#5d7936',
    display_order INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_by INT UNSIGNED NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_ac_active (is_active, display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO activity_categories (name, slug, description, icon, color_hex, display_order, is_active) VALUES
('Classroom Activities',        'classroom-activities',        'Interactive lessons, group learning & classroom moments', 'fa-chalkboard-user', '#5d7936', 1, 1),
('Sports and Games',            'sports-and-games',            'PE sessions, athletics, football, swimming & house games', 'fa-futbol', '#2f7a4d', 2, 1),
('Science Practical',           'science-practical',           'Laboratory experiments, STEM inquiries & nature studies', 'fa-flask', '#2d7aa6', 3, 1),
('Cultural Activities',         'cultural-activities',         'Cultural heritage days, traditional attire & showcases', 'fa-globe-africa', '#8c5a2b', 4, 1),
('Excursions',                  'excursions',                  'Field trips, museum visits & outdoor educational tours', 'fa-bus', '#3c6e71', 5, 1),
('School Events',               'school-events',               'Assemblies, open days, fairs & campus-wide events', 'fa-calendar-star', '#5d7936', 6, 1),
('Presentations',               'presentations',               'Student speeches, show-and-tell & project pitches', 'fa-person-chalkboard', '#4a622a', 7, 1),
('Creative Arts',               'creative-arts',               'Painting, crafts, sculpture & visual design work', 'fa-palette', '#9c4b75', 8, 1),
('Music and Dance',             'music-and-dance',             'Choir rehearsals, instrument practice & choreography', 'fa-music', '#6c5ce7', 9, 1),
('Reading Activities',          'reading-activities',          'Library reading circles, phonics & storytelling time', 'fa-book-open-reader', '#357abd', 10, 1),
('Graduation and Celebrations', 'graduation-and-celebrations', 'Milestone ceremonies, prize days & seasonal celebrations', 'fa-graduation-cap', '#b57c00', 11, 1),
('General School Activities',   'general-school-activities',   'Daily school life, playground fun & campus highlights', 'fa-sun', '#5d7936', 12, 1);

-- 2. System Settings & Configuration (Singleton id=1)
CREATE TABLE IF NOT EXISTS activity_settings (
    id INT UNSIGNED PRIMARY KEY,
    is_module_enabled TINYINT(1) NOT NULL DEFAULT 1,
    allow_pictures TINYINT(1) NOT NULL DEFAULT 1,
    allow_videos TINYINT(1) NOT NULL DEFAULT 1,
    max_pictures_per_post INT UNSIGNED NOT NULL DEFAULT 12,
    max_videos_per_post INT UNSIGNED NOT NULL DEFAULT 3,
    max_video_duration_seconds INT UNSIGNED NOT NULL DEFAULT 90,
    max_upload_size_mb INT UNSIGNED NOT NULL DEFAULT 35,
    allowed_image_formats VARCHAR(255) NOT NULL DEFAULT 'image/jpeg,image/png,image/webp',
    allowed_video_formats VARCHAR(255) NOT NULL DEFAULT 'video/mp4,video/webm,video/quicktime',
    default_publication_mode ENUM('AUTOMATIC','ADMIN_APPROVAL','RESTRICTED') NOT NULL DEFAULT 'ADMIN_APPROVAL',
    allow_parent_downloads TINYINT(1) NOT NULL DEFAULT 1,
    enable_comments TINYINT(1) NOT NULL DEFAULT 1,
    enable_reactions TINYINT(1) NOT NULL DEFAULT 1,
    enable_teacher_replies TINYINT(1) NOT NULL DEFAULT 1,
    require_comment_moderation TINYINT(1) NOT NULL DEFAULT 0,
    notify_on_publish TINYINT(1) NOT NULL DEFAULT 1,
    media_retention_days INT UNSIGNED NOT NULL DEFAULT 365,
    require_group_consent_all TINYINT(1) NOT NULL DEFAULT 1,
    allow_parent_consent_self_service TINYINT(1) NOT NULL DEFAULT 1,
    featured_enabled TINYINT(1) NOT NULL DEFAULT 1,
    updated_by INT UNSIGNED NULL,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO activity_settings (id) VALUES (1);

-- 3. Teacher Permissions for Live Activities
CREATE TABLE IF NOT EXISTS activity_teacher_permissions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT UNSIGNED NOT NULL UNIQUE,
    is_enabled TINYINT(1) NOT NULL DEFAULT 0,
    can_upload_pictures TINYINT(1) NOT NULL DEFAULT 1,
    can_upload_videos TINYINT(1) NOT NULL DEFAULT 0,
    can_publish_immediately TINYINT(1) NOT NULL DEFAULT 0,
    requires_admin_approval TINYINT(1) NOT NULL DEFAULT 1,
    can_share_entire_class TINYINT(1) NOT NULL DEFAULT 1,
    can_reply_comments TINYINT(1) NOT NULL DEFAULT 1,
    notes VARCHAR(255) NULL,
    granted_by_user_id INT UNSIGNED NULL,
    granted_at DATETIME NULL,
    revoked_by_user_id INT UNSIGNED NULL,
    revoked_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_atp_teacher FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Class & Teacher-Class Permissions for Live Activities
CREATE TABLE IF NOT EXISTS activity_class_permissions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    class_id INT UNSIGNED NOT NULL,
    teacher_id INT UNSIGNED NULL,
    is_enabled TINYINT(1) NOT NULL DEFAULT 1,
    allow_entire_class_sharing TINYINT(1) NOT NULL DEFAULT 1,
    allow_pictures TINYINT(1) NOT NULL DEFAULT 1,
    allow_videos TINYINT(1) NOT NULL DEFAULT 1,
    granted_by_user_id INT UNSIGNED NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_acp_class_teacher (class_id, teacher_id),
    CONSTRAINT fk_acp_class FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    CONSTRAINT fk_acp_teacher FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed default class-level entries (is_enabled=1 at class level; teacher still needs explicit activity_teacher_permissions!)
INSERT IGNORE INTO activity_class_permissions (class_id, teacher_id, is_enabled, allow_entire_class_sharing, allow_pictures, allow_videos)
SELECT id, NULL, 1, 1, 1, 1 FROM classes WHERE is_active = 1;

-- 5. Student Media Consent Management + Consent History
CREATE TABLE IF NOT EXISTS student_media_consents (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL UNIQUE,
    parent_id INT UNSIGNED NULL,
    consent_status ENUM('Pending','Granted','Declined','Revoked') NOT NULL DEFAULT 'Pending',
    allow_photos TINYINT(1) NOT NULL DEFAULT 0,
    allow_videos TINYINT(1) NOT NULL DEFAULT 0,
    allow_class_group_media TINYINT(1) NOT NULL DEFAULT 0,
    allow_individual_media TINYINT(1) NOT NULL DEFAULT 0,
    consent_scope_notes TEXT NULL,
    documentation_path VARCHAR(255) NULL,
    granted_by_name VARCHAR(120) NULL,
    granted_by_user_id INT UNSIGNED NULL,
    consent_date DATETIME NULL,
    last_reviewed_by_user_id INT UNSIGNED NULL,
    last_reviewed_at DATETIME NULL,
    revoked_reason VARCHAR(255) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_smc_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    CONSTRAINT fk_smc_parent FOREIGN KEY (parent_id) REFERENCES parents(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS student_media_consent_history (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    consent_id INT UNSIGNED NOT NULL,
    student_id INT UNSIGNED NOT NULL,
    old_status VARCHAR(30) NULL,
    new_status VARCHAR(30) NOT NULL,
    allow_photos TINYINT(1) NOT NULL DEFAULT 0,
    allow_videos TINYINT(1) NOT NULL DEFAULT 0,
    allow_class_group_media TINYINT(1) NOT NULL DEFAULT 0,
    allow_individual_media TINYINT(1) NOT NULL DEFAULT 0,
    reason VARCHAR(255) NULL,
    documentation_path VARCHAR(255) NULL,
    changed_by_user_id INT UNSIGNED NULL,
    changed_by_role VARCHAR(50) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_smch_student (student_id, created_at),
    CONSTRAINT fk_smch_consent FOREIGN KEY (consent_id) REFERENCES student_media_consents(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Live School Activity Posts
CREATE TABLE IF NOT EXISTS school_activity_posts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_code VARCHAR(32) NOT NULL UNIQUE,
    title VARCHAR(180) NOT NULL,
    description TEXT NOT NULL,
    teacher_note TEXT NULL,
    category_id INT UNSIGNED NOT NULL,
    academic_year_id INT UNSIGNED NOT NULL,
    term_id INT UNSIGNED NOT NULL,
    class_id INT UNSIGNED NOT NULL,
    teacher_id INT UNSIGNED NULL,
    created_by_user_id INT UNSIGNED NOT NULL,
    activity_date DATE NOT NULL,
    share_scope ENUM('selected_students','entire_class') NOT NULL DEFAULT 'selected_students',
    status ENUM('DRAFT','PENDING_APPROVAL','PUBLISHED','RETURNED','REJECTED','ARCHIVED') NOT NULL DEFAULT 'DRAFT',
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    admin_notes TEXT NULL,
    rejection_reason VARCHAR(255) NULL,
    submitted_at DATETIME NULL,
    reviewed_by_user_id INT UNSIGNED NULL,
    reviewed_at DATETIME NULL,
    published_at DATETIME NULL,
    archived_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_sap_status (status, activity_date),
    INDEX idx_sap_class_term (class_id, academic_year_id, term_id),
    INDEX idx_sap_teacher (teacher_id, status),
    CONSTRAINT fk_sap_category FOREIGN KEY (category_id) REFERENCES activity_categories(id),
    CONSTRAINT fk_sap_year FOREIGN KEY (academic_year_id) REFERENCES academic_years(id),
    CONSTRAINT fk_sap_term FOREIGN KEY (term_id) REFERENCES academic_terms(id),
    CONSTRAINT fk_sap_class FOREIGN KEY (class_id) REFERENCES classes(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Secure Activity Media Files (Stored inside storage/private_uploads/live_activities)
CREATE TABLE IF NOT EXISTS school_activity_media (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id INT UNSIGNED NOT NULL,
    uploaded_by_user_id INT UNSIGNED NOT NULL,
    uploaded_by_teacher_id INT UNSIGNED NULL,
    media_type ENUM('image','video') NOT NULL,
    storage_path VARCHAR(255) NOT NULL,
    thumbnail_path VARCHAR(255) NULL,
    original_filename VARCHAR(255) NOT NULL,
    mime_type VARCHAR(100) NOT NULL,
    file_size_bytes BIGINT UNSIGNED NOT NULL DEFAULT 0,
    duration_seconds INT UNSIGNED NULL,
    width INT UNSIGNED NULL,
    height INT UNSIGNED NULL,
    caption VARCHAR(255) NULL,
    processing_status ENUM('ready','processing','fallback','removed') NOT NULL DEFAULT 'ready',
    status ENUM('active','archived','removed') NOT NULL DEFAULT 'active',
    removal_reason VARCHAR(255) NULL,
    removed_by_user_id INT UNSIGNED NULL,
    removed_at DATETIME NULL,
    sort_order INT NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_sam_post (post_id, status, sort_order),
    INDEX idx_sam_type (media_type, status),
    CONSTRAINT fk_sam_post FOREIGN KEY (post_id) REFERENCES school_activity_posts(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Student Assignments per Activity Post
CREATE TABLE IF NOT EXISTS activity_student_assignments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id INT UNSIGNED NOT NULL,
    student_id INT UNSIGNED NOT NULL,
    consent_verified_at DATETIME NULL,
    consent_status_snapshot VARCHAR(30) NULL,
    is_excluded_due_to_consent TINYINT(1) NOT NULL DEFAULT 0,
    notified_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_asa_post_student (post_id, student_id),
    INDEX idx_asa_student (student_id),
    CONSTRAINT fk_asa_post FOREIGN KEY (post_id) REFERENCES school_activity_posts(id) ON DELETE CASCADE,
    CONSTRAINT fk_asa_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Approval & Moderation History
CREATE TABLE IF NOT EXISTS activity_approvals (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id INT UNSIGNED NOT NULL,
    from_status VARCHAR(40) NULL,
    to_status VARCHAR(40) NOT NULL,
    action VARCHAR(40) NOT NULL,
    actor_user_id INT UNSIGNED NOT NULL,
    actor_role VARCHAR(50) NOT NULL,
    notes TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_aa_post (post_id, created_at),
    CONSTRAINT fk_aa_post FOREIGN KEY (post_id) REFERENCES school_activity_posts(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Parent Views, Plays & Downloads Tracking
CREATE TABLE IF NOT EXISTS activity_views (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id INT UNSIGNED NOT NULL,
    media_id INT UNSIGNED NULL,
    user_id INT UNSIGNED NOT NULL,
    parent_id INT UNSIGNED NULL,
    student_id INT UNSIGNED NULL,
    view_type ENUM('post_view','media_view','media_download','video_play') NOT NULL DEFAULT 'post_view',
    ip_address VARCHAR(45) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_av_post (post_id, view_type),
    INDEX idx_av_parent (parent_id, post_id),
    CONSTRAINT fk_av_post FOREIGN KEY (post_id) REFERENCES school_activity_posts(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Parent & Teacher Comments (with Moderation)
CREATE TABLE IF NOT EXISTS activity_comments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id INT UNSIGNED NOT NULL,
    parent_comment_id INT UNSIGNED NULL,
    user_id INT UNSIGNED NOT NULL,
    user_role VARCHAR(50) NOT NULL,
    comment_text TEXT NOT NULL,
    status ENUM('visible','pending','hidden','deleted') NOT NULL DEFAULT 'visible',
    moderated_by_user_id INT UNSIGNED NULL,
    moderated_at DATETIME NULL,
    moderation_reason VARCHAR(255) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_acmt_post (post_id, status, created_at),
    CONSTRAINT fk_acmt_post FOREIGN KEY (post_id) REFERENCES school_activity_posts(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. Parent Reactions
CREATE TABLE IF NOT EXISTS activity_reactions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    reaction_type ENUM('like','love','celebrate','clap') NOT NULL DEFAULT 'like',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_ar_post_user (post_id, user_id),
    CONSTRAINT fk_ar_post FOREIGN KEY (post_id) REFERENCES school_activity_posts(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. Immutable Media & Activity Audit Logs
CREATE TABLE IF NOT EXISTS media_audit_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    action VARCHAR(80) NOT NULL,
    entity_type VARCHAR(50) NOT NULL,
    entity_id VARCHAR(64) NOT NULL,
    actor_user_id INT UNSIGNED NULL,
    actor_role VARCHAR(50) NULL,
    post_id INT UNSIGNED NULL,
    media_id INT UNSIGNED NULL,
    class_id INT UNSIGNED NULL,
    student_id INT UNSIGNED NULL,
    summary VARCHAR(255) NULL,
    old_value_json LONGTEXT NULL,
    new_value_json LONGTEXT NULL,
    ip_address VARCHAR(45) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_mal_action (action, created_at),
    INDEX idx_mal_post (post_id),
    INDEX idx_mal_student (student_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
