import db from '../../utilities/connection.js';

// Get user notifications
export const getUserNotifications = async (req, res, next) => {
    try {
        const userId = req.user?.id || 1; // MOCKED
        const [notifications] = await db.query(
            `SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 50`,
            [userId]
        );
        res.status(200).json({ success: true, count: notifications.length, notifications });
    } catch (error) {
        next(error);
    }
};

// Get unread notification count
export const getUnreadCount = async (req, res, next) => {
    try {
        const userId = req.user?.id || 1; // MOCKED
        const [[{ count }]] = await db.query(
            `SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = FALSE`,
            [userId]
        );
        res.status(200).json({ success: true, unread_count: count });
    } catch (error) {
        next(error);
    }
};

// Mark notification as read
export const markAsRead = async (req, res, next) => {
    try {
        const notificationId = req.params.id;
        const [result] = await db.query(
            `UPDATE notifications SET is_read = TRUE, read_at = CURRENT_TIMESTAMP WHERE notification_id = ?`,
            [notificationId]
        );
        if (result.affectedRows === 0) {
             return res.status(404).json({ success: false, message: 'Notification not found' });
        }
        res.status(200).json({ success: true, message: 'Notification marked as read' });
    } catch (error) {
        next(error);
    }
};

// Mark all as read
export const markAllAsRead = async (req, res, next) => {
    try {
        const userId = req.user?.id || 1; // MOCKED
        await db.query(`UPDATE notifications SET is_read = TRUE, read_at = CURRENT_TIMESTAMP WHERE user_id = ?`, [userId]);
        res.status(200).json({ success: true, message: 'All notifications marked as read' });
    } catch (error) {
        next(error);
    }
};
