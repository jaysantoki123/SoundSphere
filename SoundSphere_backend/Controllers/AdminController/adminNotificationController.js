import db from '../../utilities/connection.js';

// GET /admin/notifications
export const getAllNotifications = async (req, res, next) => {
    try {
        const page = parseInt(req.query.page) || 1;
        const limit = parseInt(req.query.limit) || 20;
        const offset = (page - 1) * limit;

        const [notifications] = await db.query(
            `SELECT n.*, u.username FROM notifications n 
             LEFT JOIN users u ON n.user_id = u.user_id 
             ORDER BY n.created_at DESC LIMIT ? OFFSET ?`,
            [limit, offset]
        );

        const [[{ total }]] = await db.query('SELECT COUNT(*) as total FROM notifications');

        res.status(200).json({
            success: true,
            data: notifications,
            pagination: { page, limit, total, totalPages: Math.ceil(total / limit) }
        });
    } catch (error) {
        next(error);
    }
};

// POST /admin/notifications (Send manual notification to user)
export const createNotification = async (req, res, next) => {
    try {
        const { user_id, title, message, notification_type, action_url } = req.body;
        if (!user_id || !title || !message) {
            return res.status(400).json({ success: false, message: 'user_id, title, and message are required' });
        }

        const [result] = await db.query(
            `INSERT INTO notifications (user_id, title, message, notification_type, action_url) 
             VALUES (?, ?, ?, ?, ?)`,
            [user_id, title, message, notification_type || 'info', action_url || null]
        );

        res.status(201).json({ success: true, message: 'Notification sent', id: result.insertId });
    } catch (error) {
        next(error);
    }
};

// DELETE /admin/notifications/:id
export const deleteNotification = async (req, res, next) => {
    try {
        const [result] = await db.query('DELETE FROM notifications WHERE notification_id = ?', [req.params.id]);
        if (result.affectedRows === 0) return res.status(404).json({ success: false, message: 'Notification not found' });
        res.status(200).json({ success: true, message: 'Notification deleted' });
    } catch (error) {
        next(error);
    }
};
