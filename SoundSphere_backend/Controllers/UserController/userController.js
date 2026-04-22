import db from '../../utilities/connection.js';
import bcrypt from 'bcrypt';

// Get User Profile
export const getUserProfile = async (req, res, next) => {
    try {
        const userId = req.params.id;
        const [user] = await db.query(
            `SELECT u.*, 
             (SELECT SUM(played_duration) / 3600 FROM play_history WHERE user_id = u.user_id) as listening_hours,
             (SELECT COUNT(*) FROM play_history WHERE user_id = u.user_id) as songs_played
             FROM users u WHERE u.user_id = ?`,
            [userId]
        );

        if (user.length === 0) {
            return res.status(404).json({ success: false, message: 'User not found' });
        }

        res.status(200).json({ success: true, user: user[0] });
    } catch (error) {
        next(error);
    }
};

// Update User Profile
export const updateUserProfile = async (req, res, next) => {
    try {
        const userId = req.params.id;
        const { firstname, lastname, username, email, date_of_birth, phone, gender, bio, country, city, profile_picture } = req.body;
        
        // Combine firstname and lastname into full_name for the database
        const full_name = [firstname, lastname].filter(Boolean).join(' ');

        const [result] = await db.query(
            `UPDATE users SET full_name = ?, username = ?, email = ?, date_of_birth = ?, phone = ?, gender = ?, bio = ?, country = ?, city = ?, profile_picture = ? WHERE user_id = ?`,
            [full_name, username, email, date_of_birth, phone, gender, bio, country, city, profile_picture, userId]
        );

        if (result.affectedRows === 0) {
            return res.status(404).json({ success: false, message: 'User not found or no changes made' });
        }

        res.status(200).json({ success: true, message: 'Profile updated successfully' });
    } catch (error) {
        next(error);
    }
};

// Delete User Account
export const deleteUserAccount = async (req, res, next) => {
    try {
        const userId = req.params.id;
        const [result] = await db.query(`DELETE FROM users WHERE user_id = ?`, [userId]);

        if (result.affectedRows === 0) {
            return res.status(404).json({ success: false, message: 'User not found' });
        }

        res.status(200).json({ success: true, message: 'User account deleted successfully' });
    } catch (error) {
        next(error);
    }
};

// Get User's Playlists
export const getUserPlaylists = async (req, res, next) => {
    try {
        const userId = req.params.id;
        const limit = parseInt(req.query.limit) || 50;
        const [playlists] = await db.query(
            `SELECT p.playlist_id, p.playlist_name, p.description, p.cover_image, p.is_collaborative, p.total_songs, p.total_duration, p.created_at
             FROM playlists p
             WHERE p.user_id = ? AND p.visibility = 'public'
             ORDER BY p.created_at DESC
             LIMIT ?`,
            [userId, limit]
        );

        res.status(200).json({ success: true, count: playlists.length, playlists });
    } catch (error) {
        next(error);
    }
};

// Get User's Liked Songs
export const getUserLikedSongs = async (req, res, next) => {
    try {
        const userId = req.params.id;
        const limit = parseInt(req.query.limit) || 50;
        const [likedSongs] = await db.query(
            `SELECT s.song_id, s.song_title, s.duration, s.cover_image, s.genre, a.artist_name, ul.created_at as liked_at
             FROM user_likes ul
             JOIN songs s ON ul.likeable_id = s.song_id AND ul.likeable_type = 'song'
             LEFT JOIN artists a ON s.artist_id = a.artist_id
             WHERE ul.user_id = ?
             ORDER BY ul.created_at DESC
             LIMIT ?`,
            [userId, limit]
        );

        res.status(200).json({ success: true, count: likedSongs.length, likedSongs });
    } catch (error) {
        next(error);
    }
};

export const changePassword = async (req, res, next) => {
    try {
        const userId = req.params.id;
        const { currentPassword, password } = req.body;

        if (!currentPassword || !password) {
            return res.status(400).json({ success: false, message: 'All fields are required' });
        }

        // 1. Get user's current password
        const [user] = await db.query(`SELECT password_hash FROM users WHERE user_id = ?`, [userId]);
        if (user.length === 0) {
            return res.status(404).json({ success: false, message: 'User not found' });
        }

        // 2. Verify current password
        const isMatch = await bcrypt.compare(currentPassword, user[0].password_hash);
        if (!isMatch) {
            return res.status(401).json({ success: false, message: 'Incorrect current password' });
        }

        // 3. Hash new password and update
        const salt = 12;
        const hashedPassword = await bcrypt.hash(password, salt);
        const [update] = await db.query(`UPDATE users SET password_hash = ? WHERE user_id = ?`, [hashedPassword, userId]);

        if (update.affectedRows === 0) {
            return res.status(404).json({ success: false, message: 'Failed to update password' });
        }

        res.status(200).json({ success: true, message: 'Password changed successfully' });

    } catch (error) {
        next(error);
    }

}