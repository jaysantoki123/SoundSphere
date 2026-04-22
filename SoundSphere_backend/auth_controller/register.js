import bcrypt from "bcrypt"
import crypto from 'crypto'
import db from "../utilities/connection.js"
import { sendVerificationMail } from '../utils/sendEmailVerification.js';


export const registerUser = async (req, res) => {
    let { firstname, lastname, email, password, role, phone } = req.body;

    try {
        // ✅ normalize
        firstname = firstname?.trim();
        lastname = lastname?.trim();
        email = email?.trim().toLowerCase();
        password = password?.trim();
        phone = phone?.trim();

        if (!firstname || !lastname || !email || !password) {
            return res.status(400).json({
                message: "All fields are required"
            });
        }

        // Generate username from email (part before @)
        let username = email.split('@')[0];
        // Ensure username is clean (only alphanumeric and underscores)
        username = username.replace(/[^a-zA-Z0-0_]/g, '');

        // default role
        role = role === 'artist' ? 'artist' : 'listener';

        // check existing email or username
        const [existing] = await db.query(
            'SELECT * FROM users WHERE email = ? OR username = ?',
            [email, username]
        );

        if (existing.length > 0) {
            // If username exists, append some random digits to make it unique
            if (existing.some(u => u.username === username)) {
                username = username + Math.floor(1000 + Math.random() * 9000);
            }

            // Still check if email specifically exists to return clear error
            if (existing.some(u => u.email === email)) {
                return res.status(409).json({
                    message: 'User with this email already exists'
                });
            }
        }

        // hash password
        const hashedPassword = await bcrypt.hash(password, 12);

        // email verification
        const rawToken = crypto.randomBytes(32).toString('hex');
        const hashedToken = crypto
            .createHash('sha256')
            .update(rawToken)
            .digest('hex');

        const expiry = new Date(Date.now() + 15 * 60 * 1000);

        // ✅ insert user
        const [result] = await db.query(
            `INSERT INTO users 
            (firstname, lastname, username, email, phone, password_hash, verification_token, verification_expires, role) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)`,
            [
                firstname,
                lastname,
                username,
                email,
                phone,
                hashedPassword,
                hashedToken,
                expiry,
                role
            ]
        );

        const userId = result.insertId;

        // 🔥 create artist profile if needed
        if (role === 'artist') {
            const artistName = firstname + ' ' + lastname;
            const slug = artistName.toLowerCase().replace(/\s+/g, '-');

            await db.query(
                `INSERT INTO artists (user_id, artist_name, artist_slug)
                 VALUES (?, ?, ?)`,
                [userId, artistName, slug]
            );
        }

        await sendVerificationMail(firstname, email, rawToken);

        return res.status(201).json({
            message: "Registration successful, verify your email"
        });

    } catch (error) {
        console.error("REGISTER ERROR:", error);

        if (error.code === 'ER_DUP_ENTRY') {
            return res.status(409).json({
                message: "User already exists"
            });
        }

        return res.status(500).json({
            message: "Internal server error"
        });
    }
};

export const verifyEmail = async (req, res) => {
    const rawToken = req.query.token;

    if (!rawToken) {
        return res.status(400).json({
            message: "Token missing"
        });
    }

    const hashedToken = crypto.createHash('sha256').update(rawToken).digest('hex');
    try {
        const [user] = await db.query('select * from users where verification_token = ? and verification_expires > ?', [hashedToken, new Date()])

        if (user.length == 0) {
            return res.status(400).json({
                message: "Invalid or expire token"
            })
        }

        if (user[0].is_verified) {
            return res.status(200).json({
                message: "Email already verified"
            });
        }

        await db.query(
            `UPDATE users 
             SET is_verified = true,
                 verification_token = NULL,
                 verification_expires = NULL 
             WHERE user_id = ?`,
            [user[0].user_id]
        );

        return res.status(200).json({
            message: "Email Verified Successfully"
        })

    } catch (err) {
        console.error("VERIFY EMAIL ERROR:", err);

        return res.status(500).json({
            message: "Internal server error"
        });
    }
}


export const resendVerificationMail = async (req, res) => {
    const { email } = req.body;
    try {
        const [user] = await db.query(
            'SELECT user_id,firstname,email,is_verified FROM users WHERE email = ?',
            [email]
        );

        if (user.length === 0 || user[0].is_verified) {
            return res.status(200).json({
                message: "If account exists, verification mail sent"
            });
        }

        const rawToken = crypto.randomBytes(32).toString('hex');
        const hashedToken = crypto
            .createHash('sha256')
            .update(rawToken)
            .digest('hex');


        const expiry = new Date(Date.now() + 15 * 60 * 1000);
        await db.query(
            'UPDATE users SET verification_token = ?, verification_expires = ? WHERE user_id = ?',
            [hashedToken, expiry, user[0].user_id]
        );

        await sendVerificationMail(user[0].name, user[0].email, rawToken);

        return res.status(200).json({
            message: "If account exists, verification mail sent"
        });

    } catch (err) {
        console.error("RESEND ERROR:", err);
        return res.status(500).json({
            message: "Internal server error"
        });
    }
}
