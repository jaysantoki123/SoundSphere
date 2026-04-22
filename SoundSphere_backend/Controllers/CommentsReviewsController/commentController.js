import db from '../../utilities/connection.js';

// Update comment
export const updateComment = async (req, res, next) => {
    try {
        const commentId = req.params.id;
        const { text } = req.body;
        const [result] = await db.query(
            `UPDATE comments SET comment_text = ? WHERE comment_id = ?`,
            [text, commentId]
        );
        if (result.affectedRows === 0) return res.status(404).json({ success: false, message: 'Comment not found' });
        res.status(200).json({ success: true, message: 'Comment updated' });
    } catch (error) {
        next(error);
    }
};

// Delete comment
export const deleteComment = async (req, res, next) => {
    try {
        const commentId = req.params.id;
        const [result] = await db.query(`DELETE FROM comments WHERE comment_id = ?`, [commentId]);
        if (result.affectedRows === 0) return res.status(404).json({ success: false, message: 'Comment not found' });
        res.status(200).json({ success: true, message: 'Comment deleted' });
    } catch (error) {
        next(error);
    }
};

// Reply to comment
export const replyToComment = async (req, res, next) => {
    try {
        const parentId = req.params.id;
        const userId = req.user?.id || 1; // MOCKED
        const { text, type, id } = req.body; 

        const [result] = await db.query(
            `INSERT INTO comments (user_id, commentable_type, commentable_id, parent_comment_id, comment_text) 
             VALUES (?, ?, ?, ?, ?)`,
            [userId, type, id, parentId, text]
        );
        res.status(201).json({ success: true, comment_id: result.insertId });
    } catch (error) {
        next(error);
    }
};
