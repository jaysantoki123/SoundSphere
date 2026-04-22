import db from '../../utilities/connection.js';

// Get dashboard stats
export const getDashboardStats = async (req, res, next) => {
    try {
        const [[{ total_users }]] = await db.query(`SELECT COUNT(*) as total_users FROM users`);
        const [[{ total_songs }]] = await db.query(`SELECT COUNT(*) as total_songs FROM songs`);
        const [[{ total_plays }]] = await db.query(`SELECT SUM(total_plays) as total_plays FROM songs`);

        res.status(200).json({
            success: true,
            stats: { total_users, total_songs, total_plays: total_plays || 0 }
        });
    } catch (error) {
        next(error);
    }
};

// Get top songs
export const getTopSongs = async (req, res, next) => {
    try {
        const limit = parseInt(req.query.limit) || 10;
        const [songs] = await db.query(
            `SELECT s.song_id, s.song_title, s.total_plays, a.artist_name 
             FROM songs s 
             JOIN artists a ON s.artist_id = a.artist_id 
             ORDER BY s.total_plays DESC LIMIT ?`,
            [limit]
        );
        res.status(200).json({ success: true, songs });
    } catch (error) {
        next(error);
    }
};
