import db from '../../utilities/connection.js';

/**
 * POST /api/artists/my-auto-album/generate
 * Generate or refresh the auto album for the logged-in artist.
 * Picks top 10 most-played songs from play_history.
 */
export const generateAutoAlbum = async (req, res, next) => {
    try {
        const artistId = req.user.artistId;
        const userId = req.user.userId;

        if (!artistId) {
            return res.status(403).json({
                success: false,
                message: "Not an artist"
            });
        }

        // Step 1-3: Get top 10 most played songs for this artist
        // We join with play_history to get recent/actual play counts, 
        // but fallback to s.total_plays if play_history is sparse.
        const [topSongs] = await db.query(
            `SELECT s.song_id, s.song_title, s.cover_image, s.duration, s.genre, s.total_plays,
                    COUNT(ph.play_id) AS history_play_count
             FROM songs s
             LEFT JOIN play_history ph ON s.song_id = ph.song_id
             WHERE s.artist_id = ?
               AND s.status = 'published'
               AND s.visibility = 'public'
             GROUP BY s.song_id, s.song_title, s.cover_image, s.duration, s.genre, s.total_plays
             ORDER BY history_play_count DESC, s.total_plays DESC, s.created_at DESC
             LIMIT 10`,
            [artistId]
        );

        if (topSongs.length === 0) {
            return res.status(400).json({
                success: false,
                message: "No published songs found. Upload and publish songs first."
            });
        }

        // Get artist name for the album title
        const [artists] = await db.query(
            `SELECT artist_name FROM artists WHERE artist_id = ?`,
            [artistId]
        );

        if (artists.length === 0) {
            return res.status(404).json({
                success: false,
                message: "Artist record not found."
            });
        }
        const artist = artists[0];

        const albumTitle = `${artist.artist_name} – Top Hits`;
        const description = `Auto-generated collection of the most played songs by ${artist.artist_name}. Updated on ${new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })}.`;

        // Use the cover of the #1 song as the album cover
        const coverImage = topSongs[0].cover_image || null;

        // Step 4-5: Upsert into auto_albums
        const [existing] = await db.query(
            `SELECT auto_album_id FROM auto_albums WHERE artist_id = ?`,
            [artistId]
        );

        let autoAlbumId;

        if (existing.length > 0) {
            // Update existing
            autoAlbumId = existing[0].auto_album_id;

            await db.query(
                `UPDATE auto_albums 
                 SET album_title = ?, description = ?, cover_image = ?, 
                     total_tracks = ?, updated_at = NOW()
                 WHERE auto_album_id = ?`,
                [albumTitle, description, coverImage, topSongs.length, autoAlbumId]
            );

            // Clear old songs
            await db.query(
                `DELETE FROM auto_album_songs WHERE auto_album_id = ?`,
                [autoAlbumId]
            );

            // Update new_releases for this auto-album to bring it to top

        } else {
            // Insert new
            const [result] = await db.query(
                `INSERT INTO auto_albums (artist_id, album_title, description, cover_image, total_tracks)
                 VALUES (?, ?, ?, ?, ?)`,
                [artistId, albumTitle, description, coverImage, topSongs.length]
            );
            autoAlbumId = result.insertId;

            // Add to new_releases table

        }

        // Insert ranked songs using a batch insert for efficiency
        if (topSongs.length > 0) {
            const values = topSongs.map((s, i) => [
                autoAlbumId, 
                s.song_id, 
                i + 1, 
                s.history_play_count || 0
            ]);
            
            await db.query(
                `INSERT INTO auto_album_songs (auto_album_id, song_id, rank_position, play_count)
                 VALUES ?`,
                [values]
            );
        }

        return res.status(200).json({
            success: true,
            message: "Auto album generated successfully!",
            data: {
                auto_album_id: autoAlbumId,
                title: albumTitle,
                total_tracks: topSongs.length,
                songs: topSongs.map((s, i) => ({
                    rank: i + 1,
                    song_id: s.song_id,
                    song_title: s.song_title,
                    play_count: s.play_count
                }))
            }
        });

    } catch (error) {
        console.error("GENERATE AUTO ALBUM ERROR:", error);
        next(error);
    }
};

/**
 * GET /api/artists/my-auto-album
 * Get the auto album for the logged-in artist.
 */
export const getMyAutoAlbum = async (req, res, next) => {
    try {
        const artistId = req.user.artistId;

        if (!artistId) {
            return res.status(403).json({
                success: false,
                message: "Not an artist"
            });
        }

        const [album] = await db.query(
            `SELECT aa.*, a.artist_name, a.profile_image
             FROM auto_albums aa
             JOIN artists a ON aa.artist_id = a.artist_id
             WHERE aa.artist_id = ?`,
            [artistId]
        );

        if (album.length === 0) {
            return res.status(200).json({
                success: true,
                exists: false,
                message: "No auto album generated yet.",
                album: null,
                songs: []
            });
        }

        const [songs] = await db.query(
            `SELECT aas.rank_position, aas.play_count,
                    s.song_id, s.song_title, s.duration, s.cover_image, 
                    s.genre, s.total_plays, s.total_likes
             FROM auto_album_songs aas
             JOIN songs s ON aas.song_id = s.song_id
             WHERE aas.auto_album_id = ?
             ORDER BY aas.rank_position ASC`,
            [album[0].auto_album_id]
        );

        return res.status(200).json({
            success: true,
            exists: true,
            album: album[0],
            songs
        });

    } catch (error) {
        console.error("GET MY AUTO ALBUM ERROR:", error);
        next(error);
    }
};

/**
 * GET /api/albums/auto/:artistId
 * Public endpoint — get auto album for any artist.
 */
export const getAutoAlbumByArtist = async (req, res, next) => {
    try {
        const artistId = req.params.artistId;

        const [album] = await db.query(
            `SELECT aa.*, a.artist_name, a.profile_image
             FROM auto_albums aa
             JOIN artists a ON aa.artist_id = a.artist_id
             WHERE aa.artist_id = ?`,
            [artistId]
        );

        if (album.length === 0) {
            return res.status(404).json({
                success: false,
                message: "No auto album found for this artist."
            });
        }

        const [songs] = await db.query(
            `SELECT aas.rank_position, aas.play_count,
                    s.song_id, s.song_title, s.duration, s.cover_image,
                    s.genre, s.total_plays, s.total_likes
             FROM auto_album_songs aas
             JOIN songs s ON aas.song_id = s.song_id
             WHERE aas.auto_album_id = ?
             ORDER BY aas.rank_position ASC`,
            [album[0].auto_album_id]
        );

        return res.status(200).json({
            success: true,
            album: album[0],
            songs
        });

    } catch (error) {
        console.error("GET AUTO ALBUM BY ARTIST ERROR:", error);
        next(error);
    }
};
