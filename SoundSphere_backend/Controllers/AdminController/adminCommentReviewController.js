import db from '../../utilities/connection.js';

// --- COMMENTS ---

// GET /admin/comments
export const getAllComments = async (req, res, next) => {
    try {
        const page = parseInt(req.query.page) || 1;
        const limit = parseInt(req.query.limit) || 10;
        const offset = (page - 1) * limit;

        const [comments] = await db.query(
            `SELECT c.*, u.username FROM comments c 
             LEFT JOIN users u ON c.user_id = u.user_id 
             ORDER BY c.created_at DESC LIMIT ? OFFSET ?`,
            [limit, offset]
        );

        const [[{ total }]] = await db.query('SELECT COUNT(*) as total FROM comments');

        res.status(200).json({
            success: true,
            data: comments,
            pagination: { page, limit, total, totalPages: Math.ceil(total / limit) }
        });
    } catch (error) {
        next(error);
    }
};

// DELETE /admin/comments/:id
export const deleteComment = async (req, res, next) => {
    try {
        const [result] = await db.query('DELETE FROM comments WHERE comment_id = ?', [req.params.id]);
        if (result.affectedRows === 0) return res.status(404).json({ success: false, message: 'Comment not found' });
        res.status(200).json({ success: true, message: 'Comment deleted successfully' });
    } catch (error) {
        next(error);
    }
};

// PUT /admin/comments/:id (Moderate)
export const updateCommentStatus = async (req, res, next) => {
    try {
        const { is_approved, is_pinned } = req.body;
        const fields = [];
        const values = [];
        if (is_approved !== undefined) { fields.push('is_approved = ?'); values.push(is_approved); }
        if (is_pinned !== undefined) { fields.push('is_pinned = ?'); values.push(is_pinned); }

        if (fields.length === 0) return res.status(400).json({ success: false, message: 'No fields to update' });

        values.push(req.params.id);
        const [result] = await db.query(`UPDATE comments SET ${fields.join(', ')} WHERE comment_id = ?`, values);
        if (result.affectedRows === 0) return res.status(404).json({ success: false, message: 'Comment not found' });

        res.status(200).json({ success: true, message: 'Comment updated successfully' });
    } catch (error) {
        next(error);
    }
};

// --- REVIEWS ---

// GET /admin/reviews
export const getAllReviews = async (req, res, next) => {
    try {
        const page = parseInt(req.query.page) || 1;
        const limit = parseInt(req.query.limit) || 10;
        const offset = (page - 1) * limit;

        const [reviews] = await db.query(
            `SELECT r.*, u.username FROM reviews r 
             LEFT JOIN users u ON r.user_id = u.user_id 
             ORDER BY r.created_at DESC LIMIT ? OFFSET ?`,
            [limit, offset]
        );

        const [[{ total }]] = await db.query('SELECT COUNT(*) as total FROM reviews');

        res.status(200).json({
            success: true,
            data: reviews,
            pagination: { page, limit, total, totalPages: Math.ceil(total / limit) }
        });
    } catch (error) {
        next(error);
    }
};

// DELETE /admin/reviews/:id
export const deleteReview = async (req, res, next) => {
    try {
        const [result] = await db.query('DELETE FROM reviews WHERE review_id = ?', [req.params.id]);
        if (result.affectedRows === 0) return res.status(404).json({ success: false, message: 'Review not found' });
        res.status(200).json({ success: true, message: 'Review deleted successfully' });
    } catch (error) {
        next(error);
    }
};

// PUT /admin/reviews/:id (Moderate)
export const updateReviewStatus = async (req, res, next) => {
    try {
        const { is_approved, is_featured } = req.body;
        const fields = [];
        const values = [];
        if (is_approved !== undefined) { fields.push('is_approved = ?'); values.push(is_approved); }
        if (is_featured !== undefined) { fields.push('is_featured = ?'); values.push(is_featured); }

        if (fields.length === 0) return res.status(400).json({ success: false, message: 'No fields to update' });

        values.push(req.params.id);
        const [result] = await db.query(`UPDATE reviews SET ${fields.join(', ')} WHERE review_id = ?`, values);
        if (result.affectedRows === 0) return res.status(404).json({ success: false, message: 'Review not found' });

        res.status(200).json({ success: true, message: 'Review updated successfully' });
    } catch (error) {
        next(error);
    }
};
