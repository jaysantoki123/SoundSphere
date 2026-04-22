import db from '../../utilities/connection.js';

// Like an album
export const likeAlbum = async (req, res, next) => {
    try {
        const albumId = req.params.id;
        const userId = req.user?.userId;
        
        if (!userId) {
            return res.status(401).json({ success: false, message: 'Unauthorized' });
        }

        const [result] = await db.query(
            `INSERT IGNORE INTO user_likes (user_id, likeable_type, likeable_id) VALUES (?, 'album', ?)`,
            [userId, albumId]
        );

        if (result.affectedRows === 0) {
            return res.status(400).json({ success: false, message: 'Already liked' });
        }

        await db.query(`UPDATE albums SET total_likes = total_likes + 1 WHERE album_id = ?`, [albumId]);

        res.status(200).json({ success: true, message: 'Album liked successfully' });
    } catch (error) {
        next(error);
    }
};

// Unlike an album
export const unlikeAlbum = async (req, res, next) => {
    try {
        const albumId = req.params.id;
        const userId = req.user?.userId;
        
        if (!userId) {
            return res.status(401).json({ success: false, message: 'Unauthorized' });
        }

        const [result] = await db.query(
            `DELETE FROM user_likes WHERE user_id = ? AND likeable_type = 'album' AND likeable_id = ?`,
            [userId, albumId]
        );

        if (result.affectedRows === 0) {
            return res.status(400).json({ success: false, message: 'Not liked yet' });
        }

        await db.query(`UPDATE albums SET total_likes = GREATEST(total_likes - 1, 0) WHERE album_id = ?`, [albumId]);

        res.status(200).json({ success: true, message: 'Album unliked successfully' });
    } catch (error) {
        next(error);
    }
};

export const getLikedAlbums = async (req, res) => {
    const userId = req.user.userId;

    try {
        const [albums] = await db.query(
            `SELECT a.* 
             FROM user_liked ul
             JOIN albums a ON a.album_id = ul.likeable_id
             WHERE ul.user_id = ? AND ul.likeable_type = 'album'`,
            [userId]
        );

        res.status(200).json(albums);

    } catch (error) {
        res.status(500).json({ message: "Server error" });
    }
};
