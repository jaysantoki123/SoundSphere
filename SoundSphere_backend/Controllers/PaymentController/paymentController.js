import db from '../../utilities/connection.js';

// Initiate a payment / Create transaction
export const initiatePayment = async (req, res, next) => {
    try {
        const userId = req.user?.id || req.body.user_id || 6; // MOCKED: Defaulting to valid seed user ID 6
        const { amount, currency, payment_method, payment_type, reference_id } = req.body;

        if (!amount || !payment_type) {
            return res.status(400).json({ success: false, message: 'Amount and payment type are required' });
        }

        // 1. Generate a mock transaction ID
        const transactionId = `SS-${Date.now()}-${Math.floor(Math.random() * 1000)}`;

        // 2. Record the payment as pending in our DB
        const [result] = await db.query(
            `INSERT INTO payments (user_id, amount, currency, payment_method, transaction_id, payment_status, payment_type, reference_id) 
             VALUES (?, ?, ?, ?, ?, 'pending', ?, ?)`,
            [userId, amount, currency || 'USD', payment_method || 'stripe', transactionId, payment_type, reference_id]
        );

        res.status(201).json({
            success: true,
            message: 'Payment initiated successfully',
            transaction: {
                payment_id: result.insertId,
                transaction_id: transactionId,
                amount,
                status: 'pending'
            },
            portal_url: `http://localhost:5000/api/payments/portal/${transactionId}` // Mock portal link
        });
    } catch (error) {
        next(error);
    }
};

// Mock Payment Gateway Portal (Simulates Third-Party Redirect)
export const paymentPortal = async (req, res, next) => {
    try {
        const { transactionId } = req.params;
        
        // In a real app, this would be an HTML page with card inputs
        res.send(`
            <html>
                <body style="font-family: sans-serif; display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100vh; background: #121212; color: white;">
                    <h1>SoundSphere Payment Portal</h1>
                    <p>Transaction: <strong>${transactionId}</strong></p>
                    <div style="margin-top: 20px;">
                        <button onclick="window.location.href='/api/payments/verify/${transactionId}?status=success'" style="padding: 10px 20px; background: #1DB954; color: white; border: none; border-radius: 20px; cursor: pointer; margin-right: 10px;">Simulate Success</button>
                        <button onclick="window.location.href='/api/payments/verify/${transactionId}?status=failed'" style="padding: 10px 20px; background: #ff4444; color: white; border: none; border-radius: 20px; cursor: pointer;">Simulate Failure</button>
                    </div>
                </body>
            </html>
        `);
    } catch (error) {
        next(error);
    }
};

// Verify Payment / Webhook
export const verifyPayment = async (req, res, next) => {
    try {
        const { transactionId } = req.params;
        const { status } = req.query; // Simulated status from portal

        const dbStatus = status === 'success' ? 'completed' : 'failed';

        // 1. Update Payment Record
        const [result] = await db.query(
            `UPDATE payments SET payment_status = ?, payment_date = CURRENT_TIMESTAMP WHERE transaction_id = ?`,
            [dbStatus, transactionId]
        );

        if (result.affectedRows === 0) {
            return res.status(404).json({ success: false, message: 'Transaction not found' });
        }

        // 2. Logic if successful (e.g., upgrade subscription, mark song as purchased)
        if (dbStatus === 'completed') {
            const [[payment]] = await db.query(`SELECT * FROM payments WHERE transaction_id = ?`, [transactionId]);
            
            if (payment.payment_type === 'subscription') {
                await db.query(
                    `UPDATE users SET subscription_plan = 'premium' WHERE user_id = ?`,
                    [payment.user_id]
                );
            }
        }

        res.status(200).json({ 
            success: true, 
            message: `Payment ${dbStatus}`,
            status: dbStatus 
        });
    } catch (error) {
        next(error);
    }
};
