import db from '../../utilities/connection.js';

// GET /admin/reports — List reported content (paginated + filter by status)
export const getAllReports = async (req, res, next) => {
    try {
        const page = parseInt(req.query.page) || 1;
        const limit = parseInt(req.query.limit) || 10;
        const status = req.query.status || '';
        const offset = (page - 1) * limit;

        let query = `SELECT rc.*, u.username as reporter_name, au.admin_id as reviewer_admin_id
                      FROM reported_content rc 
                      LEFT JOIN users u ON rc.reporter_id = u.user_id 
                      LEFT JOIN admin_users au ON rc.reviewed_by = au.admin_id`;
        let countQuery = 'SELECT COUNT(*) as total FROM reported_content';
        const params = [];
        const countParams = [];

        if (status) {
            query += ' WHERE rc.status = ?';
            countQuery += ' WHERE status = ?';
            params.push(status);
            countParams.push(status);
        }

        query += ' ORDER BY rc.created_at DESC LIMIT ? OFFSET ?';
        params.push(limit, offset);

        const [reports] = await db.query(query, params);
        const [totalResult] = await db.query(countQuery, countParams);

        res.status(200).json({
            success: true,
            data: reports,
            pagination: { page, limit, total: totalResult[0].total, totalPages: Math.ceil(totalResult[0].total / limit) }
        });
    } catch (error) {
        next(error);
    }
};

// GET /admin/reports/:id
export const getReportById = async (req, res, next) => {
    try {
        const [report] = await db.query(
            `SELECT rc.*, u.username as reporter_name 
             FROM reported_content rc 
             LEFT JOIN users u ON rc.reporter_id = u.user_id 
             WHERE rc.report_id = ?`,
            [req.params.id]
        );

        if (report.length === 0) {
            return res.status(404).json({ success: false, message: 'Report not found' });
        }

        res.status(200).json({ success: true, data: report[0] });
    } catch (error) {
        next(error);
    }
};

// PUT /admin/reports/:id — Update report status + admin notes
export const updateReport = async (req, res, next) => {
    try {
        const reportId = req.params.id;
        const { status, admin_notes, reviewed_by } = req.body;

        const [existing] = await db.query('SELECT report_id FROM reported_content WHERE report_id = ?', [reportId]);
        if (existing.length === 0) {
            return res.status(404).json({ success: false, message: 'Report not found' });
        }

        const fields = [];
        const values = [];

        if (status !== undefined) { fields.push('status = ?'); values.push(status); }
        if (admin_notes !== undefined) { fields.push('admin_notes = ?'); values.push(admin_notes); }
        if (reviewed_by !== undefined) { fields.push('reviewed_by = ?'); values.push(reviewed_by); }

        if (status === 'resolved' || status === 'dismissed') {
            fields.push('resolved_at = NOW()');
        }

        if (fields.length === 0) {
            return res.status(400).json({ success: false, message: 'No fields to update' });
        }

        values.push(reportId);
        await db.query(`UPDATE reported_content SET ${fields.join(', ')} WHERE report_id = ?`, values);

        res.status(200).json({ success: true, message: 'Report updated successfully' });
    } catch (error) {
        next(error);
    }
};

// DELETE /admin/reports/:id
export const deleteReport = async (req, res, next) => {
    try {
        const [result] = await db.query('DELETE FROM reported_content WHERE report_id = ?', [req.params.id]);

        if (result.affectedRows === 0) {
            return res.status(404).json({ success: false, message: 'Report not found' });
        }

        res.status(200).json({ success: true, message: 'Report deleted successfully' });
    } catch (error) {
        next(error);
    }
};
