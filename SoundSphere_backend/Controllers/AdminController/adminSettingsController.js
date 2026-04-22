import db from '../../utilities/connection.js';

// GET /admin/settings — Get all site settings
export const getAllSettings = async (req, res, next) => {
    try {
        const [settings] = await db.query('SELECT * FROM site_settings ORDER BY setting_id ASC');
        res.status(200).json({ success: true, data: settings });
    } catch (error) {
        next(error);
    }
};

// GET /admin/settings/:key — Get single setting by key
export const getSettingByKey = async (req, res, next) => {
    try {
        const [setting] = await db.query(
            'SELECT * FROM site_settings WHERE setting_key = ?',
            [req.params.key]
        );

        if (setting.length === 0) {
            return res.status(404).json({ success: false, message: 'Setting not found' });
        }

        res.status(200).json({ success: true, data: setting[0] });
    } catch (error) {
        next(error);
    }
};

// PUT /admin/settings — Bulk update settings
export const updateSettings = async (req, res, next) => {
    try {
        const { settings } = req.body;

        if (!settings || !Array.isArray(settings)) {
            return res.status(400).json({ 
                success: false, 
                message: 'settings array is required, e.g. [{ "key": "site_name", "value": "MySite" }]' 
            });
        }

        for (const s of settings) {
            if (s.key && s.value !== undefined) {
                await db.query(
                    'UPDATE site_settings SET setting_value = ? WHERE setting_key = ?',
                    [s.value, s.key]
                );
            }
        }

        res.status(200).json({ success: true, message: 'Settings updated successfully' });
    } catch (error) {
        next(error);
    }
};

// POST /admin/settings — Create a new setting
export const createSetting = async (req, res, next) => {
    try {
        const { setting_key, setting_value, setting_type, description } = req.body;

        if (!setting_key) {
            return res.status(400).json({ success: false, message: 'setting_key is required' });
        }

        const [result] = await db.query(
            `INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
             VALUES (?, ?, ?, ?)`,
            [setting_key, setting_value || null, setting_type || 'string', description || null]
        );

        res.status(201).json({
            success: true,
            message: 'Setting created successfully',
            data: { setting_id: result.insertId }
        });
    } catch (error) {
        if (error.code === 'ER_DUP_ENTRY') {
            return res.status(409).json({ success: false, message: 'Setting key already exists' });
        }
        next(error);
    }
};

// DELETE /admin/settings/:key
export const deleteSetting = async (req, res, next) => {
    try {
        const [result] = await db.query('DELETE FROM site_settings WHERE setting_key = ?', [req.params.key]);

        if (result.affectedRows === 0) {
            return res.status(404).json({ success: false, message: 'Setting not found' });
        }

        res.status(200).json({ success: true, message: 'Setting deleted successfully' });
    } catch (error) {
        next(error);
    }
};

// GET /admin/analytics/overview — Dashboard analytics
export const getAnalyticsOverview = async (req, res, next) => {
    try {
        const [[userStats]] = await db.query(
            `SELECT COUNT(*) as total_users, 
             SUM(CASE WHEN role = 'artist' THEN 1 ELSE 0 END) as total_artists,
             SUM(CASE WHEN is_active = true THEN 1 ELSE 0 END) as active_users,
             SUM(CASE WHEN subscription_plan = 'premium' OR subscription_plan = 'pro' THEN 1 ELSE 0 END) as premium_users
             FROM users`
        );

        const [[songStats]] = await db.query(
            `SELECT COUNT(*) as total_songs, 
             SUM(total_plays) as total_plays,
             SUM(total_downloads) as total_downloads
             FROM songs`
        );

        const [[albumStats]] = await db.query('SELECT COUNT(*) as total_albums FROM albums');
        const [[playlistStats]] = await db.query('SELECT COUNT(*) as total_playlists FROM playlists');

        const [[revenueStats]] = await db.query(
            `SELECT COALESCE(SUM(amount), 0) as total_revenue FROM payments WHERE payment_status = 'completed'`
        );

        res.status(200).json({
            success: true,
            data: {
                users: userStats,
                songs: songStats,
                albums: albumStats,
                playlists: playlistStats,
                revenue: revenueStats
            }
        });
    } catch (error) {
        next(error);
    }
};
