import db from '../../utilities/connection.js';

// --- ARTIST EARNINGS ---

// GET /admin/earnings
export const getAllEarnings = async (req, res, next) => {
    try {
        const [earnings] = await db.query(
            `SELECT e.*, a.artist_name FROM artist_earnings e 
             JOIN artists a ON e.artist_id = a.artist_id`
        );
        res.status(200).json({ success: true, data: earnings });
    } catch (error) {
        next(error);
    }
};

// PUT /admin/earnings/:id (Adjust balance/revenue)
export const updateEarnings = async (req, res, next) => {
    try {
        const { total_revenue, available_balance, pending_amount } = req.body;
        const fields = [];
        const values = [];
        if (total_revenue !== undefined) { fields.push('total_revenue = ?'); values.push(total_revenue); }
        if (available_balance !== undefined) { fields.push('available_balance = ?'); values.push(available_balance); }
        if (pending_amount !== undefined) { fields.push('pending_amount = ?'); values.push(pending_amount); }

        if (fields.length === 0) return res.status(400).json({ success: false, message: 'No fields to update' });

        values.push(req.params.id);
        const [result] = await db.query(`UPDATE artist_earnings SET ${fields.join(', ')} WHERE earning_id = ?`, values);
        if (result.affectedRows === 0) return res.status(404).json({ success: false, message: 'Earning record not found' });

        res.status(200).json({ success: true, message: 'Earnings updated successfully' });
    } catch (error) {
        next(error);
    }
};

// --- WITHDRAWALS ---

// GET /admin/withdrawals
export const getAllWithdrawals = async (req, res, next) => {
    try {
        const [withdrawals] = await db.query(
            `SELECT w.*, a.artist_name FROM artist_withdrawals w 
             JOIN artists a ON w.artist_id = a.artist_id ORDER BY w.requested_at DESC`
        );
        res.status(200).json({ success: true, data: withdrawals });
    } catch (error) {
        next(error);
    }
};

// PUT /admin/withdrawals/:id (Update status/process)
export const updateWithdrawalStatus = async (req, res, next) => {
    try {
        const { status, transaction_id, notes } = req.body;
        const fields = [];
        const values = [];
        if (status !== undefined) { fields.push('status = ?'); values.push(status); }
        if (transaction_id !== undefined) { fields.push('transaction_id = ?'); values.push(transaction_id); }
        if (notes !== undefined) { fields.push('notes = ?'); values.push(notes); }

        if (status === 'processing') fields.push('processed_at = NOW()');
        if (status === 'completed') fields.push('completed_at = NOW()');

        if (fields.length === 0) return res.status(400).json({ success: false, message: 'No fields to update' });

        values.push(req.params.id);
        const [result] = await db.query(`UPDATE artist_withdrawals SET ${fields.join(', ')} WHERE withdrawal_id = ?`, values);
        if (result.affectedRows === 0) return res.status(404).json({ success: false, message: 'Withdrawal not found' });

        res.status(200).json({ success: true, message: 'Withdrawal updated successfully' });
    } catch (error) {
        next(error);
    }
};
