-- ============================================
-- MUSIC STREAMING PLATFORM DATABASE SCHEMA
-- Database: musicstream_db
-- ============================================

-- Create Database
CREATE DATABASE IF NOT EXISTS musicstream_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE musicstream_db;

-- ============================================
-- 1. USERS & AUTHENTICATION
-- ============================================

-- Users Table
CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    phone VARCHAR(20),
    
    -- Profile
    profile_picture VARCHAR(255),
    bio TEXT,
    date_of_birth DATE,
    gender ENUM('male', 'female', 'other', 'prefer_not_to_say'),
    country VARCHAR(100),
    city VARCHAR(100),
    
    -- Account Status
    role ENUM('listener', 'artist', 'admin') DEFAULT 'listener',
    subscription_plan ENUM('free', 'premium', 'pro') DEFAULT 'free',
    is_verified BOOLEAN DEFAULT FALSE,
    is_active BOOLEAN DEFAULT TRUE,
    email_verified BOOLEAN DEFAULT FALSE,
    
    -- Timestamps
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    
    INDEX idx_email (email),
    INDEX idx_username (username),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Roles & Permissions System
CREATE TABLE permissions (
    permission_id INT PRIMARY KEY AUTO_INCREMENT,
    permission_name VARCHAR(100) UNIQUE NOT NULL,
    permission_slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE role_permissions (
    role ENUM('listener', 'artist', 'admin') NOT NULL,
    permission_id INT NOT NULL,
    PRIMARY KEY (role, permission_id),
    FOREIGN KEY (permission_id) REFERENCES permissions(permission_id) ON DELETE CASCADE
);

-- User Profiles Table
CREATE TABLE user_profiles (
    profile_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE NOT NULL,
    
    -- Additional Info
    favorite_genres VARCHAR(255),
    favorite_artists VARCHAR(255),
    listening_hours DECIMAL(10,2) DEFAULT 0,
    
    -- Privacy Settings
    profile_visibility ENUM('public', 'private', 'friends') DEFAULT 'public',
    show_listening_activity BOOLEAN DEFAULT TRUE,
    show_playlists BOOLEAN DEFAULT TRUE,
    
    -- Preferences
    language VARCHAR(10) DEFAULT 'en',
    theme ENUM('light', 'dark', 'auto') DEFAULT 'dark',
    explicit_content BOOLEAN DEFAULT TRUE,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- User Sessions Table
CREATE TABLE user_sessions (
    session_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    session_token VARCHAR(255) UNIQUE NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    device_type ENUM('web', 'mobile', 'desktop', 'tablet'),
    is_active BOOLEAN DEFAULT TRUE,
    expires_at TIMESTAMP NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_token (session_token),
    INDEX idx_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 2. ARTISTS
-- ============================================

-- Artists Table
CREATE TABLE artists (
    artist_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE,
    
    -- Basic Info
    artist_name VARCHAR(100) NOT NULL,
    artist_slug VARCHAR(100) UNIQUE,
    bio TEXT,
    profile_image VARCHAR(255),
    cover_image VARCHAR(255),
    
    -- Details
    country VARCHAR(100),
    genres VARCHAR(255),
    formed_year YEAR,
    is_verified BOOLEAN DEFAULT FALSE,
    
    -- Social Media
    website VARCHAR(255),
    facebook VARCHAR(255),
    instagram VARCHAR(255),
    twitter VARCHAR(255),
    youtube VARCHAR(255),
    spotify VARCHAR(255),
    soundcloud VARCHAR(255),
    
    -- Stats
    total_followers INT DEFAULT 0,
    total_plays INT DEFAULT 0,
    total_songs INT DEFAULT 0,
    total_albums INT DEFAULT 0,
    
    -- Status
    is_active BOOLEAN DEFAULT TRUE,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL,
    INDEX idx_slug (artist_slug),
    INDEX idx_name (artist_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Artist Earnings Table
CREATE TABLE artist_earnings (
    earning_id INT PRIMARY KEY AUTO_INCREMENT,
    artist_id INT NOT NULL,
    
    -- Financial
    total_revenue DECIMAL(10,2) DEFAULT 0.00,
    available_balance DECIMAL(10,2) DEFAULT 0.00,
    withdrawn_amount DECIMAL(10,2) DEFAULT 0.00,
    pending_amount DECIMAL(10,2) DEFAULT 0.00,
    
    -- Payment Details
    payment_method ENUM('bank_transfer', 'paypal', 'stripe', 'other'),
    account_details TEXT,
    
    last_payout_date TIMESTAMP NULL,
    next_payout_date TIMESTAMP NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (artist_id) REFERENCES artists(artist_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Artist Withdrawals Table
CREATE TABLE artist_withdrawals (
    withdrawal_id INT PRIMARY KEY AUTO_INCREMENT,
    artist_id INT NOT NULL,
    
    amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'processing', 'completed', 'failed', 'cancelled') DEFAULT 'pending',
    payment_method ENUM('bank_transfer', 'paypal', 'stripe', 'other'),
    
    transaction_id VARCHAR(100),
    notes TEXT,
    
    requested_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    processed_at TIMESTAMP NULL,
    completed_at TIMESTAMP NULL,
    
    FOREIGN KEY (artist_id) REFERENCES artists(artist_id) ON DELETE CASCADE,
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 3. MUSIC CONTENT
-- ============================================

-- Genres Table
CREATE TABLE genres (
    genre_id INT PRIMARY KEY AUTO_INCREMENT,
    genre_name VARCHAR(100) UNIQUE NOT NULL,
    genre_slug VARCHAR(100) UNIQUE,
    description TEXT,
    icon VARCHAR(50),
    color VARCHAR(7),
    is_active BOOLEAN DEFAULT TRUE,
    display_order INT DEFAULT 0,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_slug (genre_slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Albums Table
CREATE TABLE albums (
    album_id INT PRIMARY KEY AUTO_INCREMENT,
    artist_id INT NOT NULL,
    
    -- Basic Info
    album_title VARCHAR(200) NOT NULL,
    album_slug VARCHAR(200),
    album_type ENUM('album', 'ep', 'single', 'compilation') DEFAULT 'album',
    cover_image VARCHAR(255),
    
    -- Details
    description TEXT,
    genre VARCHAR(100),
    release_date DATE,
    record_label VARCHAR(100),
    language VARCHAR(50) DEFAULT 'English',
    total_tracks INT DEFAULT 0,
    
    -- Metadata
    tags VARCHAR(255),
    producer VARCHAR(100),
    composer VARCHAR(100),
    additional_credits TEXT,
    
    -- Publishing
    status ENUM('draft', 'published', 'scheduled', 'archived') DEFAULT 'draft',
    visibility ENUM('public', 'private', 'unlisted') DEFAULT 'public',
    is_featured BOOLEAN DEFAULT FALSE,
    is_explicit BOOLEAN DEFAULT FALSE,
    
    -- Pricing
    price_type ENUM('free', 'premium', 'purchase') DEFAULT 'free',
    price DECIMAL(10,2) DEFAULT 0.00,
    
    -- Stats
    total_plays INT DEFAULT 0,
    total_likes INT DEFAULT 0,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    published_at TIMESTAMP NULL,
    
    FOREIGN KEY (artist_id) REFERENCES artists(artist_id) ON DELETE CASCADE,
    INDEX idx_slug (album_slug),
    INDEX idx_status (status),
    INDEX idx_artist (artist_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Songs Table
CREATE TABLE songs (
    song_id INT PRIMARY KEY AUTO_INCREMENT,
    album_id INT,
    artist_id INT NOT NULL,
    
    -- Basic Info
    song_title VARCHAR(200) NOT NULL,
    song_slug VARCHAR(200),
    duration INT,
    track_number INT,
    
    -- Files
    audio_file VARCHAR(255) NOT NULL,
    cover_image VARCHAR(255),
    lyrics TEXT,
    
    -- Details
    genre VARCHAR(100),
    mood VARCHAR(100),
    language VARCHAR(50) DEFAULT 'English',
    release_year YEAR,
    
    -- Metadata
    description TEXT,
    tags VARCHAR(255),
    composer VARCHAR(100),
    producer VARCHAR(100),
    
    -- Publishing
    status ENUM('draft', 'published', 'scheduled', 'archived') DEFAULT 'draft',
    visibility ENUM('public', 'private', 'unlisted') DEFAULT 'public',
    is_featured BOOLEAN DEFAULT FALSE,
    is_explicit BOOLEAN DEFAULT FALSE,
    
    -- Pricing
    price_type ENUM('free', 'premium', 'purchase') DEFAULT 'free',
    price DECIMAL(10,2) DEFAULT 0.00,
    
    -- Stats
    total_plays INT DEFAULT 0,
    total_downloads INT DEFAULT 0,
    total_likes INT DEFAULT 0,
    total_shares INT DEFAULT 0,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    published_at TIMESTAMP NULL,
    
    FOREIGN KEY (album_id) REFERENCES albums(album_id) ON DELETE SET NULL,
    FOREIGN KEY (artist_id) REFERENCES artists(artist_id) ON DELETE CASCADE,
    INDEX idx_slug (song_slug),
    INDEX idx_status (status),
    INDEX idx_artist (artist_id),
    INDEX idx_genre (genre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 4. PLAYLISTS
-- ============================================

-- Playlists Table
CREATE TABLE playlists (
    playlist_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    
    -- Basic Info
    playlist_name VARCHAR(200) NOT NULL,
    playlist_slug VARCHAR(200),
    description TEXT,
    cover_image VARCHAR(255),
    icon VARCHAR(50),
    
    -- Type & Category
    playlist_type ENUM('user', 'admin', 'featured', 'trending', 'mood', 'genre') DEFAULT 'user',
    category VARCHAR(100),
    mood VARCHAR(100),
    
    -- Settings
    visibility ENUM('public', 'private', 'unlisted') DEFAULT 'public',
    is_collaborative BOOLEAN DEFAULT FALSE,
    is_featured BOOLEAN DEFAULT FALSE,
    
    -- Metadata
    tags VARCHAR(255),
    total_songs INT DEFAULT 0,
    total_duration INT DEFAULT 0,
    
    -- Stats
    total_plays INT DEFAULT 0,
    total_likes INT DEFAULT 0,
    total_followers INT DEFAULT 0,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_slug (playlist_slug),
    INDEX idx_type (playlist_type),
    INDEX idx_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Playlist Songs Junction Table
CREATE TABLE playlist_songs (
    playlist_song_id INT PRIMARY KEY AUTO_INCREMENT,
    playlist_id INT NOT NULL,
    song_id INT NOT NULL,
    
    position INT NOT NULL,
    added_by INT,
    
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (playlist_id) REFERENCES playlists(playlist_id) ON DELETE CASCADE,
    FOREIGN KEY (song_id) REFERENCES songs(song_id) ON DELETE CASCADE,
    FOREIGN KEY (added_by) REFERENCES users(user_id) ON DELETE SET NULL,
    
    UNIQUE KEY unique_playlist_song (playlist_id, song_id),
    INDEX idx_playlist (playlist_id),
    INDEX idx_position (position)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 5. USER INTERACTIONS
-- ============================================

-- User Likes Table
CREATE TABLE user_likes (
    like_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    
    likeable_type ENUM('song', 'album', 'playlist', 'artist') NOT NULL,
    likeable_id INT NOT NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    UNIQUE KEY unique_like (user_id, likeable_type, likeable_id),
    INDEX idx_user (user_id),
    INDEX idx_likeable (likeable_type, likeable_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- User Follows Table
CREATE TABLE user_follows (
    follow_id INT PRIMARY KEY AUTO_INCREMENT,
    follower_id INT NOT NULL,
    following_id INT NOT NULL,
    following_type ENUM('user', 'artist') NOT NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (follower_id) REFERENCES users(user_id) ON DELETE CASCADE,
    UNIQUE KEY unique_follow (follower_id, following_type, following_id),
    INDEX idx_follower (follower_id),
    INDEX idx_following (following_type, following_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Play History Table
CREATE TABLE play_history (
    play_id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    song_id INT NOT NULL,
    
    played_duration INT,
    total_duration INT,
    completion_rate DECIMAL(5,2),
    
    source VARCHAR(50),
    source_id INT,
    device_type ENUM('web', 'mobile', 'desktop', 'tablet'),
    
    counted_for_revenue BOOLEAN DEFAULT FALSE,
    
    played_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL,
    FOREIGN KEY (song_id) REFERENCES songs(song_id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_song (song_id),
    INDEX idx_played_at (played_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- User Downloads Table
CREATE TABLE user_downloads (
    download_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    song_id INT NOT NULL,
    
    device_type ENUM('web', 'mobile', 'desktop', 'tablet'),
    ip_address VARCHAR(45),
    
    downloaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (song_id) REFERENCES songs(song_id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_song (song_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Reviews Table
CREATE TABLE reviews (
    review_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    
    reviewable_type ENUM('song', 'album', 'artist') NOT NULL,
    reviewable_id INT NOT NULL,
    
    rating DECIMAL(2,1) CHECK (rating >= 1.0 AND rating <= 5.0),
    review_text TEXT,
    
    is_approved BOOLEAN DEFAULT TRUE,
    is_featured BOOLEAN DEFAULT FALSE,
    
    helpful_count INT DEFAULT 0,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    UNIQUE KEY unique_review (user_id, reviewable_type, reviewable_id),
    INDEX idx_reviewable (reviewable_type, reviewable_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Comments Table
CREATE TABLE comments (
    comment_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    
    commentable_type ENUM('song', 'album', 'playlist') NOT NULL,
    commentable_id INT NOT NULL,
    
    parent_comment_id INT,
    comment_text TEXT NOT NULL,
    
    is_approved BOOLEAN DEFAULT TRUE,
    is_pinned BOOLEAN DEFAULT FALSE,
    
    likes_count INT DEFAULT 0,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (parent_comment_id) REFERENCES comments(comment_id) ON DELETE CASCADE,
    INDEX idx_commentable (commentable_type, commentable_id),
    INDEX idx_parent (parent_comment_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 6. SUBSCRIPTIONS & PAYMENTS
-- ============================================

-- Subscriptions Table
CREATE TABLE subscriptions (
    subscription_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE NOT NULL,
    
    plan_type ENUM('free', 'premium', 'pro') NOT NULL,
    billing_cycle ENUM('monthly', 'yearly', 'lifetime'),
    
    amount DECIMAL(10,2),
    currency VARCHAR(3) DEFAULT 'USD',
    
    status ENUM('active', 'cancelled', 'expired', 'suspended') DEFAULT 'active',
    
    start_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    end_date TIMESTAMP NULL,
    next_billing_date TIMESTAMP NULL,
    cancelled_at TIMESTAMP NULL,
    
    payment_method ENUM('credit_card', 'paypal', 'stripe', 'other'),
    last_payment_date TIMESTAMP NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_plan (plan_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Payments Table
CREATE TABLE payments (
    payment_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    
    amount DECIMAL(10,2) NOT NULL,
    currency VARCHAR(3) DEFAULT 'USD',
    payment_method ENUM('credit_card', 'paypal', 'stripe', 'bank_transfer', 'other'),
    
    transaction_id VARCHAR(100) UNIQUE,
    payment_status ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'pending',
    
    payment_type ENUM('subscription', 'song_purchase', 'album_purchase', 'tip') NOT NULL,
    reference_id INT,
    
    gateway VARCHAR(50),
    gateway_response TEXT,
    
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    refund_date TIMESTAMP NULL,
    
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_status (payment_status),
    INDEX idx_transaction (transaction_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 7. ADMIN & MODERATION
-- ============================================

-- Admin Users Table
CREATE TABLE admin_users (
    admin_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE NOT NULL,
    
    role ENUM('super_admin', 'admin', 'moderator', 'editor') DEFAULT 'moderator',
    permissions TEXT,
    
    is_active BOOLEAN DEFAULT TRUE,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Reported Content Table
CREATE TABLE reported_content (
    report_id INT PRIMARY KEY AUTO_INCREMENT,
    reporter_id INT NOT NULL,
    
    content_type ENUM('song', 'album', 'playlist', 'comment', 'review', 'user') NOT NULL,
    content_id INT NOT NULL,
    
    reason ENUM('spam', 'inappropriate', 'copyright', 'harassment', 'other') NOT NULL,
    description TEXT,
    
    status ENUM('pending', 'reviewing', 'resolved', 'dismissed') DEFAULT 'pending',
    admin_notes TEXT,
    reviewed_by INT,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    resolved_at TIMESTAMP NULL,
    
    FOREIGN KEY (reporter_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (reviewed_by) REFERENCES admin_users(admin_id) ON DELETE SET NULL,
    INDEX idx_status (status),
    INDEX idx_content (content_type, content_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- New Releases Table
CREATE TABLE IF NOT EXISTS new_releases (
  id INT PRIMARY KEY AUTO_INCREMENT,
  item_type ENUM('song', 'album', 'playlist', 'auto_album') NOT NULL,
  item_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_item (item_type, item_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 8. NOTIFICATIONS
-- ============================================

-- Notifications Table
CREATE TABLE notifications (
    notification_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    
    title VARCHAR(255) NOT NULL,
    message TEXT,
    notification_type ENUM('info', 'success', 'warning', 'error') DEFAULT 'info',
    
    action_url VARCHAR(255),
    action_text VARCHAR(50),
    
    entity_type VARCHAR(50),
    entity_id INT,
    
    is_read BOOLEAN DEFAULT FALSE,
    read_at TIMESTAMP NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_read (is_read)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 9. ANALYTICS & STATS
-- ============================================

-- Daily Stats Table
CREATE TABLE daily_stats (
    stat_id INT PRIMARY KEY AUTO_INCREMENT,
    stat_date DATE NOT NULL,
    
    total_users INT DEFAULT 0,
    new_users INT DEFAULT 0,
    active_users INT DEFAULT 0,
    premium_users INT DEFAULT 0,
    
    total_songs INT DEFAULT 0,
    new_songs INT DEFAULT 0,
    total_plays INT DEFAULT 0,
    total_downloads INT DEFAULT 0,
    
    revenue DECIMAL(10,2) DEFAULT 0.00,
    subscriptions_revenue DECIMAL(10,2) DEFAULT 0.00,
    purchases_revenue DECIMAL(10,2) DEFAULT 0.00,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    UNIQUE KEY unique_date (stat_date),
    INDEX idx_date (stat_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Song Analytics Table
CREATE TABLE song_analytics (
    analytics_id BIGINT PRIMARY KEY AUTO_INCREMENT,
    song_id INT NOT NULL,
    
    stat_date DATE NOT NULL,
    plays INT DEFAULT 0,
    unique_listeners INT DEFAULT 0,
    downloads INT DEFAULT 0,
    likes INT DEFAULT 0,
    shares INT DEFAULT 0,
    
    top_country VARCHAR(100),
    top_age_group VARCHAR(20),
    
    revenue_generated DECIMAL(10,2) DEFAULT 0.00,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (song_id) REFERENCES songs(song_id) ON DELETE CASCADE,
    UNIQUE KEY unique_song_date (song_id, stat_date),
    INDEX idx_song (song_id),
    INDEX idx_date (stat_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 10. SETTINGS & CONFIGURATIONS
-- ============================================

-- Site Settings Table
CREATE TABLE site_settings (
    setting_id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    setting_type ENUM('string', 'number', 'boolean', 'json') DEFAULT 'string',
    description TEXT,
    
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_key (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- INSERT DEFAULT DATA
-- ============================================

-- Insert Default Genres
INSERT INTO genres (genre_name, genre_slug, icon, color, display_order) VALUES
('Pop', 'pop', 'fa-star', '#FF69B4', 1),
('Rock', 'rock', 'fa-guitar', '#8B0000', 2),
('Hip Hop', 'hip-hop', 'fa-microphone', '#FFD700', 3),
('Electronic', 'electronic', 'fa-bolt', '#00BFFF', 4),
('Jazz', 'jazz', 'fa-saxophone', '#DAA520', 5),
('Classical', 'classical', 'fa-music', '#8B4513', 6),
('Country', 'country', 'fa-hat-cowboy', '#B8860B', 7),
('R&B', 'rnb', 'fa-heart', '#DC143C', 8),
('Indie', 'indie', 'fa-compact-disc', '#9370DB', 9),
('Reggae', 'reggae', 'fa-leaf', '#228B22', 10);

INSERT INTO site_settings (setting_key, setting_value, setting_type, description) VALUES
('site_name', 'SoundSphere', 'string', 'Website name'),
('site_tagline', 'Your Music, Your Vibe', 'string', 'Website tagline'),
('enable_registration', 'true', 'boolean', 'Allow new user registration'),
('require_email_verification', 'true', 'boolean', 'Require email verification for new users'),
('default_subscription_plan', 'free', 'string', 'Default subscription plan for new users'),
('max_upload_size', '52428800', 'number', 'Maximum file upload size in bytes (50MB)'),
('allowed_audio_formats', 'mp3,wav,flac,m4a', 'string', 'Allowed audio file formats'),
('allowed_image_formats', 'jpg,jpeg,png,webp', 'string', 'Allowed image file formats'),
('plays_per_revenue', '1000', 'number', 'Number of plays required for revenue count'),
('revenue_per_play', '0.004', 'number', 'Revenue per play in USD');

-- Insert Initial Permissions
INSERT INTO permissions (permission_name, permission_slug) VALUES
('Upload Music', 'music.upload'),
('Manage Songs', 'music.manage'),
('View Analytics', 'analytics.view'),
('Manage Users', 'users.manage'),
('Payout Access', 'financial.payout'),
('Global Settings', 'admin.settings');

-- Map Roles to Permissions
INSERT INTO role_permissions (role, permission_id) 
SELECT 'admin', permission_id FROM permissions;

INSERT INTO role_permissions (role, permission_id) 
SELECT 'artist', permission_id FROM permissions WHERE permission_slug IN ('music.upload', 'analytics.view', 'financial.payout');

-- ============================================
-- END OF DATABASE SCHEMA
-- ============================================
