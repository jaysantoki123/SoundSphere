import express from 'express';
import { 
    initiatePayment, 
    paymentPortal, 
    verifyPayment 
} from '../../Controllers/PaymentController/paymentController.js';
import { protect } from '../../middlewares/protect_route.js';

export const subscriptionPaymentRouter = express.Router();

// 10. Subscription & Payments
/**
 * @swagger
 * /payments/initiate:
 *   post:
 *     summary: Initiate a payment
 *     tags: [Payments]
 *     requestBody:
 *       required: true
 *       content:
 *         application/json:
 *           schema:
 *             type: object
 *             properties:
 *               amount:
 *                 type: number
 *               payment_type:
 *                 type: string
 *                 enum: [subscription, song_purchase, album_purchase]
 *               user_id:
 *                 type: integer
 *     responses:
 *       201:
 *         description: Payment initiated
 */
subscriptionPaymentRouter.post('/payments/initiate', protect, initiatePayment);

/**
 * @swagger
 * /payments/portal/{transactionId}:
 *   get:
 *     summary: View payment portal
 *     tags: [Payments]
 *     parameters:
 *       - in: path
 *         name: transactionId
 *         required: true
 *         schema:
 *           type: string
 *     responses:
 *       200:
 *         description: HTML Payment Portal
 */
subscriptionPaymentRouter.get('/payments/portal/:transactionId', paymentPortal);

/**
 * @swagger
 * /payments/verify/{transactionId}:
 *   get:
 *     summary: Verify/Complete a payment
 *     tags: [Payments]
 *     parameters:
 *       - in: path
 *         name: transactionId
 *         required: true
 *         schema:
 *           type: string
 *       - in: query
 *         name: status
 *         required: true
 *         schema:
 *           type: string
 *           enum: [success, failed]
 *     responses:
 *       200:
 *         description: Payment status updated
 */
subscriptionPaymentRouter.get('/payments/verify/:transactionId', verifyPayment);

subscriptionPaymentRouter.post('/payments/purchase-song', protect, (req, res) => res.status(200).json({ message: 'Purchase single song' }));
subscriptionPaymentRouter.post('/payments/purchase-album', protect, (req, res) => res.status(200).json({ message: 'Purchase album' }));
