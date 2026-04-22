-- ============================================
-- AUTO ALBUM CREATION TABLES
-- ============================================

-- Auto Albums Table (one per artist)
CREATE TABLE IF NOT EXISTS auto_albums (
    auto_album_id INT PRIMARY KEY AUTO_INCREMENT,
    artist_id INT NOT NULL,
    album_title VARCHAR(200) NOT NULL DEFAULT 'Top Hits',
    description TEXT,
    cover_image VARCHAR(255),
    total_tracks INT DEFAULT 0,
    generated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (artist_id) REFERENCES artists(artist_id) ON DELETE CASCADE,
    UNIQUE KEY unique_artist_auto_album (artist_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Auto Album Songs Junction Table
CREATE TABLE IF NOT EXISTS auto_album_songs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    auto_album_id INT NOT NULL,
    song_id INT NOT NULL,
    rank_position INT NOT NULL,
    play_count INT DEFAULT 0,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (auto_album_id) REFERENCES auto_albums(auto_album_id) ON DELETE CASCADE,
    FOREIGN KEY (song_id) REFERENCES songs(song_id) ON DELETE CASCADE,
    UNIQUE KEY unique_auto_song (auto_album_id, song_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
