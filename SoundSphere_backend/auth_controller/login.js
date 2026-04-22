import bcrypt from 'bcrypt';
import jwt from 'jsonwebtoken'
import db from "../utilities/connection.js"
import { generateAccessToken, generateRefreshToken } from '../utils/token.js';
import crypto from 'crypto';
import path from 'path';
import { setAuthCookies } from '../utils/cookies.js';

export const LoginUser = async (req, res) => {
   
    try {
        const { email, password } = req.body;
        const normalizedEmail = email.trim().toLowerCase();

        const [user] = await db.query('select * from users where email = ?', [normalizedEmail]);

        if (user.length === 0) {
            return res.status(401).json({
                message: "Invalid credentials"
            });
        }

        const validPassword = await bcrypt.compare(
            password,
            user[0].password_hash
        );

        if (!validPassword) {
            return res.status(401).json({
                message: "Invalid credentials"
            });
        }

        if (!user[0].is_verified) {
            return res.status(403).json({
                message: "Verify email first"
            });
        }

        let artistId = null;

        if (user[0].role === 'artist') {
            const [artist] = await db.query(
                'SELECT artist_id FROM artists WHERE user_id = ?',
                [user[0].user_id]
            );

            if (artist.length > 0) {
                artistId = artist[0].artist_id;
            }
        }

        await db.query(
            'UPDATE sessions SET is_active = false WHERE user_id = ?',
            [user[0].user_id]
        );

        const ip = req.headers['x-forwarded-for'] || req.ip;


        const [result] = await db.query(
            'INSERT INTO sessions (user_id, ip_address, user_agent) VALUES (?,?,?)',
            [user[0].user_id, ip, req.headers['user-agent']]
        );

        const sessionId = result.insertId;
        const payload = {
            userId: user[0].user_id,
            email: user[0].email,
            role: user[0].role,
            sessionId,
            artistId
        };

        const accessToken = generateAccessToken(payload);
        const refreshToken = generateRefreshToken(payload);

        const hashedRefreshToken = crypto.createHash('sha256').update(refreshToken).digest('hex');
        await db.query(
            'UPDATE sessions SET refresh_token = ? WHERE id = ?',
            [hashedRefreshToken, sessionId]
        );

        const cookieOptions = {
            httpOnly: true,
            secure: false,
            sameSite: 'lax',
            path: '/',
        };

        setAuthCookies(res, accessToken, refreshToken);


        return res.status(200).json({
            message: "Login successful",
            token: accessToken,
            user: {
                id: user[0].user_id,
                name: `${user[0].firstname} ${user[0].lastname || ''}`.trim(),
                email: user[0].email,
                role: user[0].role,
                username: user[0].username
            }
        });

    } catch (error) {
        console.log(error.message)
        return res.status(500).json({ message: "Internal server error" })
    }

}

export const refreshToken = async (req, res) => {
    const incomingRefreshToken = req.cookies.refreshToken;

    if (!incomingRefreshToken) {
        return res.status(401).json({
            message: "Unauthorized"
        });
    }

    try {
        const decoded = jwt.verify(incomingRefreshToken, process.env.JWT_SECRET);

        const [session] = await db.query(
            `SELECT id, user_id, refresh_token, is_active 
             FROM sessions 
             WHERE id = ? AND is_active = true`,
            [decoded.sessionId]
        );



        if (session.length === 0) {
            return res.status(401).json({
                message: "Unauthorized"
            });
        }

        const hashedIncoming = crypto.createHash('sha256').update(incomingRefreshToken).digest('hex');

        if (session[0].refresh_token !== hashedIncoming) {
            await db.query(
                'UPDATE sessions SET is_active = false WHERE id = ?',
                [decoded.sessionId]
            );

            return res.status(401).json({ message: "Token mismatch" });
        }

        const [user] = await db.query(
            'SELECT user_id, email, role FROM users WHERE user_id = ?',
            [session[0].user_id]
        );

        if (user.length === 0) {
            return res.status(404).json({ message: "User not found" });
        }

        let artistId = null;
        if (user[0].role === 'artist') {
            const [artist] = await db.query(
                'SELECT artist_id FROM artists WHERE user_id = ?',
                [user[0].user_id]
            );
            if (artist.length > 0) {
                artistId = artist[0].artist_id;
            }
        }

        const payload = {
            userId: user[0].user_id,
            email: user[0].email,
            role: user[0].role,
            sessionId: session[0].id,
            artistId
        };

        const newAccessToken = generateAccessToken(payload);
        const newRefreshToken = generateRefreshToken(payload);

        const hashedNewRefreshToken = crypto.createHash('sha256').update(newRefreshToken).digest('hex');
        await db.query(
            'UPDATE sessions SET refresh_token = ? WHERE id = ?',
            [hashedNewRefreshToken, session[0].id]
        );

        setAuthCookies(res, newAccessToken, newRefreshToken);

        return res.status(200).json({
            message: "Token refreshed"
        });


    } catch (error) {
        console.log("REFRESH ERROR:", error.message);
        return res.status(401).json({ message: "Invalid or expired refresh token" });
    }
}

