import db from '../../utilities/connection.js';

// Follow a user or artist
export const followUserArtist = async (req, res, next) => {
    try {
        const followerId = req.user.userId; // Corrected: Using userId from token payload
        const { following_id, following_type } = req.body; // type can be 'user' or 'artist'

        if (!following_id || !['user', 'artist'].includes(following_type)) {
            return res.status(400).json({ success: false, message: 'Invalid following id or type' });
        }

        const [result] = await db.query(
            `INSERT IGNORE INTO user_follows (follower_id, following_id, following_type) VALUES (?, ?, ?)`,
            [followerId, following_id, following_type]
        );

        if (result.affectedRows === 0) {
            return res.status(400).json({ success: false, message: 'Already following' });
        }

        // If following an artist, increment their total_followers
        if (following_type === 'artist') {
            await db.query(
                `UPDATE artists SET total_followers = total_followers + 1 WHERE artist_id = ?`,
                [following_id]
            );
        }

        res.status(200).json({ success: true, message: `Successfully followed ${following_type}` });
    } catch (error) {
        next(error);
    }
};

// Unfollow a user or artist
export const unfollowUserArtist = async (req, res, next) => {
    try {
        const followerId = req.user.userId; // Corrected: Using userId from token payload
        const { following_id, following_type } = req.body; 

        if (!following_id || !['user', 'artist'].includes(following_type)) {
            return res.status(400).json({ success: false, message: 'Invalid following id or type' });
        }

        const [result] = await db.query(
            `DELETE FROM user_follows WHERE follower_id = ? AND following_id = ? AND following_type = ?`,
            [followerId, following_id, following_type]
        );

        if (result.affectedRows === 0) {
            return res.status(404).json({ success: false, message: 'Not following this entity' });
        }

        // If unfollowing an artist, decrement their total_followers
        if (following_type === 'artist') {
            await db.query(
                `UPDATE artists SET total_followers = GREATEST(0, total_followers - 1) WHERE artist_id = ?`,
                [following_id]
            );
        }

        res.status(200).json({ success: true, message: `Successfully unfollowed ${following_type}` });
    } catch (error) {
        next(error);
    }
};

// Check if following an artist
export const checkFollowStatus = async (req, res, next) => {
    try {
        const followerId = req.user.userId; // Corrected: Using userId from token payload
        const { following_id, following_type } = req.query;

        if (!following_id || !following_type) {
            return res.status(400).json({ success: false, message: 'Missing following_id or following_type' });
        }

        const [rows] = await db.query(
            `SELECT 1 FROM user_follows WHERE follower_id = ? AND following_id = ? AND following_type = ?`,
            [followerId, following_id, following_type]
        );

        res.status(200).json({ 
            success: true, 
            isFollowing: rows.length > 0 
        });
    } catch (error) {
        next(error);
    }
};

// Get User's Followers
export const getUserFollowers = async (req, res, next) => {
    try {
        const userId = req.params.id;
        const [followers] = await db.query(
            `SELECT u.user_id, u.username, u.full_name, u.profile_picture
             FROM user_follows uf
             JOIN users u ON uf.follower_id = u.user_id
             WHERE uf.following_id = ? AND uf.following_type = 'user'`,
            [userId]
        );

        res.status(200).json({ success: true, count: followers.length, followers });
    } catch (error) {
        next(error);
    }
};

// Get User's Following
export const getUserFollowing = async (req, res, next) => {
    try {
        const userId = req.params.id;
        // Fetching both users and artists requires a bit more complex logic or 2 queries. 
        // We will just fetch followed users for this boilerplate.
        const [following] = await db.query(
            `SELECT u.user_id, u.username, u.full_name, u.profile_picture
             FROM user_follows uf
             JOIN users u ON uf.following_id = u.user_id
             WHERE uf.follower_id = ? AND uf.following_type = 'user'`,
            [userId]
        );

        res.status(200).json({ success: true, count: following.length, following });
    } catch (error) {
        next(error);
    }
};

// Get Listening History
export const getListeningHistory = async (req, res, next) => {
    try {
        const userId = req.params.id;
        const [history] = await db.query(
            `SELECT ph.play_id, ph.played_at, ph.source, s.song_id, s.song_title, a.artist_name
             FROM play_history ph
             JOIN songs s ON ph.song_id = s.song_id
             JOIN artists a ON s.artist_id = a.artist_id
             WHERE ph.user_id = ?
             ORDER BY ph.played_at DESC LIMIT 50`,
            [userId]
        );

        res.status(200).json({ success: true, count: history.length, history });
    } catch (error) {
        next(error);
    }
}
