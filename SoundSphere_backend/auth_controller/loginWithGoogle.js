import { OAuth2Client } from "google-auth-library";
import db from "../utilities/connection.js";
import { generateAccessToken, generateRefreshToken } from "../utils/token.js";
import { setAuthCookies } from "../utils/cookies.js";
import crypto from 'crypto';

const client = new OAuth2Client(process.env.GOOGLE_CLIENT_ID);

export const googleLogin = async (req, res) => {
    const { tokenId } = req.body;

    try {
        const ticket = await client.verifyIdToken({
            idToken: tokenId,
            audience: process.env.GOOGLE_CLIENT_ID
        });

        const { email, given_name, family_name, sub, picture } = ticket.getPayload();
        // ✅ given_name = first name, family_name = last name (from Google)

        const [users] = await db.query(
            "SELECT * FROM users WHERE email=?",
            [email]
        );

        let user;
        let isNewUser = false;

        if (users.length === 0) {
            const [newUser] = await db.query(
                `INSERT INTO users 
                (firstname, lastname, email, google_id, profile_picture, is_verified, role, date_of_birth, gender) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)`,
                [
                    given_name,
                    family_name || '',   // Google might not always return family_name
                    email,
                    sub,
                    picture,
                    true,
                    'listener',
                    null,                // dob — not provided by Google, fill later
                    null                 // gender — not provided by Google, fill later
                ]
            );

            user = {
                user_id: newUser.insertId,
                firstname: given_name,
                lastname: family_name || '',
                email,
                role: 'listener',
                profile_picture: picture,
                dob: null,
                gender: null,
                is_profile_complete: false  // flag so frontend knows to ask for more info
            };

            isNewUser = true;

        } else {
            user = users[0];

            if (!user.profile_picture && picture) {
                await db.query(
                    'UPDATE users SET profile_picture = ? WHERE user_id = ?',
                    [picture, user.user_id]
                );
                user.profile_picture = picture;
            }
        }

        // Deactivate previous sessions
        await db.query(
            'UPDATE sessions SET is_active = false WHERE user_id = ?',
            [user.user_id]
        );

        const ip = req.headers['x-forwarded-for'] || req.ip;

        const [sessionResult] = await db.query(
            `INSERT INTO sessions (user_id, ip_address, user_agent) VALUES (?, ?, ?)`,
            [user.user_id, ip, req.headers['user-agent']]
        );

        const sessionId = sessionResult.insertId;
        const payload = {
            userId: user.user_id,
            email: user.email,
            role: user.role,
            sessionId
        };

        const accessToken = generateAccessToken(payload);
        const refreshToken = generateRefreshToken(payload);

        const hashedRefreshToken = crypto.createHash('sha256').update(refreshToken).digest('hex');

        await db.query(
            'UPDATE sessions SET refresh_token = ? WHERE id = ?',
            [hashedRefreshToken, sessionId]
        );

        setAuthCookies(res, accessToken, refreshToken);

        return res.status(200).json({
            success: true,
            message: "Login with Google successful",
            isNewUser,  // ✅ frontend uses this to redirect to profile completion page
            user: {
                user_id: user.user_id,
                firstname: user.firstname,
                lastname: user.lastname,
                email: user.email,
                role: user.role,
                profile_picture: user.profile_picture,
                date_of_birth: user.date_of_birth,
                gender: user.gender,
                is_profile_complete: !!(user.dob && user.gender) // ✅ check if profile is complete
            },
            token: accessToken
        });

    } catch (error) {
        console.error("GOOGLE LOGIN ERROR DETAILS:", {
            message: error.message,
            stack: error.stack,
            body: req.body,
            clientId: process.env.GOOGLE_CLIENT_ID
        });

        return res.status(401).json({
            success: false,
            message: "Google authentication failed: " + error.message
        });
    }
}