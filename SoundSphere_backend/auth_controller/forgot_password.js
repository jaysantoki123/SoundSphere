import db from "../utilities/connection.js"
import crypto from "crypto";
import { sendResetPasswordEmail } from "../utils/sendResetPasswordEmail.js";
import bcrypt from 'bcrypt';

export const sendPasswordResetLink = async (req, res) => {
    const { email } = req.body
    try {
        const [user] = await db.query('select * from users where email = ?', [email])


        if (user.length === 0) {
            return res.status(200).json({
                message: 'If account exists, password reset link sent'
            });
        }

        const rawToken = crypto.randomBytes(32).toString('hex');
        const hashedToken = crypto
            .createHash('sha256')
            .update(rawToken)
            .digest('hex');

        const expiry = new Date(Date.now() + 15 * 60 * 1000);

        await db.query(
            `UPDATE users 
             SET reset_token = ?, reset_expires = ?
             WHERE user_id = ?`,
            [hashedToken, expiry, user[0].user_id]
        );

        await sendResetPasswordEmail(user[0].name, user[0].email, rawToken);

        return res.status(200).json({
            message: 'If account exists, password reset link sent'
        });

    } catch (err) {
        console.error("RESET LINK ERROR:", err);

        return res.status(500).json({
            message: 'Internal server error'
        });
    }

}

export const resetPassword = async (req, res) => {
    const { password } = req.body;
    const rawToken = req.query.resetToken;
    try {
        if (!rawToken) {
            return res.status(400).json({
                message: "Token missing"
            });
        }

        const hashedToken = crypto.createHash('sha256').update(rawToken).digest('hex');

        const [user] = await db.query(
            `SELECT user_id 
             FROM users 
             WHERE reset_token = ? 
             AND reset_expires > ?`,
            [hashedToken, new Date()]
        );

        if (user.length === 0) {
            return res.status(400).json({
                message: "Invalid or expired token"
            });
        }

        const hashedPassword = await bcrypt.hash(password, 12);

        await db.query(
            `UPDATE users 
             SET password_hash = ?, 
                 reset_token = NULL, 
                 reset_expires = NULL 
             WHERE user_id = ?`,
            [hashedPassword, user[0].user_id]
        );

        await db.query(
            `UPDATE sessions 
             SET is_active = false 
             WHERE user_id = ?`,
            [user[0].user_id]
        );


        return res.status(200).json({
            message: "Password reset successful"
        });

    } catch (err) {
        console.error("RESET PASSWORD ERROR:", err);

        return res.status(500).json({
            message: "Internal server error"
        });
    }
}