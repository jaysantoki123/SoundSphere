import express from 'express';
import { 
    getUserNotifications, 
    getUnreadCount, 
    markAsRead, 
    markAllAsRead 
} from '../../Controllers/NotificationController/notificationController.js';
import { protect } from '../../middlewares/protect_route.js';

export const notificationRouter = express.Router();

notificationRouter.use(protect);

/**
 * @swagger
 * /notifications:
 *   get:
 *     summary: Get all user notifications
 *     tags: [Notifications]
 *     responses:
 *       200:
 *         description: List of notifications
 */
notificationRouter.get('/', getUserNotifications);

/**
 * @swagger
 * /notifications/unread-count:
 *   get:
 *     summary: Get unread notification count
 *     tags: [Notifications]
 *     responses:
 *       200:
 *         description: Unread notification count
 */
notificationRouter.get('/unread-count', getUnreadCount);

/**
 * @swagger
 * /notifications/read-all:
 *   put:
 *     summary: Mark all notifications as read
 *     tags: [Notifications]
 *     responses:
 *       200:
 *         description: All notifications marked as read
 */
notificationRouter.put('/read-all', markAllAsRead);

notificationRouter.get('/:id', (req, res) => res.status(200).json({ message: 'Get single notification' }));

/**
 * @swagger
 * /notifications/{id}/read:
 *   put:
 *     summary: Mark a single notification as read
 *     tags: [Notifications]
 *     parameters:
 *       - in: path
 *         name: id
 *         required: true
 *         schema:
 *           type: integer
 *     responses:
 *       200:
 *         description: Notification marked as read
 */
notificationRouter.put('/:id/read', markAsRead);
notificationRouter.delete('/:id', (req, res) => res.status(200).json({ message: 'Delete notification' }));
