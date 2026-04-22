import express from 'express';
import { 
    updateComment, 
    deleteComment, 
    replyToComment 
} from '../../Controllers/CommentsReviewsController/commentController.js';
import { protect } from '../../middlewares/protect_route.js';

export const commentsReviewsRouter = express.Router();

// 9. Comments & Reviews
/**
 * @swagger
 * /comments/{id}:
 *   put:
 *     summary: Update a comment
 *     tags: [Comments]
 *     parameters:
 *       - in: path
 *         name: id
 *         required: true
 *         schema:
 *           type: integer
 *     requestBody:
 *       required: true
 *       content:
 *         application/json:
 *           schema:
 *             type: object
 *             properties:
 *               text:
 *                 type: string
 *     responses:
 *       200:
 *         description: Comment updated
 *   delete:
 *     summary: Delete a comment
 *     tags: [Comments]
 *     parameters:
 *       - in: path
 *         name: id
 *         required: true
 *         schema:
 *           type: integer
 *     responses:
 *       200:
 *         description: Comment deleted
 */
commentsReviewsRouter.put('/comments/:id', protect, updateComment);
commentsReviewsRouter.delete('/comments/:id', protect, deleteComment);

/**
 * @swagger
 * /comments/{id}/reply:
 *   post:
 *     summary: Reply to a comment
 *     tags: [Comments]
 *     parameters:
 *       - in: path
 *         name: id
 *         required: true
 *         schema:
 *           type: integer
 *     requestBody:
 *       required: true
 *       content:
 *         application/json:
 *           schema:
 *             type: object
 *             properties:
 *               text:
 *                 type: string
 *               type:
 *                 type: string
 *                 enum: [song, album, playlist]
 *               id:
 *                 type: integer
 *     responses:
 *       201:
 *         description: Reply created
 */
commentsReviewsRouter.post('/comments/:id/like', protect, (req, res) => res.status(200).json({ message: 'Like a comment' }));
commentsReviewsRouter.post('/comments/:id/reply', protect, replyToComment);

commentsReviewsRouter.put('/reviews/:id', protect, (req, res) => res.status(200).json({ message: 'Update review' }));
commentsReviewsRouter.delete('/reviews/:id', protect, (req, res) => res.status(200).json({ message: 'Delete review' }));
