import db from '../../utilities/connection.js';

// GET /admin/subscriptions
export const getAllSubscriptions = async (req, res, next) => {
    try {
        const page = parseInt(req.query.page) || 1;
        const limit = parseInt(req.query.limit) || 10;
        const status = req.query.status || '';
        const offset = (page - 1) * limit;

        let query = `SELECT s.*, u.username, u.email FROM subscriptions s 
                      LEFT JOIN users u ON s.user_id = u.user_id`;
        let countQuery = 'SELECT COUNT(*) as total FROM subscriptions';
        const params = [];
        const countParams = [];

        if (status) {
            query += ' WHERE s.status = ?';
            countQuery += ' WHERE status = ?';
            params.push(status);
            countParams.push(status);
        }

        query += ' ORDER BY s.created_at DESC LIMIT ? OFFSET ?';
        params.push(limit, offset);

        const [subscriptions] = await db.query(query, params);
        const [totalResult] = await db.query(countQuery, countParams);

        res.status(200).json({
            success: true,
            data: subscriptions,
            pagination: { page, limit, total: totalResult[0].total, totalPages: Math.ceil(totalResult[0].total / limit) }
        });
    } catch (error) {
        next(error);
    }
};

// GET /admin/subscriptions/:id
export const getSubscriptionById = async (req, res, next) => {
    try {
        const [sub] = await db.query(
            `SELECT s.*, u.username, u.email FROM subscriptions s 
             LEFT JOIN users u ON s.user_id = u.user_id 
             WHERE s.subscription_id = ?`,
            [req.params.id]
        );

        if (sub.length === 0) {
            return res.status(404).json({ success: false, message: 'Subscription not found' });
        }

        res.status(200).json({ success: true, data: sub[0] });
    } catch (error) {
        next(error);
    }
};

// PUT /admin/subscriptions/:id
export const updateSubscription = async (req, res, next) => {
    try {
        const subId = req.params.id;
        const { plan_type, status, billing_cycle, end_date, next_billing_date } = req.body;

        const [existing] = await db.query('SELECT subscription_id FROM subscriptions WHERE subscription_id = ?', [subId]);
        if (existing.length === 0) {
            return res.status(404).json({ success: false, message: 'Subscription not found' });
        }

        const fields = [];
        const values = [];
        const map = { plan_type, status, billing_cycle, end_date, next_billing_date };

        for (const [key, val] of Object.entries(map)) {
            if (val !== undefined) { fields.push(`${key} = ?`); values.push(val); }
        }

        if (status === 'cancelled') {
            fields.push('cancelled_at = NOW()');
        }

        if (fields.length === 0) {
            return res.status(400).json({ success: false, message: 'No fields to update' });
        }

        values.push(subId);
        await db.query(`UPDATE subscriptions SET ${fields.join(', ')} WHERE subscription_id = ?`, values);

        res.status(200).json({ success: true, message: 'Subscription updated successfully' });
    } catch (error) {
        next(error);
    }
};

// DELETE /admin/subscriptions/:id
export const deleteSubscription = async (req, res, next) => {
    try {
        const [result] = await db.query('DELETE FROM subscriptions WHERE subscription_id = ?', [req.params.id]);

        if (result.affectedRows === 0) {
            return res.status(404).json({ success: false, message: 'Subscription not found' });
        }

        res.status(200).json({ success: true, message: 'Subscription deleted successfully' });
    } catch (error) {
        next(error);
    }
};

// GET /admin/payments
export const getAllPayments = async (req, res, next) => {
    try {
        const page = parseInt(req.query.page) || 1;
        const limit = parseInt(req.query.limit) || 10;
        const status = req.query.status || '';
        const offset = (page - 1) * limit;

        let query = `SELECT p.*, u.username, u.email FROM payments p 
                      LEFT JOIN users u ON p.user_id = u.user_id`;
        let countQuery = 'SELECT COUNT(*) as total FROM payments';
        const params = [];
        const countParams = [];

        if (status) {
            query += ' WHERE p.payment_status = ?';
            countQuery += ' WHERE payment_status = ?';
            params.push(status);
            countParams.push(status);
        }

        query += ' ORDER BY p.payment_date DESC LIMIT ? OFFSET ?';
        params.push(limit, offset);

        const [payments] = await db.query(query, params);
        const [totalResult] = await db.query(countQuery, countParams);

        res.status(200).json({
            success: true,
            data: payments,
            pagination: { page, limit, total: totalResult[0].total, totalPages: Math.ceil(totalResult[0].total / limit) }
        });
    } catch (error) {
        next(error);
    }
};

// GET /admin/payments/:id
export const getPaymentById = async (req, res, next) => {
    try {
        const [payment] = await db.query(
            `SELECT p.*, u.username, u.email FROM payments p 
             LEFT JOIN users u ON p.user_id = u.user_id 
             WHERE p.payment_id = ?`,
            [req.params.id]
        );

        if (payment.length === 0) {
            return res.status(404).json({ success: false, message: 'Payment not found' });
        }

        res.status(200).json({ success: true, data: payment[0] });
    } catch (error) {
        next(error);
    }
};
