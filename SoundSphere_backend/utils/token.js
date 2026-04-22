import jwt from 'jsonwebtoken';

export const generateAccessToken = (payload) => {
    return jwt.sign(
        {
            userId: payload.userId,
            email: payload.email,
            role: payload.role,
            sessionId: payload.sessionId,
            artistId: payload.artistId
        },
        process.env.JWT_SECRET,
        {
            expiresIn: '1h'
        }
    )
}

export const generateRefreshToken = (payload) => {
    return jwt.sign(
        {
            userId: payload.userId,
            email: payload.email,
            role: payload.role,
            sessionId: payload.sessionId,
            artistId: payload.artistId
        },
        process.env.JWT_SECRET,
        {
            expiresIn: '30d'
        }
    )
}