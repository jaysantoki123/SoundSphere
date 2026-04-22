import db from "../utilities/connection.js"
import jwt from "jsonwebtoken"

export const logout = async (req, res) => {
    try {
        let sessionId = null;

        if (req.cookies?.accessToken) {
            try {
                const decoded = jwt.verify(
                    req.cookies.accessToken,
                    process.env.JWT_SECRET
                );
                sessionId = decoded.sessionId;
            } catch { }
        }

        if (!sessionId && req.cookies?.refreshToken) {
            try {
                const decoded = jwt.verify(
                    req.cookies.refreshToken,
                    process.env.JWT_SECRET
                );
                sessionId = decoded.sessionId;
            } catch { }
        }


        if (sessionId) {
            // ✅ deactivate instead of delete
            await db.query(
                'UPDATE sessions SET is_active = false WHERE id = ?',
                [sessionId]
            );
        }

        res.clearCookie('refreshToken', {
            httpOnly: true,
            secure: false,
            sameSite: 'lax',
            path: '/'
        });

        res.clearCookie('accessToken', {
            httpOnly: true,
            secure: false,
            sameSite: 'lax',
            path: '/'
        });

        return res.status(200).json({
            message: "Logout successful"
        });
    } catch (error) {
        console.error("LOGOUT ERROR:", error);

        // still clear cookies even if DB fails
        res.clearCookie('refreshToken');
        res.clearCookie('accessToken');

        return res.status(200).json({
            message: "Logout completed"
        });
    }
};