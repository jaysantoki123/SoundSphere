import db from '../../utilities/connection.js';

// Get all artists (paginated)
export const getAllArtists = async (req, res, next) => {
    try {
        const page = parseInt(req.query.page) || 1;
        const limit = parseInt(req.query.limit) || 20;
        const offset = (page - 1) * limit;

        const [artists] = await db.query(
            `SELECT artist_id, artist_name, artist_slug, profile_image, cover_image, 
                    genres, is_verified, total_followers, total_plays
             FROM artists
             WHERE is_active = TRUE
             ORDER BY total_followers DESC, created_at DESC
             LIMIT ? OFFSET ?`,
            [limit, offset]
        );

        const [[{ total }]] = await db.query(
            `SELECT COUNT(*) as total FROM artists WHERE is_active = TRUE`
        );

        res.status(200).json({
            success: true,
            pagination: {
                total,
                page,
                limit,
                totalPages: Math.ceil(total / limit)
            },
            artists
        });
    } catch (error) {
        next(error);
    }
};

// Get single artist profile
export const getArtistProfile = async (req, res, next) => {
    try {
        const artistId = req.params.id;
        const [artist] = await db.query(
            `SELECT * FROM artists WHERE artist_id = ? AND is_active = TRUE`,
            [artistId]
        );

        if (artist.length === 0) {
            return res.status(404).json({ success: false, message: 'Artist not found' });
        }

        res.status(200).json({ success: true, artist: artist[0] });
    } catch (error) {
        next(error);
    }
};

// Get artist songs
export const getArtistSongs = async (req, res, next) => {
    try {
        const artistId = req.params.id || req.user?.artistId;

        if (!artistId) {
            return res.status(400).json({
                success: false,
                message: "Artist ID is required"
            });
        }

        const [songs] = await db.query(
            `SELECT 
            s.song_id,
            s.song_title,
            s.duration,
            s.cover_image,
            s.status,
            s.visibility,
            s.created_at,
            s.total_plays,
            s.total_likes,
            a.album_title
            FROM songs s
            LEFT JOIN albums a ON s.album_id = a.album_id
            WHERE s.artist_id = ?
            AND s.status = 'published'
            ORDER BY s.created_at DESC`,
            [artistId]
        );

        res.status(200).json({
            success: true,
            count: songs.length,
            songs
        });
    } catch (error) {
        next(error);
    }
};

// Get artist albums
export const getArtistAlbums = async (req, res, next) => {
    try {
        const artistId = req.params.id || req.user?.artistId;

        if (!artistId) {
            return res.status(400).json({
                success: false,
                message: "Artist ID is required"
            });
        }

        const [albums] = await db.query(
            `SELECT * FROM albums 
             WHERE artist_id = ? AND status = 'published'
             ORDER BY created_at DESC`,
            [artistId]
        );

        res.status(200).json({
            success: true,
            count: albums.length,
            albums
        });
    } catch (error) {
        next(error);
    }
};
