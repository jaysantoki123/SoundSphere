import jwt from 'jsonwebtoken';
import db from '../utilities/connection.js';
import crypto from 'crypto';
import { generateAccessToken } from '../utils/token.js';


// export const protect = async (req, res, next) => {
//     try {
//         const token = req.cookies?.accessToken;
//         if (!token) {
//             return res.status(401).json({
//                 message: "No token"
//             });
//         }

//         const decoded = jwt.verify(token, process.env.JWT_SECRET);

//         const [session] = await db.query(
//             'SELECT * FROM sessions WHERE id = ? AND is_active = true',
//             [decoded.sessionId]
//         );



//         if (session.length === 0) {
//             clearAuthCookies(res);
//             return res.status(401).json({
//                 message: "Session expired"
//             });
//         }

//         req.user = decoded;
//         next();

//     } catch (error) {
//         console.error('PROTECT ROUTE ERROR:', error.message);
//         return res.status(401).json({
//             message: "Access token expired"
//         });
//     }
// };


export const protect = async (req, res, next) => {
    try {
        // Also accept Bearer token from Authorization header (for PHP-session-based auth)
        const authHeader = req.headers['authorization'];
        if (authHeader && authHeader.startsWith('Bearer ')) {
            const bearerToken = authHeader.slice(7);
            if (bearerToken) {
                try {
                    const decoded = jwt.verify(bearerToken, process.env.JWT_SECRET);
                    const [session] = await db.query(
                        'SELECT * FROM sessions WHERE id = ? AND is_active = true',
                        [decoded.sessionId]
                    );
                    if (session.length > 0) {
                        req.user = decoded;
                        return next();
                    }
                } catch (err) {
                    // Bearer token invalid, fall through to cookie check
                }
            }
        }

        let token = req.cookies?.accessToken;
        let decoded = null;

        if (token) {
            try {
                decoded = jwt.verify(token, process.env.JWT_SECRET);
                
                const [session] = await db.query(
                    'SELECT * FROM sessions WHERE id = ? AND is_active = true',
                    [decoded.sessionId]
                );

                if (session.length === 0) {
                    clearAuthCookies(res);
                    return res.status(401).json({ message: "Session expired" });
                }

                req.user = decoded;
                return next();
            } catch (err) {
                // Token verification failed (likely expired), will try refresh token below
                decoded = null; 
            }
        }

        // If no access token OR access token is expired, try refresh token
        const refreshToken = req.cookies?.refreshToken;

        if (!refreshToken) {
            return res.status(401).json({ message: "No valid tokens found" });
        }

        try {
            const decodedRefresh = jwt.verify(refreshToken, process.env.JWT_SECRET);
            const hashedToken = crypto
                .createHash('sha256')
                .update(refreshToken)
                .digest('hex');

            const [session] = await db.query(
                `SELECT * FROM sessions 
                 WHERE id = ? 
                 AND refresh_token = ? 
                 AND is_active = true`,
                [decodedRefresh.sessionId, hashedToken]
            );

            if (session.length === 0) {
                clearAuthCookies(res);
                return res.status(401).json({ message: "Invalid session" });
            }

            // Generate new access token
            const newAccessToken = generateAccessToken({
                userId: decodedRefresh.userId,
                email: decodedRefresh.email,
                role: decodedRefresh.role,
                sessionId: decodedRefresh.sessionId,
                artistId: decodedRefresh.artistId
            });

            res.cookie('accessToken', newAccessToken, {
                httpOnly: true,
                secure: false, // true in production
                sameSite: 'lax',
                path: '/',
                maxAge: 60 * 60 * 1000 // 1 hour
            });

            req.user = decodedRefresh;
            return next();

        } catch (refreshError) {
            clearAuthCookies(res);
            return res.status(401).json({ message: "Invalid refresh token" });
        }

    } catch (error) {
        console.error('PROTECT ERROR:', error.message);
        return res.status(500).json({ message: "Server error" });
    }
};

export const optionalProtect = async (req, res, next) => {
    try {
        const authHeader = req.headers['authorization'];
        if (authHeader && authHeader.startsWith('Bearer ')) {
            const bearerToken = authHeader.slice(7);
            if (bearerToken) {
                try {
                    const decoded = jwt.verify(bearerToken, process.env.JWT_SECRET);
                    const [session] = await db.query(
                        'SELECT * FROM sessions WHERE id = ? AND is_active = true',
                        [decoded.sessionId]
                    );
                    if (session.length > 0) {
                        req.user = decoded;
                        return next();
                    }
                } catch (err) {}
            }
        }

        const token = req.cookies?.accessToken;
        if (token) {
            try {
                const decoded = jwt.verify(token, process.env.JWT_SECRET);
                const [session] = await db.query(
                    'SELECT * FROM sessions WHERE id = ? AND is_active = true',
                    [decoded.sessionId]
                );
                if (session.length > 0) {
                    req.user = decoded;
                    return next();
                }
            } catch (err) {}
        }
        
        // Refresh token check
        const refreshToken = req.cookies?.refreshToken;
        if (refreshToken) {
            try {
                const decodedRefresh = jwt.verify(refreshToken, process.env.JWT_SECRET);
                const [session] = await db.query(
                    'SELECT * FROM sessions WHERE id = ? AND is_active = true',
                    [decodedRefresh.sessionId]
                );
                if (session.length > 0) {
                    const newAccessToken = generateAccessToken({ 
                        userId: decodedRefresh.userId, 
                        sessionId: decodedRefresh.sessionId,
                        role: decodedRefresh.role,
                        email: decodedRefresh.email,
                        artistId: decodedRefresh.artistId
                    });
                    res.cookie('accessToken', newAccessToken, { httpOnly: true, secure: false, sameSite: 'Lax', maxAge: 15 * 60 * 1000 });
                    req.user = decodedRefresh;
                    return next();
                }
            } catch (err) {}
        }

        next();
    } catch (error) {
        next();
    }
};


const clearAuthCookies = (res) => {
    const cookieOptions = {
        httpOnly: true,
        secure: false,
        sameSite: 'lax',
        path: '/'
    };

    res.clearCookie('accessToken', cookieOptions);
    res.clearCookie('refreshToken', cookieOptions);
};