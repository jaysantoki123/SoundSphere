import db from '../../utilities/connection.js';

// --- LIKES ---
export const getAllLikes = async (req, res, next) => {
    try {
        const [likes] = await db.query(
            `SELECT ul.*, u.username FROM user_likes ul JOIN users u ON ul.user_id = u.user_id ORDER BY ul.created_at DESC LIMIT 100`
        );
        res.status(200).json({ success: true, data: likes });
    } catch (error) {
        next(error);
    }
};

export const deleteLike = async (req, res, next) => {
    try {
        const [result] = await db.query('DELETE FROM user_likes WHERE like_id = ?', [req.params.id]);
        if (result.affectedRows === 0) return res.status(404).json({ success: false, message: 'Like record not found' });
        res.status(200).json({ success: true, message: 'Like removed' });
    } catch (error) {
        next(error);
    }
};

// --- FOLLOWS ---
export const getAllFollows = async (req, res, next) => {
    try {
        const [follows] = await db.query(
            `SELECT uf.*, u.username as follower_name FROM user_follows uf 
             JOIN users u ON uf.follower_id = u.user_id ORDER BY uf.created_at DESC LIMIT 100`
        );
        res.status(200).json({ success: true, data: follows });
    } catch (error) {
        next(error);
    }
};

export const deleteFollow = async (req, res, next) => {
    try {
        const [result] = await db.query('DELETE FROM user_follows WHERE follow_id = ?', [req.params.id]);
        if (result.affectedRows === 0) return res.status(404).json({ success: false, message: 'Follow record not found' });
        res.status(200).json({ success: true, message: 'Follow removed' });
    } catch (error) {
        next(error);
    }
};

// --- HISTORY ---
export const getGlobalPlayHistory = async (req, res, next) => {
    try {
        const [history] = await db.query(
            `SELECT ph.*, u.username, s.song_title FROM play_history ph 
             LEFT JOIN users u ON ph.user_id = u.user_id 
             JOIN songs s ON ph.song_id = s.song_id 
             ORDER BY ph.played_at DESC LIMIT 100`
        );
        res.status(200).json({ success: true, data: history });
    } catch (error) {
        next(error);
    }
};

// --- ACTIVITY LOGS ---
export const getActivityLogs = async (req, res, next) => {
    try {
        const [logs] = await db.query(
            `SELECT al.*, u.username FROM activity_logs al 
             LEFT JOIN users u ON al.user_id = u.user_id 
             ORDER BY al.created_at DESC LIMIT 100`
        );
        res.status(200).json({ success: true, data: logs });
    } catch (error) {
        next(error);
    }
};
