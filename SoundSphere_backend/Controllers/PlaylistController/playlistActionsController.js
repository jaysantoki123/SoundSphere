import db from '../../utilities/connection.js';

// Add song to playlist
export const addSongToPlaylist = async (req, res, next) => {
    try {
        const playlistId = req.params.id;
        const { song_id } = req.body;
        const userId = req.user?.userId;

        if (!userId) {
            return res.status(401).json({ success: false, message: 'Unauthorized' });
        }

        // Check if user is owner OR if playlist is collaborative
        const [playlist] = await db.query(
            `SELECT user_id, is_collaborative FROM playlists WHERE playlist_id = ?`,
            [playlistId]
        );

        if (playlist.length === 0) {
            return res.status(404).json({ success: false, message: 'Playlist not found' });
        }

        const isOwner = playlist[0].user_id === userId;
        const isCollab = playlist[0].is_collaborative === 1;

        if (!isOwner && !isCollab) {
            return res.status(403).json({ success: false, message: 'Not authorized to add songs to this playlist' });
        }

        // Get current max position
        const [[{ maxPos }]] = await db.query(
            `SELECT COALESCE(MAX(position), 0) as maxPos FROM playlist_songs WHERE playlist_id = ?`,
            [playlistId]
        );

        await db.query(
            `INSERT INTO playlist_songs (playlist_id, song_id, position, added_by) VALUES (?, ?, ?, ?)`,
            [playlistId, song_id, maxPos + 1, userId]
        );

        // Get song duration to update playlist total duration
        const [[song]] = await db.query(`SELECT duration FROM songs WHERE song_id = ?`, [song_id]);
        const duration = song ? song.duration : 0;

        // Update playlist song count and duration
        await db.query(
            `UPDATE playlists SET total_songs = total_songs + 1, total_duration = total_duration + ? WHERE playlist_id = ?`,
            [duration, playlistId]
        );

        res.status(201).json({ success: true, message: 'Song added to playlist' });
    } catch (error) {
        next(error);
    }
};

// Remove song from playlist
export const removeSongFromPlaylist = async (req, res, next) => {
    try {
        const { id: playlistId, songId } = req.params;
        const userId = req.user?.userId;

        if (!userId) {
            return res.status(401).json({ success: false, message: 'Unauthorized' });
        }

        // Check if user is owner OR if playlist is collaborative
        const [playlist] = await db.query(
            `SELECT user_id, is_collaborative FROM playlists WHERE playlist_id = ?`,
            [playlistId]
        );

        if (playlist.length === 0) {
            return res.status(404).json({ success: false, message: 'Playlist not found' });
        }

        const isOwner = playlist[0].user_id === userId;
        const isCollab = playlist[0].is_collaborative === 1;

        if (!isOwner && !isCollab) {
            return res.status(403).json({ success: false, message: 'Not authorized to remove songs from this playlist' });
        }

        // Get song duration before deleting it from playlist
        const [[song]] = await db.query(`SELECT duration FROM songs WHERE song_id = ?`, [songId]);
        const duration = song ? song.duration : 0;

        const [result] = await db.query(
            `DELETE FROM playlist_songs WHERE playlist_id = ? AND song_id = ?`,
            [playlistId, songId]
        );

        if (result.affectedRows > 0) {
            await db.query(
                `UPDATE playlists 
                 SET total_songs = GREATEST(total_songs - 1, 0),
                     total_duration = GREATEST(total_duration - ?, 0)
                 WHERE playlist_id = ?`, 
                [duration, playlistId]
            );
            res.status(200).json({ success: true, message: 'Song removed from playlist' });
        } else {
            res.status(404).json({ success: false, message: 'Song not found in playlist' });
        }
    } catch (error) {
        next(error);
    }
};

// Like/Follow playlist
export const likePlaylist = async (req, res, next) => {
    try {
        const playlistId = req.params.id;
        const userId = req.user?.userId;

        if (!userId) {
            return res.status(401).json({ success: false, message: 'Unauthorized' });
        }

        const [result] = await db.query(
            `INSERT IGNORE INTO user_likes (user_id, likeable_type, likeable_id) VALUES (?, 'playlist', ?)`,
            [userId, playlistId]
        );

        if (result.affectedRows > 0) {
            await db.query(`UPDATE playlists SET total_likes = total_likes + 1 WHERE playlist_id = ?`, [playlistId]);
            res.status(200).json({ success: true, message: 'Playlist liked' });
        } else {
            res.status(400).json({ success: false, message: 'Already liked' });
        }
    } catch (error) {
        next(error);
    }
};

// Unlike playlist
export const unlikePlaylist = async (req, res, next) => {
    try {
        const playlistId = req.params.id;
        const userId = req.user?.userId;

        if (!userId) {
            return res.status(401).json({ success: false, message: 'Unauthorized' });
        }

        const [result] = await db.query(
            `DELETE FROM user_likes WHERE user_id = ? AND likeable_type = 'playlist' AND likeable_id = ?`,
            [userId, playlistId]
        );

        if (result.affectedRows > 0) {
            await db.query(`UPDATE playlists SET total_likes = GREATEST(total_likes - 1, 0) WHERE playlist_id = ?`, [playlistId]);
            res.status(200).json({ success: true, message: 'Playlist unliked' });
        } else {
            res.status(404).json({ success: false, message: 'Not liked' });
        }
    } catch (error) {
        next(error);
    }
};

// Increment playlist play count
export const incrementPlaylistPlayCount = async (req, res, next) => {
    try {
        const playlistId = req.params.id;

        await db.query(
            `UPDATE playlists SET total_plays = total_plays + 1 WHERE playlist_id = ?`,
            [playlistId]
        );

        res.status(200).json({ success: true, message: 'Playlist play count updated' });
    } catch (error) {
        next(error);
    }
};
