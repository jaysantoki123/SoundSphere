import db from '../../utilities/connection.js';
import jwt from 'jsonwebtoken';
import dotenv from 'dotenv';
dotenv.config();

// Like a song
export const likeSong = async (req, res, next) => {
    try {
        const songId = req.params.id;
        const userId = req.user?.userId;
        
        if (!userId) {
            return res.status(401).json({ success: false, message: 'Unauthorized' });
        }

        const [result] = await db.query(
            `INSERT IGNORE INTO user_likes (user_id, likeable_type, likeable_id) VALUES (?, 'song', ?)`,
            [userId, songId]
        );

        if (result.affectedRows === 0) {
            return res.status(400).json({ success: false, message: 'Already liked' });
        }
        
        await db.query(`UPDATE songs SET total_likes = total_likes + 1 WHERE song_id = ?`, [songId]);

        res.status(200).json({ success: true, message: 'Song liked successfully' });
    } catch (error) {
        next(error);
    }
};

// Unlike a song
export const unlikeSong = async (req, res, next) => {
    try {
        const songId = req.params.id;
        const userId = req.user?.userId;
        
        if (!userId) {
            return res.status(401).json({ success: false, message: 'Unauthorized' });
        }

        const [result] = await db.query(
            `DELETE FROM user_likes WHERE user_id = ? AND likeable_type = 'song' AND likeable_id = ?`,
            [userId, songId]
        );

        if (result.affectedRows === 0) {
            return res.status(400).json({ success: false, message: 'Not liked yet' });
        }

        await db.query(`UPDATE songs SET total_likes = GREATEST(total_likes - 1, 0) WHERE song_id = ?`, [songId]);

        res.status(200).json({ success: true, message: 'Song unliked successfully' });
    } catch (error) {
        next(error);
    }
};

// Record song play
export const recordSongPlay = async (req, res, next) => {
    try {
        const songId = req.params.id;
        let userId = null;

        // Get userId from accessToken cookie if logged in
        const token = req.cookies?.accessToken;
        if (token) {
            try {
                const decoded = jwt.verify(token, process.env.JWT_SECRET);
                userId = decoded.userId;
            } catch (err) {}
        }

        const ipAddress = req.ip || req.connection.remoteAddress || 'unknown';
        const sourceIdent = userId ? `USER:${userId}` : `IP:${ipAddress}`;

        // Check if this source has already played this song in the last 10 minutes
        const [recentPlays] = await db.query(
            `SELECT play_id FROM play_history 
             WHERE song_id = ? AND 
             (user_id = ? OR source = ?) AND 
             played_at > DATE_SUB(NOW(), INTERVAL 10 MINUTE)`,
            [songId, userId, `IP:${ipAddress}`]
        );

        if (recentPlays.length > 0) {
            // Already counted recently, do not count again to prevent spam
            return res.status(200).json({ success: true, message: 'Play already counted recently (spam prevention)', spam_prevented: true });
        }
        
        // Count the play
        await db.query(`UPDATE songs SET total_plays = total_plays + 1 WHERE song_id = ?`, [songId]);
        
        // Also update album total_plays if this song belongs to an album
        await db.query(`
            UPDATE albums a
            JOIN songs s ON a.album_id = s.album_id
            SET a.total_plays = a.total_plays + 1
            WHERE s.song_id = ?
        `, [songId]);

        // Also update artist total_plays
        await db.query(`
            UPDATE artists a
            JOIN songs s ON a.artist_id = s.artist_id
            SET a.total_plays = a.total_plays + 1
            WHERE s.song_id = ?
        `, [songId]);
        
        // Add to history
        await db.query(
            `INSERT INTO play_history (user_id, song_id, device_type, source, played_duration) VALUES (?, ?, ?, ?, ?)`,
            [userId, songId, req.body.device_type || 'web', `IP:${ipAddress}`, req.body.played_duration || 10]
        );

        res.status(200).json({ success: true, message: 'Song play recorded successfully', spam_prevented: false });
    } catch (error) {
        next(error);
    }
};

// Get song comments
export const getSongComments = async (req, res, next) => {
    try {
        const songId = req.params.id;
        const [comments] = await db.query(
            `SELECT c.comment_id, c.comment_text, c.created_at, u.username, u.profile_picture 
             FROM comments c
             JOIN users u ON c.user_id = u.user_id
             WHERE c.commentable_type = 'song' AND c.commentable_id = ? AND c.is_approved = TRUE
             ORDER BY c.created_at DESC`,
            [songId]
        );

        res.status(200).json({ success: true, count: comments.length, comments });
    } catch (error) {
        next(error);
    }
};

// Add comment to song
export const addSongComment = async (req, res, next) => {
    try {
        const songId = req.params.id;
        const userId = req.user?.id || 1; // MOCKED
        const { text } = req.body;
        
        if (!text) {
             return res.status(400).json({ success: false, message: 'Comment text is required' });
        }

        const [result] = await db.query(
            `INSERT INTO comments (user_id, commentable_type, commentable_id, comment_text) VALUES (?, 'song', ?, ?)`,
            [userId, songId, text]
        );

        res.status(201).json({ success: true, message: 'Comment added', comment_id: result.insertId });
    } catch (error) {
        next(error);
    }
};
